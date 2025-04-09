<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HtpasswdController extends Controller
{
    public function htpasswdLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $file = storage_path('.htpasswd');
        if (!file_exists($file)) {
            return response()->json(['error' => 'Auth file missing'], 500);
        }

        foreach (file($file) as $line) {
            if (str_starts_with($line, "$username:")) {
                list($u, $hash) = explode(':', trim($line), 2);
                if (crypt($password, $hash) === $hash) {
                    session(['htpasswd_authenticated' => true]);
                    return redirect()->route('login');
                }
            }
        }
        return redirect()->back()->withErrors(['login' => 'Invalid .htpasswd credentials']);
    }
    
    public function showHtpasswdLogin()
    {
        return view('htpasswd-login');
    }
}