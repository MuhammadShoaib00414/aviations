<?php

use App\Http\Controllers\Admin\TurnAroundController;
use App\Http\Controllers\Api\FlightWatchController;
use App\Http\Controllers\Api\OptimizedFlightWatchController;
use App\Http\Controllers\Api\StaffWatchController;
use App\Http\Controllers\Api\ScrapperController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\FlightPositionController;
use App\Http\Controllers\AircraftCargoPositionController;

//For APIs
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FlightCommController;
use App\Http\Controllers\Api\V1\LeaveController;
use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\MyRosterController;
//

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/sync-aircraft-data', [FlightPositionController::class, 'syncFromRemote']);

Route::get('/sync-flight-position', [FlightPositionController::class, 'syncFlightPosition']);



Route::get('/sync-flight-data', [FlightPositionController::class, 'syncFlightPositionData']);

// Aircraft Demo API endpoints
Route::get('/flight-data', [AircraftCargoPositionController::class, 'getFlightData']);
Route::post('/reprocess-cpm', [AircraftCargoPositionController::class, 'reprocessCpmMessage']);


Route::middleware('guest')->prefix('v1')->as('api.')->group(function () {
    Route::post('pull-airline-master-data', [\App\Http\Controllers\AirlineController::class, 'pullAirlineMasterData']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware(['auth:sanctum', 'verified'])->prefix('v1')->as('api.')->group(function () {
   Route::post('logout',        [AuthController::class, 'logout']);

    Route::prefix('attendance')->group(function () {
        Route::post('check-location', [AttendanceController::class, 'checkLocation']);
        Route::post('track-attendance', [AttendanceController::class, 'trackAttendance']);
        Route::post('time-in', [AttendanceController::class, 'timeIn']);
        Route::post('time-out', [AttendanceController::class, 'timeOut']);

    });

   Route::prefix('flight-comm')->group(function () {

      Route::post('upload-logo', [FlightCommController::class, 'uploadLogo']);
      Route::post('all-flights', [FlightCommController::class, 'allFlights']);
      Route::post('get-flight-details', [FlightCommController::class, 'flightDetails']);
      Route::post('get-chat', [FlightCommController::class, 'getChat']);
      Route::post('mark-favourite', [FlightCommController::class, 'markFavourite']);
      Route::post('send-trc', [FlightCommController::class, 'sendTrc']);
      Route::post('fetch-staff', [FlightCommController::class, 'fetchStaff']);
      Route::post('send-ckin', [FlightCommController::class, 'sendCkin']);
      Route::post('ssr-option-get', [FlightCommController::class, 'getSSROption']);
      Route::post('ssr-send', [FlightCommController::class, 'sendSSR']);
      Route::post('send-message', [FlightCommController::class, 'sendMessage']);
      Route::post('fetch-pts-options', [FlightCommController::class, 'fetchPTSOptions']);
      Route::post('pts-send', [FlightCommController::class, 'sendPTS']);
      Route::post('arr-send', [FlightCommController::class, 'sendArr']);
      Route::post('all-flight-numbers', [FlightCommController::class, 'allFlightNumbers']);
      Route::post('dsr-send', [FlightCommController::class, 'sendDSR']);
      Route::post('fetch-fhr-fields', [FlightCommController::class, 'fetchFHRFields']);
      Route::post('fhr-send', [FlightCommController::class, 'sendFhr']);
      Route::post('get-staff-data', [FlightCommController::class, 'getStaffData']);
      Route::post('staff-send', [FlightCommController::class, 'sendStaffData']);
      Route::post('get-aircraft-type', [FlightCommController::class, 'aircraftType']);
      Route::post('get-aircraft-reg', [FlightCommController::class, 'aircraftRegistration']);
      Route::post('get-flight-no', [FlightCommController::class, 'flightNumber']);
      Route::post('get-airlines', [FlightCommController::class, 'airlines']);
      Route::post('get-airline-flight-number', [FlightCommController::class, 'getFlightNoThroughAirlin']);
      Route::post('get-airports', [FlightCommController::class, 'airports']);
      Route::post('occ-send', [FlightCommController::class, 'sendOCC']);
      Route::post('get-all-users', [FlightCommController::class, 'getAllUsers']);
       Route::post('pts-all-flights', [FlightCommController::class, 'allPTSFlights']);

   });

    Route::prefix('leave')->group(function () {
        Route::post('get-leave-types', [LeaveController::class, 'getLeaveTypes']);
        Route::post('calculate-totalDays', [LeaveController::class, 'calculateLeaveTotalDays']);
        Route::post('request-leave', [LeaveController::class, 'requestLeave']);

    });

    Route::prefix('my-roster')->group(function () {
        Route::post('services',       [MyRosterController::class, 'services']);
        Route::post('today-roster',   [MyRosterController::class, 'todayRoster']);
        Route::post('mark-duty',      [MyRosterController::class, 'markDuty']);
        Route::post('add-break-time', [MyRosterController::class, 'storeBreakTime']);
        Route::post('monthly-roster', [MyRosterController::class, 'monthlyRoster']);
        Route::post('custom-range',   [MyRosterController::class, 'customRange']);
        Route::post('get-break-time', [MyRosterController::class, 'getBreakTime']);

    });
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/flight-watch/airline-filter-changer', [FlightWatchController::class, 'airlineFilterChange'])->name('flight-watch.airlineFilterChange');

Route::get('/staff-watch/add-new-employe-form-popup', [StaffWatchController::class, 'addNewEmployeFormPopup'])->name('addNewEmployeFormPopup');
Route::get('/staff-watch/add-new-employe-data', [StaffWatchController::class, 'addNewEmployeData'])->name('addNewEmployeData');
Route::get('/staff-watch/get-airline-details', [StaffWatchController::class, 'getAirlineDetails'])->name('getAirlineDetails');
Route::get('/staff-watch/get-employee-shift', [StaffWatchController::class, 'getEmployeeShift'])->name('getEmployeeShift');
Route::get('/staff-watch/view-flight-details', [StaffWatchController::class, 'viewFlightDetails'])->name('viewFlightDetails');
Route::get('/staff-watch/view-flight-staff-details', [StaffWatchController::class, 'viewFlightStaffDetails'])->name('viewFlightStaffDetails');
Route::get('/staff-watch/add-new-form-popup', [StaffWatchController::class, 'addNewFormPopup']);//->name('addNewFormPopup');
Route::get('/staff-watch/ajax-get-range', [StaffWatchController::class, 'getTimelineData']);
Route::get('/staff-watch/ajax-sequence-flag', [FlightWatchController::class, 'ajaxSequenceFlag'])->name('ajaxSequenceFlag');
Route::get('staff-watch/change-shift', [StaffWatchController::class, 'showChangeShiftModalStaffWatch']);
Route::post('staff-watch/update-shift', [StaffWatchController::class, 'updateShiftStaffWatch']);


// Route::get('/staff-watch/ajax-load-timelines', [FlightWatchController::class, 'ajaxSequenceFlag'])->name('ajaxSequenceFlag');
Route::get('/staff-sequence/staff-planning-form-popup', [StaffWatchController::class, 'StaffPlanningFormPopup']);//->name('addNewFormPopup');
Route::get('/staff-sequence/add-terminal', [StaffWatchController::class, 'addTerminalGap'])->name('addtravel');
Route::get('/staff-sequence/remove-break', [StaffWatchController::class, 'removebreak'])->name('removebreak');
Route::get('/staff-sequence/add-break', [StaffWatchController::class, 'addbreak'])->name('addbreak');
Route::get('/staff-sequence/ajax-get-range', [StaffWatchController::class, 'getSequenceTimelineData']);
Route::get('/staff-sequence/create-staff-sequence', [StaffWatchController::class, 'createStaffSequenceTimelineData']);
Route::get('/staff-sequence/add-row', [StaffWatchController::class, 'addRow'])->name('addRow');
Route::POST('/staff-sequence/add-row-update', [StaffWatchController::class, 'addRowUpdate'])->name('addRowUpdate');
Route::get('/staff-sequence/delete-row', [StaffWatchController::class, 'deleteRow'])->name('deleteRow');
Route::get('/staff-sequence/swap-row', [StaffWatchController::class, 'swapRow'])->name('swapRow');
Route::post('/staff-sequence/swap-row-update', [StaffWatchController::class, 'swapRowUpdate'])->name('swapRowUpdate');
Route::get('/staff-sequence/sla-details', [StaffWatchController::class, 'slaDetails'])->name('slaDetails');
Route::get('/staff-sequence/change-row', [StaffWatchController::class, 'changeRow'])->name('changeRow');
Route::post('/staff-sequence/change-row-update', [StaffWatchController::class, 'changeRowUpdate'])->name('changeRowUpdate');
Route::post('/staff-sequence-draff', [StaffWatchController::class, 'staffSequenceDraff'])->name('staffSequenceDraff');
Route::post('/staff-sequence-auto-assign', [StaffWatchController::class, 'staffSequenceAutoAssign'])->name('staffSequenceAutoAssign');
Route::post('/staff-sequence-get-emp-details', [StaffWatchController::class, 'GetEmpDetails'])->name('EmpDetails');
Route::post('/staff-sequence-auto-generate', [StaffWatchController::class, 'staffSequenceAutoGenerate'])->name('staffSequenceAutoGenerate');
Route::post('/staff-sequence-auto-employee', [StaffWatchController::class, 'assigningToEmployee'])->name('staffSequenceAutoEmployee');
Route::post('/assign-employeeLineDrag', [StaffWatchController::class, 'employeeLineDrag'])->name('employeeLineDrag');
Route::post('/assign-sequenceServiceDrag', [StaffWatchController::class, 'sequenceServiceDrag'])->name('sequenceServiceDrag');
Route::post('/remove-staffRemoveSla', [StaffWatchController::class,'staffRemoveSla'])->name('staffRemoveSla');
Route::post('/assign-sequenceServiceDrag-line', [StaffWatchController::class, 'sequenceServiceDragLine'])->name('sequenceServiceDragLine');
Route::post('/sequence-service-multi-assign', [StaffWatchController::class, 'sequenceServiceMultiAssign'])->name('sequenceServiceMultiAssign');
Route::get('/staff-sequence-get-employee-row-data', [StaffWatchController::class, 'getEmployeeRowData']);
Route::get('/staff-sequence-get-unassigned-employee-row-data', [StaffWatchController::class, 'getUnassignedEmployeeRowData']);
Route::post('/check-staff-sequence', [StaffWatchController::class, 'checkStaffRoster']);
Route::post('/add-duplicate-sla', [StaffWatchController::class, 'addDuplicateSLA']);
Route::post('/remove-sla', [StaffWatchController::class, 'removeSLA']);
Route::get('/view-staff-details', [StaffWatchController::class, 'viewPlanningStaffDetails'])->name('viewPlanningStaffDetails');
Route::get('/get-planning-employee-shift', [StaffWatchController::class, 'getPlanningEmployeeShift'])->name('getPlanningEmployeeShift');
Route::post('/employee-day-off', [StaffWatchController::class, 'manageEmployeeDayOff']);
Route::get('staff-sequence/change-shift', [StaffWatchController::class, 'showChangeShiftModal']);
Route::post('staff-sequence/update-shift', [StaffWatchController::class, 'updateShift']);


Route::post('/sequence-service-multi-assign-line', [StaffWatchController::class, 'sequenceServiceMultiAssignLine'])->name('sequenceServiceMultiAssignLine');
Route::get('/flight-watch/ajax-get-range', [FlightWatchController::class, 'getTimelineData']);
Route::get('/flight-watch/get-flight-messages', [FlightWatchController::class, 'getFlightMessagesByDate'])->name('get_flight_message_by_date');

Route::get('/flight-watch/add-new-form-popup', [FlightWatchController::class, 'addNewFormPopup'])->name('addNewFormPopup');
Route::get('/flight-watch/add-new-flight-selectors', [FlightWatchController::class, 'addNewFlightSelectors'])->name('addNewFlightSelectors');


Route::post('/flight-watch/flight-aware-job', [FlightWatchController::class, 'flightAwareJob'])->name('flightAwareJob');
Route::post('/flight-watch/flight-rad-job', [FlightWatchController::class, 'flightRadarJob'])->name('flightRadarJob');
Route::post('/flight-watch/flight-data-api-responses', [FlightWatchController::class, 'flightDataApiResponses'])->name('flightDataApiResponses');
Route::post('/flight-watch/ajax-get-flight', [FlightWatchController::class, 'getFlightMessages']);
Route::any('/flight-watch/ajax-get-popup', [FlightWatchController::class, 'getFlightPopup']);
Route::get('/flight-watch/optimized-popup', [FlightWatchController::class, 'getOptimizedFlightPopup']);
Route::post('/flight-watch/clear-popup-cache', [FlightWatchController::class, 'clearFlightPopupCache']);
Route::any('/flight-watch/flight-detail', [FlightWatchController::class, 'flightDetail']);

Route::any('/flight-watch/ajax-get-flights', [FlightWatchController::class, 'getFlights']);

Route::get('/flight-watch/optimized-flights', [FlightWatchController::class, 'getOptimizedFlights']);
Route::post('/flight-watch/clear-cache', [FlightWatchController::class, 'clearCache']);
Route::get('/flight-watch/performance-stats', [FlightWatchController::class, 'getPerformanceStats']);
Route::get('/flight-watch/endpoint-stats', [FlightWatchController::class, 'getEndpointStats']);

Route::any('/flight-watch/flight-message-detail', [FlightWatchController::class, 'flightMessageDetail'])->name('flight-watch.flightMessageDetail');

Route::any('/flight-watch/ajax-get-flight-info', [FlightWatchController::class, 'getFlightInfo']);
Route::get('/flight-watch/optimized-flight-info', [FlightWatchController::class, 'getOptimizedFlightInfo']);
Route::post('/flight-watch/clear-flight-info-cache', [FlightWatchController::class, 'clearFlightInfoCache']);
Route::get('/flight-watch/lazy-tab-content', [FlightWatchController::class, 'getLazyTabContent']);
Route::post('/flight-watch/add_airline', [FlightWatchController::class, 'add_airline'])->name('add_airline');

Route::any('/flight-watch/fi_add_aircraft_type_form', [FlightWatchController::class, 'fi_add_aircraft_type_form'])->name('fi_add_aircraft_type_form');
Route::post('/flight-watch/add_aircraft_type', [FlightWatchController::class, 'add_aircraft_type'])->name('add_aircraft_type');

Route::post('/flight-watch/add_aircraft_reg', [FlightWatchController::class, 'add_aircraft_reg'])->name('add_aircraft_reg');

Route::any('/flight-watch/fi_add_flight_no_form', [FlightWatchController::class, 'fi_add_flight_no_form'])->name('fi_add_flight_no_form');
Route::post('/flight-watch/add_flight_no', [FlightWatchController::class, 'add_flight_no'])->name('add_flight_no');
Route::post('/flight-watch/update_flight', [FlightWatchController::class, 'update_flight'])->name('update_flight');
Route::post('/flight-watch/update_flight_note', [FlightWatchController::class, 'update_flight_note'])->name('flight-watch.update_flight_note');
Route::post('/flight-watch/cancel_flight', [FlightWatchController::class, 'cancel_flight'])->name('flight-watch.cancel_flight');
Route::post('/flight-watch/cancel_multiple_flights', [FlightWatchController::class, 'cancel_multiple_flights'])->name('flight-watch.cancel_multiple_flights');
Route::post('/flight-watch/remove_flight', [FlightWatchController::class, 'remove_flight'])->name('flight-watch.remove_flight');
Route::post('/flight-watch/remove_multiple_flights', [FlightWatchController::class, 'remove_multiple_flights'])->name('flight-watch.remove_multiple_flights');
Route::post('/flight-watch/restore_flight', [FlightWatchController::class, 'restore_flight'])->name('flight-watch.restore_flight');
Route::post('/flight-watch/restore_multiple_flights', [FlightWatchController::class, 'restore_multiple_flights'])->name('flight-watch.restore_multiple_flights');
Route::post('/flight-watch/get-mvt', [FlightWatchController::class, 'getMvt']);
Route::post('/flight-watch/get-tab-msg', [FlightWatchController::class, 'getTabMessage']);

Route::post('/flight-watch/fi-load-staff', [FlightWatchController::class, 'loadFIStaff'])->name('loadFIStaff');
Route::post('/flight-watch/update_flight_staff_list', [FlightWatchController::class, 'update_flight_staff_list'])->name('update_flight_staff_list');


Route::get('/flight-watch/ajax-get-flight/{id}', function () {
   return  '';
});

Route::post('/flight-watch/add-flight', [FlightWatchController::class, 'addFlight'])->name('flight-watch.addFlight');

Route::post('/flight-watch/add-flight-from-popup', [FlightWatchController::class, 'addFlightFromPopup'])->name('flight-watch.addFlightFromPopup');

Route::post('/flight-watch/manual-schedule-submit', [FlightWatchController::class, 'manualScheduleSubmit'])->name('flight-watch.manualScheduleSubmit');

Route::post('/flight-watch/flight-exist', [FlightWatchController::class, 'flightExist'])->name('flight-watch.flightExist');

Route::post('/flight-watch/merge-flight-popup-form', [FlightWatchController::class, 'mergeFlightPopupForm'])->name('flight-watch.mergeFlightPopupForm');
Route::get('/flight-watch/merge-flight-messages', [FlightWatchController::class, 'mergeFlightMessages'])->name('flight-watch.mergeFlightMessages');
Route::get('/flight-watch/merge-flight-checked-messages', [FlightWatchController::class, 'mergeFlightCheckedMessages'])->name('flight-watch.mergeFlightCheckedMessages');
Route::post('/flight-watch/merge-flight-submit', [FlightWatchController::class, 'mergeFlightSubmit'])->name('flight-watch.mergeFlightSubmit');

Route::get('/flight-watch/paired-flight-popup', [FlightWatchController::class, 'pairedFlightPopup'])->name('flight-watch.pairedFlightPopup');
Route::post('/flight-watch/paired-flight-submit', [FlightWatchController::class, 'pairedFlightSubmit'])->name('flight-watch.pairedFlightSubmit');
Route::post('/flight-watch/un-paired-flight-submit', [FlightWatchController::class, 'unPairedFlightSubmit'])->name('flight-watch.unPairedFlightSubmit');


Route::post('/flight-watch/edit-flight-popup-form', [FlightWatchController::class, 'editFlightPopupForm'])->name('flight-watch.editFlightPopupForm');
Route::post('/flight-watch/update-flight-popup-form', [FlightWatchController::class, 'updateFlightPopupForm'])->name('flight-watch.updateFlightPopupForm');
Route::get('/send-notification', [StaffWatchController::class, 'send']);
Route::get('/flight-watch/get-airline-flights', [FlightWatchController::class, 'getAirlineFlights'])->name('flight-watch.getAirlineFlights');
Route::get('/flight-watch/get-airline-aircraft-type', [FlightWatchController::class, 'getAirlineAircraftType'])->name('flight-watch.getAirlineAircraftType');
Route::get('/flight-watch/get-airline-aircraft', [FlightWatchController::class, 'getAirlineAircraft'])->name('flight-watch.getAirlineAircraft');

Route::get('/flight-watch/cancel-flight-popup-form', [FlightWatchController::class, 'cancelFlightPopupForm'])->name('flight-watch.cancelFlightPopupForm');
Route::post('/flight-watch/cancel-flight-popup-form-submit', [FlightWatchController::class, 'cancelFlightPopupFormSubmit'])->name('flight-watch.cancelFlightPopupFormSubmit');


Route::get('/flight-watch/remove-flight-popup-form', [FlightWatchController::class, 'removeFlightPopupForm'])->name('flight-watch.removeFlightPopupForm');
Route::post('/flight-watch/remove-flight-popup-form-submit', [FlightWatchController::class, 'removeFlightPopupFormSubmit'])->name('flight-watch.removeFlightPopupFormSubmit');


Route::post('/manual-entry', [FlightWatchController::class, 'manual_entry'])->name('manual_entry');
Route::post('/flight-watch/create-div', [FlightWatchController::class, 'update_diversion'])->name('update_diversion');
Route::post('/flight-watch/auto-schedule', [FlightWatchController::class, 'autoSchedule'])->name('flight-watch.autoSchedule');
/*
 * ======================
 * Turn Around Controller
 * ======================
 * */
Route::get('/turn-around/ajax-get-range', [TurnAroundController::class, 'getTurnAroundData']);

Route::get('/get-positions-hierarchy', [OrganizationController::class, 'getPositionsHierarchy']);


/***************************
Flight update scrapper apis
***************************/
Route::middleware('guest')->prefix('v1')->as('api.')->group(function () {
   Route::post('/scrapper/get-flight', [ScrapperController::class, 'getFlight']);
   Route::post('/scrapper/3-hours-get-flight', [ScrapperController::class, 'getFlight3Hours']);
   Route::post('/scrapper/1-hour-get-flight', [ScrapperController::class, 'getFlight1Hour']);
   Route::post('/scrapper/7-days-creation-get-flight', [ScrapperController::class, 'getFlight7DaysCreation']);
   Route::post('/scrapper/7-days-creation-flights', [ScrapperController::class, 'flightCreation7Days']);
   Route::post('/scrapper/update-flight', [ScrapperController::class, 'updateFlight']);
});

/***************************
Flight update scrapper apis
***************************/
