    <div id="flash-message-container"></div>
    <style>
        #ms-list-9,
        #ms-list-9 button {
            width: 253px !important;
            height: 29px !important;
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
            left: -200px !important;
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
        <div class="add-search row align-items-center mt-md-1">

            <div class="py-1 w-100 pe-0 row">
                <div class="col-lg-5 col-sm-6 d-flex align-items-center">
                    <select id="employeeSelection" type="text"
                        class="multiselect border-0 w-100 h-30px bg-opacity-10 bg-primary me-3" multiple>
                    </select>
                    <button type="button" id="authorizeAccessButtons"
                        class="btn btn-primary btn-sm text-nowrap ms-5">Authorize Access</button>
                </div>



                <div class="col-lg-7 col-sm-6 pe-0 d-flex justify-content-end align-items-center">
                    @can('Airline Detail Approved Staff Edit')
                        <div class="form-check form-switch d-flex align-items-center mt-3">
                            <label class="form-check-label fw-medium me-20 text-dark" for="approvedStaffSwitch">Edit
                            </label>
                            <input class="form-check-input w-75px h-25px rounded" style="margin-bottom: 7px;"
                                type="checkbox" role="switch" id="approvedStaffSwitch">
                        </div>
                    @endcan
                </div>
                <div class="col-sm-7 d-flex ps-10 align-items-center">
                    <div class="w-90px d-flex align-items-center">
                        <input class="border border-1 border-black select-all-checkbox h-15px w-15px" flight-for="Live"
                            type="checkbox" id="selectAllSTAFF" aria-label="Select All">
                        <label class="mb-3" for="selectAllSTAFF">Select All</label>
                    </div>
                    <div class="ps-1">
                        <button type="button" class="deleteBtn delStaffBTN rounded fs-7 py-1">Delete selected
                            staff</button>
                    </div>
                </div>
                <div class="col pe-0 d-flex justify-content-end align-items-center">
                    <button type="button" id="submitSelection"
                        class="submitButton mt-2 submitButton-green d-flex justify-content-between align-items-center me-0 w-75px h-25px d-none">Save
                        <i class="fa-save fa-solid"></i></button>
                    <div class="d-flex justify-content-end exportBtns ms-2">
                        @can('Airline Operator Export')
                            <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1"
                                data-kt-menu-trigger="click" style="background-color: #00bec1 !important;"
                                data-kt-menu-placement="bottom-end">
                                {{-- <i class="ki-duotone ki-exit-up fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i> --}}
                                Export
                            </button>
                        @endCan
                        @can('Airline Operator Clipboard')
                            <div id="kt_datatable_export_menu"
                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns copyToClipboardStaff">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcelStaff">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsvStaff">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdfStaff">Export to PDF</button>
                                </div>
                            </div>
                        @endCan
                    </div>
                </div>
            </div>
            @include('pages.apps.airlines.partials.airline.approved_staff_listing')

        </div>
    @endif




    @push('scripts')
        <script>
            $(document).off('click', '.AirlineDeletes').on('click', '.AirlineDeletes', function() {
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
                        success: function(response) {
                            // Handle success
                            $.get('/get-flash-message', function(flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });
                            view_airline_approved_staff();
                            // Remove the row after successful deletion
                            // $('tr[data-employee-id="' + employeeId + '"][data-airline-id="' + airlineId + '"]').remove();
                        },
                        error: function(xhr) {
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

            $(document).ready(function() {
                $(document).on('change', '#approvedStaffSwitch', function() {
                    if ($(this).is(':checked')) {
                        view_airline_approved_staff(1);
                        $('#submitSelection').removeClass('d-none');
                    } else {
                        $('#submitSelection').addClass('d-none');
                        view_airline_approved_staff();
                    }
                });

                $(document).on('click', '#approvedStaffTab', function() {
                    $('#submitSelection').addClass('d-none');
                    $('#approvedStaffSwitch').prop('checked', false);
                    getUnAuthorizedEmployees();
                    view_airline_approved_staff();
                });
            });

            function getUnAuthorizedEmployees() {
                $.ajax({
                    url: '{{ route('admin.un-authorize-employees') }}',
                    method: 'GET',
                    data: {
                        'airline_id': "{{ $airline_id }}",
                    },
                    // dataType: 'json',
                    success: function(response) {
                        $('#employeeSelection').empty();

                        const options = response.employees.map(employee => ({
                            name: `${employee?.user?.airport?.iata_code} - ${employee.first_name} ${employee.last_name}`,
                            value: employee.id,
                            checked: false,
                            attributes: {
                                airport_id: `${employee?.user?.airport_id || ''}`,
                            }
                        }));
                        $('#employeeSelection').multiselect('loadOptions', options);

                    },
                    error: function(xhr) {
                        console.error("An error occurred: ", xhr);
                        handleError(xhr);
                    }
                });
            }


            $('#submitSelection').off('click').on('click', function() {
                $('#approved_staff_listing').DataTable().search('').draw();
                $('#loader').show();
                setTimeout(function() {
                    var requests = [];
                    $('.single-checkbox').each(function() {
                        var temp = {
                            isChecked: $(this).prop('checked'),
                            airlineId: $(this).data('airline-id'),
                            serviceId: $(this).data('service-id'),
                            userId: $(this).data('user-id'), // Ensure this changes per checkbox
                            airportId: $(this).data('airport-id')
                        };

                        // console.log("Processing checkbox for user:", temp.userId); // Debug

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
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        success: function(response) {
                            $('#loader').hide();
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
                        error: function(xhr) {
                            console.error("An error occurred: ", xhr);
                            alert('An error occurred while authorizing access.');
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                toastr.error(xhr.responseJSON.message);
                            } else {
                                toastr.error('An unexpected error occurred.');
                            }
                        },
                    });
                }, 3000);
            });

            /*function updateSelectAllCheckbox(row) {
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
            });*/


            $(document).ready(function() {
                // $('#authorizeAccessButtons').off('click').one('click', function (e) {
                $(document).on('click', '#authorizeAccessButtons', function() {

                    let selectedOptions = $('#employeeSelection option:selected');
                    let selectedEmployees = [];
                    let airportIds = [];

                    selectedOptions.each(function() {
                        selectedEmployees.push($(this).val());
                        airportIds.push($(this).attr('airport_id'));
                    });

                    if (selectedEmployees.length === 0) {
                        alert('Please select at least one employee.');
                        return;
                    }

                    $.ajax({
                        beforeSend: function() {
                            $('#authorizeAccessButtons').prop('disabled', true).text('Wait...');
                        },
                        url: '{{ route('admin.authorize.access') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            employee_ids: selectedEmployees,
                            airport_ids: airportIds,
                            airline_id: '{{ $airline_id }}'
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log('Server response:', response);
                            if (response.success) {
                                renderFlashMessage();

                                $('#employeeSelection').val(null).trigger('change');
                                $('#submitSelection').addClass('d-none');
                                $('#approvedStaffSwitch').prop('checked', false);
                                getUnAuthorizedEmployees();
                                view_airline_approved_staff();
                                $('#authorizeAccessButtons').prop('disabled', false).text(
                                    'Save Changes');

                            } else {
                                console.error('Authorization failed. Server response:', response);
                                $('#authorizeAccessButtons').prop('disabled', false).text(
                                    'Save Changes');
                            }
                        },
                        error: function(xhr) {
                            $('#authorizeAccessButtons').prop('disabled', false).text(
                                'Save Changes');
                            console.error("An error occurred: ", xhr);
                            handleError(xhr);
                        }
                    });
                });
            });

            function renderFlashMessage() {
                $.get('/get-flash-message', function(flasherHtml) {
                    $('#flash-message-container').html(flasherHtml);
                });
            }

            function handleError(xhr) {
                console.error("An error occurred: ", xhr);
                let message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                toastr.error(message);
            }

            // Bulk Delete Staff
            $(document).on('change', '#selectAllSTAFF', function() {
                $('.staff-checkbox').prop('checked', $(this).is(':checked'));
            });

            // Uncheck "Select All" if any single checkbox is unchecked
            $(document).on('change', '.staff-checkbox', function() {
                if (!$(this).is(':checked')) {
                    $('#selectAllSTAFF').prop('checked', false);
                }
            });

            $(document).on('click', '.delStaffBTN', function() {
                let selectedStaff = [];

                $('.staff-checkbox:checked').each(function() {
                    selectedStaff.push({
                        staff_id: $(this).val(),
                        airline_id: $(this).data('airline-id')
                    });
                });

                if (selectedStaff.length === 0) {
                    alert('Please select at least one staff to delete.');
                    return;
                }

                if (!confirm("Are you sure you want to delete selected staff?")) {
                    return;
                }

                $.ajax({
                    url: '/delete-bulk-approve-staff',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        staff: selectedStaff // send array of objects
                    },
                    success: function(response) {
                        $.get('/get-flash-message', function(flasherHtml) {
                            $('#flash-message-container').html(flasherHtml);
                        });
                        view_airline_approved_staff();
                    },
                    error: function() {
                        alert("Server error occurred.");
                    }
                });
            });
        </script>
    @endpush
