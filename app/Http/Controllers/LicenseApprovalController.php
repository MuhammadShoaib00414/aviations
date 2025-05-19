<?php

namespace App\Http\Controllers;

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
use Carbon\Carbon;

class LicenseApprovalController extends Controller
{
    public function index(Request $request)
    {
        $handling = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();
        $logo = ClientConfiguration::first();

        if ($request->ajax()) {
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
                    return $row->type == 'airline' ? 'Airline' : ($row->type == 'airport' ? 'Airport' : ($row->type == 'others' ? 'Others' : ($row->type == 'gsrm' ? 'GSRM' : '')));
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
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i:s') : '-';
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

            return redirect()->back()->with('success', 'License successfully created');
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

            return redirect()->back()->with('success', 'License updated successfully');
            //            return response()->json([
            //              'success' => 'License updated successfully'
            //            ]);
        } catch (\Exception $e) {
            // return redirect()->back()->with('error', 'License update failed');
        }
    }

    public function delete($id)
    {
        $license_approval = LicenseApproval::findOrFail($id);
        $license_approval->delete();
        return redirect()->back()->with('success', 'License approval deleted successfully');

        //        return redirect()->back()->with('success', 'License approval deleted successfully');
    }

    // Show airline Table Data
    public function airlineIndex(Request $request)
    {


        if ($request->ajax()) {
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
                    return $row->type == 'airline' ? 'Airline' : ($row->type == 'airport' ? 'Airport' : ($row->type == 'others' ? 'Others' : ($row->type == 'gsrm' ? 'GSRM' : '')));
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
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->type == 'airline' ? 'Airline' : ($row->type == 'airport' ? 'Airport' : ($row->type == 'others' ? 'Others' : ($row->type == 'gsrm' ? 'GSRM' : '')));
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
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->type == 'airline' ? 'Airline' : ($row->type == 'airport' ? 'Airport' : ($row->type == 'others' ? 'Others' : ($row->type == 'gsrm' ? 'GSRM' : '')));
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
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i:s') : '-';
                })

                ->rawColumns(['action', 'created_by', 'updated_by'])
                ->make(true);
        }
        return view('pages.apps.license-approval.index');
    }

    public function gsrmIndex(Request $request)
    {

        if ($request->ajax()) {
            $data = LicenseApproval::where('type', 'gsrm')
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
                    return $row->type == 'airline' ? 'Airline' : ($row->type == 'airport' ? 'Airport' : ($row->type == 'others' ? 'Others' : ($row->type == 'gsrm' ? 'GSRM' : '')));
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
                    return $row->created_by_time ? Carbon::parse($row->created_by_time)->format('Y-m-d H:i:s') : '-';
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
                    return $row->updated_by_time ? Carbon::parse($row->updated_by_time)->format('Y-m-d H:i:s') : '-';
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
                ->addColumn('action', function ($row) use ($mode) {
                    $editBtnId = 'editBtn_' . $row->id;
                    $deleteBtnId = 'deleteBtn_' . $row->id;
                    if ($mode === 'edit') {
                        $editButton = '';
                        $deleteButton = '';

                        // Check if the user has permission to edit
                        if (auth()->user()->can('Airline Detail Licence Approval Edit')) {
                            $editButton = '<button id="' . $editBtnId . '" class="px-2 py-1 w-125px rounded-start editLicenseBtn editBtn" ' .
                           'data-id="' . $row->services?->id . '" data-service-id="' . $row->services?->id. '">Edit/Attach Licenses</button>';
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



    public function fetchLicense($service_id)
    {
        $service = Service::find($service_id);
        $licenses = LicenseApproval::orderBy('name','asc')->get();
        return response()->json([
            'service' => $service,
            'licenses' => $licenses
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

        Flasher::addSuccess('License attached successfully!');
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
                $airlineLicense->delete();
            }

            Flasher::addSuccess('License removed successfully!');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => 'License remove failed']);
        }
    }
}
