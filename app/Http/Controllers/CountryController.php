<?php

namespace App\Http\Controllers;

use App\Models\Admin\Country;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::all(); // Adjust this based on your model and database setup

        return view('pages.apps.airlines.partials.list', [
            'countries'=> $countries,
        ]);
    }
}
