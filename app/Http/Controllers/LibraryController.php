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
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LibraryController extends Controller
{

  
    public function index(Request $request)
    {
        
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        
        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();

        $folders = LibraryClosure::where('airline_id',null)->get();


        $selectedFolderId = $request->get('folder_id');
    
        if ($request->ajax()) {
            $libraries = Library::where('airline_id', null);
            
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
                        $editUrl = route('admin.editLibrary', $row->id);
                        return '<button class="editBtn rounded-start" onclick="window.location.href=\'' . $editUrl . '\'">
                                        Edit
                                    </button>' .
                            '<button class="deleteBtn rounded-end" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
        }
    
        return view('pages.apps.library.Library', compact('folders', 'locations'));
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

    public function getSubfolders(Request $request)
    {
        $folderId = $request->input('folder_id');

        if ($folderId != null) {
            $subfolders = LibraryClosure::where('parent_id', $folderId)->get();
            return response()->json(['subfolders' => $subfolders]);
        } else {
            return response()->json(['subfolders' => null]);
        }
    }


    public function editLibrary($id)
    {
        $library = Library::with('libraryLocations')->findOrFail($id);

        $folders = LibraryClosure::whereNull('airline_id') 
        ->whereDoesntHave('parent.airline') 
        ->get();
        $users = User::select('id','name')->get();
        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();
        return view('pages.apps.library.editLibrary', compact('library', 'folders', 'locations','users'));
    }

    public function folder_save(Request $request)
    {
        $validatedData = $request->validate([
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



    public function show_library()
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();
        
        $folders = LibraryClosure::whereNull('airline_id') 
            ->whereDoesntHave('parent.airline') 
            ->get();
        
        $users = User::select('id','name')->get();
        return view('pages.apps.library.add-library', compact('folders', 'locations','users'));
    }

    public function upload_document(Request $request)
    {
        $request->validate([
            'document' => 'required|mimes:pdf,doc,docx|max:2048',
            'library_id' => 'required|exists:library,id',
        ]);

        try {

            DB::beginTransaction();

            $file = $request->file('document');
            $libraryId = $request->input('library_id');

            $path = $file->store('documents');

            $document = Document::create([
                'path' => $path,
                'library_id' => $libraryId,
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
    public function show_document($libraryId)
    {
        $library = Library::findOrFail($libraryId);

        if ($library->document_id) {
            $document = Document::findOrFail($library->document_id);

            $documentPath = str_replace('documents/', '', $document->path);

            $filePath = storage_path("app/documents/{$documentPath}");

            return response()->file($filePath);
        }

        abort(404, 'Document not found');
    }
    public function download_document($libraryId)
    {
        $library = Library::findOrFail($libraryId);

        if ($library->document_id) {
            $document = Document::findOrFail($library->document_id);

            $filePath = storage_path("app/documents/{$document->path}");

            if (!file_exists($filePath)) {
                dd("File not found at path: $filePath");
            }

            $response = response()->file($filePath);

            $response->headers->set('Content-Disposition', 'attachment; filename="' . $document->original_filename . '"');

            return $response;
        }

        abort(404, 'Document not found');
    }

    public function destroy_document($libraryId)
    {

        $library = Library::findOrFail($libraryId);

        if ($library->document_id) {
            $document = Document::findOrFail($library->document_id);
            $document->delete();

            $library->update(['document_id' => null ,'uploaded_at' => null, 'uploaded_by_user' => null]);
        }


        return response()->json(['message' => 'Document deleted successfully.']);
    }
    public function get_folders(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $folders = LibraryClosure::all();

        return view('pages.apps.library.fold-structure', compact('folders'));
    }


    public function library_save(Request $request)
    {
        // dd($request->all());
        $name = Auth::user()->name;
    
        try {
            DB::beginTransaction();
            
            $validatedData = $request->validate([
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
            
            $message = 'Library ' . ($request->has('id') ? 'updated' : 'added') . ' successfully';
                    $redirectUrl = url('/Library');
        
                    return response()->json(['message' => $message, 'redirect' => $redirectUrl]);
                } catch (\Exception $e) {
                    DB::rollback();
                    return response()->json(['error' => 'Failed to ' . ($request->has('id') ? 'update' : 'add') . ' Library and associated Folder. Error: ' . $e->getMessage()], 500);
                }
    }
        


    function edit_library(Request $request)
    {

        $library = Library::findOrFail($request->libraryId);

        return redirect()->route('admin.show_library')->with(compact('library'));

    }


    public function editFolder(Request $request)
    {
        $folderId = $request->input('id');
        $folder = LibraryClosure::find($folderId);
        return response()->json($folder);
    }
    public function deleteFolder(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:libraries_folders,id',
        ]);

        try {
            $folder = LibraryClosure::findOrFail($request->id);

            $deletedFolderIds = $this->getDescendantFolderIds($folder);
            $deletedFolderIds[] = $folder->id;

            Library::whereIn('folder_id', $deletedFolderIds)->delete();

            $this->deleteFolderRecursive($folder);

            return response()->json(['message' => 'Folder and its subfolders, along with associated library records, deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting folder and its subfolders', 'error' => $e->getMessage()], 500);
        }
    }

    private function getDescendantFolderIds($folder)
    {
        $descendantFolderIds = [];
        foreach ($folder->children as $subfolder) {
            $descendantFolderIds += $this->getDescendantFolderIds($subfolder);
        }
        return $descendantFolderIds;
    }
    private function deleteFolderRecursive($folder)
    {
        foreach ($folder->children as $subfolder) {
            $this->deleteFolderRecursive($subfolder);
        }
        $folder->delete();
    }

    public function airlines_index(Request $request)
{
    addJavascriptFile('assets/js/custom/lodash.min.js');
    addJavascriptFile('assets/js/custom/crud.js');
    
    if ($request->ajax()) {
        $data = Airline::with('country')->orderByDesc('picture')->get(); 

        foreach ($data as $airline) {
            $documentCount = Document::where('airline_id', $airline->id)->count();
            $lastUpdated = Library::where('airline_id', $airline->id)->max('updated_at');
            $airline->document_count = $documentCount;
            $airline->last_updated = $lastUpdated;
        }
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('document_count', function ($airline) {
                return $airline->document_count;
            })
            ->addColumn('picture', function ($row) {
                $image_path = ($row->picture) ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                $route_url = route('admin.airline-list.index', ['id' => $row->id]);
                return '<div class="btn-group btn-group-sm my-2" role="group">
                            <a href="' . $route_url . '#libraryTab" onclick="redirectToPage(event, \'' . $route_url . '\')"><img src="' . $image_path . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 35px;"/></a>
                        </div>';
            })
            
            ->editColumn('name', function ($row) {
                $route_url = route('admin.airline-list.index', ['id' => $row->id]);
                return '<a class="text-nowrap" href="' . $route_url . '#libraryTab">' . ($row->name ?: '--') . '</a>';
            })
            
            ->editColumn('icao', function ($row) {
                return '<a href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
            })
            ->editColumn('iata', function ($row) {
                return '<a href="' . route('admin.airline-list.index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
            })
            ->addColumn('last_updated', function ($airline) {
                return $airline->last_updated ? $airline->last_updated : '--'; 
            })
            ->rawColumns(['picture', 'name', 'icao', 'iata'])
            ->make(true);
    }
    
    return view('pages.apps.library.Library');
}

function ReadAndSign_index (Request $request)
{
    return view('pages.apps.library.innerScreen');

}

function ReadAndSign_filter(Request $request)
{
    addJavascriptFile('assets/js/custom/lodash.min.js');
    addJavascriptFile('assets/js/custom/crud.js');

    if ($request->ajax()) {
        $data = ReadAndSign::with('Users')->get(); 
 
        return DataTables::of($data)
            ->addIndexColumn()
          
          
            ->make(true);
    }
}


}
