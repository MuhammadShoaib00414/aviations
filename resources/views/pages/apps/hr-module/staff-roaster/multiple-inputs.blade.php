@push('styles')
    <style>
        .select2.select2-container.select2-container--bootstrap5 {
            width: 100% !important;
        }
    </style>
@endpush
<div id="dynamicRowsMultiple">
    <div class="row data-row">
        <div class="row">
            <div class="col-12">
                <div class="row px-3 mt-4">

                    <div class="col-lg-2 col-sm-6 mt-4">
                    <label class="pe-1 mb-0 w-75px">Airports</label>
                    <div class="input-group">
                        <select name="handling_airport" id="handling_airport" autocomplete="off"
                            class="input rounded h-25px" onchange="loadEmployees(this.value)">
                            <option value="">SELECT</option>
                            @foreach ($handling_airlines as $handling_airline)
                                <option value="{{ $handling_airline->id }}">
                                    {{ $handling_airline->iata_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
    
                </div>
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Staff</label>
                        <div class="input-group">
                            <select name="employee_id[]" id="employeeSelect" autocomplete="off"
                                class="input rounded h-25px">
                                <option>SELECT</option>

                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <div class="d-flex">
                            <label class="pe-1 mb-0 w-75px">Condition</label>
                            <div class="d-flex align-items-center mt-n2">
                                <button class="button bg-transparent border-0" data-bs-toggle="modal"
                                    data-bs-target="#CreateConditionMultiple">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>

                            </div>
                        </div>
                        <div class="input-group d-flex">

                            <select name="condition_id[]" autocomplete="off" class="input rounded h-25px w-170px">
                                <option>SELECT</option>
                                @foreach ($conditions as $condition)
                                    <option value="{{ $condition->id }}">
                                        {{ $condition->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">SLA</label>
                        <div class="input-group">
                            <select autocomplete="off" name="sla_id[]" class="input rounded h-25px">
                                <option>SELECT</option>
                                @foreach ($sla as $data)
                                    <option value="{{ $data->id }}">{{ $data->abbr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">RMKS</label>
                        <div class="input-group">
                            <input required="" type="text" name="remarks[]" autocomplete="off"
                                class="input rounded h-25px" value="" id="name">
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Airline</label>
                        <div class="input-group">
                            <select name="airline_id[]" autocomplete="off" class="input rounded h-25px">
                                <option value="">SELECT</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}">
                                        {{ $airline->iata }} | {{ $airline->icao }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Year</label>
                        <div class="input-group">
                            <select name="year" id="yearSelect" class="input rounded h-25px">
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Month</label>
                        <div class="input-group">
                            <select name="month" id="monthSelect" class="input rounded h-25px">
                                <option value="">SELECT</option>
                                <option value="01">January</option>
                                <option value="02">February</option>
                                <option value="03">March</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">June</option>
                                <option value="07">July</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Date</label>
                        <div class="input-group">
                            <select name="dates[]" id="dateSelect" class="input rounded h-25px" multiple>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Shift</label>

                        <div class="input-group">
                            <select name="shift_id[]" autocomplete="off" class="input rounded h-25px shiftDropdown">
                                <option value="" data-start="" data-end="">SELECT</option>
                                @foreach ($shifts as $shift)
                                    <option value="{{ $shift->id }}" data-start="{{ $shift->start_time }}"
                                        data-end="{{ $shift->end_time }}">
                                        {{ $shift->shift_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">Start</label>
                        <div class="input-group">
                            <input required="" type="text" name="time_in[]" autocomplete="off"
                                class="input rounded h-25px fromField" value="">
                        </div>
                    </div>
                    <div class="col-lg-1 col-sm-6 mt-4">
                        <label class="pe-1 mb-0 w-75px">End</label>
                        <div class="input-group">
                            <input required="" type="text" name="time_out[]" autocomplete="off"
                                class="input rounded h-25px toField" value="">
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-12 d-flex align-items-center justify-content-between mt-4">
                <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center ">Save <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.staff-roster.store') }}" method="POST" id="rosterForm">
    @csrf
    <input type="hidden" name="airport_id" id="multipleAirportId" value="">

    <div id="dynamicRowsMultiple">
        <!-- Your existing row content remains the same here -->
    </div>

    <!-- Preview Section -->
    <div class="table-responsive mt-3" id="previewSection" style="display: none;">
        <table class="table mt-1 tableStandard" id="previewTable">
            <thead>
                <tr>
                    <th>Staff</th>
                    <th>Condition</th>
                    <th>SLA</th>
                    <th>Remarks</th>
                    <th>Airline</th>
                    <th>Year</th>
                    <th>Month</th>
                    <th>Date</th>
                    <th>Shift</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Preview rows will be dynamically added here -->
            </tbody>
        </table>
    </div>

    <!-- Hidden Input Container to Submit Preview Data -->
    <div id="hiddenFieldsContainer"></div>

    <button type="submit" class="submitButton submitButton-green mt-2" id="previewSubmit"
        style="display: none;">Save</button>
</form>


<div class="modal fade" id="CreateConditionMultiple" tabindex="-1" role="dialog"
    aria-labelledby="CreateConditionMultipleLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="conditionFormMultiple">
                @csrf
                <input type="hidden" id="condition_id_multiple" name="condition_id_multiple">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitleMultiple">Add New
                        Condition (Multiple)</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label>Condition Name</label>
                    <input required="" name="condition_name_multiple" id="condition_name_multiple" type="text"
                        class="input rounded">
                </div>
                <div class="modal-footer">
                    <button type="button" class="submitButton w-100px" id="submitConditionMultiple">Save
                        Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            function initializePickers(row) {
                row.find('.mutilinputdate').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false,
                    datepicker: true,
                    todayButton: true
                });

                row.find(".fromField").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
                row.find(".toField").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
            }

            initializePickers($('.data-row:first'));
            $(document).ready(function() {
                $('#dateSelect').select2({
                    placeholder: 'Select dates',
                    multiple: true,
                    width: 'resolve'
                });

                var currentYear = new Date().getFullYear();
                var yearSelect = $('#yearSelect');

                yearSelect.empty();

                yearSelect.append($('<option>', {
                    value: currentYear,
                    text: currentYear
                }));


                for (var i = 1; i <= 6; i++) {
                    yearSelect.append($('<option>', {
                        value: currentYear + i,
                        text: currentYear + i
                    }));
                }

                yearSelect.val(currentYear);

                $('#yearSelect').val(currentYear);


                var notAvailableTimes = {};

                $('#monthSelect').on('change', function() {
                    var selectedMonth = $(this).val();
                    var selectedYear = $('#yearSelect').val();
                    var employeeId = $('#employeeSelect').val();

                    if (selectedMonth && selectedYear && employeeId) {
                        $.ajax({
                            url: "{{ route('admin.get-employee-off-days') }}",
                            type: 'GET',
                            data: {
                                employee_id: employeeId
                            },
                            success: function(response) {
                                notAvailableTimes = response
                                    .not_available_times;

                                console.log('API Response:', response);
                                console.log('Not Available Times:',
                                    notAvailableTimes
                                );
                                updateDatePicker(response.off_days, response
                                    .leave_days, response
                                    .not_available_times);
                            },
                            error: function(xhr) {
                                console.log('Error fetching data:',
                                    xhr);
                            }
                        });
                    } else {
                        console.log('Employee ID or other required values missing.');
                        $('#dateSelect').empty();
                    }
                });

                function updateDatePicker(offDays, leaveDays) {
                    $('#dateSelect').empty();

                    var selectedMonth = $('#monthSelect').val();
                    var selectedYear = $('#yearSelect').val();
                    var daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

                    var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ];

                    for (var i = 1; i <= daysInMonth; i++) {
                        var formattedDay = i < 10 ? '0' + i : i;
                        var date = new Date(selectedYear, selectedMonth - 1, i);
                        var dayOfWeek = date.toLocaleDateString('en-US', {
                            weekday: 'long'
                        });
                        var monthName = monthNames[selectedMonth - 1];
                        var displayDate =
                            `${formattedDay} ${monthName}, ${dayOfWeek}`;
                        var formattedDate = date.toISOString().split('T')[0]; // Format date as Y-m-d

                        console.log(`Date: ${formattedDate}, Day of Week: ${dayOfWeek}`);

                        if (offDays.includes(dayOfWeek)) {
                            console.log(`Off Day Found: ${displayDate}`);
                            $('#dateSelect').append('<option disabled>' + displayDate +
                                ' - Day Off</option>');
                        } else if (leaveDays.includes(formattedDate)) {
                            console.log(`Leave Day Found: ${displayDate}`);
                            $('#dateSelect').append('<option disabled>' + displayDate +
                                ' - Leave Day</option>');
                        } else {
                            console.log(`Normal Day: ${displayDate}`);
                            $('#dateSelect').append('<option value="' + formattedDay + '">' + displayDate +
                                '</option>');
                        }
                    }

                    $('#dateSelect').select2({
                        placeholder: 'Select dates',
                        multiple: true,
                        width: 'resolve',
                        closeOnSelect: false
                    });
                }

                var hiddenFieldsContainer = $('#hiddenFieldsContainer');

                function addRowToHiddenFields(staffId, staffName, conditionId, conditionName, slaId,
                    slaName, remarks, airlineId, airlineName, year, month, dateFormatted, shiftId,
                    shiftName, time_in, time_out, notAvailableTime = null) {
                    var rowHtml = `
        <input type="hidden" name="employee_id[]" value="${staffId}">
        <input type="hidden" name="condition_id[]" value="${conditionId}">
        <input type="hidden" name="sla_id[]" value="${slaId}">
        <input type="hidden" name="remarks[]" value="${remarks}">
        <input type="hidden" name="airline_id[]" value="${airlineId}">
        <input type="hidden" name="year[]" value="${year}">
        <input type="hidden" name="month[]" value="${month}">
        <input type="hidden" name="dates[]" value="${dateFormatted}">
        <input type="hidden" name="shift_id[]" value="${shiftId}">
        <input type="hidden" name="time_in[]" value="${time_in}">
        <input type="hidden" name="time_out[]" value="${time_out}">
        ${notAvailableTime ? `<input type="hidden" name="not_available_time[]" value="${notAvailableTime}">` : ''}
    `;
                    hiddenFieldsContainer.append(rowHtml);
                }

                $(document).on('click', '#dynamicRowsMultiple .addRow', function() {
                    var staffSelect = $(this).closest('.data-row').find(
                        'select[name="employee_id[]"]');
                    var staffId = staffSelect.val();
                    var staffName = staffSelect.find('option:selected').text();

                    var conditionSelect = $(this).closest('.data-row').find(
                        'select[name="condition_id[]"]');
                    var conditionId = conditionSelect.val();
                    var conditionName = conditionSelect.find('option:selected')
                        .text();

                    var slaSelect = $(this).closest('.data-row').find('select[name="sla_id[]"]');
                    var slaId = slaSelect.val();
                    var slaName = slaSelect.find('option:selected').text();

                    var remarks = $(this).closest('.data-row').find('input[name="remarks[]"]')
                        .val();

                    var airlineSelect = $(this).closest('.data-row').find(
                        'select[name="airline_id[]"]');
                    var airlineId = airlineSelect.val();
                    var airlineName = airlineSelect.find('option:selected').text();

                    var year = $('#yearSelect').val();
                    var month = $('#monthSelect').val();
                    var selectedDates = $('#dateSelect').val();

                    var shiftSelect = $(this).closest('.data-row').find(
                        'select[name="shift_id[]"]');
                    var shiftId = shiftSelect.val();
                    var shiftName = shiftSelect.find('option:selected').text();

                    var time_in = $(this).closest('.data-row').find('input[name="time_in[]"]')
                        .val();
                    var time_out = $(this).closest('.data-row').find('input[name="time_out[]"]')
                        .val();


                    selectedDates.forEach(function(date) {
                        var formattedDate = new Date(year, month - 1,
                            date);
                        var dayOfWeek = formattedDate.toLocaleDateString('en-US', {
                            weekday: 'long'
                        });
                        var monthName = formattedDate.toLocaleDateString('en-US', {
                            month: 'short'
                        });
                        var dateFormatted = `${date} ${monthName}, ${dayOfWeek}`;


                        var notAvailableTime = null;
                        if (notAvailableTimes[dayOfWeek] && notAvailableTimes[dayOfWeek]
                            .length > 0) {
                            notAvailableTime = notAvailableTimes[dayOfWeek].map(time => {
                                return `${time.start} - ${time.end}`;
                            }).join(', ');
                        }


                        var previewRow = `
    <tr>
        <td>${staffName}</td>
        <td>${conditionName}</td>
        <td>${slaName}</td>
        <td>${remarks}</td>
        <td>${airlineName}</td>
        <td>${year}</td>
        <td>${month}</td>
        <td>${dateFormatted}${notAvailableTime ? `<br><span class="text-danger">Not Available Time: ${notAvailableTime}</span>` : ''}</td>
        <td>${shiftName}</td>
        <td><input class="timePickerStart form-control" name="time_in[]" value="${time_in}" style="width: 80px;" /></td>
        <td><input class="timePickerEnd form-control" name="time_out[]" value="${time_out}" style="width: 80px;" /></td>
        <td><button type="button" class="bg-transparent border-0 removeRowPreview">Remove</button></td>
    </tr>
`;

                        $('#previewTable tbody').append(previewRow);
                        $('.timePickerStart').flatpickr({
                            enableTime: true,
                            noCalendar: true,
                            dateFormat: "H:i",
                            time_24hr: true,
                            onChange: function(selectedDates, dateStr, instance) {
                                var row = $(instance.element).closest('tr');
                                row.find('input[name="time_in[]"]').val(
                                    dateStr);
                            }
                        });

                        $('.timePickerEnd').flatpickr({
                            enableTime: true,
                            noCalendar: true,
                            dateFormat: "H:i",
                            time_24hr: true,
                            onChange: function(selectedDates, dateStr, instance) {
                                var row = $(instance.element).closest('tr');
                                row.find('input[name="time_out[]"]').val(
                                    dateStr);
                            }
                        });



                        addRowToHiddenFields(staffId, staffName, conditionId, conditionName,
                            slaId, slaName, remarks, airlineId, airlineName, year,
                            month, dateFormatted, shiftId, shiftName, time_in, time_out,
                            notAvailableTime);
                    });

                    $('#previewSection').show();
                    $('#previewSubmit').show();

                    $(this).closest('.data-row').find('select, input').val('');
                });

                $(document).on('click', '.removeRowPreview', function() {
                    $(this).closest('tr').remove();
                    if ($('#previewTable tbody tr').length === 0) {
                        $('#previewSection').hide();
                        $('#previewSubmit').hide();
                    }
                });






                $(document).on('click', '.removeRowPreview', function() {
                    $(this).closest('tr').remove();

                    if ($('#previewTable tbody tr').length === 0) {
                        $('#previewSection').hide();
                        $('#previewSubmit').hide();
                    }
                });
            });




            $(document).on('change', '#dynamicRowsMultiple .shiftDropdown', function() {
                var selectedOption = $(this).find('option:selected');
                var startTime = selectedOption.data('start');
                var endTime = selectedOption.data('end');

                var row = $(this).closest('.data-row');
                row.find('.fromField').val(startTime);
                row.find('.toField').val(endTime);
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            $('#submitConditionMultiple').on('click', function(e) {
                e.preventDefault();
                var url = "{{ route('hr.condition.store') }}";
                var formData = {
                    '_token': $('input[name="_token"]').val(),
                    'condition_name': $('#condition_name_multiple').val(),
                    'source': 'modal'
                };
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log(response);

                        if (response && response.id && response.name) {
                            var newConditionId = response.id;
                            var newConditionName = response.name;


                            $('#CreateConditionMultiple').modal('hide');


                            toastr.success(response.message);


                            $('#conditionFormMultiple')[0].reset();


                            $('select[name="condition_id[]"]').append('<option value="' +
                                newConditionId + '">' + newConditionName + '</option>');


                            $('select[name="condition_id[]"]').last().val(newConditionId);
                        } else {
                            toastr.error(
                                'Error: Could not add the new condition. Invalid response.');
                        }
                    },
                    error: function(xhr) {
                        toastr.error('An error occurred while adding the condition.');
                    }
                });
            });


            $('.addBtn').on('click', function() {

                $('#conditionForm')[0].reset();
                $('#condition_id').val('');


                $('#modalTitle').text('Add New Condition');


                $('#CreateConditionMultiple').modal('show');
            });
        });

        // $(document).ready(function() {
        //     $('#dateSelect').select2({
        //         placeholder: 'Select dates',
        //         multiple: true,
        //         width: 'resolve',
        //         closeOnSelect: false,
        //         templateSelection: function(selected) {
        //             if (selected.length === 0) {
        //                 return "Select dates"; 
        //             } else if (selected.length === 1) {
        //                 return `${selected[0].text || selected[0].id} selected`;
        //             } else {
        //                 return `${selected.length} dates selected`; 
        //             }
        //         }
        //     });
        // }); 

    </script>
@endpush
