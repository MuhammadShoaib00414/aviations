<style>
    #attendanceTable tr {
        background: white !important
    }

    #attendanceTable td {
        border: 1px solid #ddd !important
    }

    #attendanceTable_wrapper .dataTables_length {
        padding-right: 1.5rem !important;
    }
</style>
<div class="card my-2">
    <div class="card-body py-3 px-5">
        <div class="row">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col-lg-2 col-sm-6 mt-3">
                <label class="ps-2 mb-0 w-50px">From</label>
                <div class="input-group">
                    <input type="text" id="from_date" name="from_date" autocomplete="off"
                        class="datetimepicker-input input rounded h-25px">
                </div>
            </div>
            <div class="col-lg-2 col-sm-6 mt-3">
                <label class="ps-2 mb-0 w-50px">To</label>
                <div class="input-group">
                    <input type="text" id="to_date" name="to_date" autocomplete="off"
                        class="datetimepicker-input input rounded h-25px">
                </div>
            </div>

        </div>

    </div>
    <div class="card-footer p-1">
        <div class="col-sm-12 mt-1 ">
            <div class="d-flex justify-content-end pe-6">
                <button type="button" id="resetFilter"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                    Reset
                    <i class="fa-refresh  fa-solid"></i> </button>
                <button type="button" id="searchFilter"
                    class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                    Search <i class="fa-search  fa-solid"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">

    <div class="col mt-1 pe-4">
        <div class="d-flex justify-content-end exportBtns pe-5">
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
    </div>
</div>
<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="attendanceTable">
        <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5">No</th>
                <th class="text-center align-middle text-nowrap px-5">Date</th>
                <th class="text-center align-middle text-nowrap px-5">Day</th>
                <th class="text-center align-middle text-nowrap px-5">Clock In</th>
                <th class="text-center align-middle text-nowrap px-5">Clock Out</th>
                <th class="text-center align-middle text-nowrap px-5">Total Hours</th>
                <th class="text-center align-middle text-nowrap px-5">Updated By</th>
                <th class="text-center align-middle text-nowrap px-5">Updated At</th>
                <th class="text-center align-middle text-nowrap px-5">Attendance Info</th>
                <th class="text-center align-middle text-nowrap px-5">Action</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
            <tr>
                <td class="totalTd text-center text-light oceanBg" colspan="4"></td>
                <td class="totalTd text-light oceanBg">Total</td>
                <td class="totalTd text-light oceanBg"></td>
                <td class="totalTd text-light oceanBg" colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</div>
<div class="modal fade" id="editmanualEntry" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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

            <form id="editAttendanceForm">
                @csrf

                <input type="hidden" id="attendance_id">

                <div class="modal-body py-2">
                    <div class="row">

                        <input type="hidden" name="employee_id" id="EmployeeID">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Station</label>
                            <div class="input-group">
                                <select class="input  rounded h-25px" id="att_station_id">
                                    <option value="">Select Station</option>
                                    @foreach ($handlingairports as $codes)
                                        <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                            data-iata="{{ $codes->iata_code }}">
                                            {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Date</label>
                            <div class="input-group">
                                <input class="datetimepicker-input w-100 rounded h-25px" id="date">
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

<script>
    $(document).ready(function() {

        $('.datetimepicker-input').datetimepicker({
            format: 'Y-m-d',
            timepicker: false,
            closeOnDateSelect: true,

        });

        $('#att_station_id').select2({
            dropdownParent: $("#editmanualEntry"),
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
                `<div style="display: grid; grid-template-columns: 30px 5px 40px 15px 2fr; gap: 3px;">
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

        $('#searchFilter').on('click', function() {
            let fromDate = $('#from_date').val();
            let toDate = $('#to_date').val();

            fetchAttendanceData(fromDate, toDate);

        });

        // // Initialize Table with default data
        // fetchAttendanceData('', '', '', '');

        var attendanceTable;

        $(document).on('click', '#attendanceTab', function() {
            fetchAttendanceData('', '');
        });

        function fetchAttendanceData(fromDate, toDate) {
            if ($.fn.DataTable.isDataTable('#attendanceTable')) {
                $('#attendanceTable').DataTable().destroy();
            }

            attendanceTable = $('#attendanceTable').DataTable({
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#attendanceTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 2
                },
                scrollX: true,
                type: 'GET',
                ajax: {
                    url: '/attendance-data',
                    data: function(d) {
                        d.staff_id = "{{ $edit_user_id }}";
                        d.from_date = fromDate;
                        d.to_date = toDate;
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'date',
                        className: 'text-center'
                    },
                    {
                        data: 'day',
                        name: 'day',
                        className: 'text-center'
                    },
                    {
                        data: 'clock_in',
                        name: 'clock_in',
                        className: 'text-center'
                    },
                    {
                        data: 'clock_out',
                        name: 'clock_out',
                        className: 'text-center'
                    },
                    {
                        data: 'total_hours',
                        name: 'total_hours',
                        className: 'text-center'
                    },
                    {
                        data: 'updated_by',
                        name: 'updated_by',
                        className: 'text-center'
                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        className: 'text-center'
                    },
                    {
                        data: 'attendance_info',
                        name: 'attendance_info',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    }
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Function to remove formatting and convert to float
                    var floatVal = function(i) {
                        if (typeof i === 'string') {
                            return parseFloat(i.replace(/[^\d.-]/g, '')) || 0;
                        }
                        return typeof i === 'number' ? i : 0;
                    };

                    // Calculate total hours for the current page/filter
                    var pageTotal = api
                        .column(5, {
                            page: 'current'
                        }) // Column index 5 (Total Hours)
                        .data()
                        .reduce(function(a, b) {
                            return floatVal(a) + floatVal(b);
                        }, 0);

                    // Format the total value for display
                    var pageTotalFormatted = pageTotal.toFixed(2);
                    var displayTotal = window.totalAttendanceHours || pageTotalFormatted;

                    // Correctly target footer columns
                    $(api.column(4).footer()).html(
                        '<strong>Total</strong>'); // "Total" text in column 5
                    $(api.column(5).footer()).html(
                        `<strong>${displayTotal}</strong>`); // Total hours in column 6
                },


            });
        }




        // Reset Button Click
        $('#resetFilter').on('click', function() {
            $('#from_date').val('');
            $('#to_date').val('');

            fetchAttendanceData('', '');
        });

        // Delete Button Click
        $(document).on('click', '.delAttendanceBtn', function() {
            var id = $(this).data('id');
            if (confirm('Are you sure you want to delete this record?')) {
                $.ajax({
                    url: '/attendance/delete/' + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            attendanceTable.ajax.reload();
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

        $(document).on('click', '.editAttendanceBtn', function() {
            var id = $(this).data('id');

            // Fetch the data using AJAX
            $.ajax({
                url: '/attendance/edit/' + id,
                type: 'GET',

                success: function(response) {

                    // Populate modal fields
                    $('#attendance_id').val(response.id);

                    $('#att_station_id').val(response.station_id).trigger('change');
                    $('#EmployeeID').val(response.employee_id)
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
            var employee_id = $('#EmployeeID').val();
            var station_id = $('#att_station_id').val();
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
                        attendanceTable.ajax.reload();
                    } else {
                        alert('Error updating operator!');
                    }
                },
                error: function() {
                    alert('Error processing request.');
                }
            });
        });


        $(".date_time").flatpickr({

            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,

        });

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
