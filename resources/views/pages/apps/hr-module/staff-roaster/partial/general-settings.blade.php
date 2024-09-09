@php
    $i = 1;
@endphp
@foreach ($groupedFlightRosters->where('',)->groupBy('flight_id') as $flightId => $employeeRosters)
    @php
        // Initialize counters
        $totalStaffReq = 0;
        $totalStaffMin = 0;
        $totalStaffAct = 0;

        $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->first();

        $airportid = \DB::table('rosters')
            ->where('id', $roster_services->roster_id)
            ->first();

        $airport_name = \App\Models\Admin\Airport::find($airportid->airport_id);

        $service = \DB::table('airline_sla_services')->find($roster_services->service_id);
        $flight = \App\Models\Admin\Flight::find($flightId);
        $departure_airport = \App\Models\Admin\Airport::find($flight->departure_airport_id);
        $arrival_airport = \App\Models\Admin\Airport::find($flight->arrival_airport_id);
        $airline_pic = \DB::table('airline')->find($flight->airline_id);

        $flightsArrivalTime =
            $service && $service->arrival_service == 1
                ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                : \Carbon\Carbon::parse($flight->scheduled_departure_time);

        // Get the required, minimum, and actual staff counts
        $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->get();
        foreach ($roster_services as $roster_service) {
            $service = \DB::table('airline_sla_services')->find($roster_service->service_id);
            $totalStaffReq += $service->dep_staff_req ?? 0;
            $totalStaffMin += $service->dep_staff_min ?? 0;
            $staffAct = \DB::table('roster_service_employee')
                ->where('roster_service_id', $roster_service->id)
                ->count();
            $totalStaffAct += $staffAct;
        }
    @endphp

    
    @endforeach
    @php
        $i = 1;
    @endphp
    @foreach ($groupedFlightRosters->groupBy('flight_id') as $flightId => $employeeRosters)
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <h3>General Settings</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px 8px!important;">Staff Assignment</td>
                        <td style="padding: 3px 8px!important;"></td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Max Hours</td>
                        <td style="padding: 3px 8px!important;">10</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Min Hours</td>
                        <td style="padding: 3px 8px!important;">3</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Min Rest Time</td>
                        <td style="padding: 3px 8px!important;">10.5</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Airport License Check</td>
                        <td style="padding: 3px 8px!important;"><svg xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Airline License Check</td>
                        <td style="padding: 3px 8px!important;"><svg xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <h3>Manual Staff Assignment</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <div class="BlueBg text-light py-1 rounded me-2 w-55px">
                                1. Flight</div>
                        </td>
                        <td style="padding: 3px 8px!important;">A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Services Assigned</td>
                        <td style="padding: 3px 8px!important;">Staff Assigned</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT-T</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <div class="BlueBg text-light py-1 rounded me-2 w-55px">
                                2. Flight</div>
                        </td>
                        <td style="padding: 3px 8px!important;">A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Services Assigned</td>
                        <td style="padding: 3px 8px!important;">Staff Assigned</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT-T</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <div class="BlueBg text-light py-1 rounded me-2 w-55px">
                                3. Flight</div>
                        </td>
                        <td style="padding: 3px 8px!important;">A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Services Assigned</td>
                        <td style="padding: 3px 8px!important;">Staff Assigned</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <div class="BlueBg text-light py-1 rounded me-2 w-55px">
                                4. Flight</div>
                        </td>
                        <td style="padding: 3px 8px!important;">A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Services Assigned</td>
                        <td style="padding: 3px 8px!important;">Staff Assigned</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT-T</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">
                            <div class="BlueBg text-light py-1 rounded me-2 w-55px">
                                5. Flight</div>
                        </td>
                        <td style="padding: 3px 8px!important;">A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">Services Assigned</td>
                        <td style="padding: 3px 8px!important;">Staff Assigned</td>
                    </tr>
                    <tr>
                        <td style="padding: 3px 8px!important;">1) TKGT-T</td>
                        <td style="padding: 3px 8px!important;">1) FRA-Lingou Ratatouille</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach
