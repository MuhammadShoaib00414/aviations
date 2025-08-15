<x-default-layout>
    @section('title')
        Leave Report
    @endsection
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    <style>
        .AnnualLeave {
            background-color: rgb(78, 182, 78) !important
        }

        .CasualLeave {
            background-color: rgb(96, 143, 223) !important
        }

        .SickLeave {
            background-color: orange !important
        }

        .month-button.active {
            background-color: #0056b3;
            border: 2px solid #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .dataTables_scrollBody {
            overflow-x: auto;
            overflow-y: hidden;
            cursor: grab;
            user-select: none;
            white-space: nowrap;
            padding-bottom: 10px;
        }

        .dataTables_scrollBody.dragging {
            cursor: grabbing;
        }

        .select2-selection__choice__remove {
            display: inline-block !important;
            margin-left: 4px;
            color: #333;
            font-weight: bold;
            cursor: pointer;
        }

        #tableContainer .dataTables_length {
            padding-right: 1.25rem !important;
        }

        #LeaveSummaryTable_wrapper .dataTables_length {
            padding-right: 1.25rem !important;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-225px">Leave Report</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        @can('Leave List')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#ListView" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                    tabindex="-1">List
                    <span class="underline"></span>
                </a>
            </li>
        @endcan

        {{-- @can('Leave Dashboard')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#dashboardView" data-bs-toggle="tab" id="airline_info"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                    tabindex="-1">
                    Dashboard
                    <span class="underline"></span>
                </a>
            </li>
        @endcan --}}

    </ul>
    <div class="tab-content">
        @can('Leave List')
            <div class="tab-pane fade show active" id="ListView" role="tabpanel">
                <form id="filterForm">
                    <div class="card my-2">
                        <div class="card-body py-3 px-5">
                            <div class="row">
                                <h4 class="text-muted">Filter Criteria</h4>
                                <hr class="m-0">
                                <div class="col-lg-2 mt-4  ">
                                    <label class="ms-2 mb-0">Department</label>

                                    <select class="input rounded h-25px" id="department" name="department[]"
                                        multiple="multiple" data-allow-clear="true" data-close-on-select="false"
                                        data-placeholder="Select Department">
                                        <option value="select-all" class="department-option">Select All</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}" class="department-option">
                                                {{ $department->name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-lg-2 mt-4  ">
                                    <label class="ms-2 mb-0">Station</label>
                                    <select class="input rounded h-25px" id="airport" name="airport_iata_code[]"
                                        data-close-on-select="false" data-placeholder="Select Station"
                                        data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($handling as $codes)
                                            <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                                data-iata="{{ $codes->iata_code }}">
                                                {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2 col-sm-6 mt-4 ">
                                    <div>
                                        <label class="fhrLabel fs-7 my-0 ms-lg-9">From</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <input type="radio" name="filterOption"
                                            class="form-check-input radio-filter w-17px  h-15px mt-1-3" id="fromTo"
                                            value="FromToDate">
                                        <input type="text" class="datepicker input rounded h-25px ms-2" id="fromDate">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 mt-4   ">
                                    <label class="fhrLabel my-0 ms-2">To </label>
                                    <input type="text" class="datepicker input rounded h-25px" id="toDate">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-2 col-sm-6 mt-4   ">
                                    <div>
                                        <label class="fhrLabel fs-7 my-0 ms-2 ms-lg-2">Period</label>
                                    </div>
                                    <div class="d-flex">
                                        <select id="periodSelectexport" class="input rounded h-25px">
                                            <option value="monthly">Monthly</option>
                                            <option value="weekly">Weekly</option>
                                            <option value="quarterly">Quarterly</option>
                                            <option value="daily">Daily</option>
                                            <option value="yearly">Yearly</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-sm-6 mt-4  ">
                                    <div>
                                        <label class="fhrLabel fs-7 my-0 ms-2">Month</label>
                                    </div>
                                    <div class="d-flex">
                                        <div id="selectContainer6" class="input-container content"
                                            style="display: none; width: 100%">
                                            <select id="yearSelect1" class="input rounded h-25px" disabled>
                                                <option>Select</option>
                                            </select>
                                        </div>
                                        <div id="selectContainer5" class="input-container content" style="width: 100%">
                                            <select name="month[]" id="monthSelect"
                                                class="input rounded h-25px ms-2 multiselect" multiple>
                                                <option value="1">Jan</option>
                                                <option value="2">Feb</option>
                                                <option value="3">Mar</option>
                                                <option value="4">Apr</option>
                                                <option value="5">May</option>
                                                <option value="6">Jun</option>
                                                <option value="7">Jul</option>
                                                <option value="8">Aug</option>
                                                <option value="9">Sep</option>
                                                <option value="10">Oct</option>
                                                <option value="11">Nov</option>
                                                <option value="12">Dec</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 mt-4  ">
                                    <div>
                                        <label class="fhrLabel fs-7 my-0 ms-9">Year</label>
                                    </div>
                                    <?php
                                    $currentYear = date('Y');
                                    ?>
                                    <div class="d-flex">
                                        <input class="form-check-input w-17px h-15px mt-1 radio-filter1 me-2"
                                            type="radio" name="filterOption" id="exportradio1" value="YearMonth">


                                        <select name="year" id="yearSelect" class="input rounded multiselect h-25px"
                                            multiple>
                                            @for ($year = $currentYear; $year >= $currentYear - 3; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>

                                    </div>
                                </div>
                                <div class="col-lg-2 mt-4  ">
                                    <label class="ms-2 mb-0">Status</label>
                                    <select class="input rounded h-25px" id="status" name="status">
                                        <option value="approved">Approved</option>
                                        <option value="approved-pending">Approved & Pending</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer p-3">
                            <div class="col-sm-12 mt-1 ">
                                <div class="d-flex justify-content-end">
                                    <button type="button" id="reset"
                                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                                        fdprocessedid="nkv37y">
                                        Reset
                                        <i class="fa-refresh  fa-solid"></i> </button>
                                    <button type="submit"
                                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                                        fdprocessedid="unnfva">
                                        Search <i class="fa-search  fa-solid"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                    @can('Leave Detailed Report')
                        <li class="nav-item-inner" role="presentation">
                            <a role="tab" aria-selected="true" href="#LeaveDetail" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                                tabindex="-1"> Leave Detailed Report
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan
                    @can('Leave Summary Report')
                        <li class="nav-item-inner ms-3" role="presentation">
                            <a role="tab" aria-selected="false" href="#LeaveSummary" data-bs-toggle="tab"
                                id="airline_info"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">Leave
                                Summary Report
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                </ul>
                <div class="tab-content">
                    @can('Leave Detailed Report')
                        <div class="tab-pane report-tab-pane fade show active" id="LeaveDetail">
                            <div class="nav nav-tabs nav-line-tabs ps-5" role="tablist" id="monthButtonsContainer">
                            </div>
                            <div class="tab-contant">
                                <div class="tab-pane fade show active" id="january">
                                    <div class="row mt-2">
                                        <div class="col mt-1 ">
                                            <div class="d-flex justify-content-end exportBtns pe-5">
                                                <button type="button" class="btn btn-primary btn-sm w-95px"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy
                                                            to
                                                            clipboard</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="excel">Export as
                                                            Excel</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export
                                                            as
                                                            CSV</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export
                                                            as
                                                            PDF</a>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="data-table table-responsive" id="tableContainer">
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="Febraury" role="tabpanel">
                                </div>
                                <div class="tab-pane fade" id="March" role="tabpanel">
                                </div>
                                <div class="tab-pane fade" id="April" role="tabpanel">
                                </div>
                            </div>
                        </div>
                    @endcan

                    @can('Leave Summary Report')
                        <div class="tab-pane report-tab-pane fade" id="LeaveSummary" role="tabpanel">
                            <div class="nav nav-tabs nav-line-tabs ps-5" role="tablist" id="LeaveSummaryButtonsContainer">
                            </div>
                            <div class="row mt-2">
                                <div class="col mt-1 ">
                                    <div class="d-flex justify-content-end exportBtns pe-5">
                                        <button type="button" class="btn btn-primary btn-sm w-95px"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy
                                                    to
                                                    clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                                    Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export
                                                    as
                                                    CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export
                                                    as
                                                    PDF</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive" id="LeaveSummaryTableContainer">

                            </div>
                        </div>
                    @endcan

                </div>
            </div>
        @endcan

        {{-- @can('Leave Dashboard')
            <div class="tab-pane fade" id="dashboardView" role="tabpanel">
            </div>
        @endcan --}}

    </div>


    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            $(document).ready(function() {
                // multi Select Here
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });


                // Initialize Multiple Select Filter Here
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
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao;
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

                $('#department').select2({
                    dropdownAutoWidth: true,
                    closeOnSelect: false,
                    templateSelection: function(data) {
                        if (data.id === 'select-all') return data.text; // don't show × for select-all
                        return data.text;
                    }
                });

                $('#department').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);

                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#department').on('change', function() {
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

                    // Show count like "3 selected"
                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });


                // Initialize Radio Filter

                $('.subNav').on('shown.bs.tab', function(e) {
                    var activeTab = $(e.target).attr("href");

                    if (activeTab === "#LeaveDetail") {
                        LeaveDetailedTable();
                    } else if (activeTab === "#LeaveSummary") {
                        LeaveSummaryTable();
                    }
                });




                // Year And Month Filter Here
                document.addEventListener("DOMContentLoaded", function() {
                    const monthSelect = document.getElementById('monthSelect');
                    const yearSelect = document.getElementById('yearSelect');

                    const currentDate = new Date();
                    const currentYear = currentDate.getFullYear();
                    const currentMonth = currentDate.getMonth() + 1;
                    const currentDay = currentDate.getDate();

                    yearSelect.value = currentYear;
                    monthSelect.value = currentMonth;

                    yearSelect.addEventListener('change', function() {
                        const selectedYear = parseInt(this.value) || currentYear;
                        const selectedMonth = parseInt(monthSelect.value) || currentMonth;
                    });

                    monthSelect.addEventListener('change', function() {
                        const selectedMonth = parseInt(this.value) || currentMonth;
                        const selectedYear = parseInt(yearSelect.value) || currentYear;
                    });

                });


                // Radio Filter Here
                $('#fromDate').prop('disabled', true);
                $('#toDate').prop('disabled', true);
                $('#yearSelect').multiselect('disable');
                $('#yearSelect').multiselect('rebuild');
                $('#monthSelect').multiselect('disable');
                $('#monthSelect').multiselect('rebuild');

                $('#fromTo').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('#fromDate').prop('disabled', false);
                        $('#toDate').prop('disabled', false);

                        $('#yearSelect').prop('disabled', true);
                        $('#yearSelect').multiselect('disable');
                        $('#yearSelect').multiselect('reset');
                        $('#yearSelect').multiselect('reload');



                        $('#monthSelect').prop('disabled', true);
                        $('#monthSelect').multiselect('disable');
                        $('#monthSelect').multiselect('reset');
                        $('#monthSelect').multiselect('reload');
                    }
                });

                $('#exportradio1').on('change', function() {
                    if ($(this).is(':checked')) {

                        $('#yearSelect').prop('disabled', false);
                        $('#yearSelect').multiselect('enable');
                        $('#yearSelect').multiselect('reload');


                        $('#monthSelect').prop('disabled', false);
                        $('#monthSelect').multiselect('enable');
                        $('#monthSelect').multiselect('reload');

                        $('#fromDate').prop('disabled', true);
                        $('#toDate').prop('disabled', true);

                        $('#fromDate').val('');
                        $('#toDate').val('');
                    }
                });



                // Tab Click Function Here

                function LeaveDetailedTable() {

                    if ($.fn.DataTable.isDataTable('#LeaveTable')) {
                        $('#LeaveTable').DataTable().destroy();
                    }

                    $("#LeaveTable").DataTable({
                        serverSide: false,
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        // autoWidth: false,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"],
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2,
                        },
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        order: [
                            [0, 'asc']
                        ]
                    })

                    const $scrollBody = $('.dataTables_scrollBody');
                    enableHorizontalScrollOnDrag($scrollBody);

                    setTimeout(initializeTooltips, 1000);
                    $('#tableContainer').on('draw.dt', '#LeaveTable', function() {
                        initializeTooltips();
                    });



                }

                function LeaveSummaryTable() {


                    if ($.fn.DataTable.isDataTable('#LeaveSummaryTable')) {
                        $('#LeaveSummaryTable').DataTable().destroy();
                    }



                    $("#LeaveSummaryTable").DataTable({
                        serverSide: false,
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        // autoWidth: false,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"],
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2,
                        },
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        order: [
                            [0, 'asc']
                        ]
                    })

                    const $scrollBody = $('.dataTables_scrollBody');
                    enableHorizontalScrollOnDrag($scrollBody);


                }




                // Grab Horizontally Scroll Function Here
                function enableHorizontalScrollOnDrag($wrapper) {
                    let isDragging = false;
                    let startX;
                    let scrollLeft;

                    $wrapper.on('mousedown', function(e) {
                        isDragging = true;
                        startX = e.pageX - $wrapper.offset().left;
                        scrollLeft = $wrapper.scrollLeft();
                        $wrapper.addClass('dragging');
                    });

                    $(document).on('mouseup', function() {
                        isDragging = false;
                        $wrapper.removeClass('dragging');
                    });

                    $(document).on('mousemove', function(e) {
                        if (!isDragging) return;
                        e.preventDefault();
                        const x = e.pageX - $wrapper.offset().left;
                        const walk = (x - startX) * 1.5;
                        $wrapper.scrollLeft(scrollLeft - walk);
                    });
                }

                function initializeTooltips() {
                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                        const tooltipInstance = bootstrap.Tooltip.getInstance(el);
                        if (tooltipInstance) {
                            tooltipInstance.dispose();
                        }
                        new bootstrap.Tooltip(el);
                    });
                }

                function handleAjaxSuccess() {
                    var activeTab = $(".report-tab-pane.active").attr("id");

                    // Small delay to ensure DOM is ready

                    if (activeTab === "LeaveDetail") {
                        LeaveDetailedTable();
                    } else if (activeTab === "LeaveSummary") {
                        LeaveSummaryTable();
                    }

                }


                // Update Table Head Here

                function loadMonthButtonsAndThead() {
                    let data = {
                        filterOption: $("input[name='filterOption']:checked").val(),
                        fromDate: $('#fromDate').val(),
                        department: $("#department").val(),
                        station: $("#airport").val(),
                        status: $("#status").val(),
                        toDate: $('#toDate').val(),
                        year: $('#yearSelect').val(),
                        months: $('#monthSelect').val(),
                        period: $('#periodSelectexport').val()
                    };

                    $('#monthButtonsContainer').html('');
                    $('#tableContainer').html('');

                    $.ajax({
                        url: '{{ route('hrm.getMonthButtonsAndThead') }}',
                        type: 'GET',
                        data: data,
                        success: function(response) {
                            $('#monthButtonsContainer').html('');
                            $('#monthButtonsContainer').html(response['monthButtonsHtml']);
                            $('#tableContainer').html('');
                            $('#tableContainer').html(response['table']);

                            handleAjaxSuccess();




                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }

                // Leave Summary Table Set Here

                function LoadLeaveSummaryTable() {
                    let data = {
                        filterOption: $("input[name='filterOption']:checked").val(),
                        fromDate: $('#fromDate').val(),
                        department: $("#department").val(),
                        station: $("#airport").val(),
                        toDate: $('#toDate').val(),
                        status: $("#status").val(),
                        year: $('#yearSelect').val(),
                        months: $('#monthSelect').val(),
                        period: $('#periodSelectexport').val()
                    };

                    $('#LeaveSummaryTableContainer').html('');

                    $.ajax({
                        url: '{{ route('hrm.GetLeaveSummaryTable') }}',
                        type: 'GET',
                        data: data,
                        success: function(response) {

                            $('#LeaveSummaryTableContainer').html('');
                            $('#LeaveSummaryTableContainer').html(response['table']);

                            handleAjaxSuccess();

                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });

                }





                // Initialize Button Request Here
                $(document).on('click', '.month-button', function() {
                    const month = $(this).data('month');
                    const year = $(this).data('year');

                    $('.month-button').removeClass('active');
                    $(this).addClass('active');



                    let data = {
                        department: $("#department").val(),
                        station: $("#airport").val(),
                        fromDate: $('#fromDate').val(),
                        toDate: $('#toDate').val(),
                        status: $("#status").val(),
                        SelectedMonth: month,
                        SelectedYear: year,
                        period: $('#periodSelectexport').val(),
                        filterOption: $("input[name='filterOption']:checked").val(),
                    }

                    $('#tableContainer').html('');

                    $.ajax({
                        url: '{{ route('hrm.getMonthButtonsAndThead') }}',
                        type: 'GET',
                        data: data,
                        success: function(response) {

                            $('#tableContainer').html('');
                            $('#tableContainer').html(response['table']);

                            handleAjaxSuccess();


                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });



                })


                // Leave Summary Report Data Fetch Here







                // Apply Filter Here
                $('#filterForm').on('submit', function(e) {
                    e.preventDefault();

                    console.log('Submit pressed');



                    const filterOption = $("input[name='filterOption']:checked").val();
                    const fromDate = $('#fromDate').val();
                    const toDate = $('#toDate').val();
                    const selectedYears = $('#yearSelect').val();
                    const selectedMonths = $('#monthSelect').val();
                    const period = $('#periodSelectexport').val();


                    if (filterOption !== undefined && filterOption !== null && filterOption !== '') {
                        if (filterOption === 'FromToDate') {
                            if (fromDate === '' || toDate === '') {
                                alert('Please select both From Date and To Date.');
                                return;
                            }
                        } else if (filterOption === 'YearMonth') {
                            if ((selectedYears === null || selectedYears.length === 0) ||
                                (selectedMonths === null || selectedMonths.length === 0)) {
                                alert('Please select both Year(s) and Month(s).');
                                return;
                            }
                        }
                    } else {
                        alert('Please select a filter option.');
                        return;
                    }




                    $('#monthButtonsContainer').html('');
                    $('#tableContainer').html('');
                    $("#LeaveSummaryTableContainer").html("");


                    if (period !== "yearly") {
                        LoadLeaveSummaryTable();
                    } else {
                        const SummaryerrorMessage = `
                            <div class="period-error-message" style="
                                padding: 20px;
                                margin: 20px auto;
                                max-width: 500px;
                                border: 1px solid #ffcccc;
                                background-color: #fff0f0;
                                border-radius: 5px;
                                text-align: center;
                            ">
                                <h3 style="color: #d9534f; margin-top: 0;">
                                    <i class="fa fa-exclamation-triangle"></i> Invalid Report Period
                                </h3>
                                <p>The "<strong>${period}</strong>" period is not supported for this report.</p>
                                <p>Please select one of these options:</p>
                                <ul style="list-style: none; padding: 0;">
                                    <li><strong>Monthly</strong></li>
                                    <li><strong>Weekly</strong></li>
                                    <li><strong>Quarterly</strong></li>
                                    <li><strong>Daily</strong></li>
                                </ul>
                            </div>`;
                        $("#LeaveSummaryTableContainer").html(SummaryerrorMessage);

                    }


                    if (period !== 'daily' && period !== 'quarterly') {
                        loadMonthButtonsAndThead();
                    } else {
                        const DetailederrorMessage = `
                            <div class="period-error-message" style="
                                padding: 20px;
                                margin: 20px auto;
                                max-width: 500px;
                                border: 1px solid #ffcccc;
                                background-color: #fff0f0;
                                border-radius: 5px;
                                text-align: center;
                            ">
                                <h3 style="color: #d9534f; margin-top: 0;">
                                    <i class="fa fa-exclamation-triangle"></i> Invalid Report Period
                                </h3>
                                <p>The "<strong>${period}</strong>" period is not supported for this report.</p>
                                <p>Please select one of these options:</p>
                                <ul style="list-style: none; padding: 0;">
                                    <li><strong>Monthly</strong></li>
                                    <li><strong>Weekly</strong></li>
                                    <li><strong>Yearly</strong></li>
                                </ul>
                            </div>`;

                        $("#tableContainer").html(DetailederrorMessage);
                    }

                });


                // Apply Reset Here
                $('#reset').on('click', function() {
                    $('#department').val('').trigger('change');
                    $('#airport').val('').trigger('change');
                    $('#fromDate').val('');
                    $('#toDate').val('');
                    $('#yearSelect').multiselect('reset');
                    $('#monthSelect').multiselect('reset');
                    $("input[name='filterOption']").prop('checked', false);
                    $("#periodSelectexport").val('monthly');

                    if ($.fn.DataTable.isDataTable('#LeaveTable')) {
                        let table = $('#LeaveTable').DataTable();
                        table.destroy();
                    }

                    if ($.fn.DataTable.isDataTable('#LeaveSummaryTable')) {
                        let table = $('#LeaveSummaryTable').DataTable();
                        table.destroy();
                    }

                    $('#monthButtonsContainer').html('');
                    $('#tableContainer').html('');
                    $('#LeaveSummaryTableContainer').html('');

                });

            })
        </script>
    @endpush

</x-default-layout>
