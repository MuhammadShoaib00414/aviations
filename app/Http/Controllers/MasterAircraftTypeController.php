<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Module;
use Yajra\DataTables\Facades\DataTables;
use Validator;

class MasterAircraftTypeController extends Controller
{
    public function index(Request $request)
    {


        // Get permissions for the current user
        $canEdit = \Auth::user()->can('Master Aircraft Type Edit');
        $canDelete = \Auth::user()->can('Master Aircraft Type Delete');

        if ($request->ajax()) {
            $data = MasterAircraftType::orderBy('id')->get();

            // Save User Page Activity
            $module = Module::where('name', 'Master Aircraft Type')->first();

            SaveUserVisitActivity([
                'moduleId' =>  $module->id,
                'action' =>  'View',
                'ipAddress' => $request->ip(),
                'path' => $request->path(),
            ]);

            return DataTables::of($data)
                ->addColumn('body_type', function ($row) {
                    return $row->body_type ?? '-';
                })

                // Add permissions data to each row
                ->addColumn('can_edit', function () use ($canEdit) {
                    return $canEdit;
                })
                ->addColumn('can_delete', function () use ($canDelete) {
                    return $canDelete;
                })
                ->make(true);
        }

        return view('pages.apps.master-aircraft-type.index', compact('canEdit', 'canDelete'));
    }


    public function save(Request $request)
    {


        $validator = Validator::make($request->all(),
            [
                'name' => 'required|string',
                'iata' => 'required|string|size:3', // exactly 3 chars
                'icao' => 'required|string|size:4', // exactly 4 chars
            ],
            [
                'name.required' => 'Name field is required',
                'iata.required' => 'IATA field is required',
                'iata.size' => 'IATA code must be exactly 3 characters',
                'icao.required' => 'ICAO field is required',
                'icao.size' => 'ICAO code must be exactly 4 characters',
            ]
        );

        if ($validator->fails()) {
            $errors = $validator->errors();
            $errorMessages = $errors->all();
            Flasher::addError(implode(' ', $errorMessages));
            $response = [
                'flasher' => Flasher::render(),
                'success' => false,
            ];
            return response()->json($response);
        }


        $masterAircraftType = new MasterAircraftType();
        $masterAircraftType->name = $request->name;
        $masterAircraftType->iata = $request->iata;
        $masterAircraftType->icao = $request->icao;
        $masterAircraftType->config_a = $request->f;
        $masterAircraftType->config_c = $request->c;
        $masterAircraftType->config_w = $request->w;
        $masterAircraftType->config_y = $request->y;
        $masterAircraftType->min_fcm = $request->fcmMin;
        $masterAircraftType->policy_fcm = $request->fcmPolicy;
        $masterAircraftType->min_ccm = $request->ccmMin;
        $masterAircraftType->policy_ccm = $request->ccmPolicy;


        // Save User Activity Here
        $CreatedValue = [
            ['key' => 'Name', 'value' =>  $request->filled('name') ? $request->input('name') : 'N/A'],
            ['key' => 'IATA', 'value' =>  $request->filled('iata') ? $request->input('iata') : 'N/A'],
            ['key' => 'ICAO', 'value' =>  $request->filled('icao') ? $request->input('icao') : 'N/A'],
            ['key' => 'Config A', 'value' =>  $request->filled('f') ? $request->input('f') : 'N/A'],
            ['key' => 'Config C', 'value' =>  $request->filled('c') ? $request->input('c') : 'N/A'],
            ['key' => 'Config W', 'value' =>  $request->filled('w') ? $request->input('w') : 'N/A'],
            ['key' => 'Config Y', 'value' =>  $request->filled('y') ? $request->input('y') : 'N/A'],
            [
                'key' => 'FCM Requirement',
                'value' => $request->filled('fcmMin') || $request->filled('fcmPolicy')
                    ? implode(' , ', array_filter([$request->input('fcmMin'), $request->input('fcmPolicy')]))
                    : 'N/A'
            ],
            [
                'key' => 'CCM Requirement',
                'value' => $request->filled('ccmMin') || $request->filled('ccmPolicy')
                    ? implode(' , ', array_filter([$request->input('ccmMin'), $request->input('ccmPolicy')]))
                    : 'N/A'
            ]
        ];

        $module = Module::where('name', 'Master Aircraft Type')->first();


        SaveUserActivity(
            [
                'moduleId' =>  $module->id,
                'action' =>  'Created',
                'createdValue' =>  $CreatedValue,
                'name' =>  $request->filled('name') ? $request->input('name') : '',
            ]
        );

        $masterAircraftType->save();

        Flasher::addSuccess('Master aircraft type Update');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];

        return response()->json($response);
    }

    public function edit($id)
    {
        try {
            $masterAircrafttype = MasterAircraftType::findOrFail($id);
            return response()->json($masterAircrafttype);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Master aircraft not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'name' => 'required|string',
            'iata' => 'required|string',
            'icao' => 'required|string',
            'f' => 'nullable|integer',
            'c' => 'nullable|integer',
            'w' => 'nullable|integer',
            'y' => 'nullable|integer',
            'fcmMin' => 'nullable|string',
            'fcmPolicy' => 'nullable|string',
            'ccmMin' => 'nullable|string',
            'ccmPolicy' => 'nullable|string',
        ]);

        $masterAircraftType = MasterAircraftType::findOrFail($id);

        // Save User Activity Here


        $oldValues = [
            'Name' => $masterAircraftType->name ? $masterAircraftType->name : 'N/A',
            'IATA' => $masterAircraftType->iata ? $masterAircraftType->iata : 'N/A',
            'ICAO' => $masterAircraftType->icao ? $masterAircraftType->icao : 'N/A',
            'Config A' => $masterAircraftType->config_a ? $masterAircraftType->config_a : 'N/A',
            'Config C' => $masterAircraftType->config_c ? $masterAircraftType->config_c : 'N/A',
            'Config W' => $masterAircraftType->config_w ? $masterAircraftType->config_w : 'N/A',
            'Config Y' => $masterAircraftType->config_y ? $masterAircraftType->config_y : 'N/A',
            'FCM Requirement' => $masterAircraftType->min_fcm || $masterAircraftType->policy_fcm  ? implode(' , ', array_filter([$masterAircraftType->min_fcm, $masterAircraftType->policy_fcm])) : 'N/A',
            'CCM Requirement' => $masterAircraftType->min_ccm || $masterAircraftType->policy_ccm  ? implode(' , ', array_filter([$masterAircraftType->min_ccm, $masterAircraftType->policy_ccm])) : 'N/A',
        ];



        $newValues = [
            'Name' => $validatedData['name'] ? $validatedData['name'] : 'N/A',
            'IATA' => $validatedData['iata'] ? $validatedData['iata'] : 'N/A',
            'ICAO' => $validatedData['icao'] ? $validatedData['icao'] : 'N/A',
            'Config A' => $validatedData['f'] ? $validatedData['f'] : 'N/A',
            'Config C' => $validatedData['c'] ? $validatedData['c'] : 'N/A',
            'Config W' => $validatedData['w'] ? $validatedData['w'] : 'N/A',
            'Config Y' => $validatedData['y'] ? $validatedData['y'] : 'N/A',
            'FCM Requirement' => $validatedData['fcmMin'] || $validatedData['fcmPolicy']  ? implode(' , ', array_filter([$validatedData['fcmMin'], $validatedData['fcmPolicy']])) : 'N/A',
            'CCM Requirement' => $validatedData['ccmMin'] || $validatedData['ccmPolicy']  ? implode(' , ', array_filter([$validatedData['ccmMin'], $validatedData['ccmPolicy']])) : 'N/A',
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
            $module = Module::where('name', 'Master Aircraft Type')->first();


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
                    'name' => $validatedData['name'] ? $validatedData['name'] : 'N/A',
                ]
            );
        }

        $masterAircraftType->name = $validatedData['name'];
        $masterAircraftType->iata = $validatedData['iata'];
        $masterAircraftType->icao = $validatedData['icao'];
        $masterAircraftType->config_a = $validatedData['f'];
        $masterAircraftType->config_c = $validatedData['c'];
        $masterAircraftType->config_w = $validatedData['w'];
        $masterAircraftType->config_y = $validatedData['y'];
        $masterAircraftType->min_fcm = $validatedData['fcmMin'];
        $masterAircraftType->policy_fcm = $validatedData['fcmPolicy'];
        $masterAircraftType->min_ccm = $validatedData['ccmMin'];
        $masterAircraftType->policy_ccm = $validatedData['ccmPolicy'];
        $masterAircraftType->save();

        Flasher::addSuccess('Master aircraft type Update');
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];

        return response()->json($response);
    }


    public function delete(Request $request, $id)
    {
        try {
            $aircraftType = MasterAircraftType::findOrFail($id);

            // Save User Activity Here

            $module = Module::where('name', 'Master Aircraft Type')->first();

            SaveUserActivity(
                [
                    'moduleId' =>  $module->id,
                    'action' =>  'Deleted',
                    'name' =>  $aircraftType != null ? $aircraftType->name : '',
                ]
            );

            $aircraftType->delete();
            // return response()->json(['message' => 'Master Aircraft type deleted'], 200);

            Flasher::addSuccess('Master Aircraft deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Aircraft Type not found');
        }
    }

    public function masterAircraftBulkDelete(Request $request)
    {


        if ($request->has('ids')) {

          $aircrafts= MasterAircraftType::whereIn('id', $request->ids)->get();

          foreach ($aircrafts as $aircraft){
              $aircraft->deleted_at = now();
              $aircraft->save();
          }

            Flasher::addSuccess('Master Aircraft deleted');
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        }

        return response()->json(['error' => 'No aircraft selected'], 500);
    }
}
