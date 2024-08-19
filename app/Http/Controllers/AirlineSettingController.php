<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AirlineSetting;
use App\Models\Admin\Airline;

class AirlineSettingController extends Controller
{
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'keywords' => 'nullable|array',
    //         'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
    //     ]);

    //     $airline = Airline::find($request->ticket_id);

    //     if (!$airline) {
    //         return redirect()->back()->withErrors(['error' => 'Airline not found.']);
    //     }


    //     $airlineSetting = AirlineSetting::where('airline_id', $request->ticket_id)->first();

 
    //     $keywords = $request->has('keywords') ? json_encode($request->keywords) : ($airlineSetting ? $airlineSetting->keywords : null);


    //     if ($request->hasFile('logo')) {
    //         $logoFilename = $request->file('logo')->getClientOriginalName();
    //         $request->file('logo')->move(public_path('storage/airline_img'), $logoFilename);
    //         $airline->picture = $logoFilename;
    //     }

 
    //     $airline->save();


    //     AirlineSetting::updateOrCreate(
    //         ['airline_id' => $request->ticket_id],
    //         ['keywords' => $keywords]
    //     );

    //     return redirect()->back()->with('success', 'Settings saved successfully.');
    // }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);
    
        $airline = Airline::find($request->ticket_id);
    
        if (!$airline) {
            return redirect()->back()->withErrors(['error' => 'Airline not found.']);
        }

        $airlineSetting = AirlineSetting::where('airline_id', $request->ticket_id)->first();

        AirlineSetting::updateOrCreate(
            ['airline_id' => $request->ticket_id],
            ['description' => $request->description]
        );
        // dd($airlineSetting->description); 
        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoFilename = $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('storage/airline_img'), $logoFilename);
            $airline->picture = $logoFilename;
        }
    
        $airline->save();
    
        return redirect()->back()->with('success', 'Settings saved successfully.');
    }
    
    public function edit(Request $request, $id)
    {
        $airlineSetting = AirlineSetting::where('airline_id', $id)->first();
        $airline = Airline::find($id);
    
        return view('pages.apps.airlines.partials.airline.airline_setting', compact('airlineSetting', 'airline'));
    }
 

}
