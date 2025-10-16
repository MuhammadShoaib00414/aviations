<style>
    .isclone .timeline-axis-grid.timeline-axis-grid-minor {
        height: 27px !important;
    }

    .B-COOR,
    div.timeline-frame div.B-COOR {
        background: #035503 !important;
        border-width: 0 !important;
        padding: 0 !important;
    }

    div.timeline-frame div.C-COOR,
    .C-COOR {
        background: #a18f68;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.ARR-A,
    .ARR-A {
        background: #a14a73;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.GBAG,
    .GBAG {
        background: #92438c;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.trainingSLA,
    .trainingSLA {
        background: #ff8ca0 !important;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.SVC-C,
    .SVC-C {
        background: #11545c;
        padding: 0 !important;
        border-width: 0 !important;
    }

    div.timeline-frame div.leave,
    .leave {
        background: rgb(231 127 127);
        padding: 0 !important;
        border-width: 0 !important;
        padding-left: 8px !important;
    }

    div.timeline-frame div.office-duty,
    .office-duty {
        background: #8ebd0e;
        padding: 0 !important;
        border-width: 0 !important;
    }

    .not-available {
        background-color: #ffc700 !important;
        border-width: 0 !important;
        padding: 0 !important;
        padding-left: 8px !important;
    }
    div.timeline-frame div.Travel,
    .Travel{
        background: #bd740e;
        padding: 0 !important;
        border-width: 0 !important;
    }
</style>
<div class="flight_watch_container">
    <div id="form_and_time_container" class="my-0">
        <div class="row align-items-center mb-3">
            <div class="col-lg-2 col-sm-6">
                @php
                    use App\Models\ClientConfiguration; // Add this line
                    $logo = ClientConfiguration::first();
                @endphp
                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px">
                </a>
            </div>
            <div class="col-lg-8 col-sm-6">
                <div id="time_container" class="text-center">
                    <span class="timeNow">Today: {{ date('D, d M y') }}</span>
                    <h4 class="timeNow redTime">
                        Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
                    </h4>
                </div>
            </div>
            {{-- @php
                use App\Models\ClientConfiguration; // Add this line
                $logo = ClientConfiguration::first();
            @endphp
            <div class="col-lg-2 col-sm-6">
                <div class="d-flex justify-content-end">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                    class="mh-70px mw-150px">
                </div>
            </div> --}}
        </div>
        <div class="row justify-content-end rounded"
            style="border: 1px solid #016064d6;padding: 10px;margin-left: 0;margin-right: 0;align-items:center;">

            <div class="col-lg-2 col-sm-12 d-flex">
                <div class="upperDateCol mt-1">
                    <form method="GET" action="{{ url()->current() }}" id="go_to_date_form" class="form-inline">
                        <div class="input-group input-group-sm upperDate">
                            <span class="input-group-text nextBtn"style="background: #016064d6 !important">
                                <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                    {!! getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light') !!}
                                </button>
                            </span>

                            <input
                                class="form-control mw-xl-90px mw-lg-50px w-md-100px  ps-1 pe-0 border border-dark border-opacity-50 dateFilter"
                                value="{{ date('d-M-Y') }}" style="margin:0px;text-align: center;" type="text">

                            <span class="input-group-text rounded-end nextBtn" style="background: #016064d6 !important">
                                <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                    {!! getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light') !!}
                                </button>
                            </span>
                            <button id="btn_go_to_date" class="btn submitBtn btn-sm mx-1 h-35px" type="submit"
                                style="background: #016064d6 !important" value="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8 col-sm-12 displaynone">
                <div class="d-flex flex-row weeklyDates">
                    <div class="d-flex gap-3 justify-content-center flex-grow-1">
                        @foreach ($dates as $date)
                            <div class="p-2 text-center text-nowrap {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date2' : '' }}"
                                style="background-color:#01606421;border-radius:5px; border:1px solid #016064d6; {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'margin: 0 35px !important' : '' }}">
                                <a href="#" class="custom_date_selector" id="{{ $date }}"
                                    style="color:#016064d6">
                                    <p class="m-0 p-0 fw-bold">{{ $date }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class=" col-lg-2 my-2 col-sm-6 ">
            </div>
        </div>

    </div>
    <div class="row align-items-center align-self-center">
        <div class=" col-lg-5 my-2 col-sm-6 d-flex float-end">
        </div>
        <div class="col-lg-2 my-2 col-sm-6 d-flex justify-content-center align-items-center">
            <select id="timeline_range" name="timeline_range"
                class="form-control shadow-none w-115px px-2 py-1 border-0 border-top-0">
                <option value="12">12 Hours View</option>
                <option value="16">16 Hours View</option>
                <option value="24" selected>24 Hours View</option>
            </select>
        </div>
        <div class=" col-lg-5 my-2 col-sm-6">
            <div class=" d-flex justify-content-end mt-2">
                <div class="input-group w-100px mx-1">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder=""
                        data-allow-clear="true" id="airline" multiple="multiple">
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}" class="airline-option"
                                data-icao="{{ empty($airline->icao) ? '' : $airline->icao }}"
                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"
                                data-full-name="{{ $airline->full_name }}">
                                <span>{{ $airline->full_name }}</span>
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airline/Operator</label>
                </div>
                <div class="input-group w-100px mx-1">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder=""
                        data-allow-clear="true" id="group_id" multiple="multiple">
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" class="group-option">
                                {{ $department->abbr }}
                            </option>
                    @endforeach
                    </select>
                    <label class="user-label">Department</label>
                </div>
                <div class="input-group w-100px ms-1">
                    <select autocomplete="off" class="input rounded h-25px" data-close-on-select="false" id="airport">
                        <option value="" disabled>Select Airport</option>
                        @foreach ($airports as $index => $airport)
                            <option value="{{ $airport->id }}" class="airport-option"
                                data-icao="{{ $airport->icao_code ?? 'X' }}"
                                data-iata="{{ $airport->iata_code ?? 'X' }}" {{ $index === 0 ? 'selected' : '' }}>
                                <span>{{ $airport->iata_code ?? 'X' }}</span> |
                                <span>{{ $airport->icao_code ?? 'X' }}</span>
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airport</label>
                </div>
            </div>
        </div>
    </div>
    {{-- <div id="fleetwatch_message_block" style="clear: both"></div> --}}
    <div id="timeline-container">
        <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%;"></div>
    </div>
    <div class="col-sm-12 d-flex justify-content-center">
        {{-- @foreach ($services as $service)
            <span
                class="color_item flight_color w-65px ADMN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
                style="background-color: {{ $service->color }}">{{ $service->abbr }}</span>
        @endforeach --}}
        <span
            class="color_item flight_color w-50px ADMN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ADMN</span>
        <span
            class="color_item flight_color w-50px CKIN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">CKIN</span>
        <span
            class="color_item flight_color w-50px GATE h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">GATE</span>
        <span
            class="color_item flight_color w-50px TRC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TRC</span>
        <span
            class="color_item flight_color w-50px LOFO h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">LOFO</span>
        <span
            class="color_item flight_color w-50px SPVR h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SPVR</span>
        <span
            class="color_item flight_color w-50px SECS h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SECS</span>
        <span
            class="color_item flight_color w-50px TKTG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TKTG</span>
        <span
            class="color_item flight_color w-50px TURN h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">TURN</span>
        <span
            class="color_item flight_color w-50px LDCL h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">LDCL</span>
        <span
            class="color_item flight_color w-50px DOCC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">DOCC</span>
        <span
            class="color_item flight_color w-50px AUX h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">AUX</span>
        <span
            class="color_item flight_color w-50px MAAS h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">MAAS</span>
        <span
            class="color_item flight_color w-50px SECG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">SECG</span>
        <span
            class="color_item flight_color w-50px CSD h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">CSD</span>
        <span
            class="color_item flight_color w-50px FDOC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">FDOC</span>
        <span
            class="color_item flight_color w-50px OCC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">OCC</span>
        <span
            class="color_item flight_color w-50px GHBG h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">GHBG</span>
        <span
            class="color_item flight_color w-50px ASVC h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ASVC</span>
        <span
            class="color_item flight_color w-50px WOUT h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">WOUT</span>
        <span
            class="color_item flight_color w-50px QHOST h-25px text-center text-white fs-7 me-0 rounded mt-2 d-flex justify-content-center align-items-center"
            style="background-color: #3558be">OTHER</span>
    </div>
    <div class="clearfix"></div>
    <hr class="my-3">
</div>
@include('partials.modals.flight_details_popup')
<!-- FullCalendar CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/index.global.min.css" rel="stylesheet" />

<!-- FullCalendar JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/index.global.min.js"></script>

@push('scripts')
    <script type="text/javascript">
        function guidGenerator() {
            var randLetter = String.fromCharCode(65 + Math.floor(Math.random() * 26));
            return randLetter + Date.now();
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var flight_with_icao = null;

        $(function() {
            document.getElementById('timeline_range').value = staff_timeline_range;
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            $('.datetimepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            var utcMoment = moment.utc();

            $('.dateFilter').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });

            var inputDate = $(".dateFilter").val();

            $('#airline').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption
            });

            $('#group_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatGroupOption,
                templateSelection: formatGroupOption
            });

            $('#airport').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportOption,
                minimumResultsForSearch: -1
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

            function formatGroupOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="group-option">' + option.text + '</div>'
                );
                return $option;
            }

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                    '<span class="airport-option-icao w-50px">' + option.element.dataset.icao + '</span>' +
                    '</div>'
                );
                return $option;
            }

            jQuery('#airline').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            jQuery('#group_id').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });
            

            jQuery('#airline').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery(this).val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id)
            });

            jQuery('#airport').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airport = jQuery(this).val();
                var airlines = jQuery('#airline').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id);
                document.cookie = "staff_timelineAirport=" + airport + ";path=/";
            });

            jQuery('#group_id').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airport = jQuery('#airport').val();
                var airlines = jQuery('#airline').val();
                var group_id = jQuery(this).val();
                customMethod(inputDate, airlines, airport, group_id);
                document.cookie = "staff_timelineAirport=" + airport + ";path=/";
            });
            $(document).ready(function() {
                $('#airport').trigger('change');
            });
            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(inputDate, airlines, airport, group_id);
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                let selected_date = jQuery(this).attr('id');
                var currentDate = new Date(selected_date);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            })

            $('#btn_next_date').on('click', function() {

                var payload = {
                    "title": "Hello Users",
                    "body": "This is a test notification for all users.",
                    "user_id": "{{ auth()->id() }}"
                };
                $.ajax({
                    type: "GET",
                    url: baseUrl + "/api/send-notification",
                    data: payload,
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(error) {
                        renderFlasher(
                            'error',
                            'Error',
                            "Service Doesnot Match "
                        );
                        // toastr.error("Error", "Service Doesnot Match ", 'Error');
                    }
                });
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() + 1);
                formatedDate = formatDate(currentDate)

                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            })

            $('#btn_prev_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() - 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                var group_id = jQuery('#group_id').val();
                customMethod(formatedDate, airlines, airport, group_id);
            });
        });


        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        function formatDateString(inputDate) {
            const date = new Date(inputDate);
            if (isNaN(date)) {
                throw new Error('Invalid date');
            }
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        }
        let cachedBaseDate = null; // Keeps track of last used date

        function customMethod(date, airline = [], airport = 0, group_id = 0) {

            $('#flightMessages').find('tbody').empty();

            // const timeObj = timeline.getVisibleChartRange();
            // const momentTimelineStart = moment(timeObj.start);
            // const timelineDate = momentTimelineStart.format("DD-MMM-YYYY");

            // let momentStart;

            // if (cachedBaseDate !== date) {
            //     cachedBaseDate = date;

            //     const formattedDate = moment(date).format("DD-MMM-YYYY");
            //     momentStart = moment(formattedDate + ' ' + momentTimelineStart.format("HH:mm:ss"), "DD-MMM-YYYY HH:mm:ss");

            //     console.log("🟢 Date changed or first load — using provided date:", formattedDate);
            // } else {
            //     momentStart = momentTimelineStart;
            //     console.log("🟡 Same date — using timeline scroll date:", timelineDate);
            // }
            // const start_date = momentStart.format("DD-MMM-YYYY HH:mm:ss");

            // // Calculate end date
            // // const timeline_range = document.getElementById('timeline_range').value;
            // let end_date;

            // if (staff_timeline_range == 12) {
            //     end_date = momentStart.clone().add(12, 'hours');
            // } else if (staff_timeline_range == 16) {
            //     end_date = momentStart.clone().add(16, 'hours');
            // } else {
            //     end_date = momentStart.clone().add(1, 'day');
            // }

            // console.log("Start Date:", start_date);
            // console.log("End Date:", end_date.format("DD-MMM-YYYY HH:mm:ss"));

            let start_date = date + " 00:00:00";
            let end_date = date + " 23:59:59";

            if (staff_timeline_range === 12) {
                start_date = date + " 00:00:00";
                end_date = date + " 11:59:59";
            } else if (staff_timeline_range === 16) {
                start_date = date + " 00:00:00";
                end_date = date + " 15:59:59";
            }

            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            timeline.setVisibleChartRange(formattedStartDate, formattedEndDate);
            timeline.redraw();
            var request, loading = $("#loading-fleetwatch-data");
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/staff-watch/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport,
                    group_id: group_id,
                    timeline_range: staff_timeline_range
                }
            };
            $('#loader').show()
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {

                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData,
                        flight_message = data.flight_messages,
                        flight_message = data.flight_messages;

                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);

                    // if (data.styles) {
                    //     // colsole.log(data.styles);
                    //     var styleTag = document.createElement('style');
                    //     styleTag.innerHTML = data.styles;
                    //     document.head.appendChild(styleTag);
                    // }
                }

                $('#loader').hide();
                handleDragAndDrop(".timeline-event");

                // setTimeout(() => {
                //     staffToggleClassOnScrollDirection({
                //         selector: '.staff_header_crName2',
                //         className: '_',
                //         threshold: 220
                //     });
                //     staffToggleClassOnScrollDirection({
                //         selector: '.staff_header_s1',
                //         className: '_',
                //         threshold: 220
                //     });
                // }, 2000);

            });
            request.fail(function(jqXHR, textStatus) {
                $('#loader').hide();
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }

        function _date_format(dateString) {
            const date = new Date(dateString);
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function openModal(element) {
            let idString = $(element).attr('id');
            let parts = idString.split('-');
            let prefix = parts[0];
            if (prefix == 'flight') {
                $('#loader').show();
                let flight_id = parts[1]
                let date = $('.dateFilter').val()
                let airline_id = $(element).attr('data-airline_id');
                let airport_id = $('#airport').find(":selected").val()
                let airport_name = $('#airport').find(":selected").text();
                $.ajax({
                    url: "{{ url('api/staff-watch/add-new-form-popup') }}",
                    method: 'GET',
                    data: {
                        'flight_id': flight_id,
                        'airport_id': airport_id,
                        'airport_name': airport_name,
                        'airline_id': airline_id,
                        'date': date
                    },
                    success: function(data) {
                        // Handle success
                        $('#loader').hide();
                        $("#addNewStaffFormBody").html(data);
                        $("#addNewStaffModalMain").modal('show');
                        $('select[data-control="select2"]').each(function() {
                            $(this).select2({
                                dropdownParent: $('.addNewStaffModalMain'),
                                closeOnSelect: $(this).data('close-on-select') === true,
                                placeholder: $(this).data('placeholder'),
                                allowClear: $(this).data('allow-clear') === true
                            });
                        });
                        $('.dmyDatepicker').datetimepicker({
                            format: 'd-M-Y',
                            timepicker: false
                        });
                        // initDateTimePicker();
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON
                            .message : "Failed to add Flight No ";
                        renderFlasher(
                            'error',
                            'Error',
                            errorMessage
                        );
                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            } else if (prefix == 'employee') {
                $('#loader').show()
                let name = $(element).attr('data-name');
                let department_id = $(element).attr('data-department_id');
                let date = $('.dateFilter').val()
                let airport_id = $('#airport').find(":selected").val()
                let airport_name = $('#airport').find(":selected").text();
                let employee_name = name;
                let employee_id = parts[1];
                $.ajax({
                    url: "{{ url('api/staff-watch/view-flight-staff-details') }}",
                    method: 'GET',
                    data: {
                        'employee_id': employee_id,
                        'employee_name': employee_name,
                        'department_id': department_id,
                        'date': date,
                        'airport_id': airport_id,
                        'airport_name': airport_name
                    },
                    success: function(data) {
                        $("#viewStaffModalMain").addClass('Width900');
                        $("#viewStaffModalMain").removeClass('Width60');
                        $("#viewStafffFormBody").html(data);
                        $('select[data-control="select2"]').each(function() {
                            $(this).select2({
                                dropdownParent: $('.viewStaffModalMain'),
                                closeOnSelect: $(this).data('close-on-select') === true,
                                placeholder: $(this).data('placeholder'),
                                allowClear: $(this).data('allow-clear') === true
                            });
                        });
                        $("#viewStaffModalMain").modal('show');
                        $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON
                            .message : "Failed to add Flight No ";
                        renderFlasher(
                            'error',
                            'Error',
                            errorMessage
                        );
                        // toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            }
        }

        $(function() {
            $.contextMenu({
                selector: '.sidebarList',
                callback: function(key, options) {

                    console.log("clicked key", key);

                    let dataElem = options.$trigger
                    let dataId = options.$trigger.attr('data-id');
                    let alredyCopied = $(dataElem).hasClass("copied");


                    if (key === "paste") {
                        $('#loader').hide();

                        let childElem = dataElem[0].querySelector(".color-green");
                        let isEmployee = childElem?.getAttribute('data-item') == "employee";

                        console.log("Paste action ids", selectedStaffIds, dataElem, childElem,
                            isEmployee);


                        if (isEmployee) {

                            let fromItemPayLoad = {
                                selectedStaffIds: selectedStaffIds,
                                date: $('.dateFilter').val(),
                                flight_id: childElem?.getAttribute('data-id'),
                                airline_id: childElem?.getAttribute('data-airline_id'),
                                airport_name: childElem?.getAttribute('data-uname')
                            }

                            let pastePayload = {
                                ...fromItemPayLoad,
                                test: "staff: box-to-sidebar"
                            };

                            $.ajax({
                                url: "{{ url('api/staff-box-to-sidebar') }}",
                                method: 'POST',
                                data: pastePayload,
                                success: function(response) {
                                    if (response.success) {
                                        console.log("done");
                                        renderFlasher(
                                            'success',
                                            'Success',
                                            `${response.message}`
                                        );
                                        // toastr.success("Success", `${response.message}`,
                                        //     'Success');
                                    } else {
                                        renderFlasher(
                                            'error',
                                            'Error',
                                            `${response.message}`
                                        );
                                        // toastr.error(`${response.message}`);
                                    }
                                    activeElementSidebar = null;
                                    MOVED_CAN_CALL_API_SIDEBAR = false;
                                    resetStaffClipboard();
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.log("err", xhr)
                                    renderFlasher(
                                        'error',
                                        'Error',
                                        `${xhr.responseJSON.message}`
                                    );
                                    // toastr.error(`${xhr.responseJSON.message}`);
                                    resetStaffClipboard();
                                    $('#loader').hide();
                                }
                            });

                        } else {
                            console.log("is not employee item")
                        }

                    }

                },
                items: {
                    // "cut": { name: "Cut", icon: "copy" },
                    // "clear": { name: "Clear", icon: "copy" },
                    "paste": {
                        name: "Paste",
                        icon: "paste"
                    }
                }
            });

            // Optionally, prevent the default context menu from appearing
            $('.sidebarList').on('contextmenu', function(e) {
                e.preventDefault(); // Disable the default browser context menu
            });

            $('#timeline_range').on('change', function() {
                var timelineRangeValueNew = parseInt($(this).val());
                timeline_range = timelineRangeValueNew;
                document.cookie = "staff_timelineRange=" + timelineRangeValueNew + ";path=/";

                let start_date = _date_format(timeline.start);
                let end_date = _date_format(timeline.end);

                if (timelineRangeValueNew === 12) {
                    timeline.setScale(3, 30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 11:59:59";
                } else if (timelineRangeValueNew === 16) {
                    timeline.setScale(3, 30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 15:59:59";
                } else if (timelineRangeValueNew === 24) {
                    timeline.setScale(4, 1);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 23:59:59";
                }

                timeline.setVisibleChartRange(formatDateString(start_date), formatDateString(end_date));
                timeline.redraw();
                location.reload();
            });
            $(document).on('click', '#manual_entry', function(e) {
                e.preventDefault();
                $(this).attr('disabled', true);
                $(this).html('Adding...');
                let message = $("#message").val();
                if (message) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('manual_entry') }}",
                        data: {
                            message: message,
                            user_email: "{{ auth()->user()->email }}"
                        },
                        success: function(data) {
                            renderFlasher(
                                'success',
                                'Success',
                                "Manual  Entry Added !"
                            );
                            // toastr.success("Success", "Manual  Entry Added !", MESSAGE_SUCCESS);
                            var startDate = timeline.start;
                            var day = startDate.getDate();
                            var month = startDate.toLocaleString('default', {
                                month: 'short'
                            });
                            var year = startDate.getFullYear().toString().substr(-2);
                            var selected_date = day + ' ' + month + ' ' + year;
                            customMethod(selected_date)
                        }
                    });
                } else {
                    renderFlasher(
                        'error',
                        'Error',
                        "Please provide Message!"
                    );
                    // toastr.error("Error!", "Please provide Message!", MESSAGE_ERROR);
                }
                $(this).removeAttr('disabled');
                $(this).html('Submit');
            });
        });


        function extractFlightData(htmlString) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlString.outerHTML, 'text/html');
            const flightItem = doc.querySelector('.fw-flight-item');
            if (!flightItem) {
                console.warn("No element with class '.fw-flight-item' found.");
                return null;
            }

            return {
                "service_id": flightItem.getAttribute("data-service_id") || null,
                "sla_id": flightItem.getAttribute("data-sla_id") || null,
                "airline_id": flightItem.getAttribute("data-airline_id") || null,
                "data-department_id": flightItem.getAttribute("data-department_id") || null,
                "departuretime": flightItem.getAttribute("data-departuretime") || null,
                "arrivaltime": flightItem.getAttribute("data-arrivaltime") || null,
                "flight_id": flightItem.getAttribute("data-flight_id") || null,
                "type": flightItem.getAttribute("data-type") || null,
                "airport_id": jQuery('#airport').val(),
                "roster_client_id": flightItem.getAttribute("data-roster_service_client_id") || null,
            };
        };

        function checkYAxisMatch(draggedElement) {
            let timelineTexts = document.querySelectorAll(".timeline-groups-text.sidebarList a");
            let draggedRect = draggedElement.getBoundingClientRect();
            let matched = false;
            let response = null;
            timelineTexts.forEach(textElement => {
                let textRect = textElement.getBoundingClientRect();
                let dTop_tBottom = (draggedRect.top) < textRect.bottom;
                let dBottom_tTop = (draggedRect.bottom) > textRect.top;

                // console.log("top", dTop_tBottom, dBottom_tTop, textElement);

                // if (
                //     (draggedRect.top) < textRect.bottom &&
                //     (draggedRect.bottom) > textRect.top
                // ) {
                if (dTop_tBottom && dBottom_tTop) {
                    matched = true;
                    // textElement.style.backgroundColor = "green"; // Testing ke liye
                    console.log("Y-axis match found with:", textElement);
                    let dataId = textElement.getAttribute("data-id");
                    response = dataId
                } else {
                    console.log("not matched")
                }
            });
            if (matched) {
                console.log("Dragged element's Y-axis matches with .timeline-groups-text!");
            } else {
                console.log("No Y-axis match detected.");
            }
            return response
        }

        function handleDragAndDrop(selector = ".timeline-event", callBack = () => {
            console.log("API Call")
        }) {

            let isDragging = false;
            let activeElement = null;
            let offsetY = 0;
            let lastTopValue = 0;
            let scrollSpeed = 10;
            let scrollInterval = null;
            let MOVED_CAN_CALL_API = false;

            let initialTop = null; // Store initial Y position
            let positionUpdateInterval = null; // 🔥 ADD THIS LINE

            function updateElementPosition(clientY) {
                if (activeElement) {
                    activeElement.style.top = (clientY + window.scrollY - offsetY) + "px";
                }
            }


            function startScrolling(speed) {
                if (scrollInterval) return;

                scrollInterval = setInterval(() => {
                    window.scrollBy(0, speed);
                }, 20);

                // Keep updating the element's position while scrolling
                if (!positionUpdateInterval) {
                    positionUpdateInterval = setInterval(() => {
                        if (activeElement) {
                            updateElementPosition(activeElement.getBoundingClientRect().top);
                        }
                    }, 10);
                }
            }


            function stopScrolling() {
                if (scrollInterval) {
                    clearInterval(scrollInterval);
                    scrollInterval = null;
                }
                if (positionUpdateInterval) {
                    clearInterval(positionUpdateInterval);
                    positionUpdateInterval = null;
                }
            }

            document.querySelectorAll(selector).forEach(element => {
             element.addEventListener("mousedown", (e) => {
                 const item = element.querySelector('.fw-flight-item');
                 const notAllowed =
                      (item && (item.getAttribute('data-is_break') === '1' || item.getAttribute('data-reporting_type') === '1' || item.getAttribute('data-is_travel') === '1'));

                if (notAllowed) {
                     e.stopPropagation();
                     e.preventDefault();
                     return;
                    }
                   isDragging = true;
                    activeElement = element;
                    offsetY = e.clientY + window.scrollY - activeElement.offsetTop;
                    activeElement.style.cursor = "grabbing";
                    initialTop = activeElement.offsetTop;
               });
            });
            // document.querySelectorAll(selector).forEach(element => {
            //     element.addEventListener("mousedown", (e) => {
            //         isDragging = true;
            //         activeElement = element;

            //         offsetY = e.clientY + window.scrollY - activeElement.offsetTop;
            //         // offsetY = e.clientY - activeElement.offsetTop;
            //         activeElement.style.cursor = "grabbing";

            //         initialTop = activeElement.offsetTop;
            //     });
            // });

            document.addEventListener("mousemove", (e) => {
                if (!isDragging || !activeElement) return;
                activeElement.style.opacity = 0.5;
                // activeElement.style.top = (e.clientY - offsetY) + "px";
                updateElementPosition(e.clientY); // Call separate function



                MOVED_CAN_CALL_API = (Math.abs(activeElement.offsetTop - initialTop)) > 34;
                if (MOVED_CAN_CALL_API) {
                    console.log("🚨 Called API!");
                }


                // Auto-scroll logic
                let DistanceBeforeScrolling = 30;
                let mouseY = e.clientY;

                if (mouseY <= DistanceBeforeScrolling) {
                    startScrolling(-scrollSpeed);
                } else if (mouseY >= window.innerHeight - DistanceBeforeScrolling) {
                    startScrolling(scrollSpeed);
                } else {
                    stopScrolling();
                }


            });

            document.addEventListener("mouseup", () => {

                if (isDragging && activeElement) {
                    activeElement.style.cursor = "grab";
                    lastTopValue = activeElement.offsetTop;
                    let elementToUpdate = activeElement;

                    // console.log(`Last top value: ${lastTopValue}px`);

                    elementToUpdate.style.opacity = 0.2;
                    // WIP: kuch timeline.js apna original style add krta hn move py us k liye opacity 2 second delay loading effect k liye
                    setTimeout(() => {
                        if (elementToUpdate) {
                            elementToUpdate.style.top = `${lastTopValue}px`;
                            elementToUpdate.style.opacity = 1;
                            elementToUpdate.style.color = `white`;
                            console.log(elementToUpdate, "Style applied after 2 seconds!");



                            console.log("Checking intersection...");

                            let employee_id = checkYAxisMatch(elementToUpdate);
                            console.log(employee_id)
                            if (!employee_id) {
                                console.warn("No matching employee found, skipping API request.");
                                return;
                            }

                            let payload = {
                                airport_id: $("#select2-data-airport").val(),
                                department_id: $("#group_id").val(),
                                //airline_id: $("#airline").val(),
                                date: $(".dateFilter").val(),
                                employee_id: employee_id,
                                ...extractFlightData(elementToUpdate)
                            };

                            MOVED_CAN_CALL_API && $.ajax({
                                type: "POST",
                                url: '{{ route('admin.assignEmployeeDrag') }}',
                                data: payload,
                                success: function(response) {
                                    if (response.success) {
                                        console.log("done")
                                        var inputDate = $(".dateFilter").val();
                                        var airlines = jQuery('#airline').val();
                                        var airport = jQuery('#airport').val();
                                        customMethod(inputDate, airlines, airport);
                                        // toastr.success("Success",
                                        //     "Roster created successfully.", 'Success');
                                        renderFlasher(
                                            'success', // Type (success/error/warning/info)
                                            'Staff Watch', // Title
                                            'Roster created successfully.' // Message
                                        );
                                    }
                                },
                                error: function(error) {
                                    if (error.status === 300) {
                                        renderFlasher(
                                            'error', // Type (success/error/warning/info)
                                            'Staff Watch', // Title
                                            'Roster exceeding 10 hours. Assignment not allowed.' // Message
                                        );
                                    } else {
                                        // toastr.error("Error", "Service Doesnot Match ", 'Error');
                                        renderFlasher(
                                            'error', // Type (success/error/warning/info)
                                            'Staff Watch', // Title
                                            'Service Doesnot Match.' // Message
                                        );
                                    }
                                }
                            });

                        }
                    }, 1000);

                    activeElement = null;
                }
                isDragging = false;
            });

        }


        // function staffToggleClassOnScrollDirection({
        //     selector,
        //     className = 'active',
        //     threshold = 0,
        //     repeatClone = true
        // }) {
        //     const original = document.querySelector(selector);
        //     if (!original) {
        //         console.warn(`Element not found for selector: ${selector}`);
        //         return;
        //     }

        //     let lastScrollTop = window.scrollY || document.documentElement.scrollTop;
        //     let clone = null;
        //     let cloneInterval = null;

        //     const rect = original.getBoundingClientRect();
        //     const leftPos = rect.left + window.scrollX;
        //     const widthPos = rect.width;

        //     const createClone = () => {
        //         const newClone = original.cloneNode(true); // deep clone
        //         newClone.classList.add(className);
        //         newClone.classList.add('isclone');
        //         newClone.style.position = 'fixed';
        //         newClone.style.top = '0';
        //         newClone.style.left = `${leftPos}px`;
        //         newClone.style.width = `${widthPos}px`;
        //         newClone.style.zIndex = '100';
        //         newClone.style.color = 'red';
        //         newClone.style.overflow = 'hidden';
        //         newClone.style.pointerEvents = 'none';
        //         document.body.appendChild(newClone);
        //     };

        //     const removeAllClones = () => {
        //         document.querySelectorAll('.isclone').forEach(el => el.remove());
        //         clone = null;
        //     };

        //     window.addEventListener('scroll', () => {
        //         const currentScroll = window.scrollY || document.documentElement.scrollTop;

        //         if (currentScroll > lastScrollTop && currentScroll > threshold) {
        //             // Scrolling down - create a clone if it doesn't exist
        //             if (!clone) {
        //                 clone = original.cloneNode(true);
        //                 clone.classList.add(className);
        //                 clone.classList.add('isclone');
        //                 clone.style.position = 'fixed';
        //                 clone.style.top = '0';
        //                 clone.style.left = `${leftPos}px`;
        //                 clone.style.width = `${widthPos}px`;
        //                 clone.style.zIndex = '100';
        //                 clone.style.color = 'red';
        //                 clone.style.overflow = 'hidden';
        //                 clone.style.pointerEvents = 'none';
        //                 document.body.appendChild(clone);

        //                 // Start interval cloning if enabled
        //                 if (repeatClone && !cloneInterval) {
        //                     cloneInterval = setInterval(() => {
        //                         createClone();
        //                     }, 100);
        //                 }
        //             }
        //         } else if (currentScroll <= threshold) {
        //             // Scrolling up or back to threshold - remove all clones
        //             removeAllClones();

        //             if (cloneInterval) {
        //                 clearInterval(cloneInterval);
        //                 cloneInterval = null;
        //             }
        //         }

        //         lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        //     });
        // }
    </script>
@endpush
