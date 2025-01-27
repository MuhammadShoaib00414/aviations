<?php

namespace App\Http\Controllers;

use Flasher\Laravel\Facade\Flasher;

use App\Models\Department;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\TelephoneDirectory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;


class TelephoneDirectoryController extends Controller
{
    public function indexMain()
    {
        $departments = Department::all();
        $airlines = Airline::all();
        $airports = Airport::select('id', 'iata_code', 'icao_code', 'name')->where('handling_airport', 1)->get();


        return view(
            'pages.apps.telephone-directory.index',
            compact('airlines', 'departments', 'airports')
        );
    }
    public function show($id)
    {
        try {
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Airline Number not found'], 404);
        }
    }
    public function showAirline($id)
    {
        $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
        return response()->json($TelephoneDirectory);
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'airline_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);
            $TelephoneDirectory = TelephoneDirectory::create([
                'airline_id' => $request->input('airline_id'),
                'department_id' => $request->input('department_id'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
                'location' => $request->input('location'),
                'type' => 'Airline'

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
        if ($request->ajax()) {
            try {
                $instance = TelephoneDirectory::query()
                    ->with(['airline', 'department'])
                    ->where('type', 'Airline')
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
                        return $row->location ?? '--';
                    })
                    ->addColumn('department_name', function ($row) {
                        return $row->department->name ?? '--';
                    })
                    ->addColumn('phone_number', function ($row) {
                        return $row->phone_number ?? '--';
                    })
                    ->addColumn('email', function ($row) {
                        return $row->email ?? '--';
                    })
                    ->addColumn('actions', function ($row) {
                        $actions = '<div class="btn-group btn-group-sm" role="group">
                                        <button type="button" data-id="' . $row->id . '" href="' . route('admin.telephone-directory.edit', $row->id) . '" class="rounded-start editBtn text-nowrap w-45px editAirlineTelephone">Edit</button>
                                        <button type="button" class="deleteBtn deleteAirlineTelephone btn-disable text-nowrap rounded-end w-45px" data-url="' . route('admin.telephone-directory.delete-airline', $row->id) . '" data-id="' . $row->id . '">Delete</button>
                                    </div>';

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
        $TelephoneDirectory = TelephoneDirectory::where('id', $id)->first();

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
    public function editAirline($id)
    {
        $TelephoneDirectory = TelephoneDirectory::findOrFail($id);

        return response()->json($TelephoneDirectory);
    }
    public function updateAirline(Request $request, $id)

    {
        try {
            $request->validate([
                'airline_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string',
                'location' => 'required|string'
            ]);

            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            $TelephoneDirectory->update([
                'airline_id' => $request->airline_id,
                'department_id' => $request->department_id,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'location' => $request->location,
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
    public function showAirport($id)
    {
        $TelephoneDirectory = TelephoneDirectory::findOrFail($id); // Adjust the model name if different
        return response()->json($TelephoneDirectory);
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
        if ($request->ajax()) {
            try {
                $instance = TelephoneDirectory::query()
                    ->with(['airport', 'department'])
                    ->where('type', 'Airport') // Added this condition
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
                        return $row->department->name ?? '--';
                    })
                    ->addColumn('phone_number_airport', function ($row) {
                        return $row->phone_number ?? '--';
                    })
                    ->addColumn('email_airport', function ($row) {
                        return $row->email ?? '--';
                    })
                    ->addColumn('actions', function ($row) {
                        return '<div class="btn-group btn-group-sm" role="group">
                                    <button type="button" data-id="' . $row->id . '"
                                        data-href="' . route('admin.telephone-directory.edit-airport', $row->id) . '"
                                        class="editBtn editAirportTelephone rounded-start">
                                        Edit
                                    </button>
                                    <button type="button"
                                        class="deleteBtn deleteAirportTelephone"
                                        data-url="' . route('admin.telephone-directory.delete-airport', $row->id) . '"
                                        data-id="' . $row->id . '">
                                        Delete
                                    </button>
                                </div>';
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
    public function editAirports($id)
    {
        $TelephoneDirectory = TelephoneDirectory::findOrFail($id);

        return response()->json($TelephoneDirectory);
    }
    public function updateAirports(Request $request, $id)
    {

        dd($request->all());
        try {
            $request->validate([
                'airport_id' => 'required|string',
                'department_id' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string|email',
                'location' => 'required|string',
            ]);


            // Find the airport record by ID
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            // $TelephoneDirectory = TelephoneDirectory::where('id', $validated['AirportNum_Id'])->firstOrFail();

            // Update the record with new data
            $TelephoneDirectory->update([
                'airport_id' => $request['airport_id'],
                'department_id' => $request['department_id'],
                'phone_number' => $request['phone_number'],
                'email' => $request['email'],
                'location' => $request['location'],
            ]);

            // Success message
            Flasher::addSuccess('Airport Number successfully updated!');

            return response()->json([
                'success' => true,
                'flasher' => Flasher::render(),
            ]);
        } catch (\Exception $e) {
            // Error handling
            Flasher::addError('Error updating Airport Number.');

            return response()->json([
                'success' => false,
                'flasher' => Flasher::render(),
                'errors' => $e->getMessage(),
            ], 500);
        }
    }


}
