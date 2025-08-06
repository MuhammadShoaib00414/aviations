<x-default-layout>
    @section('title')
        Pax Report Detail
    @endsection
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            font-weight: 500 !important;
            color: black;
            transform: translateY(0%) scale(0.8);
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }

        .card {
            --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
        }
          #PaxDetailTable_wrapper .dataTables_length {
                padding-right: 1rem !important;
            }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">Pax Report</a></li>
                <li><a href="#">Details</a></li>
            </ul>
        </div>
    </div>
    <form id="filterForm">
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col me-4 mt-4 ">
                        <label class="mb-0 w-60px ms-2">Airline</label>
                        <select autocomplete="off" class="input rounded" name="airlines_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airline" data-allow-clear="true"
                            id="airline_id" multiple="multiple">
                            <option value="select-all" class="airline-option">select all</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" class="airline-option"
                                    data-icao="{{ $airline->icao }}"
                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                    <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 w-60px ms-2">Airport</label>
                        <select class="input rounded h-25px" id="airport" name="airport_iata_code[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($handling as $codes)
                                <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                </option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-6 my-0 ms-lg-9">Type</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio3"
                                name="deptsac">
                            <select class="input ms-2 rounded h-25px type" id="type" name="type">
                                <option value="all"> All </option>
                                <option value="departure_airport_id"> Departure </option>
                                <option value="arrival_airport_id"> Arrival </option>
                            </select>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-3 my-0 ms-lg-9">Sector</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio4"
                                name="deptsac">
                            <!-- Container for the first select -->
                            <div id="selectContainer5" class="input-container ms-2 content"
                                style="display: none; width: 100%">
                                <select id="depsac" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                            <div id="selectContainer6" class="input-container ms-2 content"
                                style="display: none; width: 100%">

                                <select class="input rounded h-25px ms-2 multiselect" name="itern[]" id="itern"
                                    multiple>
                                    @foreach ($itineraries as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 my-0">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <select class="input rounded h-25px multiselect" id="flightnumber" name="flight_number[]"
                                multiple>
                                @foreach ($flightno as $codes)
                                    <option value="{{ $codes->flight_info }}">
                                        {{ $codes->flight_info }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end ">
                        <button id="reset" type="button"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                            fdprocessedid="vg8z6f">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button id="generate" type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                            fdprocessedid="8uokhd">
                            Search <i class="fa-search fa-solid"> </i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="data-table table-responsive" id="tableContainer">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="PaxDetailTable">
            <thead class="h-20px">
                <tr>
                    <th class="text-center align-middle text-nowrap px-1 w-1" rowspan="2">No</th>
                    <th class="text-center align-middle text-nowrap px-3" rowspan="2"> Airline</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="4">Arrival</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="4">Departure</th>
                </tr>
                <tr>
                    <th>Flights</th>
                    <th>Capacity</th>
                    <th>Pax</th>
                    <th>SF</th>
                    <th>Flights</th>
                    <th>Capacity</th>
                    <th>Pax</th>
                    <th>SF</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
    <div class="card p-3 mb-4">
        <h4>PAX ACT</h4>
        <div class="BlueBg px-2 py-1 text-light">Seat Factors (Arrival), %</div>
        <div id="ArrivalPax" class="h-325px w-100 min-h-auto"></div>
    </div>
    <div class="card p-3 mb-4">
        <h4>PAX ACT</h4>
        <div class="BlueBg px-2 py-1 text-light">Seat Factors (Departure), %</div>
        <div id="DeparturePax" class="h-325px w-100 min-h-auto"></div>
    </div>


    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.8.5/d3.min.js"></script>
        <script src="https://d3js.org/d3.v5.min.js"></script>
        <script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js'></script>

        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            // Initialize the multiselect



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

                // Initialize the multiselect for Airport

                $('#airport').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportSelection,
                    closeOnSelect: false
                });

                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return $('<div class="airport-option">Select All</div>');
                    } else {
                        return $(
                            '<div class="airport-option">' +
                            '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatAirportSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
                    }
                }


                $('#airport').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });


                $('#airport').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });


                // Initialize the multiselect for Airline 

                $('#airline_id').select2({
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

                $('#airline_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                        console.log(selectedValue)
                    }
                });

                $('#airline_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });


                // Initialize Arrival DataTable
                function initializeDataTable() {
                    if ($.fn.DataTable.isDataTable('#PaxDetailTable')) {
                        let PaxDetailTable = $('#PaxDetailTable').DataTable();
                        PaxDetailTable.destroy();
                        $('#PaxDetailTable tbody').empty(); // Clear tbody only
                    }

                    table = $("#PaxDetailTable").DataTable({
                        serverSide: false,
                        ajax: {
                            url: '{{ route('occ.pax-report-detail-date') }}',
                            type: 'GET',
                            data: function(d) {
                                d.date = @json($date);
                                d.aircraft_id = $('#aircraft_id').val();
                                d.airlines_ids = $('#airline_id').val();
                                d.airport_iata_code = $('#airport').val();
                                d.flight_number = $('#flightnumber').val();
                                d.type = $('#type').val();
                                d.fromDate = $('#fromDate').val();
                                d.toDate = $('#toDate').val();
                                d.year = $('#yearSelect').val();
                                d.month = $('#monthSelect').val();
                                d.itern = $('#itern').val();

                                console.log('Data being sent to the server:', d);
                            },
                            dataSrc: function(json) {
                                if (json.data && json.data.length > 0) {
                                    KTArrivalPaxReportChart.update(json.data);
                                    KTDeparturePaxReportChart.update(json.data);
                                }
                                return json.data;
                            },
                            error: function(xhr, error, thrown) {
                                console.log('Error:', xhr.responseText);
                            }
                        },
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true, // Enable horizontal scrolling
                        fixedColumns: {
                            leftColumns: 2, // Fix the first two columns
                        },
                        columns: [{
                                data: null,
                                render: function(data, type, row, meta) {
                                    return meta.row + meta.settings._iDisplayStart + 1;
                                }
                            },
                            {
                                data: 'airline_name'
                            },
                            // Arrival Section
                            {
                                data: 'arrival_flights_count'
                            },

                            {
                                data: 'arrival_capacity_total'
                            },

                            {
                                data: 'arrival_pax_total'
                            },

                            {
                                data: 'arrival_SF'
                            },
                            // Departure Section
                            {
                                data: 'departure_flights_count'
                            },
                            {
                                data: 'departure_capacity_total'
                            },
                            {
                                data: 'departure_pax_total'
                            },

                            {
                                data: 'departure_SF'
                            },

                        ],
                        order: [
                            [0, 'asc']
                        ],
                    });
                }



                initializeDataTable()


                // 📤 Form Submit Handler
                $('#filterForm').on('submit', function(e) {
                    e.preventDefault();

                    initializeDataTable();

                });

                // Reset button
                $('#reset').on('click', function() {
                    // Reset filters

                    $('#airport').val('').trigger('change');
                    $('#airline_id').val('').trigger('change');
                    $('#type').val('all');
                    $('#fromDate').val('');
                    $('input[type="radio"]').prop('checked', false);
                    $('button[data-bs-toggle="tab"]').removeData('form-data');
                    // Reset filter options
                    // $('#toDate').val('');
                    $('#itern').multiselect('reset');
                    $('#flightnumber').multiselect('reset');

                    // Destroy and clear both tables
                    if ($.fn.DataTable.isDataTable('#PaxDetailTable')) {
                        let PaxDetailTable = $('#PaxDetailTable').DataTable();
                        PaxDetailTable.destroy();
                        $('#PaxDetailTable tbody').empty(); // Clear tbody only
                    }


                });


                // radio Filter here
                $(".radio-filter").on("click", function() {
                    const targetFields = $(this).data("target").split(",");

                    if (this.checked) {

                        targetFields.forEach(function(fieldId) {
                            $(fieldId).prop("disabled", false);
                        });
                    } else {

                        $(this).prop("checked", false);
                        targetFields.forEach(function(fieldId) {
                            $(fieldId).prop("disabled", true);
                        });
                    }
                });


                $(".radio-filter").on("change", function() {
                    if (this.checked) {
                        $(".radio-filter1").not(this).each(function() {
                            const otherFields = $(this).data("target").split(",");
                            $(this).prop("checked", false);
                            otherFields.forEach(function(fieldId) {
                                $(fieldId).prop("disabled",
                                    true);
                            });
                        });
                    }
                });

                $('#selectContainer1').show();
                $('#selectContainer4').show();

                $('input[name="filterOption"]').on('change', function() {
                    // Hide all content
                    $('#selectContainer2').hide();
                    $('#selectContainer3').hide();

                    // Show the content corresponding to the checked radio button
                    if ($(this).attr('id') === 'radio1') {
                        $('#selectContainer2').show();
                        $('#selectContainer3').show();
                        $('#selectContainer1').hide();
                        $('#selectContainer4').hide();
                        $('.datepicker').prop('disabled', true);
                        $('.datepicker').val('');
                        $('#periodSelect').val('');

                    } else if ($(this).attr('id') === 'datepickerRadio') {
                        $('#selectContainer1').show();
                        $('#selectContainer4').show();
                        $('.datepicker').prop('disabled', false);


                        // $('#yearSelect').multiSelect('select_all');

                    }
                });

                $('#selectContainer5').show();
                $('.type').prop('disabled', true);

                $('input[name="deptsac"]').on('change', function() {
                    // Hide all content
                    $('#selectContainer6').show();
                    $('#selectContainer5').hide();
                    $('.type').prop('disabled', true);
                    $('.type').val('departure_airport_id')

                    // Show the content corresponding to the checked radio button
                    if ($(this).attr('id') === 'radio3') {
                        $('#selectContainer5').show();
                        $('#selectContainer6').hide();
                        $('.type').prop('disabled', false);
                    } else if ($(this).attr('id') === '') {
                        // $('#selectContainer5').hide();


                        // $('.datepicker').prop('disabled', false);

                    } else if ($(this).attr('id') === 'radio3') {
                        $('#content3').show();
                    } else {
                        $('.type').val('all')
                        $('#content1').show();
                    }
                });

                // var KTChartsWidget18888 = function() {
                //     var chart = {
                //         self: null,
                //         rendered: false
                //     };

                //     // Private methods
                //     var initChart = function(chart) {
                //         var element = document.getElementById("kt_charts_widget_18888_chart");

                //         if (!element) {
                //             return;
                //         }

                //         var height = parseInt(KTUtil.css(element, 'height'));
                //         var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
                //         var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

                //         var options = {
                //             series: [{
                //                 name: 'Spent time',
                //                 data: [54, 42, 75, 110, 23, 87, 50, 42
                //                 ]
                //             }],
                //             chart: {
                //                 fontFamily: 'inherit',
                //                 type: 'bar',
                //                 height: height,
                //                 toolbar: {
                //                     show: false
                //                 }
                //             },
                //             plotOptions: {
                //                 bar: {
                //                     horizontal: false,
                //                     columnWidth: ['60%'],
                //                     borderRadius: 5,
                //                     dataLabels: {
                //                         position: "none" // top, center, bottom
                //                     },
                //                     startingShape: 'flat'
                //                 },
                //             },
                //             legend: {
                //                 show: false
                //             },
                //             dataLabels: {
                //                 enabled: true,
                //                 offsetY: -28,
                //                 style: {
                //                     fontSize: '0px',
                //                     colors: [labelColor]
                //                 },
                //                 formatter: function(val) {
                //                     return val; // + "H";
                //                 }
                //             },
                //             stroke: {
                //                 show: true,
                //                 width: 2,
                //                 colors: ['transparent']
                //             },
                //             xaxis: {
                //                 categories: ['SK-1655', 'VY-1995', 'HY-231', 'SK-1655', 'VY-1995', 'HY-231',
                //                     'SK-1655', 'VY-1995', 
                //                 ],
                //                 axisBorder: {
                //                     show: false,
                //                 },
                //                 axisTicks: {
                //                     show: false
                //                 },
                //                 labels: {
                //                     style: {
                //                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                //                         fontSize: '13px'
                //                     }
                //                 },
                //                 crosshairs: {
                //                     fill: {
                //                         gradient: {
                //                             opacityFrom: 0,
                //                             opacityTo: 0
                //                         }
                //                     }
                //                 }
                //             },
                //             yaxis: {
                //                 labels: {
                //                     style: {
                //                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                //                         fontSize: '13px'
                //                     }
                //                 }
                //             },
                //             fill: {
                //                 opacity: 1
                //             },
                //             states: {
                //                 normal: {
                //                     filter: {
                //                         type: 'none',
                //                         value: 0
                //                     }
                //                 },
                //                 hover: {
                //                     filter: {
                //                         type: 'none',
                //                         value: 0
                //                     }
                //                 },
                //                 active: {
                //                     allowMultipleDataPointsSelection: false,
                //                     filter: {
                //                         type: 'none',
                //                         value: 0
                //                     }
                //                 }
                //             },
                //             tooltip: {
                //                 style: {
                //                     fontSize: '12px'
                //                 },
                //                 y: {
                //                     formatter: function(val) {
                //                         return +val
                //                     }
                //                 }
                //             },
                //             colors: [KTUtil.getCssVariableValue('--bs-green'), KTUtil.getCssVariableValue(
                //                 '--bs-success-light')],
                //             grid: {
                //                 borderColor: borderColor,
                //                 strokeDashArray: 4,
                //                 yaxis: {
                //                     lines: {
                //                         show: true
                //                     }
                //                 }
                //             }
                //         };

                //         chart.self = new ApexCharts(element, options);

                //         // Set timeout to properly get the parent elements width
                //         setTimeout(function() {
                //             chart.self.render();
                //             chart.rendered = true;
                //         }, 200);
                //     }

                //     // Public methods
                //     return {
                //         init: function() {
                //             initChart(chart);

                //             // Update chart on theme mode change
                //             KTThemeMode.on("kt.thememode.change", function() {
                //                 if (chart.rendered) {
                //                     chart.self.destroy();
                //                 }

                //                 initChart(chart);
                //             });
                //         }
                //     }
                // }();

                // if (typeof module !== 'undefined') {
                //     module.exports = KTChartsWidget18888;
                // }


                // KTUtil.onDOMContentLoaded(function() {
                //     KTChartsWidget18888.init();

                // });

                var KTArrivalPaxReportChart = function() {
                    // Chart instance container
                    var chart = {
                        self: null,
                        rendered: false,
                        defaultOptions: null
                    };

                    // Initialize chart with default options
                    var initChart = function() {
                        var element = document.getElementById("ArrivalPax");

                        if (!element) {
                            console.error("Chart container element not found");
                            return;
                        }

                        var height = parseInt(KTUtil.css(element, 'height'));
                        var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
                        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

                        // Default chart options
                        chart.defaultOptions = {
                            series: [{
                                name: 'Seat Factor (Arrival)',
                                data: []
                            }],
                            chart: {
                                fontFamily: 'inherit',
                                type: 'bar',
                                height: height,

                                animations: {
                                    enabled: true
                                },
                                events: {
                                    mounted: function(ctx) {
                                        chart.rendered = true;
                                    }
                                }
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    columnWidth: ['60%'],
                                    borderRadius: 5,
                                    dataLabels: {
                                        position: "none" // top, center, bottom
                                    },
                                    startingShape: 'flat'
                                },
                            },
                            legend: {
                                show: false
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val + "%";
                                },
                                offsetY: -20,
                                style: {
                                    fontSize: '0px',
                                    colors: [labelColor]
                                },
                            },
                            stroke: {
                                show: true,
                                width: 2,
                                colors: ['transparent']
                            },
                            xaxis: {
                                categories: [],
                                axisBorder: {
                                    show: false,
                                },
                                axisTicks: {
                                    show: false
                                },
                                labels: {
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    }
                                },
                                crosshairs: {
                                    fill: {
                                        gradient: {
                                            opacityFrom: 0,
                                            opacityTo: 0
                                        }
                                    }
                                },
                            },
                            yaxis: {
                                title: {
                                    text: 'Seat Factor (%)',
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    },
                                },
                                min: 0,
                                max: 100,
                                labels: {
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    },
                                    formatter: function(val) {
                                        return val + "%";
                                    }
                                }
                            },
                            fill: {
                                opacity: 1,
                            },
                            states: {
                                normal: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                hover: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                active: {
                                    allowMultipleDataPointsSelection: false,
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                }
                            },
                            tooltip: {
                                enabled: true,
                                shared: false,
                                intersect: true,
                                style: {
                                    fontSize: '12px'
                                },
                                y: {
                                    formatter: function(val) {
                                        return val + "%";
                                    }
                                },
                                marker: {
                                    show: true
                                }
                            },
                            colors: [KTUtil.getCssVariableValue('--bs-green'), KTUtil.getCssVariableValue(
                                '--bs-success-light')],
                            grid: {
                                borderColor: borderColor,
                                strokeDashArray: 4,
                                yaxis: {
                                    lines: {
                                        show: true
                                    }
                                }
                            }

                        };

                        chart.self = new ApexCharts(element, chart.defaultOptions);
                        chart.self.render();
                    };

                    var updateChart = function(data) {
                        if (!chart.self) {
                            console.error("Chart not initialized");
                            return;
                        }

                        var categories = [];
                        var seriesData = [];

                        data.forEach(function(item) {
                            if (item.airline_name && item.arrival_SF) {
                                categories.push(item.airline_name);
                                seriesData.push(parseFloat(item.arrival_SF));
                            }
                        });

                        var newOptions = {
                            series: [{
                                name: 'Seat Factor (Arrival)',
                                data: seriesData
                            }],
                            xaxis: {
                                categories: categories
                            }
                        };

                        chart.self.updateOptions(newOptions);
                    };

                    return {
                        init: function() {
                            initChart();

                            KTThemeMode.on("kt.thememode.change", function() {
                                if (chart.rendered) {
                                    setTimeout(function() {
                                        chart.self.destroy();
                                        initChart();
                                    }, 300);
                                }
                            });
                        },
                        update: function(data) {
                            updateChart(data);
                        },
                        destroy: function() {
                            if (chart.self) {
                                chart.self.destroy();
                                chart.rendered = false;
                            }
                        }
                    };
                }();

                


                var KTDeparturePaxReportChart = function() {
                    var chart = {
                        self: null,
                        rendered: false,
                        defaultOptions: null
                    };

                    var initChart = function() {
                        var element = document.getElementById("DeparturePax");

                        if (!element) {
                            console.error("Chart container element not found");
                            return;
                        }

                        var height = parseInt(KTUtil.css(element, 'height'));
                        var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
                        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

                        // Default chart options
                        chart.defaultOptions = {
                            series: [{
                                name: 'Seat Factor (Departure)',
                                data: []
                            }],
                            chart: {
                                fontFamily: 'inherit',
                                type: 'bar',
                                height: height,

                                animations: {
                                    enabled: true
                                },
                                events: {
                                    mounted: function(ctx) {
                                        chart.rendered = true;
                                    }
                                }
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    columnWidth: ['60%'],
                                    borderRadius: 5,
                                    dataLabels: {
                                        position: "none" 
                                    },
                                    startingShape: 'flat'
                                },
                            },
                            legend: {
                                show: false
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val + "%";
                                },
                                offsetY: -20,
                                style: {
                                    fontSize: '0px',
                                    colors: [labelColor]
                                },
                            },
                            stroke: {
                                show: true,
                                width: 2,
                                colors: ['transparent']
                            },
                            xaxis: {
                                categories: [],
                                axisBorder: {
                                    show: false,
                                },
                                axisTicks: {
                                    show: false
                                },
                                labels: {
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    }
                                },
                                crosshairs: {
                                    fill: {
                                        gradient: {
                                            opacityFrom: 0,
                                            opacityTo: 0
                                        }
                                    }
                                },
                            },
                            yaxis: {
                                title: {
                                    text: 'Seat Factor (%)',
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    },
                                },
                                min: 0,
                                max: 100,
                                labels: {
                                    style: {
                                        colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                        fontSize: '13px'
                                    },
                                    formatter: function(val) {
                                        return val + "%";
                                    }
                                }
                            },
                            fill: {
                                opacity: 1,
                            },
                            states: {
                                normal: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                hover: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                active: {
                                    allowMultipleDataPointsSelection: false,
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                }
                            },
                            tooltip: {
                                enabled: true,
                                shared: false,
                                intersect: true,
                                style: {
                                    fontSize: '12px'
                                },
                                y: {
                                    formatter: function(val) {
                                        return val + "%";
                                    }
                                },
                                marker: {
                                    show: true
                                }
                            },
                            colors: [KTUtil.getCssVariableValue('--bs-green'), KTUtil.getCssVariableValue(
                                '--bs-success-light')],
                            grid: {
                                borderColor: borderColor,
                                strokeDashArray: 4,
                                yaxis: {
                                    lines: {
                                        show: true
                                    }
                                }
                            }

                        };

                        chart.self = new ApexCharts(element, chart.defaultOptions);
                        chart.self.render();
                    };

                    var updateChart = function(data) {
                        if (!chart.self) {
                            console.error("Chart not initialized");
                            return;
                        }

                        var categories = [];
                        var seriesData = [];

                        data.forEach(function(item) {
                            if (item.airline_name && item.departure_SF) {
                                categories.push(item.airline_name);
                                seriesData.push(parseFloat(item.departure_SF));
                            }
                        });

                        var newOptions = {
                            series: [{
                                name: 'Seat Factor (Departure)',
                                data: seriesData
                            }],
                            xaxis: {
                                categories: categories
                            }
                        };

                        chart.self.updateOptions(newOptions);
                    };

                    return {
                        init: function() {
                            initChart();

                            KTThemeMode.on("kt.thememode.change", function() {
                                if (chart.rendered) {
                                    setTimeout(function() {
                                        chart.self.destroy();
                                        initChart();
                                    }, 300);
                                }
                            });
                        },
                        update: function(data) {
                            updateChart(data);
                        },
                        destroy: function() {
                            if (chart.self) {
                                chart.self.destroy();
                                chart.rendered = false;
                            }
                        }
                    };
                }();

            

                KTUtil.onDOMContentLoaded(function() {
                    KTArrivalPaxReportChart.init();
                     KTDeparturePaxReportChart.init();
                });


            })
        </script>
    @endpush

</x-default-layout>
