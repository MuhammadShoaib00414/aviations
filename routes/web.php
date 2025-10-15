<?php

use Carbon\Carbon;
use App\Models\UserDevice;
use GuzzleHttp\Middleware;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Mail\DelayNotificationMail;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Log;
use App\Models\EmailNotificationFhr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FhrController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\SlaController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AssetsController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\helpercontroller;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\RosterController;
use App\Http\Controllers\SafetyController;
use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AircraftController;
use App\Http\Controllers\HRM\UserController;
use App\Http\Controllers\HtpasswdController;
use App\Http\Controllers\TempFileController;
use App\Http\Controllers\AssetsInvController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DelayCodeController;
use App\Http\Controllers\hierarchyController;
use App\Http\Controllers\HRM\AssetController;
use App\Http\Controllers\HRM\LeaveController;
use App\Http\Controllers\HRM\StaffController;
use App\Http\Controllers\Admin\LogsController;
use App\Http\Controllers\ApiTestingController;
use App\Http\Controllers\EquipmentsController;
use App\Http\Controllers\FlightCommController;
use App\Http\Controllers\FlightTypeController;
use App\Http\Controllers\HRM\ReportController;
use App\Http\Controllers\NetworkOTPController;
use App\Http\Controllers\OTPNetworkController;
use App\Http\Controllers\ChoosePanelController;
use App\Http\Controllers\HRM\CompanyController;
use phpseclib3\File\ASN1\Maps\OrganizationName;
use App\Http\Controllers\AircraftTypeController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Api\ScrapperController;
use App\Http\Controllers\FlightNumberController;
use App\Http\Controllers\HRM\DocumentController;
use App\Http\Controllers\HRM\EmployeeController;
use App\Http\Controllers\HRM\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StaffServiceController;
use App\Http\Controllers\SystemAccessController;
use App\Http\Controllers\BillingReportController;
use App\Http\Controllers\HRM\SLAReportController;
use App\Http\Controllers\Occ\OpsReportController;
use App\Http\Controllers\Occ\PaxReportController;
use App\Http\Controllers\Occ\PtsReportController;
use App\Http\Controllers\Occ\SCMReportController;
use App\Http\Controllers\Occ\ULDReportController;
use App\Http\Controllers\RosterSettingController;
use App\Http\Controllers\StaffLocationController;
use App\Http\Controllers\AccountSettingController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\AdminDelayCodeController;
use App\Http\Controllers\AirlineLibraryController;
use App\Http\Controllers\AirlineSettingController;
use App\Http\Controllers\AssetInventoryController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\autoDeploymentController;
use App\Http\Controllers\FlightPositionController;
use App\Http\Controllers\HRM\DepartmentController;
use App\Http\Controllers\HRM\WorkinghourConroller;
use App\Http\Controllers\SystemSecurityController;
use App\Http\Controllers\Admin\AttendaceController;
use App\Http\Controllers\Admin\LeaveTypeController;
use App\Http\Controllers\HRM\DesignationController;
use App\Http\Controllers\HRM\PayRollHourController;
use App\Http\Controllers\HRM\StaffReportController;
use App\Http\Controllers\LicenseApprovalController;
use App\Http\Controllers\Admin\TurnAroundController;
use App\Http\Controllers\FlightNumberDataController;
use App\Http\Controllers\HRM\BiddingLeaveController;
use App\Http\Controllers\HRM\RosterReportController;
use App\Http\Controllers\RolesPermissionsController;
use App\Http\Controllers\SettingsTemplateController;
use App\Http\Controllers\Admin\FlightStaffController;
use App\Http\Controllers\Admin\FlightWatchController;
use App\Http\Controllers\FlightPositionNewController;
use App\Http\Controllers\userdevicesaccessController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\ClientconfigrationController;
use App\Http\Controllers\MasterAircraftTypeController;
use App\Http\Controllers\Occ\FlightScheduleController;
use App\Http\Controllers\Occ\MonthlyStaticsController;
use App\Http\Controllers\TelephoneDirectoryController;
use App\Http\Controllers\TrainingsAndOfficeController;
use App\Http\Controllers\Admin\FlightTrackerController;
use App\Http\Controllers\Admin\OtherOperatorController;
use App\Http\Controllers\Admin\PublicHolidayController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\LeaveHierarchyController;
use App\Http\Controllers\EmailNotificationFhrController;
use App\Http\Controllers\AircraftCargoPositionController;
use App\Http\Controllers\Occ\PaxTransferReportController;
use App\Http\Controllers\StaffModulePermissionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\EmailNotificationGroupController;
use App\Http\Controllers\Admin\AdminFlightNumberController;
use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\LicenseApprovalEmailNotifiController;
use App\Http\Controllers\HRM\DepartmentController as HRMDepartmentController;



Route::get('/realtime-chat/{flightId}', function ($flightId) {
    return view('chat.realtime', compact('flightId'));
})->middleware('auth');

Route::get('/check-database', function () {
   dd( env('DB_DATABASE'));
});
Route::get('/download-log/{filename}', function ($filename) {
    if (!preg_match('/^laravel-\d{4}-\d{2}-\d{2}\.log$/', $filename)) {
        abort(404, 'Invalid filename');
    }
    $path = storage_path("logs/{$filename}");
    if (!file_exists($path)) {
        abort(404, 'Log file not found');
    }
    return response()->download($path);
})->middleware(['auth']); // protect route (optional)

Route::get('/testing/{date}', function ($date) {
    // $startDate = Carbon::now()->format('Y-m-d');
    // $endDate = Carbon::now()->addDays(7)->format('Y-m-d');
    // dispatch(new \App\Jobs\UpdateFutureFlightJob($startDate, $endDate))->onQueue('update-future-flights');
    // flightNumberVerify();
    // pairingFlightNumbers();
    flightSequenceByFlightNumber($date);
    // futureFlightSequenceByFlightNumber();
    // $im = \App\Models\Admin\IMAPMsgs::where('id',80061)->first();
    // createFlightSchedule($im);
});

//     use Webklex\IMAP\Facades\Client;
//     use App\Models\Admin\IMAPMsgs;
//     use App\libraries\MVTMessageParser;
//     Route::get('imap',function(){
//         $message = IMAPMsgs::where('id',633958)->first();

//         $parsedMessage = (new MVTMessageParser($message->message))->parse();
//         $raw_msg = $message->message;
//         MVTHandler($parsedMessage, $message, $raw_msg);
//         dd(date('d.m.Y'));
//         dd($parsedMessage);
//         $dateArgument = date('d.m.Y');
//         $client     = Client::account('default');
//         $client->connect();
//         $folder     = $client->getFolderByName('INBOX');
//         $query      = $folder->query();
//         $query      = $query->whereSubject('AI2029 / 05APR / DELFRA - ACARS Final Loadsheet (Extended) Edno 1');
//         $messages   = $query->on($dateArgument)->get();
//         foreach ($messages as $message) {

//             $message_body       = $message->getTextBody() ?: $message->getHTMLBody();
//             $attachments        = $message->getAttachments();
//             if ($attachments->count() > 0) {
//                 if($attachments[0]->getContentType() === "text/plain") {
//                     $attachment_body =  $attachments[0]->getContent(). "\n\n" . $message_body;
//                     $message_body    = trim($attachment_body);
//                 }
//             }
//             $message_datetime   = trim($message->getDate());
//             if($message?->getHeader()?->delivery_date) {
//                 $message_datetime = trim($message->getHeader()->delivery_date);
//             }
//             $message_id         = trim($message->getUid());
//             $message_subject    = trim($message->getSubject());
//             $message_source     = trim($message->getFrom()[0]->mail ?? "");
//             $message_received   = Carbon::parse($message_datetime)->setTimezone('UTC')->toDateTimeString();
//             $message_body       = str_replace(["<br />","<br>","<br/>"], ["\n","\n","\n"], $message_body);
//             $message_body       = strip_tags($message_body);

//             if($message_body) {
//                 $message_type       = IMAPMsgs::getMsgType($message_body);
//                 if(empty($message_type)) {
//                     $message_type       = Str::before($message_body, "\n");
//                 }
//                 if (IMAPMsgs::where(['message' => $message_body])->count() === 0) {
//                     $new_message = IMAPMsgs::create([
//                         'message_type'      => trim($message_type),
//                         'message_no'        => $message_id,
//                         'message'           => utf8_encode($message_body),
//                         'source'            => $message_source,
//                         'subject'           => $message_subject,
//                         'attachment'        => "",
//                         'received_datetime' => $message_received,
//                         'created_at'        => Carbon::now()->toDateTimeString(),
//                         'updated_at'        => Carbon::now()->toDateTimeString(),
//                         'is_manual'         => 1
//                     ]);
//                     Log::info(json_encode($new_message));
//                     // $this->info("Message# {$message_id} saved with type {$message_type}");
//                     /*
//                      * ==========================================
//                      * Creating Flight Schedule for new Message
//                      * ==========================================
//                      * */
//                     createFlightSchedule($new_message);
//                 }else{
//                     dd("Else");
//                     $this->info("Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.");
//                 }
//             }
//         }
//     });


Route::get('/test-aero', function () {
    $testData = '5178';
    $result = processAeroDataBox($testData);
    return $result;
});
Route::get('timezone', function () {
    $airports = \App\Models\Admin\Airport::all();
    foreach ($airports as $key => $airport) {
        if (!empty($airport->tz_database_time_zone)) {
            $carbon = Carbon::now(new DateTimeZone($airport->tz_database_time_zone));
            $offset = $carbon->format('P');
            if (!empty($offset)) {
                $offset = convertTimeZoneOffsetToFloat($offset);
                $airport->update(['timezone' => $offset]);
            }
        }
    }
});

Route::get('/flight-aw/{id}', [ApiTestingController::class, 'flightAware'])->name('updateFlightAware');
Route::get('/flight-ra/{id}', [ApiTestingController::class, 'flightRadar'])->name('updateFlightRadar');
Route::get('flight-sequences/{date}', [ApiTestingController::class, 'flightSequences'])->name('flightSequences');
Route::get('future-flight-sequences', [ApiTestingController::class, 'futureFlightSequences'])->name('futureFlightSequences');
Route::get('sync-aircraft-types', [ApiTestingController::class, 'syncAircraftTypes'])->name('syncAircraftTypes');
Route::get('read-excel', [ApiTestingController::class, 'readExcel'])->name('readExcel');
Route::get('imap-message-parse', [ApiTestingController::class, 'imapMessageParse'])->name('imapMessageParse');
Route::get('delete-raw-flights', [ApiTestingController::class, 'deleteRawFlights'])->name('deleteRawFlights');
Route::get('delete-duplicate/{id}', [ApiTestingController::class, 'deleteDuplicateFlight'])->name('deleteDuplicateFlight');
Route::get('auto-schedule', [ApiTestingController::class, 'autoSchedule'])->name('autoSchedule');




// Route::get('flight-aware', function () {
//     $n = Carbon::now();
//     $cutoffTime = Carbon::now()->addMinutes(15);
//     dd($cutoffTime);
//     flightAware15Min(1093,'fr_status',1);
//     // updateFlightStackDataApi(50606);
//     // getFlightData(307);
//     die();
//     // updateFlightByFlightAwareJob(307);
// });

// Route::post('flight-aware-job', function (Illuminate\Http\Request $request) {

//     dispatch(new App\Jobs\ProcessFlightAwareJob($request->id));
//     // ->delay(now()->addMinutes(2));
// });

// Route::get('email-test', function () {
//     // $sass = App\Models\HRM\StaffAirlineSla::all();
//     // foreach ($sass as $key => $sas) {
//     //     $e = App\Models\Employee::where('user_id',$sas->staff_id)->first();
//     //     $sas->update(['staff_id'=>$e->id]);
//     // }
//     // die();
//     // App\Models\HRM\StaffAirlineSla::update(['staff_id'])
//     $startDate = Carbon::yesterday()->startOfDay();
//     $endDate = Carbon::today()->endOfDay();

//     $h_airports = \App\Models\Admin\Airport::where('handling_airport', 1)->pluck('id')->toArray();

//     $flights = \App\Models\Admin\Flight::whereNotNull('atd')
//         ->where('flight_datetime', '>=', $startDate)
//         ->where('flight_datetime', '<=', $endDate)
//         ->where(function ($query) use ($h_airports) {
//             $query->whereIn('departure_airport_id', $h_airports)
//                 ->orWhereIn('arrival_airport_id', $h_airports);
//         })
//         ->whereHas('airline')
//         ->where('atd_email_send', 0)
//         ->orderBy('id', 'DESC')
//         ->limit(10)
//         ->get();

//     foreach ($flights as $key => $flight) {
//         $handling_airport_id = "";
//         if (in_array($flight->arrival_airport_id, $h_airports)) {
//             $handling_airport_id = $flight->arrival_airport_id;
//         } elseif (in_array($flight->departure_airport_id, $h_airports)) {
//             $handling_airport_id = $flight->departure_airport_id;
//         }

//         if (!empty($handling_airport_id)) {
//             $EmailNotificationFhr = \App\Models\EmailNotificationFhr::where([
//                 'airline_id' => $flight->airline_id,
//                 'airport_id' => $handling_airport_id
//             ])->first();


//             if (!empty($EmailNotificationFhr)) {
//                 $details = [
//                     'email' => json_decode($EmailNotificationFhr->emails),
//                     // 'delay' => $EmailNotificationFhr->atd_mintues,
//                     'flight_id' => $flight->id,
//                 ];
//                 $flight->update(['atd_email_send' => 2]);
//                 // Dispatch Email Job
//                 dispatch(new App\Jobs\SendEmailJob($details))->delay(now()->addMinutes($EmailNotificationFhr->atd_mintues));
//             } else {
//                 $flight->update(['atd_email_send' => 1]); //Skip
//             }
//         }
//     }
// });

// //Route::get('test-email', function () {
// //    $delayCode = App\Models\Admin\DelayCode::find(51);
// //
// //    // Make sure there is a DelayCode in the database
// //    if ($delayCode) {
// //        Mail::to('fahadcse8820@gmail.com')->send(new DelayNotificationMail($delayCode));
// //        return 'Email sent!';
// //    } else {
// //        return 'No DelayCode found!';
// //    }
// //});

// arrivals
//departures
//     $flights = getFrankfortAirportData("2025-03-26T22:00:00.000Z", "EI657", "departures");

//     // echo "<pre>";
//     return($flights);
//     // echo "</pre>";
// });
Route::get('/logs', [App\Http\Controllers\LogViewerController::class, 'show'])->middleware('auth');
Route::get('/updateflightsdata/{flightid}', [helpercontroller::class, 'updateFlightInfo']);

Route::get('/force-approve-devices', [userdevicesaccessController::class, 'index']);
Route::get('/force-delete-sla', [userdevicesaccessController::class, 'sladelete']);
Route::get('/force-delete-AirlineSla', [userdevicesaccessController::class, 'slaairlinedelete']);
Route::get('/force-employee-Shifts', [EmployeeController::class, 'assignRandomShiftsToEmployees']);



Route::get('get-frankfort-airport-data', function () {

    //BA903
    //EI657

    // arrivals
    //departures
    $flights = getFrankfortAirportData("2025-03-26T22:00:00.000Z", "EI657", "departures");

    // echo "<pre>";
    return ($flights);
    // echo "</pre>";
});

Route::get('get-hamburg-airport-data', function () {

    //BA903
    //EI657

    // arrivals
    //departures
    $flights = getHamburgAirportData("2025-03-27", "BA975");

    // echo "<pre>";
    return ($flights);
    // echo "</pre>";
});

Route::get('get-duesseldorf-airport-data', function () {

    //EI693
    //EI698

    // arrivals
    //departures
    $flights = getDuesseldorfAirportData("2025-05-06", "BWA230", "arrival");

    // echo "<pre>";
    return ($flights);
    // echo "</pre>";
});

Route::get('get-stuttgart-airport-data', function () {

    //sk1655
    //sk1656

    // arrivals
    //departures
    $flights = getstuttgartAirportData("2025-03-26", "SK1656", "departure");

    // echo "<pre>";
    return ($flights);
    // echo "</pre>";
});


Route::get('scrapper', function () {
    $flights = scrappedfetchFlights("FRA", "LHR", "BA", "04/10/2025", "04/10/2025");

    echo "<pre>";
    print_r($flights);
    echo "</pre>";
});
// routes/web.php

Route::get('/htpasswd-login', [HtpasswdController::class, 'showHtpasswdLogin'])->name('htpasswd-login');
Route::post('/htpasswd-login', [HtpasswdController::class, 'htpasswdLogin']);
Route::get('/Auto-Deploy', [autoDeploymentController::class, 'index']);
Route::post('/Auto-Deploy', [autoDeploymentController::class, 'deploy']);
Route::post('/Auto-Deploy-Npm', [autoDeploymentController::class, 'npmdeploy']);

Route::get('/forget-password', [RegisteredUserController::class, 'forgetPassword'])->name('forget-password');
Route::post('/otp-send', [RegisteredUserController::class, 'sendOtp'])->name('otp.send');
Route::get('/verify-otp', [RegisteredUserController::class, 'showOtpForm'])->name('otp.verify');
Route::post('/verify-otp', [RegisteredUserController::class, 'verifyOtp'])->name('otp.check');
Route::get('/resend-otp', [RegisteredUserController::class, 'resendOtp'])->name('otp.resend');
Route::get('/reset-password', [RegisteredUserController::class, 'showResetPassword'])->name('reset.password.form');
Route::post('/reset-password', [RegisteredUserController::class, 'submitResetPasswordForm'])->name('reset.password');

//User Admin Password Change
Route::get('password/reset', [PasswordResetLinkController::class, 'showResetForm'])->name('password.reset.form');
Route::post('password/reset', [PasswordResetLinkController::class, 'submitResetForm'])->name('store.reset.form');



Route::get('/add-capacity-data', [AircraftController::class, 'addCapacityFromFlight']);

Route::middleware(['authenticate.both'])->group(function () {
    Route::post('firebase-token', [DashboardController::class, 'firebaseToken']);

    Route::get('/home', function () {
        return view('home');  // Protected page after both authentications
    });


    Route::post('/update-fcm-token', [UserController::class, 'updateFcmToken'])
        ->middleware('auth');

    Route::post('/detect-delay-code', [DelayCodeController::class, 'detectAndNotifyDelayCode']);
    Route::get('/user/{id}/logs', [UserManagementController::class, 'showUserLogs'])->name('usercheck.logs');
    Route::post('/user/activity/logs', [UserManagementController::class, 'LogData'])->name('usercheck.LogData');
    Route::post('/user/view/logs', [UserManagementController::class, 'PageLogData'])->name('usercheck.PageLogData');

    Route::get('/clear-cache', function () {

        Artisan::call('config:clear');
        Artisan::call('config:cache');
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('view:cache');

        return '<div style="text-align:center;">
                <h1 style="text-align:center;">Cache , Config  Cache are cleared.</h1>
                <h4 style="text-align:center;"><a href="' . url("/") . '" style="text-align:center;">Go Back</a></h4>
            </div>';
    });




    Route::view('/user-view', 'pages.apps.hr-module.staff-profile.user-profile');
    Route::view('/roaster-view', 'pages.apps.hr-module.staff-profile.roaster-profile');

    Route::get('2fa/verify', [TwoFactorController::class, 'index'])->name('2fa.verify');
    Route::post('2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify.post');
    Route::get('/get-flash-message', function () {
        return Flasher::render();
    });

    // Route::view('/staff-report', 'pages.apps.hr-module.Staff-Report.Staff-Reports');
    Route::get('/search-list-report', [RosterController::class, 'searchListReport'])->name('searchListReport');

    // Safety Routes
    Route::get('/Safety', [SafetyController::class, 'index'])->name('admin.safety.index');
    Route::get('/GetSafetyData', [SafetyController::class, 'GetSafetyData'])->name('safety.getData');
    Route::post('/Safety', [SafetyController::class, 'store'])->name('safety.store');
    Route::put('/Safety-Update/{id}', [SafetyController::class, 'update'])->name('safety.update');
    Route::delete('/Safety-Delete', [SafetyController::class, 'destroy'])->name('safety.delete');
    // Announcement Routes

    Route::get('/announcement', [AnnouncementController::class, 'index'])->name('admin.announcement.index');
    Route::get('/Get-Position', [AnnouncementController::class, 'getPosition'])->name('announcement.getPosition');
    Route::get('/Get-Announcement', [AnnouncementController::class, 'getAnnouncementData'])->name('announcement.getAnnouncementData');
    Route::post('/announcement', [AnnouncementController::class, 'store'])->name('announcement.store');
    Route::post('/announcement-update/{id}', [AnnouncementController::class, 'update'])->name('announcement.update');
    Route::delete('/announcement-delete', [AnnouncementController::class, 'destroy'])->name('announcement.delete');
    Route::delete('/attachment-delete', [AnnouncementController::class, 'AttachmentDelete'])->name('attachment.delete');
    Route::post('/attachment-update', [AnnouncementController::class, 'AttachmentUpdate'])->name('attachment.update');

    Route::get("/Announcement-Dasboard", [AnnouncementController::class, 'AnnouncementDashboard'])->name("announcement.dashboard");
    Route::get("/Announcement-detail/{id}", [AnnouncementController::class, 'AnnouncementDetail'])->name("announcement.detail");
    //  Temp File Routes
    Route::post('/TempFile', [TempFileController::class, 'store'])->name('temp.store');
    Route::delete('/TempFileDelete', [TempFileController::class, 'delete'])->name('tempfile.delete');
    // Route::get('/airline.php', [sla_data_view_controller::class, 'index'])->name('todos.index');
    // Route::view('/choose-panel', 'pages.dashboards.choose_panel')->middleware(['auth', 'verified']);

    Route::post('/register-device', [DeviceController::class, 'requestRegistration'])->name('device.request')->middleware('auth');

    Route::middleware(['auth', 'verified', 'device.approved'])->group(function () {
        Route::post('/user/upload-audio', [AccountSettingController::class, 'uploadNotificationAudio'])->name('user.upload_audio');
        Route::get('/account-setting', [AccountSettingController::class, 'index'])->name('account.setting');
        Route::post('/account-sound', [AccountSettingController::class, 'usersound'])->name('account.setting.sound');
        Route::get('/choose-panel', function () {
            $user = auth()->user();
            $deviceApproved = UserDevice::where('user_id', $user->id)
                ->where('device_fingerprint', session('fingerprint'))
                ->where('device_approved', true)
                ->exists();
            return view('pages.dashboards.choose_panel', compact('deviceApproved'));
        });

        Route::post('/update-device-status', [DeviceController::class, 'updateStatus']);
        Route::delete('/devices/{id}', [DeviceController::class, 'destroy'])->name('devices.destroy');
        Route::post('/devices/{id}/reject', [DeviceController::class, 'reject'])->name('devices.reject');
        Route::post('/devices/{id}/restore', [DeviceController::class, 'restore'])->name('devices.restore');
        Route::post('/devices/{id}/approve', [DeviceController::class, 'approve']);
        Route::get('/user-devices', [DeviceController::class, 'DeviceRequest']);

        Route::get('/read-pdf', [PDFController::class, 'processPDF']);
        Route::get('/test-read-pdf', [PDFController::class, 'testReadPdf']);


        Route::get('/upload-pdf', [PDFController::class, 'index'])->name('upload-pdf.index');
        Route::post('/upload-pdf', [PDFController::class, 'upload'])->name('upload-pdf.upload');


        Route::get('/cpm-data-parse', [PDFController::class, 'showAddPSMForm'])->name('cpm.data.parse');
        Route::get('/flight-data-parse', [PDFController::class, 'AddPSMForm'])->name('flight.data.parse');


        Route::get('/parse-psm-data/{type?}', [PDFController::class, 'parsePSMData']);
        // Route::get('/choose-panel', [ChoosePanelController::class, 'index']);

        Route::get('/fetch-read-and-sign-records', [DashboardController::class, 'fetchRecords']);
        Route::get('otp-by-station', [DashboardController::class, 'otpByStation']);
        Route::get('otp-by-airline', [DashboardController::class, 'otpByAirline']);
        Route::get('fetch-attendance', [DashboardController::class, 'fetchAttendance']);
        Route::get('fetch-total-flights', [DashboardController::class, 'fetchTotalFlights']);

        Route::prefix('occ')->group(function () {
            Route::get('/flight-schedule', [FlightScheduleController::class, 'flightSchedule'])->name('occ.flightSchedule');
            Route::post('/flight-schedule/change-status', [FlightScheduleController::class, 'flightScheduleChangeStatus'])->name('occ.flightScheduleChangeStatus');
            Route::get('/upload-flight-schedule', [FlightScheduleController::class, 'uploadFlightSchedule'])->name('occ.uploadFlightSchedule')->middleware('can:Upload Schedule Create');
            Route::post('/upload-flight-schedule', [FlightScheduleController::class, 'submitUploadFlightSchedule'])->name('occ.submitUploadFlightSchedule')->middleware('can:Upload Schedule Create');
            Route::post('/upload-flight-schedule/create', [FlightScheduleController::class, 'storeUploadFlightSchedule'])->name('occ.storeUploadFlightSchedule');
            Route::get('/single-flight/{id}', [FlightScheduleController::class, 'singleFlight'])->name('occ.singleFlight');//->middleware('can:Single Flight View');
            Route::get('/single-flight-details/{id}', [FlightScheduleController::class, 'sinlgeFlightDetails'])->name('occ.sinlgeFlightDetails');//->middleware('can:Single Flight Detail View');
            Route::get('/single-flight-detail/edit/{id}', [FlightScheduleController::class, 'sinlgeFlightDetailEdit'])->name('occ.sinlgeFlightDetailEdit');//->middleware('can:Single Flight Detail Edit');
            Route::post('/single-flight-detail/update', [FlightScheduleController::class, 'sinlgeFlightDetailUpdate'])->name('occ.sinlgeFlightDetailUpdate');//->middleware('can:Single Flight Detail Edit');
            Route::get('/create-flight-schedule/{id}', [FlightScheduleController::class, 'createFlightSchedule'])->name('occ.createFlightSchedule');//->middleware('can:Single Flight Detail Create');
            Route::post('/save-flight-schedule', [FlightScheduleController::class, 'saveFlightSchedule'])->name('occ.saveFlightSchedule');//->middleware('can:Create Schedule Create');
            Route::get('flight-schedule/history/{id}', [FlightScheduleController::class, 'flightScheduleHistory'])->name('occ.flightScheduleHistory');//->middleware('can:Flight Schedule History View');
            Route::get('flight-schedule/update-flight/{id}', [FlightScheduleController::class, 'flightScheduleUpdateHistory']);
            Route::get('flight-schedule/removed-flight/{id}', [FlightScheduleController::class, 'flightScheduleRemovedHistory']);
            Route::post('delete-bulk-schedule', [FlightScheduleController::class, 'deleteBulkSchedule'])->name('occ.deleteBulkSchedule');//->middleware('can:Delete Bulk Schedule');
            Route::view('/flight-history', 'pages.apps.flight-tracker.flight-history');
            // Route::view('/PTS-report', 'pages.apps.occ.pts-report')->name('occ.PTS-report');
            Route::get('/pts-report', [PtsReportController::class, 'index'])->name('occ.PTS-report');
            Route::get('/pts-report-data', [PtsReportController::class, 'getPtsData'])->name('pts.report.data');
        });


        Route::prefix('flight')->group(function () {
            // Route::view('/Flights','pages.apps.flights-admin.index');
            Route::get('/list', [FlightController::class, 'index'])->name('flights.index')->middleware('can:Flight');
            Route::get('/edit', [FlightController::class, 'editFlight'])->name('flights.editFlight');
            Route::post('/update', [FlightController::class, 'updateFlight'])->name('flights.updateFlight');


            Route::get('/save-flight-staff-list', [FlightWatchController::class, 'saveFlightNotes'])->name('save.flight.staff-list');
        });
        // Leave Routes
        // Route::get('/user-calendar-data/{user_id}', [LeaveController::class, 'getCalendarData']);
        Route::get('/user-leaves/{user_id}', [LeaveController::class, 'getUserLeaveDates']);
        Route::get('/Leave-Log', [LeaveController::class, 'LeaveReport'])->name('hrm.LeaveReport');
        Route::get('/Leave-Log-data', [LeaveController::class, 'LeaveReportData'])->name('hrm.LeaveReportData');
        Route::get('/Leave-Summary-data', [LeaveController::class, 'LeaveSummaryReportData'])->name('hrm.LeaveSummaryReportData');
        Route::get('/getMonthButtonsAndThead', [LeaveController::class, 'getMonthButtonsAndTheadData'])->name('hrm.getMonthButtonsAndThead');
        Route::get('/GetLeaveSummaryTable', [LeaveController::class, 'GetLeaveSummaryTable'])->name('hrm.GetLeaveSummaryTable');
        // Route::get('/Leave-Log', [LeaveController::class, 'LeaveReport'])->name('hrm.LeaveReport');
        // Route::get('/Leave-Log-data', [LeaveController::class, 'LeaveReportData'])->name('hrm.LeaveReportData');
        // Route::get('/getMonthButtonsAndThead', [LeaveController::class, 'getMonthButtonsAndTheadData'])->name('hrm.getMonthButtonsAndThead');
        // Route::view('/Pax-report', 'pages.apps.occ.pax-report')->name('occ.pax-report');
        Route::view('/Pax-detailed-report', 'pages.apps.occ.pax-detailed')->name('occ.pax-detailed-report');
        // Route::view('/Pax-transfer-report', 'pages.apps.occ.pax-transfer-report')->name('occ.pax-transfer-report');
        // Route::view('/Scm-report', 'pages.apps.occ.scm-report')->name('occ.Scm-report');
        // Route::view('/Uld-report', 'pages.apps.occ.uld-report')->name('occ.Uld-report');

        // Pax Transfer Report Route
        Route::get('/Pax-transfer-report', [PaxTransferReportController::class, 'index'])->name('occ.pax-transfer-report');

        // Route::view('/Pax-transfer-report', 'pages.apps.occ.pax-transfer-report')->name('occ.pax-transfer-report');

        // SCM Report Route
        Route::get('/Scm-report', [SCMReportController::class, 'index'])->name('occ.Scm-report');

        // ULD Report Route
        Route::get('/Uld-report', [ULDReportController::class, 'index'])->name('occ.Uld-report');

        // Route::view('/Scm-report', 'pages.apps.occ.scm-report')->name('occ.Scm-report');
        // Route::view('/Uld-report', 'pages.apps.occ.uld-report')->name('occ.Uld-report');


        // Pax Report Routes

        Route::get('/Pax-report', [PaxReportController::class, 'index'])->name('occ.pax-report');
        Route::get('/Pax-report-data', [PaxReportController::class, 'PaxReportData'])->name('occ.pax-report-data');
        Route::get('/Pax-report-detail', [PaxReportController::class, 'PaxReportDetail'])->name("occ.pax-report-detail");
        Route::get('/Pax-report-detail-date', [PaxReportController::class, 'PaxReportDetailData'])->name("occ.pax-report-detail-date");

        Route::name('Operations.')->group(function () {
            Route::view('/under-construction3', 'pages.apps.under-construction.index')->name('under-construction3');
            Route::view('/GSE-List', 'pages.apps.GSE.index')->name('under-construction5');
        });
        Route::name('Irops.')->group(function () {
            Route::view('/under-construction4', 'pages.apps.under-construction.index')->name('under-construction4');
            Route::view('/under-construction1', 'pages.apps.under-construction.index')->name('under-construction1');
            Route::view('/under-construction2', 'pages.apps.under-construction.index')->name('under-construction2');
        });
        Route::name('Security.')->group(function () {
            Route::view('/under-construction5', 'pages.apps.under-construction.index')->name('under-construction5');
        });
        Route::name('System-Control.')->group(function () {
            Route::view('/under-construction6', 'pages.apps.under-construction.index')->name('under-construction6');
        });
        Route::get('security-dashboard', [SystemSecurityController::class, 'index'])->name('settings.security-dashboard.index');

        Route::view('/login-history', 'pages.apps.security.login-history')->name('settings.login-history');
        Route::view('/live-traffic', 'pages.apps.security.live-traffic')->name('settings.live-traffic');
        Route::get('/OPS-report', [OpsReportController::class, 'index'])->name('occ.opsreport');
        Route::get('flight-tracker', [FlightTrackerController::class, 'index'])->name('occ.flight-tracker.index');
        Route::get('/Monthly-Statics', [MonthlyStaticsController::class, 'index'])->name('occ.monthlystatics');

        Route::view('admin/upload-delay-codes', 'pages.apps.delay_codes.upload_delay')->name('admin.upload-delay-codes');

        Route::get('/Logs', [LogsController::class, 'index'])->name('admin.logs');
        Route::post('/Logs-data', [LogsController::class, 'LogData'])->name('admin.logs.data');
        Route::post('/Page-Logs-data', [LogsController::class, 'PageLogData'])->name('admin.pageLog.data');
        // Route::view('/announcement', 'pages.apps.announcement.index');
        // Route::view('/Logs', 'pages.apps.log.index');
        // Route::view('/Safety', 'pages.apps.safety.index');
        Route::view('/Flight-Schedule', 'pages.apps.flight-schedule.Flight-Schedule');
        Route::view('/Create-Schedule', 'pages.apps.flight-schedule.Create-Schedule');
        Route::view('/Upload-Schedule', 'pages.apps.flight-schedule.Upload-Schedule');
        Route::view('/SingleFlight', 'pages.apps.flight-schedule.singleFlight');
        Route::view('/sinlgeFlightDetails', 'pages.apps.flight-schedule.sinlgeFlightDetails');
        Route::view('/Flights', 'pages.apps.flights-admin.index');
        Route::view('/Edit-flight', 'pages.apps.flights-admin.Edit-flight');
        Route::get('/admin-assets', [AssetsController::class, 'index'])->name('assets');
        Route::post('/Assetstype', [AssetsController::class, 'AssetType'])->name('Assets.type');
        Route::POST('/NewAssets', [AssetsController::class, 'NewAsset'])->name('new.assets');

        Route::POST('/assign-asset', [AssetsController::class, 'assignAsset'])->name('assign.asset');
        Route::POST('/update-assign-asset', [AssetsController::class, 'updateassignAsset'])->name('assign.asset.update');
        Route::POST('/specific-assign-asset-update', [AssetsController::class, 'SpecificAssignAsset'])->name('assign.asset.specific');
        Route::post('/specific-assign-asset', [AssetsController::class, 'GetSpecificAssignAsset'])->name('assign.specific-assign-asset');
        Route::get('/asset-assignments/data', [AssetsController::class, 'getAssignments'])->name('asset.assignments.data');
        Route::get('/get-next-asset-id/{assetType}', [AssetsController::class, 'getNextAssetId']);

        Route::post('/upload-document', [AssetsController::class, 'uploadDocument'])->name('upload.document');
        Route::post('/edit-document', [AssetsController::class, 'updateDocument'])->name('edit.document');
        Route::post('/update-document', [AssetsController::class, 'updateEDocument'])->name('update.document');
        Route::delete('/asset-assignment/{id}/delete-document', [AssetsController::class, 'deleteDocument'])->name('asset.assignment.delete.document');

        Route::post('/upload-documentE', [AssetsController::class, 'uploadDocumentE'])->name('upload.documentE');
        Route::post('/edit-documentE', [AssetsController::class, 'updateDocumentE'])->name('edit.documentE');
        Route::delete('/asset-assignment/{id}/delete-documentE', [AssetsController::class, 'deleteDocumentE'])->name('asset.assignment.delete.documentE');


        Route::post('/return-Form', [AssetsController::class, 'returnform'])->name('return.Form');
        Route::delete('/assets/{id}', [AssetsController::class, 'destroy'])->name('assets.destroy');
        Route::get('/asset-types', [AssetsController::class, 'getAssetTypes'])->name('asset-types.get');

        Route::get('/assets/{id}', [AssetsController::class, 'show']);
        Route::put('/assets/{id}', [AssetsController::class, 'updateAsset'])->name('update.asset');
        Route::get('/assets/{id}/edit', [AssetsController::class, 'edit'])->name('assets.assign.edit');
        Route::get('/asset-types-data', [AssetsController::class, 'AssetTypeShow'])->name('asset.types.data');
        Route::get('/asset-types', [AssetsController::class, 'getassetTypes']);
        Route::delete('/assets-types/{id}/delete', [AssetsController::class, 'assetTypeDelete'])->name('assets.type.delete');
        Route::get('/asset-types/{id}/edit', [AssetsController::class, 'edittype']);
        Route::put('/asset-types/{id}', [AssetsController::class, 'updatetype']);
        // Route::view('/comment', 'pages.apps.comments.index');

        Route::get('/admin-error-inbox', [CommentController::class, 'index'])->name('comments');
        Route::POST('/comments-assign', [CommentController::class, 'create'])->name('comments.create');
        Route::POST('/comments-assign/{id}', [CommentController::class, 'create'])->name('comments.create.id');
        Route::get('/comments-assign/data', [CommentController::class, 'getComments'])->name('comments.assign.data');
        Route::delete('/comments-assign/{id}/delete-document', [CommentController::class, 'deleteDocument'])->name('comments.assign.delete.document');
        Route::post('/upload-comments-document', [CommentController::class, 'uploadDocument'])->name('comments.upload.document');
        Route::post('/comments.edit-document', [CommentController::class, 'updateDocument'])->name('comments.edit.document');
        Route::post('/comments-assign/{id}/update-status', [CommentController::class, 'updateStatus'])->name('comments.assign.update.status');
        Route::get('/comments-assign/{id}/edit', [CommentController::class, 'edit'])->name('comments.assign.edit');
        Route::put('/comments-assign/{id}', [CommentController::class, 'update'])->name('comments.assign.update');
        Route::delete('/comments-assign/{id}/delete', [CommentController::class, 'destroy'])->name('comments.destroy');


        Route::get('/tickets/data', [CommentController::class, 'getTicketsData']);
        Route::get('/errors', [CommentController::class, 'openTicket'])->name('openTicket');
        Route::post('/tickets/store', [CommentController::class, 'storeTicket'])->name('ticket.store');
        Route::get('/tickets/{id}', [CommentController::class, 'deleteTicket'])->name('tickets.destroy');


        Route::get('/suggestions', [CommentController::class, 'suggestionPage'])->name('suggestions');
        Route::get('/suggestion/data', [CommentController::class, 'getSuggestionData']);
        Route::post('/tickets/store', [CommentController::class, 'storeTicket'])->name('ticket.store');
        Route::get('/tickets/{id}', [CommentController::class, 'deleteTicket'])->name('tickets.destroy');

        Route::post('/equipment-types', [EquipmentsController::class, 'store']);
        Route::get('/equipment-types', [EquipmentsController::class, 'getEquipmentTypes']);
        Route::put('/equipment-types/{id}', [EquipmentsController::class, 'updatetype']);
        Route::get('/get-next-equipment-id/{equipmentType}', [EquipmentsController::class, 'getNextEquipmentId'])->name('next.equipment.id');
        Route::post('/new-equipment', [EquipmentsController::class, 'NewEquipment'])->name('new.equipment');
        Route::post('/equipment-assign', [EquipmentsController::class, 'EquipmentAssign'])->name('assign.equipment');
        Route::post('/update-equipment-assign', [EquipmentsController::class, 'UpdateEquipmentAssign'])->name('assign.equipment.update');
        Route::get('/equipment/data', [EquipmentsController::class, 'getAssignments'])->name('equipment.data');
        Route::post('/equipment.edit-document', [EquipmentsController::class, 'equipmentupdateDocument'])->name('equipment.edit.document');
        Route::post('/upload-equipment-document', [EquipmentsController::class, 'EQuploadDocument'])->name('equipment.upload.document');
        Route::post('/upload-equipment-acc-document', [EquipmentsController::class, 'EQuploadAccDocument'])->name('equipment.upload.acc.document');
        Route::delete('/equipment/Acc/{id}/delete-document', [EquipmentsController::class, 'deleteAccDocument'])->name('equipment.acc.delete.document');
        Route::delete('/equipment/{id}/delete-document', [EquipmentsController::class, 'deleteDocument'])->name('equipment.delete.document');
        Route::put('/new-equipment/{id}', [EquipmentsController::class, 'updateEquipment'])->name('New.Equipment.create.id');
        Route::get('/equipment/{id}/edit', [EquipmentsController::class, 'edit'])->name('equipment.assign.edit');
        Route::delete('/equipment/{id}', [EquipmentsController::class, 'destroy'])->name('equipment.destroy');
        Route::get('/equipment-types-data', [EquipmentsController::class, 'EquipmentTypeShow'])->name('Equipment.types.data');
        Route::delete('/equipment-types/{id}/delete', [EquipmentsController::class, 'equipmentTypeDelete'])->name('equipment.type.delete');
        Route::get('/equipment-types/{id}/edit', [EquipmentsController::class, 'edittype']);
        Route::get('/get-positions', [EquipmentsController::class, 'getPositions']);
        Route::get('/get-employees', [EquipmentsController::class, 'getEmployees']);
        Route::post('/get-specific-equip-assign-data', [EquipmentsController::class, 'getSpecificEquipAssignData'])->name('equipments.getSpecificEquipAssignData');


        Route::get('/asset-inventory/data', [AssetsInvController::class, 'getAssignments'])->name('asset.inventory.data');
        Route::get('/Admin-Inventory', [AssetsInvController::class, 'index'])->name('asset.inventory');
        Route::get('/Billing-Report', [BillingReportController::class, 'index'])->name('billingreport');
        Route::get('/Billing-Report-data', [BillingReportController::class, 'getBillingReportData'])->name('billing.report.data');
        Route::get('/export-billing-report', [BillingReportController::class, 'exportBillingReport'])->name('export.flights');
        Route::get('/export-to-excel-Airline-1', [BillingReportController::class, 'exportToExcelAirline1'])->name('exportAirline1.flights1');

        Route::get('/Billing-Report-2', [BillingReportController::class, 'index2'])->name('billingreport2');
        Route::get('/Billing-Report-data2', [BillingReportController::class, 'getBillingReportData2'])->name('billing.report.data2');
        Route::get('/export-to-excel', [BillingReportController::class, 'exportToExcel'])->name('export.flights2');
        Route::get('/export-to-excel-Airline', [BillingReportController::class, 'exportToExcelAirline'])->name('exportAirline.flights2');


        Route::get('/Device-registration', [DeviceController::class, 'index'])->middleware('can:Device Registration')->name('admin.Device-Registration');
        // Route::view('/Device-registration', 'pages.apps.device-registration.index')->middleware('can:Device Registration')->name('admin.Device-Registration');
        Route::view('/Flight-History', 'pages.apps.flight-tracker.flighthistory');
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/fetch-read-and-sign-records', [DashboardController::class, 'fetchRecords']);
        Route::get('otp-by-station', [DashboardController::class, 'otpByStation']);
        Route::get('otp-by-airline', [DashboardController::class, 'otpByAirline']);

        Route::get('otp-graph', [DashboardController::class, 'onTimePerfermance']);


        Route::get('/flight-watch', [FlightWatchController::class, 'index'])->name('flight-watch');
        Route::get('/staff-watch', [FlightStaffController::class, 'index'])->name('flight-staff')->middleware('can:Staff Watch View');
        Route::get('/staff-planning', [FlightStaffController::class, 'staffSequence'])->name('staff-planning');
        Route::get('/staff-sequence-create', [FlightStaffController::class, 'staffSequenceCreate'])->name('staff-sequence-create');
        Route::get('/turnaround-watch', [TurnAroundController::class, 'index'])->name('turnaround-watch');



        Route::name('user-management.')->group(function () {

            //        Route::resource('/user-management/users', UserManagementController::class);
            Route::resource('/user-management/roles', RoleManagementController::class);
            Route::resource('/user-management/permissions', PermissionManagementController::class);
        });

        Route::get('/users-admin', [UserManagementController::class, 'userAdminList'])->name('admin-list');
        Route::post('/users-admin-data', [UserManagementController::class, 'userAdminData'])->name('admin-data');
        Route::post('/update-user-type/{id}', [UserManagementController::class, 'updateUserType'])->name('update.user.type');
        Route::post('/update-user-permission/{id}', [UserManagementController::class, 'updateUserPermission'])->name('update.user.permission');
        Route::post('/handle-user-action/{id}', [UserManagementController::class, 'handleUserAction'])->name('handle.user.action');
        Route::get('/assign-permissions/{id}/{user_id}', [UserManagementController::class, 'assignPermission'])->name('permissions.assign');
        Route::post('/assign-permissions-data', [UserManagementController::class, 'assignPermissionData'])->name('permissions.assign.data');
        Route::post('/update-role-and-permissions/{id}/', [UserManagementController::class, 'updateRoleAndPermission'])->name('update-role-and-permissions');


        // Route::get('/user/logs', [UserManagementController::class, 'showUserLogs'])->name('test.logs');

        Route::post('/get-role-permissions', [UserManagementController::class, 'getRolePermissions'])->name('get-role-permissions');






        Route::post('/save-contacts', [AirlineController::class, 'saveContacts'])->name('admin.save.contacts');
        Route::post('/admin/delete-contact', [AirlineController::class, 'deleteContact'])->name('admin.delete.contact');

        Route::get('/upload', [ClientconfigrationController::class, 'create'])->name('upload.form');
        Route::post('/upload', [ClientconfigrationController::class, 'store'])->name('upload.save');
        // Route::post('/client/config/update-country', [ClientconfigrationController::class, 'updateCountry'])->name('client.config.update.country');
        // Route::post('/client/config/update-company', [ClientconfigrationController::class, 'updateCompany'])->name('client.config.update.company');
        // Route::post('/client/config/update-sound', [ClientconfigrationController::class, 'CompanySound'])->name('client.config.update.Sound');
        Route::post('/client/config/update-all', [ClientconfigrationController::class, 'updateAllClientConfig'])->name('client.config.update.all');

        Route::get('/organisation-hierarchy', [hierarchyController::class, 'hierarchy'])
            ->name('employee.hierarchy');
        Route::post('/org-chart-data', [HierarchyController::class, 'getOrgChartData'])->name('api.orgchart.data');
        Route::name('hr.')->group(function () {
            // Route::resource('/hr/staff', StaffController::class);

            Route::group(['middleware' => 'auth'], function () {
                Route::get('/hr/staff', [StaffController::class, 'index'])->name('staff.index')->middleware('can:Staff List');
                Route::get('get-employee-data', [StaffController::class, 'getEmployeeData'])->name('get-employee-data');
                Route::get('get-deleteStaff-data', [StaffController::class, 'getDeleteStaffData']);
                Route::get('get-terminateStaff-data', [StaffController::class, 'getTerminatedStaffData']);

                // Staff Restore & Multiple Delete Route Here
                Route::post('hr/staff/restore', [StaffController::class, 'restoreStaff'])->name('staff.restore');
                Route::delete('hr/staff/delete', [StaffController::class, 'MultipleStaffDelete'])->name('staff.MultipleStaffDelete');

                Route::get('/hr/staff/create', [StaffController::class, 'create'])->name('staff.create');
                Route::post('/hr/staff', [StaffController::class, 'store'])->name('staff.store');
                Route::get('/get-position-role/{position}', [StaffController::class, 'getRole']);
                Route::get('/hr/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
                Route::put('/hr/staff/{staff}', [StaffController::class, 'update'])->name('staff.update')->middleware('can:Staff List');
                Route::get('/hr/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy')->middleware('can:Staff List');
                Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
                Route::resource('department-organisation', OrganizationController::class)->middleware('can:Department Organization');
                Route::resource('leave-type', LeaveTypeController::class);
                Route::resource('public-holiday', PublicHolidayController::class)->middleware('can:Public Holiday');

                // Route::view('/payroll-hours/report', 'pages.apps.hr-module.payroll.payroll-hours-report')->name('hr.Payroll');
                // PayRoll Hour Route
                Route::get('/payroll-hours/report', [PayRollHourController::class, 'index'])->name('hr.Payroll');

                Route::resource('department-positions', PositionController::class);
                Route::resource('leave-hierarchy', LeaveHierarchyController::class);

                Route::get('/Leave-Setting', [DepartmentController::class, 'leave_settings'])->name('leave.settings');
                Route::post('/Leave-Setting/Update', [DepartmentController::class, 'leave_settings_update'])->name('leave.settings.update');

                Route::get('/Attendance-Setting', [DepartmentController::class, 'attendance_settings'])->name('attendance.settings');
                Route::post('/Attendance-Setting/Update', [DepartmentController::class, 'attendance_settings_update'])->name('attendance.settings.update');

                Route::get('/Gender-Setting', [GenderController::class, 'index'])->name('gender.settings.index');
                Route::get('/genders-data', [GenderController::class, 'data'])->name('gender.settings.data');
                Route::post('/genders-data-store', [GenderController::class, 'store'])->name('gender.settings.store');
                Route::get('/genders/{id}/edit', [GenderController::class, 'edit'])->name('gender.settings.edit');
                Route::post('/genders/update', [GenderController::class, 'update'])->name('gender.settings.update');
                Route::delete('/genders/{id}/delete', [GenderController::class, 'destroy'])->name('gender.settings.destroy');
                Route::get('/employee/genders/update', [GenderController::class, 'updateEmployeeGender'])->name('gender.updateEmployeeGender');

                // Roster Setting Route
                Route::get('/Roster-Setting', [RosterSettingController::class, 'index'])->name('roster.settings.index');
                Route::post('/Roster-Setting-Store', [RosterSettingController::class, 'store'])->name('roster.settings.store');
                Route::get('/Roster-Setting-Fetch', [RosterSettingController::class, 'fetch'])->name('roster.settings.fetch');




                Route::resource('public-holiday', PublicHolidayController::class)->middleware('can:Public Holiday');

                Route::post('leave-type-add', [LeaveTypeController::class, 'storeLeaveType'])->name('leave-type-add');
                Route::post('leave-type-upload/{id}', [LeaveTypeController::class, 'updateLeaveType'])->name('leaveType-update');
                Route::get('leave-type-delete/{id}', [LeaveTypeController::class, 'deleteLeaveType'])->name('leave-type-delete');
                Route::post('/calculate-total-days', [LeaveTypeController::class, 'calculateTotalDays']);


                Route::get('/hr/staff/service', [StaffController::class, 'StaffServices'])->name('staff-service.index');
                // Route::post('/public-holiday-store', [PublicHolidayController::class, 'store'])->name('public-holiday.store');
                //  Route::delete('/public-holiday-delete/{id}', [PublicHolidayController::class, 'destroy'])->name('public-holiday.destroy');
                //  Route::get('/public-holiday-edit/{id}', [PublicHolidayController::class, 'edit'])->name('public-holiday.edit');
                //  Route::put('/public-holiday-update/{id}', [PublicHolidayController::class, 'update'])->name('public-holiday.update');
                Route::post('/staff-reports/expiry-summary-data', [StaffReportController::class, 'getExpirySummaryData'])->name('staff.expiry.summary.data');
                Route::post('/staff-reports/expiry-report', [StaffReportController::class, 'ExpiryReportData'])->name('expiry-report-data');
            });

            Route::get('change-password', [UserController::class, 'changePasswordBlade'])->name('change-password');
            Route::post('hit-password-change', [UserController::class, 'saveChangePasswordForm'])->name('hit-password-change');

            Route::get('/hr/json', [StaffController::class, 'json'])->name('json');
            Route::get('/hr/getreportouser', [StaffController::class, 'getreportouser'])->name('getreportouser');

            Route::post('/update-actual-times', [StaffController::class, 'updateActualTimes'])->name('update.actual.times');

            Route::get('/hr/getPositions', [StaffController::class, 'getPositions'])->name('getPositions');
            Route::get('/hr/getRoleForPosition', [StaffController::class, 'getRoleForPosition'])->name('getRoleForPosition');
            Route::get('/hr/selecedPositions', [StaffController::class, 'selecedPositions'])->name('selecedPositions');

            Route::get('/admin/impersonate/{user}', [StaffController::class, 'impersonate'])->name('user.admin.impersonate');
            Route::post('/admin/stop-impersonate', [StaffController::class, 'stopImpersonate'])->name('user.admin.stopImpersonate');

            Route::get('/hr/import/employee/file', [StaffController::class, 'importFile'])->name('employee.file.import');
            Route::post('import/employee', [StaffController::class, 'import'])->name('employee.import');
            Route::get('export/employee', [StaffController::class, 'export'])->name('employee.export');

            // Route::view('/Leave-management','pages.apps.hr-module.leave-management.index');
            Route::get('/hr/leave-management/details/{leaveId}', [LeaveController::class, 'getLeaveDetails'])->name('leave.details');
            Route::get('/hr/leave-management/user-details/{leaveId}', [LeaveController::class, 'getUserLeaveDetailApproval'])->name('leave.user-details');

            Route::post('/staffservices-airline-toggle', [StaffServiceController::class, 'toggleAirlineService'])->name('staffservices-airline-toggle');
            Route::post('/BulkStaffServices-airline-toggle', [StaffServiceController::class, 'toggleBulkAirlineServices'])->name('BulkStaffServices-airline-toggle');
            Route::get('staff-service/{id}', [StaffController::class, 'staffservice'])->name('staffservice');
            Route::get('staff-service-airline', [StaffServiceController::class, 'airline_service'])->name('staffservices-airline');
            Route::get('staff-modules-permissions/{id}', [StaffModulePermissionController::class, 'index'])->name('staff-modules-permissions');
            Route::post('/staff-modules-permissions-save-airlines', [StaffModulePermissionController::class, 'saveAirlinesAndAirports'])->name('save.airlines');
            // Route::post('/staff-modules-permissions-save-airports', [StaffModulePermissionController::class, 'saveAirports'])->name('save.airports');

            // System Access Routes Here
            Route::post('/save-employee-authorized-airport', [SystemAccessController::class, 'saveAuthAirport'])->name('SaveEmployeeAuthAirport');
            Route::get('/employee-authorized-airport-data', [SystemAccessController::class, 'EmployeeAuthAirportData'])->name('EmployeeAuthAirportData');
            Route::delete('/delete-employee-authorized-airport', [SystemAccessController::class, 'DeleteEmployeeAuthAirport'])->name('DeleteEmployeeAuthAirport');
            Route::delete('/delete-multiple-employee-authorized-airport', [SystemAccessController::class, 'DeleteMultipleEmployeeAuthAirport'])->name('DeleteMultipleEmployeeAuthAirport');
            Route::post('/save-employee-authorized-airline', [SystemAccessController::class, 'saveAuthAirline'])->name('SaveEmployeeAuthAirline');
            Route::get('/employee-authorized-airline-data', [SystemAccessController::class, 'EmployeeAuthAirlineData'])->name('EmployeeAuthAirlineData');
            Route::delete('/delete-employee-authorized-airline', [SystemAccessController::class, 'DeleteEmployeeAuthAirline'])->name('DeleteEmployeeAuthAirline');
            Route::delete('/delete-multiple-employee-authorized-airline', [SystemAccessController::class, 'DeleteMultipleEmployeeAuthAirline'])->name('DeleteMultipleEmployeeAuthAirline');



            Route::post('/get-airports-by-airlines', [StaffModulePermissionController::class, 'getAirportsByAirlines']);
            Route::post('/get-airlines-by-airports', [StaffModulePermissionController::class, 'getAirlinesByAirports']);


            Route::post('/store-staff-service', [StaffController::class, 'storeStaffservice'])->name('storeStaffservice');

            Route::post('/hr/store-staff-all-services', [StaffController::class, 'storeStaffAllServices'])->name('storeStaffAllServices');

            Route::post('/hr/delete-employee-airline', [StaffController::class, 'deleteEmployeeAirline'])->name('deleteEmployeeAirline');
            Route::post('/delete-bulk-approve-staff', [StaffController::class, 'deleteBulkApprovedStaff']);

            Route::get('/hr/read-sign/{id}', [StaffController::class, 'readsign'])->name('readsign');
            Route::get('/hr/read-sign/{id}/change', [StaffController::class, 'getReadAndSignsData'])->name('readsign.data');
            Route::put('/update-read-date/{id}', [StaffController::class, 'updateReadDate']);

            Route::get('/hr/profileview/{id}/{source?}', [StaffController::class, 'profiles'])->name('profile.user');
            Route::post('/hr/profileview/customRangeDuties', [StaffController::class, 'ProfileCustomRangeDuties'])->name('profile.CustomRangeDuties');
            Route::post('/hr/profileview/monthlyDuties', [StaffController::class, 'ProfileMonthlyDuties'])->name('profile.monthlyDuties');

            Route::post('hr/read&sign-update-last-viewed', [StaffController::class, 'updateLastViewedReadSign']);
            Route::post('hr/read&sign-update-sign-at', [StaffController::class, 'updateSignReadSign']);

            Route::get('module-permission/{id}', [StaffController::class, 'getEmployeeAirlineAirports']);
            Route::get('/employee-airlines/delete/{id}', [StaffModulePermissionController::class, 'deleteEmployeeAirline']);
            Route::post('/employee-priority/store', [StaffModulePermissionController::class, 'SavePriorityLevelData']);

            Route::get('/hr/my-leave/{id}', [StaffController::class, 'hrLeaveDetails']);


            Route::get('leave-entitlement-data', [StaffController::class, 'getLeaveEntitlementData']);


            //Attach License
            Route::get('/hr/attach-licenses/data/{id}', [StaffController::class, 'getAttachLicensesData'])->name('attach-licenses.data');
            Route::get('/hr/license-approvals/{id}', [StaffController::class, 'hrLicenseApprovals'])->name('hr-licenseapprovals');
            Route::post('/hr/attach-license', [StaffController::class, 'hrAttachLicense'])->name('hrattachLicense');
            Route::post('/hr/licenses/upload', [StaffController::class, 'uploadDocument']);
            Route::post('/hr/licenses/remove', [StaffController::class, 'removeDocument']);
            Route::get('hr/attach-licenses/history/{id}', [StaffController::class, 'showHistory']);
            Route::get('hr/attach-licenses/delete/{id}', [StaffController::class, 'deleteAttachLicense'])->name('attach-license.delete');

            Route::post('/hr/attach-licenses/update-dex', [StaffController::class, 'updateDex'])->name('attach-licenses.update-dex');

            // Staff-Roster-Hour
            Route::get('/hr/staff-roster-hour/{id}', [StaffController::class, 'staffRosterHour']);

            // Office Duties in Staff Profile
            Route::get('/get-profile-roster-duties', [StaffController::class, 'staffOfficeDuties']);

            // Get Total Roster Hours
            Route::get('/get-total-roster-hours', [StaffController::class, 'getTotalRosterHours']);

            Route::get('user-profile/assets/data', [AssetsController::class, 'getUserProfileAssets'])->name('asset-profile-data');
            Route::get('accountable-assets-data', [AssetsController::class, 'accountableAsset']);
            Route::get('staff-equipment.data', [EquipmentsController::class, 'getStaffEquipment'])->name('staff-equipment.data');
            Route::post('/save-equipment-mark-hours', [EquipmentsController::class, 'storeEquipmentMarkHours']);
            Route::get('accountable-equipment.data', [EquipmentsController::class, 'getAccountableEquipment']);
            Route::post('store-equipment-maintenance', [EquipmentsController::class, 'equipmentMarkMaintenance']);
            Route::get('equipment-history/{id}', [EquipmentsController::class, 'getEquipmentHistory']);
            Route::delete('delete-equipment-history/{id}', [EquipmentsController::class, 'deleteEquipmentHistory']);
            Route::post('/equipment-history/update/{id}', [EquipmentsController::class, 'updateEquipmentHistory']);
            Route::view('/punctuality-network', 'pages.apps.occ.punctuality.punctuality-network');
            Route::view('/Report', 'pages.apps.occ.uld-inner');
            Route::view('/Airport-Map', 'pages.apps.airport-map-view.index');
            Route::view('/Licence-Approval', 'pages.apps.license-approval.index');
            Route::view('/Organisation', 'pages.apps.organisation.organisation');
            Route::view('/User-Modules', 'pages.apps.user-management.user-modules.index');
            Route::get('/Delay-codes', [AdminDelayCodeController::class, 'index'])->name('pages.apps.delay_codes.delay_code.index');
            Route::get('/OPS-report-data', [OpsReportController::class, 'OpsReportData'])->name('ops.report.data');


            Route::get('leave-request-data', [LeaveTypeController::class, 'getLeaveRequest'])->name('leave-request-data');
            Route::get('my-leave-information', [LeaveTypeController::class, 'getMyInformationData'])->name('my-leave-information');

            //Conditions
            Route::post('/conditions', [HRMDepartmentController::class, 'condition_store'])->name('condition.store');
            // In web.php
            Route::get('/conditions-data', [HRMDepartmentController::class, 'getConditionsData'])->name('conditions.data');
            Route::get('/trainings-and-other-duties-log-data', [TrainingsAndOfficeController::class, 'TrainingsAndOfficeDutiesLogs'])->name('TrainingsAndOfficeDutiesLogs');

            Route::put('/conditions/update/{id}', [HRMDepartmentController::class, 'condition_update'])->name('condition.update');
            Route::delete('/conditions-delete/{id}', [HRMDepartmentController::class, 'Conditiondestroy'])->name('delete.condition');

            // My Duties
            Route::get('/hr/my-duties', [StaffController::class, 'myDuties'])->name('my-duties');
            Route::post('/hr/store-my-duties', [StaffController::class, 'storeMyDuties'])->name('store-my-duties');
            Route::get('/My-duties', [StaffController::class, 'MyDutiesReport'])->name('my-duties-report');
            Route::get('/custome-range-duties', [StaffController::class, 'CustomRangeDuties'])->name('customRangeDuties');
            Route::get('/get-break-time', [StaffController::class, 'GetBreakTime'])->name('GetBreakTime');
            Route::post('/store-break-time', [StaffController::class, 'StoreBreakTime'])->name('StoreBreakTime');
            // Upload Staff
            Route::get('/hr/upload-staff', [StaffController::class, 'uploadStaff'])->name('upload-staff');
            Route::post('hr/staff/upload', [StaffController::class, 'storeUploadStaff'])->name('staff.upload');

            Route::get('upload-aircraft', [AircraftController::class, 'uploadAircraft']);
            Route::post('aircraft-imports', [AircraftController::class, 'storeUploadAircraft']);

            Route::post('/aircraft-codes', [AircraftController::class, 'storeSetData'])->name('aircraft-codes.store');




            Route::delete('/hr/lastlogin/{id}', [StaffController::class, 'logindestroy'])->name('employee.logindestroy');

            Route::resource('/hr/location', LocationController::class);
            Route::resource('/hr/companies', CompanyController::class);

            Route::resource('/hr/department', DepartmentController::class);
            Route::resource('/hr/designation', DesignationController::class);
            Route::resource('/hr/document', DocumentController::class);

            Route::get('/Shifts', [DepartmentController::class, 'shift_index'])->name('shift.index');
            Route::post('/Shifts/store', [DepartmentController::class, 'shift_store'])->name('shift.store');
            Route::put('/Shifts/{id}/update', [DepartmentController::class, 'shift_update'])->name('shift.update');
            Route::delete('/Shifts/{id}/delete', [DepartmentController::class, 'shift_destroy'])->name('shift.destroy');

            // Attendance TimeIn & TimeOut
            Route::post('/time-in', [AttendaceController::class, 'timeIn'])->name('time.in');
            Route::post('/time-out', [AttendaceController::class, 'timeOut'])->name('time.out');

            Route::post('/store-time-in', [AttendaceController::class, 'storeTimeIn'])->name('timein.store');
            Route::get('/timein/check', [AttendaceController::class, 'checkTimeIn'])->name('timein.check');

            Route::get('/hr-attendance-report', [AttendaceController::class, 'attendanceReport']);
            Route::get('/attendance/data', [AttendaceController::class, 'getAttendanceData'])->name('attendance.data');
            Route::get('/attendance/info/{id}', [AttendaceController::class, 'showInfo'])->name('attendance.info');

            //        Route::view('/Hr-attendance', 'pages.apps.attendance.index');

            //        Route::get('/hr/attendance/latest', [AttendaceController::class, 'getLatestAttendance'])->name('attendance.latest');


            Route::resource('/hr/working-hours', WorkinghourConroller::class);

            Route::post('/hr/update-profile-data', [UserController::class, 'updateProfileData'])->name('update-profile-data');
            Route::post('/hr/update-user-profile', [UserController::class, 'updateUserProfile']);
            Route::post('/hr/edit-profile', [UserController::class, 'editprofile'])->name('update.account');
            Route::post('picture', [UserController::class, 'updatePicture'])->name('update.picture');
            Route::post('/hr/edit-day-off', [UserController::class, 'editprofileDayOff'])->name('update.account.day-off');
            Route::post('/hr/edit-profile-user', [UserController::class, 'editprofileuser'])->name('update.accounts');
            Route::post('/hr/monthly/getdepartment', [ReportController::class, 'getdepartment'])->name('monthly.getdepartment');
            Route::post('/hr/employee/json', [EmployeeController::class, 'json'])->name('employee.json');
            Route::resource('/hr/account-assets', AssetController::class);
            Route::post('/hr/change-password', [UserController::class, 'updatePassword'])->name('update.password');
            Route::post('/hr/employee/getdepartment', [EmployeeController::class, 'getdepartment'])->name('employee.getdepartment');
            Route::post('/hr/update-not-work-availablity', [UserController::class, 'updateNotWorkAvailablity'])->name('update.notwork.availablity');
            Route::post('/hr/update-day-off', [UserController::class, 'updateDaysOff'])->name('update.days.off');
            Route::post('/hr/update-profile-details', [UserController::class, 'updateProfileDetails'])->name('update.profile.details');

            // leave Module
            Route::post('leave/changeaction', [LeaveController::class, 'changeaction'])->name('leave.changeaction');
            Route::post('leave/jsoncount', [LeaveController::class, 'jsoncount'])->name('leave.jsoncount');
            Route::resource('/hr/leave-management', LeaveController::class);
            Route::post('leave/StorebidLeave', [LeaveController::class, 'storeBidLeave'])->name('leave.storeBidLeave');

            Route::get('/entitlement-list', [LeaveController::class, 'entitlementData']);

            Route::get('/hr/leave-management-request', [LeaveController::class, 'showLeaveRequest'])->middleware('can:Leave Requests')->name('leave.request');


            Route::get('/pending-leaves', [LeaveController::class, 'pendingLeaves']);
            Route::get('/override-leaves', [LeaveController::class, 'overrideLeaves']);
            Route::get('/inline-leaves', [LeaveController::class, 'inLineLeaves']);
            Route::get('/approved-leaves', [LeaveController::class, 'approvedLeaves']);
            Route::get('/declined-leaves', [LeaveController::class, 'declinedLeaves']);
            Route::get('/void-leaves', [LeaveController::class, 'voidLeaves']);
            Route::get('/all-leaves', [LeaveController::class, 'allLeaves']);


            Route::get('/attendance-data', [AttendaceController::class, 'getAttendanceProfileData']);
            Route::get('/attendance/delete/{id}', [AttendaceController::class, 'deleteProfileAttendance']);
            Route::get('/attendance/edit/{id}', [AttendaceController::class, 'editProfileAttendance']);
            Route::post('/attendance/update', [AttendaceController::class, 'updateProfileAttendance']);
            Route::post('attendance_manual_entry', [AttendaceController::class, 'attandanceManualEntry']);
            Route::get('/get-employee-airport/{id}', [AttendaceController::class, 'getEmployeeAirport']);



            // Staff Report Module
            Route::get('/staff-reports', [StaffReportController::class, 'index'])->name('staff-reports');
            Route::post('/hr/update-license-date', [StaffReportController::class, 'updateLicenseDate'])->name('updateLicenseDate');

            // Roster Hour Report
            Route::get('/get-roster-hours-report', [StaffReportController::class, 'getRosterHoursReport']);
            //Export Roster Report
            Route::get('/export-report', [StaffReportController::class, 'getExportRosterReport']);

            // Staff Allocation Report
            Route::get('/staff-allocation-report', [StaffReportController::class, 'getStaffAllocationReport']);

            // By Staff
            Route::get('/get-staff-data', [StaffReportController::class, 'getbyStaffReport']);

            // Office Duty Report
            Route::get('/get-office-duty-data', [StaffReportController::class, 'getOfficeDutyReport']);

            // Get Flight by Airline
            Route::get('get-flights-by-airline', [StaffReportController::class, 'getFlightsByAirline']);

            Route::get('hr-setting', [DepartmentController::class, 'HRSetting']);
            Route::get('department-data', [DepartmentController::class, 'departmentData']);

            Route::get('position-data', [PositionController::class, 'positionData']);






            // By Airline Report
            Route::get('/get-airline-data', [StaffReportController::class, 'getAirlineReport']);

            // By Flight Report
            Route::get('/get-flight-data', [StaffReportController::class, 'getFlightReport']);

            // By Flight Date Report
            Route::get('/get-flight-by-date', [StaffReportController::class, 'getFlightByDate']);

            // Query Data Report
            Route::get('/querySearchReport', [RosterController::class, 'searchQueryReport'])->name('search.roster');
            Route::get('/query/{id}/edit', [RosterController::class, 'editQueryReport'])->name('edit.query');
            Route::post('/query/{id}', [RosterController::class, 'updateQueryData'])->name('query.update');
            Route::delete('/query-delete/{id}', [RosterController::class, 'deleteQueryData'])->name('query.delete');


            Route::get('/organisation-department/{id}', [OrganizationController::class, 'SeprateOrganisation'])->name('organisation');




            Route::get('/hr/leave-management/{id}', [LeaveController::class, 'show']);
            Route::post('/hr/leave-management/{id}', [LeaveController::class, 'update']);

            // SlA Report Route
            Route::get('/SLA-Report', [SLAReportController::class, 'index'])->name('slaReport');
            Route::post('/SLA-Report-Data', [SLAReportController::class, 'data'])->name('slaReportData');

            // Roster Report Route
            Route::get('/Roster-Report', [RosterReportController::class, 'index'])->name('rosterReport');
            Route::get('/Roster-Report-Data', [RosterReportController::class, 'RosterReport'])->name('rosterReportData');
            Route::get('/export-to-excel-Roster', [RosterReportController::class, 'RosterReportExport'])->name('rosterReportExport');

            //Bidding Leave Report Route
            Route::get('/Bidding-Leave-Report', [BiddingLeaveController::class, 'index'])->name('biddingLeaveReport');
            Route::get('/Bidding-Leave-Report-date', [BiddingLeaveController::class, 'data'])->name('biddingLeaveReport.data');






            Route::get('/Staff-Turnover', [StaffReportController::class, 'staff_turnover_index'])->name('staff_turnover_index')->middleware('can:Staff Turnover');

            // web.php
            Route::delete('/hr/leave-management/destroy/{id}', [LeaveController::class, 'destroy'])->name('leave.destroy');


            Route::get('leave_approval', [LeaveController::class, 'LeaveApproval']);

            Route::get('leave/{id}/get-action-data', [LeaveController::class, 'getActionData'])->name('leave.get-action-data');
        });

        Route::name('Otp.')->group(function () {
            //        Route::view('/By-station', 'pages.apps.occ.punctuality.by-station')->name('by-station');

            Route::get('/by-station-report', [OTPNetworkController::class, 'otpByStationReport'])->name('by-station');
            Route::get('otp-station-data', [OTPNetworkController::class, 'filterOTPStationData']);
            Route::get('/otp-airline-data', [OTPNetworkController::class, 'otpByAirline']);

            Route::get('/otp-network-report', [OTPNetworkController::class, 'otpNetworkReport'])->name('otp-network-report');
            Route::get('otp-network-data', [OTPNetworkController::class, 'filterOTPNetworkData']);

            Route::get('/get-OtpReport-Data', [OtpNetworkController::class, 'getOtpReportData'])->name('otp-report-data');

            Route::resource('otpnetwork', OTPNetworkController::class);
        });

        Route::delete('/airline/delete-image/{id}', [AirlineController::class, 'deleteImage'])->name('airline.deleteImage');

        Route::name('admin.')->group(function () {
            Route::get('pr/scrapper-weekly', function (Request $request) {
                $request->merge([
                    'from_date' => '2025-03-19',
                    'to_date' => '2025-03-23',
                    'airline_id' => 49,
                    'departure' => 503, //LHR
                    'arrival' => 337, //FRA
                ]);

                return app(ScrapperController::class)->prScrapperWeekly($request);
            })->name('prScrapperWeekly');

            Route::get('pr/scrapper', [ScrapperController::class, 'prScrapper'])->name('getPrScrapper');
            Route::post('pr/scrapper', [ScrapperController::class, 'prScrapperSubmit'])->name('prScrapperSubmit');
            Route::post('pr/scrapper-save', [ScrapperController::class, 'prScrapperSave'])->name('prScrapperSave');

            Route::resource('FHR', EmailNotificationFhrController::class);

            Route::resource('/admin/airports', AirportController::class);
            Route::get('/admin/airport/handling-airline', [AirportController::class, 'handling_airline'])->name('airport.handling_airline');
            Route::get('/admin/airport/all-airports', [AirportController::class, 'all_airports'])->name('airport.all_airports');
            Route::get('/admin/airport/add-form', [AirportController::class, 'addAirportForm'])->name('airport.addAirportForm');
            Route::post('/admin/airport/store', [AirportController::class, 'saveAirport'])->name('airport.saveAirport');
            Route::get('/admin/airport/edit-form/{id}', [AirportController::class, 'editAirportForm'])->name('airport.editAirportForm');
            Route::post('/admin/airport/update', [AirportController::class, 'updateAirportData'])->name('airport.updateAirport');
            Route::post('/admin/airport/delete-airports', [AirportController::class, 'deleteAirport'])->name('airport.deleteAirport');
            Route::post('/admin/airport/delete-multiple-airports', [AirportController::class, 'deleteMultipleAirport'])->name('airport.deleteMultipleAirport');
            Route::post('/admin/airports/remove-handling', [AirportController::class, 'remove_handling'])->name('airport.remove_handling');
            Route::get('/terminals/{airport_id}', [AirportController::class, 'getTerminalsByAirport'])->name('terminals.by.airport');
            Route::post('/admin/terminal/distance/store', [AirportController::class, 'TerminalDistancestore'])->name('terminal.distance.store');
            Route::get('/terminal-distances/{airport_id}', [AirportController::class, 'fetchByAirport']);

            Route::get('/admin/airport/aircraft/{id}', [AirportController::class, 'aircraft'])->name('airport-aircraft.index');
            Route::get('/aircraft-registrations/{type_id}', [AircraftTypeController::class, 'showAircraftByType'])->name('aircraft.registrations.byType');
            Route::get('/admin/show-aircraft/{type_id}', [AircraftTypeController::class, 'showAircraftReg'])->name('aircraft_reg_data');
            Route::post('/admin/aircraft_registration/update-config', [AircraftTypeController::class, 'updateConfig']);


            Route::get('/admin/airport/subfleet/{id}', [AirportController::class, 'subFleet'])->name('airport-subfleet.index');
            Route::get('/admin/airport/aircraft_registration/{id}', [AirportController::class, 'aircraftRegistration'])->name('airport-aircraft_registration.index');
            Route::get('/admin/airport/aircraft_operator/{id}', [AirportController::class, 'aircraftOtherOperator'])->name('airport-aircraft_operator.index');

            Route::get('/admin/airport/terminals/{id}', [AirportController::class, 'allAirportTerminals'])->name('airport.allAirportTerminals');
            Route::post('/admin/airport/terminal/store', [AirportController::class, 'airportTerminalStore'])->name('airport.terminal.store');
            Route::post('/admin/airport/terminal/delete', [AirportController::class, 'airportTerminalDelete'])->name('airport.terminal.airportTerminalDelete');

            Route::post('/admin/airports/aircraft/store', [AirportController::class, 'store'])->name('airport-aircraft.store');
            Route::post('/admin/airports/{status}/{airport}', [AirportController::class, 'update_airport_status'])->name('airport.update_airport_status');

            // Airport Map Route
            Route::get('/airport/map/{code}', [AirportController::class, 'showMap'])->name('airport.map');

            Route::resource('admin/staff-location', StaffLocationController::class);
            Route::post('/admin/staff-location/{staff_locations}/{airport}', [StaffLocationController::class, 'update_airport_stafflocation'])->name('airport.update_stafflocation');
            Route::post('/staff-location/store', [StaffLocationController::class, 'store'])->name('admin.staff-location.store');

            Route::resource('/admin/airlines', AirlineController::class);
            Route::resource('/otp-network', NetworkOTPController::class);


            Route::get('/admin/airline/handling-airport', [AirlineController::class, 'airline_handling_airports'])->name('airline.airline_handling_airports');
            Route::post('/admin/airline/handling-airport', [AirlineController::class, 'airline_handling_airports_submit'])->name('airline.airline_handling_airports.submit');
            Route::get('/admin/airlines/list/{id}', [AirlineController::class, 'list'])->name('airline-list.index');
            Route::get('/un-authorize-employees', [AirlineController::class, 'unAuthorizeEmployees'])->name('un-authorize-employees');
            Route::post('/authorize-access', [AirlineController::class, 'authorizeAccess'])->name('authorize.access');
            Route::get('/admin/airlines/view', [AirlineController::class, 'AirlineView'])->name('airline-view');
            Route::get('/admin/airlines/filter/{letter?}', [AirlineController::class, 'AirlineFilter'])->name('airline-filter');
            Route::get('/admin/airlines/detail/{id}', [AirlineController::class, 'AirlineDetail'])->name('airline-detail');
            Route::get('/aircraft/{id}', [AirlineController::class, 'AircraftDetail'])->name('aircraft.detail');
            Route::get('/admin/airlines/schedule', [AirlineController::class, 'AirlineSchedule'])->name('airlineSchedule');
            //Approved Staff
            Route::get('/admin/airlines/approved-staff/{id}', [AirlineController::class, 'approvedStaffList'])->name('airline.approvedStaffList');


            Route::post('/admin/airlines/general/update', [AirlineController::class, 'generalupdate'])->name('airline.generalupdate');
            Route::get('/admin/airline/info', [AirlineController::class, 'airline_info'])->name('airline-info.index');
            Route::get('/admin/airline/sla', [AirlineController::class, 'sla'])->name('airline-sla.index');
            Route::get('/admin/airline/fra', [AirlineController::class, 'fra'])->name('airline-fra.index');
            Route::get('/admin/airline/ham', [AirlineController::class, 'ham'])->name('airline-ham.index');
            Route::get('/admin/airline/dus', [AirlineController::class, 'dus'])->name('airline-dus.index');
            Route::get('/admin/airline/muc', [AirlineController::class, 'muc'])->name('airline-muc.index');
            Route::match(['get', 'post'], 'admin/airline/list/{id}', [GeneralController::class, 'update'])->name('airline.general');
            Route::get('/admin/airline/service', [AirlineController::class, 'airline_service'])->name('airline-service.index');

            // Other Operator
            Route::get('/other-operators/list', [OtherOperatorController::class, 'index'])->name('operators.list');
            Route::post('/operators/store', [OtherOperatorController::class, 'store'])->name('operators.store');
            Route::get('/operators/delete/{id}', [OtherOperatorController::class, 'delete'])->name('operators.delete');
            Route::get('/operators/{id}/edit', [OtherOperatorController::class, 'edit']);
            Route::post('/operators/update', [OtherOperatorController::class, 'update']);



            //Airline Fhr
            Route::get('/airline-fhr/{id}/available-periods', [MonthlyStaticsController::class, 'getAvailablePeriods'])
                ->name('admin.airlineFHR.availablePeriods');
            Route::get('/airline-ops/available-periods', [OpsReportController::class, 'getAvailablePeriods'])
                ->name('admin.airlineOPS.availablePeriods');
            //        Route::get('/admin/airline/fhr/{id}', [MonthlyStaticsController::class, 'getAirlineFhrData'])->name('airline-fhr.index');
            Route::get('/airline-fhr-data/{id}', [MonthlyStaticsController::class, 'getAirlineFHRData'])->name('airlineFHR.data');
            Route::get('/airline-fhr-data-export/{id}', [MonthlyStaticsController::class, 'getAirlineFHRDataExport'])->name('fhrexport.flights');
            Route::get('/airline-fhr-data-weekly-export/{id}', [MonthlyStaticsController::class, 'getAirlineFHRDataWeeklyExport'])->name('fhrweeklyexport.flights');
            Route::get('/airline-fhr-data-daily-export/{id}', [MonthlyStaticsController::class, 'getAirlineFHRDataDailyExport'])->name('fhrdailyexport.flights');
            // Route::get('/fhr-detail-export/{id}', [FhrController::class, 'fhrReportExport'])->name('fhrdetailexport.flights');
            Route::post('/admin/fhr-detail-export/flights/{id}', [FhrController::class, 'fhrReportExport'])
                ->name('fhrdetailexport.flights');

            //Delaycode-Crud Operation
            Route::get('/admin/airline/delaycodes', [DelayCodeController::class, 'index'])->name('airline.delaycodes.index');
            Route::post('/admin/airline/delaycodes', [AdminDelayCodeController::class, 'store'])->name('airline.delaycodes.aminDelayCodeStore');
            Route::get('/admin/airline/delaycodess', [AdminDelayCodeController::class, 'index'])->name('airline.admindelaycodes.index');

            // Route::post('/admin/airline/delaycodes', [DelayCodeController::class, 'store'])->name('airline.delaycodes.store');

            Route::post('/admin/delaycodes/add-group', [DelayCodeController::class, 'addGroup'])->name('airline.delaycodes.addGroup');

            Route::post('/admin/airline/{airlineId}/delaycodes', [DelayCodeController::class, 'store'])->name('airline.delaycodes.store');

            // Airline Schedule
            Route::get('/admin/airline-schedule', [AirlineController::class, 'airlineSchedule']);
            Route::get('/schedule/{id}', [FlightScheduleController::class, 'deleteSchedule'])->name('schedule.destroy');
            Route::get('/airline-schedule/bulk-delete', [FlightScheduleController::class, 'bulkScheduleDelete'])
                ->name('airline.schedule.bulkDelete');


            Route::post('/admin/airline/delaycodes/update/{id}', [DelayCodeController::class, 'update'])->name('airline.delaycodes.update');
            Route::get('/admin/airline/delaycodes/fetch-data', [DelayCodeController::class, 'fetchData'])->name('airline.delaycodes.fetchData');
            Route::post('/admin/airline/delaycodes/updateentries', [DelayCodeController::class, 'updateSelectedEntries'])->name('airline.delaycodes.updateSelectedEntries');
            Route::post('/admin/airline/delaycodes/updateType', [DelayCodeController::class, 'updateTypeData'])->name('airline.delaycodes.updateType');
            Route::get('/admin/airline/delaycodes/airlines', [DelayCodeController::class, 'getAirlines'])->name('airline.delaycodes.airlines');
            Route::get('/admin/airline/delaycodes/groups', [DelayCodeController::class, 'getGroups'])->name('airline.delaycodes.groups');
            Route::get('/admin/airline/delaycodes/emailnotificationgroups', [DelayCodeController::class, 'getEmailNotificationGroups'])->name('airline.delaycodes.emailnotificationgroups');
            Route::delete('/admin/airline/delaycodes', [DelayCodeController::class, 'destroy'])->name('airline.delaycodes.destroy');
            // Import DelayCode
            Route::post('/delay-codes-imports', [DelayCodeController::class, 'uploadDelayCodes'])->name('upload.delay.codes');


            //EmailNotification-Crud Operation
            Route::get('/emailNotificationGroups', [EmailNotificationGroupController::class, 'index'])->name('emailNotificationGroups.index')->middleware('can:Email Notifications');
            Route::post('/emailNotificationGroups', [EmailNotificationGroupController::class, 'store'])->name('emailNotificationGroups.store');
            Route::get('/emailNotificationGroups/{id}/edit', [EmailNotificationGroupController::class, 'edit'])->name('emailNotificationGroups.edit');
            Route::put('/emailNotificationGroups/{id}', [EmailNotificationGroupController::class, 'update'])->name('emailNotificationGroups.update');
            Route::delete('/emailNotificationGroups/{id}', [EmailNotificationGroupController::class, 'destroy'])->name('emailNotificationGroups.destroy');

            /*Route::get('/airline_setting', function () {
                return view('pages.apps.airlines.partials.airline.airline_setting');
            })->name('admin.airline-settings.index');*/
            Route::get('/airline_setting/{id}', [AirlineSettingController::class, 'edit'])->name('airline-settings.edit');
            Route::post('/airline-settings', [AirlineSettingController::class, 'store'])->name('airline-settings.store');
            Route::post('/save-airport-fields', [AirlineSettingController::class, 'saveAirportFields'])->name('save-airport-fields');
            Route::get('/get-airport-settings', [AirlineSettingController::class, 'getAirportSettings'])->name('get-airport-settings');


            Route::get('/sla_setting', function () {
                return view('pages.apps.airlines.partials.airline.airline_sla_setting');
            });

            Route::get('/fhr-settings/{id}', [FhrController::class, 'fhrSettings'])->name('fhr-settings');
            Route::post('/fhr-settings/{id}', [FhrController::class, 'saveFhrSettings'])->name('fhr-settings.saveFhrSettings');

            Route::get('/fhr-report/{id}', [FhrController::class, 'fhrReport'])->name('fhr-report');



            Route::get('/license-approval', [LicenseApprovalEmailNotifiController::class, 'index'])->name('license-approvals.index');
            Route::post('/license-approvals', [LicenseApprovalEmailNotifiController::class, 'store'])->name('license-approvals.store');
            Route::get('/license-approvals/{id}/edit', [LicenseApprovalEmailNotifiController::class, 'edit'])->name('license-approvals.edit');
            Route::put('/license-approvals/{id}', [LicenseApprovalEmailNotifiController::class, 'update'])->name('license-approvals.update');
            Route::get('/del-license-approvals/{id}', [LicenseApprovalEmailNotifiController::class, 'destroy'])->name('license-approvals.destroy');

            // License Log
            Route::get('license-logs', [LicenseApprovalController::class, 'licenseLog'])->name('license-approval-log');
            Route::get('license-logs-data', [LicenseApprovalController::class, 'licenseLogData'])->name('license.logs.data');

            //FlightNumber-Crud Operation
            // Route::get('/flight-numbers', [FlightNumberController::class, 'getPositions']);
            Route::view('/Flight-Number', 'pages.apps.flight-number.Flight-Number');
            Route::view('/Aircraft-cargo', 'pages.apps.aircraft-cargo.index');
            Route::view('/CPM-Demo', 'pages.apps.aircraft-cargo.cpm-cargo');
            Route::get('/flight-info-handling', [AircraftCargoPositionController::class, 'showCPM'])->name('aircraft-cargo.cpm');
            Route::get('/scrape-seatmap', [AircraftCargoPositionController::class, 'scrape']);
            Route::get('/api/cpm-data', [AircraftCargoPositionController::class, 'getCPMDataAPI'])->name('api.cpm-data');
            Route::get('/api/flight-data', [AircraftCargoPositionController::class, 'getFlightData'])->name('api.flight-data');
            Route::view('/all-notifications', 'pages.apps.notification.index');

            Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
            Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::get('/user/notifications', [NotificationController::class, 'getUserNotifications'])->name('user.notifications');
            Route::get('/user/notifications/unread-count', [NotificationController::class, 'getUnreadNotificationCount'])->name('user.notifications.unread');
            Route::post('/notifications/mark-as-read', [NotificationController::class, 'markNotificationsAsRead'])->name('notifications.markAsRead');

            // Route::view('/Show-Flight', 'pages.apps.flight-number.showflight');

            Route::resource('/admin/flight-number', FlightNumberController::class);
            Route::post('admin/airline/flight-type/add', [FlightNumberController::class, 'add_flight_type'])->name('airline.flighttype-add');
            Route::post('admin/airline/flight-number/add', [FlightNumberController::class, 'add'])->name('airline.flightnum-add')->middleware('can:Flight Numbers Create');
            Route::get('/admin/airline/flight-number/{id}', [FlightNumberController::class, 'edit'])->name('airline-flight-number.edit')->middleware('can:Flight Numbers Edit');
            Route::post('/admin/airline/flight-number/update', [FlightNumberController::class, 'update'])->name('airline-flight-number.update')->middleware('can:Flight Numbers Edit');
            Route::delete('/admin/airline/flight-number/delete/{id}', [FlightNumberController::class, 'delete'])->name('airline.flight-number.delete')->middleware('can:Flight Numbers Delete');
            Route::delete('/admin/airline/flight-number/delete', [FlightNumberController::class, 'delete_selected'])->name('airline.flight-number.delete_selected')->middleware('can:Flight Numbers Delete');
            Route::post('/admin/airline/flight-number/FlightTypeUpdate', [FlightNumberController::class, 'flight_type_update'])->name('airline.flight-number.flight_type_update')->middleware('can:Flight Numbers Delete');


            //Admin Flight Numbers Begin
            Route::get('/admin/flight-numbers/Data/Entry', [FlightNumberDataController::class, 'updateNullDirectionDistance']);
            Route::get('/admin/flight-numbers', [AdminFlightNumberController::class, 'index'])->name('admin-flight-number.index')->middleware('can:Flight Numbers View');

            //Admin Flight Numbers End

            //Service-Crud Operation
            // Route::get('/pages/apps/airlines/partials/addService', function () {
            //     return view('pages.apps.airlines.partials.addService');
            // });
            // Route::resource('/admin/services', ServiceController::class);
            //        Route::view('/FHR-Report', 'pages.apps.airlines.partials.airline.fhr-detail-report');
            Route::get('/admin/services', [ServiceController::class, 'index'])->name('services.index');
            Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('services.create');
            Route::post('admin/airline/service/add', [ServiceController::class, 'store'])->name('services.store');
            Route::get('/admin/services/edit/{id}', [ServiceController::class, 'edit'])->name('services.edit');
            Route::delete('/admin/airline/service/delete/{id}', [ServiceController::class, 'delete'])->name('airline-service.delete');
            Route::get('/admin/airline/service/edit/{id}', [ServiceController::class, 'edit'])->name('airline-service.edit');
            Route::get('/admin/services-logs', [ServiceController::class, 'getServiceLog'])->name('services.getServiceLog');

            //SLA-Crud Operation
            Route::post('/admin/airline/update/{id}', [SlaController::class, 'update'])->name('airline.update');
            Route::post('/admin/airline/add-sla', [SlaController::class, 'add'])->name('airline.addSla');
            Route::get('/admin/airline/get-services', [SlaController::class, 'getServices'])->name('airline.getServices');
            Route::get('/admin/airline/show-sla', [SlaController::class, 'show'])->name('airline.showSla');
            Route::get('/admin/airline/fetch-sla-data', [SlaController::class, 'fetch'])->name('airline.fetch');
            Route::delete('/admin/airline/delete-sla/{id}', [SlaController::class, 'delete'])->name('airline.delete-sla');
            Route::match(['get', 'post'], '/admin/airline/edit-sla/{id}', [SlaController::class, 'editSla'])->name('airline.edit-sla');
            Route::get('/admin/airline/sla-service/edit-config', [SlaController::class, 'editConfig'])->name('airline.sla-service.editConfig');
            Route::post('/admin/airline/sla-service/configSubmit', [SlaController::class, 'configSubmit'])->name('airline.sla-service.configSubmit');
            Route::post('/admin/airline/sla-service/configUpdate', [SlaController::class, 'configUpdate'])->name('airline.sla-service.configUpdate');
            Route::get('/admin/sla/fetch-services-by-airport', [SlaController::class, 'fetchServicesByAirport'])->name('sla.fetchServicesByAirport');


            Route::view('/Aircraft-test', 'pages.apps.aircraft-type.test');
            Route::resource('/admin/aircraft', AircraftController::class);
            Route::resource('/admin/aircraft-type', AircraftTypeController::class);
            Route::get('/admin/aircraft-type', [AircraftTypeController::class, 'index'])->name('aircraft-type.index');
            Route::post('/admin/aircraft-type/update-config', [AircraftTypeController::class, 'updateConfigValue']);


            //library-crud
            Route::get('/Library', [LibraryController::class, 'index'])->name('library.index_main');
            Route::get('/Library/airline', [LibraryController::class, 'airlines_index'])->name('library.airlines')->middleware('can:Library Airline View');
            Route::get('/fold-structure', [LibraryController::class, 'get_folders'])->name('fold-structure-get')->middleware('can:Folder Structure View');
            Route::post('library/upload_document', [LibraryController::class, 'uploadDocument'])->name('upload_document');
            Route::post('library/library_save', [LibraryController::class, 'storeLibrary'])->name('store_library')->middleware('can:Add Library Create');
            Route::get('/add-library', [LibraryController::class, 'show_library'])->name('show_library')->middleware('can:Add Library Create');
            Route::post('library/folder_save', [LibraryController::class, 'folder_save'])->name('folder_save');
            Route::post('fold-structure/folder_save', [LibraryController::class, 'folder_save'])->name('fold_save');
            Route::get('/edit-library/{id}', [LibraryController::class, 'editLibrary'])->name('editLibrary');
            Route::get('/get-subfolders', [LibraryController::class, 'getSubfolders'])->name('subfolders.get');
            Route::delete('/delete-library/{id}', [LibraryController::class, 'delete_library'])->name('delete_library');
            Route::get('/edit-folder', [LibraryController::class, 'editFolder'])->name('editFolder');
            Route::delete('fold-structure/delete-folder', [LibraryController::class, 'deleteFolder'])->name('deleteFolder');
            Route::get('/documents/{documentPath}', [LibraryController::class, 'show_document'])->name('documents.show');
            Route::get('/documents/{libraryId}', [LibraryController::class, 'download_document'])->name('documents.download');
            Route::delete('/documents/{libraryId}', [LibraryController::class, 'destroy_document'])->name('documents.destroy');
            Route::view('/Read&SignInner', 'pages.apps.library.innerScreen')->middleware('can:Read & Sign View');
            Route::get('/library-departments', [LibraryController::class, 'getDepartments'])->name('library.departments');
            // Route::get('/departments', [LibraryController::class, 'getDepartments'])->name('departments');
            Route::get('/positions-by-department', [LibraryController::class, 'getPositionsByDepartment']);
            Route::get('/employees-by-positions', [LibraryController::class, 'getEmployeesByPositions']);

            //Library View
            Route::get('/open-library', [LibraryController::class, 'openLibrary'])->name('open-library');
            Route::get('/get-gsrm-documents', [LibraryController::class, 'getGsrmDocuments']);
            Route::get('/get-document-library', [LibraryController::class, 'getDocuments']);
            Route::post('/update-last-viewed-read-sign', [LibraryController::class, 'updateLastViewedReadSign'])->name('update-last-viewed-read-sign');
            Route::post('/update-last-viewed-of-document', [LibraryController::class, 'updateLastViewDocument']);
            Route::get('/get-all-gsrm-read-sign', [LibraryController::class, 'getAllGsrmReadSign']);
            Route::get('/get-all-airline-read-sign', [LibraryController::class, 'getAllAirlineReadSign']);
            Route::get('/get-single-airline-read-sign', [LibraryController::class, 'getSingleAirlineReadSign']);
            Route::get('/get-gsrm-security-documents', [LibraryController::class, 'getGSRMSecurityDocuments']);
            Route::get('/get-airline-security-documents', [LibraryController::class, 'getAirlineSecurityDocuments']);
            Route::get('/library', [LibraryController::class, 'gsrmLibrary'])->name('gsrm-library');
            Route::get('/airline-library', [LibraryController::class, 'airLineLibrary'])->name('airline-library');

            Route::get('/Read&Sign', [LibraryController::class, 'ReadAndSign_index'])->name('readAndSign.index');
            Route::get('/read-and-sign-filter', [LibraryController::class, 'ReadAndSign_filter'])->name('ReadAndSign_filter.index');
            Route::get('/airline-read-and-sign-filter', [AirlineLibraryController::class, 'ReadAndSign_filter'])->name('Airline_ReadAndSign_filter.index');
            Route::get('/view-staff/{id}', [LibraryController::class, 'viewStaff'])->name('viewStaff.index');
            Route::get('/view-staff-filter/{id}', [LibraryController::class, 'viewAirlineStaffFilter'])->name('viewStaff.filter');

            // Get Airline Library

            Route::get('/airline-library/{airlineId}', [AirlineLibraryController::class, 'showAirlineLibrary']);
            Route::get('/airline-library-index/{airlineId}', [AirlineLibraryController::class, 'airlineLibraryIndex']);
            Route::get('/airline-library-list', [AirlineLibraryController::class, 'airlineLibraryList'])->name('airline-library-list');
            Route::get('/add-airline-library/{airlineId}', [AirlineLibraryController::class, 'addAirlineLibrary'])->name('add-airline-library');
            Route::post('store-airline-library', [AirlineLibraryController::class, 'store'])->name('store-airline-library');
            Route::get('edit-airline-library/{libraryId}', [AirlineLibraryController::class, 'edit'])->name('edit-airline-library');
            Route::get('/airline-fold-structure/{airlineId}', [AirlineLibraryController::class, 'get_Airlinefolders']);
            Route::post('admin/airline/library/airline_folder_save', [AirlineLibraryController::class, 'airline_folder_save'])->name('airline.airline_folder_save');
            Route::get('/airline/read-sign/{airlineId}', [AirlineLibraryController::class, 'airlineReadSign'])->name('airline.readSign');
            Route::get('/airline/view-staff/{id}', [AirlineLibraryController::class, 'viewAirlineStaff'])->name('viewAirlineStaff.index');
            Route::get('/airline/view-staff-filter/{id}', [AirlineLibraryController::class, 'viewAirlineStaffFilter'])->name('viewAirlineStaff.filter');


            // Get All Saftey Airline Document
            Route::get('/get-airline-all-safety-documents', [LibraryController::class, 'getAirlineAllSecurityDocuments']);

            // Get All Airline Document
            Route::get('/get-airline-all-documents', [LibraryController::class, 'getAirlineAllDocuments']);

            // Get All GSRM Document
            Route::get('/get-all-gsrm-documents', [LibraryController::class, 'getAllGSRMDocuments']);





            //Aircraft
            // Route::get('/aircraft', [AircraftController::class, 'index'])->name('aircraft.index');
            Route::get('/add-aircraft', [AircraftController::class, 'aircraft_save'])->name('aircraft.aircraft_save');
            Route::get('/fetch-aircraft-data', [AircraftController::class, 'fetchAircraftData'])->name('aircraft.fetchData');
            Route::view('/add-aircraft', 'pages.apps.aircraft.add-aircraft');
            Route::view('/add-fleet', 'pages.apps.aircraft.add-fleet');
            Route::view('/add-sub-fleet', 'pages.apps.aircraft.add-sub-fleet');

            Route::prefix('settings')->name('settings.')->group(function () {
                Route::get('/', [SettingsTemplateController::class, 'index'])->name('index');
                Route::get('/create', [SettingsTemplateController::class, 'create'])->name('create');
                Route::post('/', [SettingsTemplateController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [SettingsTemplateController::class, 'edit'])->name('edit');
                Route::put('/{id}', [SettingsTemplateController::class, 'update'])->name('update');
                Route::delete('/{id}', [SettingsTemplateController::class, 'destroy'])->name('destroy');
            });

            Route::post('/assign-client-permission', [SettingsTemplateController::class, 'StoreClientPermission'])->name('StoreClientPermission');



            //Modules
            Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
            Route::post('/modules/add', [ModuleController::class, 'save'])->name('modules.save');
            Route::get('/modules/{id}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
            Route::post('/modules/update/{id}', [ModuleController::class, 'update'])->name('modules.update');
            Route::delete('/modules/delete/{id}', [ModuleController::class, 'delete'])->name('modules.delete');

            // permissons
            Route::post('/permissions/store', [ModuleController::class, 'permissionsstore'])->name('permissions.store');
            Route::get('/permissions/{moduleId}', [ModuleController::class, 'getPermissionsByModuleId'])->name('permissions.getPermissionsByModuleId');
            // Route::get('/permissions/{moduleId}', [ModuleController::class, 'fetchPermissions']);
            Route::post('/permissions/save', [ModuleController::class, 'savePermissions']);
            Route::delete('/permissions/delete/{id}', [ModuleController::class, 'deletePermission']);
            Route::get('/permissions/edit/{id}', [ModuleController::class, 'permissionsedit']);
            Route::put('/permissions/update/{id}', [ModuleController::class, 'permissionsupdate']);


            // roles
            Route::resource('roles', RolesPermissionsController::class);
            Route::get('/roles-permissions', [RolesPermissionsController::class, 'create'])->name('roles-permissions.create');
            Route::get('/roles-permissions-name-change', [RolesPermissionsController::class, 'permmison_name_change'])->name('roles-permissions-name-change');
            Route::post('/roles-permissions-name-change', [RolesPermissionsController::class, 'permmison_name_change_store'])->name('roles-permissions-name-change-store');
            Route::post('/update-module-name', [RolesPermissionsController::class, 'updateModuleName'])->name('updateModuleName');
            // Route::get('/roles/{id}/permissions', [RolesPermissionsController::class, 'getRolePermissions'])->name('roles.permissions');
            // Route::post('/get-role-permissions', [UserManagementController::class, 'getRolePermissions']);
            // Route::post('/get-role-permissions', [UserManagementController::class, 'getRolePermissions'])->name('get-role-permissions');



            //Get Airport in Flight Watch in flight no modal
            Route::get('/search-airport', [AirportController::class, 'searchAirport']);



            //Master Aircraft Type
            Route::get('/master-aircraft-type', [MasterAircraftTypeController::class, 'index'])->name('master-aircraft-type.index')->middleware('can:Master Aircraft Type');
            Route::post('/master-aircraft-type/add', [MasterAircraftTypeController::class, 'save'])->name('master-aircraft-type.save')->middleware('can:Master Aircraft Type View');
            Route::get('/master-aircraft-type/edit/{id}', [MasterAircraftTypeController::class, 'edit'])->name('master-aircraft-type.edit')->middleware('can:Master Aircraft Type Edit');
            Route::put('/master-aircraft-type/update/{id}', [MasterAircraftTypeController::class, 'update'])->name('master-aircraft-type.update')->middleware('can:Master Aircraft Type Edit');
            Route::delete('/master-aircraft-type/delete/{id}', [MasterAircraftTypeController::class, 'delete'])->name('master-aircraft-type.delete')->middleware('can:Master Aircraft Type Delete');
            Route::get('/master-aircraft-bulk-delete', [MasterAircraftTypeController::class, 'masterAircraftBulkDelete'])->name('master-bulk-change-delete');

            //Aircraft Type
            // Route::get('/aircraft-type', [AircraftTypeController::class, 'index'])->name('aircraft-type.index')->middleware('can:Aircraft Type');
            Route::get('/airline-sub-fleets', [AircraftTypeController::class, 'airlineSubFleets'])->name('airlineSubFleets');
            Route::get('/master-aircraft-type-details', [AircraftTypeController::class, 'masterAircraftTypeDetails'])->name('masterAircraftTypeDetails');
            Route::post('/sub-fleet-save', [AircraftTypeController::class, 'subFleetSave'])->name('subFleetSave');
            Route::post('/aircraft-type/add', [AircraftTypeController::class, 'save'])->name('aircraft-type.save');
            Route::get('/aircraft-type/edit/{id}', [AircraftTypeController::class, 'edit'])->name('aircraft-type-edit');
            Route::post('/aircraft-type/update/{id}', [AircraftTypeController::class, 'update'])->name('aircraft-type-update');
            Route::delete('/aircraft-type/delete/{id}', [AircraftTypeController::class, 'delete'])->name('aircraft-type.delete');

            // Aircraft Registration
            //
            Route::any('/admin/aircraft_registration', [AircraftController::class, 'Aircraft_reg_index'])->name('Aircraft_reg_index')->middleware('can:Aircraft Registrations');
            Route::post('/aircraft_registration/add', [AircraftController::class, 'Aircraftreg_save'])->name('Aircraftreg_save');
            Route::get('/aircraft_registration/edit/{id}', [AircraftController::class, 'AircraftReg_edit'])->name('AircraftReg_edit');
            Route::put('/aircraft_registration/update/{id}', [AircraftController::class, 'Aircraftreg_update'])->name('Aircrafttype_update');
            Route::post('update-flexi-config', [AircraftController::class, 'updateFlexiConfig'])->name('update-flexi-config');
            Route::post('update-airframe-status', [AircraftController::class, 'updateAirframeStatus'])->name('update-aircraftReg-status');

            Route::get('admin/airlines/aircraft-registration/{id}', [AircraftController::class, 'airlineAircraftRegIndex'])->name('ailine-aircraft-registration');


            // For BulkChange
            Route::post('/aircraf/bulk-change', [AircraftController::class, 'applyBulkChange'])->name('bulk-change');
            Route::get('/aircraft-bulk-delete', [AircraftController::class, 'aircraftBulkDelete'])->name('bulk-change-delete');
            Route::delete('/aircraft/delete/{id}', [AircraftController::class, 'delete'])->name('aircraft.delete');
            Route::delete('/airline-aircraft/delete/{id}', [AirlineController::class, 'airlineAircraftDelete']);

            // Show Flight
            Route::get('/admin/aircraft_registration/show-flight/{id}', [AircraftController::class, 'aircraftShowFlight'])->name('aircraftShowFlight')->middleware('can:Show Flight View');
            Route::delete('/delete-aircraft_id/{id}', [AircraftController::class, 'deleteAircraftIdFromFlight'])->middleware('can:Show Flight Delete');
            // Engine
            Route::post('/engine/add', [AircraftController::class, 'storeEngine'])->name('engine.store')->middleware('can:Engine Create');
            Route::get('/engine/edit/{id}', [AircraftController::class, 'edit'])->name('engine.edit')->middleware('can:Engine Edit');
            Route::post('/engine/update/{id}', [AircraftController::class, 'update'])->name('engines.update')->middleware('can:Engine Edit');
            Route::delete('/engine/delete/{id}', [AircraftController::class, 'destroy'])->middleware('can:Engine Delete');
            //Fetch Aircraft-Types
            Route::get('/aircraft/types/{airlineId}', [AircraftController::class, 'getTypesByAirline']);
            Route::get('/airline/types/{airlineId}', [AircraftController::class, 'getAircraftTypes']);

            // Aircaft Other Operators
            Route::get('/aircraft/operators', [AircraftController::class, 'aircraftOtherOperator'])->name('aircraft.operators.list');


            //Airline-Library
            Route::get('admin/airline/library/index', [AirlineLibraryController::class, 'index'])->name('airline.library.index');

            Route::post('admin/airline/library/library_save', [AirlineLibraryController::class, 'library_save'])->name('airline.airline_library_save');
            Route::post('admin/airline/library/upload_document', [AirlineLibraryController::class, 'upload_document'])->name('airline.upload_library_document');
            Route::get('admin/airline/library/edit-library/{id}', [AirlineLibraryController::class, 'editLibrary'])->name('airlines.editLibrary');
            Route::delete('/delete-library/{id}', [AirlineLibraryController::class, 'delete_library'])->name('delete_library');

            // Route::view('/Shifts', 'pages.apps.hr-module.shifts.index');
            Route::view('/billingreport', 'pages.apps.Finance.billingreport');

            Route::get('get-opt-data', [OTPNetworkController::class, 'getOPTData'])->name('get-opt-data');
            Route::get('get-opt-punctuality-data', [OTPNetworkController::class, 'GetOptPunctualityData'])->name('get-opt-punctuality-data');

            Route::get('get-opt-delaycode-data', [OTPNetworkController::class, 'getDelayCode'])->name('get-opt-delaycode-data');
            Route::view('/punctuality-network', 'pages.apps.occ.punctuality.punctuality-network');
            Route::view('/Report', 'pages.apps.occ.uld-inner');
            //            Route::view('/License-Approval-Log', 'pages.apps.license-approval.log')->name('license-approval-log');

            Route::get('flight-position-old', [FlightPositionController::class, 'index']);

            Route::get('flight-position', action: [FlightPositionNewController::class, 'index']);


            Route::get('current-map-data', [FlightPositionNewController::class, 'CurrentgetMapData']);
            Route::get('map-data', [FlightPositionNewController::class, 'getMapData']);

            Route::view('/Airport-Map', 'pages.apps.airport-map-view.index');
            Route::view('/Inner-Log', 'pages.apps.hr-module.trainings-and-office-duties.innerLog');
            Route::view('Announcement-detail', 'pages.apps.announcement.detail');
            Route::view('/Organisation', 'pages.apps.organisation.organisation');
            Route::view('/User-Modules', 'pages.apps.user-management.user-modules.index');
            Route::get('/Delay-codes', [AdminDelayCodeController::class, 'index'])->name('pages.apps.delay_codes.delay_code.index');
            Route::get('/OPS-report-data', [OpsReportController::class, 'OpsReportData'])->name('ops.report.data');


            Route::post('/leave-hierarchy/{id}', [LeaveHierarchyController::class, 'update']);
            // Update a position
            Route::put('/leave-hierarchy-positions/{position}', [LeaveHierarchyController::class, 'updatePositionName'])->name('positions.updatePositionName');


            // publicholiday
            Route::post('/staff-sequence-publish-data', [RosterController::class, 'staffSequencePublishData'])->name('staffSequencePublishData');
            //leave

            Route::resource('staff-roster', RosterController::class);
            Route::get('trainings-and-other-duties', [TrainingsAndOfficeController::class, 'index']);
            Route::get('/get-sla-details', [TrainingsAndOfficeController::class, 'getSlaDetails']);
            Route::get('/check-sla-assignment', [TrainingsAndOfficeController::class, 'checkSlaAssignment']);

            Route::get('roster-load-and-publish', [RosterController::class, 'RosterLoadAndPublish'])->name('roster-load-and-publish');
            Route::get('roster-data', [RosterController::class, 'indexData'])->name('roster.data');

            Route::get('/get-employees-by-airport', [RosterController::class, 'getEmployeesByAirport'])->name('getEmployeesByAirport');
            Route::get('/get-flights-by-airport-and-airline', [RosterController::class, 'getFlightNumber'])->name('getFlightByAirportAndAirline');

            Route::get('/staff-roster-list', [RosterController::class, 'StaffRosterList'])->name('staff-roster-list');
            Route::get('/get-employee-off-days', [RosterController::class, 'getOffDays'])->name('get-employee-off-days');

            Route::post('/generate-report', [RosterController::class, 'generateReport'])->name('generateReport');
            Route::get('/staff-roster-profile', [RosterController::class, 'StaffRosterProfile'])->name('staff-roster-profile.StaffRosterProfile');

            Route::delete('/hr/user/delete-image/{id}', [UserController::class, 'deleteAvatar'])->name('user.delete-avatar');

            Route::post('/save-flight-data', [RosterController::class, 'saveFlightData'])->name('saveFlightData');
            Route::post('/assign-employee', [RosterController::class, 'assignEmployee'])->name('assignEmployee');
            Route::post('/assign-employeeDrag', [RosterController::class, 'assignEmployeeDrag'])->name('assignEmployeeDrag');
            Route::post('/assign-service-employee', [RosterController::class, 'assignServiceEmployee'])->name('assignServiceEmployee');
            Route::post('/remove-employee-service', [RosterController::class, 'removeEmployeeService'])->name('removeEmployeeService');

            Route::post('/update-status', [RosterController::class, 'updateStatus'])->name('updateStatus');
            Route::post('/delete-roster', [RosterController::class, 'deleteRoster'])->name('deleteRoster');
            Route::get('/fetch-available-employees', [RosterController::class, 'fetchAvailableEmployees'])->name('fetch.available.employees');


            //department
            Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
            Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
            Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit']);
            Route::post('/update/{id}', [DepartmentController::class, 'update'])->name('departments.update');
            Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
            Route::get('/department/{id}/sub-departments', [DepartmentController::class, 'getSubDepartments'])->name('departments.sub_departments');

            Route::post('/department/{departmentId}/sub-departments', [DepartmentController::class, 'storesubdepartments'])->name('departments.sub_departments-store');
            Route::post('/sub-departments/{id}', [DepartmentController::class, 'destroySubdepartment'])->name('departments.destroySubdepartment');
            Route::put('/sub-departments/{id}', [DepartmentController::class, 'updatesubdepartment'])->name('sub-departments.updatesubdepartment');
            Route::post('/department/{departmentId}/sub-departments', [DepartmentController::class, 'storesubdepartments'])->name('departments.sub_departments-store');
            // positions
            Route::get('/positions-department/{id}', [PositionController::class, 'SepratePositions'])->name('department-postion-sep')->middleware('can:Department Position');

            Route::post('/positions-update/{id}', [PositionController::class, 'updateReportTo'])->name('positions.updateReportTo');

            // department-Organization



            // Route::view('/Department-organisation','pages.apps.Department.inner-organisation');


            // Licence-Approval

            Route::get('admin/licence-approval', [LicenseApprovalController::class, 'index'])->name('licence-approval.index')->middleware('can:License Approval');
            Route::get('/get-positions', [LicenseApprovalController::class, 'getPositions']);
            Route::get('/get-services', [LicenseApprovalController::class, 'getServices']);
            Route::post('/license-approval/add', [LicenseApprovalController::class, 'LicenseApprovalSave'])->name('licence-approval.save');
            Route::get('/license-approval/edit/{id}', [LicenseApprovalController::class, 'edit'])->name('license-approval.edit');
            Route::put('/license-approval/update/{id}', [LicenseApprovalController::class, 'update'])->name('license-approval.update');
            Route::get('/license-approval/delete/{id}', [LicenseApprovalController::class, 'delete']);

            //show License Tab Data
            Route::get('/airline-index', [LicenseApprovalController::class, 'airlineIndex'])->name('airline-index')->middleware('can:License Airline View');
            Route::get('/airport-index', [LicenseApprovalController::class, 'airportIndex'])->name('airport-index')->middleware('can:License Airport View');
            Route::get('/otherType-index', [LicenseApprovalController::class, 'otherIndex'])->name('otherType-index')->middleware('can:License Others View');
            Route::get('/gsrm-index', [LicenseApprovalController::class, 'gsrmIndex'])->name('gsrmIndex')->middleware('can:License GSRM View');

            //Approved Airline Licence
            Route::get('/airline/license/{id}', [LicenseApprovalController::class, 'airlineLicenseIndex'])->name('airline-approved.index');
            Route::get('/fetch-services/{airlineId}', [LicenseApprovalController::class, 'fetchServices'])->name('fetch.services');
            Route::get('/fetch-license/{id}', [LicenseApprovalController::class, 'fetchLicense'])->name('fetch.license');
            Route::post('/attach-license', [LicenseApprovalController::class, 'attachLicense'])->name('attach.license');
            Route::delete('/license/detach/{id}', [LicenseApprovalController::class, 'detachLicense'])->name('airline-license.delete');

            //Flight Type Begin
            Route::get('flight-types', [FlightTypeController::class, 'index'])->name('flight-type.index')->middleware('can:Flight Type View');
            Route::get('all-flight-type', [FlightTypeController::class, 'allFlightType'])->name('flight-type.allFlightType');
            Route::post('flight-type/save', [FlightTypeController::class, 'store'])->name('flight-type.save')->middleware('can:Flight Type Create');
            Route::get('flight-type/edit', [FlightTypeController::class, 'edit'])->name('flight-type.edit')->middleware('can:Flight Type Edit');
            Route::post('flight-type/update', [FlightTypeController::class, 'update'])->name('flight-type.update')->middleware('can:Flight Type Edit');
            Route::delete('flight-type/delete', [FlightTypeController::class, 'delete'])->name('flight-type.delete')->middleware('can:Flight Type Delete');
            //Flight Type End

            //Flight Tracker Begin
            // Route::view('/Flight-Tracker', 'pages.apps.flight-tracker.index');
            Route::view('/flight-tracker-html', 'pages.apps.flight-tracker.index_html');
            Route::view('/flight-tracker-history', 'pages.apps.flight-tracker.flighttracker');


            Route::get('flight-tracker-data', [FlightTrackerController::class, 'flightTrackerData'])->name('flight-tracker.flightTrackerData');
            Route::get('ft-flight-messages', [FlightTrackerController::class, 'flightMessages'])->name('flight-tracker.flightMessages');
            Route::get('ft-airline-flight-numbers', [FlightTrackerController::class, 'flightNumbersByAirline'])->name('flight-tracker.flightNumbersByAirline');

            Route::get('flight-tracker-history/{id?}', [FlightTrackerController::class, 'flightTrackerHistory'])->name('flight-tracker.flightTrackerHistory');
            Route::get('fth-flights', [FlightTrackerController::class, 'flightTrackerHistoryFlights'])->name('flight-tracker.flightTrackerHistoryFlights');
            Route::get('fth-flight-messages', [FlightTrackerController::class, 'flightTrackerHistoryFlightMessages'])->name('flight-tracker.flightTrackerHistoryFlightMessages');

            //Flight Tracker End
            Route::get('/Monthly-Statics-data', [MonthlyStaticsController::class, 'getMonthlyStaticsData'])->name('monthly.statics.data');
            Route::view('/User-Tracking', 'pages.apps.user-tracking.index');
            Route::view('/ip-lookup', 'pages.apps.security.ip-lookup');
            // Route::view('/security-dashboard', 'pages.apps.security.security-dashboard');
            Route::get('login-data', [SystemSecurityController::class, 'getLoginData'])->name('security.login-data');
            Route::get('logout-data', [SystemSecurityController::class, 'getLogoutData'])->name('security.logout-data');

            // Route::get('modulespermissions',function(){

            //     $userDetail =  \App\Models\HRM\Employee::with('user', 'user.airport', 'user.staffAirlineServices')->find(20);
            //     $employeesReportingTo = \App\Models\HRM\Employee::where('report_id', $reportToPositionId)
            //         ->where('id', '!=', 20)
            //         ->first();
            //     return view('pages.apps.hr-module.staff-list.module-permissions',compact('userDetail'));
            // });
            Route::view('/comments', 'pages.apps.comments.index');
            Route::view('/rostershours', 'pages.apps.hr-module.staff-list.roster-hours');
            Route::view('/officedutiestraining', 'pages.apps.hr-module.staff-list.office-duties');
            Route::view('/License-History', 'pages.apps.hr-module.staff-list.license-history');
            Route::view('/punctuality-network', 'pages.apps.occ.punctuality.punctuality-network');
            Route::view('/Report', 'pages.apps.occ.uld-inner');
            Route::prefix('telephone/directory')->middleware('auth')->group(function () {
                // Airline Routes
                Route::get('/', [TelephoneDirectoryController::class, 'indexMain'])->name('telephone-directory');
                // Route::post('airlines/store', [TelephoneDirectoryController::class, 'store'])->name('telephone-directory.store');
                Route::post('airlines/store', [TelephoneDirectoryController::class, 'store'])->name('telephone-directory.store');
                Route::get('/airlines/show', [TelephoneDirectoryController::class, 'index'])->name('telephone-directory.index');
                Route::get('/airlines/{id}', [TelephoneDirectoryController::class, 'showdata'])->name('telephone-directory.show');
                Route::get('/airlines/{id}/edit', [TelephoneDirectoryController::class, 'showdata'])->name('telephone-directory.edit');
                Route::put('/airlines/{id}', [TelephoneDirectoryController::class, 'updateAirline'])->name('telephone-directory.update-airline');
                Route::delete('/airlines/{id}', [TelephoneDirectoryController::class, 'destroyAirline'])->name('telephone-directory.delete-airline');

                // Airport Routes
                Route::post('/airports/store', [TelephoneDirectoryController::class, 'storeAirports'])->name('telephone-directory.store-airport');
                Route::get('/airports/show', [TelephoneDirectoryController::class, 'indexAirport'])->name('telephone-directory.index-airport');
                Route::get('/airports/{id}', [TelephoneDirectoryController::class, 'showDirectory'])->name('telephone-directory.show-airport');
                Route::get('/airports/{id}/edit', [TelephoneDirectoryController::class, 'showDirectory'])->name('telephone-directory.edit-airport');
                Route::put('/airports/{id}', [TelephoneDirectoryController::class, 'updateAirports'])->name('telephone-directory.update-airport');
                Route::delete('/airports/{id}', [TelephoneDirectoryController::class, 'destroyAirports'])->name('telephone-directory.delete-airport');
                // Supplier Routes
                Route::post('/supplier/store', [TelephoneDirectoryController::class, 'storeSupplier'])->name('telephone-directory.store-Supplier');
                Route::get('/supplier/show', [TelephoneDirectoryController::class, 'indexSupplier'])->name('telephone-directory.index-Supplier');
                Route::get('/supplier/{id}', [TelephoneDirectoryController::class, 'showDirectory'])->name('telephone-directory.show-Supplier');
                Route::get('/supplier/{id}/edit', [TelephoneDirectoryController::class, 'showDirectory'])->name('telephone-directory.edit-Supplier');
                Route::put('/supplier/{id}', [TelephoneDirectoryController::class, 'updateSupplier'])->name('telephone-directory.update-Supplier');
                Route::delete('/supplier/{id}', [TelephoneDirectoryController::class, 'destroySupplier'])->name('telephone-directory.delete-Supplier');
            });

            Route::view('/User-Modules', 'pages.apps.user-management.user-modules.index');
            Route::get('/Delay-codes', [AdminDelayCodeController::class, 'index'])->name('pages.apps.delay_codes.delay_code.index')->middleware('can:Delay Codes View');
        });
        Route::get('/profile', [UserManagementController::class, 'profile'])->name('profile');
        Route::get('/login-map', [UserManagementController::class, 'showLoginMap']);
    });

    Route::get('/error', function () {
        abort(500);
    });

    Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);
    require __DIR__ . '/auth.php';

    Route::view('/mvt-parse', 'pages.custom.mvt_parse');
    Route::view('/ldm-parse', 'pages.custom.ldm_parse');
    Route::view('/pnl-parse', 'pages.custom.pnl_parse');
    Route::view('/prl-parse', 'pages.custom.prl_parse');
    Route::view('/pal-parse', 'pages.custom.pal_parse');
    Route::view('/cal-parse', 'pages.custom.cal_parse');
    Route::view('/psm-parse', 'pages.custom.psm_parse');
    Route::view('/ptm-parse', 'pages.custom.ptm_parse');
    Route::view('/tpm-parse', 'pages.custom.tpm_parse');
    Route::view('/div-parse', 'pages.custom.div_parse');
    Route::view('/acdm-parse', 'pages.custom.acdm_parse');
    Route::view('/lir-parse', 'pages.custom.lir_parse');
    Route::view('/lds-parse', 'pages.custom.lds_parse');
    Route::view('/cpm-parse', 'pages.custom.cpm_parse');
    Route::view('/ucm-parse', 'pages.custom.ucm_parse');

    Route::view('/custom-msg', 'pages.custom.custom_parse');
    Route::view('/crawler-history', 'pages.custom.crawler_history');

    Route::get('/flight-comms', [FlightCommController::class, 'index'])->name('flight.comms');

    Route::get('/flight-comms-data', [FlightCommController::class, 'flightCommsData'])->name('flight.comms.flightCommsData');
    Route::get('/flight-comms-data-new', [FlightCommController::class, 'flightCommsDataNew'])->name('flight.comms.flightCommsDataNew');

    Route::get('/flight-comms-data-new-flight-positionflight-po', [FlightCommController::class, 'flightCommsDataNewFlightPosotion'])->name('flight.comms.flightCommsDataNewflightposition');


    Route::post('/mark_chat_seen', [FlightCommController::class, 'mark_chat_seen'])->name('flight.comms.mark_chat_seen');

    // Route::get('/flight-comms-filters', [FlightCommController::class, 'flightCommsFilter'])->name('flight.comms.flightCommsFilter');
    Route::any('/flight-comm/get-flight', [FlightCommController::class, 'get_flight'])->name('get_flight');
    Route::any('/flight-comm/trc_save', [FlightCommController::class, 'trc_save'])->name('trc_save');
    Route::any('/flight-comm/check_in_save', [FlightCommController::class, 'check_in_save'])->name('check_in_save');

    Route::any('/flight-comm/chat_send', [FlightCommController::class, 'chat_send'])->name('chat_send');
    Route::any('/flight-comm/get_fhr_form', [FlightCommController::class, 'get_fhr_form'])->name('get_fhr_form');
    Route::any('/flight-comm/get_pts_form', [FlightCommController::class, 'get_pts_form'])->name('get_pts_form');
    Route::any('/flight-comm/attach_send', [FlightCommController::class, 'attach_send'])->name('attach_send');
    Route::any('/flight-comm/get_chat', [FlightCommController::class, 'get_chat'])->name('get_chat');
    Route::any('/flight-comm/get_attach', [FlightCommController::class, 'get_attach'])->name('get_attach');
    Route::any('/flight-comm/ssr_save', [FlightCommController::class, 'ssr_save'])->name('ssr_save');
    Route::any('/flight-comm/arr_save', [FlightCommController::class, 'arr_save'])->name('arr_save');
    Route::any('/flight-comm/dsr_save', [FlightCommController::class, 'dsr_save'])->name('dsr_save');
    Route::any('/flight-comm/fhr_save', [FlightCommController::class, 'fhr_save'])->name('fhr_save');
    Route::any('/flight-comm/pts_save', [FlightCommController::class, 'pts_save'])->name('pts_save');
    Route::any('/flight-comm/occ_save', [FlightCommController::class, 'occ_save'])->name('occ_save');
    Route::get('/flight-comms/departure', [FlightCommController::class, 'departure'])->name('flight.departure');
    Route::get('/flight-comms/arrival', [FlightCommController::class, 'arrival'])->name('flight.arrival');
    Route::get('/flight-comms/all', [FlightCommController::class, 'all'])->name('flight.all');
    Route::get('/get-flight-number-by-airline', [FlightCommController::class, 'getFlightNumbers']);
    Route::any('/flight-comm/addStaffData', [FlightCommController::class, 'addNewStaffData']);

    Route::any('/flight-comm/staff_remove', [FlightCommController::class, 'staff_remove']);
    Route::any('/flight-comm/get_trc_form', [FlightCommController::class, 'get_upperTrc_form']);
    Route::any('/flight-comm/get_ckin_form', [FlightCommController::class, 'get_upperCKIN_form']);
    Route::any('/flight-comm/get_sod_form', [FlightCommController::class, 'get_sod_form']);
    Route::get('/getEmployeesByService/{id}', [FlightCommController::class, 'getEmployeesByService']);
    Route::any('/flight-comm/get_arr_form', [FlightCommController::class, 'get_upperARR_form']);
    Route::post('/flights/{flight}/toggle-favorite', [FlightCommController::class, 'toggleFavorite'])->name('flights.toggleFavorite');
    Route::get('/delete-message/{id}', [FlightCommController::class, 'deleteChatMessage']);
    Route::get('/get-fav-flight', [FlightCommController::class, 'getFavFlight']);

    Route::get('/fligh-comm/add-staff_model', [FlightCommController::class, 'addStaffModel']);
    Route::post('/flight-comm/save-staff', [FlightCommController::class, 'flightCommStaffSave'])->name('flight_comm_staff_save');
    Route::post('/limitations/store', [FlightCommController::class, 'aircraftLimitationStore']);


    Route::get('/update-sequence/{date}', function ($date) {
        // FlightSequence::truncate();
        flightSequenceStoreNew($date);
        return "Done";
    });

    Route::get('/get-flight-by-aircraft-reg', function () {
        //30467
        $h_airports = \App\Models\Admin\Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $flight = \App\Models\Admin\Flight::where('is_processed', 0)
            ->select('id', 'flight_info', 'flight_datetime')
            ->whereNotNull('airline_id')
            ->whereNotNull('departure_airport_id')
            ->whereNotNull('arrival_airport_id')
            ->whereBetween('flight_datetime', [Carbon::tomorrow(), Carbon::now()->addDays(8)])
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->orderBy('flight_datetime', 'ASC')
            ->first();
        if ($flight && function_exists('getFlightDataByAircraftReg')) {
            Log::info("Starting create flight using FlightDataByAircraftReg: " . $flight->id . ' ' . $flight->flight_info);
            getFlightDataByAircraftReg($flight->id);
        }
        return "Done";
    });

    Route::get('/update-flight-numbers', function () {
        dd(updateFlightNumbers());
    });

    Route::get('getFlightData/{flight_id}', function ($flight_id) {
        $flight = \App\Models\Admin\Flight::where('id', $flight_id)->first();
        if (
            $flight->departure_airport_id === ''
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->std == ""
            || $flight->std == null
            || $flight->atd == ""
            || $flight->atd == null
            || $flight->sta == ""
            || $flight->sta == null
            || $flight->ata == ""
            || $flight->ata == null
        ) {
            getFlightData($flight->id);
        } else {
            echo "Conditions Did not Match";
        }
    });

    Route::get('getFlighteraNet/{flight_id}', function ($flight_id) {
        $flight = Flight::where('id', $flight_id)->first();

        if (
            $flight->departure_airport_id === ''
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->std == ""
            || $flight->std == null
            || $flight->atd == ""
            || $flight->atd == null
            || $flight->sta == ""
            || $flight->sta == null
            || $flight->ata == ""
            || $flight->ata == null
        ) {
            getFlighteraNet($flight->id);
        } else {
            echo "Conditions Did not Match";
        }
    });

    Route::get('getFlightPlaneFinder/{flight_id}', function ($flight_id) {
        $flight = Flight::where('id', $flight_id)->first();

        if (
            $flight->departure_airport_id === ''
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->departure_airport_id === 0
            || $flight->departure_airport_id === null
            || $flight->arrival_airport_id === ''
            || $flight->arrival_airport_id === 0
            || $flight->arrival_airport_id === null
            || $flight->std == ""
            || $flight->std == null
            || $flight->atd == ""
            || $flight->atd == null
            || $flight->sta == ""
            || $flight->sta == null
            || $flight->ata == ""
            || $flight->ata == null
        ) {
            getFlightPlaneFinder($flight->id);
        } else {
            echo "Conditions Did not Match";
        }
    });

    Route::get('data-scrapper/{date}/{flight}', [FlightWatchController::class, 'getFlightData']);


    Route::get('pairing_flight_numbers', function () {
        set_time_limit(500);
        $fns = App\Models\Admin\FlightNumber::where('flight_info', 'NOT LIKE', '% %')->get();
        foreach ($fns as $key => $fn) {
            echo '<br>' . $fn->flight_info . '===';
            $flights = App\Models\Admin\Flight::where('master_id', $fn->id)->get();
            if (count($flights) > 0) {
                echo count($flights);
                foreach ($flights as $key => $flight) {
                    App\Models\FlightSequence::where('flight_id', $flight->id)->delete();
                    $flight->delete();
                }
            }
            $fn->forceDelete();
        }
        // pairingFlightNumbers();
        die("Done");
    });

    // Route::get('/fn_sequences/{date}', function ($date) {
    //     futureFlightSequenceByFlightNumber();
    //     // flightSequenceByFlightNumber($date);
    //     die("Done");
    // });

    Route::get('pairing_flight_verify', function () {
        flightNumberVerify();
        die("Done");
    });

    Route::get('flight-sequences-show', function () {
        $flights = App\Models\Admin\Flight::select(
            'id',
            'airline_id',
            'flight_day',
            'flight_info',
            'scheduled_departure_time',
            'scheduled_arrival_time',
            'departure_airport_id',
            'arrival_airport_id',
        )
            ->where([
                'airline_id' => '22',
                'flight_day' => '02',
            ])
            ->orderBy('flight_info', 'ASC')
            ->orderBy('scheduled_arrival_time', 'ASC')
            ->get();

        $n = count($flights);
        $row = 1;

        $records = [];

        for ($i = 0; $i < $n - 1; $i++) {

            $flights[$i]->id;

            if (array_key_exists($flights[$i]->id, $records)) {
                continue;
            } else {
                $records[$flights[$i]->id] = $flights[$i];
                $records[$flights[$i]->id];
            }

            for ($j = $i + 1; $j < $n; $j++) {

                if (
                    $flights[$i]->arrival_airport_id == $flights[$j]->departure_airport_id
                    && $flights[$j]->scheduled_departure_time > $flights[$i]->scheduled_arrival_time
                    && $flights[$i]->departure_airport_id == $flights[$j]->arrival_airport_id
                ) {
                    $records[$flights[$j]->id] = $flights[$j];
                    $records[$flights[$j]->id]->paired_id = $flights[$i]->id;
                    $records[$flights[$i]->id]->paired_id = 'null';
                    break;
                }
            }
        }
        return $records;
        return view('flight-sequences', ['records' => $records]);
    });

    Route::get('flight_sequences_set_cols_rows', function () {
        $flights = FlightSequence::orderBy('scheduled_departure_time', 'ASC')->orderBy('flight_info', 'ASC')->get();
        $groupedFlights = [];
        $row = 1;
        foreach ($flights->whereNull('paired_id') as $flight) {
            $pairedFlights = [];
            $pairedRow = 1;

            foreach ($flights->whereNotNull('paired_id') as $item) {
                if ($flight['flight_id'] === $item['paired_id']) {
                    $pairedFlights = [
                        'id' => $item['id'],
                        'flight_id' => $item['flight_id'],
                        'paired_id' => $item['paired_id'],
                        'airline_id' => $item['airline_id'],
                        'flight_day' => $item['flight_day'],
                        'flight_info' => $item['flight_info'],
                        'scheduled_departure_time' => $item['scheduled_departure_time'],
                        'scheduled_arrival_time' => $item['scheduled_arrival_time'],
                        'arrival_airport_id' => $item['arrival_airport_id'],
                        'departure_airport_id' => $item['departure_airport_id'],
                        'row' => $row,
                        'column' => 2,
                    ];
                    $pairedRow++;
                }
            }

            if (!empty($pairedFlights)) {

                $groupedFlights[] = [
                    'main_flight' => [
                        'id' => $flight['id'],
                        'flight_id' => $flight['flight_id'],
                        'paired_id' => $flight['paired_id'],
                        'airline_id' => $flight['airline_id'],
                        'flight_day' => $flight['flight_day'],
                        'flight_info' => $flight['flight_info'],
                        'scheduled_departure_time' => $flight['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                        'arrival_airport_id' => $flight['arrival_airport_id'],
                        'departure_airport_id' => $flight['departure_airport_id'],
                        'row' => $row,
                        'column' => 1,
                    ],
                    'paired_flight' => $pairedFlights,
                ];
                $row++;
            } else {

                $groupedFlights[] = [
                    'main_flight' => [
                        'id' => $flight['id'],
                        'flight_id' => $flight['flight_id'],
                        'paired_id' => $flight['paired_id'],
                        'airline_id' => $flight['airline_id'],
                        'flight_day' => $flight['flight_day'],
                        'flight_info' => $flight['flight_info'],
                        'scheduled_departure_time' => $flight['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flight['scheduled_arrival_time'],
                        'arrival_airport_id' => $flight['arrival_airport_id'],
                        'departure_airport_id' => $flight['departure_airport_id'],
                        'row' => $flight['row'] ?? 1,
                        'column' => null,
                    ],
                    'paired_flight' => [
                        'row' => null,
                        'column' => null
                    ],
                ];
            }
        }

        foreach ($groupedFlights as $key => $item) {
            if ($item['main_flight']['row'] === 1 && $item['main_flight']['column'] === null) {

                foreach ($groupedFlights as $sub) {

                    if ($item['main_flight']['row'] == $sub['paired_flight']['row']) {

                        $item['main_flight']['column'] = $sub['paired_flight']['column'] + 1;
                    }
                }
            }
            $groupedFlights[$key] = $item;
        }

        $data = $groupedFlights;
        foreach ($data as $flightData) {
            try {
                FlightSequence::where('id', $flightData['main_flight']['id'])->update([
                    'flight_id' => $flightData['main_flight']['flight_id'],
                    'paired_id' => $flightData['main_flight']['paired_id'],
                    'airline_id' => $flightData['main_flight']['airline_id'],
                    'flight_day' => $flightData['main_flight']['flight_day'],
                    'flight_info' => $flightData['main_flight']['flight_info'],
                    'scheduled_departure_time' => $flightData['main_flight']['scheduled_departure_time'],
                    'scheduled_arrival_time' => $flightData['main_flight']['scheduled_arrival_time'],
                    'arrival_airport_id' => $flightData['main_flight']['arrival_airport_id'],
                    'departure_airport_id' => $flightData['main_flight']['departure_airport_id'],
                    'row' => $flightData['main_flight']['row'],
                    'column' => $flightData['main_flight']['column'],
                ]);

                if ($flightData['paired_flight']['row'] !== null && $flightData['paired_flight']['column'] !== null) {
                    FlightSequence::where('id', $flightData['paired_flight']['id'])->update([
                        'flight_id' => $flightData['paired_flight']['flight_id'],
                        'paired_id' => $flightData['paired_flight']['paired_id'],
                        'airline_id' => $flightData['paired_flight']['airline_id'],
                        'flight_day' => $flightData['paired_flight']['flight_day'],
                        'flight_info' => $flightData['paired_flight']['flight_info'],
                        'scheduled_departure_time' => $flightData['paired_flight']['scheduled_departure_time'],
                        'scheduled_arrival_time' => $flightData['paired_flight']['scheduled_arrival_time'],
                        'arrival_airport_id' => $flightData['paired_flight']['arrival_airport_id'],
                        'departure_airport_id' => $flightData['paired_flight']['departure_airport_id'],
                        'row' => $flightData['paired_flight']['row'],
                        'column' => $flightData['paired_flight']['column'],
                    ]);
                }
            } catch (\Exception $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
        echo 'Data updated successfully with rows and columns!';
    });

    Route::get('set-flight-numbers', function () {
        $flights = Flight::whereNotNull('temp_flight_schedule_id')->get();

        foreach ($flights as $key => $flight) {
            $date = Carbon::parse($flight->scheduled_departure_time);
            $flight_day = $date->day;
            // $r = "N";
            if ($flight_day != $flight->flight_day) {
                $flight->update(['flight_day' => $flight_day]);
                // $r = "N";
                // echo $r."==".$flight->flight_day."==".$flight->scheduled_departure_time;
                // echo "<br>";
            }
            // FlightNumber::where('id',$flight->master_id)->delete();
            // FlightSequences::where('flight_id',$flight->id)->delete();
            // $flight->forceDelete();
        }
        die();
        // $flights = Flight::whereNotNull('temp_flight_schedule_id')->whereDate('flight_datetime', '>=', '2024-05-17')->get();

        // foreach ($flights as $key => $flight) {
        //     FlightNumber::where('id',$flight->master_id)->delete();
        //     FlightSequences::where('flight_id',$flight->id)->delete();
        //     $flight->forceDelete();
        // }
        // die();

        $flights = Flight::all();
        foreach ($flights as $key => $flight) {
            $flight_info = trim($flight->flight_info);
            $flight_number = FlightNumber::where([
                'flight_info' => $flight_info,
                'airline_id' => $flight->airline_id,
                'departure_airport_id' => $flight->departure_airport_id,
                'arrival_airport_id' => $flight->arrival_airport_id,
            ])->first();

            if (empty($flight_number)) {
                $parts = explode(" ", $flight_info, 2);
                $fn = "";
                if (isset($parts) && count($parts) == 2) {
                    $fn = $parts[1] ?? null;
                } else {
                    $fn = $parts[0] ?? null;
                }

                $flight_number = FlightNumber::create([
                    'flight_number' => $fn,
                    'flight_info' => $flight_info,
                    'airline_id' => $flight->airline_id,
                    'departure_airport_id' => $flight->departure_airport_id,
                    'arrival_airport_id' => $flight->arrival_airport_id,
                ]);
            }

            if (!empty($flight_number)) {
                $flight->update([
                    'flight_number_id' => $flight_number->id,
                ]);
            }
        }
    });

    Route::get("spaces", function () {
        $date = "2024-05-26";
        $airlines = FlightSequences::select('airline_id')
            ->whereDate('flight_date', '=', $date)
            ->distinct()
            ->pluck('airline_id');

        $h_airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        if (isset($airlines) && count($airlines) > 0) {
            $records = [];
            foreach ($airlines as $airlineId) {
                $row = 0;
                $col = 1;

                $flights = FlightSequences::where('airline_id', $airlineId)
                    ->whereDate('flight_date', '=', $date)
                    ->where(function ($query) use ($h_airport) {
                        $query->where('departure_airport_id', $h_airport)
                            ->orWhere('arrival_airport_id', $h_airport);
                    })
                    ->orderBy('scheduled_departure_time', 'ASC')
                    ->orderBy('flight_info', 'ASC')
                    ->orderBy('row', 'ASC')
                    ->orderBy('column', 'ASC')
                    ->get();
                $n = count($flights);
                if (isset($flights) && $n > 0) {
                    $p = [];
                    foreach ($flights as $i => $flight) {
                        if (array_key_exists($flight->id, $records)) {
                            continue;
                        }

                        ++$row;
                        $col = 1;

                        $flight->row = $row;
                        $flight->col = $col;
                        $p = $flight;
                        $records[$flight->id] = $flight;
                        for ($j = $i + 1; $j < $n; $j++) {
                        }
                    }
                }
            }
        }

        // Fetch all flights for the given date and group them by airline_id and row
        $flightsByAirlineAndRow = FlightSequences::whereDate('flight_date', '=', $date)
            ->orderBy('airline_id')
            ->orderBy('row')
            ->orderBy('column', 'desc')
            ->get()
            ->groupBy(['airline_id', 'row']);
        $c = 1;
        // Iterate over each airline
        foreach ($flightsByAirlineAndRow as $airlineId => $rows) {
            // Process each row for the airline
            foreach ($rows as $i => $flights) {
                $row1 = $flights->first();

                if ($row1) {
                    $col = $row1->column;
                    $row = $row1->row;
                    // Loop through the subsequent rows
                    for ($j = $i + 1; $j <= $rows->count(); $j++) {
                        if (isset($rows[$j])) {
                            $row2 = $rows[$j]->sortBy('column')->first();
                            echo $c . "-------" . $row2->id . "===" . $row2->flight_info . "===" . $row . "===" . $col;
                            echo "<br>";
                            $c++;
                            /*if (
                                !empty($row2)
                                && $row2->scheduled_departure_time > $row1->scheduled_arrival_time
                                && $row2->departure_airport_id === $row1->arrival_airport_id
                                && $row2->arrival_airport_id === $row1->departure_airport_id
                            ) {

                                $col++;
                                $row2->update([
                                    'row'    => $row,
                                    'column' => $col,
                                ]);

                                $row1 = $row2;

                                // Check for a paired flight
                                $paired_flight = FlightSequences::where('airline_id', $airlineId)
                                    ->whereDate('flight_date', '=', $date)
                                    ->where('paired_id', $row2->flight_id)
                                    ->first();

                                if ($paired_flight) {
                                    $col++;
                                    $paired_flight->update([
                                        'row'    => $row,
                                        'column' => $col,
                                    ]);

                                    $row1 = $paired_flight;
                                }
                            }*/
                            // elseif (
                            //     !empty($row2)
                            //     && $row2->scheduled_departure_time > $row1->scheduled_arrival_time
                            //     && empty($row2->paired_id)
                            // ) {
                            //     $col++;
                            //     $row2->update([
                            //         'row'    => $row,
                            //         'column' => $col,
                            //     ]);



                            //     $row1 = $row2;
                            // }
                        }
                    }
                }
            }
        }
        die();


        //Old
        $airlines = FlightSequences::select('airline_id')
            ->whereDate('flight_date', '=', $date)
            ->where('airline_id', 49)
            ->distinct()
            ->pluck('airline_id');
        if (isset($airlines) && count($airlines) > 0) {
            foreach ($airlines as $key => $airlineId) {
                $totalRows = FlightSequences::where('airline_id', $airlineId)
                    ->whereDate('flight_date', '=', $date)
                    ->distinct('row')
                    ->count('row');
                for ($i = 1; $i <= $totalRows; $i++) {
                    $row1 = FlightSequences::where('airline_id', $airlineId)
                        ->whereDate('flight_date', '=', $date)
                        ->where('row', $i)
                        ->orderBy('column', 'desc')
                        ->first();
                    dd($row1);
                    if (!empty($row1)) {
                        $col = $row1->column;
                        $row = $row1->row;
                        for ($j = $i + 1; $j <= $totalRows; $j++) {
                            $row2 = FlightSequences::where('airline_id', $airlineId)
                                ->whereDate('flight_date', '=', $date)
                                ->where('row', $j)
                                ->orderBy('column', 'ASC')
                                ->first();

                            if (
                                !empty($row2)
                                && ($row2->scheduled_departure_time > $row1->scheduled_arrival_time
                                    && $row2->departure_airport_id === $row1->arrival_airport_id)
                            ) {

                                ++$col;
                                $row2->update([
                                    'row' => $row,
                                    'column' => $col,
                                ]);

                                $row1 = $row2;
                                $paired_flight = FlightSequences::where('airline_id', $airlineId)
                                    ->whereDate('flight_date', '=', $date)
                                    ->where('paired_id', $row2->flight_id)
                                    ->first();
                                if (!empty($paired_flight)) {
                                    $row1 = $paired_flight;
                                    ++$col;
                                    $paired_flight->update([
                                        'row' => $row,
                                        'column' => $col,
                                    ]);
                                }
                            }
                        }
                    }
                }

                /*for ($i=1; $i <= $totalRows ; $i++) {
                    $row1 = FlightSequences::where('airline_id', $airline->airline_id)
                        ->whereDate('flight_date', '=', $date)
                        ->where('row',$i)
                        ->orderBy('column','desc')
                        ->first();

                    if (!empty($row1)) {
                        $col    =   $row1->column;
                        $row    =   $row1->row;
                        for ($j = $i+1; $j <= $totalRows; $j++) {
                            $row2 = FlightSequences::where('airline_id', $airline->airline_id)
                                ->whereDate('flight_date', '=', $date)
                                ->where('row',$j)
                                ->orderBy('column','ASC')
                                ->first();

                            if (!empty($row2)
                                && $row2->scheduled_departure_time > $row1->scheduled_arrival_time
                            ) {

                                ++$col;
                                // $sat = Carbon::parse($row1->scheduled_arrival_time);
                                // $sdt = Carbon::parse($row2->scheduled_departure_time);
                                // $timeDifference = $sdt->diffInMinutes($sat);
                                // if ($timeDifference < 6) {
                                //     $sdt->addMinutes(6);
                                //     $row2->update([
                                //         'row'       =>  $row,
                                //         'column'    =>  $col,
                                //         'scheduled_departure_time' => $sdt,
                                //     ]);
                                // } else {
                                // }
                                    $row2->update([
                                        'row'       =>  $row,
                                        'column'    =>  $col,
                                    ]);

                                $row1 = $row2;
                                $paired_flight = FlightSequences::where('airline_id', $airline->airline_id)
                                    ->whereDate('flight_date', '=', $date)
                                    ->where('paired_id',$row2->flight_id)
                                    ->first();
                                if (!empty($paired_flight)) {
                                    $row1 = $paired_flight;
                                    ++$col;
                                    $paired_flight->update([
                                        'row'       =>  $row,
                                        'column'    =>  $col,
                                    ]);
                                }
                            }
                        }
                    }

                }*/
            }
        }
    });

    Route::get('flightCreateByFlightInfo', function () {
        flightCreateByFlightInfo();
        // set_time_limit(3600);
        // for ($i=0; $i < 100; $i++) {
        //     sleep(13);
        // }
    });

    Route::get('atd-ata-update', function () {
        updateFlightData12AM();
    });

    Route::get('flightaware/{flight_id}', function ($flight_id) {
        $callFrom = 'UpdateMissingData';
        updateFlight(51116, $callFrom);
        die();
        getFlightDataApi($flight_id);
    });


    Route::get('assign-role-to-user/{id}', function ($id) {
        $user = \App\Models\User::find($id);
        $role = Role::where('id', 1)->first();
        // dd($role);
        if (!empty($role)) {
            $result = $user->assignRole($role->name);
            // return $result;
        }
    });

    Route::get('lir', function () {
        $new_message = \App\Models\Admin\IMAPMsgs::where('id', 435617)->first();
        createFlightSchedule($new_message);
    });

    Route::get('test', function () {
        // $flight_numbers = \App\Models\Admin\FlightNumber::all();
        // foreach ($flight_numbers as $key => $flight_number) {
        //     $flight = \App\Models\Admin\Flight::select('id', 'call_sign')->where('master_id', $flight_number->id)->whereNotNull('call_sign')->orderBy('id', 'DESC')->first();
        //     if (!empty($flight)) {
        //         $flight_number->update(['call_sign' => $flight->call_sign]);
        //     }
        // }

        // dd($flight_numbers);

        $flight_delays = \App\Models\Admin\FlightDelays::all();
        foreach ($flight_delays as $key => $flight_delay) {
            $flight = \App\Models\Admin\Flight::select('airline_id')->where('id', $flight_delay->flight_id)->first();
            if (!empty($flight)) {

                $delay_code = \App\Models\Admin\DelayCode::where([
                    'airline' => $flight->airline_id,
                    'delay_type' => $flight_delay->delay_type
                ])
                    ->where(function ($query) use ($flight_delay) {
                        $query->where('alpha_code', $flight_delay->delay_code)
                            ->orWhere('numeric_code', $flight_delay->delay_code);
                    })
                    ->exists();
                if (!$delay_code) {
                    $data = [
                        'flight_delay_id' => $flight_delay->id,
                        'airline' => $flight->airline_id,
                        'delay_type' => $flight_delay->delay_type,
                    ];

                    if (is_numeric($flight_delay->delay_code)) {
                        $data['numeric_code'] = $flight_delay->delay_code; // If it's a number
                    } else {
                        $data['alpha_code'] = $flight_delay->delay_code; // If it's alphanumeric
                    }
                    \App\Models\Admin\DelayCode::create($data);
                }
            } else {
                $flight_delay->forceDelete();
            }
        }
        dd($flight_delays);


        $h_airports = \App\Models\Admin\Airport::where('handling_airport', 1)->orderBy('iata_code', 'ASC')->pluck('id')->toArray();

        $startDate = Carbon::yesterday()->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $flight = \App\Models\Admin\Flight::select('id', 'airline_id', 'flight_info', 'scheduled_departure_time', 'atd', 'ata')
            ->where('is_processed', '<>', 4)
            ->where('flight_datetime', '>=', $startDate)
            ->where('flight_datetime', '<=', $endDate)
            ->where('scheduled_departure_time', '<', Carbon::now())
            ->where(function ($query) {
                $query->whereNull('ata')
                    ->orWhereNull('atd');
            })
            ->where(function ($query) use ($h_airports) {
                $query->whereIn('departure_airport_id', $h_airports)
                    ->orWhereIn('arrival_airport_id', $h_airports);
            })
            ->whereHas('airline')
            ->orderBy('scheduled_departure_time', 'asc')
            ->first();
        if (!empty($flight)) {
            updateFlightTimeup($flight->id);
        }
    });

    // Route::get('test/{date}', function ($date) {

    //     $flight_sequences = App\Models\Admin\FlightSequences::whereDate('flight_date', $date)->get();
    //     foreach ($flight_sequences as $key => $flight_sequence) {
    //         $flight = App\Models\Admin\Flight::where('id', $flight_sequence->flight_id)->first();
    //         if (empty($flight)) {
    //             $flight_sequence->delete();
    //             echo $flight_sequence->flight_info . "<br>";
    //         }
    //     }
    //     die();
    //     $module = \App\Models\Module::where('name', 'Airline')->with(['childModules.permission'])->first();
    //     $user = auth()->user();
    //     $hasPermission = $user->hasPermissionTo($module->name) || $module->childModules->some(fn($child) => $user->hasPermissionTo($child->name));
    //     dd($hasPermission);
    // });
    // More protected routes
});

// Route to trigger aircraft scraping
Route::get('scrape-planes', function ($aircraft = null) {
    Artisan::call('aircraft:scrape-planes-table');

    return "Aircraft scraping jobs dispatched successfully.";
})->name('scrape.planes');

Route::get('/roster-load-and-publish/data', 'App\Http\Controllers\RosterLoadAndPublishController@getData');

Route::get('/dispatch-aircraft-data-job', [FlightPositionController::class, 'dispatchSyncAircraftDataJob']);

Route::get('/dispatch-flight-position-job', [FlightPositionController::class, 'dispatchSyncFlightPositionJob']);

Route::get('/dispatch-flight-data', [FlightPositionController::class, 'dispatchFlightData']);

Route::get('test-scrape-flight-position', function () {
    try {
        Artisan::call('flight:scrape-flight-position');
        return "Command executed successfully: " . Artisan::output();
    } catch (\Exception $e) {
        return "Error executing command: " . $e->getMessage();
    }
});

// Test route for loadsheet processing command
Route::get('test-loadsheet-process', function () {
    try {
        Artisan::call('loadsheet:process');
        return "Loadsheet processing command executed successfully: " . Artisan::output();
    } catch (\Exception $e) {
        return "Error executing loadsheet processing command: " . $e->getMessage();
    }
});

// Route to trigger Globe ADSBExchange scraping
Route::get('/view-log', function () {
    $logPath = storage_path('logs/laravel.log');

    if (!File::exists($logPath)) {
        return 'Log file does not exist.';
    }

    return nl2br(e(File::get($logPath)));
});

Route::get('/scrape-flight-position/{flight_info}/{flight_id}/{call_sign?}', function ($flight_info, $flight_id, $call_sign = null) {
    try {
        // Clean the flight_info parameter
        $icaoCode = preg_replace('/\s+/', '', $flight_info);

        // Validate parameters
        if (empty($icaoCode) || empty($flight_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required parameters: flight_info and flight_id are required'
            ], 400);
        }

        // Log the job dispatch
        Log::info("Manual Flight Position scraping job dispatched for flight ID: {$flight_id}, ICAO code: {$icaoCode}" .
            ($call_sign ? ", callsign: {$call_sign}" : ""));

        // Dispatch the job
        dispatch(new \App\Jobs\ScrapFlightPositionJob($icaoCode, $flight_id, $call_sign))
            ->onQueue('flight-position-scraping');

        return response()->json([
            'success' => true,
            'message' => "Flight position scraping job dispatched successfully for flight ID: {$flight_id}",
            'data' => [
                'flight_id' => $flight_id,
                'flight_info' => $icaoCode,
                'call_sign' => $call_sign,
                'queue' => 'flight-position-scraping'
            ]
        ]);
    } catch (\Exception $e) {
        Log::error("Error dispatching flight position scraping job: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Error dispatching job: ' . $e->getMessage()
        ], 500);
    }
})->name('scrape.flight.position');

// Test route for callsign functionality
Route::get('/test-flight-info/{callsign?}', function ($callsign = 'DAL123') {
    try {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://flightradar24-com.p.rapidapi.com/v2/flights/search?query={$callsign}",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "x-rapidapi-host: flightradar24-com.p.rapidapi.com",
                // paid key
                "x-rapidapi-key: 550a1cda1fmsh2b9e04f44b24353p104a7cjsn52fc97fc0488"
                // free key
                // "x-rapidapi-key: d55f1e3125msh941df03a21296c3p155fd1jsn93fb7c1fdf12"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            Log::error("Flight scraping error for callsign {$callsign}: $err");
            return response()->json([
                'success' => false,
                'error' => $err,
                'callsign' => $callsign
            ], 500);
        }

        $data = json_decode($response, true);


        // Parse and format the response
        $flights = [];
        if (isset($data['result']) && isset($data['result']['response']) && isset($data['result']['response']['data'])) {
            foreach ($data['result']['response']['data'] as $flight) {
                $flights[] = [
                    'callsign' => $flight['identification']['callsign'] ?? null,
                    'flight_number' => $flight['identification']['number']['default'] ?? null,
                    'aircraft_type' => $flight['aircraft']['model']['code'] ?? null,
                    'aircraft_registration' => $flight['aircraft']['registration'] ?? null,
                    'airline' => [
                        'name' => $flight['airline']['name'] ?? null,
                        'icao' => $flight['airline']['code']['icao'] ?? null,
                        'iata' => $flight['airline']['code']['iata'] ?? null,
                    ],
                    'origin' => [
                        'airport' => $flight['airport']['origin']['name'] ?? null,
                        'iata' => $flight['airport']['origin']['code']['iata'] ?? null,
                        'icao' => $flight['airport']['origin']['code']['icao'] ?? null,
                    ],
                    'destination' => [
                        'airport' => $flight['airport']['destination']['name'] ?? null,
                        'iata' => $flight['airport']['destination']['code']['iata'] ?? null,
                        'icao' => $flight['airport']['destination']['code']['icao'] ?? null,
                    ],
                    'status' => $flight['status']['text'] ?? null,
                    'scheduled_departure' => $flight['time']['scheduled']['departure'] ?? null,
                    'scheduled_arrival' => $flight['time']['scheduled']['arrival'] ?? null,
                    'actual_departure' => $flight['time']['real']['departure'] ?? null,
                    'actual_arrival' => $flight['time']['real']['arrival'] ?? null,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'callsign' => $callsign,
            'total_flights' => count($flights),
            'flights' => $flights,
            'raw_response' => $data // For debugging
        ]);
    } catch (\Exception $e) {
        Log::error("Test callsign error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'callsign' => $callsign
        ], 500);
    }
})->name('test.callsign');
