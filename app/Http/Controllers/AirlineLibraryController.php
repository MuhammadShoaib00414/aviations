<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Position;
use App\Models\HRM\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Library;
use App\Models\Admin\Document;
use App\Models\Admin\Department;
use App\Models\Admin\ReadAndSign;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\DB;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\LibraryClosure;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\LibraryLocation;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\HRM\Employee as HRMEmployee;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;

class AirlineLibraryController extends Controller
{
    protected $firebaseService;
    private EmployeePermissionService $employeePermissionService;
    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
        $this->employeePermissionService =  new EmployeePermissionService();
    }


    public function showAirlineLibrary($id)
    {
        $airline = Airline::with('folders.subfolders')->where('id', $id)->first();
        return view('pages.apps.airline-library.airlineLibrary', compact('airline'));
    }

    public function airlineLibraryIndex(Request $request, $id)
    {
        $folders = LibraryClosure::where('airline_id', $id)->get();
        $airline = Airline::where('id', $id)->first();
        return view('pages.apps.airline-library.index', compact('folders', 'airline'));
    }

    public function airlineLibraryList(Request $request)
    {


        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $airline_id = $request->input('airline');
        $selectedFolderId = $request->get('folder_id');

        if ($request->ajax()) {
            $libraries = DB::table('library')
                ->latest()
                ->leftJoin('read_and_sign', 'library.id', '=', 'read_and_sign.library_id')
                ->leftJoin('library_location', 'library.id', '=', 'library_location.library_id')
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
                ->where(function ($query) use ($AuthEmployeeAirportIds) {
                    $query->whereIn('library_location.location_id', $AuthEmployeeAirportIds)
                        ->orWhereNull('library_location.location_id');
                })
                ->groupBy('library.id');



            if ($selectedFolderId !== null) {
                $libraries->where('folder_id', $selectedFolderId);
            }



            $data = $libraries->get();


            foreach ($data as $library) {
                $library->read_and_sign = $library->is_signed ? '✔️' : '❌';

                $locations = LibraryLocation::where('library_id', $library->id)->whereIn('location_id', $AuthEmployeeAirportIds)->pluck('location_id')->toArray();
                $locationNames = Airport::whereIn('id', $locations)->get(['icao_code', 'iata_code']);
                $locationNames = $locationNames->map(function ($airport) {
                    return $airport->iata_code;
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
                ->addColumn('created_at', function ($row) {
                    return $row->created_at != null ? Carbon::parse($row->created_at)->format('Y-m-d H:i') : '';
                })
                ->addColumn('updated_at', function ($row) {
                    return $row->updated_at != null ? Carbon::parse($row->updated_at)->format('Y-m-d H:i') : '';
                })
                ->addColumn('uploaded_at', function ($row) {
                    return $row->uploaded_at != null ? Carbon::parse($row->uploaded_at)->format('Y-m-d H:i') : '';
                })
                ->addColumn('actions', function ($row) {
                    $editUrl = route('admin.edit-airline-library', $row->id);
                    $buttons = [];
                    // Check if the user has permission to edit
                    if (auth()->user()->can('Airline Detail Library Edit')) {
                        $buttons[] = '<button class="editBtn w-45px" onclick="window.location.href=\'' . $editUrl . '\'">Edit</button>';
                    }
                    // Check if the user has permission to delete
                    if (auth()->user()->can('Airline Detail Library Delete')) {
                        $buttons[] = '<button class="deleteBtn w-45px" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    }
                    // Apply rounded rules
                    if (count($buttons) === 1) {
                        // Only one button → full rounded
                        $buttons[0] = str_replace('class="', 'class="rounded ', $buttons[0]);
                    } elseif (count($buttons) > 1) {
                        // Multiple → first rounded-start, last rounded-end
                        $buttons[0] = str_replace('class="', 'class="rounded-start ', $buttons[0]);
                        $buttons[count($buttons) - 1] = str_replace('class="', 'class="rounded-end ', $buttons[count($buttons) - 1]);
                    }
                    return implode('', $buttons);
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
    }

    public function addAirlineLibrary($id)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->whereIn('id', $AuthEmployeeAirportIds)
            ->where('handling_airport', 1)->orderBy('iata_code')
            ->get();


        $folders = LibraryClosure::where('airline_id', $id)
            ->whereDoesntHave('parent.airline')
            ->get();

        $airline = Airline::where('id', $id)->first();

        return view(
            'pages.apps.airline-library.add',
            compact('locations', 'folders', 'airline')
        );
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $time_limit = null;
        if ($request->input('time_limit') != null) {
            $time_limit = date('Y-m-d H:i:s', $request->input('time_limit'));
        }


        $name = Auth::user()->name;

        //            // Validate the incoming request data
        $validatedData = $request->validate([
            'location' => 'required|array',
            'name' => 'required|string',
            'abbr' => 'nullable|string',
            'folder_id' => 'required_without:new_folder|nullable|integer',
            'new_folder' => 'required_without:folder_id|nullable|string',
            'type' => 'nullable|string',
            'issue_date' => 'required|date',
            'effective_date' => 'nullable|date',
            'edition' => 'nullable|string',
            'details' => 'nullable|string',
            'department_id' => 'nullable',
            'position_id' => 'nullable',
            'employee_id' => 'nullable',
            'id' => 'nullable|integer',
        ]);
        // Filter out 'select-all' from location array
        $validatedData['location'] = array_filter($validatedData['location'], function ($loc) {
            return $loc !== 'select-all';
        });

        // Prepare the library data
        $libraryData = [
            'airline_id' => $request->input('airline_id'),
            'name' => $validatedData['name'],
            'abbr' => $validatedData['abbr'] ?? null,
            'type' => $validatedData['type'] ?? null,
            'issue_date' => $validatedData['issue_date'],
            'effective_date' => $validatedData['effective_date'] ?? null,
            'edition_no' => $validatedData['edition'] ?? null,
            'details' => $validatedData['details'] ?? null,
        ];


        // Old Folder Id Save Here

        $OldFolderID = $validatedData['folder_id'];

        // Handle folder creation or selection
        $folderId = $validatedData['folder_id'];
        if (!is_null($validatedData['new_folder'])) {
            $folder = LibraryClosure::create([
                'name' => $validatedData['new_folder'],
                'parent_id' => $folderId,
                'airline_id' => $request->airline_id
            ]);
            $folderId = $folder->id;
        }
        $libraryData['folder_id'] = $folderId;

        // Create or update the library record
        if ($request->filled('id')) {
            $library = Library::findOrFail($request->input('id'));

            if ($request->toggleInputButton == "true") {
                if (!$request->hasFile('document') && $library->document == null) {
                    Flasher::addError('Document is required for Read & Sign.');
                    return response()->json([
                        'flasher' => Flasher::render(),
                        'success' => false,
                    ]);
                }
            }


            // Save User Activity Here
            $oldLocation = LibraryLocation::where('library_id', $library->id)->pluck('location_id')->ToArray();
            $oldairports = Airport::whereIn('id', $oldLocation)->pluck('iata_code')->toArray();
            $oldFolder = $library->folder_id != null ? LibraryClosure::find($library->folder_id) : null;
            $oldReadAndSign = ReadAndSign::where('library_id', $library->id)
                ->select('department_id', 'position_id', 'employee_id', 'time_limit')
                ->get();

            $departmentIds = $library->department_id != null ? json_decode($library->department_id) : [];
            $positionIds = $library->position_id != null ? json_decode($library->position_id) : [];
            $employeeIds = $oldReadAndSign->pluck('employee_id')->unique()->toArray();

            $olddepartments = Department::whereIn('id', $departmentIds)->pluck('name')->toArray();
            $oldpositions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
            $oldemployees = Employee::whereIn('id', $employeeIds)->pluck('name')->toArray();





            // Save User Activity Here
            $oldValues = [
                'Location' => implode(',', $oldairports),
                'Name' => ucwords($library->name),
                'ABBR' => $library->abbr ? $library->abbr : '',
                'Folder' => $oldFolder ? ucwords($oldFolder->name) : '',
                'New Folder' => '',
                'Type' => $library->type ? $library->type : '',
                'Issue Date' => $library->issue_date ? Carbon::parse($library->issue_date)->format('Y-m-d') : '',
                'Effective Date' => $library->effective_date ? Carbon::parse($library->effective_date)->format('Y-m-d') : '',
                'Read & Sign' => !empty($olddepartments) ? implode(',', $olddepartments) : '',
                'Position' => $oldpositions ? implode(',', $oldpositions) : '',
                'Employee' => $oldemployees ? implode(',', $oldemployees) : '',
                'Sign By' => !empty($oldReadAndSign) ?
                    ((isset($oldReadAndSign[0]['time_limit']) && $oldReadAndSign[0]['time_limit'] != null) ?
                        Carbon::parse($oldReadAndSign[0]['time_limit'])->format('Y-m-d') : '') : '',
                'Attachment' => $library->document != null ? '✅' : '❌',
                'Edition No' => $library->edition_no ? $library->edition_no : '',
                'Details/Notes' => $library->details ? ucwords($library->details) : ''
            ];

            $newairport = Airport::whereIn('id', $request->location)->pluck('iata_code')->toArray();
            $newlibraryClosure = LibraryClosure::find($OldFolderID);
            $newdepartment = $request->department_id != null && $request->department_id != "null" && !empty($request->department_id) ? Department::whereIn('id', $request->department_id)->pluck('name')->toArray() : null;
            $newposition =  $request->position_id != null && $request->position_id != "null" && !empty($request->position_id) ? Position::whereIn('id', $request->position_id)->pluck('name')->toArray() : null;
            $newReademployee = $request->employee_id != null && $request->employee_id != "null" && !empty($request->employee_id) ? Employee::whereIn('id', $request->employee_id)->pluck('name')->toArray() : null;


            $newValues = [
                'Location' => implode(',', $newairport),
                'Name' => ucwords($request->name),
                'ABBR' => $request->abbr ? $request->abbr : '',
                'Folder' => $newlibraryClosure ? ucwords($newlibraryClosure->name) : '',
                'New Folder' => $validatedData['new_folder'] ? ucwords($validatedData['new_folder']) : '',
                'Type' => $validatedData['type'] ? $validatedData['type'] : '',
                'Issue Date' => $validatedData['issue_date'] ?  Carbon::parse($validatedData['issue_date'])->format('Y-m-d') : '',
                'Effective Date' => $request->effective_date ? Carbon::parse($request->effective_date)->format('Y-m-d') : '',
                'Read & Sign' => !empty($newdepartment) ? implode(', ', $newdepartment) : '',
                'Position' => $newposition ? implode(',', $newposition) : '',
                'Employee' => $newReademployee ? implode(',', $newReademployee) : '',
                'Sign By' => $request->filled('timeLimit') ? Carbon::parse($request->timeLimit)->format('Y-m-d') : '',
                'Attachment' => $request->hasFile('document') ? '✅' : '❌',
                'Edition No' => $validatedData['edition'] ? $validatedData['edition'] : '',
                'Details/Notes' => $validatedData['details'] ? $validatedData['details'] : '',
            ];

            $changedValues = [];

            foreach ($newValues as $key => $newValue) {
                if ($oldValues[$key] != $newValue) {
                    $changedValues[] = [
                        'key' => $key,
                        'old_value' => $oldValues[$key],
                        'new_value' => $newValue
                    ];
                }
            }

            if (!empty($changedValues)) {
                $module = Module::where('name', 'Airline Detail Library')->first();


                $previousValues = [];
                $updatedValues = [];

                foreach ($changedValues as $change) {
                    $previousValues[] = [
                        'key' => $change['key'],
                        'value' => $change['old_value']
                    ];

                    $updatedValues[] = [
                        'key' => $change['key'],
                        'value' => $change['new_value']
                    ];
                }

                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => ucwords($request->name),
                        'airlineId' => $request->input('airline_id'),
                    ]
                );
            }


            $library->update(array_merge($libraryData, ['folder_id' => $folderId], ['updated_by_user' => $name]));
            $library->department_id = $request->department_id != null && $request->department_id != "null" && !empty($request->department_id) ? json_encode($request->department_id) : null;
            $library->position_id = $request->position_id != null && $request->position_id != "null" && !empty($request->position_id) ? json_encode($request->position_id) : null;
            $library->save();
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/attachment'), $filename);
                $library->document = $filename;
                $library->uploaded_at = now();
                $library->uploaded_by_user = $name;
                $library->save();
            }
        } else {
            if ($request->toggleInputButton == "true") {
                if (!$request->hasFile('document')) {
                    Flasher::addError('Document is required for Read & Sign.');
                    return response()->json([
                        'flasher' => Flasher::render(),
                        'success' => false,
                    ]);
                }
            }

            $library = Library::create(array_merge($libraryData, ['folder_id' => $folderId], ['created_by_user' => $name]));
            // dd($request->department_id);
            $library->department_id =  $request->department_id != null && $request->department_id != "null" && !empty($request->department_id) ? json_encode($request->department_id) : null;
            $library->position_id =  $request->position_id != null && $request->position_id != "null" && !empty($request->position_id) ? json_encode($request->position_id) : null;
            $library->save();

            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/attachment'), $filename);
                $library->document = $filename;
                $library->uploaded_at = now();
                $library->uploaded_by_user = $name;
                $library->save();
            }

            // Save User Activity Here

            $airport = Airport::whereIn('id', $request->location)->pluck('iata_code')->toArray();
            $libraryClosure = LibraryClosure::find($OldFolderID);

            $department = $request->department_id != null && $request->department_id != "null" && !empty($request->department_id)  ? Department::whereIn('id', $request->department_id)->pluck('name')->toArray() : null;
            $position = $request->position_id != null && $request->position_id != "null" && !empty($request->position_id) ? Position::whereIn('id', $request->position_id)->pluck('name')->toArray() : null;
            $Reademployee = $request->employee_id != null && $request->employee_id != "null" && !empty($request->employee_id) ? Employee::whereIn('id', $request->employee_id)->pluck('name')->toArray() : null;

            $CreatedValue = [
                ['key' => 'Location', 'value' => implode(', ', $airport)],
                ['key' => 'Name', 'value' => ucwords($request->name)],
                ['key' => 'ABBR', 'value' => $request->abbr ? $request->abbr : ''],
                ['key' => 'Folder', 'value' => $libraryClosure ? ucwords($libraryClosure->name) : ''],
                ['key' => 'New Folder', 'value' => $validatedData['new_folder'] ? ucwords($validatedData['new_folder']) : ''],
                ['key' => 'Type', 'value' => $validatedData['type'] ? $validatedData['type'] : ''],
                ['key' => 'Issue Date', 'value' =>  $validatedData['issue_date'] ?  Carbon::parse($validatedData['issue_date'])->format('Y-m-d') : ''],
                ['key' => 'Effective Date', 'value' => $validatedData['effective_date'] ?  Carbon::parse($validatedData['effective_date'])->format('Y-m-d') : ''],
                ['key' => 'Read & Sign', 'value' => isset($department) && !empty($department) ? implode(', ', $department) : ''],
                ['key' => 'Position', 'value' => isset($position) && !empty($position) ? implode(', ', $position) : ''],
                ['key' => 'Employee', 'value' => isset($Reademployee) && !empty($Reademployee) ? implode(', ', $Reademployee) : ''],
                ['key' => 'Sign by', 'value' => $request->timeLimit ? Carbon::parse($request->timeLimit)->format('Y-m-d') : ''],
                ['key' => 'Attachment', 'value' => $request->hasFile('document') ? '✅' : '❌'],
                ['key' => 'Edition No', 'value' => $validatedData['edition'] ? $validatedData['edition'] : ''],
                ['key' => 'Details/Notes', 'value' => $validatedData['details'] ? $validatedData['details'] : ''],

            ];

            $module = Module::where('name', 'Airline Detail Library')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($request->name),
                    'airlineId' => $request->input('airline_id'),
                ]
            );


            $user = auth()->user();
            $device_token = $user->fcm_token;

            $response = $this->firebaseService->sendNotification('Library', 'You Have Assigned a New Document to staff', $device_token);
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Library',
                'notification' => 'You Have Assigned a New Document to staff',
                'url' => url('/airline-library-index/' . $request->airline_id),
                'document' => null,
            ]);
            $employees = $request->employee_id != null && $request->employee_id != "null" && !empty($request->employee_id) ? HRMEmployee::whereIn('id', $request->employee_id)->get() : [];

            foreach ($employees as $employee) {
                $Nuser = User::where('id', $employee->user_id)->first();
                if ($Nuser) {
                    $device_token = $Nuser->fcm_token ?? null; // Ensure device_token exists
                    if ($device_token) {
                        $message = "A new document, {$request->name}, has been created. Please read and sign it before {$request->timeLimit}.";

                        $response = $this->firebaseService->sendNotification(
                            'Library',
                            $message,
                            $device_token
                        );
                        Notification::create([
                            'user_id' => $employee->user_id,
                            'title' => 'Library',
                            'notification' => $message,
                            // 'url' => url('/airline-library-index/' . $request->airline_id),
                            'url' => url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign',
                            'document' => null,
                        ]);
                    }
                }
            }
        }
        $request->all();

        // Save the library locations
        $library->libraryLocations()->delete(); // Remove existing locations
        foreach ($validatedData['location'] as $locationId) {
            LibraryLocation::create([
                'library_id' => $library->id,
                'location_id' => $locationId,
                'airline_id' => $request->airline_id
            ]);
        }

        // Handle Read and Sign assignments based on the conditions
        $library->readAndSign()->delete(); // Clear existing assignments

        $employees = collect();


        // if ($request->department_id != null && $request->department_id != "null" && !empty($validatedData['department_id'])) {
        //     // Scenario 1: Only Department Selected
        //     if ($request->position_id != null && $request->position_id != "null" && !empty($validatedData['position_id'])) {
        //         if ($request->employee_id != null && $request->employee_id != "null" && !empty($validatedData['employee_id'])) {
        //             $employees = DB::table('hrm_employees')
        //                 ->where('department_id', $validatedData['department_id'])
        //                 ->get();
        //         }
        //     }

        //     // Scenario 2: Department and Positions Selected
        //     elseif ($request->position_id != null && $request->position_id != "null" && !empty($validatedData['position_id'])) {
        //         if ($request->employee_id != null && $request->employee_id != "null" && !empty($validatedData['employee_id'])) {
        //             $employees = DB::table('hrm_employees')
        //                 ->where('department_id', $validatedData['department_id'])
        //                 ->whereIn('designation_id', $validatedData['position_id'])
        //                 ->get();
        //         }
        //     }
        //     // Scenario 3: Department, Positions, and Employees Selected
        //     elseif ($request->position_id != null && $request->position_id != "null" && !empty($validatedData['position_id'])) {
        //         if ($request->employee_id != null && $request->employee_id != "null" && !empty($validatedData['employee_id'])) {
        //             $employees = DB::table('hrm_employees')
        //                 ->whereIn('id', $validatedData['employee_id'])
        //                 ->get();
        //         }
        //     }




        //     if ($request->toggleInputButton == "true") {
        //         // dd($request->toggleInputButton);
        //         foreach ($employees as $employee) {
        //             ReadAndSign::create([
        //                 'library_id' => $library->id,
        //                 'user_id' => $employee->user_id,
        //                 'time_limit' => $time_limit,
        //                 'assigned_by' => $request->input('assigned_by'),
        //                 'department_id' => $employee->department_id,
        //                 'employee_id' => $employee->id,
        //                 'position_id' => $employee->designation_id,
        //             ]);
        //         }
        //     }
        // }

        if (!empty($validatedData['department_id']) && $validatedData['department_id'] !== "null") {

            // Scenario 1: Only Department Selected
            if ((empty($validatedData['position_id']) || $validatedData['position_id'] === "null") &&
                (empty($validatedData['employee_id']) || $validatedData['employee_id'] === "null")
            ) {

                $employees = DB::table('hrm_employees')
                    ->whereIn('department_id', (array)$validatedData['department_id'])
                    ->whereIn('airport_id', (array)$request->location)
                    ->get();
            }
            // Scenario 2: Department + Positions Selected
            elseif (
                !empty($validatedData['position_id']) && $validatedData['position_id'] !== "null" &&
                (empty($validatedData['employee_id']) || $validatedData['employee_id'] === "null")
            ) {

                $employees = DB::table('hrm_employees')
                    ->whereIn('department_id', (array)$validatedData['department_id'])
                    ->whereIn('designation_id', (array)$validatedData['position_id'])
                    ->whereIn('airport_id', (array)$request->location)
                    ->get();
            }
            // Scenario 3: All Three Selected
            elseif (!empty($validatedData['employee_id']) && $validatedData['employee_id'] !== "null") {
                $employees = DB::table('hrm_employees')
                    ->whereIn('id', (array)$validatedData['employee_id'])
                    ->get();
            }

            // Create records if toggle is on
            if ($request->toggleInputButton == "true") {
                foreach ($employees as $employee) {
                    ReadAndSign::create([
                        'library_id' => $library->id,
                        'user_id' => $employee->user_id,
                        'time_limit' => $time_limit,
                        'assigned_by' => $request->input('assigned_by'),
                        'department_id' => $employee->department_id,
                        'employee_id' => $employee->id,
                        'position_id' => $employee->designation_id,
                    ]);
                }
            }
        }


        Flasher::addSuccess('Library added');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }

    public function edit($id)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $airline = Library::where('id', $id)->select('airline_id')->first();

        $library = Library::with(['libraryLocations', 'readAndSign.user'])->findOrFail($id);
        // dd($library);
        $folders = LibraryClosure::where('airline_id', $airline->airline_id)
            ->whereDoesntHave('parent.airline')
            ->get();

        $departments = Department::select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        $positions = Position::select('id', 'name')->orderBy('name');
        $employees = Employee::select('id', 'name')->orderBy('name');
        $locations = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->whereIn('id', $AuthEmployeeAirportIds)
            ->where('handling_airport', 1)
            ->get();

        return view(
            'pages.apps.airline-library.edit',
            compact('library', 'folders', 'locations', 'employees', 'departments', 'positions', 'airline')
        );
    }

    public function get_Airlinefolders($id)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        $folders = LibraryClosure::where('airline_id', $id)->get();
        $airline = Airline::where('id', $id)->first();

        return view('pages.apps.airline-library.folder', compact(
            'folders',
            'airline'
        ));
    }

    public function airlineReadSign(Request $request, $id)
    {
        $airline = Airline::where('id', $id)->first();
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        if ($request->ajax()) {
            $airline_id = $id;
            $libraryIds = ReadAndSign::with('library')
                ->whereHas('library', function ($query) use ($airline_id) {
                    $query->where('airline_id', $airline_id);
                })
                ->pluck('library_id')
                ->unique();


            $data = Library::with('readAndSign', 'libraryLocations')
                ->whereHas('libraryLocations', function ($query) use ($AuthEmployeeAirportIds) {
                    $query->whereIn('location_id', $AuthEmployeeAirportIds);
                })
                ->whereIn('id', $libraryIds)
                ->get();



            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('library', function ($row) {
                    return $row->name;
                })
                ->addColumn('station', function ($row) use ($AuthEmployeeAirportIds) {
                    $locationIds = $row->libraryLocations->whereIn('location_id', $AuthEmployeeAirportIds)->pluck('location_id')->toArray();

                    $locationNames = Airport::whereIn('id', $locationIds)->get(['icao_code', 'iata_code']);
                    $locationNames = $locationNames->map(function ($airport) {
                        return $airport->iata_code;
                    })->toArray();
                    return implode(', ', $locationNames);
                })

                ->addColumn('view_staff', function ($row) {
                    $route_url = route('admin.viewAirlineStaff.index', ['id' => $row->id]);
                    return $route_url;
                })

                ->addColumn('department', function ($row) {
                    $department_id = $row->readAndSign->first()->department_id;
                    $department = DB::table('departments')->where('id', $department_id)->first();
                    return $department->name ?? '-';
                })
                ->addColumn('position', function ($row) {
                    $position_id = $row->readAndSign->first()->position_id;
                    $position = DB::table('positions')->where('id', $position_id)->first();
                    return $position->name ?? '-';
                })
                ->addColumn('staff', function ($row) {
                    $user_id = $row->readAndSign->first()->user_id;
                    $user = User::where('id', $user_id)->first();
                    return $user->name ?? '-';
                })
                ->addColumn('user_name', function ($row) {  // Show the name of the user who assigned the task
                    return $row->created_by_user ?? '-';
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('Y-m-d H:i');  // Show the creation date/time
                })
                ->rawColumns(['staff'])
                ->make(true);
        }

        return view('pages.apps.airline-library.read-sign', compact('airline'));
    }

    public function viewAirlineStaff(Request $request, $id)
    {


        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $library = Library::findOrFail($id);
        $readAndSign = ReadAndSign::where('library_id', $id)->with('user')->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        })->get();

        $departments = null;
        $positions = null;

        if ($library->department_id != null) {
            $departmentsIds = json_decode($library->department_id);
            $departments = Department::whereIn('id', $departmentsIds)->orderBy('name', 'asc')->pluck('name')->toArray();
        }

        if ($library->position_id != null) {
            $positions = json_decode($library->position_id);
            $positions = Position::whereIn('id', $positions)->orderBy('name', 'asc')->pluck('name')->toArray();
        }

        $libraryLocations = LibraryLocation::where('library_id', $library->id)->whereIn('location_id', $AuthEmployeeAirportIds)->pluck('location_id')->toArray();
        $LocationNames = Airport::whereIn('id', $libraryLocations)->orderBy('iata_code', 'asc')->pluck('iata_code')->toArray();

        $createdBy = $library->created_by_user;


        if ($request->ajax()) {
            return DataTables::of($readAndSign)
                ->addIndexColumn()
                ->addColumn('staff', function ($row) {
                    $employee = Employee::where('user_id', $row->user_id)->first();
                    $staff_url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]);
                    return [
                        'staff_url' => $staff_url,
                        'name' => $employee->name,
                    ];
                })
                ->addColumn('station', function ($row) {
                    $employee = $row->user->employee ?? null;
                    return $employee && $employee->airport ? '<div class="airport-option">' . '<span class="airport-option-iata">' . $employee->airport->iata_code . '</span> | ' . '<span class="airport-option-icao">' . $employee->airport->icao_code . '</span> </div>'  : '-';
                })
                ->addColumn('viewed_at', function ($row) {
                    if ($row->viewed_at) {
                        // Return tick mark and formatted date
                        return '✔️' . date('d M y H:i', strtotime($row->viewed_at));
                    } else {
                        // Return cross mark if not set
                        return '❌';
                    }
                })
                ->addColumn('signed_at', function ($row) {
                    if ($row->signed_at) {
                        // Return tick mark and formatted date
                        return '✔️' . date('d M y H:i', strtotime($row->signed_at));
                    } else {
                        // Return cross mark if not set
                        return '❌';
                    }
                })

                //                ->addColumn('status_color', function ($row) {
                //
                //                    if ($row->viewed_at && !$row->signed_at) {
                //                        return 'background-color: green;'; // Viewed but not signed
                //                    } elseif (!$row->viewed_at && !$row->signed_at) {
                //                        return 'background-color: pink;'; // Not viewed and not signed
                //                    } else {
                //                        return 'background-color: white;'; // Viewed and signed
                //                    }
                //                })
                ->addColumn('status_color', function ($row) {

                    if (!$row->viewed_at && !$row->signed_at) {
                        return 'bg-dangerr';
                    } elseif ($row->viewed_at && !$row->signed_at) {
                        return 'bg-successs';
                    } elseif ($row->viewed_at && $row->signed_at) {
                        return 'bg-whitee';
                    }
                })
                ->rawColumns(['staff', 'station', 'viewed_at', 'signed_at', 'status_color'])
                ->make(true);
        }

        return view('pages.apps.airline-library.view-staff', compact('library', 'departments', 'positions', 'LocationNames', 'createdBy'));
    }

    public function viewAirlineStaffFilter(Request $request, $id)
    {
        $library = Library::findOrFail($id);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $readAndSign = ReadAndSign::with(['user.employee.airport'])->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        })->where('library_id', $id)->pluck('user_id')->unique()->toArray();

        $departments = null;
        $positions = null;

        if ($library->department_id != null) {
            $departmentsIds = json_decode($library->department_id);
            $departments = Department::whereIn('id', $departmentsIds)->orderBy('name', 'asc')->pluck('name')->toArray();
        }

        if ($library->position_id != null) {
            $positions = json_decode($library->position_id);
            $positions = Position::whereIn('id', $positions)->orderBy('name', 'asc')->pluck('name')->toArray();
        }

        if (!empty($readAndSign)) {
            $employees = Employee::whereIn('user_id', $readAndSign)->pluck('name')->toArray();
        }

        $libraryLocations = LibraryLocation::where('library_id', $library->id)->whereIn('location_id', $AuthEmployeeAirportIds)->pluck('location_id')->toArray();
        $LocationNames = Airport::whereIn('id', $libraryLocations)->orderBy('iata_code', 'asc')->pluck('iata_code')->toArray();

        $createdBy = $library->created_by_user;

        $finalData = [];

        $maxLength = max(
            count($LocationNames),
            count($departments ?? []),
            count($positions ?? []),
            count($employees ?? [])

        );

        for ($i = 0; $i < $maxLength; $i++) {
            $row = [
                'station' => $LocationNames[$i] ?? '',
                'department' => $departments[$i] ?? '',
                'position' => $positions[$i] ?? '',
                'employee' => $employees[$i] ?? '',
                'created_by' => $createdBy ?? '',
            ];

            $finalData[] = $row;
        }

        return datatables()->of($finalData)->addIndexColumn()->toJson();
    }




    //    public function airline_folder_save(Request $request)
    //    {
    //
    //        $validatedData = $request->validate([
    //            'id' => 'nullable',
    //            'airline_id' => 'required|exists:airline,id',
    //            'name' => 'required|string|max:255',
    //            'description' => 'nullable',
    //            'parent_id' => 'nullable|exists:libraries_folders,id',
    //        ]);
    //
    //        try {
    //            if ($request->id !== null) {
    //                // Update the existing folder
    //                $folder = LibraryClosure::findOrFail($request->id);
    //                $oldParentId = $folder->parent_id;
    //                $folder->update($validatedData);
    //
    //                if ($oldParentId !== $validatedData['parent_id']) {
    //                    // Update subfolders if the parent folder is changed
    //                    $folder->subfolders()->update(['parent_id' => $validatedData['parent_id']]);
    //                }
    //
    //                $message = 'Folder updated';
    //            } else {
    //                // Create a new folder
    //                $folder = LibraryClosure::create($validatedData);
    //                $message = $request->filled('parent_id') ? 'Subfoldercreated' : 'Foldercreated';
    //            }
    //
    //            Flasher::addSuccess($message);
    //
    //            return response()->json([
    //                'success' => true,
    //                'message' => $message,
    //                'folder' => $folder,
    //            ], 201);
    //        } catch (\Exception $e) {
    //            Flasher::addError('Error saving folder: ' . $e->getMessage());
    //
    //            return response()->json([
    //                'success' => false,
    //                'message' => 'Error saving folder',
    //                'error' => $e->getMessage(),
    //            ], 500);
    //        }
    //    }

    public function airline_folder_save(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'nullable',
            'airline_id' => 'required|exists:airline,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:libraries_folders,id',
        ]);

        $airline = Airline::find($request->airline_id);
        try {
            if ($request->id !== null) {
                // Update the existing folder
                $folder = LibraryClosure::findOrFail($request->id);
                $oldParentId = $folder->parent_id;
                $folder->update($validatedData);

                if ($oldParentId !== $validatedData['parent_id']) {
                    // Update subfolders if the parent folder is changed

                    // Save User Activity Here

                    $oldParentFolder = $oldParentId ? LibraryClosure::find($oldParentId) : null;

                    $oldValues = [
                        'Parent Folder' => $oldParentFolder ? $oldParentFolder->name : 'N/A',
                        'Name' => $folder->name ? $folder->name : 'N/A',
                        'Description' => $folder->description ? $folder->description : 'N/A',
                    ];

                    $newParentFolder = $request->parent_id ? LibraryClosure::find($request->parent_id) : null;

                    $newValues = [
                        'Parent Folder' => $newParentFolder ? $newParentFolder->name : 'N/A',
                        'Name' => $request->name ? $request->name : 'N/A',
                        'Description' => $request->description ? $request->description : 'N/A',
                    ];


                    $changedValues = [];
                    foreach ($newValues as $key => $newValue) {
                        if ($oldValues[$key] != $newValue) {
                            $changedValues[] = [
                                'key' => $key,
                                'old_value' => $oldValues[$key],
                                'new_value' => $newValue
                            ];
                        }
                    }


                    if (!empty($changedValues)) {
                        $module = Module::where('name', 'Airline Detail Library Folder')->first();


                        $previousValues = [];
                        $updatedValues = [];

                        foreach ($changedValues as $change) {
                            $previousValues[] = [
                                'key' => $change['key'],
                                'value' => $change['old_value']
                            ];

                            $updatedValues[] = [
                                'key' => $change['key'],
                                'value' => $change['new_value']
                            ];
                        }

                        SaveUserActivity(
                            [
                                'moduleId' =>  $module->id,
                                'action' =>  'Updated',
                                'createdValue' =>  $previousValues,
                                'updatedValue' =>   $updatedValues,
                                'name' => $folder->name ? $folder->name : 'N/A',
                                'airlineId' => $airline->id,
                            ]
                        );
                    }
                    $folder->subfolders()->update(['parent_id' => $validatedData['parent_id']]);
                }

                $message = $request->filled('parent_id') ? 'Sub folder updated' : 'Folder updated';
            } else {
                // Create a new folder
                $folder = LibraryClosure::create($validatedData);

                // Save User Activity Here


                $ParentFolder = $request->filled('parent_id') ? LibraryClosure::find($request->parent_id) : null;

                $CreatedValue = [
                    ['key' => 'Parent Folder', 'value' =>  $ParentFolder ? $ParentFolder->name : 'N/A'],
                    ['key' => 'Folder Name', 'value' =>  $request->name ? $request->name : 'N/A'],
                    ['key' => 'Description', 'value' =>  $request->description ? $request->description : 'N/A'],
                ];

                $module = Module::where('name', 'Airline Detail Library Folder')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $request->name ? $request->name : '',
                        'airlineId' => $airline->id,
                    ]
                );


                $message = $request->filled('parent_id') ? 'Sub folder created' : 'Folder created';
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
            'document' => 'required',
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

        $CreatedValue = [
            ['key' => 'Message', 'value' =>  'Document Attachment Uploaded'],
        ];
        $module = Module::where('name', 'Airline Library Attachments')->first();
        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $library ? $library->name : '',
            ]
        );

        Flasher::addSuccess('Document Uploaded');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }

    public function delete_library($id)
    {

        $library = Library::findOrFail($id);

        // Save User Activity Here
        $module = Module::where('name', 'Airline Detail Library')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($library->name)
            ]
        );

        Document::where('library_id', $id)->delete();
        $library->delete();

        Flasher::addSuccess('Library deleted');

        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }
}
