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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            
            // Reference to parent module (if any), allowing for nested modules
            $table->unsignedBigInteger('parent_id')->default(0); 
            
            // Add parent_module column (optional if it's needed separately)
            $table->string('parent_module')->nullable(); 
            
            // Module name and subname
            $table->string('name');
            $table->string('subname')->nullable();
            $table->string('permission_name')->nullable();
            
            // Optional icon for the module
            $table->string('icon')->nullable(); 
            
            // Control visibility in the menu, new tab, and quick links
            $table->boolean('hidden_menu')->default(0); // (0 = visible, 1 = hidden)
            $table->boolean('new_tab')->default(0); // (0 = no, 1 = yes)
            $table->boolean('quick_links')->default(0); // (0 = no, 1 = yes)
            
            // Timestamps for created_at and updated_at
            $table->timestamps();
            
            // Add soft delete column for handling deletions
            $table->softDeletes(); // Adds a `deleted_at` column for soft deletes
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
