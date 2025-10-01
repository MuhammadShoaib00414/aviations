<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_dayoff_settings', function (Blueprint $table) {
            $table->id();
            // Day off rules
            $table->enum('off_mode', ['consecutive','split','auto'])->default('auto');
            $table->unsignedTinyInteger('min_work_days')->default(3);
            $table->unsignedTinyInteger('max_work_days')->default(5);
            $table->unsignedTinyInteger('min_off_days')->default(1);
            $table->unsignedTinyInteger('max_off_days')->default(2);

            // Off cycle
            $table->boolean('off_cycle_enabled')->default(true);
            $table->json('off_cycle_pattern')->nullable(); // e.g. ["1","2"]
            $table->enum('off_cycle_start', ['1','2'])->default('1');

            // Weekend rules
            $table->boolean('weekend_mandatory')->default(true);
            $table->boolean('merge_to_weekend')->default(true);
            $table->json('weekend_days')->nullable(); // e.g. ["Saturday","Sunday"] or ["Friday","Saturday"]
            
        
            // Preferences
            $table->boolean('preferred_off_allowed')->default(true);
            // $table->json('preferred_priority')->nullable(); // e.g. {"1":"Thursday","2":"Monday","3":"Sunday"}

            // Other rules
            $table->boolean('streak_consider_leave')->default(false);
            $table->boolean('respect_holidays')->default(true);
            $table->boolean('use_planning_before_publish')->default(true);
            $table->boolean('allow_manual_swap')->default(true);
            $table->enum('default_status', ['planned','finalized'])->default('planned');

            $table->timestamps();
        });

        // Insert a default row (single row config)
        DB::table('company_dayoff_settings')->insert([
            'off_mode' => 'consecutive',
            'min_work_days' => 2,
            'max_work_days' => 5,
            'min_off_days' => 1,
            'max_off_days' => 2,
            'off_cycle_enabled' => true,
            'off_cycle_pattern' => json_encode(["1","2"]),
            'off_cycle_start' => '1',
            'weekend_mandatory' => true,
            'merge_to_weekend' => true,
            'preferred_off_allowed' => true,
            'weekend_days' => json_encode([6,0]), 
            'streak_consider_leave' => false,
            'respect_holidays' => true,
            'use_planning_before_publish' => true,
            'allow_manual_swap' => true,
            'default_status' => 'planned',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('company_dayoff_settings');
    }
};
