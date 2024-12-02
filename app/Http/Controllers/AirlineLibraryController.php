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
use Flasher\Laravel\Facade\Flasher;

class AirlineLibraryController extends Controller
{

    public function index(Request $request)
    {
        $airline_id = $request->input('airline_id');
        $selectedFolderId = $request->get('folder_id');
        $search = $request->input('search');

        if ($request->ajax()) {
            $libraries = DB::table('library')
                ->leftJoin('read_and_sign', 'library.id', '=', 'read_and_sign.library_id')
                ->select(
                    'library.id',
                    DB::raw('MAX(library.name) as name'),
                    DB::raw('MAX(library.abbr) as abbr'),
                    DB::raw('MAX(library.details) as details'),
                    DB::raw('MAX(library.type) as type'),
                    DB::raw('MAX(library.folder_id) as folder_id'),
                    DB::raw('MAX(library.issue_date) as issue_date'),
                    DB::raw('MAX(library.effective_date) as effective_date'),
                    DB::raw('MAX(library.edition_no) as edition_no'),
                    DB::raw('MAX(library.created_by_user) as created_by_user'),
                    DB::raw('MAX(library.uploaded_at) as uploaded_at'),
                    DB::raw('MAX(library.updated_by_user) as updated_by_user'),
                    DB::raw('MAX(library.uploaded_by_user) as uploaded_by_user'),
                    DB::raw('MAX(library.document) as document'),
                    DB::raw('MAX(library.created_at) as created_at'), // Add this line
                    DB::raw('MAX(library.updated_at) as updated_at'), // Add this line
                    DB::raw('CASE WHEN COUNT(read_and_sign.id) > 0 THEN 1 ELSE 0 END AS is_signed')
                )
                ->where('library.airline_id', $airline_id)
                ->groupBy('library.id');

            if ($selectedFolderId !== null) {
                $libraries->where('folder_id', $selectedFolderId);
            }

            if (!empty($search)) {
                $libraries->where(function ($query) use ($search) {
                    $query->where('library.name', 'LIKE', "%{$search}%")
                        ->orWhere('library.abbr', 'LIKE', "%{$search}%")
                        ->orWhere('library.type', 'LIKE', "%{$search}%")
                        ->orWhere('library.details', 'LIKE', "%{$search}%")
                        ->orWhere('library.edition_no', 'LIKE', "%{$search}%");
                });
            }

            $data = $libraries->get();

            foreach ($data as $library) {
                $library->read_and_sign = $library->is_signed ? '✔️' : '';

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
                    $buttons = '';

                    // Check if the user has permission to edit
                    if (auth()->user()->can('Airline Detail Library Edit')) {
                        $buttons .= '<button class="editBtn rounded-start w-45px" id="editLib" data-id="' . $row->id . '" data-details=\'' . json_encode($row) . '\'>Edit</button>';
                    }

                    // Check if the user has permission to delete
                    if (auth()->user()->can('Airline Detail Library Delete')) {
                        $buttons .= '<button class="deleteBtn rounded-end w-45px" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    }

                    return $buttons;
                })

                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('pages.apps.airlines.partials.airline.airline_library');
    }

    function ReadAndSign_index(Request $request)
    {
        return view('pages.apps.airlines.partials.airline.airline_library');
    }

    function ReadAndSign_filter(Request $request)
    {
        if ($request->ajax()) {
            $airline_id = $request->input('airline_id'); // Assuming you pass airline_id in the request
            // dd($airline_id);
            $data = ReadAndSign::join('hrm_employees', 'read_and_sign.user_id', '=', 'hrm_employees.user_id')
                ->join('users', 'users.id', '=', 'hrm_employees.user_id')
                ->join('airports', 'airports.id', '=', 'users.airport_id') // Join with airports table
                ->join('departments', 'hrm_employees.department_id', '=', 'departments.id')
                ->join('positions', 'hrm_employees.designation_id', '=', 'positions.id')
                ->join('users as assignee', 'read_and_sign.user_id', '=', 'assignee.id')  // For the assigned user
                ->join('users as assigner', 'read_and_sign.assigned_by', '=', 'assigner.id')  // For the user who assigned
                ->join('library', 'read_and_sign.library_id', '=', 'library.id') // Join with library table
                ->select(
                    'read_and_sign.*',
                    DB::raw("CONCAT(airports.icao_code, ' | ', airports.iata_code) as station"), // Concatenate icao_code and iata_code
                    'departments.name as department',
                    'positions.name as position',
                    'hrm_employees.name as staff',  // Assigned employee's name
                    'assigner.name as user_name',  // Get the name of the user who assigned the task
                    'read_and_sign.created_at'
                )
                ->where('library.airline_id', $airline_id) // Filter by the airline_id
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
                // Update the existing folder
                $folder = LibraryClosure::findOrFail($request->id);
                $oldParentId = $folder->parent_id;
                $folder->update($validatedData);

                if ($oldParentId !== $validatedData['parent_id']) {
                    // Update subfolders if the parent folder is changed
                    $folder->subfolders()->update(['parent_id' => $validatedData['parent_id']]);
                }

                $message = 'Folder updated successfully';
            } else {
                // Create a new folder
                $folder = LibraryClosure::create($validatedData);
                $message = $request->filled('parent_id') ? 'Subfolder successfully created' : 'Folder successfully created';
            }

            Flasher::addSuccess($message);

            return response()->json([
                'success' => true,
                'message' => $message,
                'folder' => $folder,
            ], 201);

        } catch (\Exception $e) {
            Flasher::addError('Error saving folder: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error saving folder',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function upload_document(Request $request)
    {


        $request->validate([
            'airline_id' => 'required|exists:airline,id',
            'document' => 'required|mimes:pdf,doc,docx|max:2048',
            'library_id' => 'required|exists:library,id',
        ]);


        $user = Auth::user();
        $library = Library::findOrFail($request->input('library_id'));

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/attachment'), $filename);
            $library->document = $filename;
        }

        $library->uploaded_at = now();
        $library->uploaded_by_user = $user->name;
        $library->save();


        Flasher::addSuccess('Document Uploaded successfully!');
        return response()->json([
            'flasher' =>Flasher::render(),
            'success' => true,
        ]);







    }


//    public function editLibrary($id)
//    {
//        // Fetch the library with its associated locations
//        $library = Library::with('libraryLocations')->where('id', $id)->first();
//
//
//        // Extract the selected location IDs and add it to the library object
//        $selectedLocations = $library->libraryLocations->pluck('location_id')->toArray();
//
//        $readAndSign = DB::table('read_and_sign')
//            ->leftJoin('departments', 'read_and_sign.department_id', '=', 'departments.id')
//            ->leftJoin('positions', 'read_and_sign.position_id', '=', 'positions.id')
//            ->leftJoin('hrm_employees', 'read_and_sign.employee_id', '=', 'hrm_employees.id')
//            ->select('read_and_sign.*', 'positions.name as position_name', 'hrm_employees.first_name', 'hrm_employees.last_name')
//            ->where('read_and_sign.library_id', $id)
//            ->get();
//
//        dd($readAndSign);
//
//
//        return response()->json([
//            'library' => $library,
//            'selected_locations' => $selectedLocations,
//            'read_and_sign' => $readAndSign,
//        ]);
//    }

    public function editLibrary($id)
    {
        // Fetch the library with its associated locations
        $library = Library::with('libraryLocations')->where('id', $id)->first();

        // Extract the selected location IDs and add it to the library object
        $selectedLocations = $library->libraryLocations->pluck('location_id')->toArray();

        // Fetch the read and sign data along with department and time
        $readAndSign = DB::table('read_and_sign')
            ->leftJoin('departments', 'read_and_sign.department_id', '=', 'departments.id')
            ->leftJoin('positions', 'read_and_sign.position_id', '=', 'positions.id')
            ->leftJoin('hrm_employees', 'read_and_sign.employee_id', '=', 'hrm_employees.id')
            ->select(
                'read_and_sign.*',
                'departments.name as department_name', // Added department name
                'read_and_sign.time_limit', // Time limit
                'positions.name as position_name',
                'hrm_employees.first_name',
                'hrm_employees.last_name'
            )
            ->where('read_and_sign.library_id', $id)
            ->get();

        return response()->json([
            'library' => $library,
            'selected_locations' => $selectedLocations,
            'read_and_sign' => $readAndSign,
        ]);
    }



//    public function library_save(Request $request)
//    {
//        dd($request->all());
//        $name = Auth::user()->name;
//
//        try {
//            // Validate the request data
//            $validatedData = $request->validate([
//                'airline_id' => 'required|exists:airline,id',
//                'location' => 'required|array',
//                'name' => 'required|string|max:255',
//                'abbr' => 'nullable|string|max:10',
//                'folder_id' => 'required',
//                'type' => 'nullable|string|max:50',
//                'issue_date' => 'required|date',
//                'effective_date' => 'nullable|date',
//                'edition' => 'nullable|string|max:20',
//                'details' => 'nullable|string',
//                'timeLimit' => 'nullable|date',
//                'department_id' => 'nullable|integer',
//                'position_id' => 'nullable|array',
//                'employee_id' => 'nullable|array',
//                'id' => 'nullable|integer',
//            ]);
//
//            // Prepare library data for create or update
//            $libraryData = [
//                'airline_id' => $validatedData['airline_id'],
//                'name' => $validatedData['name'],
//                'abbr' => $validatedData['abbr'] ?? null,
//                'type' => $validatedData['type'] ?? null,
//                'issue_date' => $validatedData['issue_date'],
//                'effective_date' => $validatedData['effective_date'] ?? null,
//                'edition_no' => $validatedData['edition'] ?? null,
//                'created_by_user' => $name,
//                'details' => $validatedData['details'] ?? null,
//                'folder_id' => $validatedData['folder_id'],
//            ];
//
//            if ($request->filled('id')) {
//                $library = Library::findOrFail($request->input('id'));
//                $libraryData['updated_by_user'] = $name;
//                $library->update($libraryData);
//
//                //  Update Location
//                LibraryLocation::where('library_id', $library
//                ->id)->delete();
//                foreach ($validatedData['location'] as $locationId) {
//                    LibraryLocation::create([
//                        'library_id' => $library->id,
//                        'location_id' => $locationId,
//                    ]);
//                }
//
//                // Update Read and Sign
//                $employees = DB::table('hrm_employees')
//                    ->whereIn('id', $validatedData['employee_id'])
//                    ->get();
//
//                ReadAndSign::where('library_id', $library
//                ->id)->delete();
//                foreach ($employees as $employee) {
//                    ReadAndSign::create([
//                        'library_id' => $library->id,
//                        'user_id' => $employee->user_id,
//                        'time_limit' => $request->input('time_limit'),
//                        'assigned_by' => $request->input('assigned_by'),
//                        'department_id' => $validatedData['department_id'],
//                        'employee_id' => $employee->id,
//                        'position_id' => $employee->designation_id,
//                    ]);
//                }
//
//
//                Flasher::addSuccess('Library successfully updated!');
//            } else {
//                // Create a new library
//                $library = Library::create($libraryData);
//
//                // Create Locatiom
//                foreach ($validatedData['location'] as $locationId) {
//                    LibraryLocation::create([
//                        'library_id' => $library->id,
//                        'location_id' => $locationId,
//                    ]);
//                }
//
//                // Create Read and Sign
//                foreach ($employees as $employee) {
//                    ReadAndSign::create([
//                        'library_id' => $library->id,
//                        'user_id' => $employee->user_id,
//                        'time_limit' => $request->input('time_limit'),
//                        'assigned_by' => $request->input('assigned_by'),
//                        'department_id' => $validatedData['department_id'],
//                        'employee_id' => $employee->id,
//                        'position_id' => $employee->designation_id,
//                    ]);
//                }
//
//
//                Flasher::addSuccess('Library successfully added!');
//            }
//
//            // Handle library locations
//            if (!empty($validatedData['location'])) {
//                LibraryLocation::where('library_id', $library->id)->delete();
//                foreach ($validatedData['location'] as $locationId) {
//                    LibraryLocation::create([
//                        'library_id' => $library->id,
//                        'location_id' => $locationId,
//                    ]);
//                }
//            }
//
//
//
//
//            return response()->json([
//                'library' => $library,
//                'flasher' =>Flasher::render(),
//                'success' => true,
//            ]);
//
//
//        } catch (\Exception $e) {
//            Flasher::addError('No flight number found!');
//            return response()->json([
//                'flasher' =>Flasher::render(),
//                'success' => false,
//            ]);
//        }
//    }

    public function library_save(Request $request)
    {
        // Debugging: Uncomment for debugging inputs
        // dd($request->all());

        $name = Auth::user()->name;

        try {
            // Validate the request data
            $validatedData = $request->validate([
                'airline_id' => 'required|exists:airline,id',
                'location' => 'required|array',
                'name' => 'required|string|max:255',
                'abbr' => 'nullable|string|max:10',
                'folder_id' => 'required',
                'type' => 'nullable|string|max:50',
                'issue_date' => 'required|date',
                'effective_date' => 'nullable|date',
                'edition' => 'nullable|string|max:20',
                'details' => 'nullable|string',
                'time_limit' => 'nullable|date',
                'department_id' => 'nullable|integer',
                'position_id' => 'nullable|array',
                'employee_id' => 'nullable|array',
                'id' => 'nullable|integer',
            ]);

            // Prepare library data
            $libraryData = [
                'airline_id' => $validatedData['airline_id'],
                'name' => $validatedData['name'],
                'abbr' => $validatedData['abbr'] ?? null,
                'type' => $validatedData['type'] ?? null,
                'issue_date' => $validatedData['issue_date'],
                'effective_date' => $validatedData['effective_date'] ?? null,
                'edition_no' => $validatedData['edition'] ?? null,
                'details' => $validatedData['details'] ?? null,
                'folder_id' => $validatedData['folder_id'],
                'created_by_user' => $name,
            ];

            // Check if the library is being updated or created
            if ($request->filled('id')) {
                $library = Library::findOrFail($validatedData['id']);
                $libraryData['updated_by_user'] = $name;
                $library->update($libraryData);

                Flasher::addSuccess('Library successfully updated!');
            } else {
                $library = Library::create($libraryData);
                Flasher::addSuccess('Library successfully added!');
            }

            // Update or create locations
            LibraryLocation::where('library_id', $library->id)->delete();
            foreach ($validatedData['location'] as $locationId) {
                LibraryLocation::create([
                    'library_id' => $library->id,
                    'location_id' => $locationId,
                ]);
            }

            // Update or create Read and Sign records if employees are provided
            if (!empty($validatedData['employee_id'])) {
                ReadAndSign::where('library_id', $library->id)->delete();
                $employees = DB::table('hrm_employees')
                    ->whereIn('id', $validatedData['employee_id'])
                    ->get();

                foreach ($employees as $employee) {
                    ReadAndSign::create([
                        'library_id' => $library->id,
                        'user_id' => $employee->user_id,
                        'time_limit' => $validatedData['time_limit'] ?? null,
                        'assigned_by' => $request->input('assigned_by'),
                        'department_id' => $validatedData['department_id'] ?? null,
                        'employee_id' => $employee->id,
                        'position_id' => $employee->designation_id ?? null,
                    ]);
                }
            }

            // Return a success response
            return response()->json([
                'library' => $library,
                'flasher' => Flasher::render(),
                'success' => true,
            ]);

        } catch (\Exception $e) {
            // Log the exception if needed for debugging
            // Log::error($e);

            Flasher::addError('An error occurred while saving the library.');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
            ]);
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

            $library = Library::findOrFail($id);
            Document::where('library_id', $id)->delete();
            $library->delete();

            Flasher::addSuccess('Library deleted successfully!');

            return response()->json([
                'flasher' =>Flasher::render(),
                'success' => true,
            ]);

    }


}
