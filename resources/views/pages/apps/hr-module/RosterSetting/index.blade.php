<x-default-layout>
    @section('title')
        Roster Setting
    @endsection
    @include('pages.apps.inner-navbar')
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <ul class="nav nav-tabs nav-line-tabs" id="airport-filter" role="tablist">
        <div class="d-flex w-50">
            @foreach ($handling_airports as $index => $handling_airport)
                <span role="presentation" class="mr-3 nav-item-inner ms-1">
                    <a role="tab" aria-selected="{{ $index == 0 ? 'true' : 'false' }}" href="javascript:void(0)"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center filter-anchor airport-tab {{ $index == 0 ? 'active' : '' }}"
                        data-airport-id="{{ $handling_airport->id }}" id="airport-tab-{{ $handling_airport->id }}">
                        <span class="underline"></span>
                        {{ $handling_airport->iata_code }}
                    </a>
                </span>
            @endforeach
        </div>
    </ul>
    <form id="roster-setting-form" method="post">
        @csrf
        <div class="row justify-content-between">
            <div class="col-lg-3 col-sm-6 mt-4">
                <div class="form-group mb-3">
                    <label for="delay-tolerance">Airports</label>
                    <select name="selected_handling_airports[]" id="selected_handling_airports" class="form-control"
                        multiple="multiple">
                        @foreach ($handling_airports as $airport)
                            <option value="{{ $airport->id }}">{{ $airport->iata_code }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-3">
                <!-- Save Changes Button -->
                <button
                    class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 save-changes float-end mt-6">Save
                    Changes <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Allowed Gap (Mins)</label>
                <input type="number" value="" name="allowed_gap" id="allowed_gap" class="input rounded h-25px">
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Minimum Duty Time (Mins)</label>
                <input type="number" value="" name="minimum_duty_hours" id="minimum_duty_hours"
                    class="input rounded h-25px">
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Maximum Duty Time (Mins)</label>
                <input type="number" value="" name="maximum_duty_hours" id="maximum_duty_hours"
                    class="input rounded h-25px">
            </div>

            {{-- <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Extra Terminal Time</label>
            <input name="" id="" class="input rounded h-25px">
        </div> --}}
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Break Time (Mins)</label>
                <input name="break_time" value="" id="break_time" class="input rounded h-25px">
            </div>

            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Overlapping Minutes</label>
                <input type="number" value="" name="allowed_overlapping_minutes" id="allowed_overlapping_minutes"
                    class="input rounded h-25px">
            </div>

            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Exclude Services</label>
                <select autocomplete="off" class="input rounded h-25px" id="exclude_service_id"
                    name="exclude_service_id[]" data-allow-clear="true" data-close-on-select="false"
                    data-placeholder="Select Service" multiple="multiple">
                    <option value="select-all">Select all</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->abbr }}</option>
                    @endforeach

                </select>
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Single Line Services</label>
                <select autocomplete="off" class="input rounded h-25px" id="single_line_service_id"
                    name="single_line_service_id[]" data-allow-clear="true" data-close-on-select="false"
                    data-placeholder="Select Service" multiple="multiple">
                    <option value="select-all">Select all</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->abbr }}</option>
                    @endforeach

                </select>
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Assigned Services</label>
                <select autocomplete="off" class="input rounded h-25px" id="assigned_service_id"
                    name="assigned_service_id">
                    <option value="">Select Service</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->abbr }}</option>
                    @endforeach

                </select>
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Break Type</label>
                <select autocomplete="off" class="input rounded h-25px" id="break_type" name="break_type">
                    <option value="">Select Break Type</option>
                    <option value="shortest">Shortest
                    </option>
                    <option value="most_isolated">Most
                        Isolated</option>

                </select>
            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2" for="">Overlapping Allowed (Mins)</label>
                <div class="d-flex ms-2" style="gap:15px;">
                    <div class="d-flex">
                        <input class="h-25px" id="allowed_overlapping_yes" name="allowed_overlapping" type="radio"
                            value="yes">
                        <label for="allowed_overlapping_yes"
                            class="form-check-label bg-transparent mt-2 ms-1 fs-5">Yes</label>
                    </div>
                    <div class="d-flex">
                        <input class="h-25px" id="allowed_overlapping_no" name="allowed_overlapping" type="radio"
                            value="no">
                        <label for="allowed_overlapping_no"
                            class="form-check-label bg-transparent mt-2 ms-1 fs-5">No</label>
                    </div>
                </div>

            </div>
            <div class="col-lg-3 col-sm-6 mt-6">
                <label class="fs-7 mb-0 ms-2 d-block" for="">Group Flight</label>
                <input class="form-check-input ms-2 mt-1" type="checkbox" id="group_flight" name="group_flight">
            </div>

    </form>

    @push('scripts')
        <script>
            $(document).ready(function() {
                function MultiSelect2(element) {
                    $(element).select2({
                        dropdownAutoWidth: true,
                        closeOnSelect: false,
                        templateSelection: function(data) {
                            if (data.id === 'select-all') return data.text; // don't show × for select-all
                            return data.text;
                        }
                    });

                    $(element).on('select2:select', function(e) {
                        const selectedValue = e.params.data.id;
                        const $select = $(this);

                        if (selectedValue === "select-all") {
                            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                                true);
                            $select.trigger('change');
                            $select.select2("close");
                        }
                    });

                    $(element).on('change', function() {
                        const $select = $(this);
                        const allOptions = $select.find('option:not([value="select-all"])');
                        const selectedOptions = $select.find('option:not([value="select-all"]):selected')
                            .length;
                        const allSelected = selectedOptions === allOptions.length;

                        if (allSelected) {
                            $select.find('option[value="select-all"]').prop('selected', true).text(
                                "Select All");
                        } else {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);
                        if (anyOptionUnselected) {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        // Show count like "3 selected"
                        if (selectedOptions > 0) {
                            $select.next('span.select2').find('ul').html(
                                `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                            );
                        } else {
                            $select.next('span.select2').find('ul').html('');
                        }
                    });
                }

                MultiSelect2('#exclude_service_id')
                MultiSelect2('#single_line_service_id')

                setTimeout(() => {
                    $('#exclude_service_id').trigger('change')
                    $('#single_line_service_id').trigger('change')
                }, 500);

                $('#assigned_service_id').select2()
                $('#break_type').select2()

                $('#selected_handling_airports').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

                var firstAirportTab = $('.airport-tab').first();
                firstAirportTab.addClass('active');
                var firstAirportId = firstAirportTab.data('airport-id');
                $('#selected_handling_airports').val([firstAirportId]).multiselect('reload');
                fetchAirportRosterSetting(firstAirportId);


                $('.airport-tab').on('click', function() {
                    $('.airport-tab').removeClass('active');

                    $(this).addClass('active');

                    var airportId = $(this).data('airport-id');
                    $('#selected_handling_airports').val([airportId]).multiselect('reload');

                    fetchAirportRosterSetting(airportId);
                });

                function fetchAirportRosterSetting(airportId) {

                    $.ajax({
                        url: "{{ route('hr.roster.settings.fetch') }}",
                        type: 'GET',
                        data: {
                            airport_id: airportId,
                        },
                        success: function(response) {
                            $('#roster-setting-form')[0].reset();
                            $('#exclude_service_id').val('').trigger(
                                'change');
                            $('#single_line_service_id').val('')
                                .trigger('change');
                            $('#assigned_service_id').val('').trigger('change');

                            $('#selected_handling_airports').val([airportId]).multiselect('reload');

                            $('#allowed_gap').val(response.allowed_gap);
                            $('#minimum_duty_hours').val(response.minimum_duty_hours);
                            $('#maximum_duty_hours').val(response.maximum_duty_hours);
                            if (response.allowed_overlapping == 'yes') {
                                $('#allowed_overlapping_yes').prop('checked', true);
                            } else if (response.allowed_overlapping == 'no') {
                                $('#allowed_overlapping_no').prop('checked', true);

                            }

                            $('#allowed_overlapping_minutes').val(response.allowed_overlapping_minutes);
                            $('#break_time').val(response.break_time);

                            $('#exclude_service_id').val(JSON.parse(response.exclude_services)).trigger(
                                'change');
                            $('#single_line_service_id').val(JSON.parse(response.single_line_services))
                                .trigger('change');
                            $('#assigned_service_id').val(response.assigned_services).trigger('change');

                            $('#break_type').val(response.break_type).trigger('change');

                            if (response.flight_group == 1) {
                                $('#group_flight').prop('checked', true)
                            } else {
                                $('#group_flight').prop('checked', false)

                            }


                        },
                        error: function(xhr) {
                            console.error("Error fetching airport fields:", xhr.responseText);
                        }
                    });

                }


                $('#roster-setting-form').on('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('hr.roster.settings.store') }}",
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                        },
                        error: function(xhr) {
                            $('#response-message').text('Something went wrong.').css('color',
                                'red');
                        }
                    });
                });
            })
        </script>
    @endpush
</x-default-layout>
