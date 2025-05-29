<?php

namespace App\Http\Controllers;

use App\Models\Admin\Sla;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\AirlineSlaService;

class userdevicesaccessController extends Controller
{
    public function index()
    {
        UserDevice::query()->update([
            'device_approved' => 1,
            'device_status' => 'Active',
            'status' => 'approved',
        ]);

        return response()->json([
            'message' => 'All devices approved successfully!',
        ]);
    }
    public function sladelete()
    {
        Sla::whereIn('id', [
            26,
            31,
            154,
            364,
            538,
            572,
            496,
            576,
            367,
            325,
            599,
            294,
            624,
            636
        ])->delete();
        return response()->json([
            'message' => 'All garbage deleted successfully!',
        ]);
    }

    public function slaairlinedelete()
    {
        DB::transaction(function () {
            // Step 1: Retrieve all inactive records from airline_sla_services
            $inactiveServices = AirlineSlaService::where('status', 'inactive')->get();

            // Step 2: Get all unique airline_sla_id values
            $airlineSlaIds = $inactiveServices->pluck('airline_sla_id')->unique();

            // Step 3: Delete records from the Sla table that match these ids
            Sla::whereIn('id', $airlineSlaIds)->delete();

            // Step 4: Delete the records from the airline_sla_services table
            AirlineSlaService::whereIn('airline_sla_id', $airlineSlaIds)->delete();
        });
        return response()->json([
            'message' => 'All garbage deleted successfully!',
        ]);
    }
}
