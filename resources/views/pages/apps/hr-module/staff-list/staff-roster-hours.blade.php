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
<ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
    {{-- @can('General Info Not Available') --}}
    @can('Rosters / Hours Duties View')
        <li class="nav-item-inner ms-1" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="dutiesTabId"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active"
                href="#dutiesTab">
                {{ __('Duties') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Rosters / Hours Reports View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="reportTabId"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" href="#reportTab">
                {{ __('Report') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    {{-- @endcan --}}
    @can('Rosters / Hours Not Available View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="notAvailabletab"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                href="#not_available_for_work">
                {{ __('Not Available') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('Rosters / Hours Day Off View')
        <li class="nav-item-inner ms-3" role="presentation" id="daysOffTab">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" href="#daysOff">
                {{ __('Days Off') }}
                <span class="underline"></span>
            </a>

        </li>
    @endcan
    @can('Rosters / Hours Attendance View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a id="AttendanceTabLink" role="tab" aria-selected="false" data-bs-toggle="tab" href="#attendance2"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative">
                {{ __('Attendance') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
</ul>

<div class="tab-content">
    {{-- @can('General Info Not Available') --}}
    @can('Rosters / Hours Duties View')
        <div class="tab-pane fade show active" id="dutiesTab" aria-labelledby="dutiesTabId">
            @include('pages.apps.hr-module.staff-list.profile.duties.duties')
        </div>
    @endcan

    @can('Rosters / Hours Reports View')
        <div class="tab-pane fade" id="reportTab" aria-labelledby="reportTabId">
            <div class="row">
                <div class="col-xl-12">

                    <div class="card p-5">
                        <form id="dateRangeForm">
                            <div class="row ps-1">
                                <div class="col  ">
                                    <div>
                                        <label class=" fs-7 my-0 ms-2">Period</label>
                                    </div>
                                    <div class="d-flex">
                                        <select id="periodSelect" class="input rounded h-25px">
                                            <option value="" selected disabled>Select Period</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col ">
                                    <div>
                                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                                    </div>
                                    <?php
                                    $currentYear = date('Y');
                                    ?>
                                    <div class="d-flex">
                                        <input type="radio" name="dateToggle"
                                            class="form-check-input w-18px h-15px mt-2 me-3" id="fromToRadioyear" checked>
                                        <select name="year" id="yearSelect" class="input rounded h-25px">
                                            <option value="" selected disabled>Select Year</option>
                                            @for ($year = $currentYear; $year >= $currentYear - 2; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col ps-lg-10">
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

                                <div class="col">
                                    <div>
                                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                                    </div>
                                    <div class="d-flex">
                                        {{-- <input class="form-check-input w-18px h-15px mt-1-3" id="from_checkbox"
                                    type="radio"> --}}
                                        <input type="radio" name="dateToggle"
                                            class="form-check-input w-18px h-15px mt-2" id="fromToRadio">
                                        <input class="datetimepicker-input  input  rounded h-25px ms-2"
                                            id="ros_date_from">
                                    </div>
                                </div>
                                <div class="col ps-lg-10">
                                    <label class="my-0 ms-2">To </label>
                                    <input class="datetimepicker-input input  rounded h-25px" id="ros_date_to">
                                </div>
                                <div class="col mt-3">
                                    <button type="submit"
                                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px rosterBtn float-end me-0">
                                        Search
                                        <i class="fa-search  fa-solid"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <ul class="nav nav-tabs nav-line-tabs mb-3 ps-1" role="tablist">
                            <li class="nav-item-inner" role="presentation">
                                <a role="tab" aria-selected="true" href="#roster" data-bs-toggle="tab"
                                    class="active nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 mt-2">
                                    Duties
                                    <span class="underline"></span>

                                </a>
                            </li>
                            <li class="nav-item-inner ms-2" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 mt-2"
                                    role="tab" aria-selected="false" href="#total" data-bs-toggle="tab"
                                    tabindex="-1">
                                    Total
                                    <span class="underline"></span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content ">
                            <div class="tab-pane fade show active " id="roster" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                <div class="row">
                                    <div class="col mt-1 m-t-1">
                                        <div class="d-flex justify-content-end exportBtns">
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
                                                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                                        Clipboard</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                                                        Excel</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to
                                                        CSV</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to
                                                        PDF</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="data-table table-responsive align-middle">
                                    <table id="rosterTable" class="table tableStandard mt-2 align-middle">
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
                                    <div class="col mt-1 m-t-1">
                                        <div class="d-flex justify-content-end exportBtns">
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
                                <div class="data-table table-responsive align-middle">
                                    <table id="officeDutiesTable" class="table tableStandard mt-2 align-middle">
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
                                    <div class="col mt-1 m-t-1">
                                        <div class="d-flex justify-content-end exportBtns">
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
                                                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                                                        Clipboard</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to
                                                        Excel</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to
                                                        CSV</button>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to
                                                        PDF</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="data-table table-responsive align-middle">
                                    <table id="totalDutiesTable" class="table tableStandard mt-2 align-middle">
                                        <thead class="">
                                            <tr>
                                                <th class="align-middle text-nowrap px-5">Total Office Duties Planned Hours
                                                </th>
                                                <th class="align-middle text-nowrap px-5">Total Office Duties Actual Hours
                                                </th>
                                                <th class="align-middle text-nowrap px-5">Total Planned Hours</th>
                                                <th class="align-middle text-nowrap px-5">Total Actual Hours</th>
                                                <th class="align-middle text-nowrap px-5">Total Total Planned Hours</th>
                                                <th class="align-middle text-nowrap px-5">Total Total Actual Hours</th>
                                                <th class="align-middle text-nowrap px-5">Normal Hours</th>
                                                <th class="align-middle text-nowrap px-5">Night Shift (NS)</th>
                                                <th class="align-middle text-nowrap px-5">Weekend (WE)</th>
                                                <th class="align-middle text-nowrap px-5">Public Holiday (PH)</th>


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
        </div>
    @endcan

    {{-- @endcan --}}
    @can('Rosters / Hours Not Available View')
        <div class="tab-pane fade" id="not_available_for_work" aria-labelledby="notAvailabletab">
            @include('pages.apps.hr-module.staff-list.profile.not_work_days', [
                'employeenotavailability' => $employeenotavailability,
                'employeenotavailabilityDate' => $employeenotavailabilityDate,
            ])
        </div>
    @endcan

    @can('Rosters / Hours Day Off View')
        <div class="tab-pane fade" id="daysOff" aria-labelledby="daysOffTab">
            <form method="POST" action="{{ route('hr.update.days.off') }}" >
                @csrf
                @php
                    $offDays = $day_off?->off_days ?? []; // If $day_off is null, $offDays will be an empty array.
                @endphp

                <div class="card-body">

                    <div class="row ps-10">
                        <div class="col-lg-2 col-sm-6 fw-bolder">Preferred Days Off</div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Monday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Monday" class="h-15px w-15px"
                                {{ in_array('Monday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Tuesday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Tuesday" class="h-15px w-15px"
                                {{ in_array('Tuesday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Wednesday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Wednesday" class="h-15px w-15px"
                                {{ in_array('Wednesday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Thursday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Thursday" class="h-15px w-15px"
                                {{ in_array('Thursday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Friday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Friday" class="h-15px w-15px"
                                {{ in_array('Friday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Saturday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Saturday" class="h-15px w-15px"
                                {{ in_array('Saturday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row ps-10 mt-4">
                        <div class="col-lg-2 col-sm-6">Sunday</div>
                        <div class="col-1">
                            <input type="checkbox" name="days[]" value="Sunday" class="h-15px w-15px"
                                {{ in_array('Sunday', $offDays) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <input type="hidden" name="employee_id" id="employee_id" value="{{ $userDetail->id }}">
                    <input type="hidden" name="user_profile" value="day_off">

                    @can('Rosters / Hours Day Off Create')
                        <div class="col-lg-12 text-end">
                            <input type="submit" value="{{ __('Save Changes') }}" class="submitButton submitButton-green"
                                style="width: 8rem !important">
                        </div>
                    @endcan


                </div>

            </form>
        </div>
    @endcan
    @can('Rosters / Hours Attendance View')
        <div class="tab-pane fade" id="attendance2" role="tabpanel" aria-labelledby="AttendanceTabLink">
            <div class="card-body p-5">
                @include('pages.apps.hr-module.staff-list.profile.attendence2')
            </div>
        </div>
    @endcan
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
        const fromDate = document.getElementById("ros_date_from");
        const toDate = document.getElementById("ros_date_to");
        const fromToRadioyear = document.getElementById("fromToRadioyear");

        fromToRadioyear.addEventListener("change", function() {
            if (fromToRadioyear.checked) {
                console.log("radioyear");
                fromToRadio.checked = false;
                yearSelect.disabled = false;

                // Disable From/To fields
                fromDate.disabled = true;
                toDate.disabled = true;
                $('#ros_date_from').val('');
                $('#ros_date_to').val('');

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
                $('#ros_date_from').val('');
                $('#ros_date_to').val('');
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
            var formDate = $('#ros_date_from').val();
            var toDate = $('#ros_date_to').val();


            // Get form data
            var formData = {
                from_date: formDate,
                to_date: toDate,
                year: year,
                month: month,
                period: period,
                staff_id: {{ $edit_user_id }}
            };


            // Trigger data reload on tab click
            loadDutiesData(formData);
            loadTotalData(formData);

        });
        var rosterHoursDuties; // Declare globally

        function loadDutiesData(formData) {
            if ($.fn.DataTable.isDataTable('#rosterTable')) {
                $('#rosterTable').DataTable().destroy(); // Destroy previous instance if it exists
            }
            rosterHoursDuties = $('#rosterTable').DataTable({ // Assign to global variable
                processing: true,
                serverSide: false,
                searching: true,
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
                    leftColumns: 3
                },
                initComplete: function() {
                    const $tableWrapper = $('#rosterTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Roster-Hours-Duties",
                        filename: 'Roster-Hours-Duties_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Roster-Hours-Duties"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Roster-Hours-Duties",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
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
                        class: 'text-start'
                    },
                    {
                        data: 'detail',
                        class: 'text-start'
                    },
                    {
                        data: 'airline',
                        class: 'text-start'
                    },
                    {
                        data: 'service',
                        class: 'text-start'
                    },
                    {
                        data: 'pln_start_datetime',
                        class: 'text-center'
                    },
                    {
                        data: 'act_start_datetime',
                        class: 'text-start'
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
                        class: 'text-start'
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    if (data.act_start_datetime === 'Day Off') {
                        $(row).addClass('day-off');
                    } else if (data.act_start_datetime === 'On Leave') {
                        $(row).addClass('on-leave');
                    }
                }
            });
        }

        // Ensure that rosterHoursDuties is initialized before the export buttons are clicked
        $('.exportCsv').on('click', function() {
            if (rosterHoursDuties) {
                rosterHoursDuties.button('.buttons-csv').trigger();
            } else {
                console.error("DataTable is not initialized yet.");
            }
        });

        $('.exportExcel').on('click', function() {
            if (rosterHoursDuties) {
                rosterHoursDuties.button('.buttons-excel').trigger();
            } else {
                console.error("DataTable is not initialized yet.");
            }
        });

        $('.exportPdf').on('click', function() {
            if (rosterHoursDuties) {
                rosterHoursDuties.button('.buttons-pdf').trigger();
            } else {
                console.error("DataTable is not initialized yet.");
            }
        });

        $('.copyToClipboard').on('click', function() {
            if (rosterHoursDuties) {
                rosterHoursDuties.button('.buttons-copy').trigger();
            } else {
                console.error("DataTable is not initialized yet.");
            }
        });

        var rosterHoursTotal;

        function loadTotalData(formData) {
            $('a[href="#total"]').on('shown.bs.tab', function() {

                if ($.fn.DataTable.isDataTable('#totalDutiesTable')) {
                    $('#totalDutiesTable').DataTable()
                        .destroy(); // Destroy previous instance if it exists
                }
                rosterHoursTotal = $('#totalDutiesTable').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    paging: true,
                    scrollX: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#totalDutiesTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    ajax: {
                        url: '/get-total-roster-hours',
                        type: 'GET',
                        data: formData,
                        error: function(xhr, status, error) {
                            console.error('Error fetching total duties data:', error);
                        }
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Total-Roster-Hours",
                            filename: 'Total-Roster-Hours_' + new Date().toISOString()
                                .slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Total-Roster-Hours"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Total-Roster-Hours",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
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
        // Export to CSV
        $('.exportCsv2').on('click', function() {
            rosterHoursTotal.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            rosterHoursTotal.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            rosterHoursTotal.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            rosterHoursTotal.button('.buttons-copy').trigger();
        });

    });
</script>
