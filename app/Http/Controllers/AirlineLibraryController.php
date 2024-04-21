<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\Admin\LibraryLocation;
use App\Models\Admin\ReadAndSign;
use Illuminate\Http\Request;
use App\Models\Admin\Library;
use App\Models\Admin\LibraryClosure;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Airport;

class AirlineLibraryController extends Controller
{
    public function index(Request $request)
    {
        
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        
        
        $airline_id = $request->input('airline_id');
        $selectedFolderId = $request->get('folder_id');
    
        if ($request->ajax()) {
            $libraries = Library::where('airline_id', $airline_id);
            
            if ($selectedFolderId !== null) {
                $libraries->where('folder_id', $selectedFolderId);
            }
        
            $data = $libraries->get();
            
            foreach ($data as $library) {
                 
                $library->read_and_sign = $library->read_and_sign ?? 'x';
    
               
                $locations = LibraryLocation::where('library_id', $library->id)->pluck('location_id')->toArray();
                $locationNames = Airport::whereIn('id', $locations)->get(['icao_code', 'iata_code']);
                $locationNames = $locationNames->map(function ($airport) {
                    return $airport->icao_code . '-' . $airport->iata_code;
                })->toArray();

                $handlingAirports = Airport::where('handling_airport', 1)->pluck('name')->toArray();
                
                if (count($locations) == count($handlingAirports)) {
                    $library->location = "All";
                } else {
                    $library->location = implode(', ', $locationNames);
                }
            }

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('location', function ($row) {
                        return $row->location;
                    })
                    ->addColumn('actions', function ($row) {
                        return '<button class="editBtn rounded-start" id="editLib" data-id="' . $row->id . '" data-details=\'' . json_encode($row) . '\'>Edit</button>' .
                            '<button class="deleteBtn rounded-end" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
        }
    
        return view('pages.apps.airlines.partials.airline.list');
    }
    public function airline_folder_save(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'nullable',
            'airline_id' => 'required|exists:airline,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:libraries_folders,id',
        ]);

        try {
            if ($request->id !== null) {
                $folder = LibraryClosure::findOrFail($request->id);
                $oldParentId = $folder->parent_id;
                $folder->update($validatedData);

                if ($oldParentId !== $validatedData['parent_id']) {
                    $folder->subfolders()->update(['parent_id' => $validatedData['parent_id']]);
                }

                $message = 'Folder updated successfully';
            } else {
                $folder = LibraryClosure::create($validatedData);
                $message = $request->has('parent_id') ? 'Subfolder is generated' : 'Folder name saved successfully';
            }

            return response()->json(['message' => $message, 'folder' => $folder], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error saving folder', 'error' => $e->getMessage()], 500);
        }
    }

    public function upload_document(Request $request)
    {
        $request->validate([
            'airline_id' => 'required|exists:airline,id',
            'document' => 'required|mimes:pdf,doc,docx|max:2048',
            'library_id' => 'required|exists:library,id',
        ]);

        try {

            DB::beginTransaction();

            $file = $request->file('document');
            $libraryId = $request->input('library_id');
            $airline_id = $request -> input('airline_id');
            $path = $file->store('documents');

            $document = Document::create([
                'path' => $path,
                'library_id' => $libraryId,
                'airline_id' => $airline_id,
            ]);

            $user = Auth::user();


            Library::where('id', $libraryId)->update([
                'uploaded_at' => now(),
                'uploaded_by_user' => $user->name,
                'document_id' => $document->id,
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'File uploaded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();


            return redirect()->back()->with('error', 'An error occurred while uploading the file.');
        }
    }
    public function editLibrary($id)
    {
        $library = Library::with('libraryLocations')->findOrFail($id);
        return response()->json($library);
    }


    public function library_save(Request $request)
{
    // dd($request->all());
    $name = Auth::user()->name;

    try {
        DB::beginTransaction();
        
        $validatedData = $request->validate([
            'airline_id' => 'required',
            'location' => 'required|array',
            'name' => 'required',
            'abbr' => 'nullable',
            'folder_id' => 'required_without:new_folder',
            'new_folder' => 'required_without:folder_id',                
            'type' => 'nullable',
            'issue_date' => 'required',
            'effective_date' => 'nullable',
            'edition' => 'nullable',
            'details' => 'nullable',
            'selectedUser' => 'nullable',
            'timeLimit' => 'nullable',
            'id' => 'nullable',
        ]);
        
        $libraryData = [
            'airline_id' => $validatedData['airline_id'],
            'name' => $validatedData['name'],
            'abbr' => $validatedData['abbr'] ?? null,
            'type' => $validatedData['type'] ?? null,
            'issue_date' => $validatedData['issue_date'],
            'effective_date' => $validatedData['effective_date'] ?? null,
            'edition_no' => $validatedData['edition'] ?? null,
            'details' => $validatedData['details'] ?? null,
        ];
        
        if (!is_null($validatedData['new_folder'])) {
            $folder = LibraryClosure::create([
                'airline_id' => $validatedData['airline_id'],
                'name' => $validatedData['new_folder'],
                'parent_id' => $validatedData['folder_id'],
            ]);
            $folderId = $folder->id;
            $libraryData['folder_id'] = $folderId; 
        } else {
            $folderId = $validatedData['folder_id'];
        }
        
        if ($request->filled('id')) {
            $library = Library::findOrFail($request->input('id'));
            $library->update(array_merge($libraryData, ['folder_id' => $folderId], ['updated_by_user' => $name]));
          
            $library->libraryLocations()->delete(); 
            foreach ($validatedData['location'] as $locationId) {
                LibraryLocation::create([
                    'library_id' => $library->id,
                    'location_id' => $locationId,
                ]);
            }
        } else {
            $library = Library::create(array_merge($libraryData, ['folder_id' => $folderId], ['created_by_user' => $name]));
            foreach ($validatedData['location'] as $locationId) {
                LibraryLocation::create([
                    'library_id' => $library->id,
                    'location_id' => $locationId,
                ]);
            }
        }
        
        if (!is_null($validatedData['selectedUser'])) {
            ReadAndSign::create([
                'library_id' => $library->id,
                'user_id' => $validatedData['selectedUser'],
                'time_limit' => $validatedData['timeLimit'],
            ]);
        }
        
        DB::commit();
        
        $message = 'Library ' . ($request->filled('id') ? 'updated' : 'added') . ' successfully';
        return response()->json(['message' => $message]);
    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['error' => 'Failed to ' . ($request->filled('id') ? 'update' : 'add') . ' Library. Error: ' . $e->getMessage()], 500);
    }
}
    

    private function getLibraryData($validatedData, $name, $isUpdate)
    {
        $data = [
            'airline_id' => $validatedData['airline_id'],
            'name' => $validatedData['name'],
            'abbr' => $validatedData['abbr'],
            'type' => $validatedData['type'],
            'issue_date' => $validatedData['issue_date'],
            'effective_date' => $validatedData['effective_date'],
            'edition_no' => $validatedData['edition'],
            'details' => $validatedData['details'],
            'created_by_user' => $name,
        ];

        if ($isUpdate) {
            $data['updated_by_user'] = $name;
        }

        return $data;
    }


    private function getFolderId($validatedData)
    {
        if ($validatedData['new_folder'] != '') {
            $folder = LibraryClosure::create([
                'airline_id' => $validatedData['airline_id'],
                'name' => $validatedData['new_folder'],
                'parent_id' => $validatedData['folder_id'],
            ]);
            return $folder->id;
        } else {
            return $validatedData['folder_id'];
        }
    }

    public function delete_library($id)
    {
        try {
            $library = Library::findOrFail($id);
            Document::where('library_id', $id)->delete();
            $library->delete();
            return response()->json(['message' => 'Library deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete library. Error: ' . $e->getMessage()], 500);
        }
    }

}
