<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('airlines_settings', function (Blueprint $table) {
            $table->id();
            $table->text('keywords')->nullable(); 
            $table->unsignedBigInteger('airline_id')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airlines_settings');
    }
};
