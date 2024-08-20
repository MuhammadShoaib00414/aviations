<div class="flight_watch_container">
    <div id="form_and_time_container">
        <div id="time_container" class="text-center">
            <span class="timeNow">Today: <?php echo e(date('D, d M y')); ?></span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" id="timeNow" style="color: #ff0400"></span>
            </h4>
        </div>
        <div class="row align-items-center align-self-center">
            <div class="col">
                <select id="timeline_range" name="timeline_range" class="form-control form-control-sm w-150px text-center">
                    <option value="12">12 Hours</option>
                    <option value="16">16 Hours</option>
                    <option value="24" selected>24 Hours</option>
                </select>
            </div>
        </div>
        <div class="row justify-content-end my-3 rounded" style="border: 1px solid #3378b9;padding: 10px;margin-left: 0;margin-right: 0;align-items:center;">

            <div class="col-lg-2 col-xl-2 col-sm-12 px-0 d-flex justify-content-center">
                <div class="upperDateCol mt-1">
                    <form method="GET" action="<?php echo e(url()->current()); ?>" id="go_to_date_form" class="form-inline">
                        <div class="input-group input-group-sm upperDate">
                            <span class="input-group-text nextBtn">
                                <button id="btn_prev_date" class="btn fw-bold p-0" type="button">
                                    <?php echo getSvgIcon('duotune/arrows/arr022.svg', 'svg-icon svg-icon-light'); ?>

                                </button>
                            </span>

                            <input class="form-control w-90px w-lg-75px w-md-100px  ps-1 pe-0 border border-dark border-opacity-50 dateFilter" value="<?php echo e(date('d-M-Y')); ?>" style="margin:0px;text-align: center;" type="text">

                            <span class="input-group-text rounded-end nextBtn">
                                <button id="btn_next_date" class="btn fw-bold p-0" type="button">
                                    <?php echo getSvgIcon('duotune/arrows/arr023.svg', 'svg-icon svg-icon-light'); ?>

                                </button>
                            </span>
                            <button id="btn_go_to_date" class="btn submitBtn btn-sm mx-1" type="submit"
                                value="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-8 col-xl-8 col-sm-12 mt-md-2 displaynone">
                <div class="d-flex flex-row weeklyDates">
                    <div class="d-flex gap-4 justify-content-center flex-grow-1">
                        <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-2 text-center text-nowrap <?php echo e(now()->format('d M y') === \Carbon\Carbon::parse($date)->format('d M y') ? 'current-date' : ''); ?>"
                                style="background-color: #C1DCFF;border-radius:5px; border:1px solid #3378b9;">
                                <a href="#" class="custom_date_selector" id="<?php echo e($date); ?>">
                                    <p class="m-0 p-0 fw-bold"><?php echo e($date); ?></p>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <div class=" col-lg-1 col-xl-1 px-0 my-2 col-sm-6 ">
                <label for="airport" class="form-label d-none">Airports</label>
                <select class="form-select" data-control="select2" data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true" id="airport" multiple="multiple">
                    <?php $__currentLoopData = $airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($airport->id); ?>"> <?php echo e($airport->icao_code ?? 'X'); ?> | <?php echo e($airport->iata_code ?? 'X'); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class=" col-lg-1 col-xl-1 pe-0 my-2 col-sm-6">
                <label for="airline" class="form-label d-none">Airlines</label>
                <select class="form-select" data-control="select2" data-close-on-select="false"
                    data-placeholder="Select Airline" data-allow-clear="true" id="airline" multiple="multiple">
                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $name = $airline->name;
                            if (strlen($name) > 2) {
                                $name = substr($name, 0, 3) . '...';
                            }
                        ?>
                        <option value="<?php echo e($airline->id); ?>"><?php echo e($airline->icao); ?> |
                            <?php echo e(empty($airline->iata) ? ' ' : $airline->iata); ?> |<br> <span class="airline-name"><?php echo e($name); ?></span>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

    </div>
    <div id="fleetwatch_message_block" style="clear: both"></div>
    <div id="timeline-container">
        <div id="mytimeline" class="position-relative" style="min-height: 50px; width: 100%;"></div>
    </div>
    <div class="col-sm-12 d-flex justify-content-center">
        <span class="color_item flight_color w-125px available h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Scheduled</span>
        <span class="color_item flight_color w-125px on_time h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">On Time</span>
        <span class="color_item flight_color w-125px delayed h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Delayed</span>
        <span class="color_item flight_color w-125px et_delayed h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">ETD/ETA</span>
        <span class="color_item flight_color w-125px diversion h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Diversion</span>
        <span class="color_item flight_color w-125px created_by_email h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Auto Created</span>
        <span class="color_item flight_color w-125px edited_by_email h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Auto Edited</span>
        <span class="color_item flight_color w-125px edited h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Schedule Update</span>
        <span class="color_item flight_color w-125px manually_created h-25px text-center text-white fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Manually Created</span>
        <span style="display: none;" class="my-2" id="loading-fleetwatch-form">
            <div class="d-flex align-items-center">
                <?php echo getSvgIcon('custom/loader.svg', 'svg-icon svg-icon-3hx svg-icon-primary'); ?> Loading, please wait...
            </div>
        </span>
    </div>
    <div class="clearfix"></div>
    <hr class="my-3">
    <?php echo $__env->make('partials.widgets.custom.flight_watch_details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php echo $__env->make('partials.modals.flight_details_popup', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startPush('scripts'); ?>
    <script type="text/javascript">
        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        var flight_with_icao = null;

        $(function() {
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
                customMethod(inputDate, airlines)
            });

            jQuery('#airport').on('change', function() {
                var inputDate = $(".dateFilter").val();
                var airports = jQuery(this).val();
                customMethod(inputDate, [], airports)
            });

            jQuery('#go_to_date_form').on('submit', function(e) {
                e.preventDefault();
                var inputDate = $(".dateFilter").val();
                customMethod(inputDate)
                my_method(inputDate)
            });

            jQuery('.custom_date_selector').on('click', function(e) {
                e.preventDefault();
                let selected_date = jQuery(this).attr('id');
                var currentDate = new Date(selected_date);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(selected_date)
                my_method(selected_date)
            })

            $('#btn_next_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() + 1);
                formatedDate = formatDate(currentDate)

                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(formatedDate)
                my_method(formatedDate)
            })

            $('#btn_prev_date').on('click', function() {
                var currentDate = new Date($('.dateFilter').val());
                currentDate.setDate(currentDate.getDate() - 1);
                formatedDate = formatDate(currentDate)
                $('.dateFilter').val(moment(formatedDate).format("DD-MMM-YYYY"));
                customMethod(formatedDate)
                my_method(formatedDate)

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
            $.ajax({
                type: 'POST',
                url: 'api/flight-watch/ajax-get-flight-info',
                data: {flightId: flightId},
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(response) {
                    jQuery('#flightInformationTab-tab').trigger('click');
                    jQuery('.flighInfoHtmlContent').html(""); //update
                    jQuery('.flighInfoHtmlContent').html(response);
                    jQuery('.flighInfoHtmlContent').show();
                    jQuery('.flighInfoHtmlContent2').hide(); //create
                    $('.flighInfoHtmlContent select[data-control="select2"]').select2();
                    $(".flightInfo-date").flatpickr({dateFormat: "d M y"});
                    $(".fi-mvt-date").flatpickr({enableTime: true, dateFormat: "d H:i"});
                },
                error: function() {
                    alert('An error occurred while fetching flight details.');
                },
            });
        }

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

        function customMethod(date, airline = [], airport = []) {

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
            request = $.ajax(requestData);
            request.done(function(data) {
                if (typeof data.success !== "undefined") {

                    var flights = [],
                        flightItem, maintenanceItem, flt, jsonData = data.jsonData,
                        flight_message = data.flight_messages,
                        flight_message = data.flight_messages,
                        departure = data.flightTables.DEPARTURE,
                        arrival = data.flightTables.ARRIVAL,
                        all_flight = data.flightTables.ALL;

                    flights = prepareDataForTimeline(jsonData, true);
                    timeline.setData(flights);
                    timeline.redraw();
                    updateFlightTracker(data);

                    // var table_1 = $('#departure_all').DataTable();
                    // table_1.destroy();
                    // var baseUrl = "<?php echo e(asset('')); ?>";
                    // var table_1 = $('#departure_all').DataTable({
                    //     "data": departure,
                    //     "bPaginate": false,
                    //     dom: 'Bfrtip',
                    //     buttons: [
                    //         'copy', 'csv', 'excel', 'pdf', 'print'
                    //     ],
                    //     columns: [{
                    //             "data": null,
                    //             "title": "Airline",
                    //             className: "p-2 text-center",
                    //             "render": function(data) {
                    //                 var url = baseUrl + "storage/airline_img/" + data.logo;
                    //                 return "<img class='ops-airline-logo w-60px mt-n1' src='" +
                    //                     url +
                    //                     "' alt='Airline Logo'/>";
                    //             }
                    //         },
                    //         {
                    //             "data": "fltflt_no",
                    //             "title": "Flt No",
                    //             className: "text-nowrap p-2 text-start"
                    //         },
                    //         {
                    //             "data": "notes",
                    //             "title": "Notes",
                    //             className: "p-2"
                    //         },
                    //         {
                    //             "data": "ac_registration",
                    //             "title": "A/C REG (TYPE)",
                    //             className: "text-nowrap p-2 text-start"
                    //         },
                    //         {
                    //             "data": "adep",
                    //             "title": "ADEP",
                    //             className: "p-2"
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STD",
                    //             className: "p-2",
                    //             "render": function(data) {
                    //                 if (data.std.time != '--') {
                    //                     return ' <span class="py-1 label bg-color-green">STD</span>' +
                    //                         data.std.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "DEP",
                    //             className: "p-2",
                    //             "render": function(data) {
                    //                 if (data.atd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATD</span>' +
                    //                         data.atd.time;
                    //                 } else if (data.etd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETD</span>' +
                    //                         data.etd.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": "abn.time",
                    //             "title": "ABN",
                    //             className: "p-2"
                    //         },
                    //         {
                    //             "data": "pos",
                    //             "title": "POS",
                    //             className: "p-2"
                    //         },
                    //         {
                    //             "data": "null",
                    //             "title": "GATE",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ckin",
                    //             "title": "CKIN",
                    //             className: "p-2"
                    //         },
                    //         {
                    //             "data": "pax_f",
                    //             "title": "F",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_c",
                    //             "title": "C",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_w",
                    //             "title": "W",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_y",
                    //             "title": "Y",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_inf",
                    //             "title": "INF",
                    //             className: "p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ades",
                    //             "title": "ADES",
                    //             className: "p-2",
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STA",
                    //             className: "p-2",
                    //             "render": function(data) {
                    //                 if (data.sta.time != '--') {
                    //                     return ' <span class="py-1 label bg-color-green">STA</span>' +
                    //                         data.sta.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "ARR",
                    //             className: "p-2",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATA</span>' +
                    //                         data.ata.time;
                    //                     // return data.ata.time;
                    //                 } else if (data.eta.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETA</span>' +
                    //                         data.eta.time;
                    //                     // return data.eta.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "FLT INFO",
                    //             className: "text-nowrap p-2 text-start",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return 'Landed ' + data.ata.time;
                    //                 } else {
                    //                     return 'Not Landed ';
                    //                 }
                    //             }
                    //         },
                    //     ]
                    // });

                    // $('#mySearchButtonDeparture').on('keyup', function() {
                    //     table_1.search($('#mySearchButtonDeparture').val()).draw();
                    // });

                    // var table_2 = $('#arrival_all').DataTable();
                    // table_2.destroy();
                    // var table_2 = $('#arrival_all').DataTable({
                    //     "data": arrival,
                    //     "bPaginate": false,
                    //     dom: 'Bfrtip',
                    //     buttons: [
                    //         'copy', 'csv', 'excel', 'pdf', 'print'
                    //     ],
                    //     columns: [{
                    //             "data": null,
                    //             "title": "Airline",
                    //             className: " p-2 text-center",
                    //             "render": function(data) {
                    //                 var url = baseUrl + "storage/airline_img/" + data.logo;
                    //                 return "<img class='ops-airline-logo w-60px mt-n1' src='" +
                    //                     url +
                    //                     "' alt='Airline Logo'/>";
                    //             }
                    //         },
                    //         {
                    //             "data": "fltflt_no",
                    //             "title": "Flt No",
                    //             className: " text-nowrap p-2 text-start"
                    //         },
                    //         {
                    //             "data": "notes",
                    //             "title": "Notes",
                    //             className: " p-2"
                    //         },
                    //         {
                    //             "data": "ac_registration",
                    //             "title": "A/C REG (TYPE)",
                    //             className: " text-nowrap p-2 text-start"
                    //         },
                    //         {
                    //             "data": "adep",
                    //             "title": "ADEP",
                    //             className: " p-2"
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STD",
                    //             className: " p-2",
                    //             "render": function(data) {
                    //                 if (data.std.time != '--') {
                    //                     return '<span class="py-1 label bg-color-green">STD</span>' +
                    //                         data.std.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "DEP",
                    //             className: " p-2",
                    //             "render": function(data) {
                    //                 if (data.atd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATD</span>' +
                    //                         data.atd.time;
                    //                 } else if (data.etd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETD</span>' +
                    //                         data.etd.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": "abn.time",
                    //             "title": "ABN",
                    //             className: " p-2"
                    //         },
                    //         {
                    //             "data": "pos",
                    //             "title": "POS",
                    //             className: " p-2"
                    //         },
                    //         {
                    //             "data": "null",
                    //             "title": "GATE",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ckin",
                    //             "title": "CKIN",
                    //             className: " p-2"
                    //         },
                    //         {
                    //             "data": "pax_f",
                    //             "title": "F",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_c",
                    //             "title": "C",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_w",
                    //             "title": "W",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_y",
                    //             "title": "Y",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_inf",
                    //             "title": "INF",
                    //             className: " p-2",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ades",
                    //             "title": "ADES",
                    //             className: " p-2",
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STA",
                    //             className: " p-2",
                    //             "render": function(data) {
                    //                 if (data.sta.time != '--') {
                    //                     return ' <span class="py-1 label bg-color-green">STA</span>' +
                    //                         data.sta.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "ARR",
                    //             className: " p-2",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATA</span>' +
                    //                         data.ata.time;
                    //                     // return data.ata.time;
                    //                 } else if (data.eta.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETA</span>' +
                    //                         data.eta.time;
                    //                     // return data.eta.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "FLT INFO",
                    //             className: " p-2 text-nowrap ",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return 'Landed ' + data.ata.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //     ]
                    // });
                    // $('#mySearchButtonArrival').on('keyup', function() {
                    //     table_2.search($('#mySearchButtonArrival').val()).draw();
                    // });


                    // var table_3 = $('#all_flights').DataTable();
                    // table_3.destroy();
                    // var table_3 = $('#all_flights').DataTable({
                    //     "data": all_flight,
                    //     "bPaginate": false,
                    //     dom: 'Bfrtip',
                    //     buttons: [
                    //         'copy', 'csv', 'excel', 'pdf', 'print'
                    //     ],
                    //     columns: [{
                    //             "data": null,
                    //             "title": "Airline",
                    //             className: " p-3 text-center",
                    //             "render": function(data) {
                    //                 var url = baseUrl + "storage/airline_img/" + data.logo;
                    //                 return "<img class='ops-airline-logo w-60px' src='" + url +
                    //                     "' alt='Airline Logo'/>";
                    //             }
                    //         },
                    //         {
                    //             "data": "fltflt_no",
                    //             "title": "Flt No",
                    //             className: " w-80px p-3"
                    //         },
                    //         {
                    //             "data": "notes",
                    //             "title": "Notes",
                    //             className: " p-3"
                    //         },
                    //         {
                    //             "data": "ac_registration",
                    //             "title": "A/C REG (TYPE)",
                    //             className: " w-100px p-3"
                    //         },
                    //         {
                    //             "data": "adep",
                    //             "title": "ADEP",
                    //             className: " p-3"
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STD",
                    //             className: " p-3",
                    //             "render": function(data) {
                    //                 if (data.std.time != '--') {
                    //                     return '<span class="py-1 label bg-color-green">STD</span>' +
                    //                         data.std.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "DEP",
                    //             className: " p-3",
                    //             "render": function(data) {
                    //                 if (data.atd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATD</span>' +
                    //                         data.atd.time;
                    //                 } else if (data.etd.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETD</span>' +
                    //                         data.etd.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": "abn.time",
                    //             "title": "ABN",
                    //             className: " p-3"
                    //         },
                    //         {
                    //             "data": "pos",
                    //             "title": "POS",
                    //             className: " p-3"
                    //         },
                    //         {
                    //             "data": "null",
                    //             "title": "GATE",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ckin",
                    //             "title": "CKIN",
                    //             className: " p-3"
                    //         },
                    //         {
                    //             "data": "pax_f",
                    //             "title": "F",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_c",
                    //             "title": "C",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_w",
                    //             "title": "W",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_y",
                    //             "title": "Y",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "pax_inf",
                    //             "title": "INF",
                    //             className: " p-3",
                    //             "render": function(data, type, row) {
                    //                 return data ? data : ' ';
                    //             }
                    //         },
                    //         {
                    //             "data": "ades",
                    //             "title": "ADES",
                    //             className: " p-3",
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "STA",
                    //             className: " p-3",
                    //             "render": function(data) {
                    //                 if (data.sta.time != '--') {
                    //                     return ' <span class="py-1 label bg-color-green">STA</span>' +
                    //                         data.sta.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "ARR",
                    //             className: " p-3",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return '<span class="py-1 label bg-color-yellow">ATA</span>' +
                    //                         data.ata.time;
                    //                     // return data.ata.time;
                    //                 } else if (data.eta.time != '--') {
                    //                     return '<span class="py-1 label bg-color-red">ETA</span>' +
                    //                         data.eta.time;
                    //                     // return data.eta.time;
                    //                 } else {
                    //                     return '';
                    //                 }
                    //             }
                    //         },
                    //         {
                    //             "data": null,
                    //             "title": "FLT INFO",
                    //             className: " p-3 w-100px",
                    //             "render": function(data) {
                    //                 if (data.ata.time != '--') {
                    //                     return 'Landed ' + data.ata.time;
                    //                 } else {
                    //                     return ' ';
                    //                 }
                    //             }
                    //         },
                    //     ]
                    // });
                    // $('#mySearchButtonArrival').on('keyup', function() {
                    //     table_3.search($('#mySearchButtonArrival').val()).draw();
                    // });

                }
            });
            request.fail(function(jqXHR, textStatus) {
                showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
            });
            request.always(function() {
                loading.delay(2000).fadeOut(500);
            });
        }


        function my_method(date, airline = [], airport = []) {
            let start_date = date + " 00:00:00";
            let end_date = date + " 15:59:59";
            let formattedStartDate = formatDateString(start_date);
            let formattedEndDate = formatDateString(end_date);
            var request;
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/api/flight-watch/get-flight-messages",
                data: {
                    start_date: formattedStartDate,
                    end_date: formattedEndDate
                }
            };
            // loading.show();
            request = $.ajax(requestData);

            request.done(function(responseData) {
                if ($.fn.DataTable.isDataTable('#flightMessages')) {
                    $('#flightMessages').DataTable().destroy();
                }
                var baseUrl = "<?php echo e(asset('')); ?>";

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
                        url: "<?php echo e(route('manual_entry')); ?>",
                        data: {
                            message: message,
                            user_email: "<?php echo e(auth()->user()->email); ?>"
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
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\custom\flight_watch_timeline.blade.php ENDPATH**/ ?>