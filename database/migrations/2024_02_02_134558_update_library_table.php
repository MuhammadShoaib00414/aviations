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
        Schema::table('library', function (Blueprint $table) {
            $table->string('created_by_user')->nullable();
            $table->string('updated_by_user')->nullable();
            $table->string('uploaded_by_user')->nullable();
            $table->string('uploaded_document')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('library', function (Blueprint $table) {
            $table->dropColumn('created_by_user');
            $table->dropColumn('updated_by_user');
            $table->dropColumn('uploaded_by_user');
            $table->dropColumn('uploaded_document');
        });
    }
};
