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
        Schema::table('flights_comm', function (Blueprint $table) {
            $table->string('smlaa_ath_c2')->nullable();
            $table->string('auth_y')->nullable();
            $table->string('after_mactow')->nullable();
            $table->string('aircraft_1')->nullable();
            $table->string('aircraft_2')->nullable();
            $table->string('aircraft_3')->nullable();
            
            $table->integer('transit_h1')->default(0);
            $table->integer('transit_h2')->default(0);
            $table->integer('transit_h3')->default(0);
            $table->integer('transit_h4')->default(0);
            
            $table->integer('reload_h1')->default(0);
            $table->integer('reload_h2')->default(0);
            $table->integer('reload_h3')->default(0);
            $table->integer('reload_h4')->default(0);
            
            $table->integer('subtotal_h1')->default(0);
            $table->integer('subtotal_h2')->default(0);
            $table->integer('subtotal_h3')->default(0);
            $table->integer('subtotal_h4')->default(0);
            
            $table->integer('onload_h1')->default(0);
            $table->integer('onload_h2')->default(0);
            $table->integer('onload_h3')->default(0);
            $table->integer('onload_h4')->default(0);
            
            $table->integer('total_h1')->default(0);
            $table->integer('total_h2')->default(0);
            $table->integer('total_h3')->default(0);
            $table->integer('total_h4')->default(0);
            
            $table->integer('maximum_h1')->default(0);
            $table->integer('maximum_h2')->default(0);
            $table->integer('maximum_h3')->default(0);
            $table->integer('maximum_h4')->default(0);
        });
    }

    public function down()
    {
        Schema::table('flights_comm', function (Blueprint $table) {
            $table->dropColumn([
                'smlaa_ath_c2', 'auth_y', 'after_mactow', 'aircraft_1', 'aircraft_2', 'aircraft_3',
                'transit_h1', 'transit_h2', 'transit_h3', 'transit_h4',
                'reload_h1', 'reload_h2', 'reload_h3', 'reload_h4',
                'subtotal_h1', 'subtotal_h2', 'subtotal_h3', 'subtotal_h4',
                'onload_h1', 'onload_h2', 'onload_h3', 'onload_h4',
                'total_h1', 'total_h2', 'total_h3', 'total_h4',
                'maximum_h1', 'maximum_h2', 'maximum_h3', 'maximum_h4'
            ]);
        });
    }
};
