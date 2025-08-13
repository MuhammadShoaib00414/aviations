<div class="card my-2">
    <form id="expiryReportForm">
        <div class="card-body py-3 px-5">
            <div class="row">
                <div class="col-lg-2 col-sm-6">
                    <label class="w-95px ps-2 mb-0">Airport</label>
                    <select class="input rounded h-25px" id="exp_rep_airport_id" name="exp_rep_airport_id[]"
                        data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                        multiple="multiple">
                        <option value="select-all">Select All</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}" data-icao="{{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Department</label>
                    <select class="input rounded h-25px" id="exp_rep_department_id" name="exp_rep_department_id[]"
                        multiple="multiple" data-close-on-select="false" data-allow-clear="true"
                        data-placeholder="Select Department">
                        <option value="select-all">Select All</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Position</label>
                    <select class="input rounded h-25px" id="exp_position_id" name="position_id[]" multiple="multiple"
                        data-close-on-select="false" data-allow-clear="true" data-placeholder="Select Position">
                        <option value="select-all" data-department="select-all">Select All</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" data-name=" {{ $position->name }}"
                                data-department="{{ $position->department_id }}">
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end">
                <button type="button" id="ExpRepReset"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                    Reset
                    <i class="fa-refresh  fa-solid"></i> </button>
                <button type="submit"
                    class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Search
                    <i class="fa-search  fa-solid"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<ul class="nav nav-tabs nav-line-tabs mb-3 ps-5" role="tablist">
    @can('Daily Reminder View')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" data-period="today" href="#dailyReminder" data-bs-toggle="tab"
                class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
                Daily Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('7 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="7days" href="#7daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                7 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('14 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="14days" href="#14daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                14 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('30 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="30days" href="#30daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                30 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('60 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="60days" href="#60daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                60 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('90 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="90days" href="#90daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                90 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan
</ul>
<div class="tab-content">
    @can('Daily Reminder View')
        <div class="tab-pane expiry-pane fade show active" id="dailyReminder" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="dailyReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5 align-middle">No</th>
                            <th class="px-5 align-middle">Picture</th>
                            <th class="px-5 align-middle text-nowrap">First Name</th>
                            <th class="px-5 align-middle text-nowrap">Last Name</th>
                            <th class="px-5 align-middle text-nowrap">User Status</th>
                            <th class="px-5 align-middle">Station</th>
                            <th class="px-5 align-middle">License</th>
                            <th class="px-5 align-middle">Expiry Date</th>
                            <th class="px-5 align-middle">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('7 Days Reminder View')
        <div class="tab-pane expiry-pane  fade" id="7daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="7daysReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5">Picture</th>
                            <th class="align-middle px-5">First Name</th>
                            <th class="align-middle px-5">Last Name</th>
                            <th class="align-middle px-5">User Status</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">License</th>
                            <th class="align-middle px-5">Expiry Date</th>
                            <th class="align-middle px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('14 Days Reminder View')
        <div class="tab-pane expiry-pane fade" id="14daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="14daysReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5">Picture</th>
                            <th class="align-middle px-5">First Name</th>
                            <th class="align-middle px-5">Last Name</th>
                            <th class="align-middle px-5">User Status</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">License</th>
                            <th class="align-middle px-5">Expiry Date</th>
                            <th class="align-middle px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('30 Days Reminder View')
        <div class="tab-pane expiry-pane fade" id="30daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab"
            id="30daysReminderTable">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="30daysReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5">Picture</th>
                            <th class="align-middle px-5">First Name</th>
                            <th class="align-middle px-5">Last Name</th>
                            <th class="align-middle px-5">User Status</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">License</th>
                            <th class="align-middle px-5">Expiry Date</th>
                            <th class="align-middle px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('60 Days Reminder View')
        <div class="tab-pane expiry-pane fade" id="60daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="60daysReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5">Picture</th>
                            <th class="align-middle px-5">First Name</th>
                            <th class="align-middle px-5">Last Name</th>
                            <th class="align-middle px-5">User Status</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">License</th>
                            <th class="align-middle px-5">Expiry Date</th>
                            <th class="align-middle px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('90 Days Reminder View')
        <div class="tab-pane expiry-pane fade" id="90daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1">
                    <div class="d-flex justify-content-end exportBtns me-5">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive">
                <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="90daysReminderTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5">Picture</th>
                            <th class="align-middle px-5">First Name</th>
                            <th class="align-middle px-5">Last Name</th>
                            <th class="align-middle px-5">User Status</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">License</th>
                            <th class="align-middle px-5">Expiry Date</th>
                            <th class="align-middle px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    @endcan

</div>

@push('scripts')
    <script>
        $(document).ready(function() {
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


            $('#exp_rep_airport_id').select2({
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


            $('#exp_rep_airport_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });


            $('#exp_rep_airport_id').on('change', function() {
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



            function ExpiryReportinitSelect2() {
                MultiSelect2('#exp_rep_department_id');
                MultiSelect2('#exp_position_id');
            }
            ExpiryReportinitSelect2();


            const allPositions = $('#exp_position_id option').clone();

            $('#exp_rep_department_id').on('change', function() {
                const departmentIds = $(this).val();

                if (departmentIds && departmentIds.length > 0) {
                    const filteredPositions = allPositions.filter(function() {
                        return departmentIds.includes($(this).attr('data-department')) || $(this)
                            .val() === "";
                    });

                    $('#exp_position_id')
                        .html(filteredPositions)
                        .val("")
                        .trigger('change');
                } else {

                    $('#exp_position_id')
                        .html(allPositions)
                        .val("")
                        .trigger('change');
                }
            });



            const initializedTables = new Set();

            function InitializeDataTable(element, period = 'today') {

                if ($.fn.DataTable.isDataTable(element)) {
                    $(element).DataTable().destroy();
                    initializedTables.delete(element);
                }

                const table = $(element).DataTable({
                    language: {
                        info: "Showing _START_ to _END_ records",
                        infoEmpty: "No records available",
                        infoFiltered: "",
                    },
                    serverSide: true,
                    processing: true,
                    searching: true,
                    paging: true,
                    scrollX: true,
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 4,
                    },
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Export-Report",
                            filename: 'Export-Report_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Export-Report"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Export-Report",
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
                    pageLength: 50,
                    lengthMenu: [10, 25, 50, 100, 500],
                    order: [
                        [0, 'asc']
                    ],
                    ajax: {
                        url: "{{ route('hr.expiry-report-data') }}",
                        type: "POST",
                        data: function(d) {
                            d.exp_airport_id = $('#exp_rep_airport_id').val() || '';
                            d.department_id = $('#exp_rep_department_id').val();
                            d.position_id = $('#exp_position_id').val();
                            d._token = $('meta[name="csrf-token"]').attr('content');
                            d.period = period;
                        },
                        dataFilter: function(response) {
                            const json = JSON.parse(response);
                            if (json.error) {
                                $('#flash-message-container').html(json.flasher);
                                return JSON.stringify({
                                    draw: json.draw,
                                    recordsTotal: 0,
                                    recordsFiltered: 0,
                                    data: [],
                                    error: json.error
                                });
                            }
                            return response;
                        },
                        error: function(xhr) {
                            table.clear().draw();
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.flasher) {
                                    $('#flash-message-container').html(response.flasher);
                                }
                            } catch (e) {
                                console.error('Error parsing response:', e);
                            }
                        }
                    },
                    columns: [{
                            data: null,
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'profile_image',
                            name: 'profile_image'
                        },
                        {
                            data: 'first_name',
                            name: 'first_name'
                        },
                        {
                            data: 'last_name',
                            name: 'last_name'
                        },
                        {
                            data: 'user_status',
                            name: 'user_status'
                        },
                        {
                            data: 'station',
                            name: 'station'
                        },
                        {
                            data: 'license',
                            name: 'license'
                        },
                        {
                            data: 'expiry_date',
                            name: 'expiry_date'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                    ],
                    initComplete: function() {
                        initializedTables.add(element);

                        const tableApi = table; // for clarity

                        // Find the parent tab-pane for this table
                        const parentTab = $(element).closest('.tab-pane');

                        // Hook export buttons inside this pane only
                        parentTab.find('.exportCsvSummary').on('click', function() {
                            tableApi.button('.buttons-csv').trigger();
                        });

                        parentTab.find('.exportExcelSummary').on('click', function() {
                            tableApi.button('.buttons-excel').trigger();
                        });

                        parentTab.find('.exportPdfSummary').on('click', function() {
                            tableApi.button('.buttons-pdf').trigger();
                        });

                        parentTab.find('.copyToClipboardSummary').on('click', function() {
                            tableApi.button('.buttons-copy').trigger();
                        });

                        const $scrollBody = parentTab.find('.dataTables_scrollBody').first();
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                     drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
            }
            // Initialize Datatable when tab is activated
            // $(document).on('click', 'a[href="#Expiry-Reports"]', function() {
            //     setTimeout(function() {
            //         InitializeDataTable("#dailyReminderTable", 'daily');
            //     }, 50);
            // });

            $(document).on('click', '.ExpiryReportTabBtn', function() {

                var TableId = $(this).attr('href');
                var period = $(this).data('period');

                if (!initializedTables.has(`${TableId}Table`)) {
                    InitializeDataTable(`${TableId}Table`, period);
                }
            })

            $('#expiryReportForm').on('submit', function(e) {
                e.preventDefault();

                const activeTab = $('.expiry-pane.active').attr('id');
                const activeTabTable = `#${activeTab}Table`;
                const activePeriod = $(`.ExpiryReportTabBtn[href="#${activeTab}"]`).data('period');
                initializedTables.forEach(tableSelector => {

                    if (tableSelector === activeTabTable) {
                        InitializeDataTable(tableSelector, activePeriod);
                    } else {
                        if ($.fn.DataTable.isDataTable(tableSelector)) {
                            $(tableSelector).DataTable().destroy();
                            $(`${tableSelector} tbody`).empty();
                            initializedTables.delete(tableSelector);
                        }
                    }
                });

                $(document).on('click', '#ExpRepReset', function() {
                    $('#expiryReportForm')[0].reset();
                    $('#exp_rep_airport_id').val('').trigger('change');
                    $('#exp_rep_department_id').val('').trigger('change');
                    $('#exp_position_id').val('').trigger('change');


                    initializedTables.forEach(tableSelector => {
                        if ($.fn.DataTable.isDataTable(tableSelector)) {
                            let table = $(tableSelector).DataTable();
                            table.destroy();
                            $(`${tableSelector} tbody`).empty();
                            initializedTables.delete(tableSelector);


                        }
                    });
                });
                if (!initializedTables.has(`${activeTab}Table`)) {
                    InitializeDataTable(`${activeTab}`, activePeriod);
                    initializedTables.add(activeTabTable);

                }
            });
        })
    </script>
@endpush
