<x-default-layout>
    @section('title')
        Leave Setting
    @endsection
    @includeIf('inner-navbar')
    @include('pages.apps.inner-navbar')
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class="row ps-3">
        <h3 class="mt-3 mb-0 ms-2">Leave Setting</h3>
        <form method="post" id="leaveSettingForm">
            <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                @csrf
                <label class="fs-7 mb-0 ms-2 w-175px" for="">Leave Type</label>
                <select name="leave_type" id="leave_type" class="input rounded h-25px">
                    <option value="" selected disabled>Select</option>
                    <option value="calendar_days" {{ $logo->leave_type == 'calendar_days' ? 'selected' : '' }}>Calendar
                        Days
                    </option>
                    <option value="working_days" {{ $logo->leave_type == 'working_days' ? 'selected' : '' }}>Working
                        Days
                    </option>

                </select>

            </div>
            <div class="row ps-3">
                <h3 class="mt-3 mb-0 ms-2">Leave Bid Setting</h3>
                <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                    <label class="fs-7 mb-0 ms-2 w-175px" for="start_date">Start Date</label>
                    <input class="input rounded h-25px w-200px datetimepicker-input" type="text" id="start_date"
                        name="start_date" value="{{ old('start_date', $logo->bid_start_date ?? '') }}">
                </div>
                <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                    <label class="fs-7 mb-0 ms-2 w-175px" for="end_date">End Date</label>
                    <input class="input rounded h-25px w-200px datetimepicker-input" type="text" id="end_date"
                        name="end_date" value="{{ old('end_date', $logo->bid_end_date ?? '') }}">
                </div>

            </div>
            @can('Leave Setting Edit')
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            @endcan

        </form>

        <hr class="my-2">
    </div>
    @push('scripts')
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/js/countrySelect.min.js"></script>

        <script>
            $(document).ready(function() {
                $(".datetimepicker-input").datetimepicker({
                    format: 'Y-m-d',
                    step: 5,
                    closeOnDateSelect: true,

                });

            })
            $('#leaveSettingForm').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('hr.leave.settings.update') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                    },
                    error: function(xhr) {
                        $('#response-message').text('Something went wrong.').css('color', 'red');
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
