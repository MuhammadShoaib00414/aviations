<x-default-layout>
    @section('title')
        My Duties
    @endsection
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/js/custom/staff-timeline/timeline.css') }}">
        <style>
            .officeDuties {
                background: #8ecae6;
                border: 2px solid #219ebc;
            }

            .h-28px {
                height: 28px !important;
            }

            .dateBox {
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .grid-container {
                display: grid;
                grid-template-columns: repeat(6, 1fr);
                /* Default: <1100px */
                gap: 18px;
            }

            .min-w-135px {
                min-width: 135px;
            }

            @media (min-width: 1400px) {
                .grid-container {
                    grid-template-columns: repeat(7, 1fr);
                }

                .col-lg-2 {
                    width: 14.25%;
                }

                .min-w-140px {
                    min-width: 140px;
                }
            }

            .highlight-box {
                border-radius: 5px;
                transition: background 0.2s ease;
                border: 3px solid red !important;
            }

            /* Maintain color borders for Leave and DayOff */
            .leave-highlight {
                border-radius: 5px;
                transition: background 0.2s ease;
                border: 3px solid red !important;
            }

            .dayoff-highlight {
                border-radius: 5px;
                transition: background 0.2s ease;
                border: 3px solid rgb(255, 149, 0) !important;
            }



            .breakTime {
                background-color: #2e43b5
            }

            .disabled-box {
                opacity: 0.4;
                pointer-events: auto;
                filter: grayscale(100%);
            }

            .IconCircle {
                border: 1px solid white;
                border-radius: 50%;
                display: flex;
                color: black !important;
                justify-content: center;
                align-items: center;
                padding-top: 2px;
            }

            .markedDuties {
                background: rgb(94 150 222);
                border: 2px solid rgb(0, 38, 128);
                color: rgb(255, 255, 255) !important
            }

            .Leave {
                background: rgb(231 127 127);
                border: 2px solid red;
                height: 100px !important;
            }

            .unassign {
                background: #f8e500;
                border: 2px solid #f8e500;
            }

            .dayOff {
                background: rgb(240, 166, 64);
                height: 100px !important;
                border: 2px solid rgb(255, 149, 0);
            }

            .NotAvailable {
                background: #ffc700;
                height: 100px !important;
                border: 2px solid #ffc700;
            }



            .card {
                transition: 0.5s ease-out;
                overflow: visible;
                border: 2px solid transparent !important
            }

            .card-details {
                place-content: center;
            }

            .card-button {
                transform: translate(-50%, 125%);
                width: 60%;
                color: #fff;
                left: 50%;
                bottom: 0;
                opacity: 0;
                height: 20px;
                line-height: 1;
                transition: 0.3s ease-out;
            }

            .officeDuties .card-button {
                background-color: #219ebc;
            }



            .markedDuties .card-button {
                background-color: green;
                transform: translate(-50%, 50%);
                opacity: 1;
            }

            .officeDuties:hover {
                border-color: #219ebc !important;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }

            .card:hover .card-button {
                transform: translate(-50%, 50%);
                opacity: 1;
            }

            .GTMP:hover .card-button {
                background: #e37400;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover .card-button {
                background: #1e9ab2;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover .card-button {
                background: #ff9e00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover .card-button {
                background: #ffbb00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover .card-button {
                background: #f2545b;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GATE:hover .card-button {
                background: #00bfa5;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover .card-button {
                background: #00bcd4;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC:hover .card-button {
                background: #3282b8;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover .card-button {
                background: #2962ff;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover .card-button {
                background: #2ab7ca;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover .card-button {
                background: #1e3a8a;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover .card-button {
                background: #4b0082;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECS:hover .card-button {
                background: #ff9800 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover .card-button {
                background: #004d40;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover .card-button {
                background: #ff3d00;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover .card-button {
                background: #0047ab;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover .card-button {
                background: #ff5722;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .AUX:hover .card-button {
                background: #cddc39;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECG:hover .card-button {
                background: #f44336;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CSD:hover .card-button {
                background: #a0522d;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover .card-button {
                background: #673ab7;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover .card-button {
                background: #0d47a1;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .OCC:hover .card-button {
                background: #8e24aa;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover .card-button {
                background: #00695c;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GTMP:hover {
                border-color: #e37400 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GDOC:hover {
                border-color: #1e9ab2 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ACCS:hover {
                border-color: #ff9e00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SPVR:hover {
                border-color: #ffbb00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CKIN:hover {
                border-color: #f2545b !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GATE:hover {
                border-color: #00bfa5 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TKTG:hover {
                border-color: #00bcd4 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC:hover {
                border-color: #3282b8 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .QHOST:hover {
                border-color: #2962ff !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .TRC2:hover {
                border-color: #2ab7ca !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .WOUT:hover {
                border-color: #1e3a8a !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LOFO:hover {
                border-color: #4b0082 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECS:hover {
                border-color: #ff9800 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .DOCC:hover {
                border-color: #004d40 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ASVC:hover {
                border-color: #ff3d00 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .MAAS:hover {
                border-color: #0047ab !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .ADMN:hover {
                border-color: #ff5722 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .AUX:hover {
                border-color: #cddc39 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .SECG:hover {
                border-color: #f44336 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .CSD:hover {
                border-color: #a0522d !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .FDOC:hover {
                border-color: #673ab7 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .LDCL:hover {
                border-color: #0d47a1 !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .OCC:hover {
                border-color: #8e24aa !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }

            .GHBG:hover {
                border-color: #00695c !important;
                box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
            }
        </style>
    @endpush
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">My Duties</a></li>
            </ul>
        </div>
    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#TodayData" aria-selected="true" role="tab" tabindex="-1">
                    Today</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#FourWeeks" aria-selected="false" role="tab"
                    tabindex="-1">
                    Monthly Roster</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="report_tab" href="#Last15Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Custom Range
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="TodayData" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mt-5 ms-2 mt-5 ms-2 fs-7">
                    {{ \Carbon\Carbon::parse($TodayDutiesRecord['todayDate'])->format('Y-m-d l') ?? '-' }}
                </h5>
                <div class="mt-5 ms-2 d-flex align-items-center">
                    @if ($TodayDutiesRecord['todayDuties']->isNotEmpty())
                        <button type="button"
                            class="submitButton AddBreakTimeBtn h-25px w-125px d-flex justify-content-between align-items-center me-3 my-0 text-nowrap"
                            data-date="{{ $TodayDutiesRecord['todayDate'] }}" data-employee="{{ $EmployeeId }}"
                            data-start-time="{{ $TodayDutiesRecord['todayStartTime'] !== null ? \Carbon\Carbon::parse($TodayDutiesRecord['todayStartTime'])->format('H:i') : '-' }}"
                            data-end-time="{{ $TodayDutiesRecord['todayEndTime'] !== null ? \Carbon\Carbon::parse($TodayDutiesRecord['todayEndTime'])->format('H:i') : '-' }}">Add
                            Break Time
                            <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </button>
                    @endif

                    <span class="label-warning-PlnStaff rounded fs-7 text-light p-1">Start
                        time
                        {{ $TodayDutiesRecord['todayStartTime'] !== null ? \Carbon\Carbon::parse($TodayDutiesRecord['todayStartTime'])->format('H:i') : '-' }}
                    </span><span class="label-warning-ActStaff rounded fs-7 text-light p-1 ms-3">End Time
                        {{ $TodayDutiesRecord['todayEndTime'] !== null ? \Carbon\Carbon::parse($TodayDutiesRecord['todayEndTime'])->format('H:i') : '-' }}</span>
                    <span style="background-color: #eb9a00" class="rounded fs-6 text-light p-1 ms-3">Total Duty Time
                        {{ $TodayDutiesRecord['TodayFormattedDutyTime'] ? $TodayDutiesRecord['TodayFormattedDutyTime'] : '-' }}</span>
                    <span style="background-color: #FF680B" class=" rounded fs-7 text-light p-1 ms-3">Total
                        Shift
                        Time
                        {{ $TodayDutiesRecord['todayShiftFormattedTime'] ?? '0' }}</span>
                    <span style="background-color: #B52950" class=" rounded fs-7 text-light p-1 ms-3">Break
                        Time
                        {{ $TodayDutiesRecord['TodayFormattedDutyBreakTime'] ?? '0' }}</span>
                </div>
            </div>
            <div class="row mb-5">
                @if ($TodayDutiesRecord['isOnLeave'] && !$TodayDutiesRecord['todayDuties']->isNotEmpty())
                    <div class="grid-container">
                        <!-- Leave Card -->
                        <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer" id="collapseIcon">
                            <div class="row h-75 align-items-center">
                                <div class="col-lg-12 col-sm-2 d-flex justify-content-center">
                                    <div class="card position-relative p-3 rounded w-125px Leave h-25px">
                                        <div class="card-details h-100 d-grid">
                                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                Leave
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($TodayDutiesRecord['EmployeeHolidayOff'] && !$TodayDutiesRecord['todayDuties']->isNotEmpty())
                    <div class="grid-container">
                        <!-- Full Day Off Card -->
                        <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer" id="collapseIcon">
                            <div class="row h-75 align-items-center">
                                <div class="col-lg-12 col-sm-2 d-flex justify-content-center">
                                    <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                        <div class="card-details h-100 d-grid">
                                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                               Public Holiday
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($TodayDutiesRecord['EmployeeDayOff'] && !$TodayDutiesRecord['todayDuties']->isNotEmpty())
                    <div class="grid-container">
                        <!-- Full Day Off Card -->
                        <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer" id="collapseIcon">
                            <div class="row h-75 align-items-center">
                                <div class="col-lg-12 col-sm-2 d-flex justify-content-center">
                                    <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                        <div class="card-details h-100 d-grid">
                                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                Day Off
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($TodayDutiesRecord['EmployeeNotAvailable'])
                    <div class="grid-container">
                        <!-- Full Day Off Card -->
                        <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer" id="collapseIcon">
                            <div class="row h-75 align-items-center">
                                <div class="col-lg-12 col-sm-2 d-flex justify-content-center">
                                    <div class="card position-relative p-3 rounded w-125px NotAvailable h-25px">
                                        <div class="card-details h-100 d-grid">
                                            <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                Not Available
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($TodayDutiesRecord['todayDuties']->isNotEmpty())
                    <!-- Timeline of Duties and Off Periods -->
                    @foreach ($TodayDutiesRecord['todayDuties'] as $duty)
                        @if (isset($duty->type) && $duty->type == 'reporting_period')
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #e8c900">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Reporting Time
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($duty->is_travel == 1)
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #BD740E">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                {{ $duty->terminal_name ? $duty->terminal_name : '' }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($duty->is_break == 1)
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #B52950">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Break
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif (isset($duty->type) && $duty->type == 'Release_period')
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #e8c900">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Release Period
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            @php
                                $turnaround_service = null;
                                $departure_service = null;
                                $arrival_service = null;
                                // Get Condition Data
                                $condition_id = $duty->condition_id;

                                $condition = \App\Models\HRM\Condition::where('id', $condition_id)->first();
                                if ($condition) {
                                    $condition_name = $condition->abbr;
                                } else {
                                    $condition_name = '-';
                                }
                                $cardClass = '';
                                $Color = '';

                                $ActualTimeIn = $duty->actual_time_in;
                                $ActualTimeOut = $duty->actual_time_out;

                                $service_abbr = $duty->airlineSla?->services
                                    ? $duty->airlineSla?->services?->abbr
                                    : '-';

                                $rosterService = $duty->rosterService;
                                $slaService = $rosterService ? $rosterService->slaService : null;

                                if ($slaService) {
                                    $AirlineSlaService = \App\Models\Admin\Sla::where(
                                        'id',
                                        $slaService->airline_sla_id,
                                    )->first();
                                    $DutyService = $AirlineSlaService != null ? $AirlineSlaService->services : null;
                                    $Color = !$duty->is_training
                                        ? ($DutyService && $DutyService->color
                                            ? $DutyService->color
                                            : '')
                                        : '#ff8ca0';
                                    $cardClass = 'CKIN';
                                    $turnaround_service = $slaService->turnaround_service ?? null;
                                    $departure_service = $slaService->departure_service ?? null;
                                    $arrival_service = $slaService->arrival_service ?? null;
                                }

                                $flight = \App\Models\Admin\Flight::where('id', $duty->flight_id)->first();

                                if ($flight) {
                                    $flight_info = $flight->flight_info;
                                } else {
                                    $flight_info = '';
                                }

                                if ($ActualTimeIn !== null && $ActualTimeOut !== null) {
                                    $cardClass = 'markedDuties';
                                }

                                // Show Terminal
                                $airline = \App\Models\Admin\Airline::where('id', $duty->airline_id)
                                    ->select('id')
                                    ->with(['airlineHandlingAirports.airlineAirportTerminals'])
                                    ->first();

                                $terminal_name = null; // Default fallback

                                if ($airline) {
                                    $airlineHandlingAirport = $airline->airlineHandlingAirports
                                        ->where('airport_id', $duty->airport_id)
                                        ->first();

                                    if ($airlineHandlingAirport) {
                                        $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                                        $firstTerminal = $assignedTerminals->last(); // or first() based on your logic

                                        if ($firstTerminal) {
                                            $terminal_id = $firstTerminal->airport_terminal_id;
                                            $terminal = \App\Models\AirportTerminal::find($terminal_id);
                                            $terminal_name = $terminal?->terminal_name;
                                        }
                                    }
                                }

                            @endphp
                            <!-- Duty Card -->
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded {{ $duty->roster_type_id == 1 ? $cardClass . ' text-light' : ($duty->roster_type_id == 2 && $cardClass == 'markedDuties' ? $cardClass : 'officeDuties') }}"
                                    style="background-color: {{ $cardClass == 'markedDuties' ? '' : $Color }}">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px {{ $cardClass == 'markedDuties' ? 'mt-1' : 'mt-n1' }} {{ $duty->roster_type_id == 2 ? 'px-1' : '' }}">
                                            <div
                                                class="d-flex  {{ $duty->roster_type_id == 2 ? 'd-none mt-n1' : '' }}">
                                                @if ($turnaround_service && $turnaround_service == 1)
                                                    <span class="IconCircle bg-white h-20px w-20px pt-0 fs-7"> T
                                                    </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7">
                                                        {{ $terminal_name }}
                                                    </p>
                                                @elseif($departure_service && $departure_service == 1)
                                                    <span class="IconCircle bg-white h-20px w-20px pt-0 fs-7"> D
                                                    </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7">
                                                        {{ $terminal_name }}
                                                    </p>
                                                @elseif ($arrival_service && $arrival_service == 1)
                                                    <span class="IconCircle bg-white h-20px w-20px pt-0 fs-7"> A
                                                    </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7">
                                                        {{ $terminal_name }}
                                                    </p>
                                                @endif
                                            </div>
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                @if ($duty->roster_type_id == 1)
                                                    {{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}
                                                @elseif($duty->roster_type_id == 2)
                                                    {{ $condition_name != '-' ? $condition_name : ($condition_name == '-' && $service_abbr == '-' ? 'Office Duty' : $service_abbr) }}
                                                @endif
                                            </p>
                                            <p
                                                class="mb-0 text-nowrap text-center fs-7 {{ $flight_info ? 'h-20px' : '' }}">
                                                {{ $flight_info }}
                                            </p>

                                        </div>
                                        <div class="">
                                            <p
                                                class="mb-0 fs-7 text-nowrap rounded text-start ps-5 {{ $cardClass == 'markedDuties' ? 'mt-n1' : 'mt-n1' }}">
                                                PLN -
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start mt-n1 ps-5">
                                                ACT -
                                                @if ($ActualTimeIn !== null && $ActualTimeOut !== null)
                                                    {{ \Carbon\Carbon::parse($ActualTimeIn)->format('H:i') }}-{{ \Carbon\Carbon::parse($ActualTimeOut)->format('H:i') }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @if ($ActualTimeIn == null && $ActualTimeOut == null)
                                        <button
                                            class="card-button MarkedDutyButton rounded-3 text-nowrap px-lg-1 px-xxl-2 fs-5 position-absolute border-0"
                                            data-bs-toggle="modal" data-bs-target="#inputTime"
                                            data-roster-id="{{ $duty->id }}"
                                            @if ($duty->roster_type_id == 1) data-services-name="{{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}"
                                        data-services-color="{{ $Color ? $Color : '' }}"
                                @elseif($duty->roster_type_id == 2)
                                        data-condition-name="{{ $condition_name }}"
                                        data-services-name="{{ $service_abbr }}" @endif
                                            data-roster-type="{{ $duty->roster_type_id }}"
                                            data-planned-start="{{ $duty->time_in }}"
                                            data-service="{{ $slaService }}"
                                            data-terminal =" {{ $terminal_name ?? '' }}"
                                            data-planned-end="{{ $duty->time_out }}">Mark
                                            Duty</button>
                                    @endif

                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <!-- Unassigned Card -->
                    <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer">
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center ">
                                <div class="card position-relative p-3 rounded w-125px unassign h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Unassigned
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="w-150px officeDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Office
                        Duties</span>
                    <span
                        class="w-150px markedDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Marked
                        Duties</span>
                    <span
                        class="w-150px Leave h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="height: 25px !important">Leave</span>
                    <span
                        class="w-150px dayOff h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="height: 25px !important">Day
                        Off</span>
                    <span
                        class="w-150px unassign h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Unassigned</span>
                </div>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="FourWeeks" role="tabpanel" aria-labelledby="flightsTab-tab">

            @foreach ($weeksData as $week)
                <div class="week">
                    <div class="d-flex justify-content-between">
                        <h4 class="ms-2 mb-0 mt-5">Week {{ $week['week_number'] }}</h4>
                        <button class="submitButton w-90px expand-week-btn"
                            data-week="{{ $week['week_number'] }}">Expand
                            All</button>
                    </div>
                    <div class="grid-container">
                        @foreach ($week['days'] as $dayIndex => $day)
                            <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer border border-3 border-light"
                                data-week="{{ $week['week_number'] }}"
                                @if ($day['duties']->isNotEmpty()) id="collapseIcon"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}"
                        aria-expanded="false"
                        aria-controls="collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}" @endif>

                                <h5 class="fs-7 text-nowrap text-center">{{ $day['date'] }} {{ $day['day_name'] }}
                                </h5>

                                @if ($day['on_leave'] && !$day['has_duties'])
                                    <div class="row h-75 align-items-center">
                                        <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                            <div class="card position-relative p-3 rounded w-125px Leave h-25px">
                                                <div class="card-details h-100 d-grid">
                                                    <p
                                                        class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                        Leave
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($day['is_holiday_off'] && !$day['has_duties'])
                                    <div class="row h-75 align-items-center">
                                        <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                            <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                                <div class="card-details h-100 d-grid">
                                                    <p
                                                        class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                        Public Holiday
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>    
                                @elseif($day['is_day_off'] && !$day['has_duties'])
                                    <div class="row h-75 align-items-center">
                                        <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                            <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                                <div class="card-details h-100 d-grid">
                                                    <p
                                                        class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                        Day Off
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($day['is_not_available'])
                                    <div class="row h-75 align-items-center">
                                        <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                            <div class="card position-relative p-3 rounded w-125px NotAvailable h-25px">
                                                <div class="card-details h-100 d-grid">
                                                    <p
                                                        class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                        Not Available
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>    
                                @elseif ($day['has_duties'])
                                    <div class="mt-2 d-flex justify-content-center align-items-center flex-column">
                                        <span
                                            class="label-warning-PlnStaff rounded fs-8 text-light p-1 text-center d-block w-125px mb-2">
                                            Start Time
                                            {{ $day['StartTime'] ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '--:--' }}
                                        </span>
                                        <span
                                            class="label-warning-ActStaff rounded fs-8 text-light p-1 text-center d-inline-block w-125px mb-2">
                                            End Time
                                            {{ $day['EndTime'] ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '--:--' }}
                                        </span>
                                        <span
                                            class="breakTime BreakTimeBtn text-light rounded fs-8  p-1 text-center d-inline-block w-125px mb-2">
                                            Break Time
                                            @if ($day['breakHours'] == 0.0)
                                                {{ $day['breakMinutes'] == 0 ? '-' : $day['breakMinutes'] . 'm' }}
                                            @else
                                                {{ number_format($day['breakHours'], 2) }}h
                                                {{ $day['breakMinutes'] }}m
                                            @endif
                                        </span>
                                        <span
                                            class="label-warning-slaStaff rounded fs-8 text-light p-1 text-center d-inline-block w-125px">
                                            Duty Period {{ $day['total_period_hours'] ?? '0.00' }}hr
                                        </span>

                                    </div>
                                @else
                                    <div class="row h-75 align-items-center">
                                        <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                            <div class="card position-relative p-3 rounded w-125px unassign h-25px">
                                                <div class="card-details h-100 d-grid">
                                                    <p
                                                        class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                                        Unassigned
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @foreach ($week['days'] as $dayIndex => $day)
                        @if ($day['duties']->isNotEmpty())
                            <div class="row mb-5 collapse"
                                id="collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}"
                                data-week="{{ $week['week_number'] }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mt-5 ms-2 mt-5 ms-2 fs-7">
                                        {{ \Carbon\Carbon::parse($day['date'])->format('Y-m-d l') ?? '-' }}
                                    </h5>

                                    <div class="d-flex align-items-center mt-5 ms-2">
                                        @can('Rosters / Hours Duties Edit')
                                            <button type="button"
                                                class="submitButton AddBreakTimeBtn h-28px w-125px d-flex justify-content-between align-items-center me-3 my-0 text-nowrap"
                                                data-date="{{ \Carbon\Carbon::parse($day['date'])->format('Y-m-d') }}"
                                                data-employee="{{ $EmployeeId }}"
                                                data-start-time="{{ $day['StartTime'] !== null ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '-' }}"
                                                data-end-time="{{ $day['EndTime'] !== null ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '-' }}">Add
                                                Break Time
                                                <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </button>
                                        @endcan

                                        <span class="label-warning-PlnStaff rounded fs-6 text-light p-1">Start
                                            time
                                            {{ $day['StartTime'] ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '-' }}
                                        </span><span
                                            class="label-warning-ActStaff rounded fs-6 text-light p-1 ms-3">End
                                            Time
                                            {{ $day['EndTime'] ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '--:--' }}</span>
                                        <span style="background-color: #eb9a00"
                                            class="rounded fs-6 text-light p-1 ms-3">Total Duty
                                            Time
                                            {{ $day['total_duty_hours'] ?? '0' }}</span>
                                        <span style="background-color: #FF680B"
                                            class=" rounded fs-6 text-light p-1 ms-3">Total
                                            Shift
                                            Time
                                            {{ $day['shiftFormattedTime'] ?? '0' }}</span>
                                        <span style="background-color: #B52950"
                                            class=" rounded fs-6 text-light p-1 ms-3">Break
                                            Time
                                            {{ $day['formattedDutyBreakTime'] ?? '0' }}</span>
                                    </div>
                                </div>

                                @foreach ($day['duties'] as $duty)
                                    @if (isset($duty->type) && $duty->type == 'reporting_period')
                                        <div class="col-lg-2 col-sm-6 my-5">
                                            <div class="card position-relative p-0 h-55px rounded"
                                                style="background-color: #e8c900">
                                                <div class="card-details h-100 d-grid">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                                        <p
                                                            class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                            Reporting Time
                                                        </p>
                                                    </div>
                                                    <div class="">
                                                        <p
                                                            class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                            {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif ($duty->is_travel == 1)
                                        <div class="col-lg-2 col-sm-6 my-5">
                                            <div class="card position-relative p-0 h-55px rounded"
                                                style="background-color: #BD740E">
                                                <div class="card-details h-100 d-grid">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                                        <p
                                                            class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                            {{ $duty->terminal_name ? $duty->terminal_name : '' }}
                                                        </p>
                                                    </div>
                                                    <div class="">
                                                        <p
                                                            class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                            {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif ($duty->is_break == 1)
                                        <div class="col-lg-2 col-sm-6 my-5">
                                            <div class="card position-relative p-0 h-55px rounded"
                                                style="background-color: #B52950">
                                                <div class="card-details h-100 d-grid">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                                        <p
                                                            class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                            Break
                                                        </p>
                                                    </div>
                                                    <div class="">
                                                        <p
                                                            class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                            {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif (isset($duty->type) && $duty->type == 'Release_period')
                                        <div class="col-lg-2 col-sm-6 my-5">
                                            <div class="card position-relative p-0 h-55px rounded"
                                                style="background-color: #e8c900">
                                                <div class="card-details h-100 d-grid">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                                        <p
                                                            class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                            Release Period
                                                        </p>
                                                    </div>
                                                    <div class="">
                                                        <p
                                                            class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                            {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @php

                                            $turnaround_service = null;
                                            $departure_service = null;
                                            $arrival_service = null;

                                            // Get Condition Data
                                            $condition_id = $duty->condition_id;
                                            $condition = \App\Models\HRM\Condition::where('id', $condition_id)->first();
                                            if ($condition) {
                                                $condition_name = $condition->abbr;
                                            } else {
                                                $condition_name = 'Office Duty';
                                            }

                                            $cardClass = '';
                                            $Color = '';
                                            $ActualTimeIn = $duty->actual_time_in;
                                            $ActualTimeOut = $duty->actual_time_out;

                                            $service_abbr = $duty->airlineSla?->services
                                                ? $duty->airlineSla?->services?->abbr
                                                : '-';

                                            $rosterService = $duty->rosterService;
                                            $slaService = $rosterService ? $rosterService->slaService : null;

                                            if ($slaService) {
                                                $AirlineSlaService = \App\Models\Admin\Sla::where(
                                                    'id',
                                                    $slaService->airline_sla_id,
                                                )->first();
                                                $DutyService =
                                                    $AirlineSlaService != null ? $AirlineSlaService->services : null;
                                                $Color = !$duty->is_training
                                                    ? ($DutyService && $DutyService->color
                                                        ? $DutyService->color
                                                        : '')
                                                    : '#ff8ca0';
                                                $cardClass = $slaService->abbr;
                                                $cardClass = $slaService->abbr;
                                                $turnaround_service = $slaService->turnaround_service ?? null;
                                                $departure_service = $slaService->departure_service ?? null;
                                                $arrival_service = $slaService->arrival_service ?? null;
                                            }

                                            $flight = \App\Models\Admin\Flight::where('id', $duty->flight_id)->first();

                                            if ($flight) {
                                                $flight_info = $flight->flight_info;
                                            } else {
                                                $flight_info = '';
                                            }

                                            if ($ActualTimeIn !== null && $ActualTimeOut !== null) {
                                                $cardClass = 'markedDuties';
                                            }

                                            // Show Terminal
                                            $airline = \App\Models\Admin\Airline::where('id', $duty->airline_id)
                                                ->select('id')
                                                ->with(['airlineHandlingAirports.airlineAirportTerminals'])
                                                ->first();

                                            $terminal_name = null; // Default fallback

                                            if ($airline) {
                                                $airlineHandlingAirport = $airline->airlineHandlingAirports
                                                    ->where('airport_id', $duty->airport_id)
                                                    ->first();

                                                if ($airlineHandlingAirport) {
                                                    $assignedTerminals =
                                                        $airlineHandlingAirport->airlineAirportTerminals;
                                                    $firstTerminal = $assignedTerminals->last(); // or first() based on your logic

                                                    if ($firstTerminal) {
                                                        $terminal_id = $firstTerminal->airport_terminal_id;
                                                        $terminal = \App\Models\AirportTerminal::find($terminal_id);
                                                        $terminal_name = $terminal?->terminal_name;
                                                    }
                                                }
                                            }
                                        @endphp
                                        <div class="col-lg-2 col-sm-6 my-5">
                                            <div class="card card-duty position-relative p-0 h-55px rounded {{ $duty->roster_type_id == 1 ? 'CKIN' . ' text-light' : ($duty->roster_type_id == 2 && $cardClass == 'markedDuties' ? $cardClass : 'officeDuties') }}"
                                                style="background-color: {{ $cardClass == 'markedDuties' ? '' : $Color }}">
                                                <div class="card-details h-100 d-grid">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center min-w-140px min-w-135px
                                                     {{-- {{ $cardClass == 'markedDuties' ? 'mt-1' : ' ' }} --}}
                                                       {{ $duty->roster_type_id == 2 ? 'px-1' : '' }}">
                                                        <div
                                                            class="d-flex  {{ $duty->roster_type_id == 2 ? 'd-none mt-n1' : '' }}">
                                                            @if ($turnaround_service && $turnaround_service == 1)
                                                                <span
                                                                    class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                                    style="margin-top: 3px"> T </span>
                                                                <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                                    style="margin-top:2px">
                                                                    {{ $terminal_name }}</p>
                                                            @elseif($departure_service && $departure_service == 1)
                                                                <span
                                                                    class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                                    style="margin-top: 3px"> D </span>
                                                                <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                                    style="margin-top:2px">
                                                                    {{ $terminal_name }}</p>
                                                            @elseif ($arrival_service && $arrival_service == 1)
                                                                <span
                                                                    class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                                    style="margin-top: 3px"> A </span>
                                                                <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                                    style="margin-top:2px">
                                                                    {{ $terminal_name }}</p>
                                                            @endif
                                                        </div>
                                                        <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px"
                                                            style="margin-top:2px">
                                                            @if ($duty->roster_type_id == 1)
                                                                {{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}
                                                            @elseif($duty->roster_type_id == 2)
                                                                {{ $condition_name != '-' ? $condition_name : ($condition_name == '-' && $service_abbr == '-' ? 'Office Duty' : $service_abbr) }}
                                                            @endif
                                                        </p>
                                                        <p class="mb-0 text-nowrap text-center fs-7 {{ $flight_info ? 'h-20px' : '' }}"
                                                            style="margin-top:2px">
                                                            {{ $flight_info }}
                                                        </p>

                                                    </div>

                                                    <div class="">
                                                        <p
                                                            class="mb-0 fs-7 text-nowrap rounded text-start ps-5 {{ $cardClass == 'markedDuties' ? 'mt-n1' : 'mt-n1' }}">
                                                            PLN -
                                                            {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                                        </p>
                                                        <p class="mb-0 fs-7 text-nowrap rounded text-start mt-n1 ps-5">
                                                            ACT -
                                                            @if ($ActualTimeIn !== null && $ActualTimeOut !== null)
                                                                {{ \Carbon\Carbon::parse($ActualTimeIn)->format('H:i') }}-{{ \Carbon\Carbon::parse($ActualTimeOut)->format('H:i') }}
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>

                                                @can('Rosters / Hours Duties Edit')
                                                    @if ($ActualTimeIn == null && $ActualTimeOut == null)
                                                        <button
                                                            class="card-button MarkedDutyButton rounded-3 text-nowrap px-lg-1 px-xxl-2 fs-5 position-absolute border-0"
                                                            data-bs-toggle="modal" data-bs-target="#inputTime"
                                                            data-roster-id="{{ $duty->id }}"
                                                            @if ($duty->roster_type_id == 1) data-services-name="{{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}"
                                                data-services-color="{{ $Color ? $Color : '' }}"
                                                data-terminal="{{ $terminal_name }}"
                                                @elseif($duty->roster_type_id == 2)
                                                data-condition-name="{{ $condition_name }}"
                                                data-services-name="{{ $service_abbr }}" @endif
                                                            data-roster-type="{{ $duty->roster_type_id }}"
                                                            data-planned-start="{{ $duty->time_in }}"
                                                            data-service="{{ $slaService }}"
                                                            data-planned-end="{{ $duty->time_out }}">Mark
                                                            Duty</button>
                                                    @endif
                                                @endcan

                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endforeach

                    <hr>
                </div>
            @endforeach

            <div class="row">
                <div class="col-sm-12 d-flex flex-wrap">
                    <span
                        class="w-150px officeDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Office
                        Duties</span>
                    <span
                        class="w-150px markedDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Marked
                        Duties</span>
                    <span
                        class="w-150px Leave h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="height: 25px !important">Leave</span>
                    <span
                        class="w-150px dayOff h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
                        style="height: 25px !important">Day
                        Off</span>
                    <span
                        class="w-150px unassign h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Unassigned</span>
                </div>
            </div>

        </div>
        <div class="tab-pane fade tableStandard" id="Last15Days" role="tabpanel" aria-labelledby="flightsTab-tab">
            <form method="get" id="FilterForm">
                @csrf

                <div class="card my-2">
                    <div class="card-body py-3 px-5">
                        <div class="row">
                            <div class="col-lg-2 col-sm-6 mt-4">
                                <label class=" fs-7 my-0 ms-2">From</label>
                                <input class="datepicker input rounded h-25px" name="fromDate" id="fromDate">
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4">
                                <label class="my-0 ms-2">To </label>
                                <input class="datepicker input  rounded h-25px" name="toDate" id="toDate">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer py-3 px-1">
                        <div class="col-sm-12 mt-1 ">
                            <div class="d-flex justify-content-end">
                                <button id="ResetButton" type="button"
                                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                                    Reset
                                    <i class="fa-refresh  fa-solid"></i> </button>
                                <button type="submit"
                                    class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                                    Search <i class="fa-search  fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div id="customDutiesContainer"></div>
        </div>
    </div>
    <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light" style="width:%">
                <div class="modal-header darkbluebg text-white px-2 py-2">
                    <h5 class="modal-title fs-6 text-white fw-bold d-flex align-items-center w-150px inputTimeTitle">

                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="myDuty">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="modal-body py-2">
                        <input type="hidden" name="roster-id" id="roster-id" value="">
                        <input type="hidden" name="time_in" id="time_in" value="">
                        <div class="row mt-3">
                            <div class="col d-flex pe-0">
                                <label class="w-100px"></label>

                                <div class="input-group w-125px text-center">
                                    <label class="w-125px d-flex justify-content-center"><span
                                            class="label-warning-PlnStaff rounded text-light p-1 h-25px">PLN
                                            Time</span></label>
                                </div>
                            </div>
                            <div class="col-2 ps-5">
                            </div>
                            <div class="col d-flex justify-content-end"><label
                                    class="w-125px d-flex justify-content-center"><span
                                        class="label-warning-ActStaff rounded text-light p-1 h-25px">ACT
                                        Time</span></label>
                            </div>
                        </div>
                        <div class="row mt-7">
                            <div class="col d-flex pe-0">
                                <label class="w-100px">Start Time</label>

                                <div class="input-group w-125px">
                                    <input type="text" name="planned_start" class="input rounded" readonly
                                        value="">
                                </div>
                            </div>
                            <div class="col-2 ps-5">
                                <button type="button" class="blueBtn rounded px-2 py-1 d-flex h-25px"
                                    id="arrow-start">
                                    Upsert <i class="ki-arrow-right ki-outline fs-2"></i>
                                </button>
                            </div>

                            <div class="col d-flex justify-content-end">
                                <div class="input-group w-125px">
                                    <input type="text" autocomplete="off"
                                        class="input rounded w-125px datetimepicker-input" name="actual_start"
                                        id="actual-start" value="" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-7 mb-4">
                            <div class="col d-flex pe-0">
                                <label class="w-100px">Release Time</label>
                                <div class="input-group w-125px">
                                    <input type="text" name="planned_end" class="input rounded" value=""
                                        readonly>
                                </div>
                            </div>
                            <div class="col-2 ps-5">
                                <button type="button" class="blueBtn rounded px-2 py-1 d-flex h-25px"
                                    id="arrow-end">
                                    Upsert <i class="ki-arrow-right ki-outline fs-2"></i>

                                </button>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <div class="input-group w-125px">
                                    <input type="text" name="actual_end" id="actual-end" autocomplete="off"
                                        class="input rounded w-125px datetimepicker-input" value="" disabled>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-4">
                        <button
                            class="submitButton storeRosterBtn h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">
                            Save
                            Changes<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addBreak" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form method="POST" name="BreakStoreForm" id="BreakStoreForm">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Break Time
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body py-2 pe-2">
                        <div class="d-flex justify-content-between align-items-center my-4">
                            <div class="mb-2 d-flex align-items-center">
                                <span id="ModalStartTime"
                                    class="label-warning-PlnStaff rounded fs-6 text-light px-1 py-0">Start
                                    time

                                </span><span id="ModalEndTime"
                                    class="label-warning-ActStaff rounded fs-6 text-light px-1 py-0 ms-3">End Time
                                </span>
                            </div>
                        </div>

                        <div id="BreakContainer">

                        </div>

                        <div class="w-150px">
                            <label class="serviceHeading">Add Break Time</label>
                        </div>
                        <input type="hidden" name="employee_Id" id="employee_Id" value="">
                        <input type="hidden" name="break_date" id="break_date" value="">
                        <div class="BreakTimeFieldContainer">
                            <div class="row">
                                <div class="col-5 d-flex align-items-center pe-0 my-5">
                                    <label class="w-70px">Start Time</label>
                                    <div class="input-group w-125px">
                                        <input required type="text" name="break_times[0][start_time]"
                                            id="start_time" class="input TimePicker rounded h-25px w-125px"
                                            value="">
                                    </div>
                                </div>
                                <div class="col-5 d-flex align-items-center pe-0 my-5">
                                    <label class="w-70px">End Time</label>
                                    <div class="input-group w-125px">
                                        <input required type="text" name="break_times[0][end_time]" id="end_time"
                                            class="input TimePicker rounded h-25px w-125px" value="">
                                    </div>
                                </div>
                                <div class="col-2 my-5">
                                    <div class="d-flex align-items-center">
                                        <a class="AddBreakFieldButton  button me-1 border-0 bg-transparent">
                                            <button type="button" class="button border-0 bg-transparent px-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                        </a>
                                        <button type="button"
                                            class="RemoveBreakFieldButton button border-0 bg-transparent px-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-2 pe-4">
                        <button type="submit"
                            class="submitButton breakStoreBtn h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            // Custom Date Range Fetch Here
            $(document).ready(function() {
                let updateTimer = null;

                $(document).on('shown.bs.collapse hidden.bs.collapse', ".collapse", function() {
                    if (updateTimer) cancelAnimationFrame(updateTimer);

                    updateTimer = requestAnimationFrame(() => {
                        updateBoxStyles();
                    });
                });

                function updateBoxStyles() {
                    const $boxes = $('.collapse-toggle-btn');
                    let anyOpen = false;

                    $boxes.removeClass('highlight-box disabled-box');

                    $boxes.each(function() {
                        const $btn = $(this);
                        const targetSelector = $btn.attr('data-bs-target');
                        const $target = $(targetSelector);

                        if ($target.hasClass('show')) {
                            $btn.addClass('highlight-box');
                            anyOpen = true;
                        }
                    });

                    if (anyOpen) {
                        $boxes.not('.highlight-box').each(function() {
                            const $btn = $(this);

                            // Skip adding disabled-box if the box contains .Leave or .unassign class
                            if (
                                $btn.find('.Leave').length === 0 &&
                                $btn.find('.dayOff').length === 0
                            ) {
                                $btn.addClass('disabled-box');
                            }
                        });
                    }
                }

                $(document).on('click', '.expand-week-btn', function() {
                    const weekNumber = $(this).data('week');
                    const $button = $(this);
                    const isExpanded = $button.data('expanded');
                    const $collapsibles = $(`[data-week='${weekNumber}'].collapse`);
                    const $boxes = $(`.collapse-toggle-btn[data-week='${weekNumber}']`);

                    if (!isExpanded) {
                        $collapsibles.each(function() {
                            if (!$(this).hasClass('show')) {
                                $(this).collapse('show');
                            }
                        });

                        $button.text('Collapse All');
                        $button.data('expanded', true);

                        requestAnimationFrame(() => {
                            $boxes.each(function() {
                                const $box = $(this);
                                const $target = $($box.attr('data-bs-target'));

                                if ($target.length === 0 || $target.hasClass('show')) {
                                    $box.addClass('highlight-box');

                                    // Deep search for .dayOff or .Leave
                                    if ($box.find('.dayOff').length > 0) {
                                        console.log('✅ dayOff found in box');
                                        $box.addClass('dayoff-highlight');
                                    } else if ($box.find('.Leave').length > 0) {
                                        console.log('✅ Leave found in box');
                                        $box.addClass('leave-highlight');
                                    }
                                }
                            });
                        });

                    } else {
                        $collapsibles.each(function() {
                            if ($(this).hasClass('show')) {
                                $(this).collapse('hide');
                            }
                        });

                        $button.text('Expand All');
                        $button.data('expanded', false);

                        $boxes.removeClass('highlight-box leave-highlight dayoff-highlight disabled-box');
                    }
                });







                let cloneCounter = 1;

                $(document).on('click', '.AddBreakFieldButton', function() {
                    cloneCounter++;


                    const originalRow = $(this).closest('.row');
                    const clonedRow = originalRow.clone();


                    clonedRow.find('input[type="text"]').val('');


                    clonedRow.find('[name="break_times[0][start_time]"]').attr('name',
                        `break_times[${cloneCounter}][start_time]`);
                    clonedRow.find('[name="break_times[0][end_time]"]').attr('name',
                        `break_times[${cloneCounter}][end_time]`);


                    originalRow.after(clonedRow);


                    clonedRow.find('.TimePicker').datetimepicker({
                        format: 'H:i',
                        datepicker: false,
                        timepicker: true,
                        step: 5,
                        allowTimes: [],
                        startDate: false,
                    });
                });

                $(document).on('click', '.RemoveBreakFieldButton', function() {
                    var $row = $(this).closest('.row');
                    var $container = $row.closest('.BreakTimeFieldContainer');

                    if ($container.find('.row').length > 1) {
                        $row.remove();
                    }
                });

                $('#addBreak').on('hidden.bs.modal', function() {
                    $('#BreakStoreForm')[0].reset();
                    var $container = $('.BreakTimeFieldContainer');
                    var $rows = $container.find('.row');

                    if ($rows.length > 1) {
                        $rows.not(':first').remove();
                    }

                })


                $('.TimePicker').datetimepicker({
                    format: 'H:i',
                    datepicker: false,
                    timepicker: true,
                    step: 5,
                    allowTimes: [],
                    startDate: false,
                });

                function formatTime(time) {
                    if (/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/.test(time.from)) {
                        return time.from;
                    }


                    try {
                        const dateObj = new Date(time.from);
                        if (!isNaN(dateObj.getTime())) {
                            return dateObj.toTimeString().substring(0, 5);
                        }
                    } catch (e) {
                        console.error("Date parsing error:", e);
                    }


                    return time;
                }



                $(document).on("click", ".AddBreakTimeBtn", function() {
                    let date = $(this).data("date")
                    let employeeId = $(this).data("employee")
                    let StartTime = $(this).data("start-time")
                    let EndTime = $(this).data("end-time")

                    $("#ModalStartTime").html(`Start Time ${StartTime}`)
                    $("#ModalEndTime").html(`End Time ${EndTime}`)
                    $("#employee_Id").val(employeeId)
                    $("#break_date").val(date)

                    $.ajax({
                        url: '{{ route('hr.GetBreakTime') }}',
                        type: 'GET',
                        data: {
                            date: date,
                            employeeId: employeeId,
                            _token: $('meta[name="csrf-token"]').attr('content'),

                        },
                        dataType: 'json',
                        success: function(response) {
                            data = response["data"];
                            let html = "";
                            let Container = "";
                            data.map(function(item) {
                                html += `<div class="row">
                                        <div class="col-5 d-flex align-items-center pe-0 my-3">
                                            <label class="w-70px">Start Time</label>
                                            <div class="input-group w-125px">
                                                <input required="" type="text" class="input rounded h-25px w-125px datetimepicker" disabled
                                                    value="${formatTime(item.from)}">
                                            </div>
                                        </div>
                                        <div class="col-5 d-flex align-items-center pe-0 my-3">
                                            <label class="w-70px">End Time</label>
                                            <div class="input-group w-125px">
                                                <input required="" type="text" class="input rounded h-25px w-125px datetimepicker" disabled
                                                    value="${formatTime(item.to)}">
                                            </div>
                                        </div>
                                        <div class="col-2 my-3">
                                        </div>
                                    </div>`
                            })
                            Container = `<div class="w-150px">
                            <label class="serviceHeading">Marked Breaks</label>
                        </div> ${html}`
                            $("#BreakContainer").html("");
                            if (data.length) {

                                $("#BreakContainer").html(Container);
                            }
                            $("#addBreak").modal('show')





                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    })
                })

                $("#BreakStoreForm").submit(function(event) {
                    event.preventDefault()
                    var element = $(this);
                    var formData = new FormData(element[0]);
                    $(".breakStoreBtn").prop('disabled', true);

                    $.ajax({
                        url: '{{ route('hr.StoreBreakTime') }}',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        contentType: false,
                        processData: false,
                        cache: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $(".breakStoreBtn").prop('disabled', false);

                            if (response['status'] == true) {
                                $("#addBreak").modal('hide')
                                element[0].reset()
                                location.reload(true)


                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    })

                })

                $("#FilterForm").submit(function(event) {
                    event.preventDefault();
                    $("#customDutiesContainer").html("");


                    let data = {
                        fromDate: $("#fromDate").val(),
                        toDate: $("#toDate").val(),
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    }

                    $.ajax({
                        url: "{{ route('hr.customRangeDuties') }}",
                        type: "GET",
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            if (response['status'] == true) {
                                $("#customDutiesContainer").html(response['view']);
                            } else {
                                let errors = response['errors'];
                                $("#BtnSubmit").prop("disabled", false);
                                $.each(errors, function(key, value) {
                                    let inputField = $(`[id=${key}]`);
                                    inputField.addClass('is-invalid');

                                });
                            }

                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);

                        }
                    })

                })

                $("#ResetButton").on("click", function() {

                    $("#FilterForm")[0].reset();
                    $("#fromDate").val('');
                    $("#toDate").val('');
                    $("#customDutiesContainer").html("");
                })


                function initDateTimePicker(plannedStart, plannedEnd) {

                    $(".datetimepicker-input").datetimepicker({
                        format: 'Y-m-d H:i',
                        step: 5,
                        closeOnDateSelect: true,
                        minDate: plannedStart ? new Date(plannedStart) : false,
                        maxDate: plannedEnd ? new Date(plannedEnd) : false,
                    });

                }

                document.getElementById('arrow-start').addEventListener('click', function() {
                    var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                    var plannedStart = document.querySelector("input[name='planned_start']").value;
                    var plannedEnd = document.querySelector("input[name='planned_end']").value;

                    var plannedStartDate = plannedStart.split(' ')[0];

                    // Compare today's date with the planned start date
                    if (plannedStartDate <= today) {
                        document.getElementById('actual-start').value = plannedStart;
                        document.getElementById('actual-start').disabled = false;

                        // Reinitialize DateTimePicker with the correct range
                        initDateTimePicker(plannedStart, plannedEnd);
                    } else {
                        alert('Start time can only be set for today or earlier..');
                    }
                });


                // Handle Release Time Arrow Button Click
                document.getElementById('arrow-end').addEventListener('click', function() {
                    var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                    var plannedStart = document.querySelector("input[name='planned_start']").value;
                    var plannedEnd = document.querySelector("input[name='planned_end']").value;

                    var plannedStartDate = plannedStart.split(' ')[0];

                    // Compare today's date with the planned start date
                    if (plannedStartDate <= today) {
                        document.getElementById('actual-end').value = plannedEnd;
                        document.getElementById('actual-end').disabled = false; // Enable the actual end field

                        // Reinitialize DateTimePicker with the correct range
                        initDateTimePicker(plannedStart, plannedEnd, '#from', '#to');
                    } else {
                        alert('Release time can only be set for today or earlier.');
                    }

                });

                $(document).on('click', '.MarkedDutyButton', function() {
                    // Get data from the clicked row
                    let rosterId = $(this).data('roster-id');
                    let serviceColor = $(this).data('services-color');
                    let plannedStart = $(this).data('planned-start');
                    let plannedEnd = $(this).data('planned-end');
                    let conditionName = $(this).data('condition-name');
                    let rosterType = $(this).data('roster-type');
                    let serviceName = $(this).data('services-name');
                    let serviceData = $(this).data('service');
                    let terminal = $(this).data('terminal');



                    $("#roster-id").val(rosterId);
                    var ModalTitle = ""
                    let flightTypeData = ""

                    if (serviceData && serviceData.turnaround_service == 1) {
                        flightTypeData = "T"
                    } else if (serviceData && serviceData.departure_service == 1) {
                        flightTypeData = "D"

                    } else if (serviceData && serviceData.arrival_service == 1) {
                        flightTypeData = "A"

                    }

                    if (rosterType == 1) {

                        ModalTitle = `<div class=" p-2 text-white text-center rounded d-flex justify-content-between w-150px"
                            style="padding:0.25rem 0.5rem !important; background-color:${serviceColor};">
                            <span class="d-flex">
                                <span class="IconCircle bg-white h-15px w-15px pt-0 fs-7" style="margin-top:2px">${flightTypeData}</span>
                                <span class="ms-1">${terminal}</span>
                            </span>

                            <span>${serviceName}</span>
                        </div>`
                    } else if (rosterType == 2) {

                        ModalTitle = `<div class="officeDuties py-1 px-2 text-dark text-center rounded d-flex justify-content-start w-150px">


                            <span>${conditionName != '-' ? conditionName : ((conditionName == '-' && serviceName == '-')) ? 'Office Duty' : serviceName}</span>
                        </div>`
                    }

                    $(".inputTimeTitle").html(ModalTitle)
                    // Append data into modal title and planned time inputs


                    // Set Planned Start and End times
                    var PlannedStartTime = plannedStart.replace(/:00$/, '');
                    var PlannedEndTime = plannedEnd.replace(/:00$/, '');
                    $("input[name='planned_start']").val(PlannedStartTime);
                    $("input[name='planned_end']").val(PlannedEndTime);
                    $("#timein").val(plannedStart);

                    function initDateTimePicker(fromElement, toElement) {
                        // Get the value of time_in and convert to a Date object
                        const timeIn = document.getElementById('timein').value;

                        const dateIn = timeIn ? new Date(timeIn) : null;

                        // Initialize the DateTimePicker for "From" and "To"
                        $(fromElement).datetimepicker({
                            format: 'y-M-d H:i',
                            step: 5,
                            closeOnDateSelect: true,
                            minDate: dateIn, // Set minimum date to time_in
                            maxDate: dateIn // Set maximum date to time_in
                        });

                        $(toElement).datetimepicker({
                            format: 'y-M-d H:i',
                            step: 5,
                            closeOnDateSelect: true,
                            minDate: dateIn, // Set minimum date to time_in
                            maxDate: dateIn // Set maximum date to time_in
                        });
                    }

                    // Initialize DateTimePicker for "From" and "To" fields
                    initDateTimePicker('#from', '#to');

                });

                document.querySelector('.storeRosterBtn').addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent the form from submitting normally
                    // Get values from the modal fields
                    var rosterId = document.getElementById('roster-id').value;
                    var actualStart = document.getElementById('actual-start').value;
                    var actualEnd = document.getElementById('actual-end').value;




                    var formData = {
                        roster_id: rosterId,
                        actual_start: actualStart,
                        actual_end: actualEnd,
                    };

                    // Example of sending the data via AJAX (you can customize the URL)
                    $.ajax({
                        url: '/hr/store-my-duties',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Include the CSRF token in the headers
                        },
                        success: function(response) {
                            $('#inputTime').modal('hide');
                            $('#myDuty').trigger('reset');
                            location.reload(true);
                        }

                    });


                });


            })
        </script>
    @endpush

</x-default-layout>
