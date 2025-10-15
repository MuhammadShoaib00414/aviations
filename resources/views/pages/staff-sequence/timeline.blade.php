<style>
    .timeline-groups-text {
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    .timeline-groups-text {
        display: inline-block;
        width: 100%;
        padding: 2px 8px;
    }

    .timeline-groups-text .item-employee,
    .timeline-groups-text .color-green {
        display: inline-block;
        width: 100%;
    }

    .isclone .timeline-axis-grid.timeline-axis-grid-minor {
        height: 27px !important;
    }

    .B-COOR,
    div.timeline-frame div.B-COOR {
        background: #035503 !important;
        border-width: 0 !important;
        padding: 0 !important;
    }

    div.timeline-frame div.C-COOR,
    .C-COOR {
        background: #a18f68;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.ARR-A,
    .ARR-A {
        background: #a14a73;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.GBAG,
    .GBAG {
        background: #92438c;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.SVC-C,
    .SVC-C {
        background: #11545c;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.SVC-C,
    .SPVR {
        background: #441e9e;
        padding: 0 !important;
        border-width: 0 !important;
    }


    div.timeline-frame div.trainingSLA,
    .trainingSLA {
        background: #ff8ca0 !important;
        padding: 0 !important;
        border-width: 0 !important;
    }

    .tooltip-wrapper {
        display: flex;
        position: relative;
        height: 32px;
        align-items: center;
    }

    .tooltip-trigger {
        cursor: pointer;
        outline: none;
        margin-left: 10px;
        min-width: 20px;
        border-radius: 20px;
        border: 1px solid #ddd;
        width: 20px;
        height: 20px;
        line-height: 10px;
        transform: scale(0.7);
    }

    .show-tooltip .tooltip-content {
        display: inline-block;
    }

    .tooltip-content {
        /* visibility: hidden; */
        /* opacity: 0; */
        display: none;
        position: absolute;
        padding: 3px 6px;
        background: #b0cef9;
        color: #080808;
        border-radius: 6px;
        transition: opacity 0.3s ease;
        white-space: normal;
        font-size: 10px;
        z-index: 1;
        pointer-events: none;
        min-width: 100%;
    }

    .BREAK,
    div.timeline-frame div.BREAK {
        background: #b52950 !important;
        border-width: 0 !important;
        padding: 0 !important;
    }

    .OFFICEDUTY,
    div.timeline-frame div.OFFICEDUTY {
        background: #70b700 !important;
        border-width: 0 !important;
        padding: 0px 8px !important;
    }

    .RT,
    div.timeline-frame div.RT {
        background: #e8c900 !important;
        border-width: 0 !important;
        padding: 0 !important;
    }

    .TRAVEL,
    div.timeline-frame div.TRAVEL {
        background: #bb5700 !important;
        border-width: 0 !important;
        padding: 0 !important;
    }

    .not-available {
        background-color: #ffc700 !important;
        border-width: 0 !important;
        padding: 0 !important;
        padding-left: 8px !important;
    }

    /* 👉 IMPORTANT: hover to show tooltip

.tooltip-wrapper .tooltip-trigger:hover + .tooltip-content {
  visibility: visible;
  opacity: 1;
  pointer-events: auto;
} */

    /* Tooltip positioning */
    .tooltip-top {
        bottom: 95%;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Arrow */
    .tooltip-content::after {
        content: "";
        position: absolute;
        border-width: 5px;
        border-style: solid;
    }

    .tooltip-top::after {
        top: 100%;
        left: 94%;
        transform: translateX(-50%);
        border-color: #b0cef9 transparent transparent transparent;
    }

    div.timeline-frame div.leave,
    .leave {
        background: rgb(231 127 127);
        padding: 0 !important;
        border-width: 0 !important;
        padding-left: 8px !important;
    }

    .current-date2 {
        background-color: #016064d6 !important;
        color: white !important;
    }

    .calendar-table .available {
        background: white !important;
    }

    /* Modal background */
    #loaderModal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    /* Content box */
    .loader-content {
        background: #fff;
        padding: 30px 40px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        animation: popIn 0.4s ease;
    }

    /* Circle progress */
    .circular-progress {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: conic-gradient(#0d6efd 0deg, #c0c0c0 0deg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        position: relative;
        box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.05);
    }

    /* Progress text */
    #progressValue {
        position: absolute;
        font-size: 20px;
        font-weight: 600;
        color: #ffffff;
    }

    /* Sub text */
    .loader-text {
        font-size: 16px;
        color: #555;
        margin-top: 10px;
        letter-spacing: 0.3px;
    }

    /* Pop animation */
    @keyframes popIn {
        0% {
            transform: scale(0.9);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    function handleTooltip() {
        document.querySelectorAll('.tooltip-trigger').forEach(button => {
            button.addEventListener('mouseup', function(e) {
                e.stopPropagation(); // prevent drag conflict

                const wrapper = this.closest('.tooltip-wrapper');
                wrapper.classList.toggle('show-tooltip');
            });
        });
    };
</script>
<div id="loaderModal" style="display:none;">
    <div class="loader-content">
        <div class="circular-progress">
            <span id="progressValue">0%</span>
        </div>
        <p class="loader-text" id="loaderText"></p>
    </div>
</div>
<div class="flight_watch_container">
    <div id="form_and_time_container" class="mb-0">
        <div id="time_container" class="text-center">
            <span class="timeNow">Today: {{ date('D, d M y') }}</span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
            </h4>
        </div>
        <div style="border: 1px solid #016064d6;padding: 10px;margin-left: 0;margin-right: 0;align-items:center;">
            <div class="row justify-content-between rounded">
                <div class="col-lg-3 col-sm-12 d-flex">
                    <div class="upperDateCol mt-1">
                        <form method="GET" action="{{ url()->current() }}" id="go_to_date_form" class="form-inline">
                            <div class="input-group input-group-sm upperDate">
                                <span class="input-group-text nextBtn"style="background: #016064d6 !important">
                                    <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>

                                <input
                                    class="form-control w-90px mw-lg-175px w-md-175px  px-0 border border-dark border-opacity-50 dateFilter dateRangeFilter"
                                    value="{{ date('d-M-Y') }}" style="margin:0px;text-align: center;" type="text">
                                {{-- <input
                                class="form-control w-90px w-lg-75px w-md-100px  ps-1 pe-0 border border-dark border-opacity-50 dateFilter"
                                value="{{ date('d-M-Y') }}" style="margin:0px;text-align: center;" type="text"> --}}

                                <span class="input-group-text rounded-end nextBtn"
                                    style="background: #016064d6 !important">
                                    <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                        {!! getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light') !!}
                                    </button>
                                </span>
                                <button id="btn_go_to_date" class="btn submitBtn btn-sm ms-1 h-35px" type="submit"
                                    style="background: #016064d6 !important" value="submit">Submit</button>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="col-lg-6 col-sm-12 displaynone">
                    <div class="d-flex flex-row weeklyDates">
                        <div class="d-flex gap-3 justify-content-center align-items-center flex-grow-1">
                            @foreach ($dates as $date)
                                <div class="p-2 text-center text-nowrap {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date2 h-40px py-3' : 'h-35px' }}"
                                    style="background-color:#01606421;border-radius:5px; border:1px solid #016064d6; {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'margin: 0 25px !important' : '' }}">
                                    <a href="#" class="custom_date_selector" id="{{ $date }}"
                                        style="color:#016064d6">
                                        <p class="m-0 p-0 fw-bold">{{ $date }}</p>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class=" col-lg-3 my-2 col-sm-6 d-flex justify-content-end">

                </div>
            </div>
            {{-- <div class="row justify-content-end">

            </div> --}}
        </div>
    </div>
    <div class="row align-items-center align-self-center">
        <div class=" col-lg-5 my-2 col-sm-6 d-flex float-end">
        </div>
        <div class="col-lg-2 my-2 col-sm-6 d-flex justify-content-between align-items-center">

            <!-- <button id="resetCopy" type="submit" class="submitButton h-30px submitButton-red d-flex align-items-center">
    Reset <i class="fa-solid fa-copy ms-2"></i>
  </button>    -->
            <div></div>

            <select id="timeline_range" name="timeline_range"
                class="form-control shadow-none w-115px px-2 py-1 border-0 border-top-0">
                <option value="12">12 Hours View</option>
                <option value="16">16 Hours View</option>
                <option value="24" selected>24 Hours View</option>
            </select>

            <div></div>
        </div>
        <div class=" col-lg-5 my-2 col-sm-6">
            <div class=" d-flex justify-content-end mt-2">
                <div class="w-100px mx-1"></div>
                <div class="input-group w-100px mx-1">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder=""
                        data-allow-clear="true" id="airline" multiple="multiple">
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}" class="airline-option"
                                data-icao="{{ empty($airline->icao) ? '' : $airline->icao }}"
                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"
                                data-full-name="{{ $airline->full_name }}">
                                <span>{{ $airline->full_name }}</span>
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airline/Operator</label>
                </div>

                <div class="input-group w-100px mx-1">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder=""
                        data-allow-clear="true" id="group_id" multiple="multiple">
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" class="group-option">
                                {{ $department->abbr }}
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Department</label>
                </div>

                <div class="input-group w-100px ms-1">
                    <select autocomplete="off" class="input rounded h-25px" data-close-on-select="false" id="airport">
                        <option value="" disabled>Select Airport</option>
                        @foreach ($airports as $index => $airport)
                            <option value="{{ $airport->id }}" class="airport-option"
                                data-icao="{{ $airport->icao_code ?? 'X' }}"
                                data-iata="{{ $airport->iata_code ?? 'X' }}" {{ $index === 0 ? 'selected' : '' }}>
                                <span>{{ $airport->iata_code ?? 'X' }}</span> |
                                <span>{{ $airport->icao_code ?? 'X' }}</span>
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airport</label>
                </div>
            </div>
            <div class=" d-flex justify-content-end">
                <!-- Group Flight Checkbox -->


                <!-- Generate Button -->
                {{-- <button id="reset" type="submit"
                    class="submitButton h-30px d-flex justify-content-center align-items-center mx-1 w-100px">
                    Reset
                </button> --}}
                <button id="autoGenerate" type="submit"
                    class="submitButton h-30px d-flex justify-content-center align-items-center mx-1 w-100px">
                    Staff Planning
                </button>

                <button id="autoEmployee" type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-center align-items-center mx-1 w-100px">
                    Allocate Staff
                </button>

                <button id="publishData" type="submit"
                    class="submitButton h-30px d-flex justify-content-center align-items-center mx-1 w-100px">
                    Publish
                </button>

                <button type="button"
                    class="submitButton h-30px submitButton-info d-flex justify-content-center align-items-center ms-1 me-0 w-100px"
                    data-bs-toggle="modal" id="getEmpDetail" data-bs-target="#empDetailsModal">
                    Emp Details
                </button>
            </div>
        </div>
    </div>
    {{-- <div id="fleetwatch_message_block" style="clear: both"></div> --}}
    <div id="timeline-container">

        <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%;"></div>
    </div>
    <div class="col-sm-12 d-flex justify-content-center">
        <span
            class="color_item flight_color w-50px ADMN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ADMN</span>
        <span
            class="color_item flight_color w-50px CKIN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">CKIN</span>
        <span
            class="color_item flight_color w-50px GATE h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">GATE</span>
        <span
            class="color_item flight_color w-50px TRC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TRC</span>
        <span
            class="color_item flight_color w-50px LOFO h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">LOFO</span>
        <span
            class="color_item flight_color w-50px SPVR h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SPVR</span>
        <span
            class="color_item flight_color w-50px SECS h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SECS</span>
        <span
            class="color_item flight_color w-50px TKTG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TKTG</span>
        <span
            class="color_item flight_color w-50px TURN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TURN</span>
        <span
            class="color_item flight_color w-50px LDCL h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">LDCL</span>
        <span
            class="color_item flight_color w-50px DOCC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">DOCC</span>
        <span
            class="color_item flight_color w-50px AUX h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">AUX</span>
        <span
            class="color_item flight_color w-50px MAAS h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">MAAS</span>
        <span
            class="color_item flight_color w-50px SECG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SECG</span>
        <span
            class="color_item flight_color w-50px CSD h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">CSD</span>
        <span
            class="color_item flight_color w-50px FDOC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">FDOC</span>
        <span
            class="color_item flight_color w-50px OCC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">OCC</span>
        {{-- <span class="color_item flight_color w-50px GHBG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">GHBG</span> --}}
        <span
            class="color_item flight_color w-50px ASVC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ASVC</span>
        <span
            class="color_item flight_color w-50px WOUT h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">WOUT</span>
        <span
            class="color_item flight_color w-50px QHOST h-25px text-center text-white fs-7 me-0 rounded mt-2 d-flex justify-content-center align-items-center"
            style="background-color: #3558be">OTHER</span>
    </div>
    <div class="clearfix"></div>
    <hr class="my-3">
</div>


<div class="modal fade" id="confirmModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Confirmation
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="confirmModalMessage">
                Are you sure?
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="submitButton h-30px submitButton-red d-flex justify-content-center w-50px align-items-center"
                    id="confirmNoBtn" data-bs-dismiss="modal">No</button>
                <button type="button"
                    class="submitButton h-30px submitButton-green d-flex justify-content-center w-50px align-items-center"
                    id="confirmYesBtn">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Unassigned Rows Modal -->
<div class="modal fade" id="unassignedModal" data-bs-backdrop="false" data-bs-keyboard="true" role="dialog"
    aria-labelledby="unassignedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold"> <img class="py-2 px-1"
                        src="{{ asset('assets/media/modal-icon.png') }}" height="35px"> Unassigned Rows </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>The following rows could not be assigned:</p>
                <table class="table table-bordered tableStandard">
                    <thead>
                        <tr>
                            <th class="align-middle">Row</th>
                            <th class="align-middle">Total Hours</th>
                            <th class="align-middle">Best Possible Employee</th>
                            <th class="align-middle">Matched Services</th>
                            <th class="align-middle">Missing Services</th>
                        </tr>
                    </thead>
                    <tbody id="unassignedRowsBody"> <!-- Data will be inserted here --> </tbody>
                </table>
            </div>
            <div class="modal-footer"> <button type="button"
                    class="submitButton h-30px submitButton d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal">Close</button> </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="empDetailsModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="empDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="empDetailsModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Employee Details
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Head Count Required:</strong> 20</li>
                    <li class="list-group-item"><strong>Available Employees Count:</strong> 15</li>
                    <li class="list-group-item"><strong>Employee Leave Count:</strong> 3</li>
                    <li class="list-group-item"><strong>Employee Not Available Count:</strong> 2</li>
                    <li class="list-group-item"><strong>Employee Day Off Count:</strong> 4</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="singleEmployeeModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="singleEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="singleEmployeeModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Details
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Shift Duty Hours:</strong> <span id="dutyHour"></span></li>
                    <li class="list-group-item"><strong>Working Hours:</strong> <span id="workingHour"></span></li>
                    <li class="list-group-item"><strong>Wastage Time:</strong> <span id="wastageTime"></span></li>
                    <li class="list-group-item"><strong>Break Time:</strong> <span id="breakTime"></span></li>
                    <li class="list-group-item"><strong>Rest Period:</strong> <span id="restPeriod"></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Publish Confirmation Modal -->
<div class="modal fade" id="publishConfirmModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="publishConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="publishConfirmModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">Confirm
                    Publish
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p>Are you sure you want to publish this roster?</p>
            </div>
            <div class="modal-footer justify-content-end p-4">
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="submitButton submitButton-green w-90px" id="confirmPublishBtn">Yes,
                    Publish</button>
            </div>
        </div>
    </div>
</div>
<!-- Confirmation Modal -->
<div class="modal fade" id="rosterConfirmModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="rosterConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="UnEmployeeModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Confirm Roster Generation
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">Do you want to bring the existing roster or make a new roster?</p>
            </div>
            <div class="modal-footer justify-content-end p-4">
                <button type="button" class="submitButton w-150px" id="bringRosterBtn">Bring Existing
                    Roster</button>
                <button type="button" class="submitButton submitButton-green w-125px" id="freshRosterBtn">Make New
                    Roster</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="UnEmployeeModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="UnEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="UnEmployeeModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Details
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Rest Period:</strong> <span id="UnEmpRestPeriod"></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="singleLineModal" data-bs-backdrop="false" data-bs-keyboard="true"
    aria-labelledby="singleLineModalLabel" aria-hidden="true">
    <div class="modal-dialog min-w-500px">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-bold" id="singleLineModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Details
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>Duty Hours:</strong> <span id="lineDutyHour"></span></li>
                    <li class="list-group-item"><strong>Working Hours:</strong> <span id="lineWorkingHour"></span>
                    </li>
                    <li class="list-group-item"><strong>Wastage Time:</strong> <span id="lineWastageTime"></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.flight_details_popup')
<!-- FullCalendar CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/index.global.min.css" rel="stylesheet" />

<!-- FullCalendar JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/index.global.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"
    integrity="sha512-mh+AjlD3nxImTUGisMpHXW03gE6F4WdQyvuFRkjecwuWLwD2yCijw4tKA3NsEFpA1C3neiKhGXPSIGSfCYPMlQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

@push('scripts')
    <script type="text/javascript">
        function guidGenerator() {
            var randLetter = String.fromCharCode(65 + Math.floor(Math.random() * 26));
            return randLetter + Date.now();
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var flight_with_icao = null;

        $(function() {
            document.getElementById('timeline_range').value = staff_timeline_range;

            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            $('.datetimepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            var utcMoment = moment.utc();
            let start = moment();
            let end = moment();
            // $(".dateFilter").daterangepicker({
            //     format: 'Y-m-d',
            //     startDate: start,
            //     // endDate: end,

            //     isInvalidDate: function(date) {
            //         // ✅ Correct way to access daterangepicker instance
            //         const picker = $(".dateFilter").data('daterangepicker');
            //         if (picker && picker.startDate) {
            //             const diffDays = date.diff(picker.startDate, 'days');
            //             return diffDays > 7;
            //         }
            //         return false;
            //     }
            // });

            $(".dateFilter").daterangepicker({
                format: 'DD-MMM-YYYY',
                startDate: start,
                endDate: start,
                autoApply: false,
                // showDropdowns: true,
                locale: {
                    format: 'DD-MMM-YYYY' // ✅ Yeh important hai
                },
            });

            $(".dateFilter").on('apply.daterangepicker', function(ev, picker) {
                const diffDays = picker.endDate.diff(picker.startDate, 'days');

                if (diffDays > 6) {
                    renderFlasher("error", "Error", "The maximum allowed date range is 7 days");

                    const maxEndDate = picker.startDate.clone().add(6, 'days');
                    $(this).data('daterangepicker').setEndDate(maxEndDate);
                    $(this).val(picker.startDate.format('DD-MMM-YYYY') + ' - ' + maxEndDate.format(
                        'DD-MMM-YYYY'));

                    return false;
                }


            });

            // $('.dateFilter').datetimepicker({
            //     format: 'd-M-Y',
            //     timepicker: false
            // });

            var inputDate = $(".dateFilter").val();


            $('#airline').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption
            });

            $('#group_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatGroupOption,
                templateSelection: formatGroupOption
            });

            $('#airport').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportOption,
                minimumResultsForSearch: -1
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            function formatGroupOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="group-option">' + option.text + '</div>'
                );
                return $option;
            }

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                    '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                    '</div>'
                );
                return $option;
            }

            $(document).on('click', '.api-line-data-get', function() {
                let row = $(this).data('id');
                let airport_id = $(this).data('airport_id');
                let date = $(this).data('date');
                let associate = $(this).data('associate');
                console.log(row, airport_id, date);

                $.ajax({
                    url: '/api/staff-sequence-get-employee-row-data',
                    method: 'GET',
                    data: {
                        row: row,
                        airport_id: airport_id,
                        date: date,
                        associate: associate,
                    },
                    success: function(response) {
                        console.log(response);

                        // ✅ Fill modal data dynamically
                        $('#dutyHour').text(response.total_hours ? response.total_hours : "");
                        $('#workingHour').text(response.working_hour ? response.working_hour :
                            "");
                        $('#wastageTime').text(response.total_gap ? response.total_gap : "");
                        $('#breakTime').text(response.break_minutes ? response.break_minutes +
                            " mins" : "");
                        $('#restPeriod').text(response.periodDutyHours ? response
                            .periodDutyHours : "");

                        // ✅ Show modal
                        $('#singleEmployeeModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.un-employee-modal', function() {
                let id = $(this).data('id');
                let airport_id = $(this).data('airport_id');
                let date = $(this).data('date');

                $.ajax({
                    url: '/api/staff-sequence-get-unassigned-employee-row-data',
                    method: 'GET',
                    data: {
                        id: id,
                        airport_id: airport_id,
                        date: date,
                    },
                    success: function(response) {
                        console.log(response);

                        // ✅ Fill modal data dynamically

                        $('#UnEmpRestPeriod').text(response.periodDutyHours ? response
                            .periodDutyHours : "");

                        // ✅ Show modal
                        $('#UnEmployeeModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });

            jQuery('#getEmpDetail').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val().split(' - ')[0];
                if (airport_id) {
                    $('#loader').show()
                    $.ajax({
                        url: "{{ url('api/staff-sequence-get-emp-details') }}",
                        method: 'post',
                        data: {
                            'airport_id': airport_id,
                            'date': date,
                        },
                        success: function(data) {
                            let list = `
                                <li class="list-group-item"><strong>Total Employee:</strong> ${data.total_employee}</li>
                                <li class="list-group-item"><strong>Head Count Required:</strong> ${data.head_count_required}</li>
                                <li class="list-group-item"><strong>Available Employee Count:</strong> ${data.total_available}</li>
                                <li class="list-group-item"><strong>Employee Leave Count:</strong> ${data.leave_count}</li>
                                <li class="list-group-item"><strong>Employee Not Available Count:</strong> ${data.not_available_count}</li>
                                <li class="list-group-item"><strong>Employee Day Off Count:</strong> ${data.day_off_count}</li>
                            `;
                            $('#empDetailsModal .list-group').html(list);
                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            var group_id = jQuery('#group_id').val();

                            customMethod(inputDate, airlines, airport, group_id);
                            // toastr.success("Success", response.message, 'Success');
                            renderFlasher(
                                'success', // Type (success/error/warning/info)
                                'Success', // Title
                                `${response.message}` // Message
                            );
                            $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add draff ";
                            renderFlasher(
                                'error',
                                'Error',
                                errorMessage
                            );
                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            jQuery('#airline').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            jQuery('#saveDraff').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val();
                if (airport_id) {
                    $('#loader').show()
                    $.ajax({
                        url: "{{ url('api/staff-sequence-draff') }}",
                        method: 'post',
                        data: {
                            'airport_id': airport_id,
                            'date': date,
                        },
                        success: function(data) {
                            $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add draff ";
                            renderFlasher(
                                'error',
                                'Error',
                                errorMessage
                            );
                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            jQuery('#publishData').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val().split(' - ')[0];
                let endDate = $('.dateFilter').val().split(' - ')[1] ? $('.dateFilter').val().split(' - ')[
                    1] : $('.dateFilter').val().split(' - ')[0];

                if (!airport_id) {
                    // toastr.error("Error", "Please select an airport first", MESSAGE_ERROR);
                    renderFlasher('error', 'Error', `Please select an airport first.`);
                    return;
                }

                $('#publishConfirmModal').modal('show');

                $('#confirmPublishBtn').off('click').on('click', function() {
                    $('#publishConfirmModal').modal('hide');
                    $('#loaderText').text('Publishing roster...');
                    // $('#loader').show();
                    let fakeInterval = startModalLoader("01-Oct-2025", "15-Oct-2025", {
                        speedMap: [{
                            range: [1, 10],
                            time: 30
                        }, {
                            range: [1, 20],
                            time: 40
                        }, {
                            range: [21, 40],
                            time: 60
                        }],
                        defaultTime: 200
                    });
                    $.ajax({
                        url: '{{ route('admin.staffSequencePublishData') }}',
                        method: 'post',
                        data: {
                            'airport_id': airport_id,
                            'date': date,
                            'endDate': endDate,
                        },
                        success: function(data) {
                            finishModalLoader(fakeInterval);

                            $('#loader').hide();

                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            var group_id = jQuery('#group_id').val();

                            customMethod(inputDate, airlines, airport, group_id);

                            renderFlasher('success', 'Success', `Roster published.`);
                        },
                        error: function(xhr) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON
                                .message ?
                                xhr.responseJSON.message : "Failed to publish roster";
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
            // jQuery('#publishData').on('click', function() {
            //     let airport_id = $('#airport').find(":selected").val();
            //     let date = $('.dateFilter').val();
            //     if (airport_id) {
            //         $('#loader').show()
            //         $.ajax({
            //             url: '{{ route('admin.staffSequencePublishData') }}',
            //             method: 'post',
            //             data: {
            //                 'airport_id': airport_id,
            //                 'date': date,
            //             },
            //             success: function(data) {
            //                 $('#loader').hide();
            //                 var inputDate = $(".dateFilter").val();
            //                 var airlines = '';
            //                 var airport = jQuery('#airport').val();
            //                 var group_id = jQuery('#group_id').val();

            //                 customMethod(inputDate, airlines, airport, group_id);

            //                 renderFlasher(
            //                     'success', // Type (success/error/warning/info)
            //                     'Success', // Title
            //                     `Roster published.` // Message
            //                 );
            //             },
            //             error: function(xhr, status, error) {
            //                 $('#loader').hide();
            //                 var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
            //                     xhr.responseJSON.message : "Failed to add draff ";
            //                 toastr.error("Error", errorMessage, MESSAGE_ERROR);
            //             }
            //         });
            //     }
            // });


            jQuery('#autoAssign').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val();
                if (airport_id) {
                    $('#loader').show()
                    $.ajax({
                        url: "{{ url('api/staff-sequence-auto-assign') }}",
                        method: 'post',
                        data: {
                            'airport_id': airport_id,
                            'date': date,
                        },
                        success: function(data) {
                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            var group_id = jQuery('#group_id').val();

                            customMethod(inputDate, airlines, airport, group_id);
                            // toastr.success("Success", response.message, 'Success');
                            renderFlasher(
                                'success', // Type (success/error/warning/info)
                                'Success', // Title
                                `${response.message}` // Message
                            );
                            $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add draff ";
                            renderFlasher(
                                'error',
                                'Error',
                                errorMessage
                            );
                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });
            jQuery('#autoGenerate').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let airline_id = $('#airline').val();
                let group_id = jQuery('#group_id').val();
                let flight_group = jQuery('#groupFlight').is(':checked') ? 1 : 0;
                let dates = $('.dateFilter').val().split(' - ');
                var startDate = new Date(dates[0]);
                formattedStartDate = formatDate(startDate)
                startDate = moment(formattedStartDate).format("DD-MMM-YYYY");
                let endDate = dates[1] ? new Date(dates[1]) : new Date(dates[0])
                formattedEndDate = formatDate(endDate)
                endDate = moment(formattedEndDate).format("DD-MMM-YYYY");

                if (!airport_id) {
                    renderFlasher('error', 'Error', "Please select an airport first");
                    return;
                }

                // $('#loader').show();

                // Step 1: Check if roster already exists
                $.ajax({
                    url: "{{ url('api/check-staff-sequence') }}",
                    method: 'post',
                    data: {
                        'airport_id': airport_id,
                        'group_id': group_id,
                        'date': startDate,
                        'endDate': endDate,
                        'airline_id': airline_id,
                    },
                    success: function(response) {
                        $('#loader').hide();

                        if (response.exists) {
                            // Step 2: If roster exists → show modal (ask user: bring or fresh)
                            $('#rosterConfirmModal').modal('show');

                            $('#bringRosterBtn, #freshRosterBtn').off('click').on('click',
                                function() {
                                    let roster_type = ($(this).attr('id') ===
                                        'bringRosterBtn') ? 'bring' : 'fresh';

                                    $('#rosterConfirmModal').modal('hide');
                                    generateRoster(airport_id, airline_id, group_id,
                                        flight_group, dates, roster_type);
                                });
                        } else {
                            // Step 3: No roster → directly create fresh roster
                            generateRoster(airport_id, airline_id, group_id, flight_group,
                                dates,
                                'fresh');
                        }

                    },
                    error: function(xhr) {
                        $('#loader').hide();
                        var errorMessage = xhr.responseJSON?.message ??
                            "Failed to check roster";
                        renderFlasher('error', 'Error', errorMessage);
                    }
                });
            });
            let loaderInterval = null;

            function startModalLoader(startDate, endDate, config = {}) {
                $('#loaderModal').fadeIn();
                let progressValue = $('#progressValue');
                let progress = 0;

                // calculate days difference
                let start = moment(startDate, "DD-MMM-YYYY");
                let end = moment(endDate, "DD-MMM-YYYY");
                let days = end.diff(start, 'days') + 1;

                // default config (can be overridden when calling function)
                let speedMap = config.speedMap || [{
                        range: [1, 2],
                        time: 50
                    }, // 1–2 days → very fast
                    {
                        range: [3, 5],
                        time: 100
                    }, // 3–5 days → fast
                    {
                        range: [6, 9],
                        time: 250
                    }, // 6–9 days → medium
                    {
                        range: [10, 15],
                        time: 300
                    } // 10–30 days → slow
                ];

                // fallback interval if no range matches
                let intervalTime = config.defaultTime || 400;
                // find matching interval from speedMap
                for (let s of speedMap) {
                    if (days >= s.range[0] && days <= s.range[1]) {
                        intervalTime = s.time;
                        break;
                    }
                }
                console.log(intervalTime);

                // run the loader
                loaderInterval = setInterval(() => {
                    if (progress < 95) {
                        progress += 1;
                        if (progress > 95) progress = 95;

                        let deg = (progress / 100) * 360;
                        $('.circular-progress').css(
                            'background',
                            `conic-gradient(#0d6efd ${deg}deg, #e6e6e6 ${deg}deg)`
                        );
                        progressValue.text(progress + '%');
                    }
                }, intervalTime);
            }

            function finishModalLoader() {
                if (loaderInterval) {
                    clearInterval(loaderInterval);
                    loaderInterval = null;
                }

                // Animate quickly to 100
                let currentProgress = parseInt($('#progressValue').text());
                let progress = currentProgress;
                let step = (100 - currentProgress) / 10;

                let anim = setInterval(() => {
                    progress += step;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(anim);

                        // update UI and fade out
                        $('.circular-progress').css(
                            'background',
                            `conic-gradient(#0d6efd 360deg, #e6e6e6 0deg)`
                        );
                        $('#progressValue').text('100%');

                        $('#loaderModal').fadeOut('fast');
                    } else {
                        let deg = (progress / 100) * 360;
                        $('.circular-progress').css(
                            'background',
                            `conic-gradient(#0d6efd ${deg}deg, #e6e6e6 ${deg}deg)`
                        );
                        $('#progressValue').text(Math.floor(progress) + '%');
                    }
                }, 30);
            }








            // Separate function for generating roster
            function generateRoster(airport_id, airline_id, group_id, flight_group, dates, roster_type) {
                // $('#loader').show();
                let date = dates[0];
                let endDate = dates[1] ? dates[1] : dates[0];
                $('#loaderText').text('Generating roster...');
                let fakeInterval = startModalLoader(date, endDate, {
                    speedMap: [{
                            range: [1, 3],
                            time: 120
                        }, //for minimum Range
                        {
                            range: [4, 7],
                            time: 340
                        },
                        {
                            range: [8, 20],
                            time: 580
                        },
                        {
                            range: [21, 40],
                            time: 420
                        } //for Maximum Range
                    ],
                    defaultTime: 200
                });
                $.ajax({
                    url: "{{ url('api/staff-sequence-auto-generate') }}",
                    method: 'post',
                    data: {
                        'airport_id': airport_id,
                        'group_id': group_id,
                        'date': date,
                        'endDate': endDate,
                        'flight_group': flight_group,
                        'airline_id': airline_id,
                        'roster_type': roster_type,
                    },
                    success: function(data) {
                        finishModalLoader(fakeInterval);

                        var inputDate = $(".dateFilter").val();
                        var airlines = jQuery('#airline').val();
                        var airport = jQuery('#airport').val();
                        var group_id = jQuery('#group_id').val();

                        customMethod(inputDate, airlines, airport, group_id);
                        renderFlasher('success', 'Success',
                            `Staff Planning has been generated successfully`);
                        $('#loader').hide();

                    },
                    error: function(xhr) {
                        $('#loader').hide();
                        var errorMessage = xhr.responseJSON?.message ?? "Failed to add draft";
                        renderFlasher('error', 'Error', errorMessage);
                    }
                });
            }
            // jQuery('#autoGenerate').on('click', function() {
            //     let airport_id = $('#airport').find(":selected").val();
            //     let airline_id = $('#airline').val();
            //     let group_id = jQuery('#group_id').val();
            //     let flight_group = jQuery('#groupFlight').is(':checked') ? 1 : 0;
            //     let date = $('.dateFilter').val();

            //     if (!airport_id) {
            //         renderFlasher(
            //             'error',
            //             'Error',
            //             "Please select an airport first"
            //         );
            //         // toastr.error("Error", "Please select an airport first", MESSAGE_ERROR);
            //         return;
            //     }

            //     $('#rosterConfirmModal').modal('show');

            //     $('#bringRosterBtn, #freshRosterBtn').off('click').on('click', function() {
            //         let roster_type = ($(this).attr('id') === 'bringRosterBtn') ? 'bring' : 'fresh';

            //         $('#rosterConfirmModal').modal('hide');
            //         $('#loader').show();

            //         $.ajax({
            //             url: "{{ url('api/staff-sequence-auto-generate') }}",
            //             method: 'post',
            //             data: {
            //                 'airport_id': airport_id,
            //                 'group_id': group_id,
            //                 'date': date,
            //                 'flight_group': flight_group,
            //                 'airline_id': airline_id,
            //                 'roster_type': roster_type,
            //             },
            //             success: function(data) {
            //                 var inputDate = $(".dateFilter").val();
            //                 var airlines = '';
            //                 var airport = jQuery('#airport').val();
            //                 var group_id = jQuery('#group_id').val();

            //                 customMethod(inputDate, airlines, airport, group_id);
            //                 renderFlasher('success', 'Success',
            //                     `Staff Planning has been generated successfully`);
            //                 $('#loader').hide();
            //             },
            //             error: function(xhr) {
            //                 $('#loader').hide();
            //                 var errorMessage = xhr.responseJSON && xhr.responseJSON
            //                     .message ?
            //                     xhr.responseJSON.message : "Failed to add draft";
            //                 renderFlasher(
            //                     'error',
            //                     'Error',
            //                     errorMessage
            //                 );
            //             }
            //         });
            //     });
            // });

            jQuery('#autoEmployee').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val().split(' - ')[0];
                let endDate = $('.dateFilter').val().split(' - ')[1] ? $('.dateFilter').val().split(' - ')[
                    1] : $('.dateFilter').val().split(' - ')[0]
                let group_id = jQuery('#group_id').val();

                if (airport_id) {
                    $('#loaderText').text('Allocating employee...');
                    let fakeInterval = startModalLoader(date, endDate, {
                        speedMap: [{
                                range: [1, 3],
                                time: 20
                            }, //for minimum Range
                            {
                                range: [4, 7],
                                time: 40
                            },
                            {
                                range: [8, 20],
                                time: 80
                            },
                            {
                                range: [21, 40],
                                time: 120
                            } //for Maximum Range
                        ],
                        defaultTime: 200
                    });
                    // $('#loader').show()
                    $.ajax({
                        url: "{{ url('api/staff-sequence-auto-employee') }}",
                        method: 'post',
                        data: {
                            'airport_id': airport_id,
                            'date': date,
                            'endDate': endDate,
                            'group_id': group_id,
                        },
                        success: function(response) {
                            finishModalLoader(fakeInterval);

                            $('#loader').hide();
                            const totalUnassignedRows = Object.values(response.unassigned_rows)
                                .reduce((total, dateRows) =>
                                    total + dateRows.length, 0
                                );

                            console.log(response.unassigned_rows);
                            console.log(response.unassigned_rows.length >
                                0);
                            if (totalUnassignedRows) {
                                let rowsHtml = '';

                                Object.entries(response.unassigned_rows).forEach(function([date,
                                    data
                                ]) {
                                    // Date row add karein
                                    rowsHtml += `
                                                <tr>
                                                    <td colspan="5" style="background-color: #f8f9fa; font-weight: bold;">Date: ${date}</td>
                                                </tr>
                                        `;

                                    // Har date ke unassigned rows add karein
                                    data.forEach(function(row) {
                                        rowsHtml += `
                                                    <tr>
                                                        <td>${row.row}</td>
                                                        <td>${row.total_hours}</td>
                                                        <td>${row.best_possible_employee || 'N/A'}</td>
                                                        <td>${row.matched_services_count}</td>
                                                        <td>${Array.isArray(row.missing_services) ? row.missing_services.join(', ') : row.missing_services}</td>
                                                    </tr>
                                        `;
                                    });
                                });

                                $('#unassignedRowsBody').html(rowsHtml);
                                $('#unassignedModal').modal('show');
                            }
                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            var group_id = jQuery('#group_id').val();

                            customMethod(inputDate, airlines, airport, group_id);

                            renderFlasher(
                                'success', // Type (success/error/warning/info)
                                'Success', // Title
                                `Assignment completed successfully.` // Message
                            );
                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add draff ";
                            renderFlasher(
                                'error',
                                'Error',
                                errorMessage
                            );
                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            // jQuery('#resetCopy').on('click', function() {
            //     selectedIds = [];
            //     console.log("selectedIds", selectedIds)
            // })

            jQuery('#resetDraff').on('click', function() {
                let airport_id = $('#airport').find(":selected").val();
                let date = $('.dateFilter').val();
                if (airport_id) {
                    $('#loader').show()
                    $.ajax({
                        url: "{{ url('api/staff-sequence/create-staff-sequence') }}",
                        method: 'get',
                        data: {
                            'airport_id': airport_id,
                            'start_date': date,
                        },
                        success: function(data) {
                            var inputDate = $(".dateFilter").val();
                            var airlines = jQuery('#airline').val();
                            var airport = jQuery('#airport').val();
                            var group_id = jQuery('#group_id').val();

                            customMethod(inputDate, airlines, airport, group_id);
                            $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add draff ";
                            renderFlasher(
                                'error',
                                'Error',
                                errorMessage
                            );
                            // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            jQuery('#group_id').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            jQuery('#airline').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery(this).val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id)
            });

            jQuery('#group_id').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery(this).val();
                customMethod(inputDate, airlines, airport, group_id);
                document.cookie = "staff_timelineGroup=" + (Array.isArray(group_id) ? group_id.join(',') :
                    group_id) + ";path=/";
            });

            jQuery('#airport').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airport = jQuery(this).val();
                var airlines = jQuery('#airline').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id);
                document.cookie = "staff_timelineAirport=" + airport + ";path=/";
            });

            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id);
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                jQuery('.custom_date_selector').parent().removeClass('current-date2');
                jQuery(this).parent().addClass('current-date2');
                let selected_date = jQuery(this).attr('id');
                let currentDate = new Date(selected_date);
                let formatedDate = formatDate(currentDate);
                $('.dateFilter').val(
                    `${moment(formatedDate).format("DD-MMM-YYYY")} - ${moment(formatedDate).format("DD-MMM-YYYY")}`
                );
                let airlines = jQuery('#airline').val();
                let airport = jQuery('#airport').val();
                let group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            });

            $('#btn_next_date').on('click', function() {
                let dates = $('.dateFilter').val().split(' - ')
                var currentDate = new Date(dates[0]);
                currentDate.setDate(currentDate.getDate() + 1);
                formatedDate = formatDate(currentDate)

                $('.dateFilter').val(
                    `${moment(formatedDate).format("DD-MMM-YYYY")} - ${moment(formatedDate).format("DD-MMM-YYYY")}`
                );
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            })

            $('#btn_prev_date').on('click', function() {
                let dates = $('.dateFilter').val().split(' - ')
                var currentDate = new Date(dates[0]);
                currentDate.setDate(currentDate.getDate() - 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(
                    `${moment(formatedDate).format("DD-MMM-YYYY")} - ${moment(formatedDate).format("DD-MMM-YYYY")}`
                );
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            });
            // Auto-load data on page load
            $(document).ready(function() {
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id);
            });
        });


        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        function formatDateString(inputDate) {
            // let startDate = ;
            // let EndDate = ;
            console.log("FTH", inputDate);
            const date = new Date(inputDate);
            if (isNaN(date)) {
                throw new Error('Invalid date');
            }
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        }
        let cachedBaseDate = null;

        function customMethod(date, airline = [], airport = 0, group_id = 0) {
            $('#flightMessages').find('tbody').empty();

            const timeObj = timeline.getVisibleChartRange();
            const momentTimelineStart = moment(timeObj.start);
            const timelineDate = momentTimelineStart.format("DD-MMM-YYYY");
            let dateRanges = date.split(' - ');
            date = dateRanges[0].trim();
            console.log("Raw date:", date);
            // e.g., 05-Aug-2025
            let momentDate;
            if (moment(date, 'DD-MMM-YYYY', true).isValid()) {
                momentDate = moment(date, 'DD-MMM-YYYY');
            } else if (moment(date, 'YYYY-MM-DD', true).isValid()) {
                momentDate = moment(date, 'YYYY-MM-DD');
            } else {
                console.warn("❌ Unknown date format:", date);
                momentDate = moment(date); // fallback
            }
            const dateRange = momentDate.format('DD-MMM-YYYY');

            let momentStart;
            if (cachedBaseDate !== date) {
                cachedBaseDate = date;

                const formattedDate = moment(date).format("DD-MMM-YYYY");

                // momentStart = moment(formattedDate + ' ' + momentTimelineStart.format("HH:mm:ss"), "DD-MMM-YYYY HH:mm:ss");
                momentStart = moment(formattedDate + ' 00:00:00', "DD-MMM-YYYY HH:mm:ss");

                console.log("🟢 Date changed or first load — using provided date:", formattedDate);
            } else {
                momentStart = momentTimelineStart;
                console.log("🟡 Same date — using timeline scroll date:", timelineDate, "date is", date);
                // const formattedDate = moment(date, 'YYYY-MM-DD').format('DD-MMM-YYYY');
            }

            let start_date = momentStart.format("DD-MMM-YYYY HH:mm:ss");
            const start_date_only = momentStart.format("DD-MMM-YYYY");

            if (start_date_only !== dateRange) {
                start_date = moment(date, 'DD-MMM-YYYY').format('DD-MMM-YYYY') + ' 00:00:00';
            }

            console.log(dateRange);

            // Calculate end date
            const timeline_range = document.getElementById('timeline_range').value;
            let end_date;

            if (timeline_range == 12) {
                end_date = momentStart.clone().add(12, 'hours');
            } else if (timeline_range == 16) {
                end_date = momentStart.clone().add(16, 'hours');
            } else {
                end_date = momentStart.clone().add(1, 'day');
            }

            const end_date_only = end_date.format("DD-MMM-YYYY");
            // console.log("end Date:", end_date_only,dateRange);

            if (end_date_only !== dateRange) {
                end_date = moment(moment(dateRange, 'DD-MMM-YYYY').format('DD-MMM-YYYY') + ' 23:59:00',
                    'DD-MMM-YYYY HH:mm:ss');
            }

            console.log("Start Date:", start_date);
            console.log("End Date:", end_date.format("DD-MMM-YYYY HH:mm:ss"));

            // if (timeline_range === 12) {
            //     start_date = `${timelineBaseDate} 00:00:00`;
            //     end_date = `${timelineBaseDate} 11:59:59`;
            // } else if (timeline_range === 16) {
            //     start_date = `${timelineBaseDate} 00:00:00`;
            //     end_date = `${timelineBaseDate} 15:59:59`;
            // }


            // let start_date = date + " 00:00:00";
            // let end_date = date + " 23:59:59";

            // if (staff_timeline_range === 12) {
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 11:59:59";
            // } else if (staff_timeline_range === 16) {
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 15:59:59";
            // }

            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            timeline.setVisibleChartRange(formattedStartDate, formattedEndDate);
            timeline.redraw();
            var request, loading = $("#loading-fleetwatch-data");
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/staff-sequence/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport,
                    group_id: group_id
                }
            };
            // $('#loader').hide();
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {

                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData,
                        flight_message = data.flight_messages,
                        flight_message = data.flight_messages;

                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);

                }
                $('#loader').hide();
                handleDragAndDropSequenceBar(".timeline-event");
                handleDragAndDropSidebar(".timeline-groups-text");
                handleTooltip();

                // setTimeout(() => {
                //     toggleClassOnScrollDirection({
                //         selector: '.crName2',
                //         className: '_',
                //         threshold: 220
                //     });
                //     toggleClassOnScrollDirection({
                //         selector: '.s1',
                //         className: '_',
                //         threshold: 220
                //     });
                // }, 2000);
            });
            request.fail(function(jqXHR, textStatus) {
                $('#loader').hide();
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }



        function customMethodDrag(date, airline = [], airport = 0, group_id = 0) {
            $('#flightMessages').find('tbody').empty();

            const timeObj = timeline.getVisibleChartRange();
            const momentTimelineStart = moment(timeObj.start);
            const timelineDate = momentTimelineStart.format("DD-MMM-YYYY");
            let dateRanges = date.split(' - ');
            date = dateRanges[0].trim();
            console.log("Raw date:", date); // e.g., 05-Aug-2025
            let momentDate;
            if (moment(date, 'DD-MMM-YYYY', true).isValid()) {
                momentDate = moment(date, 'DD-MMM-YYYY');
            } else if (moment(date, 'YYYY-MM-DD', true).isValid()) {
                momentDate = moment(date, 'YYYY-MM-DD');
            } else {
                console.warn("❌ Unknown date format:", date);
                momentDate = moment(date); // fallback
            }
            const dateRange = momentDate.format('DD-MMM-YYYY');

            let momentStart;
            if (cachedBaseDate !== date) {
                cachedBaseDate = date;

                const formattedDate = moment(date).format("DD-MMM-YYYY");
                // momentStart = moment(formattedDate + ' ' + momentTimelineStart.format("HH:mm:ss"), "DD-MMM-YYYY HH:mm:ss");
                momentStart = moment(formattedDate + ' 00:00:00', "DD-MMM-YYYY HH:mm:ss");

                console.log("🟢 Date changed or first load — using provided date:", formattedDate);
            } else {
                momentStart = momentTimelineStart;
                console.log("🟡 Same date — using timeline scroll date:", timelineDate, "date is", date);
                // const formattedDate = moment(date, 'YYYY-MM-DD').format('DD-MMM-YYYY');
            }

            let start_date = momentStart.format("DD-MMM-YYYY HH:mm:ss");
            const start_date_only = momentStart.format("DD-MMM-YYYY");

            if (start_date_only !== dateRange) {
                start_date = moment(date, 'DD-MMM-YYYY').format('DD-MMM-YYYY') + ' 00:00:00';
            }


            // Calculate end date
            const timeline_range = document.getElementById('timeline_range').value;
            let end_date;

            if (timeline_range == 12) {
                end_date = momentStart.clone().add(12, 'hours');
            } else if (timeline_range == 16) {
                end_date = momentStart.clone().add(16, 'hours');
            } else {
                end_date = momentStart.clone().add(1, 'day');
            }
            const end_date_only = end_date.format("DD-MMM-YYYY");

            if (end_date_only !== date) {
                end_date = moment(date + ' 23:59:00', 'DD-MMM-YYYY HH:mm:ss');
            }
            console.log("Start Date:", start_date);
            console.log("End Date:", end_date.format("DD-MMM-YYYY HH:mm:ss"));

            // if (timeline_range === 12) {
            //     start_date = `${timelineBaseDate} 00:00:00`;
            //     end_date = `${timelineBaseDate} 11:59:59`;
            // } else if (timeline_range === 16) {
            //     start_date = `${timelineBaseDate} 00:00:00`;
            //     end_date = `${timelineBaseDate} 15:59:59`;
            // }


            // let start_date = date + " 00:00:00";
            // let end_date = date + " 23:59:59";

            // if (staff_timeline_range === 12) {
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 11:59:59";
            // } else if (staff_timeline_range === 16) {
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 15:59:59";
            // }

            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            // timeline.setVisibleChartRange(formattedStartDate, formattedEndDate);
            // timeline.redraw();
            // var request, loading = $("#loading-fleetwatch-data");
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/staff-sequence/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport,
                    group_id: group_id
                }
            };
            // $('#loader').hide();
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {

                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData,
                        flight_message = data.flight_messages,
                        flight_message = data.flight_messages;

                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);

                }
                $('#loader').hide();
                handleDragAndDropSequenceBar(".timeline-event");
                handleDragAndDropSidebar(".timeline-groups-text");
                handleTooltip();

                // setTimeout(() => {
                //     toggleClassOnScrollDirection({
                //         selector: '.crName2',
                //         className: '_',
                //         threshold: 220
                //     });
                //     toggleClassOnScrollDirection({
                //         selector: '.s1',
                //         className: '_',
                //         threshold: 220
                //     });
                // }, 2000);
            });
            request.fail(function(jqXHR, textStatus) {
                $('#loader').hide();
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }

        function _date_format(dateString) {
            const date = new Date(dateString);
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function openModal(element) {
            let prefix = $(element).attr('data-employee');
            if (prefix == 0) {

                let staff_sequences_id = $(element).attr('data-staff_sequences');
                let row = $(element).attr('id');
                let employee_id = $(element).attr('data-employee_id');
                let flight_id = $(element).attr('data-flight_id');
                console.log(flight_id);
                let add_line = $(element).attr('data-add_line');
                let date = $('.dateFilter').val().split(' - ')[0];
                let airport_id = $('#airport').find(":selected").val();
                let airport_name = $('#airport').find(":selected").text();
                if (flight_id === null || flight_id === undefined || flight_id === "" || flight_id === "null") {
                    return;
                }
                $("#viewModal").modal('show');
                $('#loader').show()
                $.ajax({
                    url: "{{ url('api/staff-sequence/staff-planning-form-popup') }}",
                    method: 'GET',
                    data: {
                        'staff_sequences_id': staff_sequences_id,
                        'row': row,
                        'employee_id': employee_id,
                        'date': date,
                        'airport_id': airport_id,
                        'add_line': add_line,
                        'flight_id': flight_id,
                    },
                    success: function(data) {
                        $("#viewModal").addClass('Width60');
                        $("#dialog").removeClass('modal-xl');
                        $("#heading").text("Sla details");
                        $("#viewModalBody").html(data);
                        $('select[data-control="select2"]').each(function() {
                            $(this).select2({
                                dropdownParent: $('.viewModal'),
                                closeOnSelect: $(this).data('close-on-select') === true,
                                placeholder: $(this).data('placeholder'),
                                allowClear: $(this).data('allow-clear') === true
                            });
                        });
                        $("#viewModal").modal('show');
                        $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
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
            } else if (prefix == 1) {
                $('#loader').show()
                let department_id = $(element).attr('data-department_id');
                let name = $(element).attr('data-name');
                let airport_id = $('#airport').find(":selected").val()
                let date = $('.dateFilter').val().split(' - ')[0];
                let airport_name = $('#airport').find(":selected").text();
                let employee_name = name;
                let employee_id = $(element).attr('data-employee_id');
                $.ajax({
                    url: "{{ url('api/view-staff-details') }}",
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
                        $("#viewStaffModalMain").addClass('Width900');
                        $("#viewStaffModalMain").removeClass('Width60');
                        $("#viewStafffFormBody").html(data);
                        $('select[data-control="select2"]').each(function() {
                            $(this).select2({
                                dropdownParent: $('.viewStaffModalMain'),
                                closeOnSelect: $(this).data('close-on-select') === true,
                                placeholder: $(this).data('placeholder'),
                                allowClear: $(this).data('allow-clear') === true
                            });
                        });
                        $("#viewStaffModalMain").modal('show');
                        $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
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
            }
        }

        $(function() {
            $('#timeline_range').on('change', function() {
                var timelineRangeValueNew = parseInt($(this).val());
                timeline_range = timelineRangeValueNew;
                document.cookie = "staff_timelineRange=" + timelineRangeValueNew + ";path=/";
                console.log('test', timeline_range);
                let start_date = _date_format(timeline.start);
                let end_date = _date_format(timeline.end);

                if (timelineRangeValueNew === 12) {
                    timeline.setScale(3, 30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 11:59:59";
                } else if (timelineRangeValueNew === 16) {
                    timeline.setScale(3, 30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 15:59:59";
                } else if (timelineRangeValueNew === 24) {
                    timeline.setScale(4, 1);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 23:59:59";
                }

                timeline.setVisibleChartRange(formatDateString(start_date), formatDateString(end_date));
                timeline.redraw();
            });
            $(document).on('click', '#manual_entry', function(e) {
                e.preventDefault();
                $(this).attr('disabled', true);
                $(this).html('Adding...');
                let message = $("#message").val();
                if (message) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('manual_entry') }}",
                        data: {
                            message: message,
                            user_email: "{{ auth()->user()->email }}"
                        },
                        success: function(data) {
                            renderFlasher(
                                'success',
                                'Success',
                                "Manual  Entry Added !"
                            );
                            // toastr.success("Success", "Manual  Entry Added !", MESSAGE_SUCCESS);
                            var startDate = timeline.start;
                            var day = startDate.getDate();
                            var month = startDate.toLocaleString('default', {
                                month: 'short'
                            });
                            var year = startDate.getFullYear().toString().substr(-2);
                            var selected_date = day + ' ' + month + ' ' + year;
                            customMethod(selected_date)
                        }
                    });
                } else {
                    renderFlasher(
                        'error',
                        'Error',
                        "Please provide Message!"
                    );
                    // toastr.error("Error!", "Please provide Message!", MESSAGE_ERROR);
                }
                $(this).removeAttr('disabled');
                $(this).html('Submit');
            });
        });






        var isLineServiceBox = null;
        var isServiceBoxLineToLineDragAndDrop = null;
        var isSidebarItem = null;
        var isLineItem = null;


        function extractSidebarData(htmlStringOrElement) {

            let doc;

            if (typeof htmlStringOrElement === 'string') {
                const parser = new DOMParser();
                doc = parser.parseFromString(htmlStringOrElement, 'text/html');
            } else if (htmlStringOrElement instanceof HTMLElement) {
                doc = document.implementation.createHTMLDocument();
                doc.body.appendChild(htmlStringOrElement.cloneNode(true));
            } else {
                console.warn("Invalid input provided.");
                return null;
            }

            // Fix: Search only '.color-green' (no .timeline-groups-text)
            const targetItem = doc.querySelector('.color-green');

            if (!targetItem) {
                console.warn("No element with class '.color-green' found.");
                return null;
            }

            isLineItem = targetItem.classList.contains('item-line');

            let payload = {};
            if (isLineItem) {
                payload = {
                    "line_id": targetItem.getAttribute("data-id") || null
                };
            } else {
                payload = {
                    "employee_id": targetItem.getAttribute("data-id") || null
                };
            }

            console.log("targetItem", doc, targetItem, payload, htmlStringOrElement);

            return {
                "airport_id": jQuery('#airport').val(),
                ...payload
            };
        }




        function extractFlightDataSequence(htmlString) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlString.outerHTML, 'text/html');
            const flightItem = doc.querySelector('.fw-flight-item');
            if (!flightItem) {
                console.warn("No element with class '.fw-flight-item' found.");
                return null;
            }

            return {
                "employee_id": flightItem.getAttribute("data-employee_id") || null,
                "staff_sequences": flightItem.getAttribute("data-staff_sequences") || null,
            };
        };




        function checkYAxisMatchSequence(draggedElement, dropOnItemType) {
            let timelineTexts = document.querySelectorAll(".timeline-groups-axis .timeline-groups-text .color-green");
            let draggedRect = draggedElement.getBoundingClientRect();

            let matched = false;
            let response = null;
            let itemType = null;

            // console.log(timelineTexts, draggedRect)

            timelineTexts.forEach(textElement => {
                let textRect = textElement.getBoundingClientRect();

                // console.log("textElement", draggedRect, textElement)

                if (
                    (draggedRect.top) < textRect.bottom &&
                    (draggedRect.bottom) > textRect.top
                ) {
                    matched = true;
                    // textElement.style.backgroundColor = "green"; // Testing ke liye
                    let dataId = textElement.getAttribute("data-id");
                    itemType = textElement.classList.contains("item-line");
                    console.log("Y-axis match found with:", textElement, dataId);
                    response = dataId
                    return response
                } else {
                    console.log("not matched")
                }
            });

            if (matched) {
                console.log("Dragged element's Y-axis matches with .timeline-groups-text!");
            } else {
                console.log("No Y-axis match detected.");
            }

            if (dropOnItemType) return [response, itemType]

            return response
        }


        function isRightClicked(element) {

            if (!element) return;

            console.log("ele", element)

            let isRightClick = null

            if (event.button === 2) { // 2 = right-click
                isRightClick = true;
            } else {
                isRightClick = false
            }

            return isRightClick
        }



        function handleDragAndDropSequenceBar(selector = ".timeline-event", callBack = () => {
            console.log("API Call")
        }) {

            let isDragging = false;
            let activeElement = null;
            let offsetY = 0;
            let lastTopValue = 0;
            let scrollSpeed = 10;
            let scrollInterval = null;
            let MOVED_CAN_CALL_API_MAINBAR = false;

            let initialTop = null;
            let lastClientY = 0; // 🔧 NEW: track live mouse Y

            function updateElementPosition(clientY) {
                if (activeElement) {
                    activeElement.style.top = (clientY + window.scrollY - offsetY) + "px";
                }
            }

            function startScrolling(speed) {
                if (scrollInterval) return;

                scrollInterval = setInterval(() => {
                    window.scrollBy(0, speed);
                    updateElementPosition(lastClientY); // 🔧 UPDATED: use last known Y
                }, 10);
            }

            function stopScrolling() {
                if (scrollInterval) {
                    clearInterval(scrollInterval);
                    scrollInterval = null;
                }
            }

            // document.querySelectorAll(selector).forEach(element => {
            //     element.addEventListener("mousedown", (e) => {
            //         let rightClick = isRightClicked(selector);
            //         if (rightClick) return;

            //         isDragging = true;
            //         activeElement = element;

            //         offsetY = e.clientY + window.scrollY - activeElement.offsetTop;
            //         activeElement.style.cursor = "grabbing";

            //         initialTop = activeElement.offsetTop;
            //     });
            // });
            document.querySelectorAll(selector).forEach(element => {
                element.addEventListener("mousedown", (e) => {
                    let rightClick = isRightClicked(selector);
                    if (rightClick) return;

                    const item = element.querySelector('.fw-flight-item');
                    const isBreak =
                        (item && (item.getAttribute('data-is_break') === '1' || item.getAttribute(
                                'data-is_terminal') == '1' || item.getAttribute('data-is_reporting') ==
                            '1'));
                    if (isBreak) {
                        e.stopPropagation();
                        e.preventDefault();
                        return;
                    }

                    isDragging = true;
                    activeElement = element;

                    offsetY = e.clientY + window.scrollY - activeElement.offsetTop;
                    activeElement.style.cursor = "grabbing";

                    initialTop = activeElement.offsetTop;
                });
            });

            document.addEventListener("mousemove", (e) => {
                if (!isDragging || !activeElement) return;

                lastClientY = e.clientY; // 🔧 NEW: update current Y

                activeElement.style.opacity = 0.5;
                updateElementPosition(e.clientY);

                if (!MOVED_CAN_CALL_API_MAINBAR) {
                    MOVED_CAN_CALL_API_MAINBAR = true;
                    console.log("🚨 Called API!");
                }

                // 🔧 Auto-scroll at top/bottom
                const distanceToEdge = 50;
                const mouseY = e.clientY;

                if (mouseY <= distanceToEdge) {
                    startScrolling(-scrollSpeed);
                } else if (mouseY >= window.innerHeight - distanceToEdge) {
                    startScrolling(scrollSpeed);
                } else {
                    stopScrolling();
                }
            });

            function showCustomConfirm(message, callback) {
                const messageBox = document.getElementById('confirmModalMessage');
                const yesBtn = document.getElementById('confirmYesBtn');
                const noBtn = document.getElementById('confirmNoBtn');

                messageBox.innerText = message;

                const modal = new bootstrap.Modal(document.getElementById('confirmModal'), {
                    backdrop: 'static',
                    keyboard: false
                });

                modal.show();

                yesBtn.onclick = function() {
                    modal.hide();
                    callback(true);
                };

                noBtn.onclick = function() {
                    callback(false);
                };
            }
            document.addEventListener("mouseup", () => {
                if (isDragging && activeElement) {
                    stopScrolling(); // 🔧 Ensure scroll stops

                    activeElement.style.cursor = "grab";
                    lastTopValue = activeElement.offsetTop;
                    let elementToUpdate = activeElement;

                    elementToUpdate.style.opacity = 0.2;
                    setTimeout(() => {
                        if (!elementToUpdate) return;

                        elementToUpdate.style.top = `${lastTopValue}px`;
                        elementToUpdate.style.opacity = 1;
                        elementToUpdate.style.color = `white`;

                        let [employee_id, dropOnItemType] = checkYAxisMatchSequence(elementToUpdate, true);
                        let isLineItemDrag = !!elementToUpdate?.querySelector(
                            '.timeline-event [associate="item-line"]');

                        if (!employee_id) {
                            console.warn("No matching employee found, skipping API request.");
                            return;
                        }

                        let isLineItem = false;
                        let isSidebarItem = false;
                        let isServiceBoxLineToLineDragAndDrop = dropOnItemType && isLineItemDrag;

                        let fromItemPayLoad = {
                            isLineItem,
                            isSidebarItem,
                            isLineServiceBox: isLineItem,
                            isServiceBoxLineToLineDragAndDrop
                        };

                        let commonPayload = {
                            airport_id: $("#select2-data-airport").val(),
                            department_id: $("#group_id").val(),
                            date: $(".dateFilter").val().split(' - ')[0],
                            ...extractFlightDataSequence(elementToUpdate),
                            employee_id,
                            ...fromItemPayLoad
                        };

                        const url = isServiceBoxLineToLineDragAndDrop ?
                            "{{ url('api/assign-sequenceServiceDrag-line') }}" :
                            "{{ url('api/assign-sequenceServiceDrag') }}";

                        commonPayload.test = isServiceBoxLineToLineDragAndDrop ?
                            "drag-and-drop-sequence (line to line)" :
                            "drag-and-drop-sequence (any to any)";

                        $('#loader').hide();
                        if (MOVED_CAN_CALL_API_MAINBAR) {
                            $.ajax({
                                type: "POST",
                                url,
                                data: commonPayload,
                                success: function(response) {
                                    if (response.success) {
                                        const inputDate = $(".dateFilter").val();
                                        const airlines = $('#airline').val();
                                        const airport = $('#airport').val();
                                        customMethodDrag(inputDate, airlines, airport);
                                        renderFlasher('success', 'Success',
                                            `${response.message}`);
                                    } else if (response.warning) {
                                        showCustomConfirm(response.message, function(
                                            confirmed) {
                                            if (confirmed) {
                                                // User clicked YES -> force the request
                                                commonPayload.force = true;

                                                $.ajax({
                                                    type: "POST",
                                                    url,
                                                    data: commonPayload,
                                                    success: function(
                                                        response) {
                                                        if (response
                                                            .success) {
                                                            const
                                                                inputDate =
                                                                $(
                                                                    ".dateFilter"
                                                                )
                                                                .val();
                                                            const airlines =
                                                                $(
                                                                    '#airline'
                                                                )
                                                                .val();
                                                            const airport =
                                                                $(
                                                                    '#airport'
                                                                )
                                                                .val();
                                                            customMethodDrag
                                                                (inputDate,
                                                                    airlines,
                                                                    airport
                                                                );
                                                            renderFlasher(
                                                                'success',
                                                                'Success',
                                                                `${response.message}`
                                                            );
                                                        } else {
                                                            renderFlasher(
                                                                'error',
                                                                'Error',
                                                                `${response.message}`
                                                            );
                                                        }
                                                        $('#loader').hide();
                                                    },
                                                    error: function() {
                                                        renderFlasher(
                                                            'error',
                                                            'Error',
                                                            "Service Doesnot Match"
                                                        );
                                                        // toastr.error(
                                                        //     "Error",
                                                        //     "Service Doesnot Match",
                                                        //     'Error');
                                                        $('#loader').hide();
                                                        $("#btn_go_to_date")
                                                            .click();
                                                    }
                                                });
                                            } else {
                                                // renderFlasher('error', 'Cancelled',
                                                //     'Operation cancelled by user.');
                                                const inputDate = $(".dateFilter")
                                                    .val();
                                                const airlines = $('#airline').val();
                                                const airport = $('#airport').val();
                                                customMethodDrag(inputDate, airlines,
                                                    airport);
                                                $('#loader').hide();
                                            }
                                        })
                                    } else {
                                        renderFlasher('error', 'Error', `${response.message}`);
                                        $('#loader').hide();
                                    }
                                },
                                error: function() {
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        "Service Doesnot Match"
                                    );
                                    // toastr.error("Error", "Service Doesnot Match", 'Error');
                                    $('#loader').hide();
                                    $("#btn_go_to_date").click();
                                }
                            });
                        }
                    }, 300);
                }

                activeElement = null;
                isDragging = false;
            });
        }



        var payloadFromDnD = {};

        function handleDragAndDropSidebar(selector, callBack = () => {
            console.log("API Call")
        }) {

            let isDraggingSidebar = false;
            let activeElementSidebar = null;
            let offsetYSidebar = 0;
            let lastTopValueSidebar = 0;
            let scrollSpeedSidebar = 10;
            let scrollIntervalSidebar = null;
            let MOVED_CAN_CALL_API_SIDEBAR = false;

            let initialTopSidebar = null;
            let positionUpdateIntervalSidebar = null;


            function updateElementPositionSidebar(clientY) {
                if (activeElementSidebar) {
                    activeElementSidebar.style.top = (clientY + window.scrollY - offsetYSidebar) + "px";
                }
            }

            function startScrollingSidebar(speed) {
                if (scrollIntervalSidebar) return;

                scrollIntervalSidebar = setInterval(() => {
                    window.scrollBy(0, speed);
                }, 20);

                if (!positionUpdateIntervalSidebar) {
                    positionUpdateIntervalSidebar = setInterval(() => {
                        if (activeElementSidebar) {
                            updateElementPositionSidebar(activeElementSidebar.getBoundingClientRect().top);
                        }
                    }, 10);
                }
            }

            function stopScrollingSidebar() {
                if (scrollIntervalSidebar) {
                    clearInterval(scrollIntervalSidebar);
                    scrollIntervalSidebar = null;
                }
                if (positionUpdateIntervalSidebar) {
                    clearInterval(positionUpdateIntervalSidebar);
                    positionUpdateIntervalSidebar = null;
                }
            }

            // ⚡ mousemove for sidebar only
            function sidebarMouseMove(e) {

                if (e.target.closest('.tooltip-trigger')) {
                    isDraggingSidebar = false
                    return;
                }

                if (!isDraggingSidebar || !activeElementSidebar) return;
                console.log('e.target', e.target)

                activeElementSidebar.style.opacity = 0.5;
                updateElementPositionSidebar(e.clientY);

                let DistanceBeforeScrolling = 50;
                let mouseY = e.clientY;

                if (mouseY <= DistanceBeforeScrolling) {
                    startScrollingSidebar(-scrollSpeedSidebar);
                } else if (mouseY >= window.innerHeight - DistanceBeforeScrolling) {
                    startScrollingSidebar(scrollSpeedSidebar);
                } else {
                    stopScrollingSidebar();
                }
            }


            // ⚡ mouseup for sidebar only
            function sidebarMouseUp(e) {

                // 💡 Ignore mouseup from tooltip-trigger
                if (e.target.closest('.tooltip-trigger')) {
                    isDraggingSidebar = false
                    return
                };

                if (!isDraggingSidebar || !activeElementSidebar) return;

                stopScrollingSidebar();
                isDraggingSidebar = false;
                activeElementSidebar.style.cursor = "grab";
                lastTopValueSidebar = activeElementSidebar.offsetTop;
                let elementToUpdate = activeElementSidebar;
                let droppedElementId = null;

                elementToUpdate.style.opacity = 0.2;
                elementToUpdate.style.zIndex = "-1";

                let employee_id = null;
                let hasChild = null;
                let droppedOnElement = document.elementFromPoint(e.clientX, e.clientY);

                if (droppedOnElement) {
                    let hasId = droppedOnElement.getAttribute("data-id");

                    if (droppedOnElement.classList.contains("item-line") && elementToUpdate.querySelector('.item-line')) {
                        isLineServiceBox = true
                    } else {
                        isLineServiceBox = false
                    }
                    console.log("droped element isLineServiceBox:", isLineServiceBox, elementToUpdate?.querySelector(
                        '.item-line'))

                    if (hasId) {
                        employee_id = hasId;
                        payloadFromDnD = {
                            line_id: hasId
                        }
                    } else {
                        hasChild = droppedOnElement.querySelector(".item-employee");
                        console.log("hasChild", hasChild)
                        if (hasChild) {
                            employee_id = hasChild.getAttribute("data-id");
                            payloadFromDnD = {
                                employee_id: employee_id
                            }
                        } else {
                            let line_id = hasChild.getAttribute("data-id");
                            payloadFromDnD = {
                                line_id: line_id
                            }
                        }
                    }
                }

                setTimeout(() => {
                    if (!elementToUpdate) return;

                    elementToUpdate.style.top = `${lastTopValueSidebar}px`;
                    elementToUpdate.style.opacity = 1;
                    elementToUpdate.style.zIndex = "1";
                    elementToUpdate.style.cssText = elementToUpdate.getAttribute("data-original-style");

                    if (!employee_id) {
                        console.warn("No matching employee found, skipping API request.");
                        activeElementSidebar = null;
                        return;
                    }

                    console.log("payloadFrom", payloadFromDnD)

                    // let fromItemPayLoad = {
                    //     isLineItem: 'isLineItem',
                    //     employee_id: 'dataId',
                    //     line_id: selectedIds[(selectedIds?.length - 1)],
                    // }

                    if (MOVED_CAN_CALL_API_SIDEBAR) return; // lock system
                    MOVED_CAN_CALL_API_SIDEBAR = true;

                    // if(isLineServiceBox) {
                    //         let payload = {
                    //             airport_id: $("#airport").val(),
                    //             department_id: $("#group_id").val(),
                    //             date: $(".dateFilter").val(),
                    //             line_id_assign_to: employee_id,
                    //             ...payloadFromDnD,
                    //             ...extractSidebarData(elementToUpdate),
                    //             isLineServiceBox: isLineServiceBox,
                    //             test: "line-to-line-drag-and-drop"
                    //         };

                    //         $('#loader').hide();
                    //         $.ajax({
                    //             type: "POST",
                    //             url: "{{ url('api/assign-employeeLineDrag-line') }}",
                    //             data: payload,
                    //             success: function (response) {
                    //                 if (response.success) {
                    //                     console.log("done");
                    //                     let inputDate = $(".dateFilter").val();
                    //                     let airlines = $("#airline").val();
                    //                     let airport = $("#airport").val();
                    //                     customMethod(inputDate, airlines, airport);
                    //                     toastr.success("Success", `${response.message}`, 'Success');
                    //                     $('#loader').hide();
                    //                 }
                    //                 activeElementSidebar = null;
                    //                 MOVED_CAN_CALL_API_SIDEBAR = false;
                    //             },
                    //             error: function (error) {
                    //                 console.error("Error:", error);
                    //                 activeElementSidebar = null;
                    //                 MOVED_CAN_CALL_API_SIDEBAR = false;
                    //                 $('#loader').hide();
                    //             }
                    //         });


                    // } else {
                    let payload = {
                        airport_id: $("#airport").val(),
                        department_id: $("#group_id").val(),
                        date: $(".dateFilter").val().split(' - ')[0],
                        employee_id: employee_id,
                        ...payloadFromDnD,
                        ...extractSidebarData(elementToUpdate),
                        isLineServiceBox: isLineServiceBox,
                        test: "drag-and-drop-sidebar"
                    };

                    $('#loader').hide();
                    $.ajax({
                        type: "POST",
                        url: "{{ url('api/assign-employeeLineDrag') }}",
                        data: payload,
                        success: function(response) {
                            if (response.success) {
                                console.log("done");
                                let inputDate = $(".dateFilter").val();
                                let airlines = $("#airline").val();
                                let airport = $("#airport").val();
                                var group_id = jQuery('#group_id').val();

                                customMethod(inputDate, airlines, airport, group_id);
                                renderFlasher(
                                    'success',
                                    'Success',
                                    `${response.message}`
                                );
                                // toastr.success("Success", `${response.message}`, 'Success');
                                $('#loader').hide();
                            } else {
                                renderFlasher(
                                    'error',
                                    'Failed',
                                    `${response.message}`
                                );
                            }
                            activeElementSidebar = null;
                            MOVED_CAN_CALL_API_SIDEBAR = false;
                        },
                        error: function(error) {
                            console.error("Error:", error);
                            activeElementSidebar = null;
                            MOVED_CAN_CALL_API_SIDEBAR = false;
                            $('#loader').hide();
                        }
                    });

                    // }


                }, 300);
            }

            // ✅ only 1 time attach specific handlers for sidebar
            if (!window._sidebar_drag_listener_attached) {
                window._sidebar_drag_listener_attached = true;
                document.addEventListener("mousemove", sidebarMouseMove);
                document.addEventListener("mouseup", sidebarMouseUp);
            }

            document.querySelectorAll(selector).forEach(element => {
                if (element.querySelector(".color-green")) {
                    element.setAttribute("data-old_style", element.getAttribute("style") || "");

                    element.addEventListener("mousedown", function(e) {
                        if (e.button !== 0) return;
                        if (isDraggingSidebar) return;

                        // 🔧 NEW: prevent drag start if inside tooltip-trigger
                        if (e.target.closest('.tooltip-trigger')) {
                            return;
                        }


                        isDraggingSidebar = true;
                        activeElementSidebar = element;
                        offsetYSidebar = e.clientY + window.scrollY - activeElementSidebar.offsetTop;
                        activeElementSidebar.style.cursor = "grabbing";
                        initialTopSidebar = activeElementSidebar.offsetTop;

                        MOVED_CAN_CALL_API_SIDEBAR = false;
                        element.setAttribute("data-original-style", element.style.cssText);
                    });

                } else {
                    console.log("drag not allowed");
                }
            });
        }







        var selectedIds = []
        var selectedPayload = []

        function resetSequenceClipboard(reload = true) {
            selectedIds = [];

            if (reload) {
                // window.location.reload();
                $("#btn_go_to_date").click();
            }

            console.log('%ccleared selectedIds', 'color: green; font-size: 20px');
        }


        $(document).ready(function() {

            $.contextMenu({
                selector: '.color-green',
                callback: function(key, options) {

                    console.log("clicked key", key);

                    let dataEleme = options.$trigger
                    let dataId = options.$trigger.attr('data-id');
                    let alredyCopied = $(dataEleme).hasClass("copied");

                    if (key === "cut") {
                        isSidebarItem = true;
                        selectedIds.push(dataId);
                        $(".color-green").removeClass("copied");
                        $(dataEleme).addClass("copied");

                        selectedPayload = extractSidebarData(dataEleme[0]);
                        console.log("Cut: element ID:", dataId, selectedIds, selectedPayload);
                    }

                    if (key === "clear") {
                        let newArr = selectedIds.filter(item => item !== dataId);
                        selectedIds = newArr;
                        $(dataEleme).removeClass("copied");
                        console.log("Clear: element ID:", dataId, selectedIds);
                    }

                    if (key === "paste") {
                        $('#loader').hide();
                        console.log("Paste action ids", selectedIds, 'isLineItem', isLineItem);

                        if (isSidebarItem === true) {

                            let fromItemPayLoad = {
                                isLineItem: isLineItem,
                                isSidebarItem: isSidebarItem,
                                isLineServiceBox: isLineServiceBox,
                                employee_id: dataId,
                                line_id: selectedIds[(selectedIds.length - 1)],
                            }

                            let pastePayload = {
                                airport_id: $("#airport").val(),
                                department_id: $("#group_id").val(),
                                date: $(".dateFilter").val().split(' - ')[0],
                                // selectedIds: selectedIds,
                                ...fromItemPayLoad,
                                test: "line-to-member 3 (sidebar only)"
                            };

                            $.ajax({
                                url: "{{ url('api/assign-employeeLineDrag') }}",
                                method: 'POST',
                                data: pastePayload,
                                success: function(response) {
                                    if (response.success) {
                                        console.log("done");
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            `${response.message}`
                                        );
                                        // toastr.success("Success", `${response.message}`,
                                        //     'Success');
                                    } else {
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${response.message}`
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    activeElementSidebar = null;
                                    MOVED_CAN_CALL_API_SIDEBAR = false;
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.log("err", xhr)
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        `${xhr.responseJSON.message}`
                                    );
                                    // toastr.error(`${xhr.responseJSON.message}`);
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                }
                            });

                        } else {
                            let fromItemPayLoad = {
                                isLineItem: isLineItem,
                                isSidebarItem: isSidebarItem,
                                isLineServiceBox: isLineServiceBox,
                                employee_id: dataId,
                                sequences_ids: selectedIds,
                            }

                            let pastePayload = {
                                airport_id: $("#airport").val(),
                                department_id: $("#group_id").val(),
                                date: $(".dateFilter").val().split(' - ')[0],
                                ...fromItemPayLoad,
                                test: "line-to-member 4 (grid to sidebar)"
                            };

                            $.ajax({
                                url: "{{ url('api/assign-employeeLineDrag') }}",
                                method: 'POST',
                                data: pastePayload,
                                success: function(response) {
                                    if (response.success) {
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            `${response.message}`
                                        );
                                        // toastr.success("Success", `${response.message}`,
                                        //     'Success');
                                    } else {
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${response.message}`
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    activeElementSidebar = null;
                                    MOVED_CAN_CALL_API_SIDEBAR = false;
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.log("err", xhr)
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        `${xhr.responseJSON.message}`
                                    );
                                    // toastr.error(`${xhr.responseJSON.message}`);
                                    resetSequenceClipboard();
                                    $('#loader').hide();
                                }
                            });

                        }

                    }

                },
                items: {
                    "cut": {
                        name: "Cut",
                        icon: "copy"
                    },
                    "clear": {
                        name: "Clear",
                        icon: "copy"
                    },
                    "paste": {
                        name: "Paste",
                        icon: "paste"
                    }
                }
            });

            // Optionally, prevent the default context menu from appearing
            $('.color-green').on('contextmenu', function(e) {
                e.preventDefault(); // Disable the default browser context menu
            });

            $(document).on('click', '.single-employee-modal', function() {
                $('#dutyHour').text('')
                $('#workingHour').text('')
                $('#wastageTime').text('')
                $('#breakTime').text('')


                const dutyHour = $(this).data('duty-hour');
                const workingHour = $(this).data('working-hour');
                const wastageTime = $(this).data('wastage-time');
                const breakTime = $(this).data('break-time');
                const monthlyHour = $(this).data('monthly-hour');

                $('#dutyHour').text(dutyHour + 'h')
                $('#workingHour').text(workingHour + 'h')
                $('#wastageTime').text(wastageTime)
                $('#breakTime').text(breakTime)

                $('#singleEmployeeModal').modal('show');
            })

            $(document).on('click', '.single-line-modal', function() {
                $('#lineDutyHour').text('')
                $('#lineWorkingHour').text('')
                $('#lineWastageTime').text('')


                const dutyHour = $(this).data('duty-hour');
                const workingHour = $(this).data('working-hour');
                const wastageTime = $(this).data('wastage-time');

                $('#lineDutyHour').text(dutyHour + 'h')
                $('#lineWorkingHour').text(workingHour + 'h')
                $('#lineWastageTime').text(wastageTime)

                $('#singleLineModal').modal('show');
            })

            // $(document).on('click', '.un-employee-modal', function() {




            //     $('#UnEmployeeModal').modal('show');
            // })
        });





        function getElementProps(selector) {
            const element = document.querySelector(selector);
            if (!element) {
                console.warn(`Element not found for selector: ${selector}`);
                return null;
            }

            const {
                left,
                width,
                top,
                height
            } = element.getBoundingClientRect();
            return {
                left,
                width,
                top,
                height
            };
        }







        // function toggleClassOnScrollDirection({
        //     selector,
        //     className = 'active',
        //     threshold = 0,
        //     repeatClone = true
        // }) {
        //     const original = document.querySelector(selector);
        //     if (!original) {
        //         console.warn(`Element not found for selector: ${selector}`);
        //         return;
        //     }

        //     let lastScrollTop = window.scrollY || document.documentElement.scrollTop;
        //     let clone = null;
        //     let cloneInterval = null;

        //     const rect = original.getBoundingClientRect();
        //     const leftPos = rect.left + window.scrollX;
        //     const widthPos = rect.width;

        //     const createClone = () => {
        //         const newClone = original.cloneNode(true); // deep clone
        //         newClone.classList.add(className);
        //         newClone.classList.add('isclone');
        //         newClone.style.position = 'fixed';
        //         newClone.style.top = '0';
        //         newClone.style.left = `${leftPos}px`;
        //         newClone.style.width = `${widthPos}px`;
        //         newClone.style.zIndex = '100';
        //         newClone.style.color = 'red';
        //         newClone.style.overflow = 'hidden';
        //         newClone.style.pointerEvents = 'none';
        //         document.body.appendChild(newClone);
        //     };

        //     const removeAllClones = () => {
        //         document.querySelectorAll('.isclone').forEach(el => el.remove());
        //         clone = null;
        //     };

        //     window.addEventListener('scroll', () => {
        //         const currentScroll = window.scrollY || document.documentElement.scrollTop;

        //         if (currentScroll > lastScrollTop && currentScroll > threshold) {
        //             // Scrolling down - create a clone if it doesn't exist
        //             if (!clone) {
        //                 clone = original.cloneNode(true);
        //                 clone.classList.add(className);
        //                 clone.classList.add('isclone');
        //                 clone.style.position = 'fixed';
        //                 clone.style.top = '0';
        //                 clone.style.left = `${leftPos}px`;
        //                 clone.style.width = `${widthPos}px`;
        //                 clone.style.zIndex = '100';
        //                 clone.style.color = 'red';
        //                 clone.style.overflow = 'hidden';
        //                 clone.style.pointerEvents = 'none';
        //                 document.body.appendChild(clone);

        //                 // Start interval cloning if enabled
        //                 if (repeatClone && !cloneInterval) {
        //                     cloneInterval = setInterval(() => {
        //                         createClone();
        //                     }, 100);
        //                 }
        //             }
        //         } else if (currentScroll <= threshold) {
        //             // Scrolling up or back to threshold - remove all clones
        //             removeAllClones();

        //             if (cloneInterval) {
        //                 clearInterval(cloneInterval);
        //                 cloneInterval = null;
        //             }
        //         }

        //         lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        //     });
        // }
    </script>
@endpush
