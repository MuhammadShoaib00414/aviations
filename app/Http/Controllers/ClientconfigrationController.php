<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotificationSound;
use App\Models\ClientConfiguration;
use App\Models\company_dayoff_settings;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ClientconfigrationController extends Controller
{
    public function create()
    {
        // return view('pages.apps.settings.companysettings');
        $logos = ClientConfiguration::all();
        return view('pages.apps.settings.companysettings', compact('logos'));
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'name' => 'required|string|max:255',
        ]);

        // Check if a record already exists
        $existingRecord = ClientConfiguration::first();

        // Handle file upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
            $file->move(public_path('attachments'), $filename); // Save in public/attachments
            $publicPath = 'attachments/' . $filename; // Relative path for the database

            // Delete the old image file if it exists
            if ($existingRecord && file_exists(public_path($existingRecord->logo_path))) {
                unlink(public_path($existingRecord->logo_path));
            }
        }

        // Update or create the record
        if ($existingRecord) {
            // Update the existing record
            $existingRecord->update([
                'name' => $request->input('name'),
                'logo_path' => $publicPath,
            ]);
        } else {
            // Create a new record if none exists
            ClientConfiguration::create([
                'name' => $request->input('name'),
                'logo_path' => $publicPath,
            ]);
        }

        // Set a flash message for the next request
        session()->flash('success', 'Image saved');

        // Return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Image saved',
            'imagePath' => asset($publicPath), // Full public URL
        ]);
    }

    public function updateAllClientConfig(Request $request)
    {


        $request->validate([
            'company_name' => 'required|string|max:255',
            'country_name' => 'required|string|max:255',
            'company_phone' => 'nullable|numeric',
            'company_email' => 'nullable|email|max:255',
            'company_address' => 'nullable|string|max:255',
            'country_code' => 'required|string|max:5',
            'notification_audio' => 'nullable|file|mimes:mp3,wav,aac,ogg|max:5120',
        ]);

        $config = ClientConfiguration::firstOrNew();

        $config->company_name = $request->company_name;
        $config->country_name = $request->country_name;
        $config->company_phone = $request->company_phone;
        $config->company_email = $request->company_email;
        $config->company_address = $request->company_address;
        $config->legal_name = $request->company_legal_name;
        $config->company_abbr = $request->company_abbr;
        $config->company_billing_currency = $request->company_billing_currency;
        $config->company_color = $request->company_color;
        $config->country_code = strtoupper($request->country_code);


        $config->save();

        if ($request->hasFile('notification_audio')) {
            $file = $request->file('notification_audio');
            $filename = 'sound_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('sounds'), $filename);

            NotificationSound::create([
                'name' => $file->getClientOriginalName(),
                'file_path' => '/sounds/' . $filename,
            ]);
        }

        Flasher::addSuccess("Client configuration updated");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }

    public function updateDayOff(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'min_work_day' => 'required|numeric|max:6',
            'max_work_day' => 'required|numeric|max:6',
            'first_week_days' => 'required|numeric|max:6',
            'second_week_days' => 'required|numeric|max:6',

        ]);

        if ($validation->fails()) {
            $firstErrorMessage = $validation->errors()->first();
            Flasher::addError($firstErrorMessage);
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $validation->errors(),
            ]);
        }

        $off_cycle_pattern = [
            $request->first_week_days,
            $request->second_week_days,
        ];

        $setting = company_dayoff_settings::firstOrNew();
        $setting->min_work_days = $request->min_work_day;
        $setting->max_work_days = $request->max_work_day;
        $setting->off_cycle_pattern = $off_cycle_pattern;
        $setting->weekend_days  = $request->weekend_days;
        $setting->save();

        Flasher::addSuccess("Auto DayOff setting updated");

        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
        ]);
    }
    // public function updateCountry(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'country_name' => 'required|string|max:255',
    //         'country_code' => 'required|string|max:5'
    //     ]);

    //     $config = ClientConfiguration::first();
    //     if (!$config) {
    //         $config = new ClientConfiguration();
    //     }

    //     $config->country_name = $request->country_name;
    //     $config->country_code = strtoupper($request->country_code);
    //     $config->save();

    //     session()->flash('success', 'Country saved!');
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Country saved'
    //     ]);
    // }
    // public function updateCompany(Request $request)
    // {
    //     $request->validate([
    //         'company_name' => 'required|string|max:255',
    //     ]);
    //     $config = ClientConfiguration::first(); // or use condition
    //     if (!$config) {
    //         $config = new ClientConfiguration();
    //     }
    //     $config->company_name = $request->company_name;
    //     $config->save();

    //     Flasher::addSuccess("Company Name Update);

    //     return response()->json([
    //         'status' => true,
    //         'flasher' => Flasher::render(),
    //     ]);
    // }


    // public function CompanySound(Request $request)
    // {


    //     $validated = $request->validate([
    //         'notification_audio' => 'required|file|mimes:mp3,wav,aac,ogg|max:5120', // 5MB max
    //     ]);

    //     // Handle file upload
    //     if ($request->hasFile('notification_audio')) {
    //         $file = $request->file('notification_audio');
    //         $destinationPath = public_path('sounds');

    //         // Generate unique filename
    //         $filename = 'sound_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    //         $file->move($destinationPath, $filename);

    //         $filePath = '/sounds/' . $filename;

    //         NotificationSound::create([
    //             'name' => $file->getClientOriginalName(),
    //             'file_path' => $filePath,
    //         ]);

    //         Flasher::addSuccess("Company sound Added);

    //         return response()->json([
    //             'status' => true,
    //             'flasher' => Flasher::render(),
    //         ]);
    //     }

    //     return back()->with('error', 'File upload failed');
    // }
}
