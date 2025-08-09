<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RosterSettingController extends Controller
{
    public function index()
    {

        return view('pages.apps.hr-module.RosterSetting.index');
    }
}
