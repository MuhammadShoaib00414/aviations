<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\HRM\Employee;
use App\Models\Position;
use App\Models\Admin\Sla;
use Illuminate\Http\Request;
use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\ClientConfiguration;
use Flasher\Laravel\Facade\Flasher;
use App\Models\Admin\AirlineLicense;
use App\Models\Admin\LicenseApproval;
use App\Models\LicenseLog;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class LicenseApprovalController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }



    public function index(Request $request)
    {

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);

        $handling = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
        $logo = ClientConfiguration::first();

        // Save User Page Visit Activity

        if (!$request->ajax()) {
            $module = Module::where('name', 'License Approval')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);
        }


        if ($request->ajax()) {
            $module = Module::where('name', 'License List')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/licence-approval/List',
            ]);

            $data = LicenseApproval::orderBy('name', 'ASC')->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('position_name', function ($row) {
                    $positionIds = json_decode($row->position_id);
                    if ($positionIds) {
                        $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
                        return implode(', ', $positions);
                    } else {
                        return '-';
                    }
                })

                ->addColumn('type', function ($row) {
                    return ucwords($row->type);
                })

                ->addColumn('airport_name', function ($row) {
                    $airportIds = $row->airport_ids; // Already an array, no need for json_decode()

                    if (!empty($airportIds)) {
                        $airports = Airport::whereIn('id', $airportIds)->pluck('iata_code')->toArray();
                        return implode(', ', $airports);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('service_name', function ($row) {
                    $serviceIds = json_decode($row->service_id);
                    if ($serviceIds) {
                        $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();
                        return implode(', ', $services);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('created_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })
                ->addColumn('created_by_time', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                })

                ->addColumn('updated_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('updated_by_time', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }

        return view('pages.apps.license-approval.index', compact('handling', 'logo'));
    }

    public function getPositions()
    {
        $positions = Position::orderBy('name', 'ASC')->get();
        return response()->json(['positions' => $positions]);
    }

    public function getServices()
    {
        $services = Service::all();
        return response()->json(['services' => $services]);
    }

    public function LicenseApprovalSave(Request $request)
    {

        $airportIds = array_values(array_filter($request->aiports_ids, function ($value) {
            return $value !== "select-all";
        }));

        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $licenseApproval = new LicenseApproval();
            $licenseApproval->name = $request->name;
            $licenseApproval->abbr = $request->abbr;
            $licenseApproval->type = $request->type;
            $licenseApproval->airport_ids = $airportIds;
            $licenseApproval->require_position = $request->isPositionRequired ? true : false;
            $licenseApproval->position_id = json_encode($request->position_id);
            $licenseApproval->require_service = $request->isServiceRequired ? true : false;
            $licenseApproval->service_id = json_encode($request->service_id);
            $licenseApproval->notification = $request->notification ? true : false;
            $licenseApproval->created_by = auth()->user()->id;
            $licenseApproval->created_by_time = now();
            $licenseApproval->save();

            // Save User Activity Here
            $CreatedValue = [
                ['key' => 'Name', 'value' => ucwords($request->name)],
                ['key' => 'ABBR', 'value' => $request->abbr],
                ['key' => 'Type', 'value' => ucwords($request->type)],


            ];

            if (!empty($airportIds)) {
                $airports = Airport::whereIn('id', $airportIds)->pluck('iata_code')->toArray();
                $CreatedValue[] = [
                    'key' => 'Airports',
                    'value' => implode(', ', $airports)
                ];
            }

            if ($request->isPositionRequired) {
                $positionIds = $request->position_id;
                $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();

                $CreatedValue[] = [
                    'key' => 'Positions',
                    'value' => implode(', ', $positions)
                ];
            }

            if ($request->isServiceRequired) {
                $serviceIds = $request->service_id;
                $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();

                $CreatedValue[] = [
                    'key' => 'Services',
                    'value' => implode(', ', $services)
                ];
            }

            $module = Module::where('name', 'License Approval')->first();


            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Created',
                    'createdValue' =>  $CreatedValue,
                    'name' => ucwords($request->name)
                ]
            );

            return redirect()->back()->with('success', 'License created');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'License creation failed');
        }
    }

    public function edit($id)
    {
        try {

            $license = LicenseApproval::findOrFail($id);
            $positions = Position::select('id', 'name')->orderBy('name', 'asc')->get();
            $services = Service::select('id', 'name', 'abbr')->get();

            $license->position_id = is_array($license->position_id)
                ? $license->position_id
                : json_decode($license->position_id, true);

            $license->service_id = is_array($license->service_id)
                ? $license->service_id
                : json_decode($license->service_id, true);


            return response()->json([
                'license' => $license,
                'positions' => $positions,
                'services' => $services,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'License not found');
        }
    }

    public function update(Request $request, $id)
    {


        $airportIds = array_values(array_filter($request->airportids, function ($value) {
            return $value !== "select-all";
        }));
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {

            $license_approval = LicenseApproval::findOrFail($id);

            // User Activity Store Here
            $oldValues = [
                'Name' => ucwords($license_approval->name),
                'ABBR' => $license_approval->abbr,
                'Type' => ucwords($license_approval->type)

            ];

            if (!empty($license_approval->airport_ids)) {
                $oldairports = Airport::whereIn('id', $license_approval->airport_ids)->pluck('iata_code')->toArray();
                $oldValues['Airports'] = implode(', ', $oldairports);
            }


            if ($license_approval->require_position) {
                $oldpositionIds = json_decode($license_approval->position_id);
                $oldpositions = Position::whereIn('id', $oldpositionIds)->pluck('name')->toArray();
                $oldValues['Positions'] = implode(', ', $oldpositions);
            }


            if ($license_approval->require_service) {
                $oldserviceIds = json_decode($license_approval->service_id);
                $oldservices = Service::whereIn('id', $oldserviceIds)->pluck('abbr')->toArray();
                $oldValues['Services'] = implode(', ', $oldservices);
            }




            $newValues = [
                'Name' => ucwords($request->name),
                'ABBR' => $request->abbr,
                'Type' => ucwords($request->type)

            ];

            if (!empty($airportIds)) {
                $newairports = Airport::whereIn('id', $airportIds)->pluck('iata_code')->toArray();
                $newValues['Airports'] = implode(', ', $newairports);
            }

            if ($request->isPositionRequired) {
                $newpositionIds = $request->position_id;
                $newpositions = Position::whereIn('id', $newpositionIds)->pluck('name')->toArray();
                $newValues['Positions'] = implode(', ', $newpositions);
            }

            if ($request->isServiceRequired) {
                $newserviceIds = $request->service_id;
                $newservices = Service::whereIn('id', $newserviceIds)->pluck('abbr')->toArray();
                $newValues['Services'] = implode(', ', $newservices);
            }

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
                $module = Module::where('name', 'License Approval')->first();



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


            $license_approval->name = $request->name;
            $license_approval->abbr = $request->abbr;
            $license_approval->type = $request->type;
            $license_approval->airport_ids = $airportIds;
            $license_approval->require_position = $request->isPositionRequired ? true : false;
            $license_approval->position_id = json_encode($request->position_id);
            $license_approval->require_service = $request->isServiceRequired ? true : false;
            $license_approval->service_id = json_encode($request->service_id);
            $license_approval->notification = $request->notification ?? false;
            $license_approval->updated_by = auth()->user()->id;
            $license_approval->updated_by_time = now();
            $license_approval->save();



            return redirect()->back()->with('success', 'License updated');
            //    return response()->json([
            //      'success' => 'License updated'
            //    ]);
        } catch (\Exception $e) {
            // return redirect()->back()->with('error', 'License update failed');
        }
    }

    public function delete($id)
    {
        $license_approval = LicenseApproval::findOrFail($id);
        $module = Module::where('name', 'License Approval')->first();

        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Deleted',
                'name' => ucwords($license_approval->name),
            ]
        );

        $license_approval->delete();
        return redirect()->back()->with('success', 'License approval deleted');

        //        return redirect()->back()->with('success', 'License approval deleted');
    }

    // Show airline Table Data
    public function airlineIndex(Request $request)
    {


        if ($request->ajax()) {

            $module = Module::where('name', 'License Airline')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/licenses-approval/airline',
            ]);

            $data = LicenseApproval::where('type', 'airline')->orderBy('name', 'ASC')->get();
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('position_name', function ($row) {
                    $positionIds = json_decode($row->position_id);
                    if ($positionIds) {
                        $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
                        return implode(', ', $positions);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('service_name', function ($row) {
                    $serviceIds = json_decode($row->service_id);
                    if ($serviceIds) {
                        $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();
                        return implode(', ', $services);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('type', function ($row) {
                    return ucwords($row->type);
                })
                ->addColumn('created_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })
                ->addColumn('created_by_time', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                })
                ->addColumn('updated_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })
                ->addColumn('updated_by_time', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }
        return view('pages.apps.license-approval.index');
    }

    // Show airport Table Data
    public function airportIndex(Request $request)
    {

        if ($request->ajax()) {


            $allowedAirportId = Airport::where('iata_code', $request->selected_airport)
                ->pluck('id')
                ->first();

            $module = Module::where('name', 'License Airport')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/licenses-approval/airport/' . ($request->selected_airport != null ? $request->selected_airport : ''),
            ]);

            $data = LicenseApproval::where('type', 'airport')
                ->whereJsonContains('airport_ids', "$allowedAirportId") // Check if "337" exists inside JSON array
                ->orderBy('name', 'ASC')->get();
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('position_name', function ($row) {
                    $positionIds = json_decode($row->position_id);
                    if ($positionIds) {
                        $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
                        return implode(', ', $positions);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('airport_name', function ($row) use ($allowedAirportId) {
                    $airportIds = $row->airport_ids;
                    if (!empty($airportIds)) {
                        $filteredIds = array_intersect($airportIds, [$allowedAirportId]);
                        if (!empty($filteredIds)) {
                            return Airport::whereIn('id', $filteredIds)->pluck('iata_code')->implode(', ');
                        }
                    } else {
                        return '-';
                    }
                })
                ->addColumn('service_name', function ($row) {
                    $serviceIds = json_decode($row->service_id);
                    if ($serviceIds) {
                        $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();
                        return implode(', ', $services);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('type', function ($row) {
                    return ucwords($row->type);
                })
                ->addColumn('created_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('created_by_time', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                })

                ->addColumn('updated_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('updated_by_time', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }
        return view('pages.apps.license-approval.index');
    }

    // Show Other Type Table Index
    public function otherIndex(Request $request)
    {

        if ($request->ajax()) {
            $module = Module::where('name', 'License Others')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/licenses-approval/other',
            ]);

            $data = LicenseApproval::where('type', 'others')->orderBy('name', 'ASC')->get();
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('position_name', function ($row) {
                    $positionIds = json_decode($row->position_id);
                    if ($positionIds) {
                        $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
                        return implode(', ', $positions);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('service_name', function ($row) {
                    $serviceIds = json_decode($row->service_id);
                    if ($serviceIds) {
                        $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();
                        return implode(', ', $services);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('type', function ($row) {
                    return ucwords($row->type);
                })
                ->addColumn('created_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('created_by_time', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                })

                ->addColumn('updated_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('updated_by_time', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }
        return view('pages.apps.license-approval.index');
    }

    public function gsrmIndex(Request $request)
    {

        if ($request->ajax()) {
            $module = Module::where('name', 'License GSRM')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => 'admin/licenses-approval/company',
            ]);

            $data = LicenseApproval::whereNotIn('type', ['airline', 'airport', 'others'])
                ->orderBy('name', 'ASC')
                ->get();


            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('position_name', function ($row) {
                    $positionIds = json_decode($row->position_id);
                    if ($positionIds) {
                        $positions = Position::whereIn('id', $positionIds)->pluck('name')->toArray();
                        return implode(', ', $positions);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('service_name', function ($row) {
                    $serviceIds = json_decode($row->service_id);
                    if ($serviceIds) {
                        $services = Service::whereIn('id', $serviceIds)->pluck('abbr')->toArray();
                        return implode(', ', $services);
                    } else {
                        return '-';
                    }
                })
                ->addColumn('type', function ($row) {
                    return ucwords($row->type);
                })
                ->addColumn('created_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->created_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('created_by_time', function ($row) {
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i') : '-';
                })



                ->addColumn('updated_by', function ($row) {
                    $emp = \App\Models\Employee::where('user_id', $row->updated_by)->select('id', 'name')->first();
                    if ($emp) {
                        $url = route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($emp->id)]);
                        return '<a href="' . $url . '" target="_blank">' . e($emp->name) . '</a>';
                    }
                    return '-';
                })

                ->addColumn('updated_by_time', function ($row) {
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }
        return view('pages.apps.license-approval.index');
    }

    public function airlineLicenseIndex(Request $request, $id)
    {

        $mode = $request->mode;
        if ($request->ajax()) {
            // $data = Sla::where('airline_id', $id)->with('services')->get()->unique('service_id');
            $data = Sla::where('airline_id', $id)
                ->whereHas('services', function ($query) {
                    $query->whereNotNull('name')->where('name', '<>', '');
                })
                ->with(['services' => function ($query) {
                    $query->whereNotNull('name')->where('name', '<>', '');
                }])
                ->get()
                ->unique('service_id');


            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    return $row->services->name ?? '-';
                })
                ->addColumn('abbr', function ($row) {
                    return $row->services->abbr ?? '-';
                })
                ->addColumn('licence_name', function ($row) use ($id) {
                    $serviceIds = $row->services->id ?? null;
                    $attachLicense = AirlineLicense::where('service_id', $serviceIds)->where('airline_id', $id)->first();
                    if ($attachLicense) {
                        $licenseIds = json_decode($attachLicense->license_id, true);
                        if (is_array($licenseIds)) {
                            $licenses = LicenseApproval::whereIn('id', $licenseIds)->pluck('name')->toArray();
                            return implode(', ', $licenses);
                        }
                    }
                    return '-';
                })
                ->addColumn('action', function ($row) use ($mode, $id) {
                    $editBtnId = 'editBtn_' . $row->id;
                    $deleteBtnId = 'deleteBtn_' . $row->id;
                    if ($mode === 'edit') {
                        $editButton = '';
                        $deleteButton = '';

                        // Check if the user has permission to edit
                        if (auth()->user()->can('Airline Detail Licence Approval Edit')) {
                            $editButton = '<button id="' . $editBtnId . '" class="px-2 py-1 w-125px rounded-start editLicenseBtn editBtn" ' .
                                'data-id="' . $row->services?->id . '" data-airline="' . $id . '" data-service-id="' . $row->services?->id . '">Edit/Attach Licenses</button>';
                        }

                        // Check if the user has permission to delete
                        if (auth()->user()->can('Airline Detail Licence Approval Delete')) {
                            $deleteButton = '<button id="' . $deleteBtnId . '" class="px-2 py-1 w-125px rounded-end deleteBtn deleteLicenseBtn" ' .
                                'data-id="' . $row->services?->id . '">Detach All Licenses</button>';
                        }

                        return $editButton . $deleteButton;
                    }
                })
                ->rawColumns(['action'])

                ->make(true);
        }
    }



    public function fetchLicense(Request $request, $service_id)
    {
        $service = Service::find($service_id);
        $licenses = LicenseApproval::orderBy('name', 'asc')->get();

        $attachLicense =  $request->airlineId ? AirlineLicense::where('airline_id', $request->airlineId)->where('service_id', $service_id)->first() : null;
        $attachLiceses = $attachLicense != null && $attachLicense->license_id ? json_decode($attachLicense->license_id) : null;

        return response()->json([
            'service' => $service,
            'licenses' => $licenses,
            'attachLiceses' => $attachLiceses,
        ]);
    }

    public function attachLicense(Request $request)
    {

        $savedLicense = AirlineLicense::where('service_id', $request->service_id)
            ->where('airline_id', $request->airline_id)->first();

        if ($savedLicense) {
            $savedLicense->delete();
        }

        $attchLicense = new AirlineLicense();
        $attchLicense->license_id = json_encode($request->license_ids);
        $attchLicense->airline_id = $request->airline_id;
        $attchLicense->service_id = $request->service_id;
        $attchLicense->save();


        // Save User Activity Here

        $licenses = LicenseApproval::whereIn('id', $request->license_ids)->pluck('name')->toArray();
        $airline = Airline::find($request->airline_id);
        $service = Service::find($request->service_id);

        $CreatedValue = [
            ['key' => 'Airline', 'value' => $airline && $airline->name ? ucwords($airline->name) : ($airline->icao && $airline->iata ? strtoupper($airline->icao) . ' (' . strtoupper($airline->iata) . ')' : 'N/A')],
            ['key' => 'Service', 'value' => $service && $service->abbr ? ucwords($service->abbr) : 'N/A'],
            ['key' => 'Licenses', 'value' => $licenses ? implode(', ', $licenses) : 'N/A'],
        ];

        $module = Module::where('name', 'Airline Detail Licence Approval')->first();



        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>   $service && $service->abbr ? ucwords($service->abbr) : '',
                'airlineId' => $request->airline_id,
            ]
        );

        Flasher::addSuccess('License attached!');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }

    public function detachLicense($id)
    {

        try {
            $airlineLicense = AirlineLicense::where('service_id', $id)->first();
            if ($airlineLicense) {

                // Save User Activity Here

                $service = Service::find($airlineLicense->service_id);
                $module = Module::where('name', 'Airline Detail Licence Approval')->first();

                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Deleted',
                        'name' =>  $service && $service->abbr ? ucwords($service->abbr) : '',
                        'airlineId' => $airlineLicense->airline_id,
                    ]
                );

                $airlineLicense->delete();
            }

            Flasher::addSuccess('License removed!');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => 'License remove failed']);
        }
    }

   // License Log
    public function licenseLog()
    {
        $employees = Employee::select('id', 'name')->orderBy('name', 'asc')->get();
        $licenses = LicenseApproval::select('id', 'name')->orderBy('name', 'asc')->get();

        return view('pages.apps.license-approval.log', compact('employees', 'licenses'));
    }

    public function licenseLogData(Request $request)
    {
        $query = LicenseLog::query();

        if ($request->filled('employee')) {
            $query->where('employee', $request->employee);
        }

        // Filter by Date Range
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('date', [$request->from, $request->to]);
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by License
        if ($request->filled('license')) {
            $query->where('license', $request->license);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('date', function ($row) {
                return $row->date ? Carbon::parse($row->date)->format('d-M-Y') : '-'; })

            ->editColumn('dob', function ($row) {
                return $row->dob ? Carbon::parse($row->dob)->format('d-M-Y') : '-'; })

            ->editColumn('issue_date', function ($row) {
                return $row->issue_date ? Carbon::parse($row->issue_date)->format('d-M-Y') : '-'; })

            ->editColumn('expiry_date', function ($row) {
                return $row->expiry_date ? Carbon::parse($row->expiry_date)->format('d-M-Y') : '-'; })
            ->editColumn('attachment', function($row){
                if ($row->attachment) {
                    $url = asset('uploads/attach-license-document/' . $row->attachment);
                    return '<div class="btn-group btn-group-sm" role="group">
                        <a href="'.$url.'" target="_blank" class="blueBtn rounded-start w-90px">View</a>
                        <a href="'.$url.'" download class="downloadBtn rounded-end w-90px">Download</a>
                    </div>';
                }
                return '';
            })
            ->rawColumns(['attachment'])
            ->make(true);
    }


}
