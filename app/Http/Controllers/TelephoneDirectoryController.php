<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\TelephoneDirectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class TelephoneDirectoryController extends Controller
{
    public function indexAirlines()
    {
        $departments = Department::all();
        $airlines = Airline::all();

        $tab = 'airlines';

        return view('pages.apps.telephone-directory.index', compact('airlines', 'departments'))
            ->with('type', 'Airline')  // Pass 'type' variable
            ->with('tab', $tab);  // Pass 'tab' variable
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
    {
        dd($request->all());
        // Validate the input
        $request->validate([
            'telephone_id' => 'required|exists:telephone_directory,id',
            'airline_id' => 'required|exists:airline,id',
            'department_id' => 'required|exists:departments,id',
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'location' => 'nullable|string',
        ]);

        $TelephoneDirectory = TelephoneDirectory::create([
            'airline_id' => $request->input('airline_id'),
            'department_id' => $request->input('department_id'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),
            'location' => $request->input('location'),
            'type' => $request->input('type'),

        ]);

        return response()->json([
            'success' => true,
            'message' => 'Telephone created successfully!',
        ], 201);
    }
    public function updateAirline(Request $request, $id)
    {
        $entry = TelephoneDirectory::findOrFail($id);
        $entry->update($request->all());
        return redirect()->route('telephone-directory-airlines');
    }

    public function destroyAirline($id)
    {
        $entry = TelephoneDirectory::findOrFail($id);
        $entry->delete();
        return redirect()->route('telephone-directory-airlines');
    }

    // Index for Airports
    public function indexAirports()
    {
        $airports = TelephoneDirectory::where('type', 'airport')->get();
        $tab = 'airport';  // Set the tab variable
        return view('pages.apps.telephone-directory.index', compact('airports'))
            ->with('type', 'Airport')  // Pass 'type' variable
            ->with('tab', $tab);  // Pass 'tab' variable
    }

    public function storeAirport(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'department' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
        ]);

        TelephoneDirectory::create($request->all() + ['type' => 'airport']);
        return redirect()->route('telephone-directory-airports');
    }

    public function updateAirport(Request $request, $id)
    {
        $entry = TelephoneDirectory::findOrFail($id);
        $entry->update($request->all());
        return redirect()->route('telephone-directory-airports');
    }

    public function destroyAirport($id)
    {
        $entry = TelephoneDirectory::findOrFail($id);
        $entry->delete();
        return redirect()->route('telephone-directory-airports');
    }
}
