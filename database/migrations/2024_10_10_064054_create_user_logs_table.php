<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('user_devices_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to users table
            $table->string('two_factor_code')->nullable(); // Two-factor code can be null
            $table->string('ip_address'); // Store the IP address
            $table->string('type'); // Store the type of login (e.g., web, mobile)
            $table->timestamp('login_date')->useCurrent(); // Store the login date, default to now
            $table->string('browser'); // Store the browser name
            $table->string('macaddress'); // Store the operating system
            $table->string('os'); // Store the operating system
            $table->string('ip')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('country')->nullable();
            $table->string('country_name')->nullable();
            $table->string('country_flag')->nullable();
            $table->string('country_flag_emoji')->nullable();
            $table->string('country_currency_code')->nullable();
            $table->string('country_currency_symbol')->nullable();
            $table->string('continent_code')->nullable();
            $table->string('continent_name')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('org')->nullable();
            $table->string('postal')->nullable();
            $table->string('timezone')->nullable();
            $table->boolean('is_eu')->nullable();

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
