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

    // ye code validation ke sath bilkul perfectly ha 
    // public function saveAirportFields(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'airport_id' => 'integer',
    //         'airline_id' => 'integer',
    //         'delay_tolerance' => 'string|max:50',
    //         'flight_numbers' => 'string|max:255',
    //         'delay_codes' => 'string|max:50',
    //         'airline_operations_type' => 'string|max:50',
    //         'flight_auto_created_by' => 'string|max:255',
    //     ]);
    //     // dd( $validatedData);

    //     // Update or create the main airline setting
    //     $airlineSetting = AirlineSetting::updateOrCreate(
    //         [
    //             'airline_id' => $validatedData['airline_id'],
    //             'airport_id' => $validatedData['airport_id']
    //         ],
    //         [
    //             'delay_tol' => $validatedData['delay_tolerance'],
    //             'flight_numbers' => $validatedData['flight_numbers'],
    //             'delay_codes' => $validatedData['delay_codes'],
    //             'airline_operations_type' => $validatedData['airline_operations_type'],
    //             'flight_auto_created_by' => $validatedData['flight_auto_created_by'],
    //         ]
    //     );

    //     // Clear existing cabins for this airline setting to avoid duplicates
    //     $airlineSetting->cabins()->delete();

    //     // Define cabin types and save non-empty data
    //     $cabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];

    //     foreach ($cabinTypes as $cabinType) {
    //         $categories = $request->input("category_{$cabinType}", []);
    //         $symbols = $request->input("symbol_{$cabinType}", []);

    //         foreach ($categories as $index => $category) {
    //             // Only insert if both category and symbol are provided
    //             if (!empty($category) && isset($symbols[$index])) {
    //                 $airlineSetting->cabins()->create([
    //                     'cabin_type' => ucfirst(str_replace('_', ' ', $cabinType)),
    //                     'category' => $category,
    //                     'symbol' => $symbols[$index],
    //                 ]);
    //             }
    //         }
    //     }

    //     Flasher::addSuccess('Settings and cabins updated successfully!');
    //     return response()->json(['success' => true]);
    // }

    // without validation
    public function saveAirportFields(Request $request)
    {
        $airlineSetting = AirlineSetting::updateOrCreate(
            [
                'airline_id' => $request->airline_id,
                'airport_id' => $request->airport_id
            ],
            [
                'delay_tol' => $request->delay_tolerance,
                'flight_numbers' => $request->flight_numbers,
                'delay_codes' => $request->delay_codes,
                'airline_operations_type' => $request->airline_operations_type,
                'flight_auto_created_by' => $request->flight_auto_created_by,
            ]
        );

        $airlineSetting->cabins()->delete();

        $cabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];

        foreach ($cabinTypes as $cabinType) {
            $categories = $request->input("category_{$cabinType}", []);
            $symbols = $request->input("symbol_{$cabinType}", []);

            foreach ($categories as $index => $category) {
                if (!empty($category) && isset($symbols[$index])) {
                    $airlineSetting->cabins()->create([
                        'cabin_type' => ucfirst(str_replace('_', ' ', $cabinType)),
                        'category' => $category,
                        'symbol' => $symbols[$index],
                    ]);
                }
            }
        }

        Flasher::addSuccess('Settings and cabins updated successfully!');
        return response()->json(['success' => true]);
    }






    public function getAirportSettings(Request $request)
    {
        $airlineSetting = AirlineSetting::where('airline_id', $request->airline_id)
            ->where('airport_id', $request->airport_id)
            ->first();

        // Initialize an array to hold cabin data
        $cabinData = [];

        if ($airlineSetting) {
            // Fetch and organize cabin data by type
            foreach (['First Class', 'Business Class', 'Economy Class', 'Premium Economy'] as $cabinType) {
                $cabinData[$cabinType] = $airlineSetting->cabins()
                    ->where('cabin_type', $cabinType)
                    ->get(['category', 'symbol'])
                    ->toArray();
            }

            // Return both main fields and cabins data in the response
            return response()->json([
                'delay_tolerance' => $airlineSetting->delay_tol,
                'flight_numbers' => $airlineSetting->flight_numbers,
                'delay_codes' => $airlineSetting->delay_codes,
                'flight_auto_created_by' => $airlineSetting->flight_auto_created_by,
                'airline_operations_type' => $airlineSetting->airline_operations_type,
                'cabins' => $cabinData // Include cabin data in the response
            ]);
        } else {
            // If no airlineSetting is found, return empty fields
            return response()->json([
                'delay_tolerance' => '',
                'flight_numbers' => '',
                'delay_codes' => '',
                'flight_auto_created_by' => '',
                'airline_operations_type' => '',
                'cabins' => [] // Include an empty cabins array
            ]);
        }
    }
}
