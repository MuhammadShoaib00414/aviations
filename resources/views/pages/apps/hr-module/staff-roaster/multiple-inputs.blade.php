<form action="{{ route('admin.staff-roster.store') }}" method="POST">
    @csrf
    <input type="hidden" name="airport_id" id="multipleAirportId" value="">
    <div id="dynamicRowsMultiple">
        <div class="row data-row">
            <div class="row">
                <div class="col-11">
                    <div class="row px-3 mt-4">
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Staff</label>
                            <div class="input-group">
                                <select name="employee_id[]" autocomplete="off" class="input rounded h-25px">
                                    <option>SELECT</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">
                                            {{ $employee->user->airport->icao_code ?? 'N/A' }}-{{ $employee->first_name }}-{{ $employee->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Condition</label>
                            <div class="input-group d-flex">

                                <select name="condition_id[]" autocomplete="off" class="input rounded h-25px"
                                    style="width: 190px">
                                    <option>SELECT</option>
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition->id }}">
                                            {{ $condition->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="d-flex align-items-center ">
                                    <button class="button bg-transparent border-0 px-1" data-bs-toggle="modal"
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
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">SLA</label>
                            <div class="input-group">
                                <select autocomplete="off" name="sla_id[]" class="input rounded h-25px">
                                    <option>SELECT</option>
                                    @foreach ($sla as $data)
                                        <option value="{{ $data->id }}">{{ $data->abbr }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">RMKS</label>
                            <div class="input-group">
                                <input  type="text" name="remarks[]" autocomplete="off"
                                    class="input rounded h-25px" value="" id="name">
                            </div>
                        </div>
                    </div>
                    <div class="row px-3 mt-4">
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Airline</label>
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

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Date</label>
                            <div class="input-group">

                                <input required="" type="text" name="date[]" autocomplete="off"
                                    class="input rounded h-25px mutilinputdate" value="">
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Shift</label>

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
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="text-end pe-1 w-75px">Start</label>
                            <div class="input-group">
                                <input required="" type="text" class="fromField input rounded h-25px"
                                    name="time_in[]" autocomplete="off" value="">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex mt-4">
                            <label class="text-end pe-1 w-75px">End</label>
                            <div class="input-group">
                                <input required="" type="text" class="toField input rounded h-25px"
                                    name="time_out[]" autocomplete="off" value="">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-1 d-flex align-items-center justify-content-between">
                    <button type="button" class="addRow bg-transparent border-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                    <button type="button" class="removeRow bg-transparent border-0 ps-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="submitButton mt-2">Submit</button>
</form>
<div class="table-responsive">
    <table class="table mt-1 tableStandard" id="">
        <thead class="text-center">
            <tr>
                <th class="px-5 align-middle text-center w-1">No.</th>
                <th class="px-5" scope="col">Staff</th>
                <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                <th class="px-5" scope="col" nowrap="nowrap">Condition</th>
                <th class="px-5" scope="col" nowrap="nowrap">SLA</th>
                <th class="px-5" scope="col" nowrap="nowrap">RMKS</th>
                <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                <th class="px-5" scope="col" nowrap="nowrap">Month</th>
                <th class="px-5" scope="col" nowrap="nowrap">Dates</th>
                <th class="px-5" scope="col" nowrap="nowrap">Shift</th>
                <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Time
                </th>
                <th class="px-5" scope="col" nowrap="nowrap">PLN-Release
                    Time</th>
                <th class="px-5" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Jane Moris</td>
                <td>FRA</td>
                <td>OCC</td>
                <td>CKIN</td>
                <td></td>
                <td>BAW | BA</td>
                <td>October</td>
                <td>Mon, 2024-10-21</td>
                <td>MyShift</td>
                <td>09:36</td>
                <td>12:50</td>
                <td><button type="button" class=" bg-transparent border-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 removeIcon">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </button>

                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Jane Moris</td>
                <td>FRA</td>
                <td>OCC</td>
                <td>CKIN</td>
                <td></td>
                <td>BAW | BA</td>
                <td>October</td>
                <td>Thu, 2024-10-25</td>
                <td>MyShift</td>
                <td>09:36</td>
                <td>12:50</td>
                <td><button type="button" class=" bg-transparent border-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 removeIcon">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </button>

                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Jane Moris</td>
                <td>FRA</td>
                <td>OCC</td>
                <td>CKIN</td>
                <td></td>
                <td>BAW | BA</td>
                <td>October</td>
                <td>Fri, 2024-10-26</td>
                <td>MyShift</td>
                <td>09:36</td>
                <td>12:50</td>
                <td><button type="button" class=" bg-transparent border-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 removeIcon">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </button>

                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Modal for Adding/Editing a Condition in multiple-index.php -->
<div class="modal fade" id="CreateConditionMultiple" tabindex="-1" role="dialog"
    aria-labelledby="CreateConditionMultipleLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="conditionFormMultiple">
                @csrf
                <!-- Modal content for Multiple Condition -->
                <input type="hidden" id="condition_id_multiple" name="condition_id_multiple">
                <div class="modal-header darkbluebg text-white px-2 py-0 ui-draggable-handle">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Condition (Multiple)
                    </h5>
                    <button type="button" class="close w-30px rounded-circle  mt-1 deleteBtn"
                        data-bs-dismiss="modal"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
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
            // Function to initialize datepicker and time picker
            function initializePickers(row) {
                // Date picker initialization for each row
                row.find('.mutilinputdate').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false,
                    datepicker: true,
                    todayButton: true
                });

                // Time picker initialization for "fromField" and "toField"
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

            // Initial call for the first row
            initializePickers($('.data-row:first'));
            $(document).on('click', '#dynamicRowsMultiple .addRow', function() {
                // alert('multiple');
                var clonedRow = $(this).closest('.data-row').clone();
                clonedRow.find('input').val('');
                clonedRow.find('select').prop('selectedIndex', 0);
                $('#dynamicRowsMultiple').append(clonedRow);
                // Initialize datepicker and time picker for the newly added row
                initializePickers(clonedRow);
            });


            $(document).on('click', '#dynamicRowsMultiple .removeRow', function() {
                if ($('#dynamicRowsMultiple .data-row').length > 1) {
                    $(this).closest('.data-row').remove();
                }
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
                    'source': 'modal' // Add source parameter for modal requests
                };
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log(response); // Log the response to ensure correct structure

                        if (response && response.id && response.name) {
                            var newConditionId = response.id;
                            var newConditionName = response.name;

                            // Hide the modal
                            $('#CreateConditionMultiple').modal('hide');

                            // Show success message
                            toastr.success(response.message);

                            // Reset the form
                            $('#conditionFormMultiple')[0].reset();

                            // Append the new condition to all condition dropdowns
                            $('select[name="condition_id[]"]').append('<option value="' +
                                newConditionId + '">' + newConditionName + '</option>');

                            // Optionally, you can auto-select the newly added condition for the current row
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
    </script>
@endpush
