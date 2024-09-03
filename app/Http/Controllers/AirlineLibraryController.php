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
        // Load necessary JavaScript files
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $airline_id = $request->input('airline_id');
        $selectedFolderId = $request->get('folder_id');
        $search = $request->input('search');

        if ($request->ajax()) {
            // Fetch library records with Read & Sign status
            $libraries = DB::table('library')
                ->leftJoin('read_and_sign', function ($join) {
                    $join->on('library.id', '=', 'read_and_sign.library_id')
                        ->whereNotNull('read_and_sign.id');
                })
                ->select('library.*', DB::raw('CASE WHEN read_and_sign.id IS NOT NULL THEN 1 ELSE 0 END AS is_signed'))
                ->where('library.airline_id', $airline_id);

            // Filter by folder if selected
            if ($selectedFolderId !== null) {
                $libraries->where('folder_id', $selectedFolderId);
            }
              // Apply search filtering
        if (!empty($search)) {
            $libraries->where(function ($query) use ($search) {
                $query->where('library.name', 'LIKE', "%{$search}%")
                      ->orWhere('library.abbr', 'LIKE', "%{$search}%")
                      ->orWhere('library.type', 'LIKE', "%{$search}%")
                      ->orWhere('library.details', 'LIKE', "%{$search}%")
                      ->orWhere('library.edition_no', 'LIKE', "%{$search}%");
            });
        }

            // Get the results (already a collection)
            $data = $libraries->get();

            foreach ($data as $library) {
                // Set Read & Sign status
                $library->read_and_sign = $library->is_signed ? '✔️' : '';

                // Fetch and format location data
                $locations = LibraryLocation::where('library_id', $library->id)->pluck('location_id')->toArray();
                $locationNames = Airport::whereIn('id', $locations)->get(['icao_code', 'iata_code']);
                $locationNames = $locationNames->map(function ($airport) {
                    return $airport->icao_code . '-' . $airport->iata_code;
                })->toArray();

                $handlingAirports = Airport::where('handling_airport', 1)->pluck('name')->toArray();

                // Set location field
                if (count($locations) == count($handlingAirports)) {
                    $library->location = "All";
                } else {
                    $library->location = implode(', ', $locationNames);
                }
            }

            // Return the processed data to DataTables
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('location', function ($row) {
                    return $row->location;
                })
                ->addColumn('actions', function ($row) {
                    return '<button class="editBtn rounded-start editAirlineLibrary" id="editLib" data-id="' . $row->id . '" data-details=\'' . json_encode($row) . '\'>Edit</button>' .
                        '<button class="deleteBtn rounded-end" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Return the view if not an Ajax request
        return view('pages.apps.airlines.partials.airline.airline_library');
    }
    function ReadAndSign_index(Request $request)
    {
        return view('pages.apps.airlines.partials.airline.airline_library');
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
            $airline_id = $request->input('airline_id');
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
    // public function editLibrary($id)
    // {
    //     $library = Library::with('libraryLocations')->findOrFail($id);
    //     return response()->json($library);
    // }
//     public function editLibrary($id)
// {
//     $library = Library::with(['libraryLocations', 'readAndSign'])->findOrFail($id);
//     return response()->json($library);
// }
    public function editLibrary($id)
    {
        $library = Library::with('libraryLocations')->where('id', $id)->first();
        // $locations = LibraryLocation::all();
        // $folders = LibraryClosure::all();

        $readAndSign = DB::table('read_and_sign')
            ->leftJoin('positions', 'read_and_sign.position_id', '=', 'positions.id')
            ->leftJoin('hrm_employees', 'read_and_sign.employee_id', '=', 'hrm_employees.id')
            ->select('read_and_sign.*', 'positions.name as position_name', 'hrm_employees.first_name', 'hrm_employees.last_name')
            ->where('read_and_sign.library_id', $id)
            ->get();

        // $data = [
        //     'airlineId' =>  $id,
        //     'library' => $library,
        //     'locations' =>  $locations,
        //     'read_and_sign' => $readAndSign,
        //     'folders'   =>  $folders,
        // ];

        // return view('pages.apps.airlines.partials.airline.edit_airline_library',$data);

        return response()->json([
            'library' => $library,
            'read_and_sign' => $readAndSign,
        ]);
    }








    public function library_save(Request $request)
    {
        // Validate and debug the incoming request data
        // dd($request->all()); 

        $name = Auth::user()->name;

        try {
            DB::beginTransaction();

            // Validate the request data
            $validatedData = $request->validate([
                'airline_id' => 'required|exists:airline,id', // Ensure airline_id is valid
                'location' => 'required|array',
                'name' => 'required|string|max:255',
                'abbr' => 'nullable|string|max:10',
                'folder_id' => 'required_without:new_folder|integer',
                // 'new_folder' => 'required_without:folder_id|string|max:255',
                'new_folder' => 'nullable|string|max:255',
                'type' => 'nullable|string|max:50',
                'issue_date' => 'required|date',
                'effective_date' => 'nullable|date',
                'edition' => 'nullable|string|max:20',
                'details' => 'nullable|string',
                // 'selectedUser' => 'nullable|integer',
                'timeLimit' => 'nullable|date',
                'department_id' => 'nullable|integer',
                'position_id' => 'nullable|array',
                'employee_id' => 'nullable|array',
                'id' => 'nullable|integer',
            ]);
            // dd($validatedData); 

            // Prepare the data for the library record
            $libraryData = [
                'airline_id' => $validatedData['airline_id'], // Ensure airline_id is saved
                'name' => $validatedData['name'],
                'abbr' => $validatedData['abbr'] ?? null,
                'type' => $validatedData['type'] ?? null,
                'issue_date' => $validatedData['issue_date'],
                'effective_date' => $validatedData['effective_date'] ?? null,
                'edition_no' => $validatedData['edition'] ?? null,
                'details' => $validatedData['details'] ?? null,
            ];

            // Handle folder creation or assignment
            if (!is_null($validatedData['new_folder'])) {
                $folder = LibraryClosure::create([
                    'airline_id' => $validatedData['airline_id'], // Assign airline_id to the new folder
                    'name' => $validatedData['new_folder'],
                    'parent_id' => $validatedData['folder_id'],
                ]);
                $folderId = $folder->id;
                $libraryData['folder_id'] = $folderId;
            } else {
                $folderId = $validatedData['folder_id'];
                $libraryData['folder_id'] = $folderId; // Assign the existing folder ID
            }

            // Create or update the library record
            if ($request->filled('id')) {
                // Update existing library
                $library = Library::findOrFail($request->input('id'));
                $library->update([
                    'airline_id' => $validatedData['airline_id'],  // Ensure this line is present
                    'name' => $validatedData['name'],
                    'abbr' => $validatedData['abbr'],
                    'folder_id' => $validatedData['folder_id'] ?? $folderId,
                    'type' => $validatedData['type'],
                    'issue_date' => $validatedData['issue_date'],
                    'effective_date' => $validatedData['effective_date'],
                    'edition_no' => $validatedData['edition'],
                    'details' => $validatedData['details'],
                    'updated_by_user' => $name,
                ]);
            } else {
                // Create new library
                $library = Library::create([
                    'airline_id' => $validatedData['airline_id'],  // Ensure this line is present
                    'name' => $validatedData['name'],
                    'abbr' => $validatedData['abbr'],
                    'folder_id' => $validatedData['folder_id'] ?? $folderId,
                    'type' => $validatedData['type'],
                    'issue_date' => $validatedData['issue_date'],
                    'effective_date' => $validatedData['effective_date'],
                    'edition_no' => $validatedData['edition'],
                    'details' => $validatedData['details'],
                    'created_by_user' => $name,
                ]);
            }
            // After creating or updating the library, handle the location data
            if (!empty($validatedData['location'])) {
                // First, delete any existing locations related to this library (if updating)
                if ($request->filled('id')) {
                    LibraryLocation::where('library_id', $library->id)->delete();
                }

                // Now, insert the new locations
                foreach ($validatedData['location'] as $locationId) {
                    LibraryLocation::create([
                        'library_id' => $library->id,
                        'location_id' => $locationId,
                    ]);
                }
            }


            // Handle ReadAndSign assignment if provided
            // if (!is_null($validatedData['selectedUser'])) {
            //     ReadAndSign::create([
            //         'library_id' => $library->id,
            //         'user_id' => $validatedData['selectedUser'],
            //         'time_limit' => $validatedData['timeLimit'],
            //     ]);
            // }
            // Scenario 1: Only Department Selected
            if (!empty($validatedData['department_id']) && empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
                $library->readAndSign()->delete();
                $employees = DB::table('hrm_employees')->where('department_id', $validatedData['department_id'])->get();

                foreach ($employees as $employee) {
                    ReadAndSign::create([
                        'library_id' => $library->id,
                        'user_id' => $employee->user_id,
                        'time_limit' => $validatedData['timeLimit'],
                        'assigned_by' => $request->input('assigned_by'),
                        'department_id' => $validatedData['department_id'],
                        'employee_id' => $employee->id,
                        'position_id' => $employee->designation_id,
                    ]);
                }
            }
            // Scenario 2: Department and Positions Selected
            elseif (!empty($validatedData['department_id']) && !empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
                $library->readAndSign()->delete();
                $employees = DB::table('hrm_employees')
                    ->where('department_id', $validatedData['department_id'])
                    ->whereIn('designation_id', $validatedData['position_id'])
                    ->get();

                foreach ($employees as $employee) {
                    ReadAndSign::create([
                        'library_id' => $library->id,
                        'user_id' => $employee->user_id,
                        'time_limit' => $validatedData['timeLimit'],
                        'assigned_by' => $request->input('assigned_by'),
                        'department_id' => $validatedData['department_id'],
                        'employee_id' => $employee->id,
                        'position_id' => $employee->designation_id,
                    ]);
                }
            }
            // Scenario 3: Department, Positions, and Employees Selected
            elseif (!empty($validatedData['department_id']) && !empty($validatedData['position_id']) && !empty($validatedData['employee_id'])) {
                $library->readAndSign()->delete();
                foreach ($validatedData['employee_id'] as $employeeId) {
                    $employee = DB::table('hrm_employees')->where('id', $employeeId)->first();
                    if ($employee) {
                        ReadAndSign::create([
                            'library_id' => $library->id,
                            'user_id' => $employee->user_id,
                            'time_limit' => $validatedData['timeLimit'],
                            'assigned_by' => $request->input('assigned_by'),
                            'department_id' => $validatedData['department_id'],
                            'employee_id' => $employee->id,
                            'position_id' => $employee->designation_id,
                        ]);
                    }
                }
            } else {
                // dd('Conditions not met for ReadAndSign creation', $validatedData);
                $library->readAndSign()->delete(); // Delete existing records if any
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