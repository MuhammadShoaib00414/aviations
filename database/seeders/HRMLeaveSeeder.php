<?php

namespace Database\Seeders;

use App\Models\HRM\Leave;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HRMLeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $leaves = [];

        for ($i = 1; $i <= 200; $i++) {
            $startDate = Carbon::now()->subDays(rand(1, 30));
            $leaveDays = rand(1, 15);
            $endDate = $startDate->copy()->addDays($leaveDays);
    
            $leaves[] = [
                'employee_id' => rand(10, 100), 
                'leave_type_id' => rand(8, 11), 
                'applied_on' => $startDate->copy()->subDays(1)->toDateString(),
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'total_leave_days' => $leaveDays,
                'leave_reason' => 'Dummy reason ' . $i,
                'remark' => 'Auto-generated',
                'status' => 'Approved',
                'leave_attachment' => null, 
                'created_by' => rand(1, 3), 
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    
        Leave::insert($leaves);
    }
}
