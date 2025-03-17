<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToEmployeesAndUsersTable extends Migration
{
    public function up()
    {
        // Add indexes to hrm_employees table
        Schema::table('hrm_employees', function (Blueprint $table) {
            $table->index('department_id'); // Index on department_id
            $table->index('first_name');    // Index on first_name
            $table->index('last_name');     // Index on last_name
        });

        // Add index to users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('type'); // Index on type
        });
    }

    public function down()
    {
        // Remove indexes from hrm_employees table
        Schema::table('hrm_employees', function (Blueprint $table) {
            $table->dropIndex(['department_id']); // Drop index on department_id
            $table->dropIndex(['first_name']);   // Drop index on first_name
            $table->dropIndex(['last_name']);    // Drop index on last_name
        });

        // Remove index from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['type']); // Drop index on type
        });
    }
}
