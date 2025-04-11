<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class autoDeploymentController extends Controller
{
  public function index(){
    return view("pages.apps.autodeploy");
  }
  
  public function deploy(){
    $output = shell_exec('bash /var/www/staging/deploy.sh 2>&1');
    return "<pre>$output</pre>";
  }
  
  public function npmdeploy(){
    $output = shell_exec('bash /var/www/staging/npmdeploy.sh 2>&1');
    return "<pre>$output</pre>";
  }
}
