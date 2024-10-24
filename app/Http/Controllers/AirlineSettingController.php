<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AirlineSetting;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Flasher\Laravel\Facade\Flasher; // Include the Flasher facade


class AirlineSettingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'airline_id' => 'required|exists:airline,id',  
        ]);

        $airline = Airline::find($request->airline_id);

        if (!$airline) {
            return response()->json(['error' => 'Airline not found'], 404);
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'airline_' . time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('storage/airline_img'), $filename);

            $airline->picture = $filename;  
            $airline->save(); 

            session()->flash('success', 'Image uploaded successfully!');

            return response()->json(['success' => true, 'imagePath' => asset('storage/airline_img/' . $filename)]);
        }

        return response()->json(['error' => 'Failed to upload the image'], 500);
    }




    public function edit(Request $request, $id)
    {
        $airlineSetting = AirlineSetting::where('airline_id', $id)->first();
        $airline = Airline::find($id);

        $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code')
            ->where('handling_airport', 1)
            ->get();
        // dd( $handling_airports);

        return view('pages.apps.airlines.partials.airline.airline_setting', compact('airlineSetting', 'airline', 'handling_airports'));
    }
    public function fetchAirportFields(Request $request)
    {
        $airportId = $request->input('airport_id');
        $airlineId = $request->input('airline_id');

        $airlineSetting = AirlineSetting::where('airline_id', $airlineId)
            ->where('airport_id', $airportId)
            ->first();

        return response()->json([
            'delay_tolerance' => $airlineSetting->delay_tolerance ?? '',
            'flight_no_not_parse' => $airlineSetting->flight_no_not_parse ?? '',
            'delay_codes' => $airlineSetting->delay_codes ?? '',
        ]);
    }

    public function saveAirportFields(Request $request)
    {
        $validatedData = $request->validate([
            'airport_id' => 'required|integer',
            'airline_id' => 'required|integer',
            'delay_tolerance' => 'required|string|max:50',
            'flight_numbers' => 'required|string|max:255', 
            'delay_codes' => 'required|string|max:50',
            'flight_auto_created_by' => 'required|string|max:255',
        ]);
        // dd($request->all());

        AirlineSetting::updateOrCreate(
            [
                'airline_id' => $validatedData['airline_id'],
                'airport_id' => $validatedData['airport_id']
            ],
            [
                'delay_tol' => $validatedData['delay_tolerance'],
                'flight_numbers' => $validatedData['flight_numbers'],
                'delay_codes' => $validatedData['delay_codes'],
                'flight_auto_created_by' => $validatedData['flight_auto_created_by'], // Save the new field
            ]
        );

        Flasher::addSuccess('Settings updated successfully!');

        return response()->json(['success' => true]);
    }


    public function getAirportSettings(Request $request)
    {
        $airlineSetting = AirlineSetting::where('airline_id', $request->airline_id)
            ->where('airport_id', $request->airport_id)
            ->first();

        if ($airlineSetting) {
            return response()->json([
                'delay_tolerance' => $airlineSetting->delay_tol,
                'flight_numbers' => $airlineSetting->flight_numbers, 
                'delay_codes' => $airlineSetting->delay_codes,
                'flight_auto_created_by' => $airlineSetting->flight_auto_created_by 
            ]);
        } else {
            return response()->json([
                'delay_tolerance' => '',
                'flight_numbers' => '',
                'delay_codes' => '',
                'flight_auto_created_by' => '' 
            ]);
        }
    }
}
