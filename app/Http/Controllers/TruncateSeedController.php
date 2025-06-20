<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class TruncateSeedController extends Controller
{
    public function truncateTable()
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $tables = ['modules', 'permissions'];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return '<div style="text-align:center;">
                <h1 style="text-align:center;">Tables Truncate Successfully.</h1>
                <h4 style="text-align:center;"><a href="' . url("/Auto-Deploy") . '" style="text-align:center;">Go Back</a></h4>
            </div>';
    }

    public function runSeeder()
    {

        Artisan::call('db:seed', ['--class' => 'GenericRoleAndPermissionSeeder']);

        return '<div style="text-align:center;">
                <h1 style="text-align:center;">Seeder successfully run.</h1>
                <h4 style="text-align:center;"><a href="' . url("/Auto-Deploy") . '" style="text-align:center;">Go Back</a></h4>
            </div>';
    }
}
