<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;

class CreatePsmTables extends Migration
{
    public function up()
    {
        Schema::create('psm', function (Blueprint $table) {
            $table->id();
            $table->integer('flight_id')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('date')->nullable();
            $table->string('origin')->nullable();
            $table->string('segment')->nullable();
            $table->string('destination')->nullable();
            $table->integer('passengers')->nullable();
            $table->integer('ssr')->nullable();

            $table->string('type')->default('PSM'); // Stores type of record (e.g., CSRF, Manual)
            // Special Service Requests (SSR) Breakdown
            $table->integer('wchr_y')->nullable(); // Wheelchair Requests (Y Class)
            $table->integer('wchr_c')->nullable(); // Wheelchair Requests (C/J Class)
            $table->integer('wchs_y')->nullable(); // Wheelchair Requests with Stairs (Y Class)
            $table->integer('wchs_c')->nullable(); // Wheelchair Requests with Stairs (C/J Class)
            $table->integer('wchc_y')->nullable(); // Wheelchair Requests for Cabin (Y Class)
            $table->integer('wchc_c')->nullable(); // Wheelchair Requests for Cabin (C/J Class)
            $table->integer('wcmp_y')->nullable(); // Wheelchair Requests for Movement (Y Class)
            $table->integer('wcmp_c')->nullable(); // Wheelchair Requests for Movement (C/J Class)
            $table->integer('blnd_y')->nullable(); // Blind Passenger Requests (Y Class)
            $table->integer('blnd_c')->nullable(); // Blind Passenger Requests (C/J Class)
            $table->integer('petc_y')->nullable(); // Pet in Cabin Requests (Y Class)
            $table->integer('speq_y')->nullable(); // Special Equipment Requests (Y Class)
            $table->integer('wchr_m')->nullable(); // Tier Requests (C/J Class)
            $table->integer('wchs_m')->nullable(); // Tier Requests (C/J Class)
          


            // Additional SSR Types (if needed)
            $table->integer('lang_y')->nullable(); // Language Requests (Y Class)
            $table->integer('lang_c')->nullable(); // Language Requests (C/J Class)
            $table->integer('tier_y')->nullable(); // Tier Requests (Y Class)
            $table->integer('tier_c')->nullable(); // Tier Requests (C/J Class)
            $table->timestamps();
        });

        Schema::create('psm_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psm_id')->constrained('psm')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('seat')->nullable();
            $table->string('special_request')->nullable();
            $table->string('flight')->nullable();
            $table->string('class')->nullable();
            $table->string('remarks')->nullable(); // Additional remarks (e.g., "COMBINATION OF PRM AND INFT")
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('psm_details');
        Schema::dropIfExists('psm');
    }
}
