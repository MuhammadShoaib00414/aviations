<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://example.com/fontawesome/v6.5.2/js/fontawesome.js" data-auto-replace-svg="nest"></script>
<script src="https://example.com/fontawesome/v6.5.2/js/solid.js"></script>
<script src="https://example.com/fontawesome/v6.5.2/js/brands.js"></script>

    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Not Available') }}</h5>
    </div> --}}

    {{-- {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
    @csrf --}}

    {{-- <div class="row">
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <label class="col-form-label text-dark">{{ ucfirst($availability->days) }}</label>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <input class="form-control" name="to_{{ $availability->days }}" type="time"
                    id="to_{{ $availability->days }}"
                    value="{{ $availability->to ? date('H:i', strtotime($availability->to)) : '' }}"
                    autocomplete="off">
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="form-group">
                <input class="form-control" name="from_{{ $availability->days }}" type="time"
                    id="from_{{ $availability->days }}"
                    value="{{ $availability->from ? date('H:i', strtotime($availability->from)) : '' }}"
                    autocomplete="off">
            </div>
        </div>
    </div> --}}
    <div class="card-body">
        <div class="row">
            <div class="col-lg-3 col-sm-12">
                <div class="form-group">
                    <strong><label class="col-form-label text-dark">{{ __('Day') }}</label></strong>
                </div>
            </div>

            <div class="col-lg-3 col-sm-12">
                <div class="form-group">
                    <strong><label class="col-form-label text-dark">{{ __('From') }}</label></strong>
                </div>
            </div>

            <div class="col-lg-3 col-sm-12">
                <div class="form-group">
                    <strong><label class="col-form-label text-dark">{{ __('To') }}</label></strong>
                </div>
            </div>
        </div>

        {{-- @foreach ($employeenotavailability as $availability)
        <div class="row main-container">
            <div class="col-lg-3 col-sm-12">
                <div class="form-group">
                    <label class="col-form-label text-dark">{{ ucfirst($availability->days) }}</label>
                </div>
            </div>
            <div class="col-lg-9 col-sm-12">
                <div class="row time-range">
                    <div class="col-lg-4 col-sm-12">
                        <div class="form-group">
                            <input class="form-control" name="days[{{ $availability->days }}][0][to_time]" type="time"
                                value="{{ old("days.{$availability->days}.0.to") }}" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="form-group">
                            <input class="form-control" name="days[{{ $availability->days }}][0][from_time]" type="time"
                                value="{{ old("days.{$availability->days}.0.from") }}" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <button type="button" class="btn btn-sm btn-primary add-time-range"><i class="ti ti-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach --}}

        @php $currentDay = null; @endphp
        @foreach ($employeenotavailability as $availability)
            @if ($currentDay !== $availability->days)
                @php $currentDay = $availability->days; @endphp
                <div class="row main-container">
                    <div class="col-lg-3 col-sm-12">
                        <div class="form-group">
                            <label class="col-form-label text-dark">{{ ucfirst($availability->days) }}</label>
                        </div>
                    </div>
                    <div class="col-lg-9 col-sm-12 time-ranges">
            @endif
            <div class="row time-range">
                <div class="col-lg-4 col-sm-12">
                    <div class="form-group">
                        <input class="form-control"
                            name="days[{{ $availability->days }}][{{ $availability->time_index }}][from]" type="text"
                            id="timePicker"
                            value="{{ old("days.{$availability->days}.{$availability->time_index}.from", $availability->from) }}"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    <div class="form-group">
                        <input class="form-control" id="timePicker"
                            name="days[{{ $availability->days }}][{{ $availability->time_index }}][to]" type="text"
                            value="{{ old("days.{$availability->days}.{$availability->time_index}.to", $availability->to) }}"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    @if ($availability->time_index == 0)
                        <button type="button" class="btn btn-sm btn-primary add-time-range"><i
                                class="fa fa-plus"></i></button>
                    @else
                        <button type="button" class="btn btn-sm btn-danger remove-time-range"><i
                                class="fa fa-trash"></i></button>
                    @endif
                </div>
            </div>
            @if ($loop->last || $availability->days !== $employeenotavailability[$loop->index + 1]->days)
    </div>
</div>
@endif
@endforeach

<input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">
<input type="hidden" name="staff_id" id="staff_id" value="{{ $userDetail->id }}">
<input type="hidden" name="user_profile" value="not_work_availability">
<div class="col-lg-12 text-end">
    <input type="submit" value="{{ __('Save Changes') }}" class="submitButton" style="width: 6.5rem !important">
</div>
</div>

</form>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(document).ready(function() {
        function initializeFlatpickr(selector) {
            $(selector).flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i", // 24-hour format
                time_24hr: true
            });
        }

        // Initialize Flatpickr on existing elements
        initializeFlatpickr('.time-range input[type="text"]');

        $(document).on('click', '.add-time-range', function() {
            var mainContainer = $(this).parents('.main-container');
            var timeRangesContainer = mainContainer.find('.time-ranges');
            var timeRangeContainer = timeRangesContainer.find('.time-range');
            var day = mainContainer.find('.col-form-label').text().trim().toLowerCase();
            var timeIndex = timeRangeContainer.length;
            if (timeIndex <= 3) {
                var timeRangeTemplate = `
                    <div class="row time-range">
                        <div class="col-lg-4 col-sm-12">
                            <div class="form-group">
                                <input class="form-control time-picker"  id="timePicker" name="days[${day}][${timeIndex}][from]" type="text" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="form-group">
                                <input class="form-control time-picker"  id="timePicker" name="days[${day}][${timeIndex}][to]" type="text" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <button type="button" class="btn btn-sm btn-danger remove-time-range"><i class="fa fa-trash text-white"></i></button>
                        </div>
                    </div>
                `;
                timeRangesContainer.last().append(timeRangeTemplate);
                initializeFlatpickr(timeRangesContainer.find('.time-picker'));
            } else {
                // show_toastr('error', 'Limit 3 add another time range not allowed!');
                alert('Limit 3 add another time range not allowed!');
            }
        });

        $(document).on('click', '.remove-time-range', function() {
            $(this).closest('.time-range').remove();
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        flatpickr("#timePicker", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i", // 24-hour format
            time_24hr: true
        });
    });
</script>
