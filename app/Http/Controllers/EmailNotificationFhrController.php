<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use Flasher\Laravel\Facade\Flasher;
use App\Models\EmailNotificationFhr;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class EmailNotificationFhrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $fhrs = EmailNotificationFhr::with('airline', 'creator', 'updater')
            ->selectRaw('name, airline_id,
                MAX(disabled) as disabled,
                MAX(notes) as notes,
                MAX(created_by) as created_by,
                MAX(updated_by) as updated_by,
                MAX(created_at) as created_at,
                MAX(updated_at) as updated_at,
                MAX(atd_minutes) as atd_minutes')  // Add this line
            ->groupBy('name', 'airline_id')
            ->get();



            return DataTables::of($fhrs)
                ->addIndexColumn()
                ->addColumn('airline_logo', function ($row) {
                    if ($row->airline && file_exists(public_path('storage/airline_img/' . $row->airline->picture))) {
                        return $row->airline && isset($row->airline->picture)
                        ? '<a target="_blank" href="' . route('admin.airline-list.index', ['id' => $row->airline_id]) . '">
                            <img src="' . asset('storage/airline_img/' . $row->airline->picture) . '" width="100px" data-bs-toggle="tooltip" data-bs-placement="right"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="' . $row->airline->name . '">
                          </a>'
                        : 'N/A';
                                        }
                    return '';
                })
                ->addColumn('emails', function ($row) {
                    $html = '';
                    // Get all entries for this name and airline
                    $entries = EmailNotificationFhr::where('name', $row->name)
                        ->where('airline_id', $row->airline_id)
                        ->get();

                    foreach ($entries as $entry) {
                        if ($entry->airport_id && $entry->emails) {
                            $airport = Airport::find($entry->airport_id);
                            if ($airport) {
                                $emailsArray = json_decode($entry->emails, true);
                                $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">' .
                                    $airport->iata_code . '</p> ' . implode('; ', $emailsArray) . '<br></div>';
                            }
                        }
                    }
                    return $html;
                })
                ->addColumn('atd_minutes', function ($row) {
                    return $row->atd_minutes ?? 'N/A';
                })

                ->addColumn('disabled_icon', function ($row) {
                    if ($row->disabled) {
                        return '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-check-lg text-success w-15px h-15px" viewBox="0 0 16 16">
                            <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
                            </svg>';
                    } else {
                        return '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                            </svg>';
                    }
                })
                ->addColumn('created_at_formatted', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M y H:i') : '';
                })
                ->addColumn('updated_at_formatted', function ($row) {
                    return $row->updated_at ? $row->updated_at->format('d M y H:i') : '';
                })
                ->addColumn('actions', function ($row) {
                    $firstId = EmailNotificationFhr::where('name', $row->name)
                    ->where('airline_id', $row->airline_id)
                    ->first()->id;
                    $buttons = '';
                    $buttons .= '<button type="button" class="editBtn h-25px w-45px rounded-start" data-id="' . $firstId . '">Edit</button>';
                    $buttons .= '<button type="button" class="deleteBtn h-25px w-45px rounded-end" data-id="' . $firstId . '">Delete</button>';
                    return '<div class="btn-group btn-group-sx" role="group">' . $buttons . '</div>';
                })
                ->rawColumns(['airline_logo', 'emails', 'disabled_icon', 'actions'])
                ->make(true);
        }

        $handling_airports = Airport::where('handling_airport', 1)->get();
        $airlines = Airline::all();
        return view('pages.apps.emailNotification.fhr', compact('airlines', 'handling_airports'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'airline_id' => 'required|exists:airline,id',
            'notes' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
        ]);

        if (!is_array($request->airpot_ids)) {
            return response()->json(['success' => false, 'message' => 'Invalid data format']);
        }
        foreach ($request->airpot_ids as $entry) {
            if (!is_array($entry)) continue;

            $airport_id = key($entry);
            $email = current($entry);

            if (!empty($email)) {
                $emailsArray = preg_split('/[,\r\n]+/', $email);

                $emailsArray = array_filter(array_map('trim', $emailsArray));
                // dd($emailsArray);

                EmailNotificationFhr::create([
                    'name' => $request->name,
                    'airline_id' => $request->airline_id,
                    'airport_id' => $airport_id,
                    'emails' => json_encode($emailsArray),
                    'atd_minutes' => $request->atd_minutes,
                    'disabled' => $request->has('disabled'),
                    'notes' => $request->notes,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id()
                ]);
            }
        }

        Flasher::addSuccess('FHR created successfully!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR created successfully.']);

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'airline_id' => 'required|exists:airline,id',
            'notes' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
        ]);

        if (!is_array($request->airpot_ids)) {
            return response()->json(['success' => false, 'message' => 'Invalid data format']);
        }

        // Get the original FHR record
        $originalFhr = EmailNotificationFhr::findOrFail($id);
        $originalName = $originalFhr->name;
        $originalAirlineId = $originalFhr->airline_id;

        // Delete existing entries for this FHR group
        EmailNotificationFhr::where('name', $originalName)
            ->where('airline_id', $originalAirlineId)
            ->delete();

        // Process each airport email entry
        foreach ($request->airpot_ids as $entry) {
            if (!is_array($entry)) continue;

            $airport_id = key($entry); // Get the airport ID
            $email = current($entry); // Get the email value

            // Only create record if email is not null
            if (!empty($email)) {
                // Convert email string to array (split by commas or newlines)
                $emailsArray = preg_split('/[,\r\n]+/', $email);
                // Clean the array
                $emailsArray = array_filter(array_map('trim', $emailsArray));

                // Create new FHR record with the updated values
                EmailNotificationFhr::create([
                    'name' => $request->name,
                    'airline_id' => $request->airline_id,
                    'airport_id' => $airport_id,
                    'emails' => json_encode($emailsArray),
                    'atd_minutes' => $request->atd_minutes,
                    'disabled' => $request->has('disabled'),
                    'notes' => $request->notes,
                    'updated_by' => Auth::id()
                ]);
            }
        }

        Flasher::addSuccess('FHR updated successfully!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR updated successfully.']);


        //  return redirect()->route('admin.settings.index')
        //                 ->with('success', 'Template created successfully');
    }

    public function show($id)
    {
        try {
            $fhr = EmailNotificationFhr::findOrFail($id);
            $baseFhr = $fhr->load('airline', 'creator', 'updater');

            // Get all entries with same name and airline_id
            $allFhrEntries = EmailNotificationFhr::where('name', $fhr->name)
                ->where('airline_id', $fhr->airline_id)
                ->get();

            // Prepare airport_ids array for form
            $airportIds = [];
            foreach ($allFhrEntries as $entry) {
                $emails = json_decode($entry->emails, true);
                $airportIds[] = [
                    $entry->airport_id => implode(', ', $emails)
                ];
            }

            $baseFhr->airpot_ids = $airportIds;

            return response()->json([
                'success' => true,
                'data' => $baseFhr
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading FHR: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailNotificationFhr $fhr)
    {
        $fhr->delete();
        Flasher::addSuccess('FHR deleted successfully!');
        return response()->json([
            'flasher' => Flasher::render(),
            'success' => true,
        ]);
        // return response()->json(['success' => true, 'message' => 'FHR deleted successfully.']);
    }
}
