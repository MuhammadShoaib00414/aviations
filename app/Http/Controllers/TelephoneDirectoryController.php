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
        $departments = Department::select( 'id','name')->get();
        $airlines = Airline::select('id', 'name', 'iata', 'icao')->get();
        $telephoneData = TelephoneDirectory::with(['airline', 'department', 'airport'])->get();

               $tab = 'airlines';

        // Return the view with the correct airlines data
        return view('pages.apps.telephone-directory.index', compact('airlines','departments','telephoneData'))
               ->with('type', 'Airline')  // Pass 'type' variable
               ->with('tab', $tab);  // Pass 'tab' variable
    }public function store(Request $request)
    {
        Log::info('Request Data: ', $request->all());
        // Validate the incoming request
        $validatedData = $request->validate([
            'airline_id' => 'required|exists:airline,id',
            'department_id' => 'required|exists:departments,id',
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'location' => 'nullable|string',
        ]);

        $telephoneDirectory = TelephoneDirectory::create([
            'airline_id' => $validatedData['airline_id'],
            'department_id' => $validatedData['department_id'],
            'name' => $validatedData['name'],
            'phone_number' => $validatedData['phone_number'],
            'email' => $validatedData['email'],
            'location' => $validatedData['location'],
            'type' => $validatedData['type'],
        ]);
        
        Log::info('Telephone Directory Entry Created: ', $telephoneDirectory->toArray());
        // Return success response
        return response()->json(['success' => true, 'data' => $telephoneDirectory]);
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
