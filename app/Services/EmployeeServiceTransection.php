<?php

namespace App\Services;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EmployeeServiceTransection
{
    public function __construct()
    {
        //
    }

    /**
     * Save Employee History
     * 
     * @param int $employee_id
     * @param string $date
     * @param bool $is_off
     * @param bool $is_leave
     * @param bool $is_not_available
     * @param bool $is_partially_available
     * @param array $partially_not_available
     * 
     * @return bool
     */
    public function saveEmployeeHistory(
        $employee_id,
        $date,
        $is_off = false,
        $is_leave = false,
        $is_not_available = false,
        $is_partially_available = false,
        $partially_not_available = []
    ) {


       
        try {
            // Prepare the data for insertion
            $data = [
                'employee_id' => $employee_id,
                'date' => $date,
                'is_off' => $is_off,
                'is_leave' => $is_leave,
                'is_not_available' => $is_not_available,
                'is_partially_available' => $is_partially_available,
                'partially_not_available' => json_encode($partially_not_available), // Save as JSON
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert into the database
            DB::table('employee_service_transections')->insert($data);

            return true;
        } catch (Exception $e) {
            // Log the error
            Log::error('Failed to save employee history: ' . $e->getMessage());
            return false;
        }
    }
}
