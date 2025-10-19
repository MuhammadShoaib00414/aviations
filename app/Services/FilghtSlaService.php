<?php

namespace App\Services;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class FilghtSlaService
{
    public function __construct() {}

    public function getTurnPaired($flight_info, $startDate, $endDate)
    {
        if ($flight_info && $flight_info != 0) {

            $flight_info = DB::table('flight_numbers')->where('flight_numbers.id', function ($query) use ($flight_info) {
                $query->select('paired_id')
                    ->from('flight_numbers')
                    ->where('flight_info', $flight_info)
                    ->limit(1);
            })->value('flight_info');
        }

        $turn_paired = DB::table('flight_numbers')
            ->join('flights', function ($join) {
                $join->on('flight_numbers.flight_info', '=', DB::raw('flights.flight_info COLLATE utf8mb4_unicode_ci'));
            })
            ->join('airline_sla', 'airline_sla.airline_id', '=', 'flights.airline_id')
            ->join('airline_sla_services', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->select(
                'flight_numbers.flight_info',
                'flights.std',
                'flights.sta',
                'flights.id as flight_id',
                'airline_sla_services.id as service_id',
                'airline_sla.service_id as sla_id',
                'airline_sla_services.name',
                'airline_sla_services.abbr',
                'airline_sla_services.turn_report_type',
                'airline_sla_services.turn_release_type',
                'airline_sla_services.turn_release_time',
                'airline_sla_services.turn_report_time'
            );
        if ($flight_info && $flight_info != 0) {
            $turn_paired = $turn_paired->where('flight_numbers.flight_info', $flight_info);
        }
        $turn_paired = $turn_paired->where('airline_sla_services.turnaround_service', 1)
            ->where('airline_sla_services.turn_staff_req', '>', 0)
            ->where('airline_sla_services.status', 'Active')
            ->whereBetween('flights.handling_flight_datetime', [$startDate, $endDate])
            ->first();
        return $turn_paired;
    }

    public function getSlaTimeLine($airportId_id, $startDate, $endDate, $group_id, $airline_id)
    {
        $rosterDate = Carbon::createFromFormat('d-M-y', $startDate->format('d-M-y'));
        $rosterEndDate = $rosterDate->addDay();
        $rosterEndDate = $rosterEndDate->format('Y-m-d');

        $rosterDateStart = Carbon::createFromFormat('d-M-y', $startDate->format('d-M-y'));
        $rosterStartDate = $rosterDateStart->subDay();
        $rosterStartDate = $rosterStartDate->format('Y-m-d');

        $departure_flights = DB::table('airline_sla_services')
            ->select(
                'airline_sla_services.id as service_id',
                'airline_sla_services.airline_sla_id',
                'airline_sla.service_id as sla_id',
                'airline_sla_services.name',
                'airline_sla_services.abbr',
                'airline_sla_services.arr_report_type',
                'airline_sla_services.arr_release_type',
                'airline_sla_services.dep_report_type',
                'airline_sla_services.dep_release_type',
                'airline_sla_services.dep_release_time',
                'airline_sla_services.dep_report_time',
                'airline_sla_services.arr_release_time',
                'airline_sla_services.arr_report_time',
                'airline_sla_services.arrival_service',
                'airline_sla_services.turnaround_service',
                'airline_sla_services.departure_service',
                'airline_sla_services.turn_report_type',
                'airline_sla_services.turn_release_type',
                'airline_sla_services.turn_release_time',
                'airline_sla_services.turn_report_time',
                'airline_sla_services.type',
                DB::raw('COALESCE(airline_sla_services.dep_staff_req, 0) as dep_staff_req'),
                DB::raw('COALESCE(airline_sla_services.arr_staff_req, 0) as arr_staff_req'),
                DB::raw('COALESCE(airline_sla_services.turn_staff_req, 0) as turn_staff_req'),
                'flights.flight_info',
                'flights.master_id',
                'flights.airline_id',
                'flights.id as flight_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time',
                'flights.std',
                'flights.sta',
                'flights.aircraft_type_id',
                'available_staff.staff_count',
                'aircraft_types.icao as aircraft_type_name',
                'services.color'
            )
            ->join('airline_sla', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('aircraft_types', 'flights.aircraft_type_id', '=', 'aircraft_types.id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->leftJoin(
                DB::raw(
                    '
                    (SELECT roster_services.flight_id, roster_services.service_id, COUNT(*) as staff_count
                    FROM roster_services
                    JOIN roster_service_employee ON roster_service_employee.roster_service_id = roster_services.id
                    WHERE roster_service_employee.is_active =1 and roster_service_employee.date BETWEEN "' . $rosterStartDate . '" AND "' . $rosterEndDate . '"
                    GROUP BY roster_services.flight_id, roster_services.service_id
                    ) as available_staff'
                ),
                function ($join) {
                    $join->on('available_staff.flight_id', '=', 'flights.id')
                        ->on('available_staff.service_id', '=', 'airline_sla_services.id');
                }
            )
            ->where('flights.status', '!=', 'Removed')
            ->where('flights.deleted_at', 'null')
            ->where('airline_sla_services.type', 'Default')
            ->where('airline_sla_services.status', 'Active');
        // if($group_id){
        //     $departure_flights = $departure_flights->where('airline_sla_services.group_id', $group_id);
        // }
        $departure_flights = $departure_flights->where('airline_sla.airport_id', $airportId_id)
            ->where('flights.departure_airport_id', $airportId_id)
            ->where('airline_sla_services.dep_staff_req', '>', 0)
            ->whereBetween('flights.handling_flight_datetime', [$startDate, $endDate])
            ->whereNotIn(DB::raw('(flights.id, airline_sla_services.id)'), function ($query) use ($rosterStartDate, $rosterEndDate) {
                $query->select(DB::raw('roster_services.flight_id, roster_services.service_id'))
                    ->from('roster_services')
                    ->join('roster_service_employee', 'roster_service_employee.roster_service_id', '=', 'roster_services.id')
                    ->where('roster_service_employee.is_active', 1)
                    ->whereBetween('roster_service_employee.date', [$rosterStartDate, $rosterEndDate])
                    ->whereRaw('COALESCE(airline_sla_services.dep_staff_req, 0) + COALESCE(airline_sla_services.arr_staff_req, 0) + COALESCE(airline_sla_services.turn_staff_req, 0) <= available_staff.staff_count')
                    ->groupBy('roster_services.flight_id', 'roster_services.service_id');
            });

        $arrival_flights = DB::table('airline_sla_services')
            ->select(
                'airline_sla_services.id as service_id',
                'airline_sla_services.airline_sla_id',
                'airline_sla.service_id as sla_id',
                'airline_sla_services.name',
                'airline_sla_services.abbr',
                'airline_sla_services.arr_report_type',
                'airline_sla_services.arr_release_type',
                'airline_sla_services.dep_report_type',
                'airline_sla_services.dep_release_type',
                'airline_sla_services.dep_release_time',
                'airline_sla_services.dep_report_time',
                'airline_sla_services.arr_release_time',
                'airline_sla_services.arr_report_time',
                'airline_sla_services.arrival_service',
                'airline_sla_services.turnaround_service',
                'airline_sla_services.departure_service',
                'airline_sla_services.turn_report_type',
                'airline_sla_services.turn_release_type',
                'airline_sla_services.turn_release_time',
                'airline_sla_services.turn_report_time',
                'airline_sla_services.type',
                DB::raw('COALESCE(airline_sla_services.dep_staff_req, 0) as dep_staff_req'),
                DB::raw('COALESCE(airline_sla_services.arr_staff_req, 0) as arr_staff_req'),
                DB::raw('COALESCE(airline_sla_services.turn_staff_req, 0) as turn_staff_req'),
                'flights.flight_info',
                'flights.master_id',
                'flights.airline_id',
                'flights.id as flight_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time',
                'flights.std',
                'flights.sta',
                'flights.aircraft_type_id',
                'available_staff.staff_count',
                'aircraft_types.icao as aircraft_type_name',
                'services.color'
            )
            ->join('airline_sla', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('aircraft_types', 'flights.aircraft_type_id', '=', 'aircraft_types.id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->leftJoin(
                DB::raw(
                    '
                (SELECT roster_services.flight_id, roster_services.service_id, COUNT(*) as staff_count
                FROM roster_services
                JOIN roster_service_employee ON roster_service_employee.roster_service_id = roster_services.id
                WHERE roster_service_employee.is_active = 1 and roster_service_employee.date BETWEEN "' . $rosterStartDate . '" AND "' . $rosterEndDate . '"
                GROUP BY roster_services.flight_id, roster_services.service_id
                ) as available_staff'
                ),
                function ($join) {
                    $join->on('available_staff.flight_id', '=', 'flights.id')
                        ->on('available_staff.service_id', '=', 'airline_sla_services.id');
                }
            )
            ->where('airline_sla_services.type', 'Default')
            ->where('flights.deleted_at', 'null')
            ->where('airline_sla_services.status', 'Active');
        // if ($group_id) {
        //     $arrival_flights = $arrival_flights->where('airline_sla_services.group_id', $group_id);
        // }
        $arrival_flights = $arrival_flights->where('flights.status', '!=', 'Removed')
            ->where('airline_sla.airport_id', $airportId_id)
            ->where('flights.arrival_airport_id', $airportId_id)
            ->where('airline_sla_services.arr_staff_req', '>', 0)
            ->whereBetween('flights.handling_flight_datetime', [$startDate, $endDate])
            ->whereNotIn(DB::raw('(flights.id, airline_sla_services.id)'), function ($query) use ($rosterStartDate, $rosterEndDate) {
                $query->select(DB::raw('roster_services.flight_id, roster_services.service_id'))
                    ->from('roster_services')
                    ->join('roster_service_employee', 'roster_service_employee.roster_service_id', '=', 'roster_services.id')
                    ->where('roster_service_employee.is_active', 1)
                    ->whereBetween('roster_service_employee.date', [$rosterStartDate, $rosterEndDate])
                    ->whereRaw('COALESCE(airline_sla_services.dep_staff_req, 0) + COALESCE(airline_sla_services.arr_staff_req, 0) + COALESCE(airline_sla_services.turn_staff_req, 0) <= available_staff.staff_count')
                    ->groupBy('roster_services.flight_id', 'roster_services.service_id');
            });


        $turnaround_flights = DB::table('airline_sla_services')
            ->select(
                'airline_sla_services.id as service_id',
                'airline_sla_services.airline_sla_id',
                'airline_sla.service_id as sla_id',
                'airline_sla_services.name',
                'airline_sla_services.abbr',
                'airline_sla_services.arr_report_type',
                'airline_sla_services.arr_release_type',
                'airline_sla_services.dep_report_type',
                'airline_sla_services.dep_release_type',
                'airline_sla_services.dep_release_time',
                'airline_sla_services.dep_report_time',
                'airline_sla_services.arr_release_time',
                'airline_sla_services.arr_report_time',
                'airline_sla_services.arrival_service',
                'airline_sla_services.turnaround_service',
                'airline_sla_services.departure_service',
                'airline_sla_services.turn_report_type',
                'airline_sla_services.turn_release_type',
                'airline_sla_services.turn_release_time',
                'airline_sla_services.turn_report_time',
                'airline_sla_services.type',
                DB::raw('COALESCE(airline_sla_services.dep_staff_req, 0) as dep_staff_req'),
                DB::raw('COALESCE(airline_sla_services.arr_staff_req, 0) as arr_staff_req'),
                DB::raw('COALESCE(airline_sla_services.turn_staff_req, 0) as turn_staff_req'),
                'flights.flight_info',
                'flights.master_id',
                'flights.airline_id',
                'flights.id as flight_id',
                'flights.scheduled_arrival_time',
                'flights.scheduled_departure_time',
                'flights.std',
                'flights.sta',
                'flights.aircraft_type_id',
                'available_staff.staff_count',
                'aircraft_types.icao as aircraft_type_name',
                'services.color'

            )
            ->join('airline_sla', 'airline_sla_services.airline_sla_id', '=', 'airline_sla.id')
            ->join('flights', 'flights.airline_id', '=', 'airline_sla.airline_id')
            ->join('aircraft_types', 'flights.aircraft_type_id', '=', 'aircraft_types.id')
            ->join('services', 'airline_sla.service_id', '=', 'services.id')
            ->leftJoin(
                DB::raw(
                    '
                (SELECT roster_services.flight_id, roster_services.service_id, COUNT(*) as staff_count
                FROM roster_services
                JOIN roster_service_employee ON roster_service_employee.roster_service_id = roster_services.id
                WHERE roster_service_employee.is_active = 1 and roster_service_employee.date BETWEEN "' . $rosterStartDate . '" AND "' . $rosterEndDate . '"
                GROUP BY roster_services.flight_id, roster_services.service_id
                ) as available_staff'
                ),
                function ($join) {
                    $join->on('available_staff.flight_id', '=', 'flights.id')
                        ->on('available_staff.service_id', '=', 'airline_sla_services.id');
                }
            )
            ->where('airline_sla_services.status', 'Active')
            ->where('airline_sla_services.type', 'Default')
            ->where('flights.deleted_at', 'null')
            ->where('flights.status', '!=', 'Removed');
        // if ($group_id) {
        //     $turnaround_flights = $turnaround_flights->where('airline_sla_services.group_id', $group_id);
        // }
        $turnaround_flights = $turnaround_flights->where('airline_sla.airport_id', $airportId_id)
            ->where('flights.departure_airport_id', $airportId_id)
            ->where('airline_sla_services.turn_staff_req', '>', 0)
            ->whereBetween('flights.handling_flight_datetime', [$startDate, $endDate])
            ->whereNotIn(DB::raw('(flights.id, airline_sla_services.id)'), function ($query) use ($rosterStartDate, $rosterEndDate) {
                $query->select(DB::raw('roster_services.flight_id, roster_services.service_id'))
                    ->from('roster_services')
                    ->join('roster_service_employee', 'roster_service_employee.roster_service_id', '=', 'roster_services.id')
                    ->where('roster_service_employee.is_active', 1)
                    ->whereBetween('roster_service_employee.date', [$rosterStartDate, $rosterEndDate])
                    ->whereRaw('COALESCE(airline_sla_services.dep_staff_req, 0) + COALESCE(airline_sla_services.arr_staff_req, 0) + COALESCE(airline_sla_services.turn_staff_req, 0) <= available_staff.staff_count')
                    ->groupBy('roster_services.flight_id', 'roster_services.service_id');
            });

        $sla_flights = $departure_flights->unionAll($arrival_flights)->unionAll($turnaround_flights)->get()->when(!empty($airline_id), function ($query) use ($airline_id) {
            return $query->whereIn('airline_id', $airline_id);
        });
        return $sla_flights;
    }

    public function getSLAType($airline_sla_id)
    {

        // $data = DB::table('airline_sla_service_configs')
        //     ->where('airline_sla_service_id', $airline_sla_id)
        //     ->first();

        $aircraftTypeIds = DB::table('airline_sla_service_configs')
            ->where('airline_sla_service_id', $airline_sla_id)
            ->pluck('aircraft_type_id')
            ->toArray();

        return $aircraftTypeIds;
        return $data;
    }

    public function airlineSlaServicesCounts($airline_sla_id)
    {

        return DB::table('airline_sla_services')
            ->where('airline_sla_id', $airline_sla_id)
            ->where('airline_sla_id', $airline_sla_id)
            ->count();
    }

    public function getStaffCount($flightId, $serviceId, $startDate, $endDate)
    {
        return DB::table('roster_services')
            ->join('roster_service_employee', 'roster_service_employee.roster_service_id', '=', 'roster_services.id')
            ->where('roster_services.flight_id', $flightId)
            ->where('roster_services.service_id', $serviceId)
            ->where('roster_service_employee.is_active', 1)
            ->whereBetween('roster_service_employee.date', [$startDate, $endDate])
            ->count();
    }
    
    public function getSelectedAirlineSlaServices($id)
    {
        return DB::table('airline_sla_services')->where('id', $id)->where('status','Active')->first();
    }
}
