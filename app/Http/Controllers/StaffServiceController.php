<?php

namespace App\Http\Controllers;

use App\Models\Admin\Sla;
use App\Models\HRM\Employee;
use App\Models\StaffAirport;
use Illuminate\Http\Request;
use App\Models\Admin\Airline;
use App\Models\Admin\Airport;
use App\Models\Admin\Service;
use App\Models\HRM\StaffAirlineSla;
use App\Services\EmployeePermissionService;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StaffServiceController extends Controller
{

    private EmployeePermissionService $employeePermissionService;

    public function __construct()
    {

        $this->employeePermissionService =  new EmployeePermissionService();
    }

    // public function airline_service(Request $request)
    // {
    //     $airlines = Airline::with(['airlineSlas'])->orderBy('name', 'asc')->get();
    //     $selectedServices = ['CKIN', 'GATE', 'ADMN', 'CSD', 'QHOST' ,'LOFO', 'TKTG', 'TRC', 'SPVR', 'AUX', 'OCC',  'SECS', 'ASVC' ,'SECG' , 'ACCS'];

    //     $orderByCase = "CASE ";
    //     foreach ($selectedServices as $index => $service) {
    //         $orderByCase .= "WHEN abbr = '$service' THEN $index ";
    //     }
    //     $orderByCase .= "END";

    //     $services = Service::whereIn('abbr', $selectedServices)
    //         ->orderByRaw($orderByCase)
    //         ->get();
    //     $airports = Airport::where('handling_airport', 1)->orderBy('iata_code', 'asc')->get();
    //     // dd($services);
    //     $direction = 'airline';
    //     if ($request->has('sort_column') && $request->sort_column === 'airport') {
    //         $direction = $request->sort_direction ?? 'asc';
    //         $airports = $airports->sortBy('iata_code', SORT_REGULAR, $direction === 'desc');
    //         // dd($request->all());
    //     }
    //     $records = [];
    //     $rowIndex = 0;
    //     $airportCount = 0;
    //     if($direction == 'airline'){
    //     foreach ($airlines as $airline) {
    //         $validAirportRows = [];
    //         $first = true;
    //         foreach ($airports as $airport) {
    //             if ($first) {
    //                 $airportCount++;
    //             }
    //             $row = [
    //                 'DT_RowIndex' => '',
    //                 'id' => null,
    //                 'name' => $airline->name,
    //                 'iata' => $airline->iata,
    //                 'icao' => $airline->icao,
    //                 'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
    //                 'picture' => null,
    //                 'rowspan' => 0
    //             ];
    //             $first = false;
    //             $hasAssignedService = false;

    //             // Add checkboxes for each service and check if any service is assigned
    //             foreach ($services as $service) {
    //                 $assigned = $airline->airlineSlas()
    //                     ->where('service_id', $service->id)
    //                     ->where('airport_id', $airport->id)
    //                     ->exists();
    //                 $row['service_' . $service->id] = $assigned ? true : false;

    //                 if ($assigned) {
    //                     $hasAssignedService = true;
    //                 }
    //             }

    //             // Only add the row if at least one service is assigned
    //             if ($hasAssignedService) {
    //                 $validAirportRows[] = $row;
    //             }
    //         }

    //         if (count($validAirportRows) > 0) {
    //             $rowIndex++;
    //             $validAirportRows[0]['DT_RowIndex'] = $rowIndex;
    //             $validAirportRows[0]['id'] = $airline->id;
    //             // $validAirportRows[0]['name'] = $airline->name;
    //             $validAirportRows[0]['iata'] = $airline->iata;
    //             $validAirportRows[0]['icao'] = $airline->icao;
    //             $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
    //             $validAirportRows[0]['rowspan'] = count($validAirportRows);

    //             $records = array_merge($records, $validAirportRows);
    //         }

    //     }
    //     }else{
    //         foreach ($airlines as $airline) {
    //             $validAirportRows = [];
    //             $first = true;
    //             foreach ($airports as $airport) {
    //                 if ($first) {
    //                     $airportCount++;
    //                 }
    //                 $row = [
    //                     'DT_RowIndex' => '',
    //                     'id' => $airline->id,
    //                     'name' => $airline->name,
    //                     'iata' => $airline->iata,
    //                     'icao' => $airline->icao,
    //                     'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
    //                     'picture' => asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png')),
    //                     'rowspan' => 0
    //                 ];
    //                 $first = false;
    //                 $hasAssignedService = false;

    //                 // Add checkboxes for each service and check if any service is assigned
    //                 foreach ($services as $service) {
    //                     $assigned = $airline->airlineSlas()
    //                         ->where('service_id', $service->id)
    //                         ->where('airport_id', $airport->id)
    //                         ->exists();
    //                     $row['service_' . $service->id] = $assigned ? true : false;

    //                     if ($assigned) {
    //                         $hasAssignedService = true;
    //                     }
    //                 }

    //                 // Only add the row if at least one service is assigned
    //                 if ($hasAssignedService) {
    //                     $validAirportRows[] = $row;
    //                 }
    //             }

    //             // if (count($validAirportRows) > 0) {
    //             //     $rowIndex++;
    //             //     $validAirportRows[0]['DT_RowIndex'] = $rowIndex;
    //             //     $validAirportRows[0]['id'] = $airline->id;
    //             //     // $validAirportRows[0]['name'] = $airline->name;
    //             //     $validAirportRows[0]['iata'] = $airline->iata;
    //             //     $validAirportRows[0]['icao'] = $airline->icao;
    //             //     $validAirportRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));
    //             //     $validAirportRows[0]['rowspan'] = count($validAirportRows);

    //             //     $records = array_merge($records, $validAirportRows);
    //             // }
    //             if (count($validAirportRows) > 0) {
    //                 foreach ($validAirportRows as $index => &$row) {
    //                     $row['DT_RowIndex'] = $rowIndex + $index + 1; // Assign index dynamically
    //                 }
    //                 unset($row); // Unset reference to avoid unexpected behavior

    //                 $records = array_merge($records, $validAirportRows);
    //                 $rowIndex += count($validAirportRows); // Update rowIndex for next airline
    //             }
    //         }
    // }

    //     // dd($records);
    //     $tableHtml = view('pages.apps.hr-module.staff-list.partials.table.staff_service', compact('services', 'records'))->render();
    //     return response()->json(['html' => $tableHtml]);
    //     // return response()->json($data);
    // }
    public function airline_service(Request $request)
    {
        $editMode = $request->input('editMode');
        $employee = Employee::where('id', $request->employeeId)->firstOrFail();
        $employeeId = $employee->id;
        $allSlas = Sla::all();
        $selectedServices = ['CKIN', 'GATE', 'ADMN', 'CSD', 'QHOST', 'LOFO', 'TKTG', 'TRC', 'SPVR', 'AUX', 'OCC', 'SECS', 'ASVC', 'SECG', 'ACCS'];

        $authEmployeeId = Auth::user()?->employee()?->first()?->id ?? null;
        $AuthEmployeeAirportIds = $this->employeePermissionService->GetEmployeeAirport($authEmployeeId);
        $AuthEmployeeAirlineIds = $this->employeePermissionService->GetEmployeeAirline($authEmployeeId);


        $orderByCase = "CASE ";
        foreach ($selectedServices as $index => $abbr) {
            $orderByCase .= "WHEN abbr = '$abbr' THEN $index ";
        }
        $orderByCase .= "ELSE 999 END"; // other services go to the end

        $services = Service::orderByRaw($orderByCase)->where('deleted_at', null)->get();

        // dd($services);
        // Get all assigned rows for this employee
        $staffAirports = StaffAirport::with(['airport', 'airline'])
            ->whereIn('airline_id', $AuthEmployeeAirlineIds)
            ->whereIn('airport_id', $AuthEmployeeAirportIds)
            ->where('employee_id', $employeeId)
            ->get();

        $staffSlas = StaffAirlineSla::where('staff_id', $employeeId)->where('deleted_at', null)->get();
        // dd($staffSlas);
        $direction = 'airline';
        if ($request->has('sort_column') && $request->sort_column === 'airport') {
            $direction = $request->sort_direction ?? 'asc';
            $airports = $staffAirports->sortBy('iata_code', SORT_REGULAR, $direction === 'desc');
            // dd($request->all());
        }
        $records = [];
        $rowIndex = 0;

        // Group staffAirports by airline
        $grouped = $staffAirports->groupBy('airline_id');
        if ($direction == 'airline') {
            foreach ($grouped as $airlineId => $airportGroup) {
                $firstEntry = $airportGroup->first();
                if (!$firstEntry || !$firstEntry->airline) {
                    continue; // skip this group if no airline
                }

                $airline = $firstEntry->airline;
                $validRows = [];

                foreach ($airportGroup as $entry) {
                    $airport = $entry->airport;

                    $row = [
                        'DT_RowIndex' => '',
                        'id' => $airline->id,
                        'name' => $airline->name,
                        'iata' => $airline->iata,
                        'icao' => $airline->icao,
                        'airport_id' => $airport->id,
                        'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
                        'picture' => null,
                        'rowspan' => 0,
                    ];
                    foreach ($services as $service) {
                        // Check if this service is defined in the master SLA table
                        $isValidInSla = $allSlas->contains(function ($sla) use ($airline, $airport, $service) {
                            return $sla->airline_id == $airline->id &&
                                $sla->airport_id == $airport->id &&
                                $sla->service_id == $service->id;
                        });

                        // Check if staff is assigned this valid SLA
                        $assigned = $isValidInSla && $staffSlas->contains(function ($sla) use ($airline, $airport, $service) {
                            return $sla->airline_id == $airline->id &&
                                $sla->airport_id == $airport->id &&
                                $sla->service_id == $service->id;
                        });

                        $row['service_' . $service->id] = $assigned;
                        $row['editable_' . $service->id] = $isValidInSla;

                        // // 🔍 Debug logging
                        // \Log::debug('SLA Check', [
                        //     'airline_id' => $airline->id,
                        //     'airport_id' => $airport->id,
                        //     'service_id' => $service->id,
                        //     'is_valid_in_sla' => $isValidInSla,
                        //     'assigned' => $assigned,
                        // ]);
                    }
                    $validRows[] = $row;
                }

                // Set DT_RowIndex and rowspan for the first row of each airline group
                if (count($validRows) > 0) {
                    $rowIndex++;
                    $validRows[0]['DT_RowIndex'] = $rowIndex;
                    $validRows[0]['rowspan'] = count($validRows);
                    $validRows[0]['iata'] = $airline->iata;
                    $validRows[0]['icao'] = $airline->icao;
                    $validRows[0]['picture'] = asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png'));

                    $records = array_merge($records, $validRows);
                }
            }
        } else {
            foreach ($grouped as $airlineId => $airportGroup) {
                $firstEntry = $airportGroup->first();
                if (!$firstEntry || !$firstEntry->airline) {
                    continue;
                }

                $airline = $firstEntry->airline;
                $validRows = [];

                foreach ($airportGroup as $entry) {
                    $airport = $entry->airport;

                    $row = [
                        'DT_RowIndex' => '',
                        'id' => $airline->id,
                        'name' => $airline->name,
                        'iata' => $airline->iata,
                        'icao' => $airline->icao,
                        'airport_id' => $airport->id,
                        'airport' => '<div class="d-flex"><p class="w-30px">' . $airport->iata_code . '</p> | <p class="ms-1">' . $airport->icao_code . '</p></div>',
                        'picture' => asset('storage/airline_img/' . ($airline->picture ?? 'no_logo.png')),
                        'rowspan' => 0,
                    ];

                    foreach ($services as $service) {
                        $assigned = $staffSlas->contains(function ($sla) use ($airline, $airport, $service) {
                            return $sla->airline_id == $airline->id &&
                                $sla->airport_id == $airport->id &&
                                $sla->service_id == $service->id;
                        });

                        $row['service_' . $service->id] = $assigned;
                    }

                    $validRows[] = $row;
                }
                if (count($validRows) > 0) {
                    foreach ($validRows as $index => &$row) {
                        $row['DT_RowIndex'] = $rowIndex + $index + 1; // Assign index dynamically
                    }
                    unset($row); // Unset reference to avoid unexpected behavior

                    $records = array_merge($records, $validRows);
                    $rowIndex += count($validRows); // Update rowIndex for next airline
                }
            }
        }

        if ($editMode == 'true') {
            $tableHtml = view('pages.apps.hr-module.staff-list.partials.table.staff_services_edit', compact('services', 'records'))->render();
        } else {
            // Filter out services not used in any record
            $services = $services->filter(function ($service) use ($records) {
                foreach ($records as $row) {
                    if (!empty($row['service_' . $service->id])) {
                        return true; // keep this service
                    }
                }
                return false; // remove unused service
            })->values(); // reindex
            $tableHtml = view('pages.apps.hr-module.staff-list.partials.table.staff_service', compact('services', 'records'))->render();
        }
        return response()->json(['html' => $tableHtml]);
    }

    public function toggleAirlineService(Request $request)
    {
        $request->validate([
            'service_id' => 'required|integer',
            'airline_id' => 'required|integer',
            'airport_id' => 'required|integer'
        ]);

        $staff_id = Employee::where('id', $request->employeeId)->first();
        // dd($request->service_id, $request->airport_id, $request->airline_id );
        $record = StaffAirlineSla::withTrashed()
            ->where('staff_id', $staff_id->id)
            ->where('service_id', $request->service_id)
            ->where('airline_id', $request->airline_id)
            ->where('airport_id', $request->airport_id)
            ->first();
        // dd($record);

        if ($request->status === '1') {
            if ($record) {
                // If soft-deleted, restore
                $record->restore();
            } else {
                // Insert new record
                StaffAirlineSla::create([
                    'staff_id' => $staff_id->id,
                    'service_id' => $request->service_id,
                    'airline_id' => $request->airline_id,
                    'airport_id' => $request->airport_id
                ]);
            }

            Flasher::addSuccess("Service assigned");

            return response()->json([
                'status' => true,
                'flasher' => Flasher::render(),
            ]);
            // return response()->json(['message' => 'Service assigned.']);
        } else {
            $deletedRecord = StaffAirlineSla::withTrashed()
                ->where('staff_id', $staff_id->id)
                ->where('service_id', $request->service_id)
                ->where('airline_id', $request->airline_id)
                ->where('airport_id', $request->airport_id)
                ->get();
            foreach ($deletedRecord as $item) {
                if ($item && !$item->trashed()) {
                    $item->delete(); // Soft delete
                }
            }

            Flasher::addSuccess("Service unassigned");

            return response()->json([
                'status' => true,
                'flasher' => Flasher::render(),
            ]);
            // return response()->json(['message' => 'Service unassigned.']);
        }
    }

    public function toggleBulkAirlineServices(Request $request)
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.service_id' => 'required|integer',
            'updates.*.airline_id' => 'required|integer',
            'updates.*.airport_id' => 'required|integer',
            'updates.*.status' => 'required|boolean',
            'employeeId' => 'required|integer'
        ]);

        $staff = Employee::findOrFail($request->employeeId);
        $results = [
            'assigned' => 0,
            'unassigned' => 0,
            'failed' => 0,
            'messages' => []
        ];

        DB::beginTransaction();
        try {
            foreach ($request->updates as $update) {
                try {
                    $record = StaffAirlineSla::withTrashed()
                        ->where('staff_id', $staff->id)
                        ->where('service_id', $update['service_id'])
                        ->where('airline_id', $update['airline_id'])
                        ->where('airport_id', $update['airport_id'])
                        ->first();

                    if ($update['status']) {
                        if ($record) {
                            $record->restore();
                        } else {
                            StaffAirlineSla::create([
                                'staff_id' => $staff->id,
                                'service_id' => $update['service_id'],
                                'airline_id' => $update['airline_id'],
                                'airport_id' => $update['airport_id']
                            ]);
                        }
                        $results['assigned']++;
                    } else {
                        $deletedRecord = StaffAirlineSla::withTrashed()
                            ->where('staff_id', $staff->id)
                            ->where('service_id', $update['service_id'])
                            ->where('airline_id', $update['airline_id'])
                            ->where('airport_id', $update['airport_id'])
                            ->get();
                        foreach ($deletedRecord as $item) {
                            if ($item && !$item->trashed()) {
                                $item->delete(); // Soft delete
                                $results['unassigned']++;
                            } else {
                                $results['failed']++;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['messages'][] = "Error processing services  " . $e->getMessage();
                }
            }

            DB::commit();

            if ($results['assigned'] > 0) {
                Flasher::addSuccess("Services assigned");
            }
            if ($results['unassigned'] > 0) {
                Flasher::addSuccess("Services unassigned");
            }
            if ($results['failed'] > 0) {
                Flasher::addError("Failed to update {$results['failed']} services");
            }

            return response()->json([
                'status' => true,
                'results' => $results,
                'flasher' => Flasher::render()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Bulk update failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
