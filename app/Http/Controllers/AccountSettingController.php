<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\NotificationSound;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AccountSettingController extends Controller
{
    public function index()
    {
        $defaultSounds = NotificationSound::all(); 
        $user_setting = User::select('notification_audio')->where('id', Auth::user()->id)->first();
        $customSound = str_replace('sounds/', '', ltrim($user_setting->notification_audio, '/'));
        
        return view('pages.apps.accountSetting.accountsetting', compact('defaultSounds','customSound'));
    }

    public function uploadNotificationAudio(Request $request)
    {
        $request->validate([
            'notification_audio' => 'required|mimes:mp3,wav,ogg|max:2048',
        ]);
    
        $user = Auth::user();
    
        if ($request->hasFile('notification_audio')) {
            $file = $request->file('notification_audio');
            $destinationPath = public_path('sounds');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);
            $user->notification_audio = '/'.'sounds/' . $filename;
            $user->notification_sound_id = null;
            $user->save();
        }   
        elseif ($request->notification_sound_id) {
            $sound = NotificationSound::find($request->notification_sound_id);
            if ($sound) {
                $user->notification_sound_id = $sound->id;
                $user->notification_audio = $sound->file_path;
            }
        }

    
        Flasher::addSuccess("Setting added Successfully");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
        // return back()->with('success', 'Notification audio saved.');
    }

    // public function usersound(Request $request)
    // {

    //     // $request->validate([
    //     //     'notification_sound_id' => 'required|mimes:mp3,wav,ogg|max:2048',
    //     // ]);

    //     $sound = NotificationSound::where('id', $request->notification_sound_id)->first();
    //     // dd($request->all(),$sound);

    //     $user = Auth::user();
    //     if ($user) {
    //         $user->notification_audio = $sound->file_path;
    //         $user->notification_sound_id =  $sound->id;
    //         $user->save();
    //     }
    
    //     Flasher::addSuccess("Company Name Update Successfully");

    //     return response()->json([
    //         'status' => true,
    //         'flasher' => Flasher::render(),
    //     ]);
    //     }


}
