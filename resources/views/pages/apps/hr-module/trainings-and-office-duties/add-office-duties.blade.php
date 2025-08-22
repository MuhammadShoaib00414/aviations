<style>
    .flatpickr-calendar {
        width: 300px !important;
    }

    .flatpickr-calendar.hasTime.noCalendar {
        width: 80px !important;
    }

    .input-error {
        border-color: red !important;
    }

    .error-message {
        font-size: 0.75rem;
        color: red;
        margin-top: 2px;
    }
</style>
<div class="modal fade officeDutiesModal" id="officeDutiesModal" tabindex="-1" role="dialog"
    aria-labelledby="CreateConditionMultipleLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="display: table;">
        <div class="modal-content bg-light" style="width: 1200px;">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Duty
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="dynamicRowsMultiple">
                    <div class="row data-row">
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Airports <span style="color: red">*</span></label>
                            <select class="input rounded h-25px" name="handling_airport" id="handling_airport"
                                onchange="loadEmployees(this.value)">
                                <option value="" selected disabled>Select Airport</option>
                                @foreach ($handling_airlines as $airport)
                                    <option value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                                        data-icao="{{ $airport->icao_code }}">
                                        {{ $airport->iata_code }}|{{ $airport->icao_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Airline</label>
                            <select class="input rounded h-25px" id="airline" name="airline_id">
                                <option value="" selected disabled>Select Airline</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                        data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                        {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Staff <span style="color: red">*</span></label>
                            <select name="employee_id[]" id="employeeSelect"
                                class="employeeSelect input rounded h-25px border border-dark fs-8 border-opacity-50"
                                data-placeholder="Select Staff" multiple="multiple">
                                {{-- <option value="select-all">Select All</option> --}}

                            </select>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <div class="d-flex justify-content-between">
                                <label class="mb-0 ps-2">Condition </label>
                                @can('Condition Create')
                                    <div class="d-flex align-items-center mt-n2">
                                        <button class="button bg-transparent border-0 pe-0" data-bs-toggle="modal"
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
                                @endcan

                            </div>
                            <div class="input-group d-flex">
                                {{--
                                    <select name="condition_id[]" autocomplete="off"
                                        class="input rounded h-25px border border-dark fs-8 border-opacity-50">
                                        <option>SELECT</option>
                                        @foreach ($conditions as $condition)
                                            <option value="{{ $condition->id }}">
                                                {{ $condition->name }}
                                            </option>
                                        @endforeach
                                    </select> --}}
                                <select name="condition_id[]" autocomplete="off"
                                    class="condition input rounded h-25px border border-dark fs-8 border-opacity-50">
                                    <option value="">SELECT</option>
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">SLA</label>
                            {{-- <select autocomplete="off" name="sla_id[]"
                                class="sla input rounded h-25px border border-dark fs-8 border-opacity-50">
                                <option value="">SELECT</option>
                                @foreach ($sla as $data)
                                    <option value="{{ $data->id }}">{{ $data->abbr }}</option>
                                @endforeach
                            </select> --}}
                            <select name="sla_id[]" id="sla_id" data-close-on-select="true" data-control="select2"
                                class="sla input rounded h-25px border border-dark fs-8 border-opacity-50"
                                data-placeholder="Select Staff">
                                <option value="" selected disabled></option>
                            </select>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">RMKS</label>
                            <input required="" type="text" name="remarks[]" autocomplete="off"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50" value=""
                                id="name">
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Flight Numbers</label>
                            <select name="flight[]" id="flight" autocomplete="off" data-control="select2"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50">
                                <option value="" selected>SELECT</option>
                                {{-- @foreach ($flights as $flight)
                                    <option value="{{ $flight->id }}">
                                        {{ $flight->flight_info }}
                                    </option>
                                @endforeach --}}
                            </select>
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Date <span style="color: red">*</span></label>
                            <input type="text" name="dates[]" id="multiDatePicker" placeholder="Select dates"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50">
                        </div>
                        <div class="col-sm-2 mt-3">
                            <label class="mb-0 ps-2">Shift</label>
                            <select name="shift_id[]" autocomplete="off"
                                class="shift input rounded h-25px border border-dark fs-8 border-opacity-50 shiftDropdown">
                                <option value="" data-start="" data-end="">SELECT</option>
                                @foreach ($shifts as $shift)
                                    <option value="{{ $shift->id }}" data-start="{{ $shift->start_time }}"
                                        data-end="{{ $shift->end_time }}">
                                        {{ $shift->shift_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-sm-1 mt-3">
                            <label class="mb-0 ps-2">Start <span style="color: red">*</span></label>
                            <input required="" type="text" name="time_in[]" autocomplete="off"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50 fromField"
                                value="">
                        </div>
                        <div class="col-sm-1 mt-3">
                            <label class="mb-0 ps-2">End <span style="color: red">*</span></label>
                            <input required="" type="text" name="time_out[]" autocomplete="off"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50 toField"
                                value="">
                        </div>
                        <div class="col-sm-4 mt-9 px-0">
                            <button type="button"
                                class="submitButton h-25px w-85px d-flex justify-content-between align-items-center addRow me-3 my-0"
                                style="float: right">Add
                                <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </button>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.staff-roster.store') }}" method="POST" id="rosterForm">
                    @csrf
                    <input type="hidden" name="airport_id" id="multipleAirportId" value="">

                    <div id="dynamicRowsMultiple"></div>
                    <div class="table-responsive mt-3" id="previewSection" style="display: none;">
                        <table class="table mt-1 tableStandard" id="previewTable">
                            <thead>
                                <tr>
                                    <th class="px-3 align-middle">Staff</th>
                                    <th class="px-3 align-middle">Flight</th>
                                    <th class="px-3 align-middle">Condition</th>
                                    <th class="px-3 align-middle">SLA</th>
                                    <th class="px-3 align-middle">Remarks</th>
                                    <th class="px-3 align-middle">Airline</th>
                                    <th class="px-3 align-middle">Date</th>
                                    <th class="px-3 align-middle">Shift</th>
                                    <th class="px-3 align-middle">Start Time</th>
                                    <th class="px-3 align-middle">End Time</th>
                                    <th class="px-3 align-middle">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div id="hiddenFieldsContainer"></div>
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between float-end align-items-center mx-0"
                        id="previewSubmit" style="display: none !important;">Save <i
                            class="fa-save fa-solid"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="CreateConditionMultiple" tabindex="-1" role="dialog"
    aria-labelledby="CreateConditionMultipleLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="conditionFormMultiple">
                @csrf
                <input type="hidden" id="condition_id_multiple" name="condition_id_multiple">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Condition
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 d-flex">
                            <label class="w-200px">Name</label>
                            <input required="" name="condition_name_multiple" id="condition_name_multiple"
                                type="text" class="input rounded">
                        </div>
                        <div class="col-12 d-flex mt-4">
                            <label class="w-200px">ABBR </label>
                            <input required="" name="condition_abbr_multiple" id="condition_abbr_multiple"
                                type="text" class="input rounded">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="submitConditionMultiple"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center float-end">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#condition_abbr_multiple').on('input', function() {
            $(this).val($(this).val().toUpperCase());
        });
        $(document).ready(function() {
            $('.condition').select2({
                placeholder: "SELECT",
                dropdownParent: $("#officeDutiesModal"),
                allowClear: true,
            });
            $('.sla').select2({
                placeholder: "SELECT",
                allowClear: true,
            });
            $('.shift').select2({
                placeholder: "SELECT",
                dropdownParent: $("#officeDutiesModal"),
                allowClear: true,
            });
        });
        $(document).ready(function() {
            // Initialize select2 for both dropdowns
            $('#airline').select2();
            $('#flight').select2();

            // Cache flights data on page load
            const allFlights = {!! json_encode($flights->toArray()) !!};
            const airlineFlightsMap = {!! json_encode($flights->groupBy('airline_id')->toArray()) !!};

            // When airline selection changes
            $('#airline').on('change', function() {
                const selectedAirlineId = $(this).val();

            });

            // Trigger initial change in case an airline is pre-selected
            $('#airline').trigger('change');
        });
        $(document).ready(function() {

            $('#airline').select2({
                dropdownParent: $("#officeDutiesModal"),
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
            $('#handling_airport').select2({
                dropdownParent: $("#officeDutiesModal"),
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
                    `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 3px;">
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
        });

        $(document).ready(function() {

            $('.addOfficeDuties').on('click', function(e) {
                $('select[data-control="select2"]').each(function() {
                    $(this).select2({
                        dropdownParent: $('.officeDutiesModal'),
                        closeOnSelect: $(this).data('close-on-select') === true,
                        placeholder: $(this).data('placeholder'),
                        allowClear: $(this).data('allow-clear') === true
                    });
                });
                $("#officeDutiesModal").modal('show');
            })
            flatpickr("#multiDatePicker", {
                mode: "multiple",
                dateFormat: "Y-m-d",
            });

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
            // $(document).ready(function() {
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

                            // console.log('API Response:', response);
                            // console.log('Not Available Times:',
                            //     notAvailableTimes
                            // );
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

            $('#employeeSelect').on('change', function() {
                const selectedEmployees = $(this).val();
                console.log(selectedEmployees.length)

                // If more than one employee is selected
                if (selectedEmployees.length != 1) {
                    // Reset the flatpickr instance
                    highlightDates([], []);

                    return; // Exit early
                }

                let userId = selectedEmployees[0];

                $.ajax({
                    url: `/user-leaves/${userId}`,
                    method: 'GET',
                    success: function(data) {
                        highlightDates(data.leaveDates, data.offDays);

                    }
                });
            });

            $('#employeeSelect').select2({
                dropdownAutoWidth: true,
                closeOnSelect: false
            });

            $('#employeeSelect').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                $select.find('option[value="select-all"]')
                    .prop('selected', allSelected)
                    .text(allSelected ? "Unselect All" : "Select All");

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                }
            });

            $('#airline').on('change', function() {
                const airlineId = document.getElementById('airline').value;
                const airportId = document.getElementById('handling_airport').value;

                if (airlineId && airportId) {
                    fetch(`/get-sla-details?airline_id=${airlineId}&airport_id=${airportId}`)
                        .then(response => response.json())
                        .then(data => {
                            let employeeDropdown = $('select[name="sla_id[]"]');
                            employeeDropdown.empty(); // Clear the dropdown
                            employeeDropdown.append('<option>SELECT</option>'); // Add default option

                            $.each(data, function(key, data) {
                                employeeDropdown.append('<option value="' + data.id + '">' +
                                    data.abbr + '</option>');
                            });

                        })
                        .catch(error => console.error("Error fetching SLA data:", error));


                    loadFlight();
                }
            });
            $('#sla_id').on('change', function() {
                const serviceId = $(this).val();
                const staffId = $('#employeeSelect').val();
                const airlineId = $('#airline').val();
                const airportId = $('#handling_airport').val();
                console.log('service:', serviceId, 'airline:', airlineId, 'airportId:', airportId, 'staff:',
                    staffId);
                if (staffId && serviceId && airlineId && airportId) {
                    fetch(
                            `/check-sla-assignment?staff_id=${staffId}&service_id=${serviceId}&airline_id=${airlineId}&airport_id=${airportId}`
                        )
                        .then(response => response.json())
                        .then(data => {
                            if (!data.assigned) {
                                $('#flash-message-container').html(data.flasher);
                            }
                        })
                        .catch(err => {
                            console.error('Error checking SLA assignment:', err);
                        });
                }
            });

            let flatpickrInstance;

            function highlightDates(leaveDates, offDays) {
                if (flatpickrInstance) flatpickrInstance.destroy();

                flatpickrInstance = flatpickr("#multiDatePicker", {
                    mode: "multiple",
                    dateFormat: "Y-m-d",
                    onDayCreate: function(dObj, dStr, fp, dayElem) {
                        const date = dayElem.dateObj;
                        const dateStr = date.toISOString().split('T')[0];
                        const weekday = date.toLocaleDateString('en-US', {
                            weekday: 'long'
                        });

                        if (leaveDates.includes(dateStr)) {
                            dayElem.style.backgroundColor = '#f44336'; // Red for leave
                            dayElem.style.color = 'white';
                            dayElem.title = 'On Leave';
                        } else if (offDays.includes(weekday)) {
                            dayElem.style.backgroundColor = '#FF9800'; // Blue for off-day
                            dayElem.style.color = 'white';
                            dayElem.title = 'Day Off';
                        }
                    }
                });
            }

            function updateDatePicker(offDays, leaveDays) {
                $('#dateSelect').empty();

                const selectedMonth = $('#monthSelect').val();
                const selectedYear = $('#yearSelect').val();
                const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

                const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                    'Oct', 'Nov', 'Dec'
                ];

                for (let i = 1; i <= daysInMonth; i++) {
                    // Format day with leading zero if necessary
                    const formattedDay = i < 10 ? '0' + i : i;

                    // Construct the date in YYYY-MM-DD format
                    const formattedDate = `${selectedYear}-${selectedMonth}-${formattedDay}`;

                    // Get the weekday name for display
                    const date = new Date(formattedDate);
                    const dayOfWeek = date.toLocaleDateString('en-US', {
                        weekday: 'long'
                    });
                    const displayDate =
                        `${formattedDay} ${monthNames[selectedMonth - 1]}, ${dayOfWeek}`;

                    // Check if the day is in the offDays or leaveDays array
                    if (offDays.includes(dayOfWeek)) {
                        $('#dateSelect').append(`<option disabled>${displayDate} - Day Off</option>`);
                    } else if (leaveDays.includes(formattedDate)) {
                        $('#dateSelect').append(`<option disabled>${displayDate} - Leave Day</option>`);
                    } else {
                        $('#dateSelect').append(
                            `<option value="${formattedDay}">${displayDate}</option>`);
                    }
                }

                // Reinitialize Select2
                $('#dateSelect').select2({
                    placeholder: 'Select dates',
                    multiple: true,
                    width: 'resolve',
                    closeOnSelect: false
                });
            }


            var hiddenFieldsContainer = $('#hiddenFieldsContainer');

            function addRowToHiddenFields(uniqueId, staffId, staffName, conditionId, conditionName,
                slaId,
                slaName, remarks, airlineId, airlineName, year, month, dateFormatted, shiftId,
                shiftName, time_in, time_out, notAvailableTime = null, flightId) {
                var rowHtml = `
                 <div class="hidden-row" data-id="${uniqueId}">
                     <input type="hidden" name="employee_id[]" value="${staffId}">
                     <input type="hidden" name="flight_id[]" value="${flightId}">
                     <input type="hidden" name="condition_id[]" value="${conditionId}">
                     <input type="hidden" name="sla_id[]" value="${slaId}">
                     <input type="hidden" name="remarks[]" value="${remarks}">
                     <input type="hidden" name="airline_id[]" value="${airlineId}">
                     <input type="hidden" name="dates[]" value="${dateFormatted}">
                     <input type="hidden" name="shift_id[]" value="${shiftId}">
                     <input type="hidden" name="time_in[]" value="${time_in}">
                     <input type="hidden" name="time_out[]" value="${time_out}">
                     ${notAvailableTime ? `<input type="hidden" name="not_available_time[]" value="${notAvailableTime}">` : ''}
                 </div>
             `;
                hiddenFieldsContainer.append(rowHtml);
            }

            // $(document).on('click', '#dynamicRowsMultiple .addRow', function() {
            //     var airportSelect = $('select[name="handling_airport"]');
            //     var airportId = airportSelect.val();

            //     // Clear previous errors
            //     airportSelect.removeClass('input-error');
            //     airportSelect.next('.airport-error').remove();

            //     // Validate
            //     if (!airportId) {
            //         airportSelect.addClass('input-error');
            //         airportSelect.after(
            //             '<div class="airport-error error-message">Airport is required.</div>');
            //         return;
            //     }

            //     var staffSelect = $(this).closest('.data-row').find(
            //         'select[name="employee_id[]"]');
            //     var staffId = staffSelect.val();
            //     var staffName = staffSelect.find('option:selected').text();


            //     var flightSelect = $(this).closest('.data-row').find(
            //         'select[name="flight[]"]');
            //     var flightId = flightSelect.val();
            //     var flightName = flightSelect.find('option:selected').text();
            //     if (flightName == 'SELECT') {
            //         var flightName = '';
            //     }

            //     var conditionSelect = $(this).closest('.data-row').find('select[name="condition_id[]"]');
            //     var conditionId = conditionSelect.val();
            //     var conditionName = conditionSelect.find('option:selected').text();

            //     // Clear any previous error
            //     conditionSelect.removeClass('input-error');
            //     conditionSelect.next('.condition-error').remove();

            //     // Validate
            //     // if (!conditionId) {
            //     //     conditionSelect.addClass('input-error');
            //     //     conditionSelect.after(
            //     //         '<div class="condition-error error-message">Condition is required.</div>');
            //     //     return; // Stop the row addition if invalid
            //     // }
            //     var conditionName = conditionSelect.find('option:selected')
            //         .text();

            //     var slaSelect = $(this).closest('.data-row').find('select[name="sla_id[]"]');
            //     var slaId = slaSelect.val();
            //     var slaName = slaSelect.find('option:selected').text();
            //     if (slaName == 'SELECT') {
            //         var slaName = '';
            //     }
            //     var remarks = $(this).closest('.data-row').find('input[name="remarks[]"]')
            //         .val();

            //     var airlineSelect = $(this).closest('.data-row').find(
            //         'select[name="airline_id"]');
            //     var airlineId = airlineSelect.val();
            //     var airlineName = airlineSelect.find('option:selected').text();
            //     if (airlineName == 'SELECT') {
            //         var airlineName = '';
            //     }
            //     var selectedDates = $('#multiDatePicker').val();
            //     selectedDates = selectedDates.split(',');
            //     var shiftSelect = $(this).closest('.data-row').find(
            //         'select[name="shift_id[]"]');
            //     var shiftId = shiftSelect.val();
            //     var shiftName = shiftSelect.find('option:selected').text();
            //     if (shiftName == 'SELECT') {
            //         var shiftName = '';
            //     }
            //     var time_in = $(this).closest('.data-row').find('input[name="time_in[]"]')
            //         .val();
            //     var time_out = $(this).closest('.data-row').find('input[name="time_out[]"]')
            //         .val();


            //     selectedDates.forEach(function(date) {

            //         var formattedDate = new Date(date);

            //         // Extract year, month, and date
            //         var year = formattedDate.getFullYear();
            //         var month = formattedDate.getMonth() + 1; // Months are zero-indexed
            //         var day = formattedDate.getDate();

            //         var dayOfWeek = formattedDate.toLocaleDateString('en-US', {
            //             weekday: 'long'
            //         });
            //         var monthName = formattedDate.toLocaleDateString('en-US', {
            //             month: 'short'
            //         });
            //         var dateFormatted = `${date} ${monthName}, ${dayOfWeek}`;


            //         var notAvailableTime = null;
            //         if (notAvailableTimes[dayOfWeek] && notAvailableTimes[dayOfWeek]
            //             .length > 0) {
            //             notAvailableTime = notAvailableTimes[dayOfWeek].map(time => {
            //                 return `${time.start} - ${time.end}`;
            //             }).join(', ');
            //         }


            //         var uniqueId = Date.now() + Math.floor(Math.random() *
            //             1000); // generate random unique ID

            //         var previewRow = `
        //             <tr data-id="${uniqueId}">
        //                 <td>${staffName}</td>
        //                 <td>${flightName}</td>
        //                 <td>${conditionName}</td>
        //                 <td>${slaName}</td>
        //                 <td>${remarks}</td>
        //                 <td>${airlineName}</td>
        //                 <td>${dateFormatted}${notAvailableTime ? `<br><span class="text-danger">Not Available Time: ${notAvailableTime}</span>` : ''}</td>
        //                 <td>${shiftName}</td>
        //                 <td><input class="timePickerStart input rounded" name="time_in[]" value="${time_in}" style="width: 80px;" /></td>
        //                 <td><input class="timePickerEnd input rounded" name="time_out[]" value="${time_out}" style="width: 80px;" /></td>
        //                 <td><button type="button" class="bg-transparent border-0 removeRowPreview"> <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
        //                                             <span class="d-none">x</span>
        //                                         </i></button></td>
        //             </tr>
        //         `;

            //         $('#previewTable tbody').append(previewRow);
            //         $('.timePickerStart').flatpickr({
            //             enableTime: true,
            //             noCalendar: true,
            //             dateFormat: "H:i",
            //             time_24hr: true,
            //             onChange: function(selectedDates, dateStr, instance) {
            //                 var row = $(instance.element).closest('tr');
            //                 row.find('input[name="time_in[]"]').val(
            //                     dateStr);
            //             }
            //         });

            //         $('.timePickerEnd').flatpickr({
            //             enableTime: true,
            //             noCalendar: true,
            //             dateFormat: "H:i",
            //             time_24hr: true,
            //             onChange: function(selectedDates, dateStr, instance) {
            //                 var row = $(instance.element).closest('tr');
            //                 row.find('input[name="time_out[]"]').val(
            //                     dateStr);
            //             }
            //         });



            //         addRowToHiddenFields(uniqueId, staffId, staffName, conditionId,
            //             conditionName,
            //             slaId, slaName, remarks, airlineId, airlineName, year,
            //             month,
            //             dateFormatted, shiftId, shiftName, time_in, time_out,
            //             notAvailableTime, flightId);
            //     });

            //     $('#previewSection').show();
            //     $('#previewSubmit').show();

            //     // $(this).closest('.data-row').find('select, input').val('');
            // });

            $(document).on('click', '#dynamicRowsMultiple .addRow', function() {
                // Clear previous errors
                var airportSelect = $('select[name="handling_airport"]');
                airportSelect.removeClass('input-error');
                airportSelect.next('.airport-error').remove();

                // Validate airport
                var airportId = airportSelect.val();
                if (!airportId) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Validation Error', // Title
                        'Airport is required.' // Message
                    );

                    return;
                }

                // Get all selected staff
                var staffSelects = $(this).closest('.data-row').find('select[name="employee_id[]"]');
                var selectedStaff = [];

                staffSelects.each(function() {

                    $(this).find('option:selected').each(function() {
                        var $option = $(this);
                        var staffId = $option.val();

                        if (staffId) {
                            var airportCode = $option.data('airport') || '';

                            var fullName = $option.data('name') || $option.text();

                            var displayName = airportCode ? `${airportCode} - ${fullName}` :
                                fullName;

                            selectedStaff.push({
                                id: staffId,
                                airport: airportCode,
                                name: fullName,
                                displayName: displayName
                            });
                        }
                    })

                });

                console.log(selectedStaff);

                // Validate at least one staff selected
                if (selectedStaff.length === 0) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Validation Error', // Title
                        'At least one staff is required.' // Message
                    );
                    return;
                }

                // Get other common values
                var flightSelect = $(this).closest('.data-row').find('select[name="flight[]"]');
                var flightId = flightSelect.val();
                var flightName = flightSelect.find('option:selected').text();
                if (flightName == 'SELECT') flightName = '';

                var conditionSelect = $(this).closest('.data-row').find('select[name="condition_id[]"]');
                var conditionId = conditionSelect.val();
                var conditionName = conditionSelect.find('option:selected').text();

                var slaSelect = $(this).closest('.data-row').find('select[name="sla_id[]"]');
                var slaId = slaSelect.val();
                var slaName = slaSelect.find('option:selected').text();
                if (slaName == 'SELECT') slaName = '';

                if (!conditionId && !slaId) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Validation Error', // Title
                        'Either Condition or SLA is required' // Message
                    );
                    return;


                }



                var remarks = $(this).closest('.data-row').find('input[name="remarks[]"]').val();

                var airlineSelect = $(this).closest('.data-row').find('select[name="airline_id"]');
                var airlineId = airlineSelect.val();
                var airlineName = airlineSelect.find('option:selected').text();
                if (airlineName == 'SELECT') airlineName = '';

                var shiftSelect = $(this).closest('.data-row').find('select[name="shift_id[]"]');
                var shiftId = shiftSelect.val();
                var shiftName = shiftSelect.find('option:selected').text();
                if (shiftName == 'SELECT') shiftName = '';

                var time_in = $(this).closest('.data-row').find('input[name="time_in[]"]').val();
                var time_out = $(this).closest('.data-row').find('input[name="time_out[]"]').val();

                if (!time_in && !time_out) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Validation Error', // Title
                        'Start Time  and End Time  are required.' // Message
                    );
                    return;
                }

                // Get selected dates
                var selectedDates = $('#multiDatePicker').val();
                if (!selectedDates) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Validation Error', // Title
                        'Please select at least one date.' // Message
                    );

                    return;
                }
                selectedDates = selectedDates.split(',');

                // Create rows for each staff and each date combination
                console.log('Selected Staff:', selectedStaff);
                selectedStaff.forEach(function(staff) {
                    selectedDates.forEach(function(date) {
                        var formattedDate = new Date(date);
                        var year = formattedDate.getFullYear();
                        var month = formattedDate.getMonth() + 1;
                        var day = formattedDate.getDate();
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

                        var uniqueId = Date.now() + Math.floor(Math.random() * 1000);

                        var previewRow = `
                <tr data-id="${uniqueId}">
                    <td>${staff.displayName}</td>
                    <td>${flightName}</td>
                    <td>${conditionName}</td>
                    <td>${slaName}</td>
                    <td>${remarks}</td>
                    <td>${airlineName}</td>
                    <td>${dateFormatted}${notAvailableTime ? `<br><span class="text-danger">Not Available Time: ${notAvailableTime}</span>` : ''}</td>
                    <td>${shiftName}</td>
                    <td><input class="timePickerStart input rounded" name="time_in[]" value="${time_in}" style="width: 80px;" /></td>
                    <td><input class="timePickerEnd input rounded" name="time_out[]" value="${time_out}" style="width: 80px;" /></td>
                    <td><button type="button" class="bg-transparent border-0 removeRowPreview"> 
                        <i class="fa-solid fa-xmark" style="color: #ff0000 !important;">
                            <span class="d-none">x</span>
                        </i></button></td>
                </tr>
                      `;

                        $('#previewTable tbody').append(previewRow);

                        addRowToHiddenFields(uniqueId, staff.id, staff.name, conditionId,
                            conditionName,
                            slaId, slaName, remarks, airlineId, airlineName, year,
                            month,
                            dateFormatted, shiftId, shiftName, time_in, time_out,
                            notAvailableTime, flightId);
                    });
                });

                function processStaffData(rawData) {
                    if (!rawData || !rawData.length) return [];
                    console.log(rawData);

                    const pattern = /([A-Z]{3})\s-\s([^A-Z]+)(?=[A-Z]{3}|$)/g;
                    const matches = [];
                    let match;

                    while ((match = pattern.exec(rawData[0].name)) !== null) {
                        matches.push({
                            airport: match[1],
                            name: match[2].trim()
                        });
                    }

                    // Combine with IDs
                    return rawData[0].id.map((id, index) => ({
                        id: id,
                        airport: matches[index]?.airport || '',
                        name: matches[index]?.name || '',
                        displayName: `${matches[index]?.airport || ''} - ${matches[index]?.name || ''}`
                    }));
                }

                // Initialize flatpickr for time inputs
                $('.timePickerStart').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        var row = $(instance.element).closest('tr');
                        row.find('input[name="time_in[]"]').val(dateStr);
                    }
                });

                $('.timePickerEnd').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        var row = $(instance.element).closest('tr');
                        row.find('input[name="time_out[]"]').val(dateStr);
                    }
                });

                $('#previewSection').show();
                $('#previewSubmit').show();
            });

            $(document).on('click', '.removeRowPreview', function() {
                var row = $(this).closest('tr');
                var uniqueId = row.data('id');

                // remove the preview table row
                row.remove();

                // also remove the hidden fields matching the same id
                $('#hiddenFieldsContainer').find(`.hidden-row[data-id="${uniqueId}"]`).remove();

                if ($('#previewTable tbody tr').length === 0) {
                    $('#previewSection').hide();
                    $('#previewSubmit').hide();
                }
            });






            // $(document).on('click', '.removeRowPreview', function() {
            //     $(this).closest('tr').remove();

            //     if ($('#previewTable tbody tr').length === 0) {
            //         $('#previewSection').hide();
            //         $('#previewSubmit').hide();
            //     }
            // });
            // });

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
                    'condition_abbr': $('#condition_abbr_multiple').val(),
                    'source': 'modal'
                };
                // console.log(formData);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response && response.id && response.name) {
                            var newConditionId = response.id;
                            var newConditionName = response.name;

                            // Hide the CreateConditionMultiple modal
                            $('#CreateConditionMultiple').modal('hide');

                            // After the CreateConditionMultiple modal is hidden, show the officeDutiesModal again
                            $('#CreateConditionMultiple').on('hidden.bs.modal', function() {
                                $('#officeDutiesModal').modal('show');
                                // Unbind this event so it doesn't trigger again accidentally
                                $(this).off('hidden.bs.modal');
                            });

                            // Show flash message
                            $('#flash-message-container').html(response.flasher);

                            // Reset form
                            $('#conditionFormMultiple')[0].reset();

                            newConditionName = newConditionName.toUpperCase();
                            // Add new condition to select options
                            $('select[name="condition_id[]"]').prepend('<option value="' +
                                newConditionId + '">' + newConditionName + '</option>');

                            // Optionally select the newly added one immediately
                            $('select[name="condition_id[]"]').val(newConditionId);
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

        function loadEmployees(airportId) {
            // Set the selected airport ID in the hidden input
            $('#selectedAirportId').val(airportId);
            $('#multipleAirportId').val(airportId);


            // Make an AJAX request to fetch employees based on the selected airport
            $.ajax({
                url: '{{ route('admin.getEmployeesByAirport') }}', // Replace with your route
                type: 'GET',
                data: {
                    airport_id: airportId
                },
                success: function(response) {

                    // Update the employees dropdown
                    let employeeDropdown = $('select[name="employee_id[]"]');
                    // var firstOption = $('select[name="employee_id[]"] option:first');
                    // console.log(employeeDropdown);
                    employeeDropdown.empty(); // Clear the dropdown
                    // employeeDropdown.append(
                    //     '<option value="select-all">Select All</option>'); // Add default option

                    $.each(response.employees, function(key, employee) {
                        employeeDropdown.append('<option value="' + employee.id +
                            '" data-airport="' +
                            employee.user.airport.iata_code + '" data-name="' + employee
                            .first_name + ' ' + employee.last_name + '">' + employee.user
                            .airport.iata_code + ' - ' + employee.first_name + ' ' + employee
                            .last_name + '</option>');
                    });

                }
            });
        }



        function loadFlight() {
            let airportId = $('#handling_airport').val();
            let airlineId = $('#airline').val();

            $.ajax({
                url: '{{ route('admin.getFlightByAirportAndAirline') }}', 
                type: 'GET',
                data: {
                    airport_id: airportId,
                    airline_id: airlineId,
                },
                success: function(response) {
                    let flightNumberDropDown = $('#flight');
                    flightNumberDropDown.empty().append('<option value="" selected>SELECT</option>');

                    $.each(response.flights, function(key, flight) {
                        let depCode = flight?.departure_airport?.iata_code || 'N/A';
                        let arrCode = flight?.arrival_airport?.iata_code || 'N/A';

                        flightNumberDropDown.append(
                            '<option value="' + flight.id + '">' +
                            flight.flight_info + ' (' + depCode + '-' + arrCode + ')' +
                            '</option>'
                        );
                    });

                    flightNumberDropDown.trigger('change');
                }
            });
        }
    </script>
@endpush
