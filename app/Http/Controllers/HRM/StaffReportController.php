<?php

namespace App\Http\Controllers\HRM;

use App\Http\Controllers\Controller;
use App\Models\Admin\AirlineSlaService;
use App\Models\Admin\Flight;
use App\Models\Admin\LicenseApproval;
use App\Models\HRM\AttachLicense;
use App\Models\HRM\Employee;
use App\Models\HRM\License;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;

use App\Models\HRM\Roster;
use App\Models\HRM\RosterServiceClient;
use Illuminate\Http\Request;


class StaffReportController extends Controller
{
    public function index()
    {
        $hrm_employees = Employee::with(['position', 'department', 'user.airport'])->get();

        $license_approvals = LicenseApproval::all();

        // Show Airports
        $airports = Airport::where('handling_airport', 1)->get();

        // Show Airlines
        $airlines = Airline::all();

        // Show Sla Service
        $sla_services = AirlineSlaService::all();



        return view('pages.apps.hr-module.Staff-Report.Staff-Reports',
            compact('hrm_employees', 'license_approvals','airports',
            'airlines','sla_services'));
    }
    public function updateLicenseDate(Request $request)
    {

        $formattedDate = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date)->format('Y-m-d');

        $request->validate([
            'license_id' => 'required|integer',
            'employee_id' => 'required|integer',
            'field' => 'required|string|in:doi,dex',
             'date' => 'required|date_format:Y-m-d'
        ]);

        $license = AttachLicense::where('license_id', $request->license_id)
            ->where('employee_id', $request->employee_id)
            ->first();

        if (!$license) {
            $license = new AttachLicense();
            $license->license_id = $request->license_id;
            $license->employee_id = $request->employee_id;
            $license->status = 'Pending';
        }

        $license->{$request->field} = $formattedDate;
        if (is_null($license->status)) {
            $license->status = 'Pending';
        }
        $license->save();

        return response()->json(['success' => true]);
    }

    // Roster Hours Report
    public function getRosterHoursReport(Request $request)
    {
        // Fetch data from RosterServiceClient, Roster, and related tables
        $rosters = RosterServiceClient::with([ 'roster.airport', 'rosterService', 'employee'])
            ->whereHas('roster', function($query) use ($request) {
                if ($request->airline_id) {
                    // Check if the airline_id JSON field contains the requested airline_id
                    $query->whereJsonContains('airline_id', $request->airline_id);
                }
                if ($request->airport_id) {
                    $query->where('airport_id', $request->airport_id);
                }
            })
            ->whereHas('rosterService', function($query) use ($request) {
                if ($request->sla_service_id) {
                    $query->where('service_id', $request->sla_service_id);
                }
            })
            ->get();

        // Prepare the data to send as a response
        $data = $rosters->map(function ($roster) {

               $airline_id = json_decode($roster->roster->airline_id);
                // Airline Logo
               $airline = Airline::where('id', $airline_id)->first();
               $airline_logo_url =  asset('storage/airline_img/' . $airline->picture);

                // Flight Number
               $flight = Flight::where('id', $roster->rosterService->flight_id)->first();
               $flight_number = $flight->flight_info;

                // Show Sector
                $arrival_airport = Airport::where('id', $flight->arrival_airport_id)->first();
                $departure_airport = Airport::where('id', $flight->departure_airport_id)->first();

                // Sector
               $sector = $departure_airport->iata_code . ' - ' . $arrival_airport->iata_code;


                // Service Type
                $service_id = $roster->rosterService->service_id;
                $slaService = AirlineSlaService::where('id', $service_id)->first();
                if($slaService->turnaround_service == 1){
                    $service_type = 'Turnaround';
                }elseif ($slaService->departure_service == 1){
                    $service_type = 'Departure';
                }elseif ($slaService->arrival_service == 1){
                    $service_type = 'Arrival';
                }

                // std or atd show
                  $std = $flight->std ? date('d-m-y H:i', strtotime($flight->std)) : '-';
                  $atd = $flight->atd ? date('d-m-y H:i', strtotime($flight->atd)) : '-';

                // staff number
                $staff_number = $roster->employee->employee_id;

            return [
                'airline_logo' => $airline_logo_url,
                'flight_number' => $flight_number ?? '-',
                'sector' => $sector ?? '-',
                'service_type' => $service_type ?? '-',
                'std_type' => 'STD',
                'std_date_time' => $std,
                'atd_type' => 'ATD',
                'atd_date_time' => $atd,
                'staff_number' => $staff_number ?? '-',
                'first_name' => $roster->employee->first_name ?? '-',
                'last_name' => $roster->employee->last_name ?? '-',
                'position' => $roster->employee->position->name ?? '-',
                'base' => $roster->roster->airport->iata_code ?? '-',
                'service' => $slaService->abbr ?? '-',
                'start_date_time' => $roster->time_in ?? '-',
                'actual_start_date_time' => $roster->actual_time_in ?? '-',
                'release_date_time' => $roster->time_out ?? '-',
                'actual_release_date_time' => $roster->actual_time_out ?? '-',
            ];
        });

        return response()->json(['data' => $data]);
    }

}
