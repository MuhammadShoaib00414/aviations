<?php

namespace App\Http\Controllers;
use App\Models\Admin\General;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
                    'email' => 'nullable|email',
                    'sita' => 'nullable',

                ]);

                $general = General::where('airline_id', $id)->first();

                if (!$general) {
                    $general = new General();
                    $general->airline_id = $id;
                }
                $general->country_id = $request->input('country_id');
                $general->founded = $request->input('founded');
                $general->commenced = $request->input('commenced');
                $general->hubs = $request->input('hubs');
                $general->frequent_flyer = $request->input('frequent_flyer');
                $general->fleet_size = $request->input('fleet_size');
                $general->destinations = $request->input('destinations');
                $general->slogans = $request->input('slogans');
                $general->parent_company = $request->input('parent_company');
                $general->key_people = $request->input('key_people');
                $general->headquarters = $request->input('headquarters');
                $general->employees = $request->input('employees');
                $general->websites = $request->input('websites');
                $general->operation_base = $request->input('operation_base');
                $general->phone_no = $request->input('phone_no');
                $general->email = $request->input('email');
                $general->sita = $request->input('sita');

                $general->save();
                $request->session()->flash('success', 'Update successful');

                return redirect()->back();
            }


        } catch (\Exception $e) {
            Log::error('Error during update: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred during the update'], 500);
        }
    }

}
