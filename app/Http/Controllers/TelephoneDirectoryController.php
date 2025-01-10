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

        return view('pages.apps.telephone-directory.index',compact('airlines', 'departments')
    );
    }

    public function show($id)
    {
        try {
            // Find the asset by ID
            $TelephoneDirectory = TelephoneDirectory::findOrFail($id);

            // Return the asset data as a JSON response
            return response()->json($TelephoneDirectory);
        } catch (\Exception $e) {
            // Handle errors if asset not found or other issues
            return response()->json(['error' => 'Telephone Directory not found'], 404);
        }
    }
    public function store(Request $request)
    { try{
        $request->validate([
            'airline_id' => 'required|string',
            'department_id' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'required|string',
            'location' => 'required|string'
        ]);
        $TelephoneDirectory =TelephoneDirectory::create([
            'airline_id' => $request->input('airline_id'),
            'department_id' => $request->input('department_id'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),
            'location' => $request->input('location')

        ]);
        Flasher::addSuccess('Airline Number successfully added!');
        // If not allocating, return a success message
        return response()->json([
            'success' => true,
            'flasher' =>Flasher::render(),
            // 'message' => 'Asset created successfully!',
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
                // Query to get the necessary data for DataTable
                $instance = TelephoneDirectory::query()
                    ->with(['airline', 'department'])  // Make sure these relationships exist
                    ->orderBy('id', 'desc');

                // Return the data for DataTables
                return DataTables::of($instance)
                    ->addIndexColumn()

                    // Modify columns according to your needs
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
                    ->addColumn('action', function ($row) {
                        return '
                            <div class="btn-group">
                                <a href="' . route('admin.telephone-directory.update', $row->id) . '" class="editBtn rounded-start">Edit</a>
                            </div>';
                    })

                    ->rawColumns(['action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Data not found'], 404);
            }
        }
    }

}
