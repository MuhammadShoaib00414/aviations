<x-default-layout>
    @section('title')
        Attendance
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <style>
        #attendanceTable tr {
            background: white !important
        }

        #attendanceTable td {
            border: 1px solid #ddd !important
        }

        #attendanceTable_wrapper .dataTables_length {
            padding-right: 1.25rem !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Attendance</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">

        <form id="filterAttendanceForm">

            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">


                    <div class="col-lg-2 col-sm-6 mt-4  ">
                        <label class="mb-0 ms-2">Employee</label>
                        <select class="input  rounded h-25px" name="employee_id" data-control="select2">
                            <option value="" selected>Select Employee</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4  ">
                        <label class="mb-0 ms-2">Station</label>
                        <select class="input  rounded h-25px" name="airport_id" id="FilterAirportId"
                            data-control="select2">
                            <option value="" selected>Select Airport</option>
                            @foreach ($airports as $airport)
                                <option value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                                    data-icao="{{ $airport->icao_code }}">{{ $airport->iata_code }} |
                                    {{ $airport->icao_code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <label class="my-0 ms-2">From</label>
                        <input class="datepicker input  rounded h-25px">
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input class="datepicker input  rounded h-25px">
                    </div>
                </div>

            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                            class="submitButton resetForm h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                            Search <i class="fa-search  fa-solid"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="row-mt-2">
        @can('Attendance Create')
            <div class="add-button col-12 col-lg-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#manualEntry">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Manual Entry
                </button>
            </div>
        @endcan

        <div class="mt-1">
            @can('Attendance Export')
                <div class="d-flex justify-content-end exportBtns me-5">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export
                    </button>
                    <div id="kt_datatable_export_menu"
                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>
    <div class="data-table">
        <div id="airline-service-container">
            <table class="table dataTable no-footer mt-4 tableStandard" id="attendanceTable">
                <thead class="h-20px">
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Date</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Day</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Staff Name</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Station</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Clock In</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Clock Out</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Total Hours</th>
                        <th class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                        <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Attendance Info</th>
                        <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
                    <tr>
                        <th class="px-3">User</th>
                        <th class="px-3">Time</th>
                        <th class="px-3">User</th>
                        <th class="px-3">Time</th>
                    </tr>
                    </tr>
                </thead>
                <tbody>


                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="manualEntry" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Manual Entry
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addform">
                    @csrf
                    <div class="modal-body py-2">

                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Employee</label>
                                <div class="input-group">
                                    <select class="input  rounded h-25px employee_id" name="employee_id"
                                        id="employee_id" data-control="select2">
                                        <option value="" selected>Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Station</label>
                                <div class="input-group">
                                    <input type="hidden" name="airport_id">
                                    <input class="input rounded h-25px" name="iata" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Date</label>
                                <div class="input-group">
                                    <input class="datepicker input rounded h-25px" name="date">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-7">
                                <label class="w-125px">Clock In</label>
                                <div class="input-group w-80px">
                                    <input class="input  rounded h-25px input-field date_time w-80px" name="clock_in">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-7">
                                <label class="w-150px text-end pe-10">Clock Out</label>
                                <div class="input-group w-80px">
                                    <input class="input  rounded h-25px input-field date_time w-80px"
                                        name="clock_out">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Reason</label>
                                <div class="input-group">
                                    <input class=" input  rounded h-25px" name="reason">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7 mb-4">
                                <label class="w-175px">Remarks</label>
                                <div class="input-group">
                                    <textarea class=" input  rounded " name="remarks"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editmanualEntry" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Manual Entry
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="editAttendanceForm">
                    @csrf

                    <input type="hidden" id="attendance_id">

                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Employee</label>
                                <div class="input-group">
                                    <select class="input  rounded h-25px employee_id" id="emp_id"
                                        data-control="select2">
                                        <option value="" selected>Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Station</label>
                                <div class="input-group">
                                    <input type="hidden" name="airport_id" id="airport_id">
                                    <input class="input rounded h-25px" name="iata" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Date</label>
                                <div class="input-group">
                                    <input class="datetimepicker-input bg-transparent w-100 rounded h-25px"
                                        id="date">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-7">
                                <label class="w-125px">Clock In</label>
                                <div class="input-group w-80px">
                                    <input class="input date_time  rounded h-25px input-field w-80px" id="clock_in">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-7">
                                <label class="w-150px text-end pe-10">Clock Out</label>
                                <div class="input-group w-80px">
                                    <input class="input  rounded h-25px input-field date_time w-80px" id="clock_out">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Reason</label>
                                <div class="input-group">
                                    <input class=" input  rounded h-25px" id="reason">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7 mb-4">
                                <label class="w-175px">Remarks</label>
                                <div class="input-group">
                                    <textarea class=" input  rounded " id="remarks"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="button"
                            class="submitButton h-30px updateAttendance submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deviceInfo" tabindex="-1" role="dialog" aria-labelledby="deviceInfoLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attendance Info
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">

                    <div class="row mt-2">
                        <div class="col-6 modal-table">
                            <div class="w-150px">
                                <label class="serviceHeading">Clock-In Details</label>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Device</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="modal-device"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Latitude</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="modal-lat"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Longitude</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="modal-long"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Address</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="modal-city"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">IP</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="modal-ip"></span>
                                    </span>
                                </div>

                                <!-- Proxy Used -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Proxy Used</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px"
                                        id="modal-proxy"></span>
                                </div>

                                <!-- Remarks -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Remarks</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 min-h-25px lh-lg w-250px"
                                        id="modal-remarks"></span>
                                </div>

                                <!-- Reason -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Reason</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 min-h-25px lh-lg w-250px"
                                        id="modal-reason"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 modal-table" id="timeout-details">
                            <div class="w-150px">
                                <label class="serviceHeading">Clock-Out Details</label>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <!-- Device -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Device</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="time-out-device"></span>
                                    </span>
                                </div>

                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Latitude</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="time-out-lat"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Longitude</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="time-out-long"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Address</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="time-out-city"></span>
                                    </span>
                                </div>
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">IP</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px">
                                        <span id="time-out-ip"></span>
                                    </span>
                                </div>

                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Proxy Used</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-250px"
                                        id="time-out-proxy"></span>
                                </div>
                                <!-- Remarks -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Remarks</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 min-h-25px lh-lg w-250px"
                                        id=""></span>
                                </div>

                                <!-- Reason -->
                                <div class="d-flex border-bottom pb-3 pt-2">
                                    <p class="fw-semibold w-125px my-2">Reason</p>
                                    <span
                                        class="rounded border border-dark my-1 border-opacity-25 ps-2 min-h-25px lh-lg w-250px"
                                        id=""></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#FilterAirportId').select2({
                    minimumResultsForSearch: Infinity, // Hides the search box
                    maximumSelectionLength: 2,
                    placeholder: 'Select Airport',

                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });
                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');


                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 4px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>

                </div>`
                    );
                }
                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');


                    return `${iata} | ${icao}`;
                }

                $('#manualEntry').on('shown.bs.modal', function() {
                    $('#employee_id').select2({
                        dropdownParent: $('#manualEntry'),
                        placeholder: "Select Employee",

                    });
                });

                $(".date_time").flatpickr({

                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,

                });

                var attendanceTable
                attendanceTable = $('#attendanceTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    fixedHeader: true,
                    scrollX: true,
                    initComplete: function() {
                        const $tableWrapper = $('#attendanceTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });

                // Filter Data
                $('#filterAttendanceForm').on('submit', function(e) {
                    e.preventDefault();

                    // Get form values
                    var employeeId = $('select[name="employee_id"]').val();
                    var airportId = $('select[name="airport_id"]').val();
                    var fromDate = $('input.datepicker').eq(0).val();
                    var toDate = $('input.datepicker').eq(1).val();

                    // Fetch filtered data
                    fetchAttendanceData(employeeId, airportId, fromDate, toDate);
                });

                // Reset form fields
                $('.resetForm').on('click', function(e) {
                    e.preventDefault();

                    // Reset form fields
                    $('select[name="employee_id"]').val('').trigger('change');
                    $('select[name="airport_id"]').val('').trigger('change');
                    $('input.datepicker').val('');
                    // Fetch all data (without filters)
                    if ($.fn.DataTable.isDataTable('#attendanceTable')) {
                        var table = $('#attendanceTable').DataTable();
                        table.destroy();
                        $('#attendanceTable tbody').empty();
                    }


                    // fetchAttendanceData('', '', '', '');
                });



                // Initialize Table with default data
                fetchAttendanceData('', '', '', '');


                function fetchAttendanceData(employeeId, airportId, fromDate, toDate) {
                    $.ajax({
                        url: "{{ route('hr.attendance.data') }}",
                        type: 'GET',
                        data: {
                            employee_id: employeeId,
                            airport_id: airportId,
                            from_date: fromDate,
                            to_date: toDate
                        },
                        success: function(response) {
                            $('#airline-service-container').html(response.html);

                            // Destroy existing DataTable instance if it exists
                            if ($.fn.DataTable.isDataTable('#attendanceTable')) {
                                $('#attendanceTable').DataTable().destroy();
                            }

                            // Reinitialize DataTable
                            attendanceTable = $('#attendanceTable').DataTable({
                                processing: true,
                                searching: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [
                                    [10, 25, 50, 100, 500, -1],
                                    [10, 25, 50, 100, 500, "All"]
                                ],
                                dom: 'lfrtip',
                                fixedHeader: true,
                                scrollX: true,
                                fixedColumns: {
                                    leftColumns: 4
                                },
                                ordering: true,
                                order: [],
                                columnDefs: [{
                                        targets: 0,
                                        orderable: false
                                    },
                                    {
                                        targets: '_all',
                                        orderable: true
                                    }
                                ],
                                initComplete: function() {
                                    const $tableWrapper = $('#attendanceTable').closest(
                                        '.dataTables_wrapper');
                                    const $scrollBody = $tableWrapper.find(
                                            '.dataTables_scrollBody')
                                        .first(); // Use first to avoid multiple matches
                                    enableHorizontalScrollOnDrag($scrollBody);
                                },
                                drawCallback: function(settings) {
                                    var table = this.api();
                                    table.column(0, {
                                        order: 'applied'
                                    }).nodes().each(function(cell, i) {
                                        cell.innerHTML = i + 1;
                                    });
                                }
                            });


                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error: ", error);
                        }
                    });
                }

                // show Airport against selected Employee
                $('.employee_id').on('change', function() {
                    var employeeId = $(this).val();

                    if (employeeId) {
                        $.ajax({
                            url: '/get-employee-airport/' + employeeId,
                            type: 'GET',
                            success: function(response) {
                                if (response.airport_id && response.iata) {
                                    $('input[name="iata"]').val(response
                                        .iata); // Show IATA in input field
                                    $('input[name="airport_id"]').val(response
                                        .airport_id); // Store ID in hidden field
                                } else {
                                    $('input[name="iata"]').val('No airport assigned');
                                    $('input[name="airport_id"]').val('');
                                }
                            },
                            error: function() {
                                $('input[name="iata"]').val('Not found');
                                $('input[name="airport_id"]').val('');
                            }
                        });
                    } else {
                        $('input[name="iata"]').val('');
                        $('input[name="airport_id"]').val('');
                    }
                });

                // Store attendance data

                $('#addform').on('submit', function(e) {
                    e.preventDefault(); // Prevent page reload

                    let formData = $(this).serialize();
                    $.ajax({
                        url: 'attendance_manual_entry',
                        type: "POST",
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#addform')[0].reset();
                                $('#manualEntry').modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                location.reload();
                            } else {
                                alert('Error store attendance!');
                            }
                        },
                        error: function() {
                            alert('Error processing request.');
                        }

                    });
                });

                // Edit Model
                $(document).on('click', '.editAttendanceBtn', function() {
                    var id = $(this).data('id');

                    // Fetch the data using AJAX
                    $.ajax({
                        url: '/attendance/edit/' + id,
                        type: 'GET',

                        success: function(response) {

                            // Populate modal fields
                            $('#attendance_id').val(response.id);
                            $('#emp_id').val(response.employee_id).trigger('change');
                            $('#airport_id').val(response.station_id).trigger('change');
                            $('#date').val(response.date);
                            $('#clock_in').val(response.clock_in);
                            $('#clock_out').val(response.clock_out);
                            $('#reason').val(response.reason); // Reason
                            $('#remarks').val(response.remarks); // Remarks

                            // Open the modal
                            $('#editmanualEntry').modal('show');
                        },
                        error: function() {
                            alert('Error fetching data!');
                        }
                    });
                });

                $(document).on('click', '.updateAttendance', function() {
                    var id = $('#attendance_id').val();
                    var employee_id = $('#emp_id').val();
                    var station_id = $('#airport_id').val();
                    var date = $('#date').val();
                    var clock_in = $('#clock_in').val();
                    var clock_out = $('#clock_out').val();
                    var reason = $('#reason').val();
                    var remarks = $('#remarks').val();

                    $.ajax({
                        url: '/attendance/update',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id,
                            employee_id: employee_id,
                            station_id: station_id,
                            date: date,
                            clock_in: clock_in,
                            clock_out: clock_out,
                            reason: reason,
                            remarks: remarks
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#editmanualEntry').modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                location.reload();
                            } else {
                                alert('Error updating operator!');
                            }
                        },
                        error: function() {
                            alert('Error processing request.');
                        }
                    });
                });


                $(document).on('click', '.delAttendanceBtn', function() {
                    var id = $(this).data('id');
                    if (confirm('Are you sure you want to delete this record?')) {
                        $.ajax({
                            url: '/attendance/delete/' + id,
                            type: 'GET',
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    location.reload();
                                } else {
                                    alert('Error deleting record!');
                                }

                            },
                            error: function() {
                                alert('Error deleting record!');
                            }
                        });
                    }
                });


                // Get Attendance Info

                $(document).on('click', '.attendance-info-btn', function() {
                    const id = $(this).data('id');

                    $.ajax({
                        url: `/attendance/info/${id}`,
                        method: 'GET',
                        success: function(data) {
                            $('#modal-ip').text(data.ip_address || 'N/A');
                            $('#modal-device').text(data.device_name || 'N/A');
                            $('#modal-proxy')
                                .text(data.used_proxy === 'yes' ? 'Yes' : 'No')
                                .css('color', data.used_proxy === 'yes' ? 'red' : 'green');
                            $('#modal-city').text(data.city || 'N/A');
                            $('#modal-remarks').text(data.remarks || 'N/A');
                            $('#modal-reason').text(data.reason || 'N/A');
                            $('#modal-lat').text(data.latitude || 'N/A');
                            $('#modal-long').text(data.longitude || 'N/A');
                            $('#time-out-ip').text(data.time_out_ip || 'N/A');
                            $('#time-out-device').text(data.time_out_device || 'N/A');
                            $('#time-out-proxy').text(data.time_out_used_proxy === 'yes' ? 'Yes' :
                                    'No')
                                .css('color', data.time_out_used_proxy === 'yes' ? 'red' : 'green');
                            $('#time-out-city').text(data.time_out_cityName || 'N/A');
                            $('#time-out-lat').text(data.time_out_latitude || 'N/A');
                            $('#time-out-long').text(data.time_out_longitude || 'N/A');

                            $('#deviceInfo').modal('show'); // Bootstrap jQuery version
                        },
                        error: function() {
                            alert('Failed to fetch attendance details.');
                        }
                    });
                });

            });
        </script>
    @endpush

</x-default-layout>
