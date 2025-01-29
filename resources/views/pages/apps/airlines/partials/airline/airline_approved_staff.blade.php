<div class="add-search row align-items-center mt-md-1">
    <div id="flash-message-container"></div>
    <style>
        /* .ms-options-wrap>button:focus,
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
        } */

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
                    {{--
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
                    --}}
                </select>
                <button type="button" id="authorizeAccessButtons" class="btn btn-primary btn-sm text-nowrap ms-5">Authorize Access</button>
            </div>

            <div class="col-lg-7 col-sm-6 pe-0 d-flex justify-content-end">
                <div>
                    <label class="form-check-label fw-medium" for="approvedStaffSwitch"
                        style="color: var(--bs-body-color)">Edit </label>
                    <input class="form-check-input" style="margin-bottom: 7px;" type="checkbox" role="switch" id="approvedStaffSwitch">
                </div>

                <button type="button" id="submitSelection" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0 w-95px d-none">Save
                            <i class="fa-save fa-solid"></i></button>
            </div>

            @include('pages.apps.airlines.partials.airline.approved_staff_listing')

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
                } else {
                    $('#submitSelection').addClass('d-none');
                    view_airline_approved_staff();
                }
            });

            $(document).on('click','#approvedStaffTab',function(){
                $('#submitSelection').addClass('d-none');
                $('#approvedStaffSwitch').prop('checked', false);
                getUnAuthorizedEmployees();
                view_airline_approved_staff();
            });
        });

        function getUnAuthorizedEmployees()
        {
            $.ajax({
                url: '{{ route("admin.un-authorize-employees") }}',
                method: 'GET',
                data: {
                   'airline_id':"{{$airline_id}}",
                },
                // dataType: 'json',
                success: function (response) {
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
                error: function (xhr) {
                    console.error("An error occurred: ", xhr);
                    handleError(xhr);
                }
            });
        }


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
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function (response) {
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
                error: function (xhr) {
                    console.error("An error occurred: ", xhr);
                    alert('An error occurred while authorizing access.');
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('An unexpected error occurred.');
                    }
                },
            });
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

 
        $(document).ready(function () {
            // $('#authorizeAccessButtons').off('click').one('click', function (e) {
            $(document).on('click','#authorizeAccessButtons',function(){

                let selectedOptions = $('#employeeSelection option:selected');
                let selectedEmployees = [];
                let airportIds = [];

                selectedOptions.each(function () {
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
                    url: '{{ route("admin.authorize.access") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_ids: selectedEmployees,
                        airport_ids: airportIds,
                        airline_id: '{{ $airline_id }}'
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log('Server response:', response);
                        if (response.success) {
                            renderFlashMessage();

                            $('#employeeSelection').val(null).trigger('change');
                            $('#submitSelection').addClass('d-none');
                            $('#approvedStaffSwitch').prop('checked', false);
                            getUnAuthorizedEmployees();
                            view_airline_approved_staff();
                            $('#authorizeAccessButtons').prop('disabled', false).text('Save Changes');
                            
                        } else {
                            console.error('Authorization failed. Server response:', response);
                            $('#authorizeAccessButtons').prop('disabled', false).text('Save Changes');
                        }
                    },
                    error: function (xhr) {
                        $('#authorizeAccessButtons').prop('disabled', false).text('Save Changes');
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

    </script>
@endpush
