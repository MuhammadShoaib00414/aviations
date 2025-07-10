<x-default-layout>
    @section('title')
        Attendance Setting
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    @includeIf('inner-navbar')
    @include('pages.apps.inner-navbar')
    <div class="row ps-3">
        <h3 class="mt-3 mb-0 ms-2">Attendance Setting</h3>

        <form id="attendance-setting-form" method="post">
            @csrf
            <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                <label class="fs-7 mb-0 ms-2 w-225px" for="">Attendance on Proxy</label>
                <select name="attendance_proxy" id="attendance_proxy" class="input rounded h-25px w-250px">
                    <option value="" selected disabled>Select</option>
                    <option value="allowed" {{ $logo->attendance_proxy == 'allowed' ? 'selected' : '' }}>Allowed
                    </option>
                    <option value="not_allowed" {{ $logo->attendance_proxy == 'not_allowed' ? 'selected' : '' }}>Not
                        Allowed
                    </option>
                </select>
            </div>

            <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                <label class="fs-7 mb-0 ms-2 w-225px" for="">Location Required</label>
                <select name="location_required" id="location_required" class="input rounded h-25px w-250px">
                    <option value="" selected disabled>Select</option>
                    <option value="yes" {{ $logo->location_required == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ $logo->location_required == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
                <label class="fs-7 mb-0 ms-2 w-225px" for="">Ip Require</label>
                <select name="ip_require" id="ip_require" class="input rounded h-25px w-250px">
                    <option value="" selected disabled>Select</option>
                    <option value="yes" {{ $logo->ip_require == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ $logo->ip_require == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>
            <hr class="my-2">
            @can('Attendance Setting Edit')
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            @endcan

        </form>

    </div>
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/js/countrySelect.min.js"></script>

        <script>
            $('#attendance-setting-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('hr.attendance.settings.update') }}",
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
