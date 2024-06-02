<?php

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Http\Controllers\Admin\FlightWatchController;
use App\Http\Controllers\AircraftController;
use App\Http\Controllers\FlightNumberController;
use App\Http\Controllers\AircraftTypeController;
use App\Http\Controllers\MasterAircraftTypeController;
use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\StaffLocationController;
use App\Http\Controllers\FlightCommController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailNotificationGroupController;
use App\Http\Controllers\Admin\TurnAroundController;
use App\Http\Controllers\DelayCodeController;
use App\Http\Controllers\AdminDelayCodeController;
use App\Http\Controllers\SlaController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\Occ\FlightScheduleController;
use App\Http\Controllers\AirlineLibraryController;
use App\Http\Controllers\FlightController;
use App\Models\Admin\Flight;
use App\Models\FlightSequence;
use App\Models\Admin\FlightNumber;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use App\Models\Admin\Airline;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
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
                <div style="display:inline-block;width:500px;height:400px;background:#615dfa">
                </div>
            </div>';
});

// Route::get('/airline.php', [sla_data_view_controller::class, 'index'])->name('todos.index');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/choose-panel', 'pages.dashboards.choose_panel');

    Route::prefix('occ')->group(function () {
        Route::get('/flight-schedule', [FlightScheduleController::class, 'flightSchedule'])->name('occ.flightSchedule');
        Route::post('/flight-schedule/change-status', [FlightScheduleController::class, 'flightScheduleChangeStatus'])->name('occ.flightScheduleChangeStatus');
        Route::get('/upload-flight-schedule', [FlightScheduleController::class, 'uploadFlightSchedule'])->name('occ.uploadFlightSchedule');
        Route::post('/upload-flight-schedule', [FlightScheduleController::class, 'submitUploadFlightSchedule'])->name('occ.submitUploadFlightSchedule');
        Route::post('/upload-flight-schedule/create', [FlightScheduleController::class, 'storeUploadFlightSchedule'])->name('occ.storeUploadFlightSchedule');
        Route::get('/single-flight/{id}', [FlightScheduleController::class, 'singleFlight'])->name('occ.singleFlight');
        Route::get('/single-flight-details/{id}', [FlightScheduleController::class, 'sinlgeFlightDetails'])->name('occ.sinlgeFlightDetails');
        Route::get('/single-flight-detail/edit/{id}', [FlightScheduleController::class, 'sinlgeFlightDetailEdit'])->name('occ.sinlgeFlightDetailEdit');
        Route::post('/single-flight-detail/update', [FlightScheduleController::class, 'sinlgeFlightDetailUpdate'])->name('occ.sinlgeFlightDetailUpdate');
        Route::get('/create-flight-schedule/{id}', [FlightScheduleController::class, 'createFlightSchedule'])->name('occ.createFlightSchedule');
        Route::post('/save-flight-schedule', [FlightScheduleController::class, 'saveFlightSchedule'])->name('occ.saveFlightSchedule');
        Route::view('/flight-history', 'pages.apps.flight-tracker.flight-history');
    });

    Route::prefix('flight')->group(function () {
        // Route::view('/Flights','pages.apps.flights-admin.index');
        Route::get('/list', [FlightController::class, 'index'])->name('flights.index');
        Route::get('/edit', [FlightController::class, 'editFlight'])->name('flights.editFlight');
        Route::post('/update', [FlightController::class, 'updateFlight'])->name('flights.updateFlight');
    });

    Route::view('/Flight-Schedule', 'pages.apps.flight-schedule.Flight-Schedule');
    Route::view('/Create-Schedule', 'pages.apps.flight-schedule.Create-Schedule');
    Route::view('/Upload-Schedule', 'pages.apps.flight-schedule.Upload-Schedule');
    Route::view('/SingleFlight', 'pages.apps.flight-schedule.singleFlight');
    Route::view('/sinlgeFlightDetails', 'pages.apps.flight-schedule.sinlgeFlightDetails');
    Route::view('/Flights', 'pages.apps.flights-admin.index');
    Route::view('/Edit-flight', 'pages.apps.flights-admin.Edit-flight');
    Route::view('/Flight-Tracker', 'pages.apps.flight-tracker.flighttracker');
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/flight-watch', [FlightWatchController::class, 'index'])->name('flight-watch');
    Route::get('/turnaround-watch', [TurnAroundController::class, 'index'])->name('turnaround-watch');



    Route::name('user-management.')->group(function () {
        Route::resource('/user-management/users', UserManagementController::class);
        Route::resource('/user-management/roles', RoleManagementController::class);
        Route::resource('/user-management/permissions', PermissionManagementController::class);
    });

    // Flight-Number
    Route::view('/Flight-Number', 'pages.apps.flight-number.Flight-Number');
    Route::view('/Show-Flight', 'pages.apps.flight-number.showflight');
    Route::name('admin.')->group(function () {
        Route::resource('/admin/airports', AirportController::class);

        Route::get('/admin/airport/aircraft/{id}', [AirportController::class, 'aircraft'])->name('airport-aircraft.index');
        Route::post('/admin/airports/aircraft/store', [AirportController::class, 'store'])->name('airport-aircraft.store');
        Route::post('/admin/airports/{status}/{airport}', [AirportController::class, 'update_airport_status'])->name('airport.update_airport_status');
        Route::resource('admin/staff-location', StaffLocationController::class);
        Route::post('/admin/staff-location/{staff_locations}/{airport}', [StaffLocationController::class, 'update_airport_stafflocation'])->name('airport.update_stafflocation');
        Route::resource('/admin/airlines', AirlineController::class);
        Route::get('/admin/airlines/list/{id}', [AirlineController::class, 'list'])->name('airline-list.index');
        Route::post('/admin/airlines/general/update', [AirlineController::class, 'generalupdate'])->name('airline.generalupdate');
        Route::get('/admin/airline/info', [AirlineController::class, 'airline_info'])->name('airline-info.index');
        Route::get('/admin/airline/sla', [AirlineController::class, 'sla'])->name('airline-sla.index');
        Route::get('/admin/airline/fra', [AirlineController::class, 'fra'])->name('airline-fra.index');
        Route::get('/admin/airline/ham', [AirlineController::class, 'ham'])->name('airline-ham.index');
        Route::get('/admin/airline/dus', [AirlineController::class, 'dus'])->name('airline-dus.index');
        Route::get('/admin/airline/muc', [AirlineController::class, 'muc'])->name('airline-muc.index');
        Route::match(['get', 'post'], 'admin/airline/list/{id}', [GeneralController::class, 'update'])->name('airline.general');
        Route::get('/admin/airline/service', [AirlineController::class, 'airline_service'])->name('airline-service.index');

        //Delaycode-Crud Operation
        Route::get('/admin/airline/delaycodes', [DelayCodeController::class, 'index'])->name('airline.delaycodes.index');
        Route::post('/admin/airline/delaycodes', [DelayCodeController::class, 'store'])->name('airline.delaycodes.store');
        Route::post('/admin/airline/delaycodes/update/{id}', [DelayCodeController::class, 'update'])->name('airline.delaycodes.update');
        Route::get('/admin/airline/delaycodes/fetch-data', [DelayCodeController::class, 'fetchData'])->name('airline.delaycodes.fetchData');
        Route::post('/admin/airline/delaycodes/updateentries', [DelayCodeController::class, 'updateSelectedEntries'])->name('airline.delaycodes.updateSelectedEntries');
        Route::get('/admin/airline/delaycodes/airlines', [DelayCodeController::class, 'getAirlines'])->name('airline.delaycodes.airlines');
        Route::get('/admin/airline/delaycodes/groups', [DelayCodeController::class, 'getGroups'])->name('airline.delaycodes.groups');
        Route::get('/admin/airline/delaycodes/emailnotificationgroups', [DelayCodeController::class, 'getEmailNotificationGroups'])->name('airline.delaycodes.emailnotificationgroups');
        Route::delete('/admin/airline/delaycodes', [DelayCodeController::class, 'destroy'])->name('airline.delaycodes.destroy');

        //EmailNotification-Crud Operation
        Route::get('/emailNotificationGroups', [EmailNotificationGroupController::class, 'index'])->name('emailNotificationGroups.index');
        Route::post('/emailNotificationGroups', [EmailNotificationGroupController::class, 'store'])->name('emailNotificationGroups.store');
        Route::get('/emailNotificationGroups/{id}/edit', [EmailNotificationGroupController::class, 'edit'])->name('emailNotificationGroups.edit');
        Route::put('/emailNotificationGroups/{id}', [EmailNotificationGroupController::class, 'update'])->name('emailNotificationGroups.update');
        Route::delete('/emailNotificationGroups/{id}', [EmailNotificationGroupController::class, 'destroy'])->name('emailNotificationGroups.destroy');


        Route::get('/airline_setting', function () {
            return view('pages.apps.airlines.partials.airline.airline_setting');
        });
        Route::view('/License-approval','pages.apps.emailNotification.license-approval');

        //FlightNumber-Crud Operation
        Route::resource('/admin/flight-number', FlightNumberController::class);
        Route::post('admin/airline/flight-type/add', [FlightNumberController::class, 'add_flight_type'])->name('airline.flighttype-add');
        Route::post('admin/airline/flight-number/add', [FlightNumberController::class, 'add'])->name('airline.flightnum-add');
        Route::get('/admin/airline/flight-number/{id}', [FlightNumberController::class, 'edit'])->name('airline-flight-number.edit');
        Route::delete('/admin/airline/flight-number/delete/{id}', [FlightNumberController::class, 'delete'])->name('airline.flight-number.delete');
        Route::delete('/admin/airline/flight-number/delete', [FlightNumberController::class, 'delete_selected'])->name('airline.flight-number.delete_selected');

        //Service-Crud Operation
        // Route::get('/pages/apps/airlines/partials/addService', function () {
        //     return view('pages.apps.airlines.partials.addService');
        // });
        // Route::resource('/admin/services', ServiceController::class);
        Route::view('/FHR-Report','pages.apps.airlines.partials.airline.fhr-detail-report');
        Route::get('/admin/services', [ServiceController::class,'index'])->name('services.index');
        Route::get('/admin/services/create', [ServiceController::class,'create'])->name('services.create');
        Route::post('admin/airline/service/add', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/admin/services/edit/{id}', [ServiceController::class,'edit'])->name('services.edit');
        Route::delete('/admin/airline/service/delete/{id}', [ServiceController::class, 'delete'])->name('airline-service.delete');
        Route::get('/admin/airline/service/edit/{id}', [ServiceController::class, 'edit'])->name('airline-service.edit');

        //SLA-Crud Operation
        Route::post('/admin/airline/update/{id}', [SlaController::class, 'update'])->name('airline.update');
        Route::post('/admin/airline/add-sla', [SlaController::class, 'add'])->name('airline.addSla');
        Route::get('/admin/airline/get-services', [SlaController::class, 'getServices'])->name('airline.getServices');
        Route::get('/admin/airline/show-sla', [SlaController::class, 'show'])->name('airline.showSla');
        Route::get('/admin/airline/fetch-sla-data', [SlaController::class, 'fetch'])->name('airline.fetch');
        Route::delete('/admin/airline/delete-sla/{id}', [SlaController::class, 'delete'])->name('airline.delete');
        Route::match(['get', 'post'], '/admin/airline/edit-sla/{id}', [SlaController::class, 'editSla'])->name('airline.edit-sla');

        Route::resource('/admin/aircraft', AircraftController::class);
        Route::resource('/admin/aircraft-type', AircraftTypeController::class);
        //library-crud
        Route::get('/Library', [LibraryController::class, 'index'])->name('library.index');
        Route::get('/Library/airline', [LibraryController::class, 'airlines_index'])->name('library.airlines');
        Route::get('/fold-structure',[LibraryController::class, 'get_folders']);
        Route::post('library/upload_document', [LibraryController::class, 'upload_document'])->name('upload_document');
        Route::post('library/library_save', [LibraryController::class, 'library_save'])->name('library_save');
        Route::get('/add-library',[LibraryController::class, 'show_library'])->name('show_library');
        Route::post('library/folder_save', [LibraryController::class, 'folder_save'])->name('folder_save');
        Route::post('fold-structure/folder_save', [LibraryController::class, 'folder_save'])->name('folder_save');
        Route::get('/edit-library/{id}',[LibraryController::class, 'editLibrary'])->name('editLibrary');
        Route::get('/get-subfolders', [LibraryController::class, 'getSubfolders'])->name('subfolders.get');
        Route::delete('/delete-library/{id}',[LibraryController::class, 'delete_library'])->name('delete_library');
        Route::get('/edit-folder',[LibraryController::class, 'editFolder'])->name('editFolder');
        Route::delete('fold-structure/delete-folder',[LibraryController::class, 'deleteFolder'])->name('deleteFolder');
        Route::get('/documents/{documentPath}', [LibraryController::class, 'show_document'])->name('documents.show');
        Route::get('/documents/{libraryId}', [LibraryController::class, 'download_document'])->name('documents.download');
        Route::delete('/documents/{libraryId}', [LibraryController::class, 'destroy_document'])->name('documents.destroy');
        Route::view('/Read&SignInner','pages.apps.library.innerScreen');

        //Aircraft
        Route::get('/aircraft',[AircraftController::class, 'index'])->name('aircraft.index');
        Route::get('/add-aircraft',[AircraftController::class, 'aircraft_save'])->name('aircraft.aircraft_save');
        Route::get('/fetch-aircraft-data', [AircraftController::class, 'fetchAircraftData'])->name('aircraft.fetchData');
        Route::view('/add-aircraft','pages.apps.aircraft.add-aircraft');
        Route::view('/add-fleet','pages.apps.aircraft.add-fleet');
        Route::view('/add-sub-fleet','pages.apps.aircraft.add-sub-fleet');
        Route::get('/Read&Sign',[LibraryController::class, 'ReadAndSign_index'])->name('ReadAndSign.index');
        Route::get('/read-and-sign-filter',[LibraryController::class, 'ReadAndSign_filter'])->name('ReadAndSign_filter.index');


        //Master Aircraft Type Begin
        Route::get('/master-aircraft-type', [MasterAircraftTypeController::class, 'index'])->name('master-aircraft-type.index');
        Route::post('/master-aircraft-type/add', [MasterAircraftTypeController::class, 'save'])->name('master-aircraft-type.save');
        Route::get('/master-aircraft-type/edit/{id}', [MasterAircraftTypeController::class, 'edit'])->name('master-aircraft-type.edit');
        Route::put('/master-aircraft-type/update/{id}', [MasterAircraftTypeController::class, 'update'])->name('master-aircraft-type.update');
        Route::delete('/master-aircraft-type/delete/{id}', [MasterAircraftTypeController::class, 'delete'])->name('master-aircraft-type.delete');
        //Master Aircraft Type End


        //Aircraft Type Begin
        Route::get('/aircraft-type', [AircraftTypeController::class, 'index'])->name('aircraft-type.index');
        Route::get('/airline-sub-fleets', [AircraftTypeController::class, 'airlineSubFleets'])->name('airlineSubFleets');
        Route::get('/master-aircraft-type-details', [AircraftTypeController::class, 'masterAircraftTypeDetails'])->name('masterAircraftTypeDetails');
        Route::post('/sub-fleet-save', [AircraftTypeController::class, 'subFleetSave'])->name('subFleetSave');
        Route::post('/aircraft-type/add', [AircraftTypeController::class, 'save'])->name('aircraft-type.save');
        Route::get('/aircraft-type/edit/{id}', [AircraftTypeController::class, 'edit'])->name('aircraft-type.edit');
        Route::put('/aircraft-type/update/{id}', [AircraftTypeController::class, 'update'])->name('aircraft-type.update');
        Route::delete('/aircraft-type/delete/{id}', [AircraftTypeController::class, 'delete'])->name('aircraft-type.delete');
        //Aircraft Type End

        // Aircraft Registration
        // Route::view('/aircraft_registration','pages.apps.aircraft_registration.aircraft-registration-home');
        Route::get('/aircraft_registration', [AircraftController::class, 'Aircraft_reg_index'])->name('Aircraft_reg_index');
        Route::post('/aircraft_registration/add', [AircraftController::class, 'Aircraftreg_save'])->name('Aircraftreg_save');
        Route::get('/aircraft_registration/edit/{id}', [AircraftController::class, 'AircraftReg_edit'])->name('AircraftReg_edit');
        Route::put('/aircraft_registration/update/{id}', [AircraftController::class, 'Aircraftreg_update'])->name('Aircrafttype_update');

        //Airline-Library

        Route::get('admin/airline/library/index', [AirlineLibraryController::class, 'index'])->name('airline.library.index');
        Route::post('admin/airline/library/airline_folder_save', [AirlineLibraryController::class, 'airline_folder_save'])->name('airline.airline_folder_save');
        Route::post('admin/airline/library/library_save', [AirlineLibraryController::class, 'library_save'])->name('airline.airline_library_save');
        Route::post('admin/airline/library/upload_document', [AirlineLibraryController::class, 'upload_document'])->name('airline.upload_library_document');
        Route::get('admin/airline/library/edit-library/{id}',[AirlineLibraryController::class, 'editLibrary'])->name('airlines.editLibrary');
        Route::delete('/delete-library/{id}',[AirlineLibraryController::class, 'delete_library'])->name('delete_library');

        // Public Holiday
        Route::view('/publicholiday','pages.apps.public-holiday.publicholiday');

        //Finance
        Route::view('/billingreport','pages.apps.Finance.billingreport');

        //OCC
            //Punctuality
            Route::view('/punctuality-network','pages.apps.occ.punctuality.punctuality-network');
            Route::view('/By-station','pages.apps.occ.punctuality.by-station');
            //Uld Report
            Route::view('/Uld-report','pages.apps.occ.uld-report');
            //Uld Report
            Route::view('/Report','pages.apps.occ.uld-inner');
            //SCM Report
            Route::view('/Scm-report','pages.apps.occ.scm-report');
            //Monthly-Statics
            Route::view('/Monthly-Statics','pages.apps.occ.monthly-statics');
            //Pax-report
            Route::view('/Pax-report','pages.apps.occ.pax-report');
            //Pax-detail-report
            Route::view('/Pax-detailed-report','pages.apps.occ.pax-detailed');
            //Pax-report-detail
            Route::view('/Pax-report-detail','pages.apps.occ.pax-report-detail');
            //Pax-transfer-detail
            Route::view('/Pax-transfer-report','pages.apps.occ.pax-transfer-report');
            //PTS-report
            Route::view('/PTS-report','pages.apps.occ.pts-report');
            //OPS-report
            Route::view('/OPS-report','pages.apps.occ.ops-report');

        //License-Approval
        Route::view('/Licence-Approval','pages.apps.license-approval.index');
        //Modules
        Route::view('/Modules','pages.apps.modules.index');
        //Organisation
        Route::view('/Organisation','pages.apps.organisation.organisation');
        //Telephone-Directory
        Route::view('/Telephone-Directory','pages.apps.telephone-directory.index');
        //User-Modules
        Route::view('/User-Modules','pages.apps.user-management.user-modules.index');
        //Department
        Route::view('/Department','pages.apps.Department.index');
        Route::view('/Department-position','pages.apps.Department.inner-position');
        Route::view('/Department-organisation','pages.apps.Department.inner-organisation');
        //Delay codes
        Route::get('/Delay-codes',[AdminDelayCodeController::class, 'index'])->name('pages.apps.delay_codes.delay_code.index');
    });
    Route::get('/profile', [UserManagementController::class, 'profile'])->name('profile');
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
Route::view('/custom-msg', 'pages.custom.custom_parse');

Route::get('/flight-comms', [FlightCommController::class, 'index'])->name('flight.comms');
Route::get('/flight-comms-filters', [FlightCommController::class, 'flightCommsFilter'])->name('flight.comms.flightCommsFilter');
Route::any('/flight-comm/get-flight', [FlightCommController::class, 'get_flight'])->name('get_flight');
Route::any('/flight-comm/trc_save', [FlightCommController::class, 'trc_save'])->name('trc_save');
Route::any('/flight-comm/check_in_save', [FlightCommController::class, 'check_in_save'])->name('check_in_save');

Route::any('/flight-comm/chat_send', [FlightCommController::class, 'chat_send'])->name('chat_send');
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
Route::get('/flight-comms/search_flight', [FlightCommController::class, 'search_flight'])->name('flight.search_flight');

Route::get('/ldm-testing', function() {
    $message = \App\Models\Admin\IMAPMsgs::whereMessageType('PNL')->latest()->first();
    $raw_msg    = $message->message ?? null;
    $parsed = (new \App\libraries\PNLMessageParser($raw_msg))->parse();
    PNLHandler($parsed, $message, $raw_msg);
});

Route::get('/update-sequence/{date}', function ($date) {
    // FlightSequence::truncate();
    flightSequenceStoreNew($date);
    return "Done";
});

Route::get('/update-flight-numbers', function () {
    dd(updateFlightNumbers());
});

Route::get('getFlightData/{flight_id}', function ($flight_id) {
    $flight = Flight::where('id', $flight_id)->first();
    if ($flight->departure_airport_id === ''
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
    }else{
        echo "Conditions Did not Match";
    }
});

Route::get('getFlighteraNet/{flight_id}', function ($flight_id) {
    $flight = Flight::where('id', $flight_id)->first();

    if ($flight->departure_airport_id === ''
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
    }else{
        echo "Conditions Did not Match";
    }
});

Route::get('getFlightPlaneFinder/{flight_id}', function ($flight_id) {
    $flight = Flight::where('id', $flight_id)->first();

    if ($flight->departure_airport_id === ''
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
    }else{
        echo "Conditions Did not Match";
    }
});

// flihgt_radar////
// Route::get('/get_flight', [FlightWatchController::class, 'getFlightData']);

Route::get('data-scrapper/{date}/{flight}', [FlightWatchController::class, 'getFlightData']);

use App\Models\Admin\FlightSequences;
use App\Models\Admin\Airport;
Route::get('/fn_sequences/{date}',function($date){
    flightSequenceByFlightNumber($date);
    die("Done");
    // $date       =   "2024-05-28";
    $parseDate  =   Carbon::parse($date);
    $startDate  =   $parseDate->startOfDay();
    $endDate    =   $parseDate->copy()->endOfDay()->addDays(1);
    // ->addDays(1)
    // dd($startDate,$endDate);
    $airlines = Flight::select('airline_id')
        ->whereBetween('flight_datetime', [$startDate, $endDate])
        // ->where('airline_id',49)
        ->whereNotNull('airline_id')
        ->distinct()
        ->pluck('airline_id');

    $h_airports = Airport::where('handling_airport', 1)
        ->orderBy('iata_code', 'ASC')
        ->pluck('id')
        ->toArray();
    if ($airlines->isNotEmpty()) {
        $records    = [];
        $custom_index     = 0;
        foreach ($airlines as  $airlineId) {

            $row    =   0;
            $col    =   1;
            foreach ($h_airports as $key => $h_airport) {
                $flights = Flight::select(
                        'id',
                        'airline_id',
                        'master_id',
                        'flight_day',
                        'flight_datetime',
                        'flight_info',
                        'scheduled_departure_time',
                        'scheduled_arrival_time',
                        'departure_airport_id',
                        'arrival_airport_id',
                        'aircraft_id',
                        'aircraft_type_id',
                        'created_at'
                    )
                    ->with('flightNumber')
                    ->where('airline_id', $airlineId)
                    ->where('status', 'Active')
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('flight_datetime', [$startDate, $endDate])
                              ->orWhereBetween('scheduled_arrival_time', [$startDate, $endDate]);
                    })
                    ->where(function ($query) use ($h_airport) {
                        $query->where('departure_airport_id', $h_airport)
                              ->orWhere('arrival_airport_id', $h_airport);
                    })
                    ->orderBy('scheduled_departure_time', 'ASC')
                    ->orderBy('flight_info', 'ASC')
                    ->get();
                $p          = [];
                if (isset($flights) && count($flights) > 0) {
                    // dd($flights);
                    $flightIds  =   $flights->pluck('master_id')->toArray();

                    foreach ($flights as $i => $flight) {
                                                 
                        if (array_key_exists($flight->id,$records)) {
                            continue;
                        }

                        ++$row;
                        $col            =   1;
                        $flight->row    =   $row;
                        $flight->col    =   $col;
                        $p                      =   $flight;
                        $records[$flight->id]   =   $flight;


                        for ($j = $i+1; $j < count($flights); $j++) {
                            if (!empty($p->flightNumber)) {
                                $paired     =   "";
                                if ($p->flightNumber->paired_id == null) {
                                    $paired  =   FlightNumber::where('paired_id',$p->flightNumber->id)->whereIn('id',$flightIds)->first();
                                } else {
                                    $paired =   FlightNumber::where('paired_id',$p->flightNumber->id)->whereIn('id',$flightIds)->first();
                                }

                                if ($paired != "") {
                                    $paired_flight = $flights->where('master_id',$paired->id)
                                        ->where('airline_id',$airlineId)
                                        ->where('scheduled_departure_time','>',$p->scheduled_arrival_time)
                                        ->first();
                                    if (
                                        !empty($paired_flight) 
                                        && !array_key_exists($paired_flight->id,$records)
                                    ) {
                                        $records[$paired_flight->id]            =   $paired_flight;
                                        $records[$paired_flight->id]->paired_id =   $p->id;
                                        
                                        $paired_flight->row                     =   $row;
                                        ++$col;
                                        $paired_flight->col                     =   $col;
                                        $p = $paired_flight;
                                    }
                                } elseif (
                                    $flights[$j]->scheduled_departure_time > $p->scheduled_arrival_time
                                    && !array_key_exists($flights[$j]->id,$records)
                                ) {
                                    $records[$flights[$j]->id]  =   $flights[$j];
                                    $records[$flights[$j]->id]->custom_index  =   $custom_index;

                                    $flights[$j]->row   =   $row;
                                    ++$col;
                                    $flights[$j]->col   =   $col;
                                    $p = $flights[$j];
                                }
                            }
                        }
                    }
                }

            } 

            /*$index_records  =   [];
            foreach ($records as $key => $record) {
                $index_records[]    =   $record;   
            }

            $row    =   1;
            $col    =   1;
            for ($i=0; $i < (count($index_records)-1); $i++) { 
                if (
                    $index_records[$i]->departure_airport_id == $index_records[$i+1]->arrival_airport_id &&
                    $index_records[$i]->arrival_airport_id == $index_records[$i+1]->departure_airport_id 
                   
                ) {
                    if($index_records[$i+1]->scheduled_departure_time > $index_records[$i]->scheduled_arrival_time)
                    {
                        $index_records[$i]->row   =   $row;
                        $index_records[$i+1]->row   =   $row;

                        $index_records[$i]->col   =   $col;
                        $col++;
                        $index_records[$i+1]->col   =   $col;
                    } else {
                        $row++;
                        $col    =   1;

                        $index_records[$i+1]->row   =   $row;
                        $index_records[$i+1]->col   =   $col;
                    }
                } else{
                    if($index_records[$i+1]->scheduled_departure_time > $index_records[$i]->scheduled_arrival_time)
                    {
                        $col++;
                        $index_records[$i+1]->row   =   $row;
                        $index_records[$i+1]->col   =   $col;
                    } else{
                        $row++;
                        $col = 1;

                    }
                }
            }*/
        }
        

        $r = "";
        $c = 1;
        foreach ($records as $key => $record) { 
            if ($record->row != $r) {
                $r = $record->row;
                echo "<br>";
                echo "<br>";

            }
            echo $c."=="."
                CUSTOM_ROW: ".$record->custom_index."
                ID: ".$record->id."
                =="." Airline:".$record->airline_id."
                =="." Master ID:".$record->master_id."
                == Flight: ".$record->flight_info."
                == SDT: ".$record->scheduled_departure_time."
                == SAT: ".$record->scheduled_arrival_time."
                == DA: ".$record->departure_airport_id."
                == AA: ".$record->arrival_airport_id." 
                == Row: ".$record->row."
                == Col: ".$record->col." 
                == Paired: ".$record->paired_id; echo "<br>";
            $c++; 
        } 
        // die();

        foreach ($records as $key => $flight) {
            $existFs = FlightSequences::where('flight_id',$flight['id'])->first();
            $flight_date = Carbon::parse($flight['scheduled_departure_time'])->format('Y-m-d');
            if (!empty($existFs)) {
                $existFs->update([
                    'paired_id'                     =>  $flight['paired_id']??null,
                    'airline_id'                    =>  $flight['airline_id'],
                    'flight_date'                   =>  $flight_date,
                    'flight_day'                    =>  $flight['flight_day'],
                    'flight_info'                   =>  $flight['flight_info'],
                    'scheduled_departure_time'      =>  $flight['scheduled_departure_time'],
                    'scheduled_arrival_time'        =>  $flight['scheduled_arrival_time'],
                    'arrival_airport_id'            =>  $flight['arrival_airport_id'],
                    'departure_airport_id'          =>  $flight['departure_airport_id'],
                    'aircraft_type_id'              =>  $flight['aircraft_type_id'],
                    'aircraft_id'                   =>  $flight['aircraft_id'],
                    'row'                           =>  $flight['row'],
                    'column'                        =>  $flight['col'],
                ]);
            } else {

                FlightSequences::create([
                    'flight_id'                     =>  $flight['id'],
                    'paired_id'                     =>  $flight['paired_id']??null,
                    'airline_id'                    =>  $flight['airline_id'],
                    'flight_date'                   =>  $flight_date,
                    'flight_day'                    =>  $flight['flight_day'],
                    'flight_info'                   =>  $flight['flight_info'],
                    'scheduled_departure_time'      =>  $flight['scheduled_departure_time'],
                    'scheduled_arrival_time'        =>  $flight['scheduled_arrival_time'],
                    'arrival_airport_id'            =>  $flight['arrival_airport_id'],
                    'departure_airport_id'          =>  $flight['departure_airport_id'],
                    'aircraft_type_id'              =>  $flight['aircraft_type_id'],
                    'aircraft_id'                   =>  $flight['aircraft_id'],
                    'row'                           =>  $flight['row'],
                    'column'                        =>  $flight['col'],
                ]);
            }
        }
        // spaces($startDate,$endDate);
    }
});

Route::get('pairing_flight_numbers',function(){
    pairingFlightNumbers();
    die("Done");

    /*$flight_numbers = FlightNumber::whereNull('departure_airport_id')->orWhereNull('arrival_airport_id')->get();
    foreach ($flight_numbers as $flight_number) {
        $flights = Flight::where('master_id', $flight_number->id)->get();
        foreach ($flights as $key => $flight) {
            FlightSequences::where('flight_id',$flight->id)->delete();
            $flight->delete();
        }
        $flight_number->delete();
    }
    die();*/
    
    /*$flight_numbers = FlightNumber::whereNull('flight_number')->get();
    foreach ($flight_numbers as $flight_number) {
        $fn = preg_replace('/[^0-9]/', '', $flight_number->flight_info);
        $flight_number->update(['flight_number',$fn]);
    }*/

    $h_airports = Airport::where('handling_airport', 1)
                ->orderBy('iata_code', 'ASC')
                ->pluck('id')
                ->toArray();

    $airlines = FlightNumber::select('airline_id')
                ->whereNotNull('airline_id')
                ->distinct()
                ->pluck('airline_id');

    if ($airlines->isNotEmpty()) {
        $c = 1;
        foreach ($airlines as  $airlineId) {
            foreach ($h_airports as $key => $h_airport) {
                $flight_numbers = FlightNumber::where('airline_id',$airlineId)
                    ->where(function ($query) use ($h_airport) {
                        $query->where('departure_airport_id', $h_airport)
                              ->orWhere('arrival_airport_id', $h_airport);
                    })
                    ->orderByRaw('CAST(SUBSTRING(flight_info, 3) AS UNSIGNED)')
                    ->get();

                $records    =   [];
                if ($flight_numbers->isNotEmpty()) {
                    foreach ($flight_numbers as $key => $flight_number) {
                        if (array_key_exists($flight_number->id,$records)) {
                            continue;
                        }

                        $ptr                            =   $flight_number;
                        $records[$flight_number->id]    =   $flight_number;

                        for ($k = $key+1; $k < count($flight_numbers); $k++) {
                            if (
                                $ptr->arrival_airport_id === $flight_numbers[$k]->departure_airport_id
                                && $ptr->departure_airport_id === $flight_numbers[$k]->arrival_airport_id
                                && !array_key_exists($flight_numbers[$k]->id,$records)
                            ) {
                                // $records[$flight_numbers[$k]->id]->paired_id = null;
                                $flight_numbers[$k]->paired_id   =   $ptr->id;
                            }

                            $ptr = $flight_numbers[$k];
                        }
                    }

                    
                    foreach ($records as $key => $record) {
                        FlightNumber::where('id',$record->id)->update([
                            'paired_id' =>  $record->paired_id??null
                        ]);
                        // echo $c.
                        // "===".$record->id.
                        // "===".$record->flight_info.
                        // "==Paired:".$record->paired_id.
                        // "==".$record->departure_airport_id.
                        // "==".$record->arrival_airport_id;
                        // echo "<br>";
                        // $c++;
                    }

                }
            }
        }
    }

});

Route::get('flight-sequences-show',function(){
    $flights    =   App\Models\Admin\Flight::select(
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

    $n      =   count($flights);
    $row    =   1;

    $records    =   [];

    for ($i = 0; $i < $n - 1; $i++) {

        $flights[$i]->id;

        if (array_key_exists($flights[$i]->id,$records))
        {
            continue;
        } else {
            $records[$flights[$i]->id] = $flights[$i];
             $records[$flights[$i]->id];
        }

        for ($j = $i+1; $j < $n; $j++) {

            if (
                $flights[$i]->arrival_airport_id == $flights[$j]->departure_airport_id
                && $flights[$j]->scheduled_departure_time > $flights[$i]->scheduled_arrival_time
                && $flights[$i]->departure_airport_id == $flights[$j]->arrival_airport_id
            )
            {
                $records[$flights[$j]->id]  =   $flights[$j];
                $records[$flights[$j]->id]->paired_id = $flights[$i]->id;
                $records[$flights[$i]->id]->paired_id = 'null';
                break;
            }
        }
    }
    return $records;
    return view('flight-sequences',['records' => $records]);

});

Route::get('flight_sequences_set_cols_rows',function(){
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
                    'row' =>null,
                    'column'=>null
                ],
            ];
        }
    }

    foreach($groupedFlights as $key=>$item){
        if ($item['main_flight']['row'] === 1 && $item['main_flight']['column'] === null ) {

            foreach($groupedFlights as $sub){

                if($item['main_flight']['row'] == $sub['paired_flight']['row']){

                    $item['main_flight']['column'] =  $sub['paired_flight']['column'] + 1;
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

Route::get('set-flight-numbers',function(){
    $flights = Flight::whereNotNull('temp_flight_schedule_id')->get();

    foreach ($flights as $key => $flight) {
        $date = Carbon::parse($flight->scheduled_departure_time);
        $flight_day    =   $date->day;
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
            'flight_info'           =>  $flight_info,
            'airline_id'            =>  $flight->airline_id,
            'departure_airport_id'  =>  $flight->departure_airport_id,
            'arrival_airport_id'    =>  $flight->arrival_airport_id,
        ])->first();

        if (empty($flight_number)) {
            $parts = explode(" ", $flight_info, 2);
            $fn = "";
            if (isset($parts) && count($parts) == 2) {
                $fn = $parts[1]??null;
            } else {
                $fn = $parts[0]??null;
            }

            $flight_number = FlightNumber::create([
                'flight_number'         =>  $fn,
                'flight_info'           =>  $flight_info,
                'airline_id'            =>  $flight->airline_id,
                'departure_airport_id'  =>  $flight->departure_airport_id,
                'arrival_airport_id'    =>  $flight->arrival_airport_id,
            ]);
        }

        if (!empty($flight_number)) {
            $flight->update([
                'flight_number_id'  =>  $flight_number->id,
            ]);
        }
    }
});

Route::get("spaces",function(){
    $date   =   "2024-05-26";
    $airlines = FlightSequences::select('airline_id')
                ->whereDate('flight_date', '=', $date)
                ->distinct()
                ->pluck('airline_id');

    $h_airports = Airport::where('handling_airport',1)->orderBy('iata_code','ASC')->pluck('id')->toArray();

    if (isset($airlines) && count($airlines) > 0) {
        $records    = [];
        foreach ($airlines as  $airlineId) {
            $row    =   0;
            $col    =   1;
            
            $flights    =   FlightSequences::where('airline_id' , $airlineId)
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
            $n          =   count($flights);
            if (isset($flights) && $n > 0) {
                $p          =   [];
                foreach ($flights as $i => $flight) {
                    if (array_key_exists($flight->id,$records)) {
                        continue;
                    }

                    ++$row;
                    $col    =   1;

                    $flight->row    =   $row;
                    $flight->col    =   $col;
                    $p              =   $flight;
                    $records[$flight->id]  = $flight;
                    for ($j = $i+1; $j < $n; $j++) {
                        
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
                echo $c."-------".$row2->id."===".$row2->flight_info."===".$row."===".$col;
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
        ->where('airline_id',49)
        ->distinct()
        ->pluck('airline_id');
    if (isset($airlines) && count($airlines) > 0) {
        foreach ($airlines as $key => $airlineId) {
            $totalRows = FlightSequences::where('airline_id', $airlineId)
                ->whereDate('flight_date', '=', $date)
                ->distinct('row')
                ->count('row');
            for ($i=1; $i <= $totalRows ; $i++) {
                $row1 = FlightSequences::where('airline_id', $airlineId)
                    ->whereDate('flight_date', '=', $date)
                    ->where('row',$i)
                    ->orderBy('column','desc')
                    ->first();
                dd($row1);
                if (!empty($row1)) {
                    $col    =   $row1->column;
                    $row    =   $row1->row;
                    for ($j = $i+1; $j <= $totalRows; $j++) {
                        $row2 = FlightSequences::where('airline_id', $airlineId)
                            ->whereDate('flight_date', '=', $date)
                            ->where('row',$j)
                            ->orderBy('column','ASC')
                            ->first();

                        if (
                            !empty($row2)
                            && ($row2->scheduled_departure_time > $row1->scheduled_arrival_time
                            && $row2->departure_airport_id === $row1->arrival_airport_id)
                        ) {

                            ++$col;
                            $row2->update([
                                'row'       =>  $row,
                                'column'    =>  $col,
                            ]);

                            $row1 = $row2;
                            $paired_flight = FlightSequences::where('airline_id', $airlineId)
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
// test


Route::get('/mvt-testing', function() {
    $message = \App\Models\Admin\IMAPMsgs::where('id','125')->first();
    $raw_msg    = $message->message ?? null;
    $parsed = (new \App\libraries\MVTMessageParser($raw_msg))->parse();
    MVTHandler($parsed, $message, $raw_msg);
});



Route::get('/ldm-testing-uk', function() {
    $message = \App\Models\Admin\IMAPMsgs::where('id','16')->first();
    $raw_msg    = $message->message ?? null;
    $parsed = (new \App\libraries\LDMMessageParser($raw_msg))->parse();
    dd($parsed);
    LDMHandler($parsed, $message, $raw_msg);
});




Route::get('/radar', function() {

        // dd($flight);
        $flight = "bt243";
        $my_date = 24;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $dateParameter = Carbon::create($currentYear, $currentMonth, $my_date)->format('Y-m-d');
    try {
        $client = new Client();
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1 Safari/605.1.15'
        ];
        $randomUserAgent    = $userAgents[array_rand($userAgents)];
        $headers            = ['headers' => ['User-Agent' => $randomUserAgent]];
        $client_response    = $client->get("https://www.flightradar24.com/data/flights/".$flight."/".$my_date,$headers);
        $htmlContent        = $client_response->getBody()->getContents();

        $crawler            = new Crawler($htmlContent);
        $table              = $crawler->filter('#tbl-datatable');
        $data = [];
        if ($table->count() > 0) {


            $table->filter('tr')->each(function (Crawler $tr, $i) use (&$data) {
                if ($tr->filter('td')->count() > 0) {
                    $rowData = $tr->filter('td')->each(function (Crawler $td, $j) {
                        return trim($td->text());
                    });
                    if ($rowData[2] !== "" &&  $rowData[2] !== " " && $rowData[2] != null && $rowData[2] !== "\u{A0}") {
                        $data[] = [
                            'date' => $rowData[2] ?? '-',
                            'from' => $rowData[3] ?? '-',
                            'to' => $rowData[4] ?? '-',
                            'aircraft' => $rowData[5] ?? '',//aircraft_type
                            'aircraft_reg' => $rowData[5] ?? '',//aircraft
                            'std' => str_replace('—', '', ($rowData[7] ?? null)),
                            'abn' => str_replace('—', '', ($rowData[8] ?? null)), // atd
                            'sta' => str_replace('—', '', ($rowData[9] ?? null)),
                            'tdn' => str_replace('—', '', ($rowData[11] ?? null)), // ata
                        ];
                    }
                }
            });
        }

        $data       = collect($data);

        if($data->isNotEmpty()) {
            $pattern    = '/\((.*?)\)/';
            $data       = $data->filter(function ($item) use ($pattern,$dateParameter) {

                $item['date'] = Carbon::parse($item['date'])->format('Y-m-d');

                if($item['date'] == $dateParameter){
                    preg_match($pattern, $item['from'], $matches) ? $item['from'] = $matches[1] : $item['from'] = $item['from'];
                    preg_match($pattern, $item['to'], $matches) ? $item['to'] = $matches[1] : $item['to'] = $item['to'];
                    $item['aircraft'] = trim(preg_replace('/\((.*?)\)/', '', $item['aircraft']));
                    preg_match($pattern, $item['aircraft_reg'], $matches) ? $item['aircraft_reg'] = $matches[1] : $item['aircraft_reg'] = $item['aircraft_reg'];


                    if(is_numeric($item['aircraft_reg'])) {
                        $item['aircraft_reg'] = "";
                    }

                    $new_tdn = "";
                    if (stripos($item['tdn'], 'Estimated departure') !== false) {
                        $new_tdn = '';
                    }else if (stripos($item['tdn'], 'Estimated') !== false) {
                        $new_tdn = '';
                    }else if (stripos($item['tdn'], 'Scheduled') !== false) {
                        $new_tdn = '';
                    } else {
                        $new_tdn = preg_replace('/\s*(Landed|Delayed)\s*/i', '', $item['tdn']);
                    }
                    $item['tdn'] = $new_tdn;
                    return $item;
                }
                return false;
            })->values()->all();

            $flight_date = Carbon::parse($data[0]['date'])->format('Y-m-d');
            $std = $flight_date . ' ' . $data[0]['std'];
            $sta = $flight_date . ' ' . $data[0]['sta'];
            $flight_datetime = $flight_date;
            $iata = substr($flight, 0, 2);
            $flight_info = strtoupper(substr($flight, 0, 2)) . ' ' . substr($flight, 2);
            $airline = Airline::where('iata',$iata)->first();
            $is_exist = Flight::where("flight_info",$flight_info)->where('flight_day',$my_date)->count();
            if($is_exist  > 0) {
                Log::info('Flight Already Created in System');
            }else{

                Flight::create([
                    'std' => $std,
                    'sta' => $sta,
                    'flight_datetime' => $flight_datetime,
                    'flight_info' => $flight_info,
                    'airline_id' => $airline->id,
                    'flight_day' => $my_date,
                ]);
                flightSequenceStore($flight_datetime);
                Log::info('Flight Create',[$std,$sta,$flight_datetime]);
            }
        }
    } catch (Exception $e) {

        Log::error('Error occurred in getFlightData function : ' . $e->getMessage());
    }
});




Route::get('test_flight',function(){

    $flight = Flight::where(function($query) {
        $query->whereNotNull('scheduled_arrival_time')
        ->whereNotNull('scheduled_departure_time')
        ->whereNotNull('etd')
        ->whereNull('eta');

    })
    ->first();

        if(isset($flight)){
        $std = Carbon::parse($flight->scheduled_departure_time);
        $sta = Carbon::parse($flight->scheduled_arrival_time);
        $etd = Carbon::parse($flight->etd);
        $hours_diff = $std->diffInHours($sta);
        $minutes_diff = $hours_diff * 60;
        $eta = $etd->copy()->addMinutes($minutes_diff);
        $flight->eta = $eta;
        $flight->save();
        Log::info('ETA add for flight# '.$flight->id);
        }
});
