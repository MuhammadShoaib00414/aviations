<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HtpasswdController extends Controller
{
    // In your AuthController.php
    public function htpasswdLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $file = storage_path('.htpasswd');  // Path to the .htpasswd file

       // dd(storage_path('.htpasswd'));
        // Check if the .htpasswd file exists
        if (!file_exists($file)) {
            return response()->json(['error' => 'Auth file missing'], 500);
        }

        // Read the .htpasswd file and check credentials
        foreach (file($file) as $line) {
            if (str_starts_with($line, "$username:")) {
                list($u, $hash) = explode(':', trim($line), 2);
                if (crypt($password, $hash) === $hash) {
                    // If .htpasswd credentials are valid, set a session flag
                    session(['htpasswd_authenticated' => true]);
                    return redirect()->route('login');  // Redirect to Laravel login page
                }
            }
        }

        // If credentials do not match
        return redirect()->back()->withErrors(['login' => 'Invalid .htpasswd credentials']);
    }
    
    public function showHtpasswdLogin()
    {
        // Debug to see session status
        \Log::info('Htpasswd Authentication: ' . (session()->has('htpasswd_authenticated') ? 'Authenticated' : 'Not authenticated'));

        return view('htpasswd-login');
    }
}