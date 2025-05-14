<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;

use Illuminate\Http\Request;

class LogViewerController extends Controller
{
     public function show()
    {
        $path = storage_path('logs/laravel.log');

        if (!File::exists($path)) {
            abort(404, 'Log file not found.');
        }

        $logs = File::get($path);
        return response("<pre>$logs</pre>");
    }
}
