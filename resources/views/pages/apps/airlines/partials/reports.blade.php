<style>
    .ms-options-wrap {
        display: flex;
        justify-content: center
    }
    
    .airline-option span {display: inline-block;}
    .airline-option span.airline-option-iata {width: 20px;}
    .airline-option span.airline-option-icao {width: 27px;}
</style>

<div class="card my-2">

    <div class="card-body py-3 px-5">
        <div class="row">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col mt-4">
                <label class="mb-0 ps-8">Airline</label>
                <div class="d-flex">
                    <div class="w-25px">
                    </div>
                    <div class="input-group justify-content-center">
                        {{-- <select class="multiselect" name="airline[]" multiple>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
                                    <span class=" mb-0 ml-0 w-35px"> {{ $airline->iata }} | {{ $airline->icao }} |
                                        {{ $airline->name }} </span>
                                </option>    
                            @endforeach
                        </select> --}}


                        <select autocomplete="off" class="input rounded" name="airline[]" data-close-on-select="false" data-placeholder="" data-allow-clear="true" id="airline" multiple="multiple">
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}" data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"><span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>

                    </div>
                </div>
            </div>
            <div class="col mt-4 ">
                <label class="mb-0 ps-2 w-65px">Airport</label>
                <select class="multiselect" name="airport[]" multiple="multiple">
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                            {{ $airport->iata_code }} | {{ $airport->icao_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col mt-4 ">
                <label class="mb-0 ps-2 w-60px">Type</label>
                <div class="input-group justify-content-center">
                    <select class="input rounded h-25px" name="type">
                        <option value="All" selected>All</option>
                        <option value="Departure" selected>Departure</option>
                        <option value="Arrival">Arrival</option>
                    </select>
                </div>
            </div>
            <div class="col mt-4">
                <div>
                    <label class="mb-0 ps-8">From</label>
                </div>
                <div class="d-flex">
                    <input id="fromToRadio" class="form-check-input radioFilter w-17px h-15px mt-1-3" type="radio" name="filterType" value="fromTo">
                    <input id="dateFrom" class="input rounded h-25px datepicker ms-2" name="date_from"
                        autocomplete="off">
                </div>
            </div>
            <div class="col mt-4">
                <label class="mb-0 ps-2 w-65px">To </label>
                <input placeholder="" class="input rounded h-25px datepicker" name="date_to" autocomplete="off"
                    id="dateTo">
            </div>
        </div>

        <div class="row">
            <div class="col mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 radioFilter w-17px h-15px mt-1-3" type="radio" name="filterType" value="monhtYear" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option selected value="1">January</option>
                        <option selected value="2">February</option>
                        <option selected value="3">March</option>
                        <option selected value="4">April</option>
                        <option selected value="5">May</option>
                        <option selected value="6">June</option>
                        <option selected value="7">July</option>
                        <option selected value="8">August</option>
                        <option selected value="9">September</option>
                        <option selected value="10">October</option>
                        <option selected value="11">November</option>
                        <option selected value="12">December</option>
                    </select>
                </div>
            </div>

            <div class="col mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-2 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= date('Y'); $year++)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            {{--
            <div class="col mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                        name="filterType" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>

                </div>
            </div>

            <div class="col mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-2 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= date('Y'); $year++)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            --}}

            <div class="col mt-4">
                <div>
                    <label class="mb-0 ps-2">Period</label>
                </div>
                <div class="d-flex">
                    <div class="input-group justify-content-center">
                        <select class="input rounded h-25px" id="tabSelector">
                            <option value="yearly">Yearly</option>
                            <option value="quarterly">Quarterly</option>
                            <option selected value="monthly">Monthly</option>
                            <option value="weekly">Weekly</option>
                            <option value="weekdays">Weekdays</option>
                            <option value="daily">Daily</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col"></div>
            <div class="col"></div>
        </div>
    </div>

    <div class="card-footer p-3">
        <div class="row">
            <div class="col-lg-2 col-sm-6">
                <div class="form-check">
                    <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked">
                    <label class="mb-0 fs-5 ms-n2" for="flexCheckChecked"
                        style="transform: translateY(-8%) scale(0.8);">
                        Group by Airport
                    </label>
                </div>
            </div>
            <div class="col-lg-10 col-sm-6 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="generateButton"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Search
                        <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col searchCol ps-14">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <!-- <input type="text" id="search" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-4" placeholder="Search "> -->
        </div>

    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                    id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="mb-0 form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                    id="filter_status">

                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="content-sections">
    <div class="table-responsive">
        <div id="report-table-container">
            <table class="table mt-4 align-middle tableStandard" id="report_table">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">

    <script>

        $('#airline').select2({
                dropdownAutoWidth : true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption
            });


            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airline-option">' +
                    '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                    '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                    option.text.split('|')[2].trim() +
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
        document.addEventListener('DOMContentLoaded', () => {
            const fromToRadio = document.getElementById('fromToRadio');
            const monthYearRadio = document.getElementById('monthYearRadio');
            const monthSelect = $('#monthSelect'); // Using jQuery selector for multiselect
            const yearSelect = $('#yearSelect');
            const dateFrom = $('#dateFrom');
            const dateTo = $('#dateTo');

            function toggleInputs() {
                if (fromToRadio.checked) {

                    // $('.from_to_show_default').addClass('d-none');
                    // $('.from_to_show_none').removeClass('d-none');

                    // Enable "From and To" inputs, disable "Month and Year" selects
                    dateFrom.prop('disabled', false);
                    dateTo.prop('disabled', false);

                    // Reset the values in the "Month and Year" selects
                    monthSelect.prop('disabled', true);
                    yearSelect.prop('disabled', true);


                    // monthSelect.val([]).trigger('change');
                    // yearSelect.val([]).trigger('change');


                    var month_options = [];
                    $('#monthSelect option').each(function () {
                      let value = $(this).val();
                      let text = $(this).text();
                      month_options.push({ name: text,value: value,checked:false });
                    });
                    monthSelect.multiselect('loadOptions', month_options);

                    var year_options = [];
                    $('#yearSelect option').each(function () {
                      let value = $(this).val();
                      let text = $(this).text();
                      year_options.push({ name: text,value: value,checked:false });
                    });
                    yearSelect.multiselect('loadOptions', year_options);

                } else if (monthYearRadio.checked) {
                    // $('.from_to_show_default').removeClass('d-none');
                    // $('.from_to_show_none').addClass('d-none');
                    monthSelect.prop('disabled', false);
                    yearSelect.prop('disabled', false);

                    dateFrom.prop('disabled', true);
                    dateTo.prop('disabled', true);

                    dateFrom.val('');
                    dateTo.val('');

                    var month_options = [];
                    $('#monthSelect option').each(function () {
                      let value = $(this).val();
                      let text = $(this).text();
                      month_options.push({ name: text,value: value,checked:true });
                    });
                    monthSelect.multiselect('loadOptions', month_options);

                    var year_options = [];
                    const currentYear = new Date().getFullYear();
                    $('#yearSelect option').each(function () {
                      let value = $(this).val();
                      let text = $(this).text();
                      let chkBox =  (currentYear == value)?true:false;
                      year_options.push({ name: text,value: value,checked:chkBox });
                    });
                    yearSelect.multiselect('loadOptions', year_options);
                }
            }

            $('#fromToRadio, #monthYearRadio').on('change', toggleInputs);
            toggleInputs();
        });


        $('.multiselect').multiselect({
            search: true,
            selectAll: true,
            placeholder: 'Select options',
            selectAllText: 'Select All',
            maxHeight: 200,
            buttonWidth: '100%'
        });

        $(document).ready(function () {



            function loadTableData(filters = {}) {
                const tableID = '#kt_airline_reports_monthly';
                const sectionID = '#monthly';
                // Determine if grouping by airport is enabled
                const groupByAirport = filters?.group_by_airport || false;
                if ($.fn.DataTable.isDataTable(tableID)) {
                    $(tableID).DataTable().clear().destroy();
                }

                $('.content-section').hide();
                $(sectionID).show();

                const columns = [{
                    title: 'No',
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1,
                },
                {
                    title: 'Airline',
                    data: 'name'
                },
                {
                    title: 'ICAO',
                    data: 'icao'
                },
                {
                    title: 'IATA',
                    data: 'iata'
                },
                {
                    title: 'Total Flights',
                    data: 'flights_count',
                    class: 'text-nowrap text-center'
                },
                {
                    title: new Date().getFullYear().toString(),
                    data: 'flights_' + new Date().getFullYear(),
                    class: 'text-center'
                },

                ];

                const thead = $(`${tableID} thead`);
                const headerRow = $('<tr></tr>');
                columns.forEach((col) => {
                    headerRow.append(`<th class="text-center px-3">${col.title}</th>`);
                });
                thead.html(headerRow);
                if (!$.fn.DataTable.isDataTable('#kt_airline_reports_monthly')) {
                    $(tableID).DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true, // Enable horizontal scrolling
                        fixedColumns: {
                            leftColumns: 5 // Freeze the first three columns
                        },
                        language: {
                            info: "_TOTAL_ entries"
                        },
                        ajax: {
                            url: '/admin/airlines',
                            type: 'GET',
                            data: {
                                tab: 'reports',
                                ...filters,
                                group_by_airport: $('#flexCheckChecked').is(':checked')
                            },
                            dataSrc: function (json) {
                                json.data.forEach((row) => {
                                    const key = `flights_${new Date().getFullYear()}`;
                                    if (!row.hasOwnProperty(key)) {
                                        row[key] = 0;
                                    }
                                });
                                console.log('data 2', json.data);
                                return json.data;
                            },
                        },
                        columns: columns,
                        // lengthMenu: [
                        //     [10, 25, 50, 100, 500],
                        //     [10, 25, 50, 100, 500]
                        // ],

                    });
                }
                /*$('#report_tab').on('click', function () {

                    // $('#approvedstaff_table').hide(); // Hide the first table
                    // $('#approvedstaff_tables_edit').show(); // Show the edit table

                    // Ensure proper column alignment for the edit table
                    var table = $('#kt_airline_reports_monthly').DataTable();
                    table.columns.adjust().fixedColumns().relayout();
                });*/
            }
            
            $(document).on('click', '#report_tab', function () {
                $('#generateButton').trigger('click');
            });


            $('#generateButton').on('click', function () {

                if ($.fn.DataTable.isDataTable('#report_table')) {
                    $('#report_table').DataTable().clear().destroy(); // Clear data and destroy
                }

                $('#report_table').DataTable({
                    reportName: "Export Airline Handling Airports",
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                });

                let data;
                var group_by_airport = $('#flexCheckChecked').is(':checked');
                var selectedAirlines = $('select[name="airline[]"]').val();
                var selectedAirports = $('select[name="airport[]"]').val();
                var dateFrom = $('input[name="date_from"]').val();
                var dateTo = $('input[name="date_to"]').val();
                var selectedMonths = $('select[name="month[]"]').val();
                var selectedYears = $('select[name="year[]"]').val();
                var period = $('#tabSelector').val();
                var type = $('select[name="type"]').val();
                var filterCriteria = $("input[name='filterType']:checked").val()??'monhtYear';

                // $(tableID).DataTable({
                //     processing: true,
                //     searching: true,
                //     paging: true,
                //     pageLength: 500,
                //     lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                //     dom: 'lfrtip',
                //     fixedHeader: true,
                //     scrollX: true,
                //     fixedColumns: {
                //         leftColumns: 5
                //     },
                //     language: {
                //         info: "_TOTAL_ entries"
                //     },
                //     ajax: {
                //         url: '/admin/airlines',
                //         type: 'GET',
                //         data: {
                //             tab: 'reports',
                //             airline: selectedAirlines,
                //             airport: selectedAirports,
                //             date_from: dateFrom,
                //             date_to: dateTo,
                //             month: selectedMonths,
                //             year: selectedYears,
                //             period: period,
                //             type: type,
                //             filterCriteria:filterCriteria,
                //             group_by_airport: $('#flexCheckChecked').is(':checked')
                //         },
                //         dataSrc: function (json) {
                //             const dynamicColumns = json.all_columns || [];
                //             json.data.forEach(row => {
                //                 dynamicColumns.forEach(column => {
                //                     if (!row.hasOwnProperty(column)) {
                //                         row[column] = 0;
                //                     }
                //                 });
                //             });
                //             return json.data;
                //         }
                //     },
                //     columns: columns,
                //     pageLength: 500,
                // });

                $.ajax({
                    url: '/admin/airlines',
                    method: 'GET',
                    data: {
                        tab: 'reports',
                        airline: selectedAirlines,
                        airport: selectedAirports,
                        date_from: dateFrom,
                        date_to: dateTo,
                        month: selectedMonths,
                        year: selectedYears,
                        period: period,
                        type: type,
                        filterCriteria:filterCriteria,
                        group_by_airport: $('#flexCheckChecked').is(':checked')
                    },
                    beforeSend: function() {
                        $('#loader').show();
                    },
                    success: function(response) {
                        $('#report-table-container').html(response.html);
                        
                        if ($.fn.DataTable.isDataTable('#report_table')) {
                            $('#report_table').DataTable().destroy();
                        }

                        $('#report_table').DataTable({
                            reportName: "Export Airline Handling Airports",
                            serverSide: false,
                            processing: true,
                            searching: true,
                            enableExport: true,
                            paging: true,
                            pageLength: 500,
                            lengthMenu: [
                                [10, 25, 50, 100, 500, -1],
                                [10, 25, 50, 100, 500, "All"]
                            ],
                            dom: 'lfrtip',
                            fixedHeader: true,
                            scrollX: true,
                            fixedColumns: {
                                leftColumns: 5
                            },
                            ordering: true, // Enable ordering globally
                            order: [], // Remove default ordering
                            columnDefs: [
                                { 
                                    targets: 0, // First column (No.)
                                    orderable: false // Disable ordering for first column
                                },
                                {
                                    targets: '_all', // All other columns
                                    orderable: true
                                }
                            ],
                            
                        });
                    },
                    error: function(error) {
                        console.error("Error fetching data", error);
                        $('#loader').hide();
                    },
                    complete: function() {
                        $('#loader').hide();
                    }
                });
            });


        });
        $('#flexCheckChecked').on('change', function () {
            if ($('#generateButton').length) {
                $('#generateButton').click();
            } else {
                loadTableData({
                    group_by_airport: this.checked
                });
            }
        });
    </script>
@endpush
<style>
    .ms-options-wrap>.ms-options .ms-selectall {
        text-transform: capitalize !important;
    }

    table.dataTable {
        width: -1% !important;
        margin: 0 !important;
    }

    img.mh-35px.mw-80px.image_airline {
        position: relative;
        left: 700px;
    }

    td.dtfc-fixed-left {
        text-align: center;
    }
</style>