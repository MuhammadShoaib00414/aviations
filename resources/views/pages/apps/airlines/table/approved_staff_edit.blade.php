<table class="table mt-4 align-middle tableStandard" id="approved_staff_listing">
    <thead>
        <tr>
            <th class="text-center px-3 align-middle">No.</th>
            <th class="text-center px-3 align-middle">Action</th>
            <th class="text-center px-3 align-middle">Picture</th>
            <th class="text-center px-3 align-middle">Name</th>
            <th class="text-center px-3 align-middle">Station</th>
            <th class="text-center text-nowrap px-3 align-middle">Authorized Airport</th>

            @foreach($staffServiceedit as $staffapproservice)
                @if (in_array($staffapproservice->id, $servicesGroupedByUser))
                    <th class="text-center text-nowrap px-3 align-middle">{{ $staffapproservice->abbr }}</th>
                @endif
            @endforeach
        </tr>
    </thead>
    <tbody>
    @if(isset($records) && count($records) > 0)
        @foreach($records as $mainKey => $record)

            @php
                // $data = [];
                foreach ($h_airports as $k => $h_airport) {
                    // $service_datas = [];
                    // foreach ($staffServiceedit as $staffService) {
                    //     if (in_array($staffService->id, $servicesGroupedByUser)) {
                    //         $staff_airline_slas = DB::table('staff_airline_slas')
                    //             ->where('airline_id', $airline_id ?? 0)
                    //             ->where('airport_id', $h_airport->id ?? 0)
                    //             ->where('service_id', $staffService->id ?? 0)
                    //             ->where('staff_id', $record->employee->user_id ?? 0)
                    //             ->first();
                    //         $service_datas[$staffService->id] = $staff_airline_slas;
                    //     }
                    // }
                    // $data[] = [
                    //     'airport' => $h_airport,
                    //     'services' => $service_datas,
                    // ];
                @endphp
                <tr>
                    <td class="text-center">{{ ($k == 0) ?($mainKey + 1):'' }}</td>

                    <td class="text-center">
                        @if($k == 0)
                            <a href="javascript:void(0);" class="AirlineDeletes" id="AirlineDelete" 
                               data-employee-id="{{ $record->employee_id }}" 
                               data-airline-id="{{ $record->airline_id }}">
                                <button class="deleteBtn rounded">Delete</button>
                            </a>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($k == 0)
                            @php
                                $profileImage = isset($record->employee->user) && !empty($record->employee->user->avatar)
                                    ? asset('uploads/avatar/' . $record->employee->user->avatar)
                                    : ($record->employee->gender === 'Female'
                                        ? asset('uploads/avatar/female.jpg')
                                        : asset('uploads/avatar/male.jpg'));
                            @endphp
                            <img class="rounded-circle" width="40" height="40" src="{{ $profileImage }}" alt="Profile Image">
                        @endif
                    </td>

                    <td>
                        @if($k == 0)
                            @php
                                $route = route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($record->employee->id)])
                            @endphp
                            <a href="{{ $route }}">{{ $record->employee?->name }}</a>
                        @endif
                    </td>
                    
                    <td class="text-center">
                        @if($k == 0)
                            {{ $record->employee?->user?->airport->iata_code }}
                        @endif
                    </td>

                    <td>
                        <div class="d-flex">
                            <p class="mb-0 w-30px">{{ $h_airport->iata_code }}</p> |
                            {{ $h_airport->icao_code }}
                        </div>
                    </td>

                    @php
                        foreach ($staffServiceedit as $staffService) {
                            if (in_array($staffService->id, $servicesGroupedByUser)) {
                                $isChecked = DB::table('staff_airline_slas')
                                    ->where('staff_id', $record->employee->user_id ?? 0)
                                    ->where('service_id', $staffService->id ?? 0)
                                    ->where('airline_id', $airline_id ?? 0)
                                    ->where('airport_id', $h_airport->id ?? 0)
                                    ->exists() ? 'checked' : '';
                    @endphp
                            <td class="text-center">
                                @if($isChecked)
                                    <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox" type="checkbox" checked disabled style="border-radius: 3px !important;" />
                                @endif
                            </td>
                    @php
                            }
                        }
                    @endphp

                 

                </tr>
                @php
                }
            @endphp

        @endforeach
    @endif
    </tbody>
</table>