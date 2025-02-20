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
            $table->dropColumn('uploaded_document');
        });

        // Add a foreign key column to reference the documents table
        Schema::table('library', function (Blueprint $table) {
            $table->foreignId('document_id')->nullable()->constrained('documents')->onDelete('set null');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('library', function (Blueprint $table) {
            $table->dropForeign(['document_id']);
            $table->dropColumn('document_id');
        });

        Schema::table('library', function (Blueprint $table) {
            $table->string('uploaded_document')->nullable();
        });
    }
};
