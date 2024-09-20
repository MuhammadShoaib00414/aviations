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
                            <input required="" type="text" id="time_in" class="fromField" name="time_in[]" autocomplete="off"
                                class="input rounded w-200px h-25px datetimepicker-input" value="">
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <input required="" type="text" id="time_out" class="toField" name="time_out[]" autocomplete="off"
                                class="input rounded w-200px h-25px datetimepicker-input" value="">
                        </div>
                    </td>

                    <td>
                        <div class="input-group">
                            <input required="" type="text" name="remarks[]" autocomplete="off"
                                class="input rounded w-200px h-25px" value="">
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-success addRow">+</button>
                        <button type="button" class="btn btn-danger removeRow">-</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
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