<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\AirlineSetting;
use App\Models\AirlineOtpSetting;
use App\Models\Admin\AirlineSSRSetting;
use App\Models\Admin\ClientAirportAirlineMapping;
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

            session()->flash('success', 'Image uploaded');

            return response()->json(['success' => true, 'imagePath' => asset('storage/airline_img/' . $filename)]);
        }

        return response()->json(['error' => 'Failed to upload the image'], 500);
    }




    public function edit(Request $request, $id)
    {
        // dd($request->all());
        $airlineSetting = AirlineSetting::where('airline_id', $id)->first();
        $airline = Airline::find($id);
        $otpSetting = AirlineOtpSetting::where('airline_id', $id)->get();

        $airlineId = $airline->id;
        $handling_airports = Airport::whereHas('clientMappings', function ($query) use ($airlineId) {
                $query->where('airline_id', $airlineId);
            })
            ->get();

        // dd($otpSetting);


        $ssrOptions = [
            'AVIH',
            'BBSL',
            'BDGP',
            'BDGR',
            'BIKE',
            'BLDP',
            'BLDR',
            'BLND',
            'BLSC',
            'CBBG',
            'DEAF',
            'DEPA',
            'DEPU',
            'DIPB',
            'DMAA',
            'DPNA',
            'ESAN',
            'EXST',
            'MAAS',
            'MEDA',
            'PREG',
            'SMED',
            'STCR',
            'SVAN',
            'UADT',
            'UMNR',
            'VIP',
            'VVIP',
            'WCBD',
            'WCBW',
            'WCHC',
            'WCHR',
            'WCHS',
            'WCMP',
            'WCOB',
            'WEAP',
            'XBAG',
            'YPTA'
        ];

        $ssrData = null;
        // Check if the airline has any associated SSR settings
        $airlineSSRSetting = AirlineSSRSetting::where('airline_id', $id)->first();
        if ($airlineSSRSetting) {
            $ssrData = json_decode($airlineSSRSetting->ssr_value, true);
        }



        return view(
            'pages.apps.airlines.partials.airline.airline_setting',
            compact(
                'airlineSetting',
                'airline',
                'otpSetting',
                'handling_airports',
                'ssrOptions',
                'ssrData'
            )
        );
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

    // public function saveAirportFields(Request $request)
    // {
    //     $airlineSetting = AirlineSetting::updateOrCreate(
    //         [
    //             'airline_id' => $request->airline_id,
    //             'airport_id' => $request->airport_id
    //         ],
    //         [
    //             'delay_tol' => $request->delay_tolerance,
    //             'flight_numbers' => $request->flight_numbers,
    //             'delay_codes' => $request->delay_codes,
    //             'airline_operations_type' => $request->airline_operations_type,
    //             'flight_auto_created_by' => $request->flight_auto_created_by,
    //         ]
    //     );

    //     $airlineSetting->cabins()->delete();

    //     $cabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];

    //     foreach ($cabinTypes as $cabinType) {
    //         $categories = $request->input("category_{$cabinType}", []);
    //         $symbols = $request->input("symbol_{$cabinType}", []);

    //         foreach ($categories as $index => $category) {
    //             if (!empty($category) && isset($symbols[$index])) {
    //                 $airlineSetting->cabins()->create([
    //                     'cabin_type' => ucfirst(str_replace('_', ' ', $cabinType)),
    //                     'category' => $category,
    //                     'symbol' => $symbols[$index],
    //                 ]);
    //             }
    //         }
    //     }

    //     Flasher::addSuccess('Settings and cabins updated');
    //     return response()->json(['success' => true]);
    // }

    public function saveAirportFields(Request $request)
    {
        $airlineId = $request->airline_id;

        $airline = \App\Models\Admin\Airline::find($airlineId);

        if (!$airline) {
            return back()->with('error', 'Airline not found.');
        }
        $selectedAirports = $request->input('selected_airports');
        // dd($request->all());
        if ($selectedAirports) {
            foreach ($selectedAirports as $airportId) {
                AirlineOtpSetting::updateOrCreate(
                    [
                        'airline_id' => $request->airline_id,
                        'airport_id' => $airportId,
                    ],
                    [
                        'otp_data' => $request->otp_data ? true : false,
                        'call_sign' => $airline->icao,
                        'call_sign_operator' => $request->other_Operators ? true : false,
                    ]
                );
            }
        }


        if (empty($selectedAirports)) {
            $selectedAirports = [$request->airport_id];
        }

        foreach ($selectedAirports as $airportId) {
            $airlineSetting = AirlineSetting::updateOrCreate(
                [
                    'airline_id' => $request->airline_id,
                    'airport_id' => $airportId
                ],
                [
                    'delay_tol' => $request->delay_tolerance,
                    'flight_numbers' => $request->flight_numbers,
                    'delay_codes' => $request->delay_codes,
                    'airline_operations_type' => $request->airline_operations_type,
                    'flight_auto_created_by' => $request->flight_auto_created_by,
                    'weight' => $request->weight,   
                    'distance' => $request->distance,
                    'pressure' => $request->pressure,
                    'capacity' => $request->capacity,
                    'mass' => $request->mass,
                    'length' => $request->length,
                    'time' => $request->time,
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
        }

        // ssr Data
        $ssr = $request->input('ssr', []);

        if (is_array($ssr) && count($ssr) > 0) {
            AirlineSSRSetting::updateOrCreate(
                ['airline_id' => $request->airline_id],
                ['ssr_value' => json_encode(array_values($ssr))]
            );
        }

        Flasher::addSuccess('Settings and cabins updatedfor selected airports!');
        return response()->json(['success' => true]);
    }






    public function getAirportSettings(Request $request)
    {
        $airlineSetting = AirlineSetting::where('airline_id', $request->airline_id)
            ->where('airport_id', $request->airport_id)
            ->first();

      $otpSetting = AirlineOtpSetting::where('airline_id', $request->airline_id)
      ->where('airport_id', $request->airport_id)
      ->first();
        //  dd($otpSetting);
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
                'cabins' => $cabinData, // Include cabin data in the response
                'otp_data' => $otpSetting->otp_data ?? 0,
                'call_sign_operator' => $otpSetting->call_sign_operator ?? 0
            ]);
        } else {
            // If no airlineSetting is found, return empty fields
            return response()->json([
                'delay_tolerance' => '',
                'flight_numbers' => '',
                'delay_codes' => '',
                'flight_auto_created_by' => '',
                'airline_operations_type' => '',
                'cabins' => [], // Include an empty cabins array
                'otp_data' => $otpSetting->otp_data ?? 0,
                'call_sign_operator' => $otpSetting->call_sign_operator ?? 0
            ]);
        }
    }
}
