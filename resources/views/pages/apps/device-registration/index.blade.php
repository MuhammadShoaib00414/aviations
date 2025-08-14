<x-default-layout>
    @section('title')
        Device Registration
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Device Registration</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        @can('Register Devices View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#RegisteredDevices" data-bs-toggle="tab" id="tab-registered"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                    tabindex="-1">Registered Devices
                    <span class="underline"></span>
                </a>
            </li>
        @endcan


        @can('Pending Devices View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#PendingDevices" data-bs-toggle="tab" id="tab-pending"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                    tabindex="-1">
                    Pending Devices
                    <span class="underline"></span>
                </a>
            </li>
        @endcan

        {{-- <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#TemporaryDevices" data-bs-toggle="tab" id="tab-temp"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                tabindex="-1">
                Temporary Registered
                <span class="underline"></span>
            </a>
        </li> --}}
        @can('Rejected Devices View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#RejectedDevices" data-bs-toggle="tab" id="tab-rejected"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                    tabindex="-1">
                    Rejected Devices
                    <span class="underline"></span>
                </a>
            </li>
        @endcan

    </ul>
    <div class="tab-content">
        @can('Register Devices View')
            <div class="tab-pane fade show active" id="RegisteredDevices" role="tabpanel">
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">

                    </div>
                    <div class="col-sm-5 mt-1 ">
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
                <!-- Device Data Table -->
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="devicesTable">
                        <thead class="h-20px">
                            <tr>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Status</th>
                                <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle px-5">By</th>
                                <th class="text-center align-middle px-5">Datetime</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

        @can('Pending Devices View')
            <div class="tab-pane fade" id="PendingDevices" role="tabpanel">
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">
                    </div>
                    <div class="col-sm-5 mt-1 ">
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Device Data Table -->
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="pendingDevicesTable">
                        <thead class="h-20px">
                            <tr>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                                <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle px-5">By</th>
                                <th class="text-center align-middle px-5">Datetime</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

        {{-- <div class="tab-pane fade" id="yyDevices" role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                </div>
                <div class="col-sm-5 mt-1 ">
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcel3">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsv3">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdf3">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard" id="temporaryDevicesTable">
                    <thead class="h-20px">
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Status</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5">By</th>
                            <th class="text-center align-middle px-5">Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div> --}}
        @can('Rejected Devices View')
            <div class="tab-pane fade" id="RejectedDevices" role="tabpanel">
                <div class="row mt-2">
                    <div class="col ms-0 searchCol">
                    </div>
                    <div class="col-sm-5 mt-1 ">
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard4">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel4">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv4">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf4">Export to PDF</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Device Data Table -->
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="rejectedDevicesTable">
                        <thead class="h-20px">
                            <tr>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                                <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle px-5">By</th>
                                <th class="text-center align-middle px-5">Datetime</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

    </div>
    <div class="modal fade" id="addNewDevice" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Device
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Staff</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Device Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Device Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editNewDevice" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Device
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Status</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>Active</option>
                                    <option>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Device Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Device Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="temporaryRegisterDevice" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Temporary Register Device
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">From</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">To</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Reason</label>
                            <div class="input-group">
                                <textarea required="" type="text" autocomplete="off" class="input rounded" value=""></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            let initializedTabs = {
                registered: false,
                pending: false,
                temporary: false,
                rejected: false
            };

            // Run the default one immediately on page load
            $(document).ready(function() {
                initializeDevicesTable(); // default
                initializedTabs.registered = true;
            });

            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('href');

                switch (target) {
                    case '#RegisteredDevices':
                        if (!initializedTabs.registered) {
                            initializeDevicesTable();
                            initializedTabs.registered = true;
                        }
                        break;
                    case '#PendingDevices':
                        if (!initializedTabs.pending) {
                            initializePendingDevicesTable();
                            initializedTabs.pending = true;
                        }
                        break;
                    case '#TemporaryDevices':
                        if (!initializedTabs.temporary) {
                            initializetemporaryDevicesTable();
                            initializedTabs.temporary = true;
                        }
                        break;
                    case '#RejectedDevices':
                        if (!initializedTabs.rejected) {
                            initializerejectedDevicesTable();
                            initializedTabs.rejected = true;
                        }
                        break;
                }
            });
            // $(window).on('load', function() {
            function initializeDevicesTable() {

                if ($.fn.DataTable.isDataTable('#devicesTable')) {
                    let table = $('#devicesTable').DataTable();
                    table.destroy();
                }

                devicesTable = $('#devicesTable').DataTable({
                    ajax: '/user-devices?status=approved',
                    processing: true,
                    serverSide: false,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    dom: 'lfrtip',
                    initComplete: function() {
                        const $tableWrapper = $('#devicesTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Registered-Devices",
                            filename: 'Registered-Devices_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Registered-Devices"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Registered-Devices",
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
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'user_name'
                        },
                        {
                            data: 'airport'
                        },
                        {
                            data: 'department'
                        },
                        {
                            data: 'position'
                        },
                        // {
                        //     data: 'device_fingerprint'
                        // },
                        {
                            data: 'device_name'
                        },
                        {
                            data: 'device_type'
                        },
                        {
                            data: 'device_status',
                            render: function(data, type, row) {
                                return `
                                @can('Register Devices Edit')
                                    <select class="input rounded w-100px assignedDropdown" data-id="${row.id}" name="assigned_by">
                                    <option disabled value="" ${!data ? 'selected' : ''}>Select</option>
                                    <option value="Active" ${data === 'Active' ? 'selected' : ''}>Active</option>
                                    <option value="Inactive" ${data === 'Inactive' ? 'selected' : ''}>Deactivate</option>
                                    </select>
                                @endcan
                            
                            `;
                            }
                        },
                        {
                            data: 'approved_by'
                        },
                        {
                            data: 'approved_at'
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                // Export to CSV
                $('.exportCsv1').on('click', function() {
                    devicesTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel1').on('click', function() {
                    devicesTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf1').on('click', function() {
                    devicesTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard1').on('click', function() {
                    devicesTable.button('.buttons-copy').trigger();
                });

            }


            function initializePendingDevicesTable() {

                if ($.fn.DataTable.isDataTable('#pendingDevicesTable')) {
                    let table = $('#pendingDevicesTable').DataTable();
                    table.destroy();
                }

                pendingDevicesTable = $('#pendingDevicesTable').DataTable({
                    ajax: '/user-devices?status=pending',
                    processing: true,
                    serverSide: false,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    dom: 'lfrtip',
                    initComplete: function() {
                        const $tableWrapper = $('#pendingDevicesTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Pending-Devices",
                            filename: 'Pending-Devices_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Pending-Devices"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Pending-Devices",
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
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'user_name'
                        },
                        {
                            data: 'airport'
                        },
                        {
                            data: 'department'
                        },
                        {
                            data: 'position'
                        },
                        {
                            data: 'device_name'
                        },
                        // {
                        //     data: 'device_fingerprint'
                        // },
                        {
                            data: 'device_type'
                        },
                        {
                            data: 'updated_by'
                        },
                        // { data: 'requested_at' },
                        {
                            data: 'approved_at'
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                // Export to CSV
                $('.exportCsv2').on('click', function() {
                    pendingDevicesTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel2').on('click', function() {
                    pendingDevicesTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf2').on('click', function() {
                    pendingDevicesTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard2').on('click', function() {
                    pendingDevicesTable.button('.buttons-copy').trigger();
                });
            }

            function initializetemporaryDevicesTable() {

                if ($.fn.DataTable.isDataTable('#temporaryDevicesTable')) {
                    let table = $('#temporaryDevicesTable').DataTable();
                    table.destroy();
                }

                temporaryDevicesTable = $('#temporaryDevicesTable').DataTable({
                    ajax: '/user-devices?status=temporary',
                    processing: true,
                    serverSide: false,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    dom: 'lfrtip',
                    initComplete: function() {
                        const $tableWrapper = $('#temporaryDevicesTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Temporary-Devices",
                            filename: 'Temporary-Devices_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Temporary-Devices"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Temporary-Devices",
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
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'user_name'
                        },
                        {
                            data: 'airport'
                        },
                        {
                            data: 'department'
                        },
                        {
                            data: 'position'
                        },
                        {
                            data: 'device_name'
                        },
                        // {
                        //     data: 'device_fingerprint'
                        // },
                        {
                            data: 'device_type'
                        },
                        {
                            data: 'updated_by'
                        },
                        {
                            data: 'requested_at'
                        },
                        {
                            data: 'approved_at'
                        },

                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                // Export to CSV
                $('.exportCsv3').on('click', function() {
                    temporaryDevicesTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel3').on('click', function() {
                    temporaryDevicesTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf3').on('click', function() {
                    temporaryDevicesTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard3').on('click', function() {
                    temporaryDevicesTable.button('.buttons-copy').trigger();
                });
            }

            function initializerejectedDevicesTable() {

                if ($.fn.DataTable.isDataTable('#rejectedDevicesTable')) {
                    let table = $('#rejectedDevicesTable').DataTable();
                    table.destroy();
                }

                rejectedDevicesTable = $('#rejectedDevicesTable').DataTable({
                    ajax: '/user-devices?status=rejected',
                    processing: true,
                    serverSide: false,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    dom: 'lfrtip',
                    initComplete: function() {
                        const $tableWrapper = $('#rejectedDevicesTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Rejected-Devices",
                            filename: 'Rejected-Devices_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Rejected-Devices"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Rejected-Devices",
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
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'user_name'
                        },
                        {
                            data: 'airport'
                        },
                        {
                            data: 'department'
                        },
                        {
                            data: 'position'
                        },
                        {
                            data: 'device_name'
                        },
                        // {
                        //     data: 'device_fingerprint'
                        // },
                        {
                            data: 'device_type'
                        },
                        {
                            data: 'approved_by'
                        },
                        {
                            data: 'rejected_at'
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                $('.exportCsv4').on('click', function() {
                    rejectedDevicesTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel4').on('click', function() {
                    rejectedDevicesTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf4').on('click', function() {
                    rejectedDevicesTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard4').on('click', function() {
                    rejectedDevicesTable.button('.buttons-copy').trigger();
                });
            }
            // });

            $(document).on('click', '.restoreBtn', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: `/devices/${id}/restore`,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        if ($.fn.DataTable.isDataTable('#rejectedDevicesTable')) {
                            $('#rejectedDevicesTable').DataTable().ajax.reload();
                        }
                        if ($.fn.DataTable.isDataTable('#pendingDevicesTable')) {
                            $('#pendingDevicesTable').DataTable().ajax.reload();
                        }

                        if ($.fn.DataTable.isDataTable('#devicesTable')) {
                            $('#devicesTable').DataTable().ajax.reload();
                        }

                        initializedTabs.pending = false;
                        initializedTabs.registered = false;
                        initializedTabs.rejected = false;

                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON.message || 'Something went wrong');
                    }
                });
            });

            $(document).on('click', '.registerBtn', function() {
                const id = $(this).data('id');

                if (!confirm('Are you sure you want to approve this device?')) return;

                $.ajax({
                    url: '/devices/' + id + '/approve',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        // $('#rejectedDevicesTable').DataTable().ajax.reload();
                        // $('#pendingDevicesTable').DataTable().ajax.reload();
                        // $('#devicesTable').DataTable().ajax.reload();

                        if ($.fn.DataTable.isDataTable('#rejectedDevicesTable')) {
                            $('#rejectedDevicesTable').DataTable().ajax.reload();
                        }
                        if ($.fn.DataTable.isDataTable('#pendingDevicesTable')) {
                            $('#pendingDevicesTable').DataTable().ajax.reload();
                        }

                        if ($.fn.DataTable.isDataTable('#devicesTable')) {
                            $('#devicesTable').DataTable().ajax.reload();
                        }


                        initializedTabs.pending = false;
                        initializedTabs.registered = false;
                        initializedTabs.rejected = false;

                    },
                    error: function() {
                        alert('Failed to approve device');
                    }
                });
            });

            $(document).on('click', '.rejectBtn', function() {
                const id = $(this).data('id');

                if (confirm('Are you sure you want to reject this device?')) {
                    $.ajax({
                        url: `/devices/${id}/reject`,
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            // $('#rejectedDevicesTable').DataTable().ajax.reload();
                            // $('#pendingDevicesTable').DataTable().ajax.reload();
                            // $('#devicesTable').DataTable().ajax.reload();

                            if ($.fn.DataTable.isDataTable('#rejectedDevicesTable')) {
                                $('#rejectedDevicesTable').DataTable().ajax.reload();
                            }
                            if ($.fn.DataTable.isDataTable('#pendingDevicesTable')) {
                                $('#pendingDevicesTable').DataTable().ajax.reload();
                            }

                            if ($.fn.DataTable.isDataTable('#devicesTable')) {
                                $('#devicesTable').DataTable().ajax.reload();
                            }


                            initializedTabs.pending = false;
                            initializedTabs.registered = false;
                            initializedTabs.rejected = false;

                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON.message || 'Something went wrong.');
                        }
                    });
                }
            });

            $(document).on('click', '.softDeleteBtn', function() {
                const id = $(this).data('id');

                if (confirm('Are you sure you want to delete this device?')) {
                    $.ajax({
                        url: `/devices/${id}`,
                        method: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            if ($.fn.DataTable.isDataTable('#devicesTable')) {
                                $('#devicesTable').DataTable().ajax.reload();
                            }




                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON.message || 'Error occurred');
                        }
                    });
                }
            });

            $(document).on('change', '.assignedDropdown', function() {
                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    url: '/update-device-status',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        id: id,
                        status: status
                    },
                    success: function(res) {
                        $('#flash-message-container').html(res.flasher);
                    },
                    error: function(err) {
                        toastr.error('Something went wrong');
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
