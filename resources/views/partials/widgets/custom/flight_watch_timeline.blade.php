@push('styles')
<link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
{{-- <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}"> --}}
@endpush
<div class="flight_watch_container">
    <div id="form_and_time_container" class="mb-0">
        <div id="time_container" class="text-center">
            <span class="timeNow">Today: {{ date('D, d M y') }}</span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
            </h4>
        </div>

        <div class="row justify-content-end  rounded" style="border: 1px solid #3378b9;padding: 10px;margin-left: 0;margin-right: 0;align-items:center;">

            <div class="col-lg-2 col-xl-2 col-sm-12 px-0 d-flex justify-content-center">
                <div class="upperDateCol mt-1">
                    <form method="GET" action="{{ url()->current() }}" id="go_to_date_form" class="form-inline">
                        <div class="input-group input-group-sm upperDate">
                            <span class="input-group-text nextBtn">
                                <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                    {!! getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light') !!}
                                </button>
                            </span>

                            <input class="form-control w-90px w-lg-75px w-md-100px  ps-1 pe-0 border border-dark border-opacity-50 dateFilter" value="{{date('d-M-Y')}}" style="margin:0px;text-align: center;" type="text">

                            <span class="input-group-text rounded-end nextBtn">
                                <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                    {!! getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light') !!}
                                </button>
                            </span>
                            <button id="btn_go_to_date" class="btn submitBtn btn-sm mx-1 h-35px" type="submit"
                                value="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8 col-xl-8 col-sm-12 mt-md-2 displaynone">
                <div class="d-flex flex-row weeklyDates">
                    <div class="d-flex gap-4 justify-content-center flex-grow-1">
                        @foreach ($dates as $date)
                            <div class="p-2 text-center text-nowrap {{ now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date' : '' }}"
                                style="background-color: #C1DCFF;border-radius:5px; border:1px solid #3378b9;">
                                <a href="#" class="custom_date_selector" id="{{ $date }}">
                                    <p class="m-0 p-0 fw-bold">{{ $date }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-1 col-xl-1 px-0 my-2 col-sm-6">
                <div class="input-group">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder="" data-allow-clear="true" id="airline" multiple="multiple">
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}" data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                <span>{{ $airline->icao }}</span> | <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airline/Operator</label>
                </div>
            </div>
            <div class="col-lg-1 col-xl-1 pe-0 my-2 col-sm-6 ">
                <div class="input-group">
                    <select autocomplete="off" class="input rounded" data-close-on-select="false" data-placeholder="" data-allow-clear="true" id="airport" multiple="multiple">
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}" class="airport-option" data-icao="{{ $airport->icao_code ?? 'X' }}" data-iata="{{ $airport->iata_code ?? 'X' }}">
                                <span>{{ $airport->icao_code ?? 'X' }}</span> | <span>{{ $airport->iata_code ?? 'X' }}</span>
                            </option>
                        @endforeach
                    </select>
                    <label class="user-label">Airport</label>
                </div>
            </div>
        </div>

    </div>
    <div class="row align-items-center align-self-center">
        <div class="col d-flex justify-content-center align-items-center">
            <select id="timeline_range" name="timeline_range" class="form-control shadow-none w-115px px-2 py-1 border-0 border-top-0">
                <option value="12">12 Hours View</option>
                <option value="16">16 Hours View</option>
                <option value="24" selected>24 Hours View</option>
            </select>
        </div>
    </div>
    <div id="fleetwatch_message_block" style="clear: both"></div>
    <div id="timeline-container">
        <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%;"></div>
    </div>
    <div class="col-sm-12 d-flex justify-content-center">
        <span class="color_item flight_color w-125px available h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Scheduled</span>
        <span class="color_item flight_color w-125px edited h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Manual Update</span>
        <span class="color_item flight_color w-125px edited_by_email h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Auto Update</span>
        <span class="color_item flight_color w-125px created_by_email h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Auto Created</span>
        <span class="color_item flight_color w-125px manually_created h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Manually Created</span>
        <span class="color_item flight_color w-125px on_time h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">On Time</span>
        <span class="color_item flight_color w-125px delayed h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Delayed</span>
        <span class="color_item flight_color w-125px et_delayed h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ETD/ETA</span>
        <span class="color_item flight_color w-125px diversion h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Diverted</span>
        <span style="display: none;" class="my-2" id="loading-fleetwatch-form">
            <div class="d-flex align-items-center">
                {!! getSvgIcon('custom/loader.svg', 'svg-icon svg-icon-3hx svg-icon-primary') !!} Loading, please wait...
            </div>
        </span>
    </div>
    <div class="clearfix"></div>
    <hr class="my-3">
    @include('partials.widgets.custom.flight_watch_details')
</div>
@include('partials.modals.flight_details_popup')

<!-- Flight Info Modals Begin -->
    @include('partials.modals.flight_information_modals.add_operator')

    <!-- Add Flight Modal Begin -->
    <div class="modal fade" id="addFlightNoFIModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light addFlightNoFIContent">
            </div>
        </div>
    </div>
    <!-- Add Flight Modal End -->

    <!-- Add Aircraft Type Modal Begin -->
    <div class="modal fade" id="addAircraftTypeFIModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light addAircraftTypeFIContent">
                fdsfsf
            </div>
        </div>
    </div>
    <!-- Add Aircraft Type Modal End -->

<!-- Flight Info Modals Begin -->

@push('scripts')

    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script type="text/javascript">
        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        var flight_with_icao = null;

        $(function() {
            //Flight Information Begin
                $(document).on('click','#addAircraftTypeFI',function(){
                    var airline_id = $("#airline_id").val();
                    if (airline_id) {
                        jQuery(".addAircraftTypeFIContent").empty();
                        fetch("api/flight-watch/fi_add_aircraft_type_form", {
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                                "Content-Type": "application/json"
                            },
                            method: "POST",
                            body: JSON.stringify({ airline_id })
                        }).then(response => {
                            if (!response.ok) {
                                throw new Error("Network response was not ok " + response.statusText);
                            }
                            return response.text();
                        }).then(htmlContent => {
                            jQuery(".addAircraftTypeFIContent").html(htmlContent);
                            $('#addAircraftTypeFIModal').modal('show');
                            $('#addAircraftTypeFIForm [data-control="select2"]').select2({ dropdownParent: "#addAircraftTypeFIModal" });
                        }).catch(error => {
                            console.error("There has been a problem with your fetch operation:", error);
                        });
                    } else {
                        toastr.error("", 'Select airline first.', MESSAGE_ERROR);
                    }
                });

                $(document).on('submit', '#addAircraftTypeFIForm', function(e) {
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
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: form_fields,
                            success: function(data) {
                                if (data.status == false) {
                                    if (data.error_code == "error_exception") {
                                        // ShowNotification(data.message,'failed');
                                        toastr.error("", data.message, MESSAGE_ERROR);
                                    } else {
                                        $("#error_" + data.error_code).html(data.message);
                                    }
                                } else {
                                    $("#addAircraftTypeFIModal").modal('hide');
                                    $("#addAircraftTypeFIForm")[0].reset();
                                    // getAirlineAircraftType();
                                    toastr.success("", data.message, MESSAGE_SUCCESS);
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                    xhr
                                    .responseJSON.message : "Failed to add Flight No ";
                                toastr.error("Error", errorMessage, MESSAGE_ERROR);
                            }
                        });
                    }
                });

                $(document).on('click','#addoperator',function(){
                    $("#addoperatorModal").modal("show");
                });

                $(document).on('submit','#addoperatorFIForm',function(e){
                    e.preventDefault();
                    var fi_ao_airline_name = $("#fi_ao_airline_name").val()??"";
                    if(fi_ao_airline_name== ""){
                        toastr.error("", "Operator name is required.", MESSAGE_ERROR);
                        return;
                    }
                    var form_fields = $(this).serializeArray();
                    $.ajax({
                        url: "{{ route('add_airline') }}",
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            toastr.success("", "Airline Added!", "");
                            $("#addoperatorModal").modal("hide");
                        }
                    });
                });

                $(document).on('click','#addFlightNoFI',function(){
                    var airline_id = $("#airline_id").val();
                    if (airline_id) {
                        jQuery(".addFlightNoFIContent").empty();
                        fetch("api/flight-watch/fi_add_flight_no_form", {
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                                "Content-Type": "application/json"
                            },
                            method: "POST",
                            body: JSON.stringify({ airline_id })
                        }).then(response => {
                            if (!response.ok) {
                                throw new Error("Network response was not ok " + response.statusText);
                            }
                            return response.text();
                        }).then(htmlContent => {
                            jQuery(".addFlightNoFIContent").html(htmlContent);
                            $('#addFlightNoFIModal').modal('show');
                            $('#edit_add_flight_no_form [data-control="select2"]').select2({ dropdownParent: "#addFlightNoFIModal" });
                        }).catch(error => {
                            console.error("There has been a problem with your fetch operation:", error);
                        });

                        // $("#addFlightNo_airline_id").val(airline_id);
                    } else {
                        toastr.error("", 'Select airline first.', MESSAGE_ERROR);
                    }
                });

                $(document).on('submit', '#edit_add_flight_no_form', function(e) {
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
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: form_fields,
                            success: function(data) {
                                if (data.status == false) {
                                    if (data.error_code == "error_exception") {
                                        toastr.error("Error", data.message, MESSAGE_ERROR);
                                    } else {
                                        $("#error_" + data.error_code).html(data.message);
                                    }
                                } else {
                                    $("#addFlightNoFIModal").modal('hide');
                                    $("#edit_add_flight_no_form")[0].reset();
                                    // getAirlineFlights();
                                    toastr.success("", data.message, MESSAGE_SUCCESS);
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                    xhr.responseJSON.message : "Failed to add Flight No ";
                                toastr.error("Error", errorMessage, MESSAGE_ERROR);
                            }
                        });
                    }
                });


            //Flight Information End


            document.getElementById('timeline_range').value = timeline_range;
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            $('.datetimepicker').datetimepicker({
                format:'Y-m-d',
                timepicker:false
            });

            var utcMoment = moment.utc();

            $('.dateFilter').datetimepicker({
                format:'d-M-Y',
                timepicker:false
            });

            var inputDate = $(".dateFilter").val();

            // my_method(inputDate);

            $("#flight_message_csv").on("click", function() {$(".buttons-csv").trigger("click");});
            $("#flight_message_copy").on("click", function() {$(".buttons-copy").trigger("click");});
            $("#flight_message_excel").on("click", function() {$(".buttons-excel").trigger("click");});
            $("#flight_message_pdf").on("click", function() {$(".buttons-pdf").trigger("click");});
            $("#flight_departure_csv").on("click", function() {$(".buttons-csv").trigger("click");});
            $("#flight_departure_copy").on("click", function() {$(".buttons-copy").trigger("click");});
            $("#flight_departure_excel").on("click", function() {$(".buttons-excel").trigger("click");});
            $("#flight_departure_pdf").on("click", function() {$(".buttons-pdf").trigger("click");});

            $("#flight_arrival_csv").on("click", function() {$(".buttons-csv").trigger("click");});
            $("#flight_arrival_copy").on("click", function() {$(".buttons-copy").trigger("click");});
            $("#flight_arrival_excel").on("click", function() {$(".buttons-excel").trigger("click");});
            $("#flight_arrival_pdf").on("click", function() {$(".buttons-pdf").trigger("click");});

            $('#airline').select2({
                dropdownAutoWidth : true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption
            });

            $('#airport').select2({
                dropdownAutoWidth : true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportOption
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airline-option">' +
                    '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                    '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                    option.text.split('|')[2].trim() +
                    '</div>'
                );
                return $option;
            }

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-icao">' + option.element.dataset.icao + '</span> | ' +
                    '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span>' +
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

            jQuery('#airport').on('change', function() {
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
                var airports = jQuery(this).val();
                customMethod(inputDate, airlines, airports)
            });

            jQuery('#airport').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery(this).val();
                var airports = jQuery(this).val();
                customMethod(inputDate, airlines, airports)
            });

            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = $(".dateFilter").val();
                customMethod(inputDate)
                // my_method()
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                let selected_date = jQuery(this).attr('id');
                var currentDate = new Date(selected_date);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(formatedDate)
                // my_method()
            })

            $('#btn_next_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() + 1);
                formatedDate = formatDate(currentDate)

                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(formatedDate)
                // my_method()
            })

            $('#btn_prev_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() - 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(formatedDate)
                // my_method()

            });
        });

        function openModal(flightId) {
            jQuery(".popupHtmlContent").empty();
            fetch("api/flight-watch/ajax-get-popup", {
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    "Content-Type": "application/json"
                },
                method: "POST",
                body: JSON.stringify({ flightId })
            }).then(response => {
                if (!response.ok) {
                    throw new Error("Network response was not ok " + response.statusText);
                }
                return response.text();
            }).then(htmlContent => {
                jQuery(".popupHtmlContent").html(htmlContent);
                flightInfo(flightId);
            }).catch(error => {
                console.error("There has been a problem with your fetch operation:", error);
            });
        }

        function flightInfo(flightId) {
            jQuery('.flighInfoHtmlContent').empty()
            fetch("api/flight-watch/ajax-get-flight-info", {
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    "Content-Type": "application/json"
                },
                method: "POST",
                body: JSON.stringify({ flightId })
            }).then(response => {
                if (!response.ok) {
                    throw new Error("Network response was not ok " + response.statusText);
                }
                return response.text();
            }).then(htmlContent => {
                jQuery('#flightInformationTab-tab').trigger('click');
                jQuery(".flighInfoHtmlContent").html(htmlContent);
                jQuery('.flighInfoHtmlContent').show();
                jQuery('.flighInfoHtmlContent2').hide(); //create
                $('.flighInfoHtmlContent select[data-control="select2"]').select2();
                $(".flightInfo-date").flatpickr({dateFormat: "d M y"});
                $(".fi-mvt-date").flatpickr({enableTime: true, dateFormat: "d H:i"});
                initializeMultiSelect();
                initDateTimePicker();
                loadStaff(flightId);
            }).catch(error => {
                console.error("There has been a problem with your fetch operation:", error);
            });
            /*$.ajax({
                type: 'POST',
                url: 'api/flight-watch/ajax-get-flight-info',
                data: {flightId: flightId},
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(response) {
                    jQuery('#flightInformationTab-tab').trigger('click');
                    jQuery('.flighInfoHtmlContent').empty(); //update
                    jQuery('.flighInfoHtmlContent').html(response);
                    jQuery('.flighInfoHtmlContent').show();
                    jQuery('.flighInfoHtmlContent2').hide(); //create
                    $('.flighInfoHtmlContent select[data-control="select2"]').select2();
                    $(".flightInfo-date").flatpickr({dateFormat: "d M y"});
                    $(".fi-mvt-date").flatpickr({enableTime: true, dateFormat: "d H:i"});
                    initializeMultiSelect();
                    initDateTimePicker();
                },
                error: function() {
                    alert('An error occurred while fetching flight details.');
                },
            });*/
        }

        function loadStaff(flightId) {
            jQuery('.staffTabContent').empty()
            fetch("api/flight-watch/fi-load-staff", {
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    "Content-Type": "application/json"
                },
                method: "POST",
                body: JSON.stringify({ flightId })
            }).then(response => {
                if (!response.ok) {
                    throw new Error("Network response was not ok " + response.statusText);
                }
                return response.text();
            }).then(htmlContent => {
                jQuery(".staffTabContent").html(htmlContent);

                $('.flighInfoHtmlContent select[data-control="select2"]').select2();
                $(".flightInfo-date").flatpickr({dateFormat: "d M y"});
                $(".fi-mvt-date").flatpickr({enableTime: true, dateFormat: "d H:i"});
                initializeMultiSelect();
                initDateTimePicker();
                // loadStaff(flightId);
            }).catch(error => {
                console.error("There has been a problem with your fetch operation:", error);
            });
        }

        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format:'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
                    var formattedDate = moment(ct).format("DD H:mm");
                    if (formattedDate !== "Invalid date") {
                        $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                    }
                    $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                    $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                }
            });
        }

        function formatDate(currentDate) {
            var year = currentDate.getFullYear();
            var month = ('0' + (currentDate.getMonth() + 1)).slice(-2);
            var day = ('0' + currentDate.getDate()).slice(-2);
            return formattedDate = year + '-' + month + '-' + day;
        }

        function initializeMultiSelect()
        {
            $('.multiselect').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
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

        let intervalId;

        function startInterval() {
            // Clear any existing interval to avoid multiple intervals running
            if (intervalId) {
                clearInterval(intervalId);
            }

            // Start a new interval that calls the function every 2 minutes (120000 ms)
            intervalId = setInterval(() => {
                var selectedDate = $('.dateFilter').val();
                customMethod(selectedDate);
            }, 120000);  // 2 minutes interval
        }

        async function customMethod(date, airline = [], airport = []) {
            if(!intervalId){
                startInterval();
            }
            $('#flightMessages').find('tbody').empty();
            let start_date = date + " 00:00:00";
            let end_date = date + " 23:59:59";

            if(timeline_range === 12) {
                start_date = date + " 00:00:00";
                end_date = date + " 11:59:59";
            }else if(timeline_range === 16){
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
                url: baseUrl + "/api/flight-watch/ajax-get-range",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    airline: airline,
                    airport: airport
                }
            };
            loading.show();

            try {
                const data = await $.ajax(requestData);

                if (typeof data.success !== "undefined") {
                    var jsonData = data.jsonData,
                        flights = prepareDataForTimeline(jsonData, true);

                    if (flights.length) {
                        timeline.setData(flights);
                        timeline.redraw();
                    }
                } else {
                    toastr.error(data.text, "Error!", MESSAGE_DANGER, messageBlock);
                }

                jQuery('.flighInfoHtmlContent').empty();
                jQuery('.flighInfoHtmlContent2').show();
                $('.flighInfoHtmlContent2 select[data-control="select2"]').select2();

            } catch (error) {
                toastr.error("Request failed: " + error.statusText, "Error!", MESSAGE_DANGER, messageBlock);
            } finally {
                loading.hide();
                loadFlights();  // This is always called after request completes
            }

            /*
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {
                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData,
                        // flight_message = data.flight_messages,
                        // departure = data.flightTables.DEPARTURE,
                        // arrival = data.flightTables.ARRIVAL,
                        // all_flight = data.flightTables.ALL;

                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    // updateFlightTracker(data);
                    jQuery('.flighInfoHtmlContent').empty();
                    jQuery('.flighInfoHtmlContent2').show();
                    $('.flighInfoHtmlContent2 select[data-control="select2"]').select2();
                }
            });
            request.fail(function(jqXHR, textStatus) {
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(100).fadeOut(500);
            });*/
        }

        async function loadFlights() {
            try {
                var now = new Date();
                var timeObj = timeline.getVisibleChartRange();
                var start_visible_time = moment(timeObj.start).format("YYYY-MM-DD HH:mm:ss"),
                    end_visible_time = moment(timeObj.end).format("YYYY-MM-DD HH:mm:ss"),
                    start_visible_date = moment(timeObj.start),
                    end_visible_date = moment(timeObj.end),
                    todays_date = moment(now);
                // console.log(timeObj);
                // return;

                // if (start_visible_date.isAfter(todays_date, 'day') || end_visible_date.isBefore(todays_date, 'day')){
                //     return;
                // }

                var requestData = {
                    type: "GET",
                    dataType: "JSON",
                    url: baseUrl + "/api/flight-watch/ajax-get-flights",
                    data: {
                        // airport_id: airportIDs,
                        // airline_id: airlineIDs,
                        start_date: start_visible_time,
                        end_date:   end_visible_time,
                    }
                };

                const data = await $.ajax(requestData);

                if (typeof data.success !== "undefined") {


                    var flightTables = data.flightTables;

                    var table_1 = $('#departure_all').DataTable();
                    table_1.destroy();
                    var table_1 = $('#departure_all').DataTable({
                        "data": flightTables["DEPARTURE"],
                        "bPaginate": false,
                        fixedHeader: true,
                        scrollX: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ],
                        columns: [{
                                "data": null,
                                "title": "Airline",
                                className: "p-2 text-center",
                                "render": function(data) {
                                    var url = "/storage/airline_img/" + data.logo;
                                    return "<img class='w-65px mh-21px' src='" +
                                        url + "' alt='Airline Logo'/>";
                                }
                            },
                            {
                                "data": "fltflt_no",
                                "title": "Flt No",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-flt-no'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "notes",
                                "title": "Notes",
                                className: "",
                                /*"render": function(data) {
                                    return "<div class='td-flt-no'>saaaffd</div>"
                                }*/
                            },
                            {
                                "data": "ac_registration",
                                "title": "A/C REG (TYPE)",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-ac_registration'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "adep",
                                "title": "ADEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-adep'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STD",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if (data.std.day_time != '--') {
                                        return "<div class='td-STD'>"+data.std.day_time+"</div>"
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                "data": null,
                                "title": "DEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_atd == 1){
                                        return data.dep_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  "<div class='td-dep_time'>"+data.dep_time+"</div>"
                                    }
                                }
                            },
                            {
                                "data": "flight_delays",
                                "title": "DL CODE",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    return  "<div class='td-flight_delays'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "delayTime",
                                "title": "TIME",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-delayTime'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "gate",
                                "title": "GATE",
                                className: "",
                                "render": function(data) {
                                    if (data) {
                                        return  "<div class='td-gate'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },
                            {
                                "data": "pos",
                                "title": "POS",
                                className: "p-2"
                            },
                            {
                                "data": "pax_string",
                                "title": "PAX",
                                className: " text-nowrap ",
                                "render": function(data) {
                                    return  "<div class='td-pax_string'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "pax_total",
                                "title": "TOTAL",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    if (data != 0) {
                                        return  "<div class='td-pax_total'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },

                            {
                                "data": "ades",
                                "title": "ADES",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-ades'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STA",
                                className: "text-nowrap p-2 text-center",
                                "render": function(data) {
                                    if (data.sta.day_time != '--') {
                                        return data.sta.day_time;
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                "data": null,
                                "title": "ARR",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_ata == 1){
                                        return data.arr_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  data.arr_time;
                                    }
                                }
                            },
                            {
                                "data": "flt_info",
                                "title": "FLT INFO",
                                className: "text-nowrap p-2 text-start",
                                "render": function(data) {
                                    return data;
                                }
                            },
                        ]
                    });

                    $('#mySearchButtonDeparture').on('keyup', function() {
                        table_1.search($('#mySearchButtonDeparture').val()).draw();
                    });

                    var table_2 = $('#arrival_all').DataTable();
                    table_2.destroy();
                    var table_2 = $('#arrival_all').DataTable({
                        "data": flightTables["ARRIVAL"],
                        "bPaginate": false,
                        fixedHeader: true,
                        scrollX: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ],
                        columns: [{
                                "data": null,
                                "title": "Airline",
                                className: "p-2 text-center",
                                "render": function(data) {
                                    var url = "/storage/airline_img/" + data.logo;
                                    return "<img class='w-65px mh-21px' src='" +
                                        url + "' alt='Airline Logo'/>";
                                }
                            },
                            {
                                "data": "fltflt_no",
                                "title": "Flt No",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-flt-no'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "notes",
                                "title": "Notes",
                                className: "",
                                /*"render": function(data) {
                                    return "<div class='td-flt-no'>saaaffd</div>"
                                }*/
                            },
                            {
                                "data": "ac_registration",
                                "title": "A/C REG (TYPE)",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-ac_registration'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "adep",
                                "title": "ADEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-adep'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STD",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if (data.std.day_time != '--') {
                                        return "<div class='td-STD'>"+data.std.day_time+"</div>"
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                "data": null,
                                "title": "DEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_atd == 1){
                                        return data.dep_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  "<div class='td-dep_time'>"+data.dep_time+"</div>"
                                    }
                                }
                            },
                            {
                                "data": "flight_delays",
                                "title": "DL CODE",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    return  "<div class='td-flight_delays'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "delayTime",
                                "title": "TIME",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-delayTime'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "gate",
                                "title": "GATE",
                                className: "",
                                "render": function(data) {
                                    if (data) {
                                        return  "<div class='td-gate'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },
                            {
                                "data": "pos",
                                "title": "POS",
                                className: "p-2"
                            },
                            {
                                "data": "pax_string",
                                "title": "PAX",
                                className: " text-nowrap ",
                                "render": function(data) {
                                    return  "<div class='td-pax_string'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "pax_total",
                                "title": "TOTAL",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    if (data != 0) {
                                        return  "<div class='td-pax_total'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },

                            {
                                "data": "ades",
                                "title": "ADES",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-ades'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STA",
                                className: "text-nowrap p-2 text-center",
                                "render": function(data) {
                                    if (data.sta.day_time != '--') {
                                        return data.sta.day_time;
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                "data": null,
                                "title": "ARR",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_ata == 1){
                                        return data.arr_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  data.arr_time;
                                    }
                                }
                            },
                            {
                                "data": "flt_info",
                                "title": "FLT INFO",
                                className: "text-nowrap p-2 text-start",
                                "render": function(data) {
                                    return data;
                                }
                            },
                        ]
                    });
                    $('#mySearchButtonArrival').on('keyup', function() {
                        table_2.search($('#mySearchButtonArrival').val()).draw();
                    });

                    var table_3 = $('#all_flights1').DataTable();
                    table_3.destroy();

                    var table_3 = $('#all_flights1').DataTable({
                        "data": flightTables["ALL"],
                        "bPaginate": false,
                        fixedHeader: true,
                        scrollX: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ],
                        columns: [{
                                "data": null,
                                "title": "Airline",
                                className: "p-2 text-center",
                                "render": function(data) {
                                    var url = "/storage/airline_img/" + data.logo;
                                    return "<img class='w-65px mh-21px' src='" +
                                        url + "' alt='Airline Logo'/>";
                                }
                            },
                            {
                                "data": "fltflt_no",
                                "title": "Flt No",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-flt-no'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "notes",
                                "title": "Notes",
                                className: "",
                                /*"render": function(data) {
                                    return "<div class='td-flt-no'>saaaffd</div>"
                                }*/
                            },
                            {
                                "data": "ac_registration",
                                "title": "A/C REG (TYPE)",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-ac_registration'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "adep",
                                "title": "ADEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    return "<div class='td-adep'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STD",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if (data.std.day_time != '--') {
                                        return "<div class='td-STD'>"+data.std.day_time+"</div>"
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                "data": null,
                                "title": "DEP",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_atd == 1){
                                        return data.dep_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  "<div class='td-dep_time'>"+data.dep_time+"</div>"
                                    }
                                }
                            },
                            {
                                "data": "flight_delays",
                                "title": "DL CODE",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    return  "<div class='td-flight_delays'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "delayTime",
                                "title": "TIME",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-delayTime'>"+data+"</div>"
                                }
                            },
                            {
                                "data": "gate",
                                "title": "GATE",
                                className: "",
                                "render": function(data) {
                                    if (data) {
                                        return  "<div class='td-gate'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },
                            {
                                "data": "pos",
                                "title": "POS",
                                className: "p-2"
                            },
                            {
                                "data": "pax_string",
                                "title": "PAX",
                                className: " text-nowrap ",
                                "render": function(data) {
                                    return  "<div class='td-pax_string'>"+data+"</div>"
                                }
                            },

                            {
                                "data": "pax_total",
                                "title": "TOTAL",
                                className: "text-nowrap ",
                                "render": function(data, type, row) {
                                    if (data != 0) {
                                        return  "<div class='td-pax_total'>"+data+"</div>"
                                    } else {
                                        return "";
                                    }
                                }
                            },

                            {
                                "data": "ades",
                                "title": "ADES",
                                className: "",
                                "render": function(data, type, row) {
                                    return  "<div class='td-ades'>"+data+"</div>"
                                }
                            },
                            {
                                "data": null,
                                "title": "STA",
                                className: "text-nowrap p-2 text-center",
                                "render": function(data) {
                                    if (data.sta.day_time != '--') {
                                        return data.sta.day_time;
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            
                            {
                                "data": null,
                                "title": "ARR",
                                className: "text-nowrap ",
                                "render": function(data) {
                                    if(data.update_ata == 1){
                                        return data.arr_time+" <div class='spinner-grow text-primary' style='color:blue!important;width:8px!important;height:8px!important' role='status'><span class='visually-hidden'>Loading...</span></div>";
                                    } else {
                                        return  data.arr_time;
                                    }
                                }
                            },
                            {
                                "data": "flt_info",
                                "title": "FLT INFO",
                                className: "text-nowrap p-2 text-start",
                                "render": function(data) {
                                    return data;
                                }
                            },
                        ]
                    });
                    $('#mySearchButtonAllFlights').on('keyup', function() {
                        table_3.search($('#mySearchButtonAllFlights').val()).draw();
                    });
                } else {
                    toastr.error(data.text, "Error!", MESSAGE_DANGER, messageBlock);
                }


            } catch (error) {
                toastr.error("Request failed: " + error.statusText, "Error!", MESSAGE_DANGER, messageBlock);
            } finally {
                my_method()
                // loadFlights(requestData.data.start_date,requestData.data.end_date);  // This is always called after request completes
            }
        }

        function my_method() {
            var now = new Date();
            var timeObj = timeline.getVisibleChartRange();
            var start_visible_time = moment(timeObj.start).format("YYYY-MM-DD HH:mm:ss"),
                end_visible_time = moment(timeObj.end).format("YYYY-MM-DD HH:mm:ss"),
                start_visible_date = moment(timeObj.start),
                end_visible_date = moment(timeObj.end),
                todays_date = moment(now);

            // var date = $(".dateFilter").val();

            // let start_date = date + " 00:00:00";
            // let end_date = date + " 23:59:59";

            // if(timeline_range === 12) {
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 11:59:59";
            // }else if(timeline_range === 16){
            //     start_date = date + " 00:00:00";
            //     end_date = date + " 15:59:59";
            // }

            // let formattedStartDate = formatDateString(start_date);
            // let formattedEndDate = formatDateString(end_date);
            var request;
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/flight-watch/get-flight-messages",
                data: {
                    start_date: start_visible_time,
                    end_date: end_visible_time
                }
            };

            request = $.ajax(requestData);

            request.done(function(responseData) {
                if ($.fn.DataTable.isDataTable('#flightMessages')) {
                    $('#flightMessages').DataTable().destroy();
                }
                var baseUrl = "{{ asset('') }}";

                // console.log("data is",responseData);
                var table = $('#flightMessages').DataTable({
                    columnDefs: [{
                        "defaultContent": "-",
                        "targets": "_all"
                    }],
                    "data": responseData,
                    fixedHeader: true,
                    scrollX: true,
                    "bPaginate": false,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    columns: [

                        {
                            "data": null,
                            "title": "Airline",
                            className: "p-2 text-center",
                            "render": function(data) {
                                var url = baseUrl + "storage/airline_img/" + data.logo;
                                return "<img class='ops-airline-logo w-60px mt-n1' src='" + url +
                                    "' alt='Airline Logo'/>";
                            }
                        },
                        {
                            "data": "fltflt_no",
                            "title": "Flt No",
                            className: "text-start text-nowrap p-2"
                        },
                        {
                            "data": "adep",
                            "title": "ADEP",
                            className: "p-2"
                        },
                        {
                            "data": null,
                            "title": "DEP Time",
                            className: "text-start text-nowrap p-2",
                            "render": function(data) {
                                if (data.atd.time != '--') {
                                    return 'ATD  ' + data.atd.time;
                                } else if (data.etd.time != '--') {
                                    return 'ETD  ' + data.etd.time;
                                } else if (data.ptd.time != '--') {
                                    return 'PTD  ' + data.ptd.time;
                                }
                            }
                        },
                        {
                            "data": "ades",
                            "title": "ADES",
                            className: "p-2"
                        },
                        {
                            "data": null,
                            "title": "ARR Time",
                            className: "text-start text-nowrap p-2",
                            "render": function(data) {
                                if (data.ata.time != '--') {
                                    return 'ATA  ' + data.ata.time;
                                } else if (data.eta.time != '--') {
                                    return 'ETA  '+ data.eta.time;
                                } else if (data.pta.time != '--') {
                                    return 'PTA  ' + data.pta.time;
                                }
                            }
                        },
                        {
                            "data": "message_type_count",
                            "title": "Messages",
                            className: "p-2 w-50 text-start text-nowrap",
                            "render": function(data) {
                                if (Array.isArray(data)) {
                                    var messageTypes = data.map(function(item) {
                                        if (item.message_type == 'MVT' && item.is_arrival ==
                                            0) {
                                            return " <span class='py-2 label bg-color-green'>MVT D <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'MVT' && item
                                            .is_arrival == 1) {
                                            return " <span class='py-2 label bg-color-blue'>MVT A <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'PSM') {
                                            return " <span class='py-2 label bg-color-yellow'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'PSM') {
                                            return " <span class='py-2 label bg-color-yellow'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'PTM') {
                                            return " <span class='py-2 label bg-color-pink'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'TPM') {
                                            return " <span class='py-2 label bg-color-grayDark'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else if (item.message_type == 'LDM') {
                                            return " <span class='py-2 label bg-color-red'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        } else {
                                            return " <span class='py-2 label bg-color-purple'>" +
                                                item.message_type +
                                                " <span class='badge badge-primary rounded-pill'>" +
                                                item.count + "</span></span>";
                                        }
                                    }).join('  '); // Join message types with commas
                                    return messageTypes;
                                } else {
                                    return "no data available"; // Return the data as is if it's not an array
                                }
                            }
                        },
                    ]
                });
                $('#mySearchButtonMessages').on('keyup', function() {
                    table.search($('#mySearchButtonMessages').val()).draw();
                });
            });
            request.fail(function(jqXHR, textStatus) {
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }

        function _date_format(dateString) {
            const date  = new Date(dateString);
            const year  = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day   = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        $(function() {
            $('#timeline_range').on('change', function () {
                var timelineRangeValueNew = parseInt($(this).val());
                timeline_range = timelineRangeValueNew;
                document.cookie = "timelineRange=" + timelineRangeValueNew + ";path=/";

                let start_date  = _date_format(timeline.start);
                let end_date    = _date_format(timeline.end);
                if(timelineRangeValueNew === 12) {
                    timeline.setScale(3,30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 11:59:59";
                }else if(timelineRangeValueNew === 16){
                    timeline.setScale(3,30);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 15:59:59";
                }else if(timelineRangeValueNew === 24){
                    timeline.setScale(4,1);
                    start_date = start_date + " 00:00:00";
                    end_date = end_date + " 23:59:59";
                }

                timeline.setVisibleChartRange(formatDateString(start_date), formatDateString(end_date));
                timeline.redraw();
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
                            toastr.success("Success", "Manual  Entry Added !", MESSAGE_SUCCESS);
                            var startDate = timeline.start;
                            var day = startDate.getDate();
                            var month = startDate.toLocaleString('default', {
                                month: 'short'
                            });
                            var year = startDate.getFullYear().toString().substr(-2);
                            var selected_date = day + ' ' + month + ' ' + year;
                            customMethod(selected_date)
                            my_method(selected_date)
                        }
                    });
                } else {
                    toastr.error("Error!", "Please provide Message!", MESSAGE_ERROR);
                }
                $(this).removeAttr('disabled');
                $(this).html('Submit');
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Function to copy time
            function copyTime(sourceClass, targetClass, _this) {
                var sourceElement = _this.closest('.sla-info').querySelector(`#${sourceClass}`);
                var targetElement = _this.closest('.sla-info').querySelector(`#${targetClass}`);
                if (sourceElement && targetElement) {
                    var sourceValue = sourceElement.value;
                    if (sourceValue) {
                        targetElement.value = sourceValue;
                        console.log(`${targetClass} value set to: ${sourceValue}`);
                    } else {
                        console.log(`${sourceClass} is empty, nothing to copy`);
                    }
                } else {
                    console.log(`Source or target element not found`);
                }
            }

            // Event delegation for cloning and newly added elements
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('copy_sla_start_time')) {
                    // Copy SLA Start Time to PLN Start Time
                    copyTime('start_time_sla', 'start_time_pln', e.target);
                }

                if (e.target.classList.contains('copy_sla_release_time')) {
                    // Copy SLA Release Time to PLN Release Time
                    copyTime('release_time_sla', 'release_time_pln', e.target);
                }

                if (e.target.classList.contains('copy_act_start_time')) {
                    // Copy PLN Start Time to ACT Start Time
                    copyTime('start_time_pln', 'start_time_act', e.target);
                }

                if (e.target.classList.contains('copy_act_release_time')) {
                    // Copy PLN Release Time to ACT Release Time
                    copyTime('release_time_pln', 'release_time_act', e.target);
                }
            });
        });
        $(document).ready(function() {
            // Initially hide the delete icon (for the original template row)
            $('.sla-info-template').find('.iconMinus').hide();

            // Clone functionality
            $(document).on('click', '.clonestaff', function(e) {
                e.preventDefault(); // Prevent default action of the button
                console.log('Clone button clicked');

                // Find the closest sla-info-template (the template to clone)
                var template = $(this).closest('.sla-info-template');

                if (template.length) {
                    // Clone the template row
                    var clonedRow = template.clone().removeAttr('id'); // Remove ID to avoid duplication

                    // Reset values in cloned inputs if needed
                    clonedRow.find('input, select').each(function() {
                        var inputId = $(this).attr('id');

                        // Reset the values for specific input fields
                        if (inputId === 'release_time_act' || inputId === 'release_time_pln' ||
                            inputId === 'start_time_act' || inputId === 'start_time_pln') {
                            $(this).val(''); // Clear the value of these specific inputs
                        }
                    });

                    // Show the delete icon in the cloned row only
                    clonedRow.find('.iconMinus').show();

                    // Append the cloned row to the main container (outside the original template)
                    $(this).closest('.sla-info-template').append(clonedRow);
                    console.log('Appended cloned row to container');

                    // Re-initialize any date/time picker or other dynamic UI components
                    initDateTimePicker(); // Make sure this function is properly defined elsewhere
                } else {
                    console.log('Template row not found');
                }
            });
        });

            // Remove cloned template row
        $(document).on('click', '.iconMinus', function() {
            // Find the nearest parent container to remove (e.g., the `.sla-info-template`)
            var templateToRemove = $(this).closest('.sla-info-template');

            if (templateToRemove.length) {
                templateToRemove.remove(); // Remove the element
                console.log('Template removed:', templateToRemove);
            } else {
                console.log('Template not found.');
            }
        });

        $(document).ready(function() {
            $('.multiselect').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });

        });

        $(document).ready(function() {
            $(document).on('click', '#update_data_save', function(e) {
                e.preventDefault();
                $('#loader').show();
                // Gather the necessary data
                let selectedEmployeeData = [];

                // Loop through each select box to get selected employee IDs
                $('select[name^="service_"]').each(function() {
                    selectedEmployeeData.push({
                        service_id: $(this).attr('name').match(/\d+/)[
                        0], // Extract the service ID from the name attribute
                        employee_id: $(this).val() // Get the selected employee
                    });
                });

                // Get start times by looping through inputs with the same name (arrays)
                let startSlaTimes = $('input[name="start_time_sla[]"]').map(function() {
                    return $(this).val();
                }).get();

                let startPlannedTimes = $('input[name="start_time_pln[]"]').map(function() {
                    return $(this).val();
                }).get();

                let startActualTimes = $('input[name="start_time_act[]"]').map(function() {
                    return $(this).val();
                }).get();

                // Get release times
                let releaseSlaDates = $('input[name="release_time_sla[]"]').map(function() {
                    return $(this).val();
                }).get();

                let releasePlannedTimes = $('input[name="release_time_pln[]"]').map(function() {
                    return $(this).val();
                }).get();

                let releaseActualTimes = $('input[name="release_time_act[]"]').map(function() {
                    return $(this).val();
                }).get();

                var flightId = $('#flight_id').val() ?? '';
                var airlineId = $('#airline_id').val() ?? '';

                // Perform the AJAX request
                $.ajax({
                    url: '/api/flight-watch/update_flight_staff_list',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        employee_data: JSON.stringify(selectedEmployeeData),
                        'start_sla_date[]': startSlaTimes,
                        'start_planned_time[]': startPlannedTimes,
                        'start_actual_time[]': startActualTimes,
                        'release_sla_date[]': releaseSlaDates,
                        'release_planned_time[]': releasePlannedTimes,
                        'release_actual_time[]': releaseActualTimes,
                        flightId: flightId,
                        airlineId: airlineId

                    },
                    traditional: true, // Send arrays properly
                    success: function(response) {
                        $('#loader').hide();
                        //alert('Data saved successfully!');
                        // setTimeout(function() {
                        //     location.reload(); // Refresh the page
                        // }, 3000);
                    },
                    error: function(response) {
                        console.error('Error:', response); // Log the error response
                        $('#loader').hide();
                        // alert('An error occurred while saving the data.');
                    }
                });
            });

        });
    </script>
@endpush
