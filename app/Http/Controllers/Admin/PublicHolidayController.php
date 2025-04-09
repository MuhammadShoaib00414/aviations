<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Admin\Flight;
use App\Models\Department;
use App\Models\SubDepartment;
use Illuminate\Http\Request;
use App\Models\PublicHoliday;
use Carbon\Carbon;
class PublicHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publicHolidays = PublicHoliday::all();
        $airports = Airport::where('handling_airport',1)->get();

        return view('pages.apps.public-holiday.publicholiday', compact('publicHolidays','airports'));
    }

    public function create()
    {
        return view('public_holidays.create');
    }

    public function store(Request $request)
    {
    //    dd($request->all());


        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'abbr' => 'required|string',
            // 'station_id' => 'required|exists:airports,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        try {
            // Create a new PublicHoliday instance
            $publicHoliday = new PublicHoliday();
            $publicHoliday->name = $request->name;
            $publicHoliday->abbr = $request->abbr;
            $publicHoliday->station_id = json_encode($request->airline_ids);
            $publicHoliday->date = $request->date;
            $publicHoliday->notes = $request->notes;
            $publicHoliday->user_id = \Auth::id();
            $publicHoliday->save();

            // Redirect back with success message
            return redirect()->back()->with('success', 'Public Holiday added successfully.');
        } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error adding Public Holiday: ' . $e->getMessage());

            // Redirect back with error message
            return redirect()->back()->with('error', 'An error occurred while adding the Public Holiday. Please try again.');
        }
    }


    public function edit(PublicHoliday $publicHoliday)
    {
        return view('public_holidays.edit', compact('publicHoliday'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        try {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string|max:255',
                'abbr' => 'required|string',
                // 'station_id' => 'required|exists:airports,id',
                'date' => 'required|date',
                'notes' => 'nullable|string',
            ]);

            // Find the PublicHoliday record by its ID
            $publicHoliday = PublicHoliday::findOrFail($id);

            // Update the PublicHoliday fields
            $publicHoliday->name = $request->name;
            $publicHoliday->abbr = $request->abbr;
            $publicHoliday->station_id = json_encode($request->airline_ids);
            $publicHoliday->date = $request->date;
            $publicHoliday->notes = $request->notes;
            $publicHoliday->save();

            // Redirect back with a success message
            return redirect()->back()->with('success', 'Public Holiday updated successfully.');
        } catch (\Exception $e) {
            // Handle any errors that may occur
            return redirect()->back()->with('error', 'Failed to update Public Holiday.');
        }
    }
    public function destroy($id)
    {
        $publicHoliday = PublicHoliday::find($id);
    
        if (!$publicHoliday) {
            return redirect()->back()->with('error', 'Public Holiday not found.');
        }
    
        $publicHoliday->delete();
        return redirect()->back()->with('success', 'Public Holiday deleted successfully.');
    }
}
