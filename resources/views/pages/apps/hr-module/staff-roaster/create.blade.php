<form action="{{ route('admin.staff-roster.store') }}" method="POST">
    @csrf
    <div class="data-table table-responsive align-middle">
        <table class="table align-middle w-100 tableStandard" id="emailGroupsTable">
            <thead class="text-center">
                <tr>
                    <th class="px-5">No</th>
                    <th class="px-5" nowrap="nowrap">Staff Name</th>
                    <th class="px-5">Condition</th>
                    <th class="px-5">Airline</th>
                    <th class="px-5">Date</th>
                    <th class="px-5">Shift</th>
                    <th class="px-5">From</th>
                    <th class="px-5">To</th>
                    <th class="px-5">RMKS</th>
                    <th class="px-5" colspan="2">Action</th>
                </tr>
            </thead>
            <tbody id="dynamicRows">
                <tr class="dynamicRow">
                    <td>1</td>
                    <td>
                        <div class="input-group w-200px">
                            <select name="employee_id[]" autocomplete="off" class="input rounded h-25px">
                                <option>SELECT</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->user->airport->icao_code ?? 'N/A' }}-{{ $employee->first_name }}-{{ $employee->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </td>

                    <td>
                        <div class="input-group w-200px">
                            <select name="condition_id[]" autocomplete="off" class="input rounded h-25px">
                                <option>SELECT</option>
                                @foreach ($conditions as $condition)
                                <option value="{{ $condition->id }}">
                                    {{ $condition->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </td>

                    <td>
                        <div class="input-group w-200px">
                            <select name="airline_id[]" autocomplete="off" class="input rounded h-25px">
                                <option value="">SELECT</option>
                                @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}">
                                    {{ $airline->iata }} | {{ $airline->icao }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </td>

                    <td>
                        <div class="input-group">
                            <input required="" type="text" name="date[]" autocomplete="off"
                                class="input rounded w-200px h-25px calenderdate" value="">
                        </div>
                    </td>
                    <td>
                        <div class="input-group w-200px">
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
                    </td>

                    <td>
                        <div class="input-group">
                            <input required="" type="text" id="time_in" class="fromField input rounded w-200px h-25px" name="time_in[]" autocomplete="off"
                                class="" value="">
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <input required="" type="text" id="time_out" class="toField input rounded w-200px h-25px" name="time_out[]" autocomplete="off"
                                class="" value="">
                        </div>
                    </td>

                    <td>
                        <div class="input-group">
                            <input required="" type="text" name="remarks[]" autocomplete="off"
                                class="input rounded w-200px h-25px" value="">
                        </div>
                    </td>
                    <td>
                        <button class="button bg-transparent border-0 ms-1 addRow" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: 23px; height: 23px;" viewBox="0 0 24 24" class="icon">
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </button>
                        <button class="button bg-transparent border-0 removeRow" type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <button type="submit" class="submitButton">Save</button>
</form>

@push('scripts')
<script>
    $(document).ready(function() {
        function initializePickers(row) {
            row.find('.calenderdate').datetimepicker({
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


        initializePickers($('.dynamicRow:first'));


        $(document).on('click', '#dynamicRows .addRow', function() {
            // alert('aaa');
            var clonedRow = $('.dynamicRow:first').clone();
            clonedRow.find('input').val('');
            $('#dynamicRows').append(clonedRow);

            initializePickers(clonedRow);
        });


        $(document).on('click', '#dynamicRows .removeRow', function() {
            alert('sd');
            if ($('#dynamicRows .dynamicRow').length > 1) {
                $(this).closest('.dynamicRow').remove();
            }
        });

        $(document).on('change', '#dynamicRows .shiftDropdown', function() {
            var selectedOption = $(this).find('option:selected');
            var startTime = selectedOption.data('start');
            var endTime = selectedOption.data('end');
            var row = $(this).closest('.dynamicRow');
            row.find('.fromField').val(startTime);
            row.find('.toField').val(endTime);
        });
    });
</script>
@endpush
