<?php

namespace App\Http\Controllers;

use App\Models\Admin\Airline;
use App\Models\Admin\ContactGeneral;
use App\Models\Admin\General;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GeneralController extends Controller
{
    public function update(Request $request, $id)
    {
        try {
            if ($request->isMethod('post')) {

                $request->validate([
                    'country_id' => 'nullable',
                    'founded' => 'nullable',
                    'commenced' => 'nullable',
                    'hubs' => 'nullable',
                    // 'frequent_flyer' => 'nullable',
                    'fleet_size' => 'nullable',
                    'destinations' => 'nullable',
                    'slogans' => 'nullable',
                    'parent_company' => 'nullable',
                    'key_people' => 'nullable',
                    'headquarters' => 'nullable',
                    'websites' => 'nullable',
                    'operation_base' => 'nullable',
                    'phone_no' => 'nullable',
                    'sita' => 'nullable',
                    'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif', // Add validation for logo field
                ]);
                $airline = Airline::find($id);

                $airline->country_id = $request->input('country_id');
                $airline->commenced = $request->input('commenced');
                $airline->founded = date('Y-m-d H:i:s', strtotime($request->input('founded')));
                $airline->hubs = $request->input('hubs');
                $airline->ffp = $request->input('frequent_flyer');
                $airline->fleet_size = $request->input('fleet_size');
                $airline->destinations = $request->input('destinations');
                $airline->slogan = $request->input('slogans');
                $airline->parent_company = $request->input('parent_company');
                $airline->key_people = $request->input('key_people');
                $airline->headquarters = $request->input('headquarters');
                $airline->employees = $request->input('employees');
                $airline->website = $request->input('websites');
                $airline->operating_bases = $request->input('operation_base');

                if ($request->hasFile('logo')) {
                    $logoFilename = $request->file('logo')->getClientOriginalName();
                    $request->file('logo')->move(public_path('storage/airline_img'), $logoFilename);
                    $airline->picture = $logoFilename;
                }
                $airline->save();
                // echo "<pre>";print_r($airline);die;
               
                $count = count($request->phone_no);

                if ($count > 0) {
                    ContactGeneral::where('airline_id', $airline->id)->delete();

                    for ($i = 0; $i < $count; $i++) {
                        if (isset($request->phone_no[$i]) && !empty($request->phone_no[$i])) {
                            $contact = new ContactGeneral;
                            $contact->airline_id = $airline->id;
                            $contact->phone_no = $request->phone_no[$i] ?? '';
                            $contact->email = $request->email[$i] ?? '';
                            $contact->sita = $request->sita[$i] ?? '';
                            $contact->save();
                        }
                    }
                }

                $request->session()->flash('success', 'Update successful');

                return redirect()->back();
            }
        } catch (\Exception $e) {
            Log::error('Error during update: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    //     public function update(Request $request, $id)
    // {

    //     try {
    //         if ($request->isMethod('post')) {
    //             // Validate request data
    //             $request->validate([
    //                 // Add your validation rules here
    //                 'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
    //                 // Other validation rules
    //             ]);

    //             // Find the airline
    //             $airline = Airline::find($id);


    //             // Update airline details
    //             $airline->country_id = $request->input('country_id');
    //             $airline->commenced = $request->input('commenced');
    //             $airline->founded = date('Y-m-d H:i:s', strtotime($request->input('founded')));
    //             // Other fields

    //             // Handle file upload
    //             if ($request->hasFile('logo')) {
    //                 $logoFilename = $request->file('logo')->getClientOriginalName();
    //                 $request->file('logo')->move(public_path('storage/airline_img'), $logoFilename);
    //                 $airline->picture = $logoFilename;
    //             }

    //             $airline->save(); // Save the airline record

    //             // Handle contacts
    //             ContactGeneral::where('airline_id', $airline->id)->delete();

    //             foreach ($request->phone_no as $index => $phone_no) {
    //                 $contact = new ContactGeneral;
    //                 $contact->airline_id = $airline->id;
    //                 $contact->phone_no = $phone_no;
    //                 $contact->email = $request->email[$index] ?? '';
    //                 $contact->sita = $request->sita[$index] ?? '';
    //                 $contact->save();
    //             }

    //             // Flash success message
    //             $request->session()->flash('success', 'Update successful');

    //             // return redirect()->back(); // Redirect back to the previous page
    //             echo json_encode($ar=["msg"=>true]);exit;

    //         }
    //     } catch (\Exception $e) {
    //         Log::error('Error during update: ' . $e->getMessage());
    //         return response()->json(['message' => 'An error occurred during the update'], 500);
    //     }
    // }

}
