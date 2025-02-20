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
        Schema::create('library', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('abbr');
            $table->text('details')->nullable();
            $table->string('type')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('edition_no')->nullable();
            $table->unsignedBigInteger('folder_id')->nullable();
          
            $table->foreign('folder_id')->references('id')->on('libraries_folders')->onDelete('set null');

            
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('library');
    }
    
};
