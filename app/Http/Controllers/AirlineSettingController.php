<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AirlineSetting;

class AirlineSettingController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all()); 
    
        $request->validate([
            'keywords' => 'nullable|array',
            'keywords.*' => 'string',
        ]);
    
        $airlineSetting = AirlineSetting::firstOrNew(['id' => 1]);
    
   
        $keywordsJson = json_encode($request->keywords);
    
        $airlineSetting->keywords = $keywordsJson;
        $airlineSetting->save();
    
        return back()->with('success', 'Settings saved successfully.');
    }
    
    
}