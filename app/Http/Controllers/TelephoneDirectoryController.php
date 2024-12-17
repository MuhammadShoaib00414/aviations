<?php
namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\TelephoneDirectory;
use App\Models\HRM\Department;
use Illuminate\Http\Request;


class TelephoneDirectoryController extends Controller
{
    public function indexAirlines()
    {
        // Fetch the airlines directly from the Airline model
        $airlines = Airline::select('id', 'name', 'iata', 'icao')->get();
        $telephoneData = TelephoneDirectory::all();

        $departments = Department::select(columns: 'id','name')->get();
               $tab = 'airlines';

        // Return the view with the correct airlines data
        return view('pages.apps.telephone-directory.index', compact('airlines','telephoneData','departments'))
               ->with('type', 'Airline')  // Pass 'type' variable
               ->with('tab', $tab);  // Pass 'tab' variable
    }

    public function store(Request $request)
    {
        \Log::info('Received Request Data:', $request->all());

        $request->validate([
            'airline_id' => 'nullable|exists:airlines,id',
            'name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'type' => 'required|string',
        ]);

        try {
            $telephoneDirectory = TelephoneDirectory::create([
                'airline_id' => $request->airline_id,
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'address' => $request->address,
                'type' => $request->type,
            ]);

            \Log::info('Data Saved:', $telephoneDirectory->toArray());

            return response()->json(['success' => true, 'data' => $telephoneDirectory], 201);
        } catch (\Exception $e) {
            \Log::error('Error in Saving Data: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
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
