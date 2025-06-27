<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\Admin\ContactGeneral;
use App\Models\Admin\Country;
use App\Models\Admin\General;
use App\Models\Module;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GeneralController extends Controller
{
    public function update(Request $request, $id)
    {
        try {
            if ($request->isMethod('post')) {

                // $request->validate([
                //     'country_id' => 'nullable',
                //     'founded' => 'nullable',
                //     'commenced' => 'nullable',
                //     'hubs' => 'nullable',
                //     'group_name' => 'nullable',
                //     // 'frequent_flyer' => 'nullable',
                //     'fleet_size' => 'nullable',
                //     'destinations' => 'nullable',
                //     'slogans' => 'nullable',
                //     'parent_company' => 'nullable',
                //     'key_people' => 'nullable',
                //     'headquarters' => 'nullable',
                //     'websites' => 'nullable',
                //     'operation_base' => 'nullable',
                //     'phone_no' => 'nullable',
                //     'sita' => 'nullable',
                //     'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
                // ]);

                $validator = Validator::make($request->all(), [
                    'icao' => [
                        'required',
                        'string',
                        'size:3',
                        'regex:/^[A-Z]+$/',
                        'uppercase',
                    ],
                    'iata' => [
                        'nullable',
                        'string',
                        'max:2',
                        'uppercase',
                        function ($attribute, $value, $fail) {
                            if ($value && !preg_match('/^[A-Z0-9]+$/', $value)) {
                                $fail('IATA must be alphanumeric and uppercase.');
                            }
                            if ($value && ctype_digit($value)) {
                                $fail('IATA  cannot be entirely numeric.');
                            }
                        },
                    ],
                    'country_id' => ['nullable'],
                    'founded' => ['nullable'],
                    'commenced' => ['nullable'],
                    'hubs' => ['nullable'],
                    'group_name' => ['nullable'],
                    // 'frequent_flyer' => ['nullable'],
                    'fleet_size' => ['nullable'],
                    'destinations' => ['nullable'],
                    'alliance' => ['nullable'],
                    'slogans' => ['nullable'],
                    'parent_company' => ['nullable'],
                    'key_people' => ['nullable'],
                    'headquarters' => ['nullable'],
                    'websites' => ['nullable'],
                    'operation_base' => ['nullable'],
                    'phone_no' => ['nullable'],
                    'sita' => ['nullable'],
                    'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif'],
                ], [
                    'icao.required' => 'ICAO  is mandatory.',
                    'icao.size' => 'ICAO  must be exactly 3 letters.',
                    'icao.regex' => 'ICAO  must contain only uppercase letters (A-Z).',
                    'icao.uppercase' => 'ICAO  must be in uppercase.',
                    'iata.max' => 'IATA  cannot exceed 2 characters.',
                    'iata.uppercase' => 'IATA  must be in uppercase.',
                ]);

                $airline = Airline::find($id);

                if ($validator->fails()) {
                    foreach ($validator->errors()->all() as $error) {
                        Flasher::addError($error);
                    }
                    return response()->json(['success' => true]);
                }

                // Save User Activity Here

                $oldCountry = $airline->country_id ? Country::find($airline->country_id) : null;

                $oldValues = [
                    'Airline' => $airline->name ? ucwords($airline->name) : 'N/A',
                    'ICAO' => $airline->icao ? strtoupper($airline->icao) : 'N/A',
                    'IATA' => $airline->iata ? strtoupper($airline->iata) : 'N/A',
                    'Callsign' => $airline->callsign ? ucwords($airline->callsign) : 'N/A',
                    'IATA Form' => $airline->iata_form ? strtoupper($airline->iata_form) : 'N/A',
                    'Country' => $oldCountry ? ucwords($oldCountry->name) : 'N/A',
                    'Founded' => $airline->founded ? $airline->founded : 'N/A',
                    'Frequent Flyer' => $airline->frequent_flyer ? $airline->frequent_flyer : 'N/A',
                    'Fleet Size' => $airline->fleet_size ? $airline->fleet_size : 'N/A',
                    'Destinations' => $airline->destinations ? $airline->destinations : 'N/A',
                    'Key People' => $airline->key_people ? $airline->key_people : 'N/A',
                    'Alliance' => $airline->alliance ? $airline->alliance : 'N/A',
                    'Headquarters' => $airline->headquarters ? $airline->headquarters : 'N/A',
                    'Employees' => $airline->employees ? $airline->employees : 'N/A',
                    'Hubs' => $airline->hubs ? $airline->hubs : 'N/A',
                    'Parent Company' => $airline->parent_company ? $airline->parent_company : 'N/A',
                    'Websites' => $airline->website ? $airline->website : 'N/A',
                    'Slogans' => $airline->slogan ? $airline->slogan : 'N/A',
                    'Operation Bases' => $airline->operating_bases ? $airline->operating_bases : 'N/A',
                ];


                $newCountry = $request->country_id ? Country::find($request->country_id) : null;

                $newValues = [
                    'Airline' => $request->group_name ? ucwords($request->group_name) : 'N/A',
                    'ICAO' => $request->icao ? strtoupper($request->icao) : 'N/A',
                    'IATA' => $request->iata ? strtoupper($request->iata) : 'N/A',
                    'Callsign' => $request->callsign ? ucwords($request->callsign) : 'N/A',
                    'IATA Form' => $request->iata_form ? strtoupper($request->iata_form) : 'N/A',
                    'Country' => $newCountry ? ucwords($newCountry->name) : 'N/A',
                    'Founded' => $request->founded ? $request->founded : 'N/A',
                    'Frequent Flyer' => $request->frequent_flyer ? $request->frequent_flyer : 'N/A',
                    'Fleet Size' => $request->fleet_size ? $request->fleet_size : 'N/A',
                    'Destinations' => $request->destinations ? $request->destinations : 'N/A',
                    'Key People' => $request->key_people ? $request->key_people : 'N/A',
                    'Alliance' => $request->alliance ? $request->alliance : 'N/A',
                    'Headquarters' => $request->headquarters ? $request->headquarters : 'N/A',
                    'Employees' => $request->employees ? $request->employees : 'N/A',
                    'Hubs' => $request->hubs ? $request->hubs : 'N/A',
                    'Parent Company' => $request->parent_company ? $request->parent_company : 'N/A',
                    'Websites' => $request->websites ? $request->websites : 'N/A',
                    'Slogans' => $request->slogans ? $request->slogans : 'N/A',
                    'Operation Bases' => $request->operation_base ? $request->operation_base : 'N/A',
                ];


                $changedValues = [];
                foreach ($newValues as $key => $newValue) {
                    if ($oldValues[$key] != $newValue) {
                        $changedValues[] = [
                            'key' => $key,
                            'old_value' => $oldValues[$key],
                            'new_value' => $newValue
                        ];
                    }
                }


                if (!empty($changedValues)) {
                    $module = Module::where('name', 'Airline')->first();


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
                            'name' => $request->group_name ? ucwords($request->group_name) : ($request->icao && $request->iata ? strtoupper($request->icao) . ' (' . strtoupper($request->iata) . ')' : 'N/A'),
                            'airlineId' => $airline->id,
                        ]
                    );
                }


                $airline->icao = $request->input('icao');
                $airline->iata = $request->input('iata');
                $airline->callsign = $request->input('callsign');
                $airline->iata_form = $request->input('iata_form');
                $airline->country_id = $request->input('country_id');
                // $airline->commenced = date('Y-m-d H:i:s', strtotime($request->input('commenced')));
                // $airline->founded = date('Y-m-d H:i:s', strtotime($request->input('founded')));

                $airline->commenced = $request->input('commenced') ?? null;
                $airline->founded = $request->input('founded') ?? null;

                $airline->hubs = $request->input('hubs');
                $airline->name = $request->input('group_name');
                $airline->frequent_flyer = $request->input('frequent_flyer');
                $airline->fleet_size = $request->input('fleet_size');
                $airline->destinations = $request->input('destinations');
                $airline->slogan = $request->input('slogans');
                $airline->parent_company = $request->input('parent_company');
                $airline->key_people = $request->input('key_people');
                $airline->alliance = $request->input('alliance');
                $airline->headquarters = $request->input('headquarters');
                $airline->employees = $request->input('employees');
                $airline->website = $request->input('websites');
                $airline->operating_bases = $request->input('operation_base');

                if ($request->hasFile('logo')) {
                    $logoFilename = $request->file('logo')->getClientOriginalName();
                    // echo $logoFilename;die;
                    $request->file('logo')->move(public_path('storage/airline_img'), $logoFilename);
                    $airline->picture = $logoFilename;
                }


                $airline->save();



                Flasher::addSuccess('Airline Updated.');
                return response()->json(['success' => true]);
            }
        } catch (\Exception $e) {
            Log::error('Error during update: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
