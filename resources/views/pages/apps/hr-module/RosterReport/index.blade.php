<x-default-layout>
    @section('title')
        Roster Report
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

        .loader-overlay {
            text-align: center;
            position: fixed;
            z-index: 100000;
            height: 100vh;
            width: 100%;
            top: 0px;
            left: 0;
            display: none;

        }

        .plane-animation {
            width: 85px;
            padding: 17px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: #3378b9;
            --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
            -webkit-mask: var(--_m);
            mask: var(--_m);
            -webkit-mask-composite: source-out;
            mask-composite: subtract;
            animation: l3 1s infinite linear;
            margin: auto;
            position: relative;
            top: 10%;
        }

        @keyframes l3 {
            to {
                transform: rotate(1turn)
            }
        }

        #RosterTable_wrapper tbody tr {
            height: 32px !important;
        }
    </style>
    <div id="plane-loader" class="loader-overlay">
        <div class="plane-animation"></div>
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-225px">Roster Report</a></li>
            </ul>
        </div>
    </div>
    <div class="tab-pane fade show active" id="ListView" role="tabpanel">
        <form id="filterForm">
            <div class="card my-2">
                <div class="card-body py-3 px-5">
                    <div class="row">
                        <h4 class="text-muted">Filter Criteria</h4>
                        <hr class="m-0">
                        <div class="col-lg-2 mt-4  ">
                            <label class="ms-2 mb-0">Department</label>

                            <select class="input rounded h-25px" id="department" name="department[]" multiple="multiple"
                                data-allow-clear="true" data-close-on-select="false"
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
                                data-close-on-select="false" data-placeholder="Select Station" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($handling as $codes)
                                    <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mt-4  ">
                            <label class="ms-2 mb-0">Employee</label>
                            <select class="input rounded h-25px" id="employee_id" name="employee_id[]"
                                data-close-on-select="false" data-placeholder="Select Employee" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->name }}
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
                        <div class="col-lg-2 col-sm-6 mt-4  ">
                            <div>
                                <label class="fhrLabel fs-7 my-0 ms-9">Year</label>
                            </div>
                            <?php
                            $currentYear = date('Y');
                            ?>
                            <div class="d-flex">
                                <input class="form-check-input w-17px h-15px mt-1 radio-filter1 me-2" type="radio"
                                    name="filterOption" id="exportradio1" value="YearMonth">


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
                    <div class="row">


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
                    </div>
                </div>
                <div class="card-footer p-3">
                    <div class="col-sm-12 mt-1 ">
                        <div class="d-flex justify-content-end">
                            <button {{-- id="exportButton" --}} type="button" data-bs-toggle="modal"
                                data-bs-target="#directExport"
                                class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                                <span class="me-5">Direct Export</span>
                                <i class="ki-duotone ki-exit-up fs-2 text-light">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </button>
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
        <div class="nav nav-tabs nav-line-tabs ps-5" role="tablist" id="monthButtonsContainer">
        </div>
        <div class="tab-contant">
            <div class="tab-pane fade show active" id="january">
                <div class="row mt-2">
                    <div class="col mt-1 ">
                        <div class="d-flex justify-content-end exportBtns pe-5">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
    <div class="modal fade" id="directExport" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Direct Export
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-lg-2 mt-4  ">
                            <label class="ms-2 mb-0">Department</label>

                            <select class="input rounded h-25px" id="export_department" name="export_department[]"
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
                            <select class="input rounded h-25px" id="export_airport" name="export_airport[]"
                                data-close-on-select="false" data-placeholder="Select Station"
                                data-allow-clear="true" multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($handling as $codes)
                                    <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mt-4  ">
                            <label class="ms-2 mb-0">Employee</label>
                            <select class="input rounded h-25px" id="export_employee_id" name="export_employee_id[]"
                                data-close-on-select="false" data-placeholder="Select Employee" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ">
                            <div>
                                <label class="fhrLabel fs-7 my-0 ms-lg-9">From</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="radio" name="ExportfilterOption"
                                    class="form-check-input radio-filter w-17px  h-15px mt-1-3" id="ExportFromTo"
                                    value="FromToDate">
                                <input type="text" class="datepicker input rounded h-25px ms-2"
                                    id="ExportFromDate">
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4   ">
                            <label class="fhrLabel my-0 ms-2">To </label>
                            <input type="text" class="datepicker input rounded h-25px" id="ExportToDate">
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4  ">
                            <div>
                                <label class="fhrLabel fs-7 my-0 ms-9">Year</label>
                            </div>
                            <?php
                            $currentYear = date('Y');
                            ?>
                            <div class="d-flex">
                                <input class="form-check-input w-17px h-15px mt-1 radio-filter1 me-2" type="radio"
                                    name="ExportfilterOption" id="exportRadio2" value="YearMonth">


                                <select name="year" id="ExportYearSelect" class="input rounded multiselect h-25px"
                                    multiple>
                                    @for ($year = $currentYear; $year >= $currentYear - 3; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>

                            </div>
                        </div>
                        <div class="col-lg-2 mt-4  ">
                            <label class="ms-2 mb-0">Status</label>
                            <select class="input rounded h-25px" id="ExportStatusSelect" name="export_status">
                                <option value="approved">Approved</option>
                                <option value="approved-pending">Approved & Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">


                        <div class="col-lg-2 col-sm-6 mt-4  ">
                            <div>
                                <label class="fhrLabel fs-7 my-0 ms-2">Month</label>
                            </div>
                            <div class="d-flex">
                                <div id="selectContainer6" class="input-container content"
                                    style="display: none; width: 100%">
                                    <select id="ExportYearSelect1" class="input rounded h-25px" disabled>
                                        <option>Select</option>
                                    </select>
                                </div>
                                <div id="selectContainer5" class="input-container content" style="width: 100%">
                                    <select name="export_month[]" id="ExportMonthSelect"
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
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="exportButton2" type="button"
                        class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                        <span class="me-5">Export</span>
                        <i class="ki-duotone ki-exit-up fs-2 text-light">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            let employees = @json($employees);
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
                function AirportSelect2(element) {
                    $(element).select2({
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

                        if (selectedOptions > 0) {
                            $select.next('span.select2').find('ul').html(
                                `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                            );
                        } else {
                            $select.next('span.select2').find('ul').html('');
                        }
                    });
                }

                AirportSelect2('#airport');
                AirportSelect2('#export_airport');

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

                MultiSelect2('#department');
                MultiSelect2('#employee_id')
                MultiSelect2('#export_employee_id')
                MultiSelect2('#export_department');

                $(document).on('change', '#department', function() {
                    const selectedDepartments = $(this).val();
                    const selectedAirports = $('#airport').val();
                    let filteredEmployees = employees;

                    if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all') &&
                        selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            const departmentMatch = selectedDepartments.includes(employee.department_id
                                ?.toString());
                             
                            const airportMatch = selectedAirports.includes(employee.airport_id
                                ?.toString());
                            return departmentMatch && airportMatch;
                        });


                    } else if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            return selectedDepartments.includes(employee.department_id?.toString());
                        });
                    }

                    const $employeeSelect = $('#employee_id');
                    const previousSelection = $employeeSelect.val() || [];

                    $employeeSelect.empty();

                    $employeeSelect.append(
                        `<option value="select-all" class="department-select">Select All</option>`
                    );

                    if (selectedDepartments.length > 0) {
                        filteredEmployees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    } else {
                        employees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    }


                    MultiSelect2('#employee_id')
                    $employeeSelect.val(previousSelection).trigger('change');
                });

                $(document).on('change', '#airport', function() {
                     const selectedAirports = $(this).val() ;
                    const selectedDepartments = $('#department').val();
                    let filteredEmployees = employees;

                    if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all') &&
                        selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            const departmentMatch = selectedDepartments.includes(employee.department_id
                                ?.toString());
                             
                            const airportMatch = selectedAirports.includes(employee.airport_id
                                ?.toString());
                            return departmentMatch && airportMatch;
                        });


                    } else if (selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            return selectedAirports.includes(employee.airport_id?.toString());
                        });
                    }

                    const $employeeSelect = $('#employee_id');
                    const previousSelection = $employeeSelect.val() || [];

                    $employeeSelect.empty();

                    $employeeSelect.append(
                        `<option value="select-all" class="department-select">Select All</option>`
                    );

                    if (selectedAirports.length > 0) {
                        filteredEmployees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    } else {
                        employees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    }


                    MultiSelect2('#employee_id')
                    $employeeSelect.val(previousSelection).trigger('change');
                });


                $(document).on('change', '#export_department', function() {
                    const selectedDepartments = $(this).val();
                    const selectedAirports = $('#export_airport').val();
                    let filteredEmployees = employees;

                    if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all') &&
                        selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            const departmentMatch = selectedDepartments.includes(employee.department_id
                                ?.toString());
                             
                            const airportMatch = selectedAirports.includes(employee.airport_id
                                ?.toString());
                            return departmentMatch && airportMatch;
                        });


                    } else if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            return selectedDepartments.includes(employee.department_id?.toString());
                        });
                    }

                    const $employeeSelect = $('#export_employee_id');
                    const previousSelection = $employeeSelect.val() || [];

                    $employeeSelect.empty();

                    $employeeSelect.append(
                        `<option value="select-all" class="department-select">Select All</option>`
                    );

                    if (selectedDepartments.length > 0) {
                        filteredEmployees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    } else {
                        employees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    }


                    MultiSelect2('#export_employee_id')
                    $employeeSelect.val(previousSelection).trigger('change');
                });

                $(document).on('change', '#export_airport', function() {
                     const selectedAirports = $(this).val() ;
                    const selectedDepartments = $('#export_department').val();
                    let filteredEmployees = employees;

                    if (selectedDepartments.length > 0 && !selectedDepartments.includes('select-all') &&
                        selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            const departmentMatch = selectedDepartments.includes(employee.department_id
                                ?.toString());
                             
                            const airportMatch = selectedAirports.includes(employee.airport_id
                                ?.toString());
                            return departmentMatch && airportMatch;
                        });


                    } else if (selectedAirports.length > 0 && !selectedAirports.includes('select-all')) {
                        filteredEmployees = employees.filter(employee => {
                            return selectedAirports.includes(employee.airport_id?.toString());
                        });
                    }

                    const $employeeSelect = $('#export_employee_id');
                    const previousSelection = $employeeSelect.val() || [];

                    $employeeSelect.empty();

                    $employeeSelect.append(
                        `<option value="select-all" class="department-select">Select All</option>`
                    );

                    if (selectedAirports.length > 0) {
                        filteredEmployees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    } else {
                        employees.forEach(employee => {
                            $employeeSelect.append(
                                `<option value="${employee.id}" class="department-select">${employee.name}</option>`
                            );
                        });
                    }


                    MultiSelect2('#export_employee_id')
                    $employeeSelect.val(previousSelection).trigger('change');
                });

                function DateAndYearFilter(monthSelectElement, yearSelectElement, fromDateElement, toDateElement,
                    DateRadioElement, YearRadioElement) {
                    // Year And Month Filter Here
                    document.addEventListener("DOMContentLoaded", function() {
                        const monthSelect = document.querySelector(monthSelectElement);
                        const yearSelect = document.querySelector(yearSelectElement);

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
                    $(fromDateElement).prop('disabled', true);
                    $(toDateElement).prop('disabled', true);
                    $(yearSelectElement).multiselect('disable');
                    $(yearSelectElement).multiselect('rebuild');
                    $(monthSelectElement).multiselect('disable');
                    $(monthSelectElement).multiselect('rebuild');

                    $(DateRadioElement).on('change', function() {
                        if ($(this).is(':checked')) {
                            $(fromDateElement).prop('disabled', false);
                            $(toDateElement).prop('disabled', false);

                            $(yearSelectElement).prop('disabled', true);
                            $(yearSelectElement).multiselect('disable');
                            $(yearSelectElement).multiselect('reset');
                            $(yearSelectElement).multiselect('reload');



                            $(monthSelectElement).prop('disabled', true);
                            $(monthSelectElement).multiselect('disable');
                            $(monthSelectElement).multiselect('reset');
                            $(monthSelectElement).multiselect('reload');
                        }
                    });

                    $(YearRadioElement).on('change', function() {
                        if ($(this).is(':checked')) {

                            $(yearSelectElement).prop('disabled', false);
                            $(yearSelectElement).multiselect('enable');
                            $(yearSelectElement).multiselect('reload');


                            $(monthSelectElement).prop('disabled', false);
                            $(monthSelectElement).multiselect('enable');
                            $(monthSelectElement).multiselect('reload');

                            $(fromDateElement).prop('disabled', true);
                            $(toDateElement).prop('disabled', true);

                            $(fromDateElement).val('');
                            $(toDateElement).val('');
                        }
                    });
                }

                DateAndYearFilter('#monthSelect', '#yearSelect', '#fromDate', '#toDate', '#fromTo', '#exportradio1')
                DateAndYearFilter('#ExportMonthSelect', '#ExportYearSelect', '#ExportFromDate', '#ExportToDate',
                    '#ExportFromTo', '#exportRadio2')



                $('#exportButton2').on('click', function() {
                    const departments = $('#export_department').val();
                    const airports = $('#export_airport').val();
                    const employees = $('#export_employee_id').val();
                    const fromDate = $('#ExportFromDate').val();
                    const toDate = $('#ExportToDate').val();
                    const year = $('#ExportYearSelect').val();
                    const month = $('#ExportMonthSelect').val();
                    const status = $('#ExportStatusSelect').val();
                    const filterOption = $("input[name='ExportfilterOption']:checked").val();


                    if (filterOption !== undefined && filterOption !== null && filterOption !== '') {
                        if (filterOption === 'FromToDate') {
                            if (fromDate === '' || toDate === '') {
                                alert('Please select both From Date and To Date.');
                                return;
                            }
                        } else if (filterOption === 'YearMonth') {
                            if ((year === null || year.length === 0) ||
                                (month === null || month.length === 0)) {
                                alert('Please select both Year(s) and Month(s).');
                                return;
                            }
                        }
                    } else {
                        alert('Please select a filter option.');
                        return;
                    }


                    const params = new URLSearchParams();

                    // if (departments) params.append('departments_ids', departments);
                    if (departments && departments.length) {
                        departments.forEach(department => params.append('departments_ids[]',
                            department)); // Append each department

                    }
                    if (airports && airports.length) {
                        airports.forEach(airport => params.append('airport_iata_code[]',
                            airport)); // Append each airport
                    }
                    if (fromDate) params.append('fromDate', fromDate);
                    if (toDate) params.append('toDate', toDate);
                    if (year) params.append('year[]', year);
                    if (month) params.append('months[]', month);
                    if (status) params.append('status', status);
                    params.append('period', "monthly");
                    params.append('departments', departments);
                    params.append('airports', airports);
                    params.append('employees', employees);
                    params.append('filterOption', $("input[name='ExportfilterOption']:checked").val());


                    window.location.href = `/export-to-excel-Roster?${params.toString()}`;
                });








                // Tab Click Function Here

                function RosterTable() {

                    if ($.fn.DataTable.isDataTable('#RosterTable')) {
                        $('#RosterTable').DataTable().destroy();
                    }

                    $("#RosterTable").DataTable({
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
                        order: [
                            [0, 'asc']
                        ],
                        columnDefs: [{
                            targets: 1,
                            orderable: true,
                            type: 'data-attribute',
                        }],
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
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


                // Update Table Head Here

                function loadMonthButtonsAndThead() {
                    document.getElementById('plane-loader').style.display = 'flex';

                    let data = {
                        filterOption: $("input[name='filterOption']:checked").val(),
                        fromDate: $('#fromDate').val(),
                        department: $("#department").val(),
                        station: $("#airport").val(),
                        employee: $("#employee_id").val(),
                        status: $("#status").val(),
                        toDate: $('#toDate').val(),
                        year: $('#yearSelect').val(),
                        months: $('#monthSelect').val(),
                        period: "monthly",
                    };

                    $('#monthButtonsContainer').html('');
                    $('#tableContainer').html('');

                    $.ajax({
                        url: '{{ route('hr.rosterReportData') }}',
                        type: 'GET',
                        data: data,
                        success: function(response) {
                            $('#monthButtonsContainer').html('');
                            $('#monthButtonsContainer').html(response['monthButtonsHtml']);
                            $('#tableContainer').html('');
                            $('#tableContainer').html(response['table']);

                            RosterTable();

                            document.getElementById('plane-loader').style.display = 'none';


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


                    document.getElementById('plane-loader').style.display = 'flex';

                    let data = {
                        department: $("#department").val(),
                        station: $("#airport").val(),
                        fromDate: $('#fromDate').val(),
                        employee: $("#employee_id").val(),
                        toDate: $('#toDate').val(),
                        status: $("#status").val(),
                        SelectedMonth: month,
                        SelectedYear: year,
                        period: "monthly",
                        filterOption: $("input[name='filterOption']:checked").val(),
                    }

                    $('#tableContainer').html('');

                    $.ajax({
                        url: '{{ route('hr.rosterReportData') }}',
                        type: 'GET',
                        data: data,
                        success: function(response) {

                            $('#tableContainer').html('');
                            $('#tableContainer').html(response['table']);

                            RosterTable();
                            document.getElementById('plane-loader').style.display = 'none';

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
                    loadMonthButtonsAndThead();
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

                    if ($.fn.DataTable.isDataTable('#RosterTable')) {
                        let table = $('#RosterTable').DataTable();
                        table.destroy();
                    }


                    $('#monthButtonsContainer').html('');
                    $('#tableContainer').html('');

                });

            })
        </script>
    @endpush

</x-default-layout>
