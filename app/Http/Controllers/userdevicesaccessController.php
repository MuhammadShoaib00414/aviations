<?php

namespace App\Http\Controllers;

use App\Models\UserDevice;
use Illuminate\Http\Request;

class userdevicesaccessController extends Controller
{
    public function index(){
        UserDevice::query()->update([
            'device_approved' => 1,
            'device_status' => 'Active',
            'status' => 'approved',
        ]);
    
        return response()->json([
            'message' => 'All devices approved successfully!',
        ]);  
      }
}
