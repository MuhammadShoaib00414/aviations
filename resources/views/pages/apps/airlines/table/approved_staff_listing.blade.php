<table class="table mt-4 align-middle tableStandard" id="approved_staff_listing">
    <thead>
        <tr>
            <th class="px-2 sorting_disabled align-middle" scope="col" style="width: 50px !important">
                <input type="checkbox" id="selectAllSTAFF" class=" rounded-0">
            </th>
            <th class="text-center px-3 align-middle">No.</th>
            <th class="text-center px-3 align-middle">Picture</th>
            <th class="text-center px-3 align-middle">Name</th>
            <th class="text-center px-3 align-middle">Station</th>
            <th class="text-center text-nowrap px-3 align-middle">Authorized Airport</th>

            @foreach ($services as $service)
                <th class="text-center text-nowrap px-3 align-middle">{{ $service->abbr }}</th>
            @endforeach
            <th class="text-center px-3 align-middle">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            function isServiceChecked($checkedServices, $staffId, $airportId, $serviceId)
            {
                return isset($checkedServices[$staffId . '_' . $airportId . '_' . $serviceId]);
            }
        @endphp

        @if (isset($employees) && count($employees) > 0)
            @php
                $i = 1;
            @endphp

            @foreach ($employees as $mainKey => $record)
                @foreach ($record->staffAirports as $k => $rec)
                    <tr>
                        <td class="text-center">
                            @if ($k == 0)
                                <input type="checkbox" class=" rounded-0 staff-checkbox"  value="{{ $rec->employee_id }}" data-airline-id="{{ $rec->airline_id }}" >
                            @endif
                        </td>

                        <td class="text-center">{{ $k == 0 ? $i++ : '' }}</td>

                        <td class="text-center">
                            @if ($k == 0)
                                @php
                                    $profileImage =
                                        isset($rec->employee->user) && !empty($rec->employee->user->avatar)
                                            ? asset('uploads/avatar/' . $rec->employee->user->avatar)
                                            : ($rec->employee->gender === 'Female'
                                                ? asset('uploads/avatar/female.jpg')
                                                : asset('uploads/avatar/male.jpg'));
                                @endphp
                                <img class="rounded-circle" width="40" height="40" src="{{ $profileImage }}"
                                    alt="Profile Image">
                            @endif
                        </td>

                        <td>
                            {{-- ($k == 0)? $rec->employee?->name:'' --}}

                            @if ($k == 0)
                                @php
                                    $route = route('hr.profile.user', [
                                        'id' => \Illuminate\Support\Facades\Crypt::encrypt($rec->employee->id),
                                    ]);
                                @endphp
                                <a href="{{ $route }}" target="_blank">{{ $rec->employee?->name }}</a>
                            @endif
                        </td>

                        <td class="text-center">
                            @if ($k == 0)
                                {{ $rec->employee?->user?->airport->iata_code }}
                            @endif
                        </td>

                        <td>
                            <div class="d-flex">
                                <p class="mb-0 w-30px">{{ $rec->airport->iata_code }}</p> |
                                {{ $rec->airport->icao_code }}
                            </div>
                        </td>

                        @foreach ($services as $service)
                            @php
                                $isChecked = isServiceChecked(
                                    $checkedServices,
                                    $rec->employee->id,
                                    $rec->airport_id,
                                    $service->id,
                                );
                            @endphp

                            <td class="text-center">

                                @if ($isEdit)
                                    <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                        type="checkbox" data-airline-id="{{ $airline_id }}"
                                        data-service-id="{{ $service->id }}" data-airport-id="{{ $rec->airport_id }}"
                                        data-user-id="{{ $rec?->employee->id }}" {{ $isChecked ? 'checked' : '' }}
                                        style="border-radius: 3px !important;" />
                                @else
                                    @if ($isChecked)
                                        <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                            type="checkbox" checked disabled style="border-radius: 3px !important;" />
                                    @endif
                                @endif
                            </td>
                        @endforeach

                        <td class="text-center">
                            @can('Airline Detail Approved Staff Delete')
                                @if ($k == 0)
                                    <a href="javascript:void(0);" class="AirlineDeletes" id="AirlineDelete"
                                        data-employee-id="{{ $rec->employee_id }}"
                                        data-airline-id="{{ $rec->airline_id }}">
                                        <button class="deleteBtn rounded">Delete</button>
                                    </a>
                                @endif
                            @endcan

                        </td>
                    </tr>
                @endforeach
            @endforeach

        @endif
    </tbody>
</table>
