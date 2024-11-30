<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\Admin\LibraryLocation;
use App\Models\Admin\ReadAndSign;
use Flasher\Laravel\Facade\Flasher;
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

        $folders = LibraryClosure::where('airline_id', null)->get();
        $selectedFolderId = $request->get('folder_id');

        $librariesQuery = Library::with(['readAndSign.user', 'libraryLocations'])
            ->where('airline_id', null);

        if ($selectedFolderId !== null) {
            $librariesQuery->where('folder_id', $selectedFolderId);
        }

        $libraries = $librariesQuery->get();

        foreach ($libraries as $library) {
            // Process read_and_sign data
            $readSignRecords = $library->readAndSign;

            if ($readSignRecords->isEmpty()) {
                $library->read_and_sign = 'x';
            } else {
                $library->read_and_sign = $readSignRecords->map(function ($record) {
                    return optional($record->user)->name ?: 'Unknown User';
                })->implode(', ');
            }

            // Process location data
            $locationIds = $library->libraryLocations->pluck('location_id')->toArray();
            $locationNames = Airport::whereIn('id', $locationIds)->get(['icao_code', 'iata_code']);
            $locationNames = $locationNames->map(function ($airport) {
                return $airport->icao_code . '-' . $airport->iata_code;
            })->toArray();

            // Display all location names instead of "All"
            $library->location = implode(', ', $locationNames);
        }

        if ($request->ajax()) {
            return DataTables::of($libraries)
                ->addIndexColumn()
                ->addColumn('location', function ($row) {
                    return $row->location;
                })
                ->addColumn('read_and_sign', function ($row) {
                    return $row->read_and_sign ?? 'x';
                })

                ->addColumn('actions', function ($row) {
                    $editUrl = route('admin.editLibrary', $row->id);

                    $action = '';
                    if (auth()->user()->can('Library List Edit')) {
                        $action = '<button class="editBtn rounded-start" onclick="window.location.href=\'' . $editUrl . '\'">Edit</button>';
                    }
                    if (auth()->user()->can('Library List Delete')) {
                        $action .= '<button class="deleteBtn rounded-end" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    }
                     return $action;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('pages.apps.library.Library', compact('folders', 'locations', 'libraries'));
    }


    public function delete_library($id)
    {

            $library = Library::findOrFail($id);
            Document::where('library_id', $id)->delete();
            $library->delete();
         return redirect()->back()->with('success', 'Module deleted successfully');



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


    // public function editLibrary($id)
    // {
    //     // $library = Library::with('libraryLocations')->findOrFail($id);
    //     $library = Library::with(['libraryLocations', 'readAndSign.user'])->findOrFail($id);


    //     $folders = LibraryClosure::whereNull('airline_id')
    //         ->whereDoesntHave('parent.airline')
    //         ->get();
    //     // $users = User::select('id', 'name')->get();
    //     $employees = DB::table('hrm_employees')->select('user_id as id', 'name')->get();
    //     $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
    //         ->where('handling_airport', 1)
    //         ->get();
    //     // return view('pages.apps.library.editLibrary', compact('library', 'folders', 'locations', 'users'));
    //     return view('pages.apps.library.editLibrary', compact('library', 'folders', 'locations', 'employees'));

    // }
    public function editLibrary($id)
    {
        $library = Library::with(['libraryLocations', 'readAndSign.user'])->findOrFail($id);
        // dd($library);
        $folders = LibraryClosure::whereNull('airline_id')
            ->whereDoesntHave('parent.airline')
            ->get();

        $departments = DB::table('departments')->select('id', 'name')->get();
        $positions = DB::table('positions')->select('id', 'name')->get();
        $employees = DB::table('hrm_employees')->select('user_id as id', 'name')->get();
        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();

        return view('pages.apps.library.editLibrary', compact('library', 'folders', 'locations', 'employees', 'departments', 'positions'));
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

        // $users = User::select('id', 'name')->get();
        // return view('pages.apps.library.add-library', compact('folders', 'locations', 'users'));
        $employees = DB::table('hrm_employees')->select('user_id as id', 'name')->get();
        return view('pages.apps.library.add-library', compact('folders', 'locations', 'employees'));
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

        if ($library->document) {
            $filePath = public_path('storage/attachment/' . $library->document);

            if (file_exists($filePath)) {
                return response()->file($filePath, [
                    'Content-Type' => 'application/pdf'
                ]);
            }
        }

        // Return a 404 error if the file is not found
        abort(404, 'Document not found');
    }



    public function download_document($libraryId)
    {
        $library = Library::findOrFail($libraryId);

        if ($library->document) {
            $filePath = public_path('storage/attachment/' . $library->document);

            if (file_exists($filePath)) {
                return response()->download($filePath, $library->document);
            }
        }
        // If the document is not found, return a 404 response
        abort(404, 'Document not found');
    }


    public function destroy_document($libraryId)
    {

        $library = Library::findOrFail($libraryId);
        if ($library->document) {
            $filePath = public_path('storage/attachment/' . $library->document);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $library->document = null;
            $library->uploaded_at= null;
            $library->uploaded_by_user= null;
            $library->save();


            Flasher::addSuccess('Document Removed successfully!');
            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);
        }


    }
    public function get_folders(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $folders = LibraryClosure::all();

        return view('pages.apps.library.fold-structure', compact('folders'));
    }



//    public function storeLibrary(Request $request)
//    {
//
//        $name = Auth::user()->name;
//
//        try {
//
//
//            $validatedData = $request->validate([
//                'location' => 'required|array',
//                'name' => 'required|string',
//                'abbr' => 'nullable|string',
//                'folder_id' => 'required_without:new_folder|nullable|integer',
//                'new_folder' => 'required_without:folder_id|nullable|string',
//                'type' => 'nullable|string',
//                'issue_date' => 'required|date',
//                'effective_date' => 'nullable|date',
//                'edition' => 'nullable|string',
//                'details' => 'nullable|string',
//                'timeLimit' => 'nullable|date_format:Y-m-d\TH:i',
//                'department_id' => 'nullable|integer',
//                'position_id' => 'nullable|array',
//                'employee_id' => 'nullable|array',
//                'id' => 'nullable|integer',
//            ]);
//
//            // Create or update the library record
//            $libraryData = [
//                'name' => $validatedData['name'],
//                'abbr' => $validatedData['abbr'] ?? null,
//                'type' => $validatedData['type'] ?? null,
//                'issue_date' => $validatedData['issue_date'],
//                'effective_date' => $validatedData['effective_date'] ?? null,
//                'edition_no' => $validatedData['edition'] ?? null,
//                'details' => $validatedData['details'] ?? null,
//            ];
//
//            if (!is_null($validatedData['new_folder'])) {
//                $folder = LibraryClosure::create([
//                    'name' => $validatedData['new_folder'],
//                    'parent_id' => $validatedData['folder_id'],
//                ]);
//                $folderId = $folder->id;
//                $libraryData['folder_id'] = $folderId;
//            } else {
//                $folderId = $validatedData['folder_id'];
//                $libraryData['folder_id'] = $folderId;
//            }
//
//            if ($request->filled('id')) {
//                $library = Library::findOrFail($request->input('id'));
//                $library->update(array_merge($libraryData, ['folder_id' => $folderId], ['updated_by_user' => $name]));
//            } else {
//                $library = Library::create(array_merge($libraryData, ['folder_id' => $folderId], ['created_by_user' => $name]));
//            }
//            // Save the locations
//            $library->libraryLocations()->delete();  // Remove existing locations
//            foreach ($validatedData['location'] as $locationId) {
//                LibraryLocation::create([
//                    'library_id' => $library->id,
//                    'location_id' => $locationId,
//                ]);
//            }
//
//            // Scenario 1: Only Department Selected
//            if (!empty($validatedData['department_id']) && empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
//                $library->readAndSign()->delete();
//                $employees = DB::table('hrm_employees')->where('department_id', $validatedData['department_id'])->get();
//
//                foreach ($employees as $employee) {
//                    ReadAndSign::create([
//                        'library_id' => $library->id,
//                        'user_id' => $employee->user_id,
//                        'time_limit' => $validatedData['timeLimit'],
//                        'assigned_by' => $request->input('assigned_by'),
//                        'department_id' => $validatedData['department_id'],
//                        'employee_id' => $employee->id,
//                        'position_id' => $employee->designation_id,
//                    ]);
//                }
//            }
//            // Scenario 2: Department and Positions Selected
//            elseif (!empty($validatedData['department_id']) && !empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
//                $library->readAndSign()->delete();
//                $employees = DB::table('hrm_employees')
//                    ->where('department_id', $validatedData['department_id'])
//                    ->whereIn('designation_id', $validatedData['position_id'])
//                    ->get();
//
//                foreach ($employees as $employee) {
//                    ReadAndSign::create([
//                        'library_id' => $library->id,
//                        'user_id' => $employee->user_id,
//                        'time_limit' => $validatedData['timeLimit'],
//                        'assigned_by' => $request->input('assigned_by'),
//                        'department_id' => $validatedData['department_id'],
//                        'employee_id' => $employee->id,
//                        'position_id' => $employee->designation_id,
//                    ]);
//                }
//            }
//            // Scenario 3: Department, Positions, and Employees Selected
//            elseif (!empty($validatedData['department_id']) && !empty($validatedData['position_id']) && !empty($validatedData['employee_id'])) {
//                $library->readAndSign()->delete();
//                foreach ($validatedData['employee_id'] as $employeeId) {
//                    $employee = DB::table('hrm_employees')->where('id', $employeeId)->first();
//                    if ($employee) {
//                        ReadAndSign::create([
//                            'library_id' => $library->id,
//                            'user_id' => $employee->user_id,
//                            'time_limit' => $validatedData['timeLimit'],
//                            'assigned_by' => $request->input('assigned_by'),
//                            'department_id' => $validatedData['department_id'],
//                            'employee_id' => $employee->id,
//                            'position_id' => $employee->designation_id,
//                        ]);
//                    }
//                }
//            } else {
//                dd('Conditions not met for ReadAndSign creation', $validatedData);
//            }
//
//            return redirect()->route('admin.library.index')->with('success', 'Library added successfully');
//
//
//
//        } catch (\Exception $e) {
//            DB::rollback();
//            dd('Failed to save Library and associated Read and Sign data. Error: ' . $e->getMessage());
//        }
//    }


    public function storeLibrary(Request $request)
    {
        dd($request->all());
        $name = Auth::user()->name;

//            // Validate the incoming request data
//            $validatedData = $request->validate([
//                'location' => 'required|array',
//                'name' => 'required|string',
//                'abbr' => 'nullable|string',
//                'folder_id' => 'required_without:new_folder|nullable|integer',
//                'new_folder' => 'required_without:folder_id|nullable|string',
//                'type' => 'nullable|string',
//                'issue_date' => 'required|date',
//                'effective_date' => 'nullable|date',
//                'edition' => 'nullable|string',
//                'details' => 'nullable|string',
//                'timeLimit' => 'nullable|date_format:Y-m-d\TH:i',
//                'department_id' => 'nullable|integer',
//                'position_id' => 'nullable|array',
//                'employee_id' => 'nullable|array',
//                'id' => 'nullable|integer',
//            ]);
//
//            // Prepare the library data
//            $libraryData = [
//                'name' => $validatedData['name'],
//                'abbr' => $validatedData['abbr'] ?? null,
//                'type' => $validatedData['type'] ?? null,
//                'issue_date' => $validatedData['issue_date'],
//                'effective_date' => $validatedData['effective_date'] ?? null,
//                'edition_no' => $validatedData['edition'] ?? null,
//                'details' => $validatedData['details'] ?? null,
//            ];
//
//            // Handle folder creation or selection
//            $folderId = $validatedData['folder_id'];
//            if (!is_null($validatedData['new_folder'])) {
//                $folder = LibraryClosure::create([
//                    'name' => $validatedData['new_folder'],
//                    'parent_id' => $folderId,
//                ]);
//                $folderId = $folder->id;
//            }
//
//            $libraryData['folder_id'] = $folderId;
//
//            // Create or update the library record
//            if ($request->filled('id')) {
//                $library = Library::findOrFail($request->input('id'));
//                $library->update(array_merge($libraryData, ['folder_id' => $folderId], ['updated_by_user' => $name]));
//            } else {
//                $library = Library::create(array_merge($libraryData, ['folder_id' => $folderId], ['created_by_user' => $name]));
//            }
//
//            // Save the library locations
//            $library->libraryLocations()->delete(); // Remove existing locations
//            foreach ($validatedData['location'] as $locationId) {
//                LibraryLocation::create([
//                    'library_id' => $library->id,
//                    'location_id' => $locationId,
//                ]);
//            }
//
//            // Handle Read and Sign assignments based on the conditions
//            $library->readAndSign()->delete(); // Clear existing assignments
//
//            $employees = collect();
//
//            if (!empty($validatedData['department_id'])) {
//                // Scenario 1: Only Department Selected
//                if (empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
//                    $employees = DB::table('hrm_employees')
//                        ->where('department_id', $validatedData['department_id'])
//                        ->get();
//                }
//                // Scenario 2: Department and Positions Selected
//                elseif (!empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
//                    $employees = DB::table('hrm_employees')
//                        ->where('department_id', $validatedData['department_id'])
//                        ->whereIn('designation_id', $validatedData['position_id'])
//                        ->get();
//                }
//                // Scenario 3: Department, Positions, and Employees Selected
//                elseif (!empty($validatedData['position_id']) && !empty($validatedData['employee_id'])) {
//                    $employees = DB::table('hrm_employees')
//                        ->whereIn('id', $validatedData['employee_id'])
//                        ->get();
//                }
//
//                foreach ($employees as $employee) {
//                    ReadAndSign::create([
//                        'library_id' => $library->id,
//                        'user_id' => $employee->user_id,
//                        'time_limit' => $validatedData['timeLimit'],
//                        'assigned_by' => $request->input('assigned_by'),
//                        'department_id' => $validatedData['department_id'],
//                        'employee_id' => $employee->id,
//                        'position_id' => $employee->designation_id,
//                    ]);
//                }
//            }

//        return redirect()->to('/Library')->with('success', 'Library added successfully');

        return redirect()->route('admin.library.index_main')->with('success', 'Library added successfully');


        // Redirect with success message
//            return redirect()->route('admin.library.index')->with('success', 'Library added successfully');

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

    function ReadAndSign_index(Request $request)
    {
        return view('pages.apps.library.innerScreen');

    }

    // function ReadAndSign_filter(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = ReadAndSign::join('hrm_employees', 'read_and_sign.user_id', '=', 'hrm_employees.user_id')
    //             ->join('departments', 'hrm_employees.department_id', '=', 'departments.id')
    //             ->join('positions', 'hrm_employees.designation_id', '=', 'positions.id')
    //             ->join('users as assignee', 'read_and_sign.user_id', '=', 'assignee.id')  // For the assigned user
    //             ->join('users as assigner', 'read_and_sign.assigned_by', '=', 'assigner.id')  // For the user who assigned
    //             ->select(
    //                 'read_and_sign.*',
    //                 'departments.name as department',
    //                 'positions.name as position',
    //                 'hrm_employees.name as staff',
    //                 'assigner.name as user_name'
    //             )
    //             ->get();

    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('department', function ($row) {
    //                 return $row->department;
    //             })
    //             ->addColumn('position', function ($row) {
    //                 return $row->position;
    //             })
    //             ->addColumn('staff', function ($row) {
    //                 return $row->staff;
    //             })
    //             ->addColumn('user_name', function ($row) {  // Show the name of the user who assigned the task
    //                 return $row->user_name;
    //             })
    //             ->addColumn('created_at', function ($row) {
    //                 return $row->created_at;  // Show the creation date/time
    //             })
    //             ->make(true);
    //     }
    // }
    function ReadAndSign_filter(Request $request)
    {
        if ($request->ajax()) {
            $data = ReadAndSign::join('hrm_employees', 'read_and_sign.user_id', '=', 'hrm_employees.user_id')
                ->join('users', 'users.id', '=', 'hrm_employees.user_id')
                ->join('airports', 'airports.id', '=', 'users.airport_id') // Join with airports table
                ->join('departments', 'hrm_employees.department_id', '=', 'departments.id')
                ->join('positions', 'hrm_employees.designation_id', '=', 'positions.id')
                ->join('users as assignee', 'read_and_sign.user_id', '=', 'assignee.id')  // For the assigned user
                ->join('users as assigner', 'read_and_sign.assigned_by', '=', 'assigner.id')  // For the user who assigned
                ->select(
                    'read_and_sign.*',
                    // 'airports.name as station', // Use the name column from airports table
                    DB::raw("CONCAT(airports.icao_code, ' | ', airports.iata_code) as station"), // Concatenate icao_code and iata_code
                    'departments.name as department',
                    'positions.name as position',
                    'hrm_employees.name as staff',  // Assigned employee's name
                    'assigner.name as user_name',  // Get the name of the user who assigned the task
                    'read_and_sign.created_at'
                )
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('station', function ($row) {
                    return $row->station;
                })
                ->addColumn('department', function ($row) {
                    return $row->department;
                })
                ->addColumn('position', function ($row) {
                    return $row->position;
                })
                ->addColumn('staff', function ($row) {
                    return $row->staff;
                })
                ->addColumn('user_name', function ($row) {  // Show the name of the user who assigned the task
                    return $row->user_name;
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at;  // Show the creation date/time
                })
                ->make(true);
        }
    }



    public function getDepartments()
    {
        $departments = DB::table('departments')
            ->select('id', 'name')
            ->get();

        return response()->json($departments);
    }


    public function getPositionsByDepartment(Request $request)
    {
        $departmentId = $request->input('department_id');
        $positions = DB::table('positions')
            ->where('department_id', $departmentId)
            ->select('id', 'name')
            ->get();

        return response()->json($positions);
    }

    public function getEmployeesByPositions(Request $request)
    {
        $positionIds = $request->input('position_ids');
        $employees = DB::table('hrm_employees')
            ->whereIn('designation_id', $positionIds)
            ->select('id as id', 'name')
            ->get();

        return response()->json($employees);
    }

    public function openLibrary(){
        $airlines = Airline::with('folders.subfolders')->orderBy('name')->get();
        return view('pages.apps.library.OpenLibrary', compact('airlines'));
    }

    public function getDocuments(Request $request)
    {

        $folderId = $request->input('folder_id');
        $airlineId = $request->input('airline_id');

        // Fetch documents related to the folder
        $documents = Library::where('folder_id', $folderId)
            ->where('airline_id', $airlineId)
            ->get();

        return response()->json(['documents' => $documents]);

    }





}
