<?php

namespace App\Http\Controllers;

use App\Models\Admin\EmailNotificationGroup;
use App\Models\Admin\DelayCodeGroup;
use App\Models\Admin\Airline;
use App\Models\Admin\DelayCode;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class AdminDelayCodeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Remove airline_id filter to get all DelayCode records
            $data = DelayCode::with(['delayCodeGroup', 'emailNotificationGroup'])
                ->select('*')
                ->get();

            $delayCodeGroupIds = $data->pluck('delay_code_group_id')->unique()->toArray();
            $delayCodeGroups = DelayCodeGroup::whereIn('id', $delayCodeGroupIds)->get(['id', 'group_name']);

            $airlineIds = $data->pluck('airline')->unique()->toArray();
            $airlines = Airline::whereIn('id', $airlineIds)->get();

            $email_notificationIds = $data->pluck('email_notification_group')->unique()->toArray();
            $email_notification = EmailNotificationGroup::whereIn('id', $email_notificationIds)->get(['id', 'group_name']);

            // Populate email_notification_group, group, and airline_codes attributes
            foreach ($data as $row) {
                $currentemailGroup = $email_notification->where('id', $row->email_notification_group)->first();
                $row->email_notification_group = $currentemailGroup ? $currentemailGroup->group_name : '';
            }

            foreach ($data as $row) {
                $currentDelayGroup = $delayCodeGroups->where('id', $row->delay_code_group_id)->first();
                $row->group = $currentDelayGroup ? $currentDelayGroup->group_name : '';
            }

            foreach ($data as $row) {
                $currentAirline = $airlines->where('id', $row->airline)->first();
                $row->airline_codes = $currentAirline ? [
                    'iata' => $currentAirline->iata,
                    'icao' => $currentAirline->icao
                ] : ['iata' => '', 'icao' => ''];
            }

            // Add a row index for DataTables
            foreach ($data as $index => $row) {
                $row->DT_RowIndex = $index + 1;
            }

            // Return the data for DataTables
            return DataTables::of($data)
                ->addColumn('sel', function ($row) {
                    return '<input type="checkbox" class="select-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('airline', function ($row) {
                    $airlineCodes = $row->airline_codes;
                    return $airlineCodes['iata'] . ' - ' . $airlineCodes['icao'];
                })
                ->addColumn('group', function ($row) {
                    return $row->group;
                })
                ->addColumn('email_notification_group', function ($row) {
                    return $row->email_notification_group;
                })
                ->addColumn('actions', 'pages.apps.airlines.partials.airline.actions')
                ->addIndexColumn()
                ->rawColumns(['sel', 'actions'])
                ->make(true);
        }

        // Load the view without AJAX request
        // return view('pages.apps.airlines.partials.airline.airline_delaycodes');

        $delayCodeGroups = DelayCodeGroup::all();
        $airlines = Airline::all();
        $emailNotificationGroups = EmailNotificationGroup::all();

        return view('pages.apps.delay_codes.delay_code', compact('delayCodeGroups', 'airlines', 'emailNotificationGroups'));
    }

    public function store(Request $request)
    {
        try {
            // Validate the request data
            $validatedData = $request->validate([
                'numeric_code' => 'required|integer',
                'alpha_code' => 'nullable|string',
                'description' => 'nullable|string',
                'description_local' => 'nullable|string',
                'explanation' => 'nullable|string',
                'explanation_local' => 'nullable|string',
                'airline' => 'required|exists:airline,id',
                'group' => 'nullable|string',
                'group_local' => 'nullable|string',
                'new_group_local' => 'nullable|string',
                'email_notification_group_id' => 'nullable|exists:email_notification_group,id',
            ]);

            $newGroupId = null;
            if (!empty($validatedData['group'])) {
                if (is_numeric($validatedData['group'])) {
                    $existingGroup = DelayCodeGroup::find($validatedData['group']);
                    $newGroupId = $existingGroup ? $existingGroup->id : null;
                } else {
                    $existingGroup = DelayCodeGroup::where('group_name', $validatedData['group'])->first();

                    if ($existingGroup) {
                        $newGroupId = $existingGroup->id;
                    } else {
                        $newGroup = DelayCodeGroup::create([
                            'group_name' => $validatedData['group'],
                        ]);
                        $newGroupId = $newGroup->id;
                    }
                }
            }

            // Assign group ID and create the delay code
            $validatedData['group'] = $newGroupId;
            $delayCode = DelayCode::create($validatedData);
            $delayCode->email_notification_group = $validatedData['email_notification_group_id'] ?? null;
            $delayCode->delay_code_group_id = $newGroupId ?? null;
            $delayCode->save();

            // Add success message to Flasher
            Flasher::addSuccess('The delay code has been successfully added!');

            // Return success response with Flasher message
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors = implode(' ', array_map(fn($messages) => implode(' ', $messages), $e->errors()));

            $response = [
                'flasher' => Flasher::addError('Validation Error: ' . $errors)->render(),
                'success' => false,
            ];

            return response()->json($response, 422);
        } catch (\Exception $e) {
            DB::rollBack();

            $response = [
                'flasher' => Flasher::addError('An error occurred: ' . $e->getMessage())->render(),
                'success' => false,
            ];

            return response()->json($response, 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
        $request->validate([
            'editnumeric_code' => 'nullable',
            'editalpha_code' => 'nullable',
            'editdescription' => 'nullable',
            'editdescription_local' => 'nullable',
            'editexplanation' => 'nullable',
            'editexplanation_local' => 'nullable',
//            'editairline' => 'required|exists:airline,id',
            'editgroup' => 'nullable',
            'editnew_group_local' => 'nullable',
            'editemail_notification_group_id' => 'nullable|exists:email_notification_group,id',
        ]);
        $existingGroup = null;
        if (is_numeric($request->input('editgroup'))) {
            $existingGroup = DelayCodeGroup::find($request->input('editgroup'));
        } else {
            $existingGroup = DelayCodeGroup::where('group_name', $request->input('editgroup'))->first();
            if (!$existingGroup) {
                $existingGroup = DelayCodeGroup::create([
                    'group_name' => $request->input('editgroup'),
                ]);
            }
            $existingGroup->refresh();
        }
        $delayCode = DelayCode::find($id);
        $delayCode->update([
            'numeric_code' => $request->input('editnumeric_code'),
            'alpha_code' => $request->input('editalpha_code'),
            'description' => $request->input('editdescription'),
            'description_local' => $request->input('editdescription_local'),
            'explanation' => $request->input('editexplanation'),
            'explanation_local' => $request->input('editexplanation_local'),
            'airline' => $request->input('editairline'),
            'delay_code_group_id' => $existingGroup->id,
            'new_group_local' => $request->input('editnew_group_local'),
            'email_notification_group' => $request->input('editemail_notification_group_id'),
        ]);
        Flasher::addSuccess('The delay code has been successfully updated!');

        // Return success response with Flasher message
        $response = [
            'flasher' => Flasher::render(),
            'success' => true,
        ];
        return response()->json($response);
    }
    catch (\Illuminate\Validation\ValidationException $e) {
        $errors = implode(' ', array_map(fn($messages) => implode(' ', $messages), $e->errors()));

        $response = [
            'flasher' => Flasher::addError('Validation Error: ' . $errors)->render(),
            'success' => false,
        ];

        return response()->json($response, 422);
    } catch (\Exception $e) {
        DB::rollBack();

        $response = [
            'flasher' => Flasher::addError('An error occurred: ' . $e->getMessage())->render(),
            'success' => false,
        ];

        return response()->json($response, 500);
    }
    }


    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            DelayCode::whereIn('id', $ids)->delete();
            Flasher::addSuccess('Delay codes successfully deleted');

            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);
        } else {
            return response()->json(['message' => 'No delay codes selected for deletion'], 422);
        }
    }
    public function fetchData(Request $request)
    {

        $id = $request->input('id');
        $delayCode = DelayCode::find($id);

        return response()->json($delayCode);
    }

    public function updateSelectedEntries(Request $request)
    {
        $selectedIds = $request->input('ids', []);
        DelayCode::whereIn('id', $selectedIds)
            ->update(['email_notification_group' => $request->input('email_notification_group')]);

        return response()->json(['message' => 'Selected delay codes updated successfully']);
    }
}
