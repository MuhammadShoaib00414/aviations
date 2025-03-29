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
        Schema::create('read_and_sign', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('library_id');
            $table->unsignedBigInteger('user_id');
            $table->boolean('status')->default(false);
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('signed_at')->nullable(); 
            $table->timestamp('time_limit')->nullable(); 
            $table->timestamps();

            $table->foreign('library_id')->references('id')->on('library')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('read_and_sign');
    }
};
