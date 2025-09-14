<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Flight Schedule
    @endsection
    <style>
        .required:after {
            display: none;
        }
    </style>
    <div class="navigation my-0 mb-2">
        <div class=" d-flex align-items-start">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="#">Operations</a></li>
                    <li><a href="#" class="secondStep w-250px"><span id="currentTab"></span> Flight Schedule</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-2">
            @can('Create Schedule Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="createNew">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                    Create Schedule
                </button>
            @endcan

            @can('Upload Schedule Create')
                <a href="{{ route('occ.uploadFlightSchedule') }}" class="text-dark" target="_blank">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2">
                        Upload Schedule
                    </button>
                </a>
            @endcan
        </div>
    </div>


    <div class="tab-content flight-schedule-tab tableStandard">
        <ul class="nav nav-tabs nav-line-tabs mb-2" role="tablist">
            @can('Active View')
                <li class="nav-item-inner" role="presentation">
                    <a id="activeFlightSchedule" role="tab" aria-selected="false"href="#Active" data-bs-toggle="tab"
                        class="active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        tabindex="-1">
                        Active
                    </a>
                </li>
            @endcan
            @can('Draft View')
                <li class="nav-item-inner" role="presentation">
                    <a id="inactiveFlightSchedule" role="tab" aria-selected="false" href="#Inactive"
                        data-bs-toggle="tab" tabindex="-1"
                        class=" nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        tabindex="-1">
                        Draft
                    </a>
                </li>
            @endcan
        </ul>

        @can('Active View')
            <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.flight-schedule.partials.active_flight_schedule')
            </div>
        @endcan

        @can('Draft View')
            <div class="tab-pane fade show" id="Inactive" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.flight-schedule.partials.inactive_flight_schedule')
            </div>
        @endcan
    </div>

    <div class="modal fade" id="createNewModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Create Schedule
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="{{ route('occ.storeUploadFlightSchedule') }}" id="createForm" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px" for="template_name">Template Name <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="template_name" id="template_name" autocomplete="off"
                                        class="input rounded required">
                                    <div class="text-danger" id="error_template_name"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="airline_id">Airline <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="airline_id" id="airline_id" class="input rounded required">
                                        @if (count(allAirlines()->whereIn('id', $AuthEmployeeAirlineIds)) > 0)
                                            <option value="">Select Airline</option>
                                            @foreach (allAirlines()->whereIn('id', $AuthEmployeeAirlineIds) as $airline)
                                                {{-- <option value="{{ $airline->id }}">{{ $airline->name }}</option> --}}
                                                <option value="{{ $airline->id }}" class="airline-option"
                                                    data-icao="{{ $airline->icao }}"
                                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                                    <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                                </option>
                                            @endforeach
                                        @endif

                                    </select>
                                    <div class="text-danger" id="error_airline_id"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="from_date">From</label>
                                <div class="input-group">
                                    <input name="from_date" id="from_date" autocomplete="off"
                                        class="input rounded required datepicker">

                                    <div class="text-danger" id="error_from_date"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="to_date">To</label>
                                <div class="input-group">
                                    <input id="to_date" name="to_date" autocomplete="off"
                                        class="input rounded required datepicker">
                                    <div class="text-danger" id="error_to_date"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $("#currentTab").text("Active");

                $('#airline_id').select2({
                    dropdownParent: $('#createNewModal'),
                    dropdownAutoWidth: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption,
                    closeOnSelect: false
                });

                function formatAirlineOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "select all") {
                        var $option = $('<div class="airline-option">Select All</div>');
                    } else {
                        var $option = $(
                            '<div class="airline-option">' +
                            '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                            option.text.split('|')[2].trim() +
                            '</div>'
                        );
                    }
                    return $option;
                }

                $('.nav-item-inner').click(function() {
                    $("#currentTab").text($(this).text());
                });

                $(document).on('click', '#createNew', function() {
                    $("#createNewModal").modal('show');
                });

                $(document).on('submit', '#createForm', function(e) {
                    e.preventDefault();
                    var url = $(this).attr('action');
                    var form_fields = $(this).serializeArray();
                    var flag = true;

                    $.each(form_fields, function(index, field) {
                        var f_name = field.name;
                        var f_value = field.value;
                        if ($("#" + f_name).hasClass('required') && f_value == '') {
                            flag = false;
                            $("#error_" + f_name).html(f_name + " is required.");
                        } else {
                            $("#error_" + f_name).html("");
                        }
                    });
                    if (flag == true) {
                        // ShowLoader();
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: form_fields,
                            success: function(data) {
                                if (data.status == false) {
                                    // HideLoader();
                                    if (data.error_code == "error_exception") {
                                        // ShowNotification(data.message,'failed');
                                    } else {
                                        $("#error_" + data.error_code).html(data.message);
                                    }
                                } else {
                                    // HideLoader();
                                    $("#createNewModal").modal('hide');
                                    $("#createForm")[0].reset();
                                    // table.draw();
                                    alert(data.message);
                                    // ShowNotification(data.message,'success');
                                }
                            }
                        });
                    }
                });
            })
        </script>
    @endpush

</x-default-layout>
