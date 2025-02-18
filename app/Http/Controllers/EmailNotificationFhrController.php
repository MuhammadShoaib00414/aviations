<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\EmailNotificationFhr;
use Illuminate\Http\Request;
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
            $fhrs = EmailNotificationFhr::with('airline', 'creator', 'updater');
            
            return DataTables::of($fhrs)
                ->addIndexColumn()
                ->addColumn('airline_logo', function ($row) {
                    if ($row->airline && file_exists(public_path('storage/airline_img/' . $row->airline->icao . '.png'))) {
                        return '<img src="' . asset('storage/airline_img/' . $row->airline->icao . '.png') . '" width="100px">';
                    }
                    return '';
                })
                ->addColumn('emails', function ($row) {
                    $html = '';
                    if (!empty($row->fra_emails)) {
                        $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">FRA</p> ' . $row->fra_emails . '<br></div>';
                    }
                    if (!empty($row->ham_emails)) {
                        $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">HAM</p> ' . $row->ham_emails . '<br></div>';
                    }
                    if (!empty($row->dus_emails)) {
                        $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">DUS</p> ' . $row->dus_emails . '<br></div>';
                    }
                    if (!empty($row->muc_emails)) {
                        $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">MUC</p> ' . $row->muc_emails . '</div>';
                    }
                    if (!empty($row->str_emails)) {
                        $html .= '<div class="d-flex"><p class="fw-bold w-35px mb-0">STR</p> ' . $row->str_emails . '</div>';
                    }
                    return $html;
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
                    $buttons = '';
                        $buttons .= '<button type="button" class="editBtn rounded-start" data-id="' . $row->id . '">Edit</button>';
                    
                        $buttons .= '<button type="button" class="deleteBtn rounded-end" data-id="' . $row->id . '">Delete</button>';
                    
                    return '<div class="btn-group btn-group-sx" role="group">' . $buttons . '</div>';
                })
                ->rawColumns(['airline_logo', 'emails', 'disabled_icon', 'actions'])
                ->make(true);
        }

        $airlines = Airline::all();
        return view('pages.apps.emailNotification.fhr', compact('airlines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'airline_id' => 'required|exists:airline,id',
            'fra_emails' => 'nullable|string',
            'ham_emails' => 'nullable|string',
            'dus_emails' => 'nullable|string',
            'muc_emails' => 'nullable|string',
            'str_emails' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        $fhr = new EmailNotificationFhr();
        $fhr->name = $request->name;
        $fhr->airline_id = $request->airline_id;
        $fhr->fra_emails = $request->fra_emails;
        $fhr->ham_emails = $request->ham_emails;
        $fhr->dus_emails = $request->dus_emails;
        $fhr->muc_emails = $request->muc_emails;
        $fhr->str_emails = $request->str_emails;
        $fhr->atd_minutes = $request->atd_minutes ?? 0;
        $fhr->disabled = $request->has('disabled');
        $fhr->notes = $request->notes;
        $fhr->created_by = Auth::id();
        $fhr->updated_by = Auth::id();
        $fhr->save();

        return response()->json(['success' => true, 'message' => 'FHR created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    // public function show(EmailNotificationFhr $fhr)
    // {
        
    //     $test = $fhr->load('airline', 'creator', 'updater');
    //     dd($test);
    //     return response()->json(['success' => true, 'data' => $fhr]);
    // }
    public function show($id) // Changed parameter to accept ID directly
    {
        try {
            $fhr = EmailNotificationFhr::findOrFail($id);
            $fhr->load('airline', 'creator', 'updater');
            
            return response()->json([
                'success' => true,
                'data' => $fhr,
                'debug' => [
                    'airline_id' => $fhr->airline_id,
                    'created_by' => $fhr->created_by,
                    'updated_by' => $fhr->updated_by,
                    'has_airline' => $fhr->airline ? true : false,
                    'has_creator' => $fhr->creator ? true : false,
                    'has_updater' => $fhr->updater ? true : false,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading FHR: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmailNotificationFhr $fhr)
    {
        $fhr = EmailNotificationFhr::findOrFail($request->fhr_id);
        $request->validate([
            'name' => 'required|string|max:255',
            'airline_id' => 'required|exists:airline,id',
            'fra_emails' => 'nullable|string',
            'ham_emails' => 'nullable|string',
            'dus_emails' => 'nullable|string',
            'muc_emails' => 'nullable|string',
            'str_emails' => 'nullable|string',
            'atd_minutes' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        $fhr->name = $request->name;
        $fhr->airline_id = $request->airline_id;
        $fhr->fra_emails = $request->fra_emails;
        $fhr->ham_emails = $request->ham_emails;
        $fhr->dus_emails = $request->dus_emails;
        $fhr->muc_emails = $request->muc_emails;
        $fhr->str_emails = $request->str_emails;
        $fhr->atd_minutes = $request->atd_minutes ?? 0;
        $fhr->disabled = $request->has('disabled');
        $fhr->notes = $request->notes;
        $fhr->updated_by = Auth::id();
        $fhr->save();

        return response()->json(['success' => true, 'message' => 'FHR updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailNotificationFhr $fhr)
    {
        $fhr->delete();
        return response()->json(['success' => true, 'message' => 'FHR deleted successfully.']);
    }
}
