<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class autoDeploymentController extends Controller
{
  public function index(){
    return view("pages.apps.autodeploy");
  }
}
