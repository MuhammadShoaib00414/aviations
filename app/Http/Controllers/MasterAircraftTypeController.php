<?php

namespace App\Http\Controllers;

use App\DataTables\AircraftDataTable;
use App\Models\Admin\Aircraft;
use App\Models\Admin\MasterAircraftType;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use Yajra\DataTables\Facades\DataTables;

class MasterAircraftTypeController extends Controller
{
    public function index(Request $request)
    {
        addJavascriptFile('assets/js/custom/lodash.min.js');
        addJavascriptFile('assets/js/custom/crud.js');

        // Get permissions for the current user
        $canEdit = \Auth::user()->can('Master Aircraft Type Edit');
        $canDelete = \Auth::user()->can('Master Aircraft Type Delete');

        if ($request->ajax()) {
            $data = MasterAircraftType::orderBy('id')->get();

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
            if($request->name == null){
                Flasher::addError('Name field is required!');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => false,
                ];
                return response()->json($response);
            }

            if($request->iata == null){
                Flasher::addError('IATA field is required!');
                $response = [
                    'flasher' => Flasher::render(),
                    'success' => false,
                ];
                return response()->json($response);
            }

            if($request->icao == null){
                Flasher::addError('ICAO field is required!');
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

            $masterAircraftType->save();

            Flasher::addSuccess('Master aircraft type Update successfully!');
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

            Flasher::addSuccess('Master aircraft type Update successfully!');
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
            $aircraftType->delete();
            // return response()->json(['message' => 'Master Aircraft type deleted successfully'], 200);
            return redirect()->back()->with('success', 'Aircraft Type successfully deleted.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Aircraft Type not found!');
        }
    }
}
