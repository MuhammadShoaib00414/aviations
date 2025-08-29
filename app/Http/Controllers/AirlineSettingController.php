<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\AirlineSetting;
use App\Models\AirlineOtpSetting;
use App\Models\Admin\AirlineSSRSetting;
use App\Models\Admin\ClientAirportAirlineMapping;
use App\Models\Module;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher; // Include the Flasher facade
use Illuminate\Support\Facades\Auth;

class AirlineSettingController extends Controller
{
    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {
        $this->employeePermissionService =  new EmployeePermissionService();
    }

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

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);

        $airlineId = $airline->id;
        $handling_airports = Airport::whereIn('id', $AuthEmployeeAirportIds)->whereHas('clientMappings', function ($query) use ($airlineId) {
            $query->where('airline_id', $airlineId);
        })
            ->get();
        // $handling_airports = Airport::select('id', 'name', 'iata_code', 'icao_code')->where('handling_airport', 1)->get();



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
        $module = Module::where('name', 'Airline Setting')->first();


        if (!$airline) {
            return back()->with('error', 'Airline not found.');
        }
        $selectedAirports = $request->input('selected_airports');
        // dd($request->all());
        // Save Airport Setting Updated User Activity


        $oldSettings = AirlineSetting::where('airline_id', $airline->id)
            ->whereIn('airport_id', $request->input('selected_airports', []))
            ->get();

        $oldOtpSettings = AirlineOtpSetting::where('airline_id', $airline->id)
            ->whereIn('airport_id', $request->input('selected_airports', []))
            ->get();

        // Prepare new values


        $newValues = [
            'Delay Tolerance (In Minutes)' => $request->delay_tolerance ?: 'N/A',
            'Airline Operations Type' => $request->airline_operations_type ?: 'N/A',
            'OTP Data' => $request->otp_data ? '✅' : '❌',
            'OTP Data of other Operators (Callsign)' => $request->other_Operators ? '✅' : '❌',
            'SSR for billing' => !empty($request->input('ssr', [])) ? implode(' | ', array_values($request->input('ssr', []))) : 'N/A'
        ];

        // For each airport being updated
        foreach ($request->input('selected_airports', []) as $airportId) {
            $changedValues = [];

            // Get old values for this specific airport

            $oldAirportSetting = $oldSettings->where('airport_id', $airportId)->first();
            $oldOtpSetting = $oldOtpSettings->where('airport_id', $airportId)->first();
            $oldSSRSetting = AirlineSSRSetting::where('airline_id', $airline->id)->first();

            // Prepare old values array
            $oldValues = [
                'Delay Tolerance (In Minutes)' => $oldAirportSetting ? ($oldAirportSetting->delay_tol ?: 'N/A') : 'N/A',
                'Airline Operations Type' => $oldAirportSetting ? ($oldAirportSetting->airline_operations_type ?: 'N/A') : 'N/A',
                'OTP Data' => $oldOtpSetting ? ($oldOtpSetting->otp_data ? '✅' : '❌') : '❌',
                'OTP Data of other Operators (Callsign)' => $oldOtpSetting ? ($oldOtpSetting->call_sign_operator ? '✅' : '❌') : '❌',
                'SSR for billing' => $oldSSRSetting ? (!empty(json_decode($oldSSRSetting->ssr_value, true)) ? implode(' | ', json_decode($oldSSRSetting->ssr_value, true)) : 'N/A') : 'N/A'
            ];

            // Compare each field
            foreach ($newValues as $key => $newValue) {
                $oldValue = $oldValues[$key] ?? 'N/A';

                if ($oldValue != $newValue) {
                    $changedValues[] = [
                        'key' => $key,
                        'old_value' => $oldValue,
                        'new_value' => $newValue
                    ];
                }
            }

            // Only save activity if there are changes
            if (!empty($changedValues)) {
                $previousValues = [];
                $updatedValues = [];

                foreach ($changedValues as $change) {
                    $previousValues[] = [
                        'key' => $change['key'],
                        'value' => $change['old_value']
                    ];

                    $updatedValues[] = [
                        'key' => $change['key'],
                        'value' => $change['new_value']
                    ];
                }

                // Get airport IATA code for display
                $airportCode = Airport::find($airportId)->iata_code ?? $airportId;

                SaveUserActivity([
                    'moduleId' => $module->id,
                    'action' => 'Updated',
                    'createdValue' => $previousValues,
                    'updatedValue' => $updatedValues,
                    'name' => "Airport Setting - $airportCode",
                    'airlineId' => $airline->id,
                ]);
            }
        }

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

        // Save  User Activity


        $UserActivitiesAirlineSetting = AirlineSetting::where('airline_id', $request->airline_id)->first();

        if ($UserActivitiesAirlineSetting  != null) {

            // Save Airline Updated User Activity Here

            $oldValues = [
                'Flight number' => $UserActivitiesAirlineSetting->flight_numbers ? $UserActivitiesAirlineSetting->flight_numbers : 'N/A',
                'Delay code' => $UserActivitiesAirlineSetting->delay_codes ? $UserActivitiesAirlineSetting->delay_codes : 'N/A',
                'Flight auto created by' => $UserActivitiesAirlineSetting->flight_auto_created_by ? $UserActivitiesAirlineSetting->flight_auto_created_by : 'N/A',
            ];

            $UpdatedCabinData = [];


            foreach (['First Class', 'Business Class', 'Economy Class', 'Premium Economy'] as $cabinType) {
                $UpdatedCabinData[$cabinType] = $UserActivitiesAirlineSetting->cabins()
                    ->where('cabin_type', $cabinType)
                    ->get(['category', 'symbol'])
                    ->toArray();
            }

            if (!empty($UpdatedCabinData)) {
                foreach ($UpdatedCabinData as $cabinType => $entries) {
                    foreach ($entries as  $index => $entry) {
                        $category = $entry['category'] ?? null;
                        $symbol = $entry['symbol'] ?? null;

                        if (!empty($category) && !empty($symbol)) {

                            // Category value mapping
                            $categoryValue = match ($category) {
                                'L/H' => 'Long Haul',
                                'S/H' => 'Short Haul',
                                'M/H' => 'Mid Haul',
                                default => 'N/A'
                            };

                            $oldValues[$cabinType . ' Category ' . ($index + 1)] = $categoryValue;
                            $oldValues[$cabinType . ' Symbol ' . ($index + 1)] = $symbol;
                        }
                    }
                }
            }



            $oldValues['Weight'] = $UserActivitiesAirlineSetting->weight ? $UserActivitiesAirlineSetting->weight : 'N/A';
            $oldValues['Distance'] = $UserActivitiesAirlineSetting->distance ? $UserActivitiesAirlineSetting->distance : 'N/A';
            $oldValues['Pressure'] = $UserActivitiesAirlineSetting->pressure ? $UserActivitiesAirlineSetting->pressure : 'N/A';
            $oldValues['Capacity'] = $UserActivitiesAirlineSetting->capacity ? $UserActivitiesAirlineSetting->capacity : 'N/A';
            $oldValues['Mass'] = $UserActivitiesAirlineSetting->mass ? $UserActivitiesAirlineSetting->mass : 'N/A';
            $oldValues['Length'] = $UserActivitiesAirlineSetting->length ? $UserActivitiesAirlineSetting->length : 'N/A';
            $oldValues['Time'] = $UserActivitiesAirlineSetting->time ? $UserActivitiesAirlineSetting->time : 'N/A';



            $newValues = [
                'Flight number' => $request->flight_numbers ? $request->flight_numbers : 'N/A',
                'Delay code' => $request->delay_codes ? $request->delay_codes : 'N/A',
                'Flight auto created by' => $request->flight_auto_created_by ? $request->flight_auto_created_by : 'N/A',
            ];

            $NewValueCabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];

            foreach ($NewValueCabinTypes as $cabinType) {
                $NewValueCategories = $request->input("category_{$cabinType}", []);
                $NewValueSymbols = $request->input("symbol_{$cabinType}", []);

                foreach ($NewValueCategories as $index => $category) {
                    if (!empty($category) && isset($NewValueSymbols[$index])) {

                        $categoryValue = match ($category) {
                            'L/H' => 'Long Haul',
                            'S/H' => 'Short Haul',
                            'M/H' => 'Mid Haul',
                            default => 'N/A'
                        };

                        $newValues[ucwords(str_replace('_', ' ', $cabinType)) . ' Category ' . ($index + 1)] = $categoryValue;
                        $newValues[ucwords(str_replace('_', ' ', $cabinType)) . ' Symbol ' . ($index + 1)] = $NewValueSymbols[$index];
                    }
                }
            }

            $newValues['Weight'] = $request->weight ? $request->weight : 'N/A';
            $newValues['Distance'] = $request->distance ? $request->distance : 'N/A';
            $newValues['Pressure'] = $request->pressure ? $request->pressure : 'N/A';
            $newValues['Capacity'] = $request->capacity ? $request->capacity : 'N/A';
            $newValues['Mass'] = $request->mass ? $request->mass : 'N/A';
            $newValues['Length'] = $request->length ? $request->length : 'N/A';
            $newValues['Time'] = $request->time ? $request->time : 'N/A';




            $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
            $changedValues = [];

            foreach ($allKeys as $key) {
                $oldValue = $oldValues[$key] ?? 'N/A';
                $newValue = $newValues[$key] ?? 'N/A';

                // Compare values
                if ($oldValue != $newValue) {
                    $changedValues[] = [
                        'key' => $key,
                        'old_value' => $oldValue,
                        'new_value' => $newValue
                    ];
                }
            }


            if (!empty($changedValues)) {


                $previousValues = [];
                $updatedValues = [];

                foreach ($changedValues as $change) {
                    $previousValues[] = [
                        'key' => $change['key'],
                        'value' => $change['old_value']
                    ];

                    $updatedValues[] = [
                        'key' => $change['key'],
                        'value' => $change['new_value']
                    ];
                }

                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Updated',
                        'createdValue' =>  $previousValues,
                        'updatedValue' =>   $updatedValues,
                        'name' => "Airline Setting",
                        'airlineId' => $airline->id,
                    ]
                );
            }
        } else {

            // Save Airline Created User Activity Here

            $hasAirlineSettingData = false;

            if ($request->filled('flight_numbers') || $request->filled('delay_codes') || $request->filled('flight_auto_created_by')) {
                $hasAirlineSettingData = true;
            }

            $CheckUserActivitiesCabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];
            foreach ($CheckUserActivitiesCabinTypes as $cabinType) {
                $categories = $request->input("category_{$cabinType}", []);
                $symbols = $request->input("symbol_{$cabinType}", []);

                if ((is_array($categories) && count(array_filter($categories)) > 0) ||
                    (is_array($symbols) && count(array_filter($symbols)) > 0)
                ) {
                    $hasAirlineSettingData = true;
                    break;
                }
            }

            $measurementFields = ['weight', 'distance', 'pressure', 'capacity', 'mass', 'length', 'time'];
            foreach ($measurementFields as $field) {
                if ($request->filled($field)) {
                    $hasAirlineSettingData = true;
                    break;
                }
            }

            if ($hasAirlineSettingData) {
                $CreatedValue = [
                    ['key' => 'Flight number', 'value' =>  $request->flight_numbers ? $request->flight_numbers : 'N/A'],
                    ['key' => 'Delay code', 'value' =>  $request->delay_codes ? $request->delay_codes : 'N/A'],
                    ['key' => 'Flight auto created by', 'value' =>  $request->flight_auto_created_by ? $request->flight_auto_created_by : 'N/A'],

                ];

                $UserActivitiesCabinTypes = ['first_class', 'business_class', 'economy_class', 'premium_economy'];

                foreach ($UserActivitiesCabinTypes as $cabinType) {
                    $UserActivitiesCategories = $request->input("category_{$cabinType}", []);
                    $UserActivitiesSymbols = $request->input("symbol_{$cabinType}", []);

                    foreach ($UserActivitiesCategories as $index => $category) {
                        if (!empty($category) && isset($UserActivitiesSymbols[$index])) {
                            $CreatedValue[] = ['key' => ucfirst(str_replace('_', ' ', $cabinType)), 'value' => ($category == 'L/H') ? 'Long Haul' : (($category == 'S/H') ? 'Short Haul' : (($category == 'M/H') ? 'Mid Haul' : 'N/A'))];
                            $CreatedValue[] = ['key' => 'Symbol', 'value' => $UserActivitiesSymbols[$index]];
                        }
                    }
                }

                $CreatedValue[] = ['key' => 'Weight', 'value' => $request->weight ? $request->weight : 'N/A'];
                $CreatedValue[] = ['key' => 'Distance', 'value' => $request->distance ? $request->distance : 'N/A'];
                $CreatedValue[] = ['key' => 'Pressure', 'value' => $request->pressure ? $request->pressure : 'N/A'];
                $CreatedValue[] = ['key' => 'Capacity', 'value' => $request->capacity ? $request->capacity : 'N/A'];
                $CreatedValue[] = ['key' => 'Mass', 'value' => $request->mass ? $request->mass : 'N/A'];
                $CreatedValue[] = ['key' => 'Length', 'value' => $request->length ? $request->length : 'N/A'];
                $CreatedValue[] = ['key' => 'Time', 'value' => $request->time ? $request->time : 'N/A'];



                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  "Airline Setting",
                        'airlineId' => $airline->id,
                    ]
                );
            }



            // Save Airport Setting Created User Activity

            $hasAirportSettingData = false;

            if ($request->filled('delay_tolerance') || $request->filled('airline_operations_type') || $request->filled('otp_data') || $request->filled('other_Operators') || !empty($request->input('ssr', []))) {
                $hasAirportSettingData = true;
            }


            if ($hasAirportSettingData) {
                $AirUserActivityAirport = Airport::whereIn('id', $request->input('selected_airports'))->pluck('iata_code')->toArray();

                $CreatedValue = [
                    ['key' => 'Airports', 'value' =>  !empty($AirUserActivityAirport) ? implode(' | ', $AirUserActivityAirport) : 'N/A'],
                    ['key' => 'Delay Tolerance (In Minutes)', 'value' =>  $request->delay_tolerance ? $request->delay_tolerance : 'N/A'],
                    ['key' => 'Airline Operations Type', 'value' =>  $request->airline_operations_type ? $request->airline_operations_type : 'N/A'],
                    ['key' => 'OTP Data', 'value' =>  $request->otp_data ? '✅'  : '❌'],
                    ['key' => 'OTP Data of other Operators (Callsign)', 'value' =>  $request->other_Operators ? '✅'  : '❌'],
                    ['key' => 'SSR for billing', 'value' =>  !empty($request->input('ssr', [])) ? implode(' | ', array_values($request->input('ssr', []))) : 'N/A'],

                ];


                SaveUserActivity(
                    [
                        'moduleId' =>  $module->id,
                        'action' =>  'Created',
                        'createdValue' =>  $CreatedValue,
                        'name' =>  "Airport Setting",
                        'airlineId' => $airline->id,
                    ]
                );
            }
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
                    'pressure' => $request->pressure,
                    'distance' => $request->distance,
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

        Flasher::addSuccess('Settings and cabins updated for selected airports!');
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
