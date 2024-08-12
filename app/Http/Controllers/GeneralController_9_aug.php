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
                    'frequent_flyer' => 'nullable',
                    'fleet_size' => 'nullable',
                    'destinations' => 'nullable',
                    'slogans' => 'nullable',
                    'parent_company' => 'nullable',
                    'key_people' => 'nullable',
                    'headquarters' => 'nullable',
                    'employees' => 'nullable',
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
                $airline->frequent_flyer = $request->input('frequent_flyer');
                $airline->fleet_size = $request->input('fleet_size');
                $airline->destinations = $request->input('destinations');
                $airline->slogans = $request->input('slogans');
                $airline->parent_company = $request->input('parent_company');
                $airline->key_people = $request->input('key_people');
                $airline->headquarters = $request->input('headquarters');
                $airline->employees = $request->input('employees');
                $airline->websites = $request->input('websites');
                $airline->operation_base = $request->input('operation_base');

                if ($request->hasFile('logo')) {
                    // Store the logo image
                    $logoFilename = $request->file('logo')->getClientOriginalName();
                    $request->file('logo')->move('storage/airline_img', $logoFilename);


                    $airline->picture = $logoFilename;
                }
                $airline->update();

                $count = count($request->phone_no);

                if ($count > 0) {
                    ContactGeneral::where('airline_id', $airline->id)->delete();

                    for ($i = 0; $i < $count; $i++) {
                        $contact = new ContactGeneral;
                        $contact->airline_id = $airline->id;
                        $contact->phone_no = $request->phone_no[$i] ?? '';
                        $contact->email = $request->email[$i] ?? '';
                        $contact->sita = $request->sita[$i] ?? '';
                        $contact->save();
                    }
                }

                $request->session()->flash('success', 'Update successful');

                return redirect()->back();
            }
        } catch (\Exception $e) {
            Log::error('Error during update: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred during the update'], 500);
        }
    }
}
