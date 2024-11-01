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

class DelayCodeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $airlineId = $request->input('airline_id');
            $data = DelayCode::where('airline', $airlineId)
                ->with(['delayCodeGroup', 'emailNotificationGroup'])
                ->select('*')
                ->get();
            $delayCodeGroupIds = $data->pluck('delay_code_group_id')->unique()->toArray();
            $delayCodeGroups = DelayCodeGroup::whereIn('id', $delayCodeGroupIds)->get(['id', 'group_name']);
            $airlineIds = $data->pluck('airline')->unique()->toArray();
            $airlines = Airline::whereIn('id', $airlineIds)->get();

            $email_notificationIds = $data->pluck('email_notification_group')->unique()->toArray();
            $email_notification = EmailNotificationGroup::whereIn('id', $email_notificationIds)->get(['id', 'group_name']);


            foreach ($data as $row) {
                $currentemailGroup = $email_notification->where('id', $row->email_notification_group)->first();
                $email = $currentemailGroup ? $currentemailGroup->group_name : '';
                $row->email_notification_group = $email;
            }
            foreach ($data as $row) {
                $currentDelayGroup = $delayCodeGroups->where('id', $row->delay_code_group_id)->first();
                $group = $currentDelayGroup ? $currentDelayGroup->group_name : '';
                $row->group = $group;
            }
            foreach ($data as $row) {
                $currentAirline = $airlines->where('id', $row->airline)->first();
                $iata = $currentAirline->iata;
                $icao = $currentAirline->icao;
                $row->airline_codes = compact('iata', 'icao');
            }

            foreach ($data as $index => $row) {
                $row->DT_RowIndex = $index + 1;
            }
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
        return view('pages.apps.airlines.partials.airline.airline_delaycodes');
    }
    public function store(Request $request, $airlineId)
    {
        // dd($request->all());
        return DB::transaction(function () use ($request, $airlineId) {
            try {
                $validatedData = $request->validate([
                    'numeric_code' => 'required|integer',
                    'alpha_code' => 'nullable|string',
                    'description' => 'nullable|string',
                    'description_local' => 'nullable|string',
                    'explanation' => 'nullable|string',
                    'explanation_local' => 'nullable|string',
                    // 'airline' => 'required|exists:airline,id', ye tab use hogai jab mein ye without airline delaycode add kr raha hounga
                    'delay_code_group_id' => 'nullable|string',
                    'group_local' => 'nullable|string',
                    'new_group_local' => 'nullable|string',
                    'email_notification_group_id' => 'nullable|exists:email_notification_group,id',
                ]);
                $validatedData['airline'] = $airlineId; // Set the airline ID from the route parameter

         
                $delayCode = DelayCode::create($validatedData);
                $delayCode->email_notification_group = $validatedData['email_notification_group_id'] ?? null;
                $delayCode->delay_code_group_id     = $validatedData['delay_code_group_id'] ?? null;
                $delayCode->save();
            } catch (\Exception $e) {

                DB::rollBack();
                throw $e;
            }
        });
    }
    public function addGroup(Request $request)
    {
        $validatedData = $request->validate([
            'new_group' => 'required|string',
            'new_group_local' => 'nullable|string',
        ]);
    
        try {
            $existingGroup = DelayCodeGroup::where('group_name', $validatedData['new_group'])->first();
    
            if (!$existingGroup) {
                $newGroup = DelayCodeGroup::create([
                    'group_name' => $validatedData['new_group'],
                    'group_local' => $validatedData['new_group_local'] ?? null,
                ]);
            
                // Add a success message to Flasher
                Flasher::addSuccess('Group successfully added!');
            } else {
                // Group already exists, add error message to flasher
                Flasher::addError('Group already exists');
            
                // Include the rendered Flasher message in the response
                return response()->json([
                    'error' => 'Group already exists',
                    'flasher' => Flasher::render() // Render the Flasher message into the JSON response
                ], 400);
            }
            
    
            // Return JSON response with the new group data and flasher message
            return response()->json([
                'group' => $newGroup,
                'flasher' => Flasher::render(),
            ]);
    
        } catch (\Exception $e) {
            // Handle general exception with error message
            Flasher::addError('Failed to add group');
            return response()->json(['error' => 'Failed to add group', 'flasher' => Flasher::render()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        
        // Validate incoming request data
        $request->validate([
            'editnumeric_code' => 'nullable|integer',
            'editalpha_code' => 'nullable|string',
            'editdescription' => 'nullable|string',
            'editdescription_local' => 'nullable|string',
            'editexplanation' => 'nullable|string',
            'editexplanation_local' => 'nullable|string',
            'editairline' => 'required|exists:airline,id',
            'editgroup' => 'nullable|string',
            'editnew_group_local' => 'nullable|string',
            'editemail_notification_group_id' => 'nullable|exists:email_notification_group,id',
        ]);
    
        // Check if the group already exists or create a new one if it doesn't
        $existingGroup = null;
        if (!empty($request->input('editgroup'))) {
            if (is_numeric($request->input('editgroup'))) {
                // If the group is an ID, fetch the group by its ID
                $existingGroup = DelayCodeGroup::find($request->input('editgroup'));
            } else {
                // If the group is a name, check if it exists by name or create a new group
                $existingGroup = DelayCodeGroup::where('group_name', $request->input('editgroup'))->first();
                if (!$existingGroup) {
                    $existingGroup = DelayCodeGroup::create([
                        'group_name' => $request->input('editgroup'),
                        'group_local' => $request->input('editnew_group_local'),
                    ]);
                }
            }
        }
    
        // Find the delay code by ID and update its details
        $delayCode = DelayCode::find($id);
        if (!$delayCode) {
            return response()->json(['error' => 'Delay code not found'], 404);
        }
    
        // Update the delay code with validated data
        $delayCode->update([
            'numeric_code' => $request->input('editnumeric_code'),
            'alpha_code' => $request->input('editalpha_code'),
            'description' => $request->input('editdescription'),
            'description_local' => $request->input('editdescription_local'),
            'explanation' => $request->input('editexplanation'),
            'explanation_local' => $request->input('editexplanation_local'),
            'airline' => $request->input('editairline'),
            'delay_code_group_id' => $existingGroup ? $existingGroup->id : null,
            'email_notification_group' => $request->input('editemail_notification_group_id'),
        ]);
    
        // Return success response
        return response()->json([
            'message' => 'Delay code updated successfully',
            'delay_code_group_id' => $existingGroup ? $existingGroup->id : null,
        ]);
    }
    


    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            DelayCode::whereIn('id', $ids)->delete();
            
            // Directly include the success message in the response
            $message = 'Delay codes successfully deleted';
            
            return response()->json([
                'message' => $message,
                'success' => true,
            ]);
        } else {
            return response()->json([
                'message' => 'No delay codes selected for deletion',
                'success' => false,
            ], 422);
        }
    }
    
    public function fetchData(Request $request)
    {
        $id = $request->input('id');
        
        // Eager load related data (DelayCodeGroup and EmailNotificationGroup)
        $delayCode = DelayCode::with(['delayCodeGroup', 'emailNotificationGroup'])->find($id);
    
        // Ensure the delay code exists before returning data
        if (!$delayCode) {
            return response()->json(['error' => 'Delay Code not found'], 404);
        }
    
        return response()->json($delayCode);
    }
    

    public function updateSelectedEntries(Request $request)
    {
        $selectedIds = $request->input('ids', []);
        DelayCode::whereIn('id', $selectedIds)
            ->update(['email_notification_group' => $request->input('email_notification_group')]);
            Flasher::addSuccess('Notification group successfully updated.');

            // Return success response with Flasher message
            $response = [
                'flasher' => Flasher::render(),
                'success' => true,
            ];
            return response()->json($response);

        // return response()->json(['message' => 'Selected delay codes updated successfully']);
    }
}
