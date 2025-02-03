<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AirlineContact;

class ContactController extends Controller
{
    // public function saveContacts(Request $request,$id)
    // {
    
    //     dd($request->all());
    //     // Validate the request
    //     $request->validate([
    //         'name_department.*' => 'required|string',
    //         'phone_no.*' => 'nullable|string',
    //         'email.*' => 'nullable|email',
    //         'airport.*' => 'required|string',
    //         'sita.*' => 'nullable|string',
    //     ]);

    //     // Save each contact
    //     foreach ($request->name_department as $index => $name) {
    //         AirlineContact::create([
    //             'name_department' => $name,
    //             'phone_no' => $request->phone_no[$index],
    //             'email' => $request->email[$index],
    //             'airport' => $request->airport[$index],
    //             'sita' => $request->sita[$index],
    //             'airline_id' => 1, // Replace with the actual airline ID
    //         ]);
    //     }

    //     return response()->json(['success' => true]);
    // }
}