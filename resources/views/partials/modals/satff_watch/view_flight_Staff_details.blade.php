<style>
    .not-available {
        background-color: #ffc700 !important;
    }

    .emp-leave {
        background-color: rgb(231 127 127) !important;
    }

    .today {
        background-color: #b4b4b4 !important;
    }

    .off-day {
        background-color: rgb(240, 166, 64) !important;
    }

    .shift {
        background-color: rgb(193 245 172) !important;
    }

    .partially-available {
        background-color: #847e87 !important;
    }

    .fc-event-title {
        font-size: 10px !important;
    }

    .fc-daygrid-day {
        background-color: #ededed;
    }

    .fc-daygrid-day-number {
        color: #555555;
    }

    .fc-daygrid-day:hover {
        background-color: #b0b0b0;
    }

    .fc-daygrid-day {
        min-width: 50px;
        width: 50px;
    }

    .fc-col-header-cell {
        min-width: 50px;
        width: 50px;
    }

    .fc-theme-standard th {
        border: none !important;
    }

    .fc .fc-scrollgrid {
        border: none !important;
    }

    .fc .fc-toolbar.fc-header-toolbar {
        margin-bottom: 0em !important;
    }

    .fc .fc-toolbar-title {
        font-size: 1.25rem !important;
    }

    .fc .fc-daygrid-event {
        margin-top: 0px !important;
    }

    .fc .fc-daygrid-day-number {
        padding: 2px 4px 2px 2px !important;
        position: relative;
        z-index: 4;
    }

    .fc .fc-col-header-cell {
        padding: 0rem 0.5rem !important;
    }

    .fc-theme-standard td {
        border: 1px solid #d4d4d5 !important;
    }

    .fc .fc-daygrid-block-event .fc-event-title {
        padding: 0.15rem 0rem;
        width: 100% !important;
        text-align: center;
        font-weight: bold;
        font-size: 8px !important
    }

    .fc-direction-ltr .fc-daygrid-event.fc-event-end,
    .fc-direction-ltr .fc-daygrid-event.fc-event-start {
        margin: 0px !important;
        height: 11px;
    }

    .editSla {
        cursor: pointer;
    }

    .addSla {
        cursor: pointer;
    }

    .duty-color {
        background-color: rgb(193 245 172) !important;
        cursor: pointer;
    }
    .trainingSLA{
        background-color: #ff8ca0 !important;

    }
</style>
@php
    if (isset($employeeDetails->user) && !empty($employeeDetails->user->avatar)) {
        $profileImage = asset('uploads/avatar/' . $employeeDetails->user->avatar);
    } else {
        // Check gender and set default image
        if ($employeeDetails->gender != null && $employeeDetails->gender === 'Male') {
            $profileImage = asset('uploads/avatar/male.jpg');
        } elseif ($employeeDetails->gender != null && $employeeDetails->gender === 'Female') {
            $profileImage = asset('uploads/avatar/female.jpg');
        } else {
            $profileImage = asset('uploads/avatar/male.jpg');
        }
    }
@endphp
<div class="row">
    <div class="col-2 d-flex justify-content-between flex-column align-items-center">
        <div class="staff-img d-flex align-items-start">
            <img src="{{ $profileImage }}" height="90px" class="align-self-start rounded">
            <input type="hidden" class="airport_name" value="{{ $airport_name }}">
            <input type="hidden" class="employee_id" value="{{ $employeeDetails->id }}"
                data-department_id="{{ $department_id ?? 0 }}">
            <input type="hidden" class="staff_id" value="{{ $employeeDetails->user->id }}">
        </div>
        {{-- <div class="oceanBg text-light mt-2 rounded w-55px text-center">
            {{ explode('|',$employee_name)[0] }}
        </div> --}}

    </div>

    <div class="col-10">
        <div class="row">
            <div class="col-lg-7 col-sm-6 ps-2">
                <div class="fs-7 fw-bold text-start text-wrap">
                    <p class="mb-2">{{ $employee_name }}</p>
                    Weekly:
                    <span class="oceanText fw-bold">{{ $employeeDetails->max_hours / 4 }}h</span><br>
                    <p class="mb-1 mt-2 text-start">{{ $employeeDetails->position->name ?? '' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex flex-column align-items-end w-100">
                    <div class="d-flex mb-2">
                        <div class="w-115px fs-7 fw-bold me-3">
                            Max Monthly:
                            <span class="oceanText fw-bold">{{ $employeeDetails->max_hours ?? 0 }}h</span>
                        </div>
                        <div class="w-100px fs-7 fw-bold ps-1">
                            Actual:
                            <span class="oceanText fw-bold">{{ formatMinutes($actualMinuts ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-column w-225px">
                        <div
                            class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-225px mt-auto mb-4 fs-7 fw-bold">
                            <span>Monthly Progress</span>

                            <span> @php($total = $actualMinuts > 0 && $employeeDetails->max_hours > 0 ? ($actualMinuts / ($employeeDetails->max_hours * 60)) * 100 : 0) {{ round($total) }}%</span>
                        </div>
                        <div class="h-8px w-225px bg-dark bg-opacity-25 rounded">
                            @if ($total > 100)
                                @php($total = 100)
                            @endif
                            <div class="oceanBg rounded h-8px" role="progressbar" style="width: {{ round($total) }}%;"
                                aria-valuenow="10.2" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="row mt-2 ">
            <div class="col-12 ps-2">
                <label>Authorized Airline</label>
                <input type="hidden" value="{{ $airport_id }}" class="airport_id">
                <select class="form-select fs-8 h-25px pt-2 input rounded airline" data-close-on-select="true"
                    data-placeholder="Select Airline">
                    <option value="" selected disabled>Select Airline</option>
                    @foreach ($groupedServices as $airlineId => $services)
                        @php($airline = $services->first()->airline)
                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                            data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="airlineData mt-4"></div>
<hr class="my-2">
@php($rosterServices = getRosterServices($roster->id ?? 0, null, $employee_id))
<div class="d-flex justify-content-between">
    <h4 class="mb-0">Assigned Services</h4>
    <h4 class="mb-0">Date : {{ $date }} &nbsp; &nbsp; Total Shift Time : <b class="totaltime">{{ $shiftFormattedTime }}</b></h4>
</div>
<div class="row SlaRow gx-10">
    @php($totaltime = 0)
    @if ($rosterServices)
        @php($times = [])
        @foreach ($rosterServices as $rosterService)
        @if (isset($rosterService->type) && $rosterService->type == 'Release_period' || isset($rosterService->type) && $rosterService->type == 'reporting_period')
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <div>
                <h5 class="mb-0">
                    {{ dateTimeFormate($rosterService->time_in ?? $rosterService->sla_time_in, 'H:i') }} -
                    {{ dateTimeFormate($rosterService->time_out ?? $rosterService->sla_time_out, 'H:i') }}</h5>
                <div class="{{ $rosterService->abbr}} px-2 py-0 fs-7 text-white text-center rounded d-flex justify-content-center align-items-center"
                    style="min-width: max-content;padding:0.25rem 0.5rem !important">
                    <span class="d-flex">
                        <span class="h-20px pt-0.5">
                            @if(isset($rosterService->type) && $rosterService->type == 'reporting_period')
                                Reporting Time
                            @else
                                Release Time
                            @endif
                        </span>
                    </span>
                </div>
                @php($timeIn = $rosterService->sla_time_in ?? $rosterService->time_in)
                @php($timeOut = $rosterService->sla_time_out ?? $rosterService->time_out)
                @php($timeDiff = timeDiff($timeIn, $timeOut))
                <p class="mb-0 fs-8">{{ timeformate($timeDiff, false) }}</p>
                @php($times[] = $timeDiff)
            </div>
        </div>
        @elseif ($rosterService->is_break == 1)
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <div>
                <h5 class="mb-0">
                    {{ dateTimeFormate($rosterService->time_in ?? $rosterService->sla_time_in, 'H:i') }} -
                    {{ dateTimeFormate($rosterService->time_out ?? $rosterService->sla_time_out, 'H:i') }}</h5>
                <div class="Break px-2 py-0 fs-7 text-white text-center rounded d-flex justify-content-center align-items-center"
                    style="min-width: max-content;padding:0.25rem 0.5rem !important">
                    <span class="d-flex">
                               Break
                    </span>
                </div>
                @php($timeIn = $rosterService->sla_time_in ?? $rosterService->time_in)
                @php($timeOut = $rosterService->sla_time_out ?? $rosterService->time_out)
                @php($timeDiff = timeDiff($timeIn, $timeOut))
                <p class="mb-0 fs-8">{{ timeformate($timeDiff, false) }}</p>
                {{-- @php($times[] = $timeDiff) --}}
            </div>
        </div>
        @elseif ($rosterService->is_travel == 1)
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <div>
                <h5 class="mb-0">
                    {{ dateTimeFormate($rosterService->time_in ?? $rosterService->sla_time_in, 'H:i') }} -
                    {{ dateTimeFormate($rosterService->time_out ?? $rosterService->sla_time_out, 'H:i') }}</h5>
                <div class="Travel px-2 py-0 fs-7 text-white text-center rounded d-flex justify-content-between align-items-center"
                    style="min-width: max-content;padding:0.25rem 0.5rem !important">
                    <span class="d-flex">
                               {{$rosterService->terminal_name}}
                    </span>
                </div>
                @php($timeIn = $rosterService->sla_time_in ?? $rosterService->time_in)
                @php($timeOut = $rosterService->sla_time_out ?? $rosterService->time_out)
                @php($timeDiff = timeDiff($timeIn, $timeOut))
                <p class="mb-0 fs-8">{{ timeformate($timeDiff, false) }}</p>
                {{-- @php($times[] = $timeDiff) --}}
            </div>
        </div>
        @elseif ($rosterService->roster_type_id == 2)
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <div>
                <h5 class="mb-0">
                    {{ dateTimeFormate($rosterService->time_in ?? $rosterService->sla_time_in, 'H:i') }} -
                    {{ dateTimeFormate($rosterService->time_out ?? $rosterService->sla_time_out, 'H:i') }}</h5>
                <div class="OFFICEDUTY px-2 py-0 fs-7 text-white text-center rounded d-flex justify-content-start align-items-center"
                    style="min-width: max-content;padding:0.25rem 0.5rem !important">
                    <span class="d-flex">
                        <span class="IconCircle h-20px w-20px pt-0.5">
                                O
                        </span>
                    </span>
                    <span class="px-1 mx-auto">
                        {{ $rosterService->service->flight->flight_info ?? ($rosterService->empflight->flight_info ?? '') }}
                        @if (!isset($rosterService->type))
                        @if (!empty($rosterService->service->flight->flight_info ?? ($rosterService->empflight->flight_info ?? '')))
                        -
                        @endif
                        {{ $rosterService->service->sla_service->abbr ?? ($rosterService->servicesairlinestaffwatch->abbr ?? ($rosterService->condition->abbr ?? 'OFFICE DUTYS')) }}
                        @endif
                    </span>
                    <span class="d-flex">
                        <span class="h-20px w-20px pt-0.5">
                        </span>
                    </span>

                </div>
                @php($timeIn = $rosterService->sla_time_in ?? $rosterService->time_in)
                @php($timeOut = $rosterService->sla_time_out ?? $rosterService->time_out)
                @php($timeDiff = timeDiff($timeIn, $timeOut))
                <p class="mb-0 fs-8">{{ timeformate($timeDiff, false) }}</p>
                @php($times[] = $timeDiff)
            </div>
        </div>
        @else
            <div class="col-lg-3 col-sm-6 mt-3 text-center">
                @php($flightId = $rosterService->service->flight->id ?? ($rosterService->flight_id ?? null))
                @php($addSlaClass = (!isset($rosterService->type) && !empty($flightId)) ? 'addSla' : '')
                <div class="{{ $addSlaClass }}"
                    data-flight_id="{{ $flightId ?? '' }}"
                    data-airline_id="{{ $rosterService->service->flight->airline_id ?? '' }}">
                    <h5 class="mb-0">
                        {{ dateTimeFormate($rosterService->time_in ?? $rosterService->sla_time_in, 'H:i') }} -
                        {{ dateTimeFormate($rosterService->time_out ?? $rosterService->sla_time_out, 'H:i') }}</h5>
                       <div class="{{ !$rosterService->is_training ? ($rosterService->service->sla_service->abbr ?? 'bg-info') : 'trainingSLA' }} px-2 py-0 fs-7 text-white text-center rounded d-flex {{ (isset($rosterService->type) && in_array($rosterService->type, ['reporting_period', 'release_time'])) ? 'justify-content-center' : 'justify-content-between' }}  align-items-center"
                        style="min-width: max-content;padding:0.25rem 0.5rem !important">
                        <span class="d-flex">
                            @if(!isset($rosterService->type))
                            <span class="IconCircle h-20px w-20px pt-0.5">
                                @if (isset($rosterService->dep_service) && $rosterService->dep_service > 0)
                                    D
                                @elseif(isset($rosterService->arr_service) && $rosterService->arr_service > 0)
                                    A
                                @elseif(isset($rosterService->turn_around_service) && $rosterService->turn_around_service > 0)
                                    T
                                @else
                                    O
                                @endif
                            </span>
                        @else
                            <span class="h-20px pt-0.5">
                                @if(isset($rosterService->type) && $rosterService->type == 'reporting_period')
                                    Reporting Time
                                @else
                                    Release Time
                                @endif
                            </span>
                        @endif
                            @if (!isset($rosterService->type))
                            @php($airline = app\Models\Admin\Airline::with(['airlineHandlingAirports.airlineAirportTerminals'])->where('id', $rosterService?->service?->flight?->airline_id)->first())
                            @if ($airline)
                                @php($airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id', $airport_id)->first())
                                @php($assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals)
                                @php($firstTerminal = $assignedTerminals->last())
                                @php($terminal_id = $firstTerminal->airport_terminal_id)
                                @php($terminal = \App\Models\AirportTerminal::find($terminal_id))
                                @php($terminal_name = $terminal ? $terminal->terminal_name : null)
                            @endif
                            <span class="ms-1" style="margin-top: 0.10rem">{{ $terminal_name ?? '' }}</span>
                            @endif

                        </span>
                        <span class="px-1">
                            {{ $rosterService->service->flight->flight_info ?? ($rosterService->empflight->flight_info ?? '') }}
                            -
                               @if (!isset($rosterService->type))
                            {{ $rosterService->service->sla_service->abbr ?? ($rosterService->servicesairlinestaffwatch->abbr ?? ($rosterService->condition->abbr ?? 'Office Duty')) }}{{ $rosterService->is_training ? '-T' : '' }}
                             @endif
                        </span>

                    </div>
                    @php($timeIn = $rosterService->sla_time_in ?? $rosterService->time_in)
                    @php($timeOut = $rosterService->sla_time_out ?? $rosterService->time_out)
                    @php($timeDiff = timeDiff($timeIn, $timeOut))
                    <p class="mb-0 fs-8">{{ timeformate($timeDiff, false) }}</p>
                    @php($times[] = $timeDiff)
                </div>
            </div>
        @endif
        @endforeach
        @php($totaltime = timeformate(addTimes($times), false))
        @php($totaltime = timeformate(addTimes($times), false))
    @endif
<div class="col-12">
    <a target="_blank" class="w-100px"
        href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee_id), 'source' => 'roster_tab']) }}"
        ><button class="submitButton submitButton-info w-100px me-0 float-end">Full Roster</button></a>
</div>
</div>
<div class="row">
    <div class="col-sm-12 mt-2">
        <div id='newStaffFormBody'></div>
    </div>
</div>

<hr class="my-2">
<div class="d-flex justify-content-between">
    <div id="calendar1" class="me-1" style="width: 48%"></div>
    <div id="calendar2" class="ms-1" style="width: 48%"></div>
</div>

<div class="d-flex">
    <div class="w-75px d-flex align-items-center mt-3">
        <div class="colorBox me-2 h-15px w-15px emp-leave"></div>Leave
    </div>
    <div class="w-75px d-flex align-items-center mt-3">
        <div class="colorBox me-2 h-15px w-15px shift"></div>Shifts
    </div>
    <div class="w-125px d-flex align-items-center mt-3">
        <div class="colorBox me-2 h-15px w-15px not-available"></div>Not available
    </div>
    <div class="w-75px d-flex align-items-center mt-3">
        <div class="colorBox me-2 h-15px w-15px off-day"></div>Day off
    </div>
    <div class="w-175px d-flex align-items-center mt-3">
        <div class="colorBox me-2 h-15px w-15px partially-available"></div>Partially Available
    </div>
</div>


<script>
    $(document).ready(function() {
        $('.airline').select2({
            dropdownAutoWidth: true,
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });
        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');
            return $(
                `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }
        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');
            return `${iata} | ${icao} | ${name}`;
        }
    });
    $(document).ready(function() {
       // $('.totaltime').html(@json($totaltime));

        function formatMinutes(minutes) {
            if (minutes < 60) {
                return minutes + 'm';
            } else {
                var hours = Math.floor(minutes / 60);
                var remainingMinutes = minutes % 60;
                if (remainingMinutes === 0) {
                    return hours + 'h';
                } else {
                    return hours + 'h ' + remainingMinutes + 'm';
                }
            }
        }
        empEditSla();

        let employee_id = $('.employee_id').val()
        $.ajax({
            url: "{{ url('api/staff-watch/get-employee-shift') }}",
            method: 'GET',
            data: {
                'employee_id': employee_id
            },
            success: function(data) {
                const calendarEl1 = document.getElementById('calendar1');
                const calendarEl2 = document.getElementById('calendar2');

                const calendar1 = new FullCalendar.Calendar(calendarEl1, {
                    height: 360,
                    timeZone: 'UTC',
                    headerToolbar: {
                        left: '',
                        //left: 'prev,next today',
                        center: 'title',
                        right: '',
                    },
                    dayCellDidMount: function(info) {
                        const formattedDate = info.date.toLocaleDateString('en-CA');
                        const dateNumberElement = info.el.querySelector(
                            '.fc-daygrid-day-number');
                        const dayCellContent = info.el.querySelector(
                            '.fc-daygrid-day-frame');

                        // Create a container for the status text
                        const statusElement = document.createElement('div');
                        statusElement.style.position = 'absolute';
                        statusElement.style.bottom = '5px';
                        statusElement.style.left = '0';
                        statusElement.style.right = '0';
                        statusElement.style.textAlign = 'center';
                        statusElement.style.fontSize = '10px';
                        statusElement.style.fontWeight = 'bold';
                        statusElement.style.textTransform = 'uppercase';

                        $.each(data['emmployee_service_trisections'], function(index,
                            item) {
                            if (item.date === formattedDate) {
                                if (item.is_off === 1 && item.is_holiday === 1) {
                                    info.el.classList.add('off-day');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = 'Public Holiday';
                                    statusElement.style.color = '#fff';
                                }else if (item.is_off === 1) {
                                    info.el.classList.add('off-day');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = 'DAY OFF';
                                    statusElement.style.color = '#fff';
                                }
                                if (item.is_leave === 1) {
                                    info.el.classList.add('emp-leave');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = item.leave_type;
                                    statusElement.style.color = '#fff';
                                }
                                if (item.is_not_available === 1) {
                                    info.el.classList.add('not-available');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                }
                                if (item.is_partially_available === 1) {
                                    const data = JSON.parse(item
                                        .partially_not_available)
                                    info.el.classList.add(
                                        'partially-available');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent =
                                        `${data['from']} - ${data['to']}`;

                                }
                            }
                        });

                        // Only add status element if we have DAY OFF or ON LEAVE
                        if (statusElement.textContent) {
                            dayCellContent.appendChild(statusElement);
                        }

                        const events = [];
                        $.each(data['serviceMinutes'], function(index, item) {
                            if (item.day === formattedDate) {
                                statusElement.textContent = ''
                                info.el.classList.add('duty-color');
                                events.push({
                                    title: `${item.first_sla_time_in} - ${item.last_sla_time_out}`,
                                    start: formattedDate,
                                    backgroundColor: 'transparent',
                                    borderColor: 'transparent',
                                    textColor: '#000',
                                });
                            }
                            if (item.day === formattedDate) {
                                info.el.classList.add('duty-color');
                                events.push({
                                    title: `${item.duty_hours}`,
                                    start: formattedDate,
                                    backgroundColor: 'transparent',
                                    borderColor: 'transparent',
                                    textColor: '#000',
                                });
                            }
                        });

                        if (info.isToday) {
                            info.el.classList.add('today');
                        }

                        if (events.length > 0) {
                            calendar1.addEventSource(events);
                        }
                    },
                    dateClick: function(info) {

                        $('#loader').show()
                        let department_id = @json($department_id);
                        let date = info.dateStr
                        let airport_id = $('#airport').find(":selected").val()
                        let airport_name = $('#airport').find(":selected").text();
                        let employee_name = @json($employee_name);
                        let employee_id = @json($employee_id);
                        $.ajax({
                            url: "{{ url('api/staff-watch/view-flight-staff-details') }}",
                            method: 'GET',
                            data: {
                                'employee_id': employee_id,
                                'employee_name': employee_name,
                                'department_id': department_id,
                                'date': date,
                                'airport_id': airport_id,
                                'airport_name': airport_name
                            },
                            success: function(data) {
                                $("#viewStafffFormBody").html(data);
                                $('select[data-control="select2"]').each(
                                    function() {
                                        $(this).select2({
                                            dropdownParent: $(
                                                '.viewStaffModalMain'
                                            ),
                                            closeOnSelect: $(
                                                this).data(
                                                'close-on-select'
                                            ) === true,
                                            placeholder: $(this)
                                                .data(
                                                    'placeholder'
                                                ),
                                            allowClear: $(this)
                                                .data(
                                                    'allow-clear'
                                                ) === true
                                        });
                                    });
                                $('#loader').hide();
                            },
                            error: function(xhr, status, error) {
                                $('#loader').hide();
                                var errorMessage = xhr.responseJSON && xhr
                                    .responseJSON.message ? xhr.responseJSON
                                    .message : "Failed to add Flight No ";
                                renderFlasher(
                                    'error',
                                    'Error',
                                    errorMessage
                                );
                                // toastr.error("Error", errorMessage,
                                //     MESSAGE_ERROR);
                            }
                        });
                    },
                    eventsSet: function() {
                        setTimeout(() => {
                            calendar1.changeView('dayGridMonth');
                        }, 10);
                    },
                });

                const currentDate = new Date();
                const nextMonth = new Date(currentDate.getUTCFullYear(), currentDate.getUTCMonth() +
                    1, 1);
                const calendar2 = new FullCalendar.Calendar(calendarEl2, {
                    height: 360,
                    headerToolbar: {
                        left: '',
                        center: 'title',
                        right: '',
                    },
                    initialDate: nextMonth,
                    dayCellDidMount: function(info) {
                        const formattedDate = info.date.toLocaleDateString('en-CA');
                        const dateNumberElement = info.el.querySelector(
                            '.fc-daygrid-day-number');
                        const dayCellContent = info.el.querySelector(
                            '.fc-daygrid-day-frame');

                        // Create a container for the status text
                        const statusElement = document.createElement('div');
                        statusElement.style.position = 'absolute';
                        statusElement.style.bottom = '5px';
                        statusElement.style.left = '0';
                        statusElement.style.right = '0';
                        statusElement.style.textAlign = 'center';
                        statusElement.style.fontSize = '10px';
                        statusElement.style.fontWeight = 'bold';
                        statusElement.style.textTransform = 'uppercase';
                        $.each(data['emmployee_service_trisections_next'], function(
                            index, item) {
                            if (item.date === formattedDate) {
                                if (item.is_off === 1 && item.is_holiday === 1) {
                                    info.el.classList.add('off-day');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = 'Public Holiday';
                                    statusElement.style.color = '#fff';
                                }else if (item.is_off === 1) {
                                    info.el.classList.add('off-day');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = 'DAY OFF';
                                    statusElement.style.color = '#fff';
                                }
                                if (item.is_leave === 1) {
                                    info.el.classList.add('emp-leave');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent = item.leave_type;
                                    statusElement.style.color = '#fff';
                                }
                                if (item.is_not_available === 1) {
                                    info.el.classList.add('not-available');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                }
                                if (item.is_partially_available === 1) {
                                    const data = JSON.parse(item
                                        .partially_not_available)

                                    info.el.classList.add(
                                        'partially-available');
                                    dateNumberElement.style.color = '#fff';
                                    info.el.style.fontWeight = 'bold';
                                    statusElement.textContent =
                                        `${data['from']} - ${data['to']}`;
                                }
                            }
                        });
                        if (statusElement.textContent) {
                            dayCellContent.appendChild(statusElement);
                        }
                        const events2 = [];
                        $.each(data['serviceMinutesNextMounth'], function(index, item) {
                            if (item.day === formattedDate) {
                                statusElement.textContent = ''
                                info.el.classList.add('duty-color');
                                events2.push({
                                    // title: formatMinutes(item.total_difference_in_minutes),
                                    title: `${item.first_sla_time_in} - ${item.last_sla_time_out}`,
                                    start: formattedDate,
                                    backgroundColor: 'transparent',
                                    borderColor: 'transparent',
                                    textColor: '#000',
                                });
                            }
                            if (item.day === formattedDate) {
                                info.el.classList.add('duty-color');
                                events2.push({
                                    title: `${item.duty_hours}`,
                                    start: formattedDate,
                                    backgroundColor: 'transparent',
                                    borderColor: 'transparent',
                                    textColor: '#7c0000',
                                });
                            }
                        });
                        if (info.isToday) {
                            info.el.classList.add('today');
                        }
                        if (events2.length > 0) {
                            calendar2.addEventSource(events2);
                        }
                    },
                    dateClick: function(info) {

                        $('#loader').show()
                        let department_id = @json($department_id);
                        let date = info.dateStr
                        let airport_id = $('#airport').find(":selected").val()
                        let airport_name = $('#airport').find(":selected").text();
                        let employee_name = @json($employee_name);
                        let employee_id = @json($employee_id);
                        $.ajax({
                            url: "{{ url('api/staff-watch/view-flight-staff-details') }}",
                            method: 'GET',
                            data: {
                                'employee_id': employee_id,
                                'employee_name': employee_name,
                                'department_id': department_id,
                                'date': date,
                                'airport_id': airport_id,
                                'airport_name': airport_name
                            },
                            success: function(data) {
                                $("#viewStafffFormBody").html(data);
                                $('select[data-control="select2"]').each(
                                    function() {
                                        $(this).select2({
                                            dropdownParent: $(
                                                '.viewStaffModalMain'
                                            ),
                                            closeOnSelect: $(
                                                this).data(
                                                'close-on-select'
                                            ) === true,
                                            placeholder: $(this)
                                                .data(
                                                    'placeholder'
                                                ),
                                            allowClear: $(this)
                                                .data(
                                                    'allow-clear'
                                                ) === true
                                        });
                                    });
                                $('#loader').hide();
                            },
                            error: function(xhr, status, error) {
                                $('#loader').hide();
                                var errorMessage = xhr.responseJSON && xhr
                                    .responseJSON.message ? xhr.responseJSON
                                    .message : "Failed to add Flight No ";
                                renderFlasher(
                                    'error',
                                    'Error',
                                    errorMessage
                                );
                                // toastr.error("Error", errorMessage,
                                //     MESSAGE_ERROR);
                            }
                        });
                    },
                    eventsSet: function() {
                        setTimeout(() => {
                            calendar2.changeView('dayGridMonth');
                        }, 10);
                    },
                });
                calendar1.render();
                calendar2.render();
            },
            error: function(xhr, status, error) {
                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON
                    .message : "Failed to add Flight No ";
                renderFlasher(
                    'error',
                    'Error',
                    errorMessage
                );
                // toastr.error("Error", errorMessage, MESSAGE_ERROR);
            }
        });

        function empEditSla() {
            let department_id = @json($department_id);
            let date = $('.dateFilter').val()
            let airport_id = $('#airport').find(":selected").val()
            let airport_name = $('#airport').find(":selected").text();
            let employee_name = @json($employeeDetails->name);
            let employee_id = @json($employeeDetails->id);
            $.ajax({
                url: "{{ url('api/staff-watch/add-new-employe-form-popup') }}",
                method: 'GET',
                data: {
                    'view_form': 1,
                    'employee_id': employee_id,
                    'employee_name': employee_name,
                    'department_id': department_id,
                    'date': date,
                    'airport_id': airport_id,
                    'airport_name': airport_name
                },
                success: function(data) {
                    $('#loader').hide();
                    $("#newStaffFormBody").html(data);
                    $('select[data-control="select2"]').each(function() {
                        $(this).select2({
                            dropdownParent: $('.viewStaffModalMain'),
                            closeOnSelect: $(this).data('close-on-select') === true,
                            placeholder: $(this).data('placeholder'),
                            allowClear: $(this).data('allow-clear') === true
                        });
                    });
                    $('.dmyDatepicker').datetimepicker({
                        format: 'd-M-Y',
                        timepicker: false
                    });
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    renderFlasher(
                        'error',
                        'Error',
                        errorMessage
                    );
                    // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        }

        $('.addSla').on('click', function() {
            $('#loader').show();
            let flight_id = $(this).data('flight_id')
            let airline_id = $(this).data('airline_id')
            let date = $('.dateFilter').val()
            let airport_id = $('#airport').find(":selected").val()
            let airport_name = $('#airport').find(":selected").text();
            $.ajax({
                url: "{{ url('api/staff-watch/add-new-form-popup') }}",
                method: 'GET',
                data: {
                    'flight_id': flight_id,
                    'airport_id': airport_id,
                    'airport_name': airport_name,
                    'airline_id': airline_id,
                    'date': date
                },
                success: function(data) {
                    // Handle success
                    $('#loader').hide();
                    $("#addNewStaffFormBody").html(data);
                    $("#addNewStaffModalMain").modal('show');
                    $('select[data-control="select2"]').each(function() {
                        $(this).select2({
                            dropdownParent: $('.addNewStaffModalMain'),
                            closeOnSelect: $(this).data(
                                'close-on-select') === true,
                            placeholder: $(this).data('placeholder'),
                            allowClear: $(this).data('allow-clear') === true
                        });
                    });
                    $('.dmyDatepicker').datetimepicker({
                        format: 'd-M-Y',
                        timepicker: false
                    });
                    // initDateTimePicker();
                    $("#viewStaffModalMain").modal('hide');
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    renderFlasher(
                        'error',
                        'Error',
                        errorMessage
                    );
                    // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        });
        $('.airline').on('change', function() {
            $('#loader').show()
            let airline_id = $(this).val()
            let staff_id = $('.staff_id').val()
            let airport_id = $('.airport_id').val()
            let airport_name = $('.airport_name').val()
            $.ajax({
                url: "{{ url('api/staff-watch/get-airline-details') }}",
                method: 'GET',
                data: {
                    'staff_id': staff_id,
                    'airline_id': airline_id,
                    'airport_id': airport_id
                },
                success: function(data) {
                    $('#loader').hide();
                    $(".airlineData").html(data);
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    renderFlasher(
                        'error',
                        'Error',
                        errorMessage
                    );
                    // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        });
    });
</script>
