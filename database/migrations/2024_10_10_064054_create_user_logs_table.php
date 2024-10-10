<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('user_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to users table
            $table->string('ip_address'); // Store the IP address
            $table->string('type'); // Store the type of login (e.g., web, mobile)
            $table->timestamp('login_date')->useCurrent(); // Store the login date, default to now
            $table->string('browser'); // Store the browser name
            $table->string('os'); // Store the operating system
            $table->string('country'); // Store the country
            $table->timestamps(); // created_at and updated_at timestamps
            $table->timestamp('expire_at')->nullable(); // Expiry time, can be null
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_logs');
    }

};
