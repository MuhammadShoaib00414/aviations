<div class="add-search row align-items-center mt-md-1">
    <div id="flash-message-container"></div>
    <style>
        .ms-options-wrap>button:focus,
        .ms-options-wrap>button {
            height: 30px;
        }

        #ms-list-4,
        #ms-list-4 button {
            width: 253px !important;
            height: 29px !important;
        }

        #ms-list-4 button span {
            padding-left: 10px
        }

        .un-checked-check {
            display: none;
        }

        div#approvedstaff_table_length {
            position: absolute !important;
            right: 0 !important;
        }

        div#approvedstaff_tables_edit_length {
            position: absolute !important;
            right: 0 !important;
        }

        div.dataTables_wrapper div.dataTables_filter {
            text-align: left !important;
        }

        div#approvedstaff_table_edit {
            width: 100%;
        }

        td.sorting_1.dtfc-fixed-left {
            text-align: center;
        }
        div#approvedstaff_tables_edit_info {
            display: none;
        }

        span.theme-avtar_view {
            left: -200px!important;
            position: absolute !important;
            margin-top: 15px !important;
            font-size: bold !important;
        }
        span.theme-avtar {
            left: -247px !important;
            position: absolute !important;
            margin-top: 15px !important;
            font-size: bold !important;
        }


        div#approvedstaff_table_info {
            display: none;
        }

        #approvedstaff_table,
        #approvedstaff_tables_edit {
            width: 100%;
        }

        .dataTables_wrapper {
            width: 100%;
            overflow: auto;
        }
        .deleteBtn:hover {
            background-color: #c82333;
        }

    </style>

    @if ($mode == 'edit')

        <div class="py-1 w-100 pe-0 row">
            <div class="col-lg-5 col-sm-6 d-flex align-items-center">
                <select id="employeeSelection" type="text" class="multiselect border-0 w-100 h-30px bg-opacity-10 bg-primary me-3" multiple>
                    @php
                        // Fetch users related to employees
                        $users = \DB::table('users')
                            ->whereIn('id', $employees->pluck('user_id'))
                            ->get()
                            ->keyBy('id');

                        // Fetch airports handling staff
                        $airports = \DB::table('airports')
                            ->where('handling_airport', 1)
                            ->whereIn('id', $users->pluck('airport_id'))
                            ->get()
                            ->keyBy('id');

                        // Prepare data for sorting
                        $employee_airport_data = $employees->map(function ($employee_airport) use ($users, $airports, $airlineId) {
                            $user = $users->get($employee_airport->user_id);
                            $airport = $airports->get($user->airport_id ?? null);
                            $staff_exist = \DB::table('staff_airport')
                                ->where('employee_id', $employee_airport->id)
                                ->where('airline_id', $airlineId)
                                ->exists();

                            return $airport && !$staff_exist
                                ? [
                                    'employee_id' => $employee_airport->id,
                                    'airport_name' => $airport->name,
                                    'airport_id' => $airport->id,
                                    'airport_code' => $airport->iata_code,
                                    'first_name' => $employee_airport->first_name,
                                    'last_name' => $employee_airport->last_name,
                                ]
                                : null;
                        })->filter()->sortBy([
                            ['airport_name', 'asc'],
                            ['first_name', 'asc'],
                        ]);
                    @endphp

                    @foreach($employee_airport_data as $data)
                        <option value="{{ $data['employee_id'] }}" data-airport-id="{{ $data['airport_id'] }}">
                            {{ $data['airport_code'] . ' - ' . $data['first_name'] . ' ' . $data['last_name'] }}
                        </option>
                    @endforeach
                </select>
                <button type="button" id="authorizeAccessButtons" class="btn btn-primary btn-sm text-nowrap ms-5">Authorize Access</button>
            </div>

            <div class="col-lg-7 col-sm-6 pe-0 d-flex justify-content-end">
                {{-- <div class="d-flex justify-content-end exportBtns align-items-center">
                    <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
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
                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                    <div data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary btn-sm w-95px  me-5" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="6e9sr">
                            <i class="ki-duotone ki-filter fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Filters
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                            id="kt-toolbar-filter">
                            <div class="px-7 py-5">
                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5">
                                <section class="mb-10">
                                    <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                        <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">

                                            <option selected="" value="Y">Online</option>
                                            <option value="N">Offline</option>&gt;
                                        </select>
                                    </div>
                                </section>

                                <div class="d-flex justify-content-end">
                                    <button
                                        class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                    <button class="btn-filter-apply btn btn-sm btn-primary"
                                        data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply</button>
                                </div>


                            </div>
                        </div>

                    </div>
                    <button type="button" onclick="toggleTables()" id="editButton" class="submitButton h-30px submitButton-yellow w-95px d-flex justify-content-between align-items-center text-nowrap px-2 float-end mx-0">
                        Edit <i class="fa-edit fa-solid"></i>
                    </button>
                </div> --}}

                <div>
                    <label class="form-check-label fw-medium" for="approvedStaffSwitch"
                        style="color: var(--bs-body-color)">Edit </label>
                    <input class="form-check-input" style="margin-bottom: 7px;" type="checkbox" role="switch" id="approvedStaffSwitch">
                </div>

                <button type="button" id="submitSelection" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0 w-95px d-none">Save
                            <i class="fa-save fa-solid"></i></button>
            </div>

                @include('pages.apps.airlines.partials.airline.approved_staff_listing')
            {{-- 
            <div id="viewAS">
            </div>
            <div id="editAS" style="display: none;">
                @include('pages.apps.airlines.partials.airline.approved_staff_edit')
            </div>
            --}}
        </div>
    @endif


</div>



@push('scripts')

    <script>
        $(document).off('click', '.AirlineDeletes').on('click', '.AirlineDeletes', function () {
            var employeeId = $(this).data('employee-id');
            var airlineId = $(this).data('airline-id');

            if (confirm('Are you sure you want to delete this employee from all airports?')) {
                $.ajax({
                    type: 'POST',
                    url: '/hr/delete-employee-airline',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        employee_id: employeeId,
                        airline_id: airlineId,
                        _token: '{{ csrf_token() }}'
                    }),
                    success: function (response) {
                        // Handle success
                        $.get('/get-flash-message', function (flasherHtml) {
                            $('#flash-message-container').html(flasherHtml);
                        });
                        view_airline_approved_staff();
                        // Remove the row after successful deletion
                        // $('tr[data-employee-id="' + employeeId + '"][data-airline-id="' + airlineId + '"]').remove();
                    },
                    error: function (xhr) {
                        console.error("An error occurred: ", xhr);
                        alert('An error occurred while deleting the employee from the airline.');
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('An unexpected error occurred.');
                        }
                    }
                });
            }
        });

        $(document).ready(function () {
            $(document).on('change', '#approvedStaffSwitch', function () {
                if ($(this).is(':checked')) {
                    view_airline_approved_staff(1);
                    $('#submitSelection').removeClass('d-none');
                    // $("#edit_airline_handling_airports").click();
                    // $("#viewAS").css('display', 'none');
                    // $('#editAS').css('display', 'block');
                } else {
                    $('#submitSelection').addClass('d-none');
                    view_airline_approved_staff();
                    // $("#editAS").css('display', 'none');
                    // $('#viewAS').css('display', 'block');
                }
            });

            /*// Initialize the first table
            if (!$.fn.DataTable.isDataTable('#approvedstaff_table')) {
                var staffList1 = $('#approvedstaff_table').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    }
                });

                $('#search-input').on('keyup', function () {
                    staffList1.search($(this).val()).draw();
                });
            }

            // Initialize the second table
            if (!$.fn.DataTable.isDataTable('#approvedstaff_tables_edit')) {
                var staffList2 = $('#approvedstaff_tables_edit').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    }
                });

                $('#search-input').on('keyup', function () {
                    staffList2.search($(this).val()).draw();
                });
            }

            // Adjust DataTable layout when showing the edit table
            $('#editButton').on('click', function () {
                // $('#approvedstaff_table').hide(); // Hide the first table
                // $('#approvedstaff_tables_edit').show(); // Show the edit table

                // Ensure proper column alignment for the edit table
                var table = $('#approvedstaff_tables_edit').DataTable();
                table.columns.adjust().fixedColumns().relayout();
            });*/
        });

        $('#submitSelection').off('click').on('click', function () {
            var requests = [];

            $('.single-checkbox').each(function () {
                var temp = {};
                temp['isChecked'] = $(this).prop('checked');
                temp['airlineId'] = $(this).data('airline-id');
                temp['serviceId'] = $(this).data('service-id');
                temp['userId'] = $(this).data('user-id');
                temp['airportId'] = $(this).data('airport-id'); // Add airport_id here

                requests.push(temp);
            });

            $.ajax({
                type: 'POST',
                url: '/hr/store-staff-all-services',
                contentType: 'application/json',
                data: JSON.stringify({
                    allCheckboxes: requests,
                    _token: '{{ csrf_token() }}'
                }),
                success: function (response) {
                    $('#submitSelection').addClass('d-none');
                    $('#approvedStaffSwitch').prop('checked', false);
                    renderFlashMessage();
                    view_airline_approved_staff();
                    // $.get('/get-flash-message', function (flasherHtml) {
                    //     $('#flash-message-container').html(flasherHtml);
                    // });
                    // setTimeout(function () {
                    //     location.reload();
                    // }, 3000); // Refresh the page after 5 seconds
                },
                error: function (xhr) {
                    console.error("An error occurred: ", xhr);
                    alert('An error occurred while authorizing access.');
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('An unexpected error occurred.');
                    }
                }
            });
        });

        function updateSelectAllCheckbox(row) {
            var allCheckboxes = row.find('.single-checkbox');
            var allChecked = true;

            allCheckboxes.each(function () {
                if (!$(this).prop('checked')) {
                    allChecked = false;
                    return false;
                }
            });

            row.find('.row-checkbox').prop('checked', allChecked);
        }

        $('tbody tr').each(function () {
            updateSelectAllCheckbox($(this));
        });

        /*function toggleTables() {
            var table1 = document.getElementById("approvedstaff_table_edit");
            var table2 = document.getElementById("approvedstaff_table_default");
            var submitSelection = document.getElementById("submitSelection");

            // Toggle visibility
            if (table1.style.display === "none") {
                table1.style.display = "block";  // Show table1
                table1.classList.add('d-inline-block');
                table2.style.display = "none";   // Hide table2

                $('#submitSelection').removeClass('d-none');

            } else {
                table1.style.display = "none";   // Hide table1
                table1.classList.remove('d-inline-block');
                table2.style.display = "block";  // Show table2
                $('#submitSelection').addClass('d-none');

            }
        }*/

        $(document).ready(function () {
            // Remove any existing click handlers to ensure no duplicate bindings
            $('#authorizeAccessButtons').off('click').one('click', function (e) {
                e.preventDefault(); // Prevent default behavior
                e.stopPropagation(); // Prevent event bubbling

                console.log('Authorize Access button clicked.');

                let selectedOptions = $('#employeeSelection option:selected');
                let selectedEmployees = [];
                let airportIds = [];

                console.log('Selected options:', selectedOptions);

                // Gather selected employee IDs and airport IDs
                selectedOptions.each(function () {
                    selectedEmployees.push($(this).val());
                    airportIds.push($(this).data('airport-id'));
                });

                console.log('Selected Employees:', selectedEmployees);
                console.log('Airport IDs:', airportIds);

                if (selectedEmployees.length === 0) {
                    console.log('No employees selected.');
                    alert('Please select at least one employee.');
                    return;
                }

                console.log('Preparing to send AJAX request.');
                $.ajax({
                    url: '{{ route("admin.authorize.access") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_ids: selectedEmployees,
                        airport_ids: airportIds,
                        airline_id: '{{ $airlineId }}'
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log('Server response:', response);
                        if (response.success) {
                            console.log('Access authorized successfully.');
                            renderFlashMessage();

                            // Clear the selection
                            $('#employeeSelection').val(null).trigger('change');
                            $('#submitSelection').addClass('d-none');
                            $('#approvedStaffSwitch').prop('checked', false);
                            view_airline_approved_staff();
                            // Schedule a page reload after 5 seconds
                            // setTimeout(function () {
                            //     location.reload();
                            // }, 5000);

                            // Second AJAX call for additional data
                            // fetchAdditionalData();
                        } else {
                            console.error('Authorization failed. Server response:', response);
                        }
                    },
                    error: function (xhr) {
                        console.error("An error occurred: ", xhr);
                        handleError(xhr);
                    }
                });
            });
        });

        function renderFlashMessage() {
            $.get('/get-flash-message', function (flasherHtml) {
                $('#flash-message-container').html(flasherHtml);
            });
        }

        function handleError(xhr) {
            console.error("An error occurred: ", xhr);
            let message = xhr.responseJSON?.message || 'An unexpected error occurred.';
            toastr.error(message);
        }

        /*function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_table_default');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }

        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_table_edit');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }

        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_tables_edit');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }*/

    </script>
@endpush
