<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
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
use App\Models\ClientConfiguration;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\LibraryClosure;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\LibraryLocation;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LibraryController extends Controller
{
    protected $firebaseService;
    private EmployeePermissionService $employeePermissionService;


    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        // Save User Page Visit Activity

        if (!$request->ajax()) {
            $module = Module::where('name', 'Library List')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);
        }



        $locations = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();

        //        $folders = LibraryClosure::where('airline_id', null)->get();

        $folders = LibraryClosure::where('airline_id', null)
            ->orderByRaw("type = 'gsrm' DESC")
            ->get();

        $selectedFolderId = $request->get('folder_id');
        $logo = ClientConfiguration::first();

        $librariesQuery = Library::with(['readAndSign.user', 'libraryLocations'])
            ->where('airline_id', null)
            ->WhereHas('libraryLocations', function ($query) use ($AuthEmployeeAirportIds) {
                $query->whereIn('location_id', $AuthEmployeeAirportIds);
            });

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
            $locationNames = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $locationIds)->get(['icao_code', 'iata_code']);
            $locationNames = $locationNames->map(function ($airport) {
                return $airport->iata_code;
            })->toArray();

            // Display all location names instead of "All"
            $library->location = implode(', ', $locationNames);
        }

        if ($request->ajax()) {
            $folder = $selectedFolderId !== null ? LibraryClosure::find($selectedFolderId) : null;
            $module = Module::where('name', 'Library List')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path() . '/' . ($folder ? $folder->name : 'all'),
            ]);

            return DataTables::of($libraries)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    $LibName = '<div class=" w-200px ">' . $row->name . ' </div>';
                    return $LibName;
                })
                ->addColumn('location', function ($row) {
                    return $row->location;
                })
                ->addColumn('raw_name', function ($row) {
                    return $row->name; // for JS uses like data-name=""
                })
                ->addColumn('read_and_sign', function ($row) {
                    return $row->read_and_sign ?? 'x';
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at != null ? Carbon::parse($row->created_at)->format('Y-m-d H:i')    : '';
                })
                ->addColumn('uploaded_at', function ($row) {
                    return $row->uploaded_at != null ? Carbon::parse($row->uploaded_at)->format('Y-m-d H:i')    : '';
                })
                ->addColumn('updated_at', function ($row) {
                    return $row->updated_at != null ? Carbon::parse($row->updated_at)->format('Y-m-d H:i')    : '';
                })

                ->addColumn('actions', function ($row) {
                    $editUrl = route('admin.editLibrary', $row->id);

                    $buttons = [];

                    if (auth()->user()->can('Library List Edit')) {
                        $buttons[] = '<button class="editBtn w-45px" onclick="window.location.href=\'' . $editUrl . '\'">Edit</button>';
                    }
                    if (auth()->user()->can('Library List Delete')) {
                        $buttons[] = '<button class="deleteBtn w-45px" onclick="deleteLibrary(' . $row->id . ')">Delete</button>';
                    }

                    // Apply rounded classes
                    if (count($buttons) === 1) {
                        // Only one button → full rounded
                        $buttons[0] = str_replace('class="', 'class="rounded ', $buttons[0]);
                    } elseif (count($buttons) > 1) {
                        // Multiple buttons → first rounded-start, last rounded-end
                        $buttons[0] = str_replace('class="', 'class="rounded-start ', $buttons[0]);
                        $buttons[count($buttons) - 1] = str_replace('class="', 'class="rounded-end ', $buttons[count($buttons) - 1]);
                    }

                    return implode('', $buttons);
                })

                ->rawColumns(['actions', 'name'])
                ->make(true);
        }

        return view('pages.apps.library.Library', compact('logo', 'folders', 'locations', 'libraries'));
    }


    public function delete_library($id)
    {

        $library = Library::findOrFail($id);
        // Save User Activity Here
        $module = Module::where('name', 'Library List')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($library->name)
            ]
        );
        Document::where('library_id', $id)->delete();
        $library->delete();

        Flasher::addSuccess('Library deleted.');

        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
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


    public function editLibrary($id, Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $library = Library::with(['libraryLocations', 'readAndSign.user'])->findOrFail($id);

        // Save User Page Visit Activity

        $module = Module::where('name', 'Library List')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Edit',
            'ipAddress' => $request->ip(),
            'path' => 'edit-library/' . ($library ? $library->name : ''),
        ]);

        // dd($library);
        $folders = LibraryClosure::whereNull('airline_id')
            ->whereDoesntHave('parent.airline')
            ->get();

        $departments = Department::select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        $positions = Position::select('id', 'name')->orderBy('name');
        $employees = Employee::select('id', 'name')->orderBy('name');
        $locations = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')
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
                $parent_id = $request->parent_id;

                $folder = LibraryClosure::findOrFail($request->id);

                // Save User Activity Here

                $oldParentFolder = $folder->parent_id ? LibraryClosure::find($folder->parent_id) : null;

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

                    $module = null;
                    if ($folder->airline_id != null) {

                        $module = Module::where('name', 'Airline Detail Library Folder')->first();
                    } else {
                        $module = Module::where('name', 'Folder Structure')->first();
                    }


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
                            'airlineId' => $folder->airline_id != null ? $folder->airline_id : null,
                        ]
                    );
                }

                if ($parent_id == null) {
                    $folder->update($validatedData);
                    Flasher::addSuccess('Folder updated.');
                } else {
                    if ($parent_id) {

                        $folder->update([
                            'name' => $validatedData['name'],
                            'parent_id' => $parent_id,   // Update the parent ID if necessary
                            'description' => $request->description,
                        ]);

                        Flasher::addSuccess('Sub Folder updated.');
                    } else {
                        $folder->update($validatedData);
                        Flasher::addSuccess('Folder updated.');
                    }
                }
            } else {
                $folder = LibraryClosure::create($validatedData);

                $libraryClosure = LibraryClosure::find($request->parent_id);


                $CreatedValue = [
                    ['key' => 'Parent Folder', 'value' => $libraryClosure != null ? ucwords($libraryClosure->name) : ''],
                    ['key' => 'Folder', 'value' => ucwords($validatedData['name'])],
                    ['key' => 'Description', 'value' => $request->filled('description') ? $request->description : ''],

                ];

                $module = Module::where('name', 'Folder Structure')->first();



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' => ucwords($validatedData['name'])
                    ]
                );


                Flasher::addSuccess('Folder created.');
            }
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
                'folder' => $folder,
            ]);
        } catch (\Exception $e) {
            Flasher::addError('An error occurred while saving the folder');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }


    public function show_library(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $locations = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)->orderBy('iata_code')
            ->get();

        // Save User Page Visit Activity

        $module = Module::where('name', 'Add Library')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'Create',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $folders = LibraryClosure::whereNull('airline_id')
            ->whereDoesntHave('parent.airline')
            ->get();
        $departments = Department::select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        // $users = User::select('id', 'name')->get();
        // return view('pages.apps.library.add-library', compact('folders', 'locations', 'users'));
        $employees = DB::table('hrm_employees')->select('user_id as id', 'name')->get();
        return view('pages.apps.library.add-library', compact('folders', 'locations', 'employees', 'departments'));
    }

    public function uploadDocument(Request $request)
    {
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
        $module = Module::where('name', 'Attachment')->first();
        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $library ? $library->name : '',
            ]
        );


        Flasher::addSuccess('Document Uploaded.');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
    }


    public function show_document($libraryId)
    {
        $library = Library::findOrFail($libraryId);

        if ($library->document) {
            $filePath = public_path('storage/attachment/' . $library->document);
            //             $library->doc_view = 'view';
            //
            //            $library->save();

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


    public function destroy_document($libraryId, Request $request)
    {

        $library = Library::findOrFail($libraryId);
        if ($library->document) {
            $filePath = public_path('storage/attachment/' . $library->document);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $library->document = null;
            $library->uploaded_at = null;
            $library->uploaded_by_user = null;
            $library->save();

            if ($request->flag == 'airline_library') {
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Document Attachment Deleted'],
                ];
                $module = Module::where('name', 'Airline Library Attachments')->first();
                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $library ? $library->name : '',
                    ]
                );
            } else if ($request->flag == 'admin_library') {
                $CreatedValue = [
                    ['key' => 'Message', 'value' =>  'Document Attachment Deleted'],
                ];
                $module = Module::where('name', 'Attachment')->first();
                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  $library ? $library->name : '',
                    ]
                );
            }

            Flasher::addSuccess('Document Removed.');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        }
    }
    public function get_folders(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        // Save User Page Visit Activity

        $module = Module::where('name', 'Folder Structure')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        //        $folders = LibraryClosure::whereNull('airline_id')->orderBy('name')->get();
        $folders = LibraryClosure::where('airline_id', null)
            ->orderByRaw("type = 'gsrm' DESC")
            ->get();

        return view('pages.apps.library.fold-structure', compact('folders'));
    }


    public function storeLibrary(Request $request)
    {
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
        $validatedData['location'] = array_filter($validatedData['location'], fn($id) => is_numeric($id));


        // Prepare the library data
        $libraryData = [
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
            ]);
            $folderId = $folder->id;
        }

        $libraryData['folder_id'] = $folderId;

        // Create or update the library record
        if ($request->filled('id')) {
            $library = Library::findOrFail($request->input('id'));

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
                'Position' => !empty($oldpositions) ? implode(',', $oldpositions) : '',
                'Employee' => !empty($oldemployees) ? implode(',', $oldemployees) : '',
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
                'Position' => !empty($newposition) ? implode(',', $newposition) : '',
                'Employee' => !empty($newReademployee) ? implode(',', $newReademployee) : '',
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
                $module = Module::where('name', 'Library List')->first();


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
                        'name' => ucwords($request->name)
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
                ['key' => 'Read & Sign', 'value' => !empty($department) ? implode(', ', $department) : ''],
                ['key' => 'Position', 'value' => !empty($position) ? implode(', ', $position) : ''],
                ['key' => 'Employee', 'value' => !empty($Reademployee) ? implode(', ', $Reademployee) : ''],
                ['key' => 'Sign by', 'value' => $request->timeLimit ? Carbon::parse($request->timeLimit)->format('Y-m-d') : ''],
                ['key' => 'Attachment', 'value' => $request->hasFile('document') ? '✅' : '❌'],
                ['key' => 'Edition No', 'value' => $validatedData['edition'] ? $validatedData['edition'] : ''],
                ['key' => 'Details/Notes', 'value' => $validatedData['details'] ? $validatedData['details'] : ''],

            ];

            $module = Module::where('name', 'Add Library')->first();



            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($request->name)
                ]
            );



            $user = auth()->user();
            $device_token = $user->fcm_token;
            $NotificationTimeLimit =  Carbon::parse($request->timeLimit)->format('d M y \a\t h:i A');
            $NotificationMessage = 'A new document titled ' . ucwords($libraryData['name']) . ' has been created. Please review and sign it by ' . $NotificationTimeLimit;

            $response = $this->firebaseService->sendNotification('Library', $NotificationMessage, $device_token);
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Library',
                'notification' => $NotificationMessage,
                'url' => url('/gsrm-library'),
                'document' => null,
            ]);
        }

        // Save the library locations
        $library->libraryLocations()->delete(); // Remove existing locations
        foreach ($validatedData['location'] as $locationId) {
            LibraryLocation::create([
                'library_id' => $library->id,
                'location_id' => $locationId,
            ]);
        }

        // Handle Read and Sign assignments based on the conditions
        $library->readAndSign()->delete(); // Clear existing assignments

        $employees = collect();

        // if ($request->department_id != null && $request->department_id != "null" && !empty($validatedData['department_id'])) {
        //     // Scenario 1: Only Department Selected

        //     if ($request->position_id == null && empty($validatedData['position_id']) && $request->employee_id == null && empty($validatedData['employee_id'])) {
        //         $employees = DB::table('hrm_employees')
        //             ->where('department_id', $validatedData['department_id'])
        //             ->get();
        //     }
        //     // Scenario 2: Department and Positions Selected
        //     elseif ($request->position_id != null && $request->position_id != "null" && !empty($validatedData['position_id'] && $request->employee_id == null && $request->employee_id == "null" && empty($validatedData['employee_id']))) {

        //         $employees = DB::table('hrm_employees')
        //             ->where('department_id', $validatedData['department_id'])
        //             ->whereIn('designation_id', $validatedData['position_id'])
        //             ->get();
        //     }
        //     // Scenario 3: Department, Positions, and Employees Selected
        //     elseif ($request->position_id != null && $request->position_id != "null" && !empty($validatedData['position_id'])) {
        //         if ($request->employee_id != null && $request->employee_id != "null" && !empty($validatedData['employee_id'])) {
        //             $employees = DB::table('hrm_employees')
        //                 ->whereIn('id', $validatedData['employee_id'])
        //                 ->get();
        //             dd($employees);
        //         }
        //     }

        //     if ($request->toggleInputButton == "true") {
        //         // dd($request->all());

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

        if ($request->department_id != null && $request->department_id != "null" && !empty($validatedData['department_id'])) {

            // Scenario 1: Only Department Selected
            if (empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
                $employees = DB::table('hrm_employees')
                    ->whereIn('department_id', $validatedData['department_id'])
                    ->whereIn('airport_id', $request->location)
                    ->get();
                // dd($employees->pluck('name')->toArray());
            }
            // Scenario 2: Department + Positions Selected
            elseif (!empty($validatedData['position_id']) && empty($validatedData['employee_id'])) {
                $employees = DB::table('hrm_employees')
                    ->whereIn('department_id', $validatedData['department_id'])
                    ->whereIn('designation_id', $validatedData['position_id'])
                    ->whereIn('airport_id', $request->location)
                    ->get();
            }
            // Scenario 3: All Three Selected
            elseif (!empty($validatedData['employee_id'])) {
                $employees = DB::table('hrm_employees')
                    ->whereIn('id', $validatedData['employee_id'])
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

        //        return redirect()->to('/Library')->with('success', 'Library added successfully');

        //        return redirect()->route('admin.library.index_main')->with('success', 'Library added successfully');

        Flasher::addSuccess('Library added.');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);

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

            // Save User Activity Here
            $module = null;
            if ($folder->airline_id != null) {
                $module = Module::where('name', 'Airline Detail Library Folder')->first();
            } else {

                $module = Module::where('name', 'Folder Structure')->first();
            }

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' => ucwords($folder->name),
                    'airlineId' => $folder->airline_id != null ? $folder->airline_id : null,

                ]
            );

            $deletedFolderIds = $this->getDescendantFolderIds($folder);
            $deletedFolderIds[] = $folder->id;

            Library::whereIn('folder_id', $deletedFolderIds)->delete();

            $this->deleteFolderRecursive($folder);

            Flasher::addSuccess('Folder Deleted.');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        } catch (\Exception $e) {
            Flasher::addError('An error occurred while deleting the folder');
            return response()->json([
                'flasher' => Flasher::render(),
                'success' => false,
                'error' => $e->getMessage(),
            ]);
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
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        if ($request->ajax()) {

            $data = Airline::whereIn('id', $AuthEmployeeAirlineIds)->with('country')->orderBy('name')->get();



            foreach ($data as $airline) {
                $libraryCount = Library::where('airline_id', $airline->id)->with('libraryLocations')->whereHas('libraryLocations', function ($query) use ($AuthEmployeeAirportIds) {
                    $query->whereIn('location_id', $AuthEmployeeAirportIds);
                })->count();



                $lastUpdated = Library::where('airline_id', $airline->id)->max('updated_at');
                $airline->document_count = $libraryCount;
                $airline->last_updated = $lastUpdated;
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('document_count', function ($airline) {
                    return $airline->document_count;
                })
                ->addColumn('picture', function ($row) {
                    $image_path = ($row->picture)
                        ? asset('storage/airline_img/' . $row->picture)
                        : asset('storage/airline_img/no_logo.png');

                    $route_url = url('airline-library-index', ['airlineId' => $row->id]);

                    return '<div class="btn-group btn-group-sm my-2" role="group">
                                <a href="' . $route_url . '#libraryTab"
                                   target="_blank"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="' . e($row->name) . '">
                                    <img src="' . $image_path . '" alt="' . e($row->name) . '"
                                         style="max-width: 80px; max-height: 35px;" />
                                </a>
                            </div>';
                })



                ->editColumn('icao', function ($row) {
                    return '<a href="' . url('airline-library-index', ['id' => $row->id]) . '">' . ($row->icao ?: '--') . '</a>';
                })
                ->editColumn('iata', function ($row) {
                    return '<a href="' . url('airline-library-index', ['id' => $row->id]) . '">' . ($row->iata ?: '--') . '</a>';
                })
                ->addColumn('last_updated', function ($airline) {
                    return $airline->last_updated ? Carbon::parse($airline->last_updated)->format('Y-m-d H:i') : '--';
                })
                ->rawColumns(['picture',  'icao', 'iata'])
                ->make(true);
        }

        return view('pages.apps.library.Library');
    }

    function ReadAndSign_index(Request $request)
    {
        // Save User Page Visit Activity

        $module = Module::where('name', 'Read & Sign')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view('pages.apps.library.innerScreen');
    }

    function ReadAndSign_filter(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);



        if ($request->ajax()) {
            $libraryIds = ReadAndSign::with('library')
                ->whereHas('library', function ($query) use ($request) {
                    $query->whereNull('airline_id'); // Filter for null airline_id
                })
                ->pluck('library_id')
                ->unique(); // Ensure uniqueness of library IDs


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
                    $locationIds = $row->libraryLocations->pluck('location_id')->toArray();

                    $locationNames = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereIn('id', $locationIds)->get(['icao_code', 'iata_code']);
                    $locationNames = $locationNames->map(function ($airport) {
                        return $airport->iata_code;
                    })->toArray();
                    return implode(', ', $locationNames);
                })

                ->addColumn('view_staff', function ($row) {
                    $route_url = route('admin.viewStaff.index', ['id' => $row->id]);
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
                    return $row->created_at ? Carbon::parse($row->created_at)->format('Y-m-d H:i') : '';  // Show the creation date/time
                })
                ->make(true);
        }
    }

    public function viewStaff($id, Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $library = Library::findOrFail($id);
        $readAndSign = ReadAndSign::with(['user.employee.airport'])->where('library_id', $id)->with('user')->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        })->get();

        if (!$request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Read & Sign')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'read-&-sign/view-staff/' . ($library ? $library->name : ''),
            ]);
        }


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
            // Save User Page Visit Activity

            $module = Module::where('name', 'Read & Sign')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'read-&-sign/view-staff/' . ($library ? $library->name : '') . '/staff',
            ]);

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
                // ->addColumn('station', function ($row) {
                //     $locationIds = LibraryLocation::where('library_id', $row->library_id)->pluck('location_id')->toArray();
                //     $locationNames = Airport::whereIn('id', $locationIds)->get(['icao_code', 'iata_code']);
                //     $locationNames = $locationNames->map(function ($airport) {
                //         return $airport->iata_code;
                //     })->toArray();
                //     return implode(', ', $locationNames);
                // })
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
                ->rawColumns(['staff', 'station', 'viewed_at', 'signed_at', 'status_color', 'station'])
                ->make(true);
        }

        return view('pages.apps.library.view-staff', compact('library', 'departments', 'positions', 'LocationNames', 'createdBy'));
    }

    public function viewAirlineStaffFilter(Request $request, $id)
    {
        $library = Library::findOrFail($id);

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $departments = null;
        $positions = null;
        $employees = null;
        $readAndSign = ReadAndSign::with(['user.employee.airport'])->whereHas('user', function ($query) use ($AuthEmployeeAirportIds) {
            $query->whereIn('airport_id', $AuthEmployeeAirportIds);
        })->where('library_id', $id)->pluck('user_id')->unique()->toArray();

        // Save User Page Visit Activity

        $module = Module::where('name', 'Read & Sign')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'read-&-sign/view-staff/' . ($library ? $library->name : '') . '/filter',
        ]);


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

    public function getDepartments()
    {
        $departments = Department::select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return response()->json($departments);
    }


    public function getPositionsByDepartment(Request $request)
    {
        $departmentIds = (array) $request->input('department_id');

        $positions = Position::whereIn('department_id', $departmentIds)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($positions);
    }

    public function getEmployeesByPositions(Request $request)
    {
        $positionIds = $request->input('position_ids');
        $airportsIds =  $request->filled('airportId') ? $request->airportId : [];
        $employees = Employee::where('deleted_at', null)
            ->whereIn('designation_id', $positionIds)

            ->select('id as id', 'name', 'airport_id');

        if (!empty($airportsIds)) {
            $employees->whereIn('airport_id', $airportsIds);
        }




        $employees = $employees->get();
        return response()->json($employees);
    }

    public function gsrmLibrary(Request $request)
    {
        $folders = LibraryClosure::whereNull('airline_id')->get();

        // Save User Page Activity

        $logo = ClientConfiguration::first();


        $module = Module::where('name', 'Library')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'library/' . ($logo != null && $logo->company_abbr != null ? $logo->company_abbr : '') . '-Library',
        ]);



        return view('pages.apps.library.gsrmLibrary', compact('folders'));
    }

    public function airLineLibrary(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        // Save User Page Visit Activity
        $module = Module::where('name', 'Library')->first();
        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'library/' . $request->path(),
        ]);

        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->with('folders.subfolders')->orderBy('name')->get();
        return view('pages.apps.library.airlineLibrary', compact('airlines'));
    }


    public function openLibrary(Request $request)
    {
        $folders = LibraryClosure::whereNull('airline_id')->get();
        $airlines = Airline::with('folders.subfolders')->orderBy('name')->get();
        $logo = ClientConfiguration::first();

        // Save User Page Visit Activity

        $module = Module::where('name', 'Library')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);


        return view('pages.apps.library.OpenLibrary', compact('logo', 'airlines', 'folders'));
    }

    // GSRM Document
    public function getGsrmDocuments(Request $request)
    {


        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folderId = $request->input('folder_id');
        $gsrm_document = Library::where('folder_id', $folderId)
            ->where('airline_id', null)
            ->get();

        // Save User Page Visit Activity
        $logo = ClientConfiguration::first();
        $module = Module::where('name', 'Library')->first();
        $folder = $folderId ? LibraryClosure::where('id', $folderId)->first() : null;
        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => '/library' . ($logo != null && $logo->company_abbr != null ? $logo->company_abbr : '') . '-Library/' . ($folder != null ? $folder->name : ''),
        ]);


        $document = $gsrm_document->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();


            if ($readsign) {
                if ($readsign->viewed_at) {
                    $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }
            } else {
                $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
            }

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });




        // Fetch read and sign documents related to the folder
        $readSignDocuments = Library::where('folder_id', $folderId)
            ->where('airline_id', null)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        $readSignDocument = $readSignDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign->viewed_at ?  date('d M y H:i', strtotime($readsign->viewed_at)) : null,
                'signed_at' => $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null,
            ];
        });



        return response()->json([
            'gsrm_document' => $document,
            'read_sign_documents' => $readSignDocument,
        ]);
    }


    // Airline Document
    public function getDocuments(Request $request)
    {
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folderId = $request->input('folder_id');
        $airlineId = $request->input('airline_id');

        // Fetch documents related to the folder
        $documents = Library::where('folder_id', $folderId)
            ->where('airline_id', $airlineId)
            ->get();

        $document = $documents->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();



            if ($document->doc_view) {
                $status = '<span class="badge w-60px d-block badge-success StatusBadge">Viewed</span>';
            } else {
                $status = '<span class="badge w-60px d-block badge-danger StatusBadge">Pending</span>';
            }



            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });



        // Fetch read and sign documents related to the folder and airline
        $readSignAirlineDocuments = Library::where('folder_id', $folderId)
            ->where('airline_id', $airlineId)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        $readSignAirlineDocument = $readSignAirlineDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign && $readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : '',
                'signed_at' => $readsign && $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : NULL,
            ];
        });


        return response()->json([
            'documents' => $document,
            'read_sign_airline_documents' => $readSignAirlineDocument
        ]);
    }


    public function updateLastViewedReadSign(Request $request)
    {
        $library_id = $request->read_id;
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;



        $readAndSign = ReadAndSign::where('library_id', $library_id)->where('employee_id', $employee_id)
            ->first();


        $library = Library::find($library_id);

        // Ensure the document exists and is not already marked
        if ($readAndSign) {
            $readAndSign->signed_at = now();
            $library->doc_view = 'yes';
            $library->signed_at = now();

            $readAndSign->save();
            $library->save();
            $user = auth()->user();
            $device_token = $user->fcm_token;
            $message = 'You have Signed the document ,' . $library->name . now();
            $response = $this->firebaseService->sendNotification('Library', $message, $device_token);
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Library',
                'notification' => $message,
                'url' => url('/airline-library-index/' . $library->airline_id),
                'document' => null,
            ]);

            $assigned_user = User::where('name', $library->created_by_user)->first();
            if ($assigned_user) {
                $device_tokenasigne = $assigned_user->fcm_token;
                $messageassignee = $user->name . ' Signed the document ,' . $library->name . now();

                $response = $this->firebaseService->sendNotification('Library', $messageassignee, $device_tokenasigne);
                Notification::create([
                    'user_id' => $assigned_user->id,
                    'title' => 'Library',
                    'notification' => $messageassignee,
                    'url' => url('/airline-library-index/' . $library->airline_id),
                    'document' => null,
                ]);
            }
            Flasher::addSuccess('Document marked as viewed!');

            return response()->json([
                'flasher' => Flasher::render(),
                'success' => true,
            ]);
        }

        Flasher::addError('An error occurred while marking the document as viewed');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => false,
        ]);
    }

    public function updateLastViewDocument(Request $request)
    {


        $library_id = $request->id;

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $readAndSign = ReadAndSign::where('library_id', $library_id)->where('employee_id', $employee_id)
            ->first();

        // dd($employee_id);


        $library = Library::find($library_id);

        // Ensure the document exists and is not already marked
        if ($readAndSign) {
            $readAndSign->viewed_at = now();
            $library->doc_view = 'view';

            $readAndSign->save();
            $library->save();

            return response()->json([
                'success' => true,
                'view_at' => date('d M y H:i', strtotime(now())),
            ]);
        } else if ($library) {
            $library->doc_view = 'view';
            $library->save();

            return response()->json([
                'success' => true,

            ]);
        }
    }


    // Get All Gsrm Read and Sign Documents

    public function getAllGsrmReadSign(Request $request)
    {

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        // Save User Page Visit Activity
        $logo = ClientConfiguration::first();
        $module = Module::where('name', 'Library')->first();
        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => 'library' . ($logo != null && $logo->company_abbr != null ? $logo->company_abbr : '') . '-Library/Read-&-Sign',
        ]);

        $folderId = LibraryClosure::whereNull('airline_id')->get()->pluck('id');


        //        $libraryIds = ReadAndSign::with('library')
        //            ->whereHas('library', function ($query) use ($employee_id) {
        //                $query->whereNull('airline_id');
        //                $query->where('employee_id', $employee_id);
        //            })
        //            ->pluck('library_id')
        //            ->unique();
        //
        //        dd($libraryIds);
        //
        //
        //        $readAndSign = Library::whereIn('id', $libraryIds)->get();



        $readSignDocuments = Library::whereIn('folder_id', $folderId)
            ->where('airline_id', null)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();


        $readSign = $readSignDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();


            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign ? ($readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : null) : '-',
                'signed_at' => $readsign ? ($readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null) : '-',
            ];
        });

        return response()->json([
            'read_sign' => $readSign
        ]);
    }

    public function getAllAirlineReadSign(Request $request)
    {
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folder = LibraryClosure::whereNotNull('airline_id')->get();
        $folderId = $folder->pluck('id');

        $readAndSign = Library::whereIn('folder_id', $folderId)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        //        $libraryIds = ReadAndSign::with('library')
        //            ->whereHas('library', function ($query) use ($request) {
        //                $query->whereNotNull('airline_id');
        //            })
        //            ->pluck('library_id')
        //            ->unique(); // Ensure uniqueness of library IDs
        //
        //
        //
        //        $readAndSign = Library::with('readAndSign', 'libraryLocations')
        //            ->whereIn('id', $libraryIds)
        //            ->get();


        $readSign = $readAndSign->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign ? ($readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : null) : '-',
                'signed_at' => $readsign ? ($readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null) : '-',
            ];
        });

        return response()->json([
            'read_sign' => $readSign
        ]);
    }

    // Get Single Airline Read and Sign Documents
    public function getSingleAirlineReadSign(Request $request)
    {


        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $airline_id = $request->airline_id;

        // Fetch unique library IDs
        $libraryIds = ReadAndSign::with('library')
            ->whereHas('library', function ($query) use ($airline_id) {
                $query->where('airline_id', $airline_id);
            })
            ->pluck('library_id')
            ->unique();


        // Retrieve library data based on library IDs
        $readAndSign = Library::with('readAndSign', 'libraryLocations')
            ->whereIn('id', $libraryIds)
            ->get();

        // Map document data to return
        $readSign = $readAndSign->map(function ($document) use ($employee_id) {
            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign ? ($readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : null) : '-',
                'signed_at' => $readsign ? ($readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null) : '-',
            ];
        });

        return response()->json([
            'read_sign' => $readSign
        ]);
    }

    // Get GSRM Safety Document

    public function getGSRMSecurityDocuments(Request $request)
    {
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folder = LibraryClosure::where('type', 'gsrm')->first();
        $folderId = $folder->id;

        $gsrm_document = Library::where('folder_id', $folderId)
            ->where('airline_id', null)
            ->get();


        $document = $gsrm_document->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();


            if ($readsign) {
                if ($readsign->viewed_at) {
                    $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }
            } else {
                $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
            }

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });




        // Fetch read and sign documents related to the folder
        $readSignDocuments = Library::where('folder_id', $folderId)
            ->where('airline_id', null)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        $readSignDocument = $readSignDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign->viewed_at ?  date('d M y H:i', strtotime($readsign->viewed_at)) : null,
                'signed_at' => $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null,
            ];
        });



        return response()->json([
            'gsrm_document' => $document,
            'read_sign_documents' => $readSignDocument,
        ]);
    }

    // Get Single Airline Safety Document
    public function getAirlineSecurityDocuments(Request $request)
    {

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $airlineId = $request->input('airline_id');

        $folder = LibraryClosure::where('airline_id', $airlineId)->where('type', 'airline')->first();




        if ($folder == null) {
            return response()->json([
                'documents' => [],
                'read_sign_airline_documents' => []
            ]);
        } else {

            $folderId = $folder->id;
            // Fetch documents related to the folder
            $documents = Library::where('folder_id', $folderId)->where('airline_id', $airlineId)
                ->get();


            $document = $documents->map(function ($document) use ($employee_id) {

                $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();


                if ($readsign) {
                    if ($readsign->viewed_at) {
                        $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                    } else {
                        $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                    }
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }


                return [
                    'id' => $document->id,
                    'name' => $document->name,
                    'edition_no' => $document->edition_no,
                    'document' => $document->document,
                    'issue_date' => $document->issue_date,
                    'status' => $status,
                ];
            });


            // Fetch read and sign documents related to the folder and airline
            $readSignAirlineDocuments = Library::where('folder_id', $folderId)
                ->whereHas('readAndSign', function ($query) use ($employee_id) {
                    $query->where('employee_id', $employee_id);
                })
                ->get();

            $readSignAirlineDocument = $readSignAirlineDocuments->map(function ($document) use ($employee_id) {

                $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

                return [
                    'id' => $document->id,
                    'name' => $document->name,
                    'edition_no' => $document->edition_no,
                    'document' => $document->document,
                    'issue_date' => $document->issue_date,
                    'viewed_at' => $readsign && $readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : '',
                    'signed_at' => $readsign && $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : NULL,
                ];
            });


            return response()->json([
                'documents' => $document,
                'read_sign_airline_documents' => $readSignAirlineDocument
            ]);
        }
    }

    // Get All Airline Safety Document
    public function getAirlineAllSecurityDocuments()
    {
        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folder = LibraryClosure::whereNotNull('airline_id')->where('type', 'airline')->get();
        $folderId = $folder->pluck('id');




        // Fetch documents related to the folder
        $documents = Library::whereIn('folder_id', $folderId)
            ->get();



        $document = $documents->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();


            if ($readsign) {
                if ($readsign->viewed_at) {
                    $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }
            } else {
                $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
            }


            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });





        // Fetch read and sign documents related to the folder and airline
        $readSignAirlineDocuments = Library::whereIn('folder_id', $folderId)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        $readSignAirlineDocument = $readSignAirlineDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign && $readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : '',
                'signed_at' => $readsign && $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : NULL,
            ];
        });


        return response()->json([
            'documents' => $document,
            'read_sign_airline_documents' => $readSignAirlineDocument
        ]);
    }

    // Get All Airline Documents
    public function getAirlineAllDocuments()
    {

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folder = LibraryClosure::whereNotNull('airline_id')->get();
        $folderId = $folder->pluck('id');

        // Fetch documents related to the folder
        $documents = Library::whereIn('folder_id', $folderId)
            ->get();

        $document = $documents->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();

            if ($readsign) {
                if ($readsign->viewed_at) {
                    $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }
            } else {
                $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
            }

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });

        // Fetch read and sign documents related to the folder and airline
        $readSignAirlineDocuments = Library::whereIn('folder_id', $folderId)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();

        $readSignAirlineDocument = $readSignAirlineDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign && $readsign->viewed_at ? date('d M y H:i', strtotime($readsign->viewed_at)) : '',
                'signed_at' => $readsign && $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : NULL,
            ];
        });


        return response()->json([
            'documents' => $document,
            'read_sign_airline_documents' => $readSignAirlineDocument
        ]);
    }

    // Get All GSRM Document
    public function getAllGSRMDocuments(Request $request)
    {

        $user_id = Auth::user()->id;
        $employee_id = Employee::where('user_id', $user_id)->first()->id;

        $folderId = LibraryClosure::whereNull('airline_id')->get()->pluck('id');


        $gsrm_document = Library::whereIn('folder_id', $folderId)
            ->where('airline_id', null)
            ->get();


        $document = $gsrm_document->map(function ($document) use ($employee_id) {

            $readsign = ReadAndSign::where('library_id', $document->id)->where('employee_id', $employee_id)->first();


            if ($readsign) {
                if ($readsign->viewed_at) {
                    $status = '<span class="badge w-60px d-block badge-success">Viewed</span>';
                } else {
                    $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
                }
            } else {
                $status = '<span class="badge w-60px d-block badge-danger">Pending</span>';
            }

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'status' => $status,
            ];
        });




        // Fetch read and sign documents related to the folder
        $readSignDocuments = Library::whereIn('folder_id', $folderId)
            ->where('airline_id', null)
            ->whereHas('readAndSign', function ($query) use ($employee_id) {
                $query->where('employee_id', $employee_id);
            })
            ->get();



        $readSignDocument = $readSignDocuments->map(function ($document) use ($employee_id) {

            $readsign = $document->readAndSign->where('employee_id', $employee_id)->first();

            return [
                'id' => $document->id,
                'name' => $document->name,
                'edition_no' => $document->edition_no,
                'document' => $document->document,
                'issue_date' => $document->issue_date,
                'viewed_at' => $readsign->viewed_at ?  date('d M y H:i', strtotime($readsign->viewed_at)) : null,
                'signed_at' => $readsign->signed_at ? date('d M y H:i', strtotime($readsign->signed_at)) : null,
            ];
        });



        return response()->json([
            'gsrm_document' => $document,
            'read_sign_documents' => $readSignDocument,
        ]);
    }
}
