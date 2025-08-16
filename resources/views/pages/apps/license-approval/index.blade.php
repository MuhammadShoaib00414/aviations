<x-default-layout>
    @section('title')
        Licenses & Approvals
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep w-225px">Licenses & Approvals</a></li>
            </ul>
        </div>

    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('License List View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                        data-bs-toggle="tab" href="#tablist" aria-selected="true" role="tab" tabindex="-1">
                        List</button>
                </li>
            @endcan

            @can('License Airline View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" href="#tabairline" aria-selected="false" role="tab" tabindex="-1">
                        Airline</button>
                </li>
            @endcan

            @can('License Airport View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" href="#tabairport" aria-selected="false" role="tab" tabindex="-1">
                        Airport</button>
                </li>
            @endcan

            @can('License GSRM View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        data-bs-toggle="tab" href="#tabgsrm" aria-selected="false" role="tab" tabindex="-1">
                        {{ $logo->company_abbr ? $logo->company_abbr : $logo->company_name }}</button>
                </li>
            @endcan

            @can('License Others View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" href="#tabothers" aria-selected="false" role="tab" tabindex="-1">
                        Others</button>
                </li>
            @endcan


        </ul>
    </div>
    <div class="tab-content">
        @can('License List View')
            <div class="tab-pane fade show active " id="tablist" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row mt-2">
                    <div class="add-button col text-md-start">
                        @can('License List Create')
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Licenses & Approvals
                            </button>
                        @endcan
                    </div>
                    <div class="col mt-1 ">
                        <div class="d-flex justify-content-end exportBtns">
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel1">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv1">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf1">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive align-middle">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="licenceApprovalTable">
                        <thead class="h-20px">
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Abbr</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Type</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Airport</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Position</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Service</th>
                                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Notification</th>
                                <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                                <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                                <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                            <tr>
                                <th class="px-3">User</th>
                                <th class="px-3">Time</th>
                                <th class="px-3">User</th>
                                <th class="px-3">Time</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        @endcan
        {{-- Airline Index --}}
        <div class="tab-pane fade" id="tabairline" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="add-butto col text-md-start">
                    @can('License List Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Licenses & Approvals
                        </button>
                    @endcan
                </div>
                <div class="col-sm-6 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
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
                                <button class="menu-link px-3 tableExportBtns 1copyToClipboard1">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 1exportExcel1">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 1exportCsv1">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 1exportPdf1">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="airlineTable">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Abbr</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Type</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Position</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Service</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Notification</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                            <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                        <tr>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        {{-- Airport Index --}}
        <div class="tab-pane fade" id="tabairport" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                @can('License List Create')
                    <div class="add-butto col text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Licenses & Approvals
                        </button>
                    </div>
                @endcan
                <ul class="nav nav-tabs nav-line-tabs ps-8" role="tablist">
                    @foreach ($handling as $index => $airport)
                        <li class="nav-item-inner ms-{{ $index === 0 ? '0' : '3' }}" role="presentation">
                            <a role="tab" aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                href="#tabInnerAirport" data-bs-toggle="tab" id="airport_tab_{{ $airport->id }}"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center {{ $index === 0 ? 'active' : '' }}">
                                {{ $airport->iata_code }}
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="col-sm-12 col-lg-12 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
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
                                <button class="menu-link px-3 tableExportBtns 2copyToClipboard1">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 2exportExcel1">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 2exportCsv1">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 2exportPdf1">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="airportTable">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Abbr</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Type</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Airport</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Position</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Service</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Notification</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                            <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                        <tr>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        {{-- Other Index --}}
        <div class="tab-pane fade" id="tabothers" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                @can('License List Create')
                    <div class="add-butto col text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Licenses & Approvals
                        </button>
                    </div>
                @endcan
                <div class="col-sm-6 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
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
                                <button class="menu-link px-3 tableExportBtns 3copyToClipboard1">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 3exportExcel1">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 3exportCsv1">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 3exportPdf1">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="otherTypeTable">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Abbr</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Type</th>
                            {{-- <th class="text-center align-middle text-nowrap px-5" rowspan="2">Airport</th> --}}
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Position</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Service</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Notification</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                            <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                        <tr>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        {{-- GSRM Index --}}
        <div class="tab-pane fade" id="tabgsrm" role="tabpanel">
            <div class="row mt-2">
                @can('License List Create')
                    <div class="add-butto col text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Licenses & Approvals
                        </button>
                    </div>
                @endcan
                <div class="col-sm-6 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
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
                                <button class="menu-link px-3 tableExportBtns 4copyToClipboard1">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 4exportExcel1">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 4exportCsv1">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 4exportPdf1">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="gsrmTable">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Abbr</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Type</th>
                            {{-- <th class="text-center align-middle text-nowrap px-5" rowspan="2">Airport</th> --}}
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Position</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Service</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Notification</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                            <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                            <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                        <tr>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                            <th class="px-3">User</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- GSRM data rows will go here -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="modal fade" id="addNewLicenseModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Licenses & Approvals
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <form id="approvalLicenceForm">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" id="name" autocomplete="off"
                                        class="input rounded h-25px">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Abbr</label>
                                <div class="input-group">
                                    <input required type="text" name="abbr" id="abbr" autocomplete="off"
                                        class="input rounded h-25px abbr">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Type</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" data-control="select2" id="type"
                                        name="type">
                                        <option value="" selected disabled>Select</option>
                                        @can('License Airline Create')
                                            <option value="airline">Airline</option>
                                        @endcan
                                        @can('License Airport Create')
                                            <option value="airport">Airport</option>
                                        @endcan
                                        @can('License GSRM Create')
                                            <option
                                                value="{{ $logo->company_abbr ? $logo->company_abbr : $logo->company_name }}">
                                                {{ $logo->company_abbr ? $logo->company_abbr : $logo->company_name }}
                                            </option>
                                        @endcan
                                        @can('License Others Create')
                                            <option value="others">Others</option>
                                        @endcan
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-7" id="Airport_container" style="display: none;">
                                <label class="w-225px">Airport</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" id="airport" name="airport_iata_code[]"
                                        data-close-on-select="false" data-placeholder="Select Airport"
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
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <div class="">
                                    <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox"
                                        id="positionCheckBox">
                                </div>
                                <label class="w-200px ms-2 text-dark ">Required for Positions</label>
                                <div class="input-group">
                                    <select class="input rounded" id="position_id" name="position_id[]" multiple>
                                        <option value="" disabled>Select Positions</option>
                                        <!-- Options will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="col-sm-12 d-flex mt-7">
                                <div class="">
                                    <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox"
                                        id="serviceCheckBox">
                                </div>
                                <label class="w-200px ms-2 text-dark ">Required for Service</label>
                                <div class="input-group">
                                    <select class="input rounded" id="service_id" name="service_id[]"
                                        multiple="multiple">
                                        <option value="" disabled>Select Services</option>
                                        <!-- Options will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Send Notification</label>
                                <div class="input-group">
                                    <input class="w-15px w-15px border-dark border-opacity-50" type="checkbox"
                                        id="notificationCheckBox">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-3">
                    <button type="button" id="submitlicenseform"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    {{-- Edit License Modal --> --}}
    <div class="modal fade" id="editLicenseModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Licenses & Approvals
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <form id="editApprovalLicenseForm">
                        <input type="hidden" id="license_id">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" id="edit_name" autocomplete="off"
                                        class="input rounded">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Abbr</label>
                                <div class="input-group">
                                    <input required type="text" name="abbr" id="edit_abbr" autocomplete="off"
                                        class="input rounded abbr">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Type</label>
                                <div class="input-group">
                                    <select class="input rounded" data-control="select2" id="edit_type"
                                        name="type">
                                        <option value="" selected disabled>Select</option>
                                        @can('License Airline Create')
                                            <option value="airline">Airline</option>
                                        @endcan
                                        @can('License Airport Create')
                                            <option value="airport">Airport</option>
                                        @endcan
                                        @can('License GSRM Create')
                                            <option
                                                value="{{ $logo->company_abbr ? $logo->company_abbr : $logo->company_name }}">
                                                {{ $logo->company_abbr ? $logo->company_abbr : $logo->company_name }}
                                            </option>
                                        @endcan
                                        @can('License Others Create')
                                            <option value="others">Others</option>
                                        @endcan
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-7" id="Airport_container2" style="display: none;">
                                <label class="w-225px">Airport</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" id="edit_airport" name="airport_iata_code[]"
                                        data-close-on-select="false" data-placeholder="Select Airport"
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
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <div class=" ">
                                    <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox"
                                        id="edit_positionCheckBox">
                                </div>
                                <label class="w-200px text-dark ms-2">Required for Positions</label>
                                <div class="input-group">
                                    <select class="input rounded" id="edit_position_id" name="position_id[]"
                                        multiple>
                                        <option value="" disabled>Select Positions</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <div class=" ">
                                    <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox"
                                        id="edit_serviceCheckBox">
                                </div>
                                <label class="w-200px text-dark ms-2">Required for Service</label>
                                <div class="input-group">
                                    <select class="input rounded" id="edit_service_id" name="service_id[]" multiple>
                                        <option value="" disabled>Select Services</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-225px">Send Notification</label>
                                <div class="input-group">
                                    <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox"
                                        id="edit_notificationCheckBox">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-3">
                    <button type="button" id="updateLicenceForm"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    </div>



    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.abbr').forEach(function(input) {
                    input.addEventListener('input', function() {
                        this.value = this.value.toUpperCase();
                    });
                });
            });
            document.addEventListener("DOMContentLoaded", function() {
                const urlParams = new URLSearchParams(window.location.search);
                const selectedAirport = urlParams.get("selected_airport");
                // Step 1: Open the "Airport" Tab First
                const airportTabButton = document.querySelector('.nav-link.top-button[href="#tabairport"]');
                if (airportTabButton && selectedAirport) {
                    setTimeout(() => {
                        airportTabButton.click();
                    }, 2000)
                }
                // Step 2: After Opening "Airport" Tab, Select the Correct IATA Tab
                if (selectedAirport) {
                    setTimeout(() => {
                        document.querySelectorAll(".nav-link.subNav").forEach((tab) => {
                            if (tab.textContent.trim() === selectedAirport) {
                                tab.click();
                            }
                        });
                    }, 500);
                }
            });
            $(document).ready(function() {
                $('#Airport_container').hide(); // Ensure it's hidden initially
                $('#Airport_container2').hide(); // Ensure it's hidden initially
                $
                $('#type', ).change(function() {
                    if ($(this).val() === 'airport') {
                        $('#Airport_container').addClass('d-flex').fadeIn();
                    } else {
                        $('#Airport_container').fadeOut(function() {
                            $(this).removeClass('d-flex'); // Add it back if needed
                        });
                    }
                });

                $('#edit_type', ).change(function() {
                    if ($(this).val() === 'airport') {
                        $('#Airport_container2').addClass('d-flex').fadeIn();
                    } else {
                        $('#Airport_container2').fadeOut(function() {
                            $(this).removeClass('d-flex'); // Add it back if needed
                        });
                    }
                });
            });
        </script>
        <script>
            // $(document).ready(function() {
            //     $('#type').change(function() {
            //         if ($(this).val() === 'airport') {
            //             $('#Airport_container').show();
            //         } else {
            //             $('#Airport_container').hide();
            //         }
            //     });
            // });

            $(document).ready(function() {
                $('#airport').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportSelection,
                    closeOnSelect: false
                });
                $('#edit_airport').select2({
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

                $('#edit_airport').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });


                $('#edit_airport').on('change', function() {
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
            });
            $(document).ready(function() {
                $('#position_id').select2({
                    placeholder: "Select Positions",
                    width: '100%',
                    dropdownParent: $("#addNewLicenseModal"),
                    closeOnSelect: false,
                });

                $('#service_id').select2({
                    placeholder: "Select Services",
                    width: '100%',
                    dropdownParent: $("#addNewLicenseModal"),
                    closeOnSelect: false,
                });

                $(document).on('click', '#addNewLicense', function() {
                    $("#addNewLicenseModal").modal("show");
                    $('#approvalLicenceForm [data-control="select2"]').select2({
                        dropdownParent: "#addNewLicenseModal"
                    });
                });

                var licenceapprovaltable = $('#licenceApprovalTable').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "License-Approval",
                            filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "License-Approval"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "License-Approval",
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
                    reportName: "Export Airline Handling Airports",
                    pageLength: 500,
                    scrollX: true,
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(1, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    },
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#licenceApprovalTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 3,
                    },
                    ajax: "{{ url('/admin/licence-approval') }}",
                    "columns": [{
                            "data": "DT_RowIndex",
                            "orderable": true,
                        },
                        {
                            "data": "name",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "abbr",
                            "class": "text-nowrap",
                            render: function(data, type, row) {
                                return data ? data.toUpperCase() : "-";
                            }
                        },
                        {
                            "data": "type",
                            "class": "text-nowrap",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "airport_name",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "position_name",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "service_name",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "notification",
                            class: "text-nowrap px-5 text-center",
                            render: function(data, type, row) {
                                if (data === 1) {
                                    return '<span class="badge badge-light-success">Yes</span>';
                                } else {
                                    return '<span class="badge badge-light-danger">No</span>';
                                }
                            }
                        },
                        {
                            "data": "created_by",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "created_by_time",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "updated_by",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "updated_by_time",
                            "class": "text-nowrap"
                        },
                        {
                            "data": null,
                            "class": "text-nowrap text-center",
                            "orderable": false,
                            "searchable": false,

                            "render": function(data, type, row) {
                                var editBtnId = 'editLicense_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;
                                var action = '';

                                // Permissions passed from Blade as JavaScript variables
                                var canEdit = @json(auth()->user()->can('License List Edit'));
                                var canDelete = @json(auth()->user()->can('License List Delete'));


                                if (canEdit) {
                                    action += '<button id="' + editBtnId +
                                        '" class="w-45px rounded-start editBtn editLicense" data-id="' +
                                        row.id + '">Edit</button>';
                                }

                                if (canDelete) {
                                    action += '<button id="' + deleteBtnId +
                                        '" class="w-45px rounded-end deleteBtn deleteLicense" data-id="' +
                                        row.id + '">Delete</button>';
                                }

                                return action;
                            }
                        }


                    ],

                    // order: [[1, 'ASC']] // Initial sorting
                });
                // Export to CSV
                $('.exportCsv1').on('click', function() {
                    licenceapprovaltable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel1').on('click', function() {
                    licenceapprovaltable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf1').on('click', function() {
                    licenceapprovaltable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard1').on('click', function() {
                    licenceapprovaltable.button('.buttons-copy').trigger();
                });

                let isTableInitialized = false;
                $('body').on('shown.bs.tab', 'button[data-bs-toggle="tab"][href="#tabairline"]', function() {
                    if (!isTableInitialized) {
                        isTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#airlineTable')) {
                            $('#airlineTable').DataTable().destroy();
                        }
                        console.log('initialize');
                        AirlineLicenseTable();
                    }
                });

                function AirlineLicenseTable() {
                    if ($.fn.DataTable.isDataTable('#airlineTable')) {
                        $('#airlineTable').DataTable().destroy();
                    }
                    // Show Airline Type Index
                    var airlinetable = $('#airlineTable').DataTable({
                        processing: true,
                        serverSide: false,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        reportName: "Export Airline Handling Airports",
                        pageLength: 500,

                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#airlineTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        dom: 'lfrtip',
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "License-Approval",
                                filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "License-Approval"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "License-Approval",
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
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(1, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 3,
                        },

                        ajax: "{{ url('/airline-index') }}",


                        "columns": [{
                                "data": "DT_RowIndex",
                                "orderable": false,
                            },
                            {
                                "data": "name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "abbr",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "type",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5 text-center",
                                render: function(data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },

                            {
                                "data": "created_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "created_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by_time",
                                "class": "text-nowrap"
                            },

                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;

                                    var action = '';

                                    var canEdit = @json(auth()->user()->can('License Airline Edit'));
                                    var canDelete = @json(auth()->user()->can('License Airline Delete'));


                                    if (canEdit) {
                                        action += '<button id="' + editBtnId +
                                            '" class="w-45px rounded-start editBtn editLicense" data-id="' +
                                            row.id + '">Edit</button>';
                                    }

                                    if (canDelete) {
                                        action += '<button id="' + deleteBtnId +
                                            '" class="w-45px rounded-end deleteBtn deleteLicense" data-id="' +
                                            row.id + '">Delete</button>';
                                    }

                                    return action;

                                }

                            }

                        ],

                        // order: [[1, 'ASC']] // Initial sorting
                    });
                    // Export to CSV
                    $('.1exportCsv1').on('click', function() {
                        airlinetable.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.1exportExcel1').on('click', function() {
                        airlinetable.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.1exportPdf1').on('click', function() {
                        airlinetable.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.1copyToClipboard1').on('click', function() {
                        airlinetable.button('.buttons-copy').trigger();
                    });
                }

                let isAirportTableInitialized = false;
                $('body').on('shown.bs.tab', 'button[data-bs-toggle="tab"][href="#tabairport"]', function() {
                    if (!isAirportTableInitialized) {
                        isAirportTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#airportTable')) {
                            $('#airportTable').DataTable().destroy();
                        }
                        console.log('initialize');
                        loadAirportData('FRA');
                    }
                });

                function loadAirportData(iataCode) {
                    $('#airportTable').DataTable().destroy();
                    // Show Airport Type Index
                    var airporttable = $('#airportTable').DataTable({
                        processing: true,
                        serverSide: false,
                        searching: true,
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(1, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        enableExport: true,
                        paging: true,
                        initComplete: function() {
                            const $tableWrapper = $('#airportTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "License-Approval",
                                filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "License-Approval"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "License-Approval",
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
                        reportName: "Export Airline Handling Airports",
                        pageLength: 500,

                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 3,
                        },
                        ajax: {
                            url: "{{ url('/airport-index') }}",
                            data: {
                                selected_airport: iataCode
                            } // Pass selected airport to backend
                        },
                        // ajax: "{{ url('/airport-index') }}",
                        // data: {
                        //     selected_airport: iataCode
                        // },


                        "columns": [{
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data": "name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "abbr",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "type",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "airport_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5 text-center",
                                render: function(data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },
                            {
                                "data": "created_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "created_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,


                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;

                                    var action = '';


                                    var canEdit = @json(auth()->user()->can('License Airport Edit'));
                                    var canDelete = @json(auth()->user()->can('License Airport Delete'));


                                    if (canEdit) {
                                        action += '<button id="' + editBtnId +
                                            '" class="w-45px rounded-start editBtn editLicense" data-id="' +
                                            row.id + '">Edit</button>';
                                    }

                                    if (canDelete) {
                                        action += '<button id="' + deleteBtnId +
                                            '" class="w-45px rounded-end deleteBtn deleteLicense" data-id="' +
                                            row.id + '">Delete</button>';
                                    }

                                    return action;

                                }
                            }

                        ],

                        // order: [[1, 'ASC']] // Initial sorting
                    });
                }

                // Handle tab click event
                $('.subNav').on('click', function() {
                    let iataCode = $(this).text().trim(); // Get selected airport code
                    loadAirportData(iataCode);
                });
                // Export to CSV
                $('.2exportCsv1').on('click', function() {
                    airporttable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.2exportExcel1').on('click', function() {
                    airporttable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.2exportPdf1').on('click', function() {
                    airporttable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.2copyToClipboard1').on('click', function() {
                    airporttable.button('.buttons-copy').trigger();
                });

                let isOthersTableInitialized = false;
                $('body').on('shown.bs.tab', 'button[data-bs-toggle="tab"][href="#tabothers"]', function() {
                    if (!isOthersTableInitialized) {
                        isOthersTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#otherTypeTable')) {
                            $('#otherTypeTable').DataTable().destroy();
                        }
                        console.log('initialize');
                        loadOthersTableData();
                    }
                });

                function loadOthersTableData() {
                    var othertypetable = $('#otherTypeTable').DataTable({
                        processing: true,
                        serverSide: false,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        reportName: "Export Other Airports Data",
                        pageLength: 500,
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 3,
                        },
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(1, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },

                        initComplete: function() {
                            const $tableWrapper = $('#otherTypeTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "License-Approval",
                                filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "License-Approval"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "License-Approval",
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
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',

                        ajax: "{{ url('/otherType-index') }}",

                        "columns": [{
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data": "name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "abbr",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "type",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5 text-center",
                                render: function(data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },

                            {
                                "data": "created_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "created_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;

                                    var action = '';


                                    var canEdit = @json(auth()->user()->can('License Others Edit'));
                                    var canDelete = @json(auth()->user()->can('License Others Delete'));


                                    if (canEdit) {
                                        action += '<button id="' + editBtnId +
                                            '" class="w-45px rounded-start editBtn editLicense" data-id="' +
                                            row.id + '">Edit</button>';
                                    }

                                    if (canDelete) {
                                        action += '<button id="' + deleteBtnId +
                                            '" class="w-45px rounded-end deleteBtn deleteLicense" data-id="' +
                                            row.id + '">Delete</button>';
                                    }

                                    return action;

                                }
                            }

                        ],

                        // order: [[1, 'ASC']] // Initial sorting
                    });
                }
                //Show otherTypeTable Index

                // Export to CSV
                $('.3exportCsv1').on('click', function() {
                    othertypetable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.3exportExcel1').on('click', function() {
                    othertypetable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.3exportPdf1').on('click', function() {
                    othertypetable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.3copyToClipboard1').on('click', function() {
                    othertypetable.button('.buttons-copy').trigger();
                });

                let isGSRMTableInitialized = false;
                $('body').on('shown.bs.tab', 'button[data-bs-toggle="tab"][href="#tabgsrm"]', function() {
                    if (!isGSRMTableInitialized) {
                        isGSRMTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#gsrmTable')) {
                            $('#gsrmTable').DataTable().destroy();
                        }
                        console.log('initialize');
                        loadGSRMTableData();
                    }
                });
                // Show GSRM Type Index
                function loadGSRMTableData() {
                    var gsrmtable = $('#gsrmTable').DataTable({
                        processing: true,
                        serverSide: false,
                        searching: true,
                        enableExport: true,
                        scrollX: true,
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(1, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        paging: true,
                        reportName: "Export GSRM Airports",
                        pageLength: 500,
                        initComplete: function() {
                            const $tableWrapper = $('#gsrmTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $(
                                '.dataTables_scrollBody') // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "License-Approval",
                                filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "License-Approval"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "License-Approval",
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
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 3,
                        },
                        ajax: "{{ url('/gsrm-index') }}",

                        "columns": [{
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data": "name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "abbr",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "type",
                                "class": "text-nowrap",
                                render: function(data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5 text-center",
                                render: function(data, type, row) {
                                    return data === 1 ?
                                        '<span class="badge badge-light-success">Yes</span>' :
                                        '<span class="badge badge-light-danger">No</span>';
                                }
                            },
                            {
                                "data": "created_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "created_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "updated_by_time",
                                "class": "text-nowrap"
                            },
                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;

                                    var action = '';

                                    var canEdit = @json(auth()->user()->can('License GSRM Edit'));
                                    var canDelete = @json(auth()->user()->can('License GSRM Delete'));


                                    if (canEdit) {
                                        action += '<button id="' + editBtnId +
                                            '" class="w-45px rounded-start editBtn editLicense" data-id="' +
                                            row.id + '">Edit</button>';
                                    }

                                    if (canDelete) {
                                        action += '<button id="' + deleteBtnId +
                                            '" class="w-45px rounded-end deleteBtn deleteLicense" data-id="' +
                                            row.id + '">Delete</button>';
                                    }

                                    return action;
                                }
                            }
                        ],
                        // "order": [1, 'asc'] // Initial sorting
                    });
                }

                // Export to CSV
                $('.4exportCsv1').on('click', function() {
                    gsrmtable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.4exportExcel1').on('click', function() {
                    gsrmtable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.4exportPdf1').on('click', function() {
                    gsrmtable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.4copyToClipboard1').on('click', function() {
                    gsrmtable.button('.buttons-copy').trigger();
                });

                $('#positionCheckBox').on('change', function() {
                    if ($(this).is(':checked')) {
                        $.ajax({
                            type: 'GET',
                            url: '/get-positions', // Adjust the URL for your backend route
                            success: function(response) {
                                let positionSelect = $('#position_id');
                                positionSelect.empty(); // Clear previous options
                                positionSelect.append();

                                response.positions.forEach(function(position) {
                                    positionSelect.append('<option value="' + position.id +
                                        '">' + position.name + '</option>');
                                });

                                // Reinitialize Select2 after content change
                                positionSelect.select2({
                                    width: '100%',
                                    closeOnSelect: false,
                                });

                            },
                            error: function(xhr, status, error) {
                                console.error('Failed to fetch positions:', error);
                            }
                        });
                    } else {
                        $('#position_id').empty().append(
                            '<option value="" disabled selected>Position</option>');
                        $('#position_id').select2();
                    }
                });
                $('#serviceCheckBox').on('change', function() {
                    if ($(this).is(':checked')) {
                        $.ajax({
                            type: 'GET',
                            url: '/get-services', // Adjust the URL for your backend route
                            success: function(response) {
                                let serviceSelect = $('#service_id');
                                serviceSelect.empty(); // Clear previous options
                                serviceSelect.append();

                                response.services.forEach(function(service) {
                                    serviceSelect.append('<option value="' + service.id +
                                        '">' + service.abbr + '</option>');
                                });

                                // Reinitialize Select2 after content change
                                serviceSelect.select2({
                                    width: '100%',
                                    closeOnSelect: false,
                                });
                            },
                            error: function(xhr, status, error) {
                                console.error('Failed to fetch services:', error);
                            }
                        });
                    } else {
                        $('#service_id').empty().append('<option value="" disabled selected>Service</option>');
                        $('#service_id').select2();
                    }
                });

                $('#submitlicenseform').on('click', function() {
                    const id = $('#license_id').val();
                    const name = $('#name').val();
                    const abbr = $('#abbr').val();
                    const type = $('#type').val();
                    const airportsIds = $('#airport').val();
                    const isPositionRequired = $('#positionCheckBox').is(':checked');
                    const isServiceRequired = $('#serviceCheckBox').is(':checked');
                    const notification = $('#notificationCheckBox').is(':checked');

                    // Collect selected values or empty arrays if not required
                    const positionIds = isPositionRequired ? $('#position_id').val() || [] : [];
                    const serviceIds = isServiceRequired ? $('#service_id').val() || [] : [];

                    const payload = {
                        name: name,
                        abbr: abbr,
                        type: type,
                        aiports_ids: airportsIds,
                        isPositionRequired: isPositionRequired,
                        position_id: positionIds,
                        isServiceRequired: isServiceRequired,
                        service_id: serviceIds,
                        notification: notification
                    };

                    const method = id ? 'PUT' : 'POST';
                    const url = '/license-approval/' + (id ? 'update/' + id : 'add');

                    $.ajax({
                        type: method,
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: JSON.stringify(payload),
                        contentType: 'application/json',
                        success: function(response) {
                            $("#approvalLicenceForm")[0].reset();
                            $('#position_id').val(null).trigger('change');
                            $('#service_id').val(null).trigger('change');
                            $('#positionCheckBox').prop('checked', false);
                            $('#serviceCheckBox').prop('checked', false);
                            $('#notificationCheckBox').prop('checked', false);


                            $('#addNewLicenseModal').modal('hide');
                            location.reload();
                        }

                    });
                });

                // Edit Licenses & Approvals

                $(document).on('click', '.editLicense', function() {
                    let id = $(this).data('id');

                    $.ajax({
                        url: '/license-approval/edit/' + id,
                        type: 'GET',
                        success: function(response) {
                            let license = response.license;

                            $('#license_id').val(license.id);
                            $('#edit_name').val(license.name);
                            $('#edit_abbr').val(license.abbr);
                            $('#edit_type').val(response.license.type).trigger('change');

                            // Set Airport select
                            if (response.license.airport_ids && response.license.airport_ids
                                .length > 0) {
                                $('#edit_airport').val(response.license.airport_ids).trigger(
                                    'change');
                                $('#Airport_container2').show();
                            } else {
                                $('#edit_airport').val(null).trigger('change');
                                $('#Airport_container2').hide();
                            }

                            // Fill and set positions
                            $('#edit_position_id').empty();
                            $.each(response.positions, function(i, pos) {
                                $('#edit_position_id').append(
                                    `<option value="${pos.id}">${pos.name}</option>`);
                            });
                            $('#edit_position_id').val(license.position_id).trigger('change');
                            $('#edit_positionCheckBox').prop('checked', license.position_id.length >
                                0);

                            // Fill and set services
                            $('#edit_service_id').empty();
                            $.each(response.services, function(i, svc) {
                                $('#edit_service_id').append(
                                    `<option value="${svc.id}">${svc.abbr}</option>`);
                            });
                            $('#edit_service_id').val(license.service_id).trigger('change');
                            $('#edit_serviceCheckBox').prop('checked', license.service_id.length >
                                0);

                            $('#edit_notificationCheckBox').prop('checked', license.notification ==
                                1);

                            initializeEditModalSelect2s();
                            $('#editLicenseModal').modal('show');
                        }
                    });
                });

                function initializeEditModalSelect2s() {
                    $('#edit_position_id').select2({
                        dropdownParent: $('#editLicenseModal'),
                        closeOnSelect: false,
                        width: '100%'
                    });

                    $('#edit_service_id').select2({
                        dropdownParent: $('#editLicenseModal'),
                        closeOnSelect: false,
                        width: '100%'
                    });
                }



                // Update Licence Data
                $('#updateLicenceForm').on('click', function() {
                    const id = $('#license_id').val();
                    const name = $('#edit_name').val();
                    const abbr = $('#edit_abbr').val();
                    const type = $('#edit_type').val();
                    const airport = $('#edit_airport').val();
                    const isPositionRequired = $('#edit_positionCheckBox').is(':checked');
                    const isServiceRequired = $('#edit_serviceCheckBox').is(':checked');
                    const notification = $('#edit_notificationCheckBox').is(':checked');

                    // Collect selected values or empty arrays if not required
                    const positionIds = isPositionRequired ? $('#edit_position_id').val() || [] : [];
                    const serviceIds = isServiceRequired ? $('#edit_service_id').val() || [] : [];

                    const payload = {
                        name: name,
                        abbr: abbr,
                        type: type,
                        airportids: airport,
                        isPositionRequired: isPositionRequired,
                        position_id: positionIds,
                        isServiceRequired: isServiceRequired,
                        service_id: serviceIds,
                        notification: notification
                    };

                    const method = id ? 'PUT' : 'POST';
                    const url = '/license-approval/' + (id ? 'update/' + id : 'add');

                    $.ajax({
                        type: method,
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: JSON.stringify(payload),
                        contentType: 'application/json',
                        success: function(response) {
                            $("#editApprovalLicenseForm")[0].reset();
                            $('#edit_position_id').val(null).trigger('change');
                            $('#edit_service_id').val(null).trigger('change');
                            $('#edit_positionCheckBox').prop('checked', false);
                            $('#edit_serviceCheckBox').prop('checked', false);
                            $('#edit_notificationCheckBox').prop('checked', false);

                            $('#editLicenseModal').modal('hide');
                        },
                    });
                    location.reload();
                });

                $(document).on('click', '.deleteLicense', function() {
                    var id = $(this).data('id');
                    var result = confirm("Are you sure you want to delete this Licenses & Approvals?");
                    if (result) {
                        $.ajax({
                            url: '/license-approval/delete/' + id,
                            type: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },

                        });
                        window.location.reload();
                    }

                });

            });
        </script>
    @endpush

</x-default-layout>
