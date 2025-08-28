<?php

namespace App\Http\Controllers;

use App\Models\Department;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\AirlineContact;
use App\Models\TelephoneDirectory;
use App\Models\ClientConfiguration;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;


class TelephoneDirectoryController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    public function indexMain(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $airlines = Airline::whereIn('id', $AuthEmployeeAirlineIds)->get();
        $airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->select('id', 'iata_code', 'icao_code', 'name')->where('handling_airport', 1)->get();
        $logo = ClientConfiguration::first();

        // Save User Page Visit Activity

        $module = Module::where('name', 'Telephone Directory')->first();

        SaveUserVisitActivity([
            'moduleId' =>  $module->id,
            'action' =>  'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        return view(
            'pages.apps.telephone-directory.index',
            compact('airlines', 'airports', 'logo')
        );
    }
    public function show($id)
    {
        try {
            $TelephoneDirectory = AirlineContact::findOrFail($id);
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Airline Number not found'], 404);
        }
    }
    public function store(Request $request)
    {
        // dd($request->all());
        try {
            $request->validate([
                'airline_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);
            AirlineContact::create([
                'airline_id' => $request->input('airline_id'),
                'name_department' => $request->input('contact_name'),
                'phone_no' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'airport_id' => $request->input('location'),
                'sita' => $request->input('sita'),
                'department' => $request->input('department_id')
            ]);
            Flasher::addSuccess('Airline Number successfully added!');
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }
    public function index(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Telephone Directory Airline')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);


            try {
                $instance = AirlineContact::query()
                    ->whereIn('airline_id', $AuthEmployeeAirlineIds)
                    ->whereIn('airport_id', $AuthEmployeeAirportIds)
                    ->orderBy('id', 'desc');
                return DataTables::of($instance)
                    ->addIndexColumn()
                    ->addColumn('airline_name', function ($row) {
                        return $row->airline->name ?? '--';
                    })
                    ->addColumn('airline_iata', function ($row) {
                        return $row->airline->iata ?? '--';
                    })
                    ->addColumn('location', function ($row) {
                        return $row->airport->iata_code ?? '--';
                    })
                    ->addColumn('name', function ($row) {
                        return $row->name_department ?? '--';
                    })
                    ->addColumn('department_name', function ($row) {
                        return $row->department ?? '--';
                    })
                    ->addColumn('phone_number', function ($row) {
                        return $row->phone_no ?? '--';
                    })
                    ->addColumn('email', function ($row) {
                        return $row->email ?? '--';
                    })
                    ->addColumn('sita', function ($row) {
                        return $row->sita ?? '--';
                    })
                    ->addColumn('actions', function ($row) {
                        $actions = '<div class="btn-group btn-group-sm" role="group">';

                        if (auth()->user()->can('Telephone Directory Airline Edit')) {
                            $actions .= '<button type="button" data-id="' . $row->id . '" href="' . route('admin.telephone-directory.edit', $row->id) . '" class="rounded-start editBtn text-nowrap w-45px editAirlineTelephone">Edit</button>';
                        }

                        if (auth()->user()->can('Telephone Directory Airline Delete')) {
                            $actions .= '<button type="button" class="deleteBtn deleteAirlineTelephone btn-disable text-nowrap rounded-end w-45px" data-url="' . route('admin.telephone-directory.delete-airline', $row->id) . '" data-id="' . $row->id . '">Delete</button>';
                        }

                        $actions .= '</div>';



                        return $actions;
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Data not found'], 404);
            }
        }
    }
    public function destroyAirline($id)
    {
        $TelephoneDirectory = AirlineContact::where('id', $id)->first();

        if (!$TelephoneDirectory) {
            Flasher::addError('Airline Number not found!');
            $flasher = Flasher::render();

            return response()->json([
                'success' => false,
                'flasher' => $flasher
            ], 404);
        }

        $TelephoneDirectory->delete();
        Flasher::addSuccess('Airline Number successfully deleted!');
        $flasher = Flasher::render();

        return response()->json([
            'success' => true,
            'flasher' => $flasher
        ]);
    }
    public function showdata($id)
    {
        $TelephoneDirectory = AirlineContact::findOrFail($id);

        return response()->json($TelephoneDirectory);
    }
    public function showDirectory($id)
    {
        $TelephoneDirectory = TelephoneDirectory::findOrFail($id);

        return response()->json($TelephoneDirectory);
    }
    public function updateAirline(Request $request)
    {

        try {
            $request->validate([
                'airline_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);

            $TelephoneDirectory = AirlineContact::findOrFail($request->AirlineNum_Id);
            $TelephoneDirectory->update([
                'airline_id' => $request->airline_id,
                'name_department' => $request->contact_name,
                'department' => $request->department_id,
                'phone_no' => $request->phone_number,
                'email' => $request->email,
                'airport_id' => $request->location,
                'sita' => $request->sita,
            ]);

            Flasher::addSuccess('Airline Number successfully updated!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ]);
        } catch (\Exception $e) {
            Flasher::addError('Error updating Airline Number.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
    public function showAirports($id)
    {
        try {
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Airport Number not found'], 404);
        }
    }
    public function storeAirports(Request $request)
    {
        try {
            $request->validate([
                'airport_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);
            $TelephoneDirectory = TelephoneDirectory::create([
                'airport_id' => $request->input('airport_id'),
                'department_id' => $request->input('department_id'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'location' => $request->input('location'),
                'type' => 'Airport'

            ]);
            Flasher::addSuccess('Airport Number successfully added!');
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }
    public function indexAirport(Request $request)
    {
        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);


        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Airport')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);

            try {
                $instance = TelephoneDirectory::query()
                    ->with(['airport'])
                    ->where('type', 'Airport')
                    ->whereIn('airport_id',$AuthEmployeeAirportIds) // Added this condition
                    ->orderBy('id', 'desc');
                return DataTables::of($instance)
                    ->addIndexColumn()
                    ->addColumn('airport_name', function ($row) {
                        return $row->airport->name ?? '--'; // Fetch airport name
                    })
                    ->addColumn('airport_iata', function ($row) {
                        return $row->airport->iata_code ?? '--'; // Fetch IATA code
                    })
                    ->addColumn('location_airport', function ($row) {
                        return $row->location ?? '--';
                    })
                    ->addColumn('department_name_airport', function ($row) {
                        return $row->department_id ?? '';
                    })
                    ->addColumn('phone_number_airport', function ($row) {
                        return $row->phone_number ?? '--';
                    })
                    ->addColumn('email_airport', function ($row) {
                        return $row->email ?? '--';
                    })
                    ->addColumn('actions', function ($row) {


                        $actions = '<div class="btn-group btn-group-sm" role="group">';

                        if (auth()->user()->can('Airport Edit')) {

                            $actions .= '<button type="button" data-id="' . $row->id . '"
                                        data-href="' . route('admin.telephone-directory.edit-airport', $row->id) . '"
                                        class="editBtn editAirportTelephone w-45px rounded-start">
                                        Edit
                                    </button>';
                        }


                        if (auth()->user()->can('Airport Delete')) {

                            $actions .= '<button type="button"
                                        class="deleteBtn deleteAirportTelephone w-45px rounded-end"
                                        data-url="' . route('admin.telephone-directory.delete-airport', $row->id) . '"
                                        data-id="' . $row->id . '">
                                        Delete
                                    </button>';
                        }

                        $actions .= '</div>';

                        return $actions;
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Data not found'], 404);
            }
        }
    }
    public function destroyAirports($id)
    {
        $TelephoneDirectory = TelephoneDirectory::where('id', $id)->first();

        if (!$TelephoneDirectory) {
            Flasher::addError('Airport Number not found!');
            $flasher = Flasher::render();

            return response()->json([
                'success' => false,
                'flasher' => $flasher
            ], 404);
        }

        $TelephoneDirectory->delete();
        Flasher::addSuccess('Airport Number successfully deleted!');
        $flasher = Flasher::render();

        return response()->json([
            'success' => true,
            'flasher' => $flasher
        ]);
    }
    public function updateAirports(Request $request, $id)
    {
        try {
            $request->validate([
                'airport_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);

            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            $TelephoneDirectory->update([
                'airport_id' => $request->airport_id,
                'department_id' => $request->department_id,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'location' => $request->location,
            ]);

            Flasher::addSuccess('Airport Number successfully updated!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ]);
        } catch (\Exception $e) {
            Flasher::addError('Error updating Airport Number.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
    public function showSupplier($id)
    {
        try {
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Supplier Number not found'], 404);
        }
    }
    public function storeSupplier(Request $request)
    {
        try {
            $request->validate([
                'supplier' => 'required|string',
                'supplier_name' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);
            $TelephoneDirectory = TelephoneDirectory::create([
                'supplier' => $request->input('supplier'),
                'supplier_name' => $request->input('supplier_name'),
                'department_id' => $request->input('department_id'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'location' => $request->input('location'),
                'type' => 'Supplier'

            ]);
            Flasher::addSuccess('Supplier Number successfully added!');
            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Flasher::addError('Validation error occurred.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->errors(),
            ], 422);
        }
    }
    public function indexSupplier(Request $request)
    {
        if ($request->ajax()) {
            // Save User Page Visit Activity

            $module = Module::where('name', 'Vendor / Suppliers')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);

            try {
                $instance = TelephoneDirectory::query()
                    ->where('type', 'Supplier') // Added this condition
                    ->orderBy('id', 'desc');
                return DataTables::of($instance)
                    ->addIndexColumn()
                    ->addColumn('supplier', function ($row) {
                        return $row->supplier ?? '--'; // Fetch airport name
                    })
                    ->addColumn('supplier_name', function ($row) {
                        return $row->supplier_name ?? '--'; // Fetch IATA code
                    })
                    ->addColumn('location_supplier', function ($row) {
                        return $row->location ?? '--';
                    })
                    ->addColumn('department_name_supplier', function ($row) {
                        return $row->department_id ?? '';
                    })
                    ->addColumn('phone_number_supplier', function ($row) {
                        return $row->phone_number ?? '--';
                    })
                    ->addColumn('email_supplier', function ($row) {
                        return $row->email ?? '--';
                    })
                    ->addColumn('actions', function ($row) {

                        $actions = '<div class="btn-group btn-group-sm" role="group">';

                        if (auth()->user()->can('Vendor / Suppliers Edit')) {

                            $actions .= '<button type="button" data-id="' . $row->id . '"
                                        data-href="' . route('admin.telephone-directory.edit-Supplier', $row->id) . '"
                                        class="editBtn editSupplierTelephone w-45px rounded-start">
                                        Edit
                                    </button>';
                        }

                        if (auth()->user()->can('Vendor / Suppliers Delete')) {

                            $actions .= '<button type="button"
                                        class="deleteBtn deleteSupplierTelephone w-45px rounded-end"
                                        data-url="' . route('admin.telephone-directory.delete-Supplier', $row->id) . '"
                                        data-id="' . $row->id . '">
                                        Delete
                                    </button>';
                        }

                        $actions .= '</div>';

                        return $actions;
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Data not found'], 404);
            }
        }
    }
    public function destroySupplier($id)
    {
        $TelephoneDirectory = TelephoneDirectory::where('id', $id)->first();

        if (!$TelephoneDirectory) {
            Flasher::addError('Supplier Number not found!');
            $flasher = Flasher::render();

            return response()->json([
                'success' => false,
                'flasher' => $flasher
            ], 404);
        }

        $TelephoneDirectory->delete();
        Flasher::addSuccess('Supplier Number successfully deleted!');
        $flasher = Flasher::render();

        return response()->json([
            'success' => true,
            'flasher' => $flasher
        ]);
    }
    public function updateSupplier(Request $request, $id)
    {
        try {
            $request->validate([
                'supplier' => 'required|string',
                'supplier_name' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);

            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            $TelephoneDirectory->update([
                'supplier' => $request->supplier,
                'supplier_name' => $request->supplier,
                'department_id' => $request->department_id,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'location' => $request->location,
            ]);

            Flasher::addSuccess('Supplier Number successfully updated!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ]);
        } catch (\Exception $e) {
            Flasher::addError('Error updating Supplier Number.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
}
