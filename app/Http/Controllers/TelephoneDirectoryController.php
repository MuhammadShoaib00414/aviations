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
    public function indexAirlines()
    {
        $departments = Department::all();
        $airlines = Airline::all();

        return view(
            'pages.apps.telephone-directory.index',
            compact('airlines', 'departments')
        );
    }
    public function show($id)
    {
        try {
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Telephone Directory not found'], 404);
        }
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
                'location' => $request->input('location')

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
                                        <button type="button" data-id="' . $row->id . '" href="' . route('admin.telephone-directory.update', $row->id) . '" class="rounded-start editBtn text-nowrap w-45px editAirlineTelephone">Edit</button>
                                        <button type="button" class="deleteBtn deleteAirlineTelephone btn-disable text-nowrap rounded-end w-45px" data-url="' . route('admin.telephone-directory.delete', $row->id) . '" data-id="' . $row->id . '">Delete</button>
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
            Flasher::addError('Telephone Directory not found!');
            $flasher = Flasher::render();
    
            return response()->json([
                'success' => false,
                'flasher' => $flasher
            ], 404);
        }
    
        $TelephoneDirectory->delete();
        Flasher::addSuccess('Telephone Directory successfully deleted!');
        $flasher = Flasher::render();
    
        return response()->json([
            'success' => true,
            'flasher' => $flasher
        ]);
    }
    // public function updateAirline(Request $request, $id)
    // {
    //     $TelephoneDirectory = TelephoneDirectory::find($id);

    //     if (!$TelephoneDirectory) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Telephone Directory not found.',
    //         ], 404);
    //     }

    //     // Validate only fields that are present in the request
    //     $validatedData = $request->validate([
    //         'airline_id' => 'required|string',
    //         'department_id' => 'required|string',
    //         'phone_number' => 'required|string',
    //         'email' => 'required|string',
    //         'location' => 'required|string'
    //     ]);
    //     // Update the asset with validated data
    //     $TelephoneDirectory->update([
    //         'airline_id' => $validatedData['airline_id'],
    //         'department_id' => $validatedData['department_id'],
    //         'phone_number' => $validatedData['phone_number'],
    //         'email' => $validatedData['email'],
    //         'location' => $validatedData['location']
    //     ]);
    // }
}
