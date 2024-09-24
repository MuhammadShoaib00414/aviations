<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        My Duties
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#" class="w-200px">My Duties</a></li>
            </ul>
        </div>
    </div>
    <div class="row ps-2 mt-3">
        <div class="col-lg-2 col-sm-6 d-flex">
            <div class="w-60px mt-2">From</div>
            <div class="input-group mt-2">
                <input required="" type="text" name=" " autocomplete="off" class="input rounded h-25px datepicker  ">
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 d-flex">
            <div class="w-60px mt-2">To</div>
            <div class="input-group mt-2">
                <input required="" type="text" name=" " autocomplete="off" class="input rounded h-25px datepicker  ">
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            <button type="submit" class="submitButton h-25px" fdprocessedid="1m7a86">Submit</button>
        </div>
    </div>
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative ">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="services-search-input" class="input rounded py-2 w-250px ps-15"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu"
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                    clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                    Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                    CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                    PDF</a>
                            </div>
                        </div>
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mt-4 tableStandard" id="">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5 align-middle align-middle text-center w-1" rowspan="2">No.</th>
                            <th class="px-5 align-middle" scope="col" rowspan="2">Details</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">Airline</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">Service</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">Condition</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">PLN-Start Date Time</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">ACT-Start Date Time</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">PLN-Release Date Time</th>
                            <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">ACT-Release Date Time</th>
                            <th class="px-5 align-middle" scope="col" colspan="2">Break Time</th>
                            <th class="px-5 align-middle" scope="col" rowspan="2">RMKS</th>
                            <th class="px-5 align-middle" scope="col" rowspan="2">Actions</th>
                        </tr>
                        <tr>
                            <td>From</td>
                            <td> To</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rosterEmployees as $rosEmployee)
                            @php
                                $rosterService = $rosEmployee->rosterService;
                                $flight = $rosterService->flight;
                                $slaService = $rosterService->slaService;
                                // dd($slaService);

                                $departureAirport = \App\Models\HRM\Airport::where(
                                    'id',
                                    $flight->departure_airport_id,
                                )->first();
                                $arrivalAirport = \App\Models\HRM\Airport::where(
                                    'id',
                                    $flight->arrival_airport_id,
                                )->first();

                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $flight->flight_info }} {{ $departureAirport->iata_code }} -
                                    {{ $arrivalAirport->iata_code }}<br>
                                    <div class="d-flex">
                                        @if ($slaService->turnaround_service == 1)
                                            <div
                                                class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                                TURNAROUND
                                            </div>
                                            {{ date('d-M-Y h:i', strtotime($flight->scheduled_departure_time)) }}
                                        @elseif($slaService->departure_service == 1)
                                            <div
                                                class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                                DEPARTURE
                                            </div>
                                            {{ date('d-M-Y h:i', strtotime($flight->scheduled_departure_time)) }}
                                        @elseif ($slaService->arrival_service == 1)
                                            <div
                                                class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                                ARRIVAL
                                            </div>
                                            {{ date('d-M-Y h:i', strtotime($flight->scheduled_arrival_time)) }}
                                        @endif

                                    </div>
                                </td>
                                <td>{{ $employee->airline_icao_code ?? 'N/A' }}</td>
                                <td>{{ $slaService->abbr }}</td>
                                <td>{{ $employee->condition_name ?? 'N/A' }}</td>
                                <td>{{ $rosEmployee->time_in ? date('d-M-Y h:i', strtotime($rosEmployee->time_in)) : '-' }}
                                </td>
                                <td>{{ $rosEmployee->actual_time_in ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_in)) : '-' }}
                                </td>
                                <td>{{ $rosEmployee->time_out ? date('d-M-Y h:i', strtotime($rosEmployee->time_out)) : '-' }}
                                </td>
                                <td>{{ $rosEmployee->actual_time_out ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_out)) : '-' }}
                                </td>
                                <td></td>
                                <td></td>
                                <td>{{ $rosEmployee->remark ?? '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="editBtn inputBtn rounded" data-bs-toggle="modal"
                                            data-bs-target="#inputTime" data-roster-id="{{ $rosEmployee->id }}"
                                            data-service-name="{{ $slaService->abbr }}"
                                            data-flight-info="{{ $flight->flight_info }}"
                                            data-departure-airport="{{ $departureAirport->iata_code }}"
                                            data-arrival-airport="{{ $arrivalAirport->iata_code }}"
                                            data-planned-start="{{ $rosEmployee->time_in }}"
                                            data-planned-end="{{ $rosEmployee->time_out }}">Input Actuals</button>
                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
    <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light" style="width: 90%">
                <div class="modal-header darkbluebg text-white px-2 py-2">
                    <h5 class="modal-title fs-6 text-white fw-bold d-flex align-items-center">
                        flightInfo (departureAirport-arrivalAirport)
                        <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px editBtn"
                            style="background-color:#ffdd00 !important;padding-top:0.12rem">
                            serviceName</div>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="myDuty">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="modal-body py-2">
                        <input type="hidden" name="roster_id" id="roster-id" value="">
                        <div class="row mt-3">
                            {{-- <div class="w-150px">
                                <label class="serviceHeading">Start Time</label>
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px"></label>

                                        <div class="input-group w-125px text-center">
                                            <label class="w-115px">Planned</label>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">

                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <div class="col text-center"> <label class="w-65px">Actual</label>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">Start Time</label>

                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_start" class="input rounded"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0"
                                                id="arrow-start">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_start" id="actual-start"
                                                autocomplete="off" class="input rounded w-125px datetimepicker-input"
                                                value="" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            {{-- <div class="w-150px">
                                <label class="serviceHeading"></label>
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">Release Time</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_end" class="input rounded" readonly>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0"
                                                id="arrow-end">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_end" id="actual-end"
                                                autocomplete="off" class="input rounded w-125px datetimepicker-input"
                                                value="" disabled>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="w-150px">
                                <label class="serviceHeading">Break Time</label>
                            </div>
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">From</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name=" " class="input rounded"
                                                autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        To
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name=" " id="" autocomplete="off"
                                                class="input rounded w-125px" value="">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-sm-12 d-flex">
                                <label class="w-95px">Remarks</label>
                                <div class="input-group w-300px ps-2">
                                    <input type="text" name="remark" id="remark" autocomplete="off"
                                        class="input rounded w-300px" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button class="submitButton storeRosterBtn w-100px">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="OfficeInputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-1">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        Condition Name
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row mt-3">
                        <div class="w-150px">
                            <label class="serviceHeading">Start Time</label>
                        </div>
                        <div class="col-sm-12">
                            <div class="row w-100 mt-2">
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Planned</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off"
                                            class="input rounded w-125px" value="">
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button class="border-0 bg-transparent px-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Actual</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off"
                                            class="input rounded w-125px" value="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="w-150px">
                            <label class="serviceHeading">Release Time</label>
                        </div>
                        <div class="col-sm-12">
                            <div class="row w-100 mt-2">
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Planned</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off"
                                            class="input rounded w-125px" value="">
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button class="border-0 bg-transparent px-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Actual</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off"
                                            class="input rounded w-125px" value="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-12 d-flex">
                            <label class="w-65px">RMKS</label>
                            <div class="input-group">
                                <input required="" type="text" name="iata" autocomplete="off"
                                    class="input rounded w-375px ms-3" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DateTimePicker with date range
        function initDateTimePicker(plannedStart, plannedEnd) {
            $(".datetimepicker-input").datetimepicker({
                format: 'y-M-d H:i',
                step: 5,
                closeOnDateSelect: true,
                minDate: plannedStart ? new Date(plannedStart) : false, // Set min date to planned start
                maxDate: plannedEnd ? new Date(plannedEnd) : false // Set max date to planned end
            });
        }

        // Handle Start Time Arrow Button Click
        document.getElementById('arrow-start').addEventListener('click', function() {
            var plannedStart = document.querySelector("input[name='planned_start']").value;
            var plannedEnd = document.querySelector("input[name='planned_end']").value;

            document.getElementById('actual-start').value = plannedStart;
            document.getElementById('actual-start').disabled = false; // Enable the actual start field

            // Reinitialize DateTimePicker with the correct range
            initDateTimePicker(plannedStart, plannedEnd);
        });

        // Handle Release Time Arrow Button Click
        document.getElementById('arrow-end').addEventListener('click', function() {
            var plannedStart = document.querySelector("input[name='planned_start']").value;
            var plannedEnd = document.querySelector("input[name='planned_end']").value;

            document.getElementById('actual-end').value = plannedEnd;
            document.getElementById('actual-end').disabled = false; // Enable the actual end field

            // Reinitialize DateTimePicker with the correct range
            initDateTimePicker(plannedStart, plannedEnd);
        });
    });



    $(document).ready(function() {
        $('.inputBtn').on('click', function() {
            // Get data from the clicked row
            let rosterId = $(this).data('roster-id');
            let serviceName = $(this).data('service-name');
            let flightInfo = $(this).data('flight-info');
            let departureAirport = $(this).data('departure-airport');
            let arrivalAirport = $(this).data('arrival-airport');
            let plannedStart = $(this).data('planned-start');
            let plannedEnd = $(this).data('planned-end');

            $("#roster-id").val(rosterId);

            // Append data into modal title and planned time inputs
            $("#inputTime .modal-title").html(`
            ${flightInfo} (${departureAirport}-${arrivalAirport})
            <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px" style="background-color:#ffdd00 !important;padding-top:0.12rem">
                ${serviceName}
            </div>
        `);

            // Set Planned Start and End times
            $("input[name='planned_start']").val(plannedStart);
            $("input[name='planned_end']").val(plannedEnd);


        });

        document.querySelector('.storeRosterBtn').addEventListener('click', function(e) {
            e.preventDefault(); // Prevent the form from submitting normally
            // Get values from the modal fields
            var rosterId = document.getElementById('roster-id').value;
            var actualStart = document.getElementById('actual-start').value;
            var actualEnd = document.getElementById('actual-end').value;
            var remark = document.getElementById('remark').value;

            actualStart = moment(actualStart, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');
            actualEnd = moment(actualEnd, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');


            var formData = {
                roster_id: rosterId,
                actual_start: actualStart,
                actual_end: actualEnd,
                remark: remark,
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

            });
            $('#inputTime').modal('hide');
            $('#myDuty').trigger('reset');
            location.reload();
        });
    });
</script>
