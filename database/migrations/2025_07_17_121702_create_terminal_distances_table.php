<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('terminal_distances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('airport_id')->nullable()->constrained('airports')->onDelete('set Null');
        // $table->unsignedBigInteger('airport_id');
        $table->string('terminal_from', 50);
        $table->string('terminal_to', 50);
        $table->integer('distance');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terminal_distances');
    }
};
