<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('crf_flights', function (Blueprint $table) {
            $table->id();
            $table->string('flight_code'); // Stores flight code (e.g., AC836, IB758)
            $table->integer('flight_id');  // Stores flight ID from parsed data
            $table->string('type')->default('CRF'); // Stores type of record (e.g., CSRF, Manual)
            $table->softDeletes('deleted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crf_flights');
    }
};
