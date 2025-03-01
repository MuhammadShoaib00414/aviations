@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush
<style>
    .day-off {
        background-color: lightgreen !important;
    }

    .on-leave {
        background-color: lightpink !important;
    }
</style>
<div class="row">
    <div class="col-xl-12">

        <div class="card p-5">
            <form id="dateRangeForm">
                <div class="row align-items-center">
                    {{-- <div class="col-lg-2 col-sm-6">
                            <label class="ps-2 mb-0 w-60px">Period</label>
                            <select id="period" class="input rounded h-25px">
                                <option selected="" disabled="">Select Period</option>
                                <option value="1">Period 1</option>
                                <option value="2">Period 2</option>
                                <option value="3">Period 3</option>
                                <option value="4">Period 4</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-sm-6">
                            <label class="ps-2 mb-0 w-50px">From</label>
                            <div class="input-group">
                                <input type="text" id="from_date" name="from_date" autocomplete="off"
                                    class="datetimepicker-input input rounded h-25px">
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6">
                            <label class="ps-2 mb-0 w-50px">To</label>
                            <div class="input-group">
                                <input type="text" id="to_date" name="to_date" autocomplete="off"
                                    class="datetimepicker-input input rounded h-25px">
                            </div>
                        </div> --}}
                    <div class="col mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex">
                            {{-- <input class="form-check-input w-17px h-15px mt-1-3" id="from_checkbox"
                                    type="radio"> --}}
                            <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                id="fromToRadio">
                            <input class="datepicker  input  rounded h-25px ms-2" id="from_date">
                        </div>
                    </div>
                    <div class="col mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input class="datepicker input  rounded h-25px" id="to_date">
                    </div>
                </div>
                <div class="row">
                    <div class="col mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">Year</label>
                        </div>
                        <?php
                        $currentYear = date('Y');
                        ?>
                        <div class="d-flex">
                            <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                id="fromToRadioyear" checked>
                            <select name="year" id="yearSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Year</option>
                                @for ($year = $currentYear; $year >= $currentYear - 2; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Month</label>
                        </div>
                        <div class="d-flex">
                            <select name="month" id="monthSelect" class="input rounded h-25px ">
                                <option value="" selected disabled>Select Month</option>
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
                    <div class="col mt-4   ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Period</label>
                        </div>
                        <div class="d-flex">
                            <select id="periodSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Period</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6 mt-3">
                        <button type="submit" class="submitButton float-end mb-0">Submit</button>
                    </div>
                </div>
            </form>

            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#roster" data-bs-toggle="tab"
                        class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                        Duties
                        <span class="underline"></span>

                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#total" data-bs-toggle="tab" tabindex="-1">
                        Total
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content ">
                <div class="tab-pane fade show active " id="roster" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-4" placeholder="Search ">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive align-middle">
                        <table id="rosterTable"
                            class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="">
                                <tr>
                                    <th class="px-5 align-middle" nowrap="nowrap">Date</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">Detail</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">Service</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">PLN - Star Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">ACT - Star Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">PLN - Release Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">ACT - Release Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">Break Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">RMKS</th>

                                </tr>

                            </thead>
                            <tbody>


                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="office" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-4" placeholder="Search ">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive align-middle">
                        <table id="officeDutiesTable"
                            class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5">Duty</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">Service</th>
                                    <th class="px-5">Shift</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Duration</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Duration</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5">Signature</th>
                                    <th class="px-5">Date</th>


                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="tab-pane fade " id="total" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-4" placeholder="Search ">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive align-middle">
                        <table id="totalDutiesTable"
                            class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="">
                                <tr>
                                    <th colspan="">Total Office Duties Planned Hours</th>
                                    <th colspan="">Total Office Duties Actual Hours</th>
                                    <th colspan="">Total Planned Hours</th>
                                    <th colspan="">Total Actual Hours</th>
                                    <th colspan="">Total Total Planned Hours</th>
                                    <th colspan="">Total Total Actual Hours</th>
                                    <th colspan="">Normal Hours</th>
                                    <th colspan="">Night Shift (NS)</th>
                                    <th colspan="">Weekend (WE)</th>
                                    <th colspan="">Public Holiday (PH)</th>


                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="tab-pane fade " id="daily" role="tabpanel" aria-labelledby="flightsTab-tab">
                    Daily
                </div>
                <div class="tab-pane fade " id="monthly" role="tabpanel" aria-labelledby="flightsTab-tab">
                    Monthly
                </div>
                <div class="tab-pane fade " id="yearly" role="tabpanel" aria-labelledby="flightsTab-tab">

                    Yearly
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
//         document.addEventListener("DOMContentLoaded", function () {
//     const tab = document.querySelector('[href="#rosters-hours"]');
//  console.log(tab);
//     tab.addEventListener("shown.bs.tab", function () {
//         console.log("tab");
//         loadDutiesData();
//     });
// });
    document.addEventListener("DOMContentLoaded", function() {
        const yearSelect = document.getElementById("yearSelect");
        const monthSelect = document.getElementById("monthSelect");
        const periodSelect = document.getElementById("periodSelect");
        const fromToRadio = document.getElementById("fromToRadio");
        const fromDate = document.getElementById("from_date");
        const toDate = document.getElementById("to_date");
        const fromToRadioyear = document.getElementById("fromToRadioyear");

        fromToRadioyear.addEventListener("change", function() {
            if (fromToRadioyear.checked) {
                console.log("radioyear");
                fromToRadio.checked = false;
                yearSelect.disabled = false;

                // Disable From/To fields
                fromDate.disabled = true;
                toDate.disabled = true;
                $('#from_date').val('');
                $('#to_date').val('');

                monthSelect.disabled = false;
                periodSelect.disabled = false;
            } else {
                console.log("dateyear");

                fromDate.disabled = false;
                toDate.disabled = false;
            }
        });
        fromToRadio.addEventListener("change", function() {
            if (fromToRadio.checked) {

                yearSelect.value = "";
                yearSelect.disabled = true;


                monthSelect.disabled = true;
                periodSelect.disabled = true;
                $('#monthSelect').val('');
                $('#periodSelect').val('');

                fromDate.disabled = false;
                toDate.disabled = false;
            } else {
                $('#from_date').val('');
                $('#to_date').val('');
                monthSelect.disabled = false;
                periodSelect.disabled = false;
            }
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const periodSelect = document.getElementById('periodSelect');

        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth() + 1;
        const currentDay = currentDate.getDate();

        yearSelect.value = currentYear;
        monthSelect.value = currentMonth;

        function updatePeriodOptions(selectedYear, selectedMonth) {
            periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';

            const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

            const monthlyOption = document.createElement('option');
            monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
            monthlyOption.textContent = 'Monthly';
            periodSelect.appendChild(monthlyOption);

            const biMonthly1Option = document.createElement('option');
            biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${selectedMonth}`;
            biMonthly1Option.textContent = 'Bi-Monthly 1-15';
            periodSelect.appendChild(biMonthly1Option);

            const biMonthly2Option = document.createElement('option');
            biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`;
            biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
            periodSelect.appendChild(biMonthly2Option);

            if (selectedYear === currentYear && selectedMonth === currentMonth) {
                if (currentDay <= 15) {
                    biMonthly1Option.selected = true;
                } else {
                    biMonthly2Option.selected = true;
                }
            }
        }


        yearSelect.addEventListener('change', function() {
            const selectedYear = parseInt(this.value) || currentYear;
            const selectedMonth = parseInt(monthSelect.value) || currentMonth;
            updatePeriodOptions(selectedYear, selectedMonth);
        });

        monthSelect.addEventListener('change', function() {
            const selectedMonth = parseInt(this.value) || currentMonth;
            const selectedYear = parseInt(yearSelect.value) || currentYear;
            updatePeriodOptions(selectedYear, selectedMonth);
        });

        updatePeriodOptions(currentYear, currentMonth);
    });

    $(document).ready(function() {
        $('#dateRangeForm').submit(function(e) {
            e.preventDefault();

            var year = $('#yearSelect').val();
            var month = $('#monthSelect').val();
            var period = $('#periodSelect').val();
            var formDate = $('#from_date').val();
            var toDate = $('#to_date').val();

            // Get form data
            var formData = {
                from_date: formDate,
                to_date: toDate,
                year: year,
                month: month,
                period: period
            };


            // Trigger data reload on tab click
            loadDutiesData(formData);
            loadTotalData(formData);

        });

        function loadDutiesData(formData) {
            if ($.fn.DataTable.isDataTable('#rosterTable')) {
                $('#rosterTable').DataTable().destroy(); // Destroy previous instance if it exists
            }
            $('#rosterTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },
                ajax: {
                    url: '/get-profile-roster-duties',
                    type: 'GET',
                    data: formData,
                    dataSrc: '', // Use this if your response is just the array
                    error: function(xhr, status, error) {
                        console.error('Error fetching duties data:', error);
                    }
                },
                columns: [{
                        data: 'date',
                        class: 'text-center'
                    },
                    {
                        data: 'detail',
                        class: 'text-center'
                    },
                    {
                        data: 'airline',
                        class: 'text-center'
                    },
                    {
                        data: 'service',
                        class: 'text-center'
                    },
                    {
                        data: 'pln_start_datetime',
                        class: 'text-center'
                    },
                    {
                        data: 'act_start_datetime',
                        class: 'text-center'
                    },
                    {
                        data: 'pln_release_datetime',
                        class: 'text-center'
                    },
                    {
                        data: 'act_release_datetime',
                        class: 'text-center'
                    },
                    {
                        data: 'break_time',
                        class: 'text-center'
                    },
                    {
                        data: 'rmks',
                        class: 'text-center'
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    // Check if the act_start_datetime indicates "Day Off"
                    if (data.act_start_datetime === 'Day Off') {
                        $(row).addClass('day-off'); // Add class for Day Off
                    }
                    // Check if the act_start_datetime indicates "On Leave"
                    else if (data.act_start_datetime === 'On Leave') {
                        $(row).addClass('on-leave'); // Add class for On Leave
                    }
                }
            });

        }


        function loadTotalData(formData) {
            $('a[href="#total"]').on('shown.bs.tab', function() {

                if ($.fn.DataTable.isDataTable('#totalDutiesTable')) {
                    $('#totalDutiesTable').DataTable()
                        .destroy(); // Destroy previous instance if it exists
                }

                $('#totalDutiesTable').DataTable({
                    ajax: {
                        url: '/get-total-roster-hours',
                        type: 'GET',
                        data: formData,
                        error: function(xhr, status, error) {
                            console.error('Error fetching total duties data:', error);
                        }
                    },
                    columns: [{
                            data: 'total_office_planned_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'total_office_actual_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'total_roster_planned_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'total_roster_actual_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'total_planned_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'total_actual_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'normal_hours',
                            class: 'text-center'
                        },
                        {
                            data: 'night_shift',
                            class: 'text-center'
                        },
                        {
                            data: 'weekend',
                            class: 'text-center'
                        },
                        {
                            data: 'public_holiday',
                            class: 'text-center'
                        }
                    ]
                });

            });
        }
    });
</script>
