<x-default-layout>
    @section('title')
        License Approval
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-175px">License/Approval</a></li>
            </ul>
        </div>

    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#tablist" aria-selected="true" role="tab" tabindex="-1">
                    List</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#tabairline" aria-selected="false" role="tab" tabindex="-1">
                    Airline</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#tabairport" aria-selected="false" role="tab" tabindex="-1">
                    Airport</button>
            </li>

            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#tabgsrm" aria-selected="false" role="tab" tabindex="-1">
                    GSRM</button>
            </li>

            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#tabothers" aria-selected="false" role="tab" tabindex="-1">
                    Others</button>
            </li>


        </ul>
    </div>
    <div class="add-button  col-11  col-lg-3  text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addNewLicense">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New License Approval
        </button>
    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns pe-9">
                    <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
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
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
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
    <div class="tab-content">
        <div class="tab-pane fade show active " id="tablist" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive align-middle">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="licenceApprovalTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                            <th class="text-center align-middle text-nowrap px-5">Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Service</th>
                            <th class="text-center align-middle text-nowrap px-5">Notification</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        {{--Airline Index--}}
        <div class="tab-pane fade" id="tabairline" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="airlineTable">
                    <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                        <th class="text-center align-middle text-nowrap px-5">Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                        <th class="text-center align-middle text-nowrap px-5">Service</th>
                        <th class="text-center align-middle text-nowrap px-5">Notification</th>
                        <th class="text-center align-middle text-nowrap px-5">Action</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
            {{--Airport Index--}}
        <div class="tab-pane fade" id="tabairport" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="airportTable">
                    <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                        <th class="text-center align-middle text-nowrap px-5">Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                        <th class="text-center align-middle text-nowrap px-5">Service</th>
                        <th class="text-center align-middle text-nowrap px-5">Notification</th>
                        <th class="text-center align-middle text-nowrap px-5">Action</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
             {{--Other Index--}}
        <div class="tab-pane fade" id="tabothers" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="otherTypeTable">
                    <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                        <th class="text-center align-middle text-nowrap px-5">Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                        <th class="text-center align-middle text-nowrap px-5">Service</th>
                        <th class="text-center align-middle text-nowrap px-5">Notification</th>
                        <th class="text-center align-middle text-nowrap px-5">Action</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
            {{--GSRM Index--}}
        <div class="tab-pane fade" id="tabgsrm" role="tabpanel">
            <div class="data-table table-responsive align-middle">
                <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="gsrmTable">
                    <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                        <th class="text-center align-middle text-nowrap px-5">Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                        <th class="text-center align-middle text-nowrap px-5">Service</th>
                        <th class="text-center align-middle text-nowrap px-5">Notification</th>
                        <th class="text-center align-middle text-nowrap px-5">Action</th>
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
                            Add New License Approval
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                                aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <form id="approvalLicenceForm">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Name</label>
                                    <div class="input-group">
                                        <input required type="text" name="name" id="name" autocomplete="off" class="input rounded h-25px">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Abbr</label>
                                    <div class="input-group">
                                        <input required type="text" name="abbr" id="abbr" autocomplete="off" class="input rounded h-25px">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Type</label>
                                    <div class="input-group">
                                        <select class="input rounded h-25px" data-control="select2" id="type" name="type">
                                            <option value="" selected disabled>Select</option>
                                            <option value="airline">Airline</option>
                                            <option value="airport">Airport</option>
                                            <option value="gsrm">Gsrm</option>
                                            <option value="others">Others</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4 h-40px">
                                    <div class="">
                                        <input class="w-15px w-15px border-dark border-opacity-50 mt-1"
                                               type="checkbox" id="positionCheckBox">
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
                                <div class="col-sm-12 d-flex h-35px">
                                    <div class="">
                                        <input class="w-15px w-15px border-dark border-opacity-50 mt-1"
                                               type="checkbox" id="serviceCheckBox">
                                    </div>
                                    <label class="w-200px ms-2 text-dark ">Required for Service</label>
                                    <div class="input-group">
                                        <select class="input rounded"  id="service_id" name="service_id[]" multiple="multiple">
                                            <option value="" disabled>Select Services</option>
                                            <!-- Options will be populated dynamically -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-3">
                                    <label class="w-225px">Send Notification</label>
                                    <div class="input-group">
                                        <input class="w-15px w-15px border-dark border-opacity-50" type="checkbox" id="notificationCheckBox">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button" class="submitButton" id="submitlicenseform">Save</button>
                    </div>
                </div>
            </div>
        </div>

    {{--Edit License Modal -->--}}
    <div class="modal fade" id="editLicenseModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Edit License Approval
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                                aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <form id="editApprovalLicenseForm">
                            <input type="hidden" id="license_id">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Name</label>
                                    <div class="input-group">
                                        <input required type="text" name="name" id="edit_name" autocomplete="off" class="input rounded">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Abbr</label>
                                    <div class="input-group">
                                        <input required type="text" name="abbr" id="edit_abbr" autocomplete="off" class="input rounded">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Type</label>
                                    <div class="input-group">
                                        <select class="input rounded" data-control="select2" id="edit_type" name="type">
                                            <option value="" selected disabled>Select</option>
                                            <option value="airline">Airline</option>
                                            <option value="airport">Airport</option>
                                            <option value="gsrm">Gsrm</option>
                                            <option value="others">Others</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4 h-40px">
                                    <div class=" ">
                                        <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox" id="edit_positionCheckBox">
                                    </div>
                                    <label class="w-200px text-dark ms-2">Required for Positions</label>
                                    <div class="input-group">
                                        <select class="input rounded" id="edit_position_id" name="position_id[]" multiple>
                                            <option value="" disabled>Select Positions</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex h-35px">
                                    <div class=" ">
                                        <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox" id="edit_serviceCheckBox">
                                    </div>
                                    <label class="w-200px text-dark ms-2">Required for Service</label>
                                    <div class="input-group">
                                        <select class="input rounded"  id="edit_service_id" name="service_id[]" multiple>
                                            <option value="" disabled>Select Services</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-3">
                                    <label class="w-225px">Send Notification</label>
                                    <div class="input-group">
                                        <input class="w-15px w-15px border-dark border-opacity-50 mt-1" type="checkbox" id="edit_notificationCheckBox">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button" class="submitButton" id="updateLicenceForm">Update</button>
                    </div>
                </div>
            </div>
        </div>



    @push('scripts')
            <script>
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

                    $(document).on('click','#addNewLicense',function(){
                        $("#addNewLicenseModal").modal("show");
                        $('#approvalLicenceForm [data-control="select2"]').select2({ dropdownParent: "#addNewLicenseModal" });
                    });

                    var licenceapprovaltable = $('#licenceApprovalTable').DataTable(    {
                        "processing": true,
                        "serverSide": true,
                        "ajax": "{{ url('/admin/licence-approval') }}",
                        "pageLength": 500,
                        "columns": [
                            {
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data":"name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"abbr",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"type",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5",
                                render: function (data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },

                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;
                                    return '<button id="' + editBtnId + '" class="px-2 py-1 rounded-start editBtn editLicense" data-id="' + row.id + '">Edit</button>' +
                                        '<button id="' + deleteBtnId + '" class="px-2 py-1 rounded-end deleteBtn deleteLicense" data-id="' + row.id + '">Delete</button>';
                                }
                            }

                        ],

                        order: [[1, 'ASC']] // Initial sorting
                    });

                    $('[data-kt-docs-table-filter="search"]').on('keyup', function() {
                        var searchText = $(this).val();
                        licenceapprovaltable.search(searchText).draw();
                    });

                    // Show Airline Type Index
                    var airlinetable = $('#airlineTable').DataTable({
                        "processing": true,
                        "serverSide": true,
                        "ajax": "{{ url('/airline-index') }}",
                        "pageLength": 500,
                        "columns": [
                            {
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data":"name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"abbr",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"type",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5",
                                render: function (data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },

                            {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;
                                    return '<button id="' + editBtnId + '" class="px-2 py-1 rounded-start editBtn editLicense" data-id="' + row.id + '">Edit</button>' +
                                        '<button id="' + deleteBtnId + '" class="px-2 py-1 rounded-end deleteBtn deleteLicense" data-id="' + row.id + '">Delete</button>';
                                }

                            }

                        ],

                        order: [[1, 'ASC']] // Initial sorting
                    });

                    // Show Airport Type Index
                    var airporttable  = $('#airportTable').DataTable({
                       "processing": true,
                       "serverSide": true,
                       "ajax": "{{ url('/airport-index') }}",
                       "pageLength": 500,
                       "columns": [
                           {
                               "data": "DT_RowIndex",
                               "orderable": true,
                           },
                           {
                               "data":"name",
                               "class": "text-nowrap"
                           },
                           {
                               "data":"abbr",
                               "class": "text-nowrap",
                               render: function (data, type, row) {
                                   return data ? data : "-";
                               }
                           },
                           {
                               "data":"type",
                               "class": "text-nowrap",
                               render: function (data, type, row) {
                                   return data ? data : "-";
                               }
                           },
                           {
                               "data":"position_name",
                               "class": "text-nowrap"
                           },
                           {
                               "data":"service_name",
                               "class": "text-nowrap"
                           },
                           {
                               "data": "notification",
                               class: "text-nowrap px-5",
                               render: function (data, type, row) {
                                   if (data === 1) {
                                       return '<span class="badge badge-light-success">Yes</span>';
                                   } else {
                                       return '<span class="badge badge-light-danger">No</span>';
                                   }
                               }
                           },

                           {
                                "data": null,
                                "class": "text-nowrap text-center",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;
                                    return '<button id="' + editBtnId + '" class="px-2 py-1 rounded-start editBtn editLicense" data-id="' + row.id + '">Edit</button>' +
                                        '<button id="' + deleteBtnId + '" class="px-2 py-1 rounded-end deleteBtn deleteLicense" data-id="' + row.id + '">Delete</button>';
                                }
                           }

                       ],

                       order: [[1, 'ASC']] // Initial sorting
                    });

                    //Show otherTypeTable Index
                    var othertypetable = $('#otherTypeTable').DataTable({
                        "processing": true,
                        "serverSide": true,
                        "ajax": "{{ url('/otherType-index') }}",
                        "pageLength": 500,
                        "columns": [
                            {
                                "data": "DT_RowIndex",
                                "orderable": true,
                            },
                            {
                                "data":"name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"abbr",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"type",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data":"position_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data":"service_name",
                                "class": "text-nowrap"
                            },
                            {
                                "data": "notification",
                                class: "text-nowrap px-5",
                                render: function (data, type, row) {
                                    if (data === 1) {
                                        return '<span class="badge badge-light-success">Yes</span>';
                                    } else {
                                        return '<span class="badge badge-light-danger">No</span>';
                                    }
                                }
                            },

                            {
                                "data": null,
                                "class": "text-nowrap",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;
                                    return '<button id="' + editBtnId + '" class="px-2 py-1 rounded-start editBtn editLicense" data-id="' + row.id + '">Edit</button>' +
                                        '<button id="' + deleteBtnId + '" class="px-2 py-1 rounded-end deleteBtn deleteLicense" data-id="' + row.id + '">Delete</button>';
                                }
                            }

                        ],

                        order: [[1, 'ASC']] // Initial sorting
                    });

                    // Show GSRM Type Index
                    var gsrmtable = $('#gsrmTable').DataTable({
                        "processing": true,
                        "serverSide": true,
                         "reload": true,
                        "ajax": "{{ url('/gsrm-index') }}",
                        "pageLength": 500,
                        "columns": [
                            {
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
                                render: function (data, type, row) {
                                    return data ? data : "-";
                                }
                            },
                            {
                                "data": "type",
                                "class": "text-nowrap",
                                render: function (data, type, row) {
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
                                class: "text-nowrap px-5",
                                render: function (data, type, row) {
                                    return data === 1
                                        ? '<span class="badge badge-light-success">Yes</span>'
                                        : '<span class="badge badge-light-danger">No</span>';
                                }
                            },
                            {
                                "data": null,
                                "class": "text-nowrap",
                                "orderable": false,
                                "searchable": false,

                                "render": function(data, type, row) {
                                    var editBtnId = 'editLicense_' + row.id;
                                    var deleteBtnId = 'deleteBtn_' + row.id;
                                    return '<button id="' + editBtnId + '" class="px-2 py-1 rounded-start editBtn editLicense" data-id="' + row.id + '">Edit</button>' +
                                        '<button id="' + deleteBtnId + '" class="px-2 py-1 rounded-end deleteBtn deleteLicense" data-id="' + row.id + '">Delete</button>';
                                }
                            }
                        ],
                        "order": [[1, 'ASC']] // Initial sorting
                    });


                    $('#positionCheckBox').on('change', function() {
                        if ($(this).is(':checked')) {
                            $.ajax({
                                type: 'GET',
                                url: '/get-positions',  // Adjust the URL for your backend route
                                success: function(response) {
                                    let positionSelect = $('#position_id');
                                    positionSelect.empty();  // Clear previous options
                                    positionSelect.append();

                                    response.positions.forEach(function(position) {
                                        positionSelect.append('<option value="' + position.id + '">' + position.name + '</option>');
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
                            $('#position_id').empty().append('<option value="" disabled selected>Position</option>');
                            $('#position_id').select2();
                        }
                    });
                    $('#serviceCheckBox').on('change', function() {
                        if ($(this).is(':checked')) {
                            $.ajax({
                                type: 'GET',
                                url: '/get-services',  // Adjust the URL for your backend route
                                success: function(response) {
                                    let serviceSelect = $('#service_id');
                                    serviceSelect.empty();  // Clear previous options
                                    serviceSelect.append();

                                    response.services.forEach(function(service) {
                                        serviceSelect.append('<option value="' + service.id + '">' + service.abbr + '</option>');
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

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'License approval ' + (id ? 'updated' : 'saved') + ' successfully',
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                $('#addNewLicenseModal').modal('hide');
                                $('#licenceApprovalTable').DataTable().ajax.reload();
                                $('#airlineTable').DataTable().ajax.reload();
                                $('#airportTable').DataTable().ajax.reload();
                                $('#otherTypeTable').DataTable().ajax.reload();
                                $('#gsrmTable').DataTable().ajax.reload();
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to ' + (id ? 'update' : 'save') + ' license approval'
                                });
                            }
                        });
                    });

                    // Edit License Approval
                    $(document).on('click','.editLicense', function (){
                        var id = $(this).data('id');
                        $.ajax({
                            url: '/license-approval/edit/' + id,
                            type: 'GET',
                            success: function(response) {
                                var license = response.license_approval
                                var positions = response.positions;
                                var services = response.services;

                                $('#license_id').val(license.id);
                                $('#edit_name').val(license.name);
                                $('#edit_abbr').val(license.abbr);
                                $('#edit_type').val(license.type).trigger('change');  // Trigger Select2 change event
                                $('#edit_positionCheckBox').prop('checked', license.require_position);
                                $('#edit_serviceCheckBox').prop('checked', license.require_service);

                                // Populate the position select
                                var positionSelect = $('#edit_position_id');
                                positionSelect.empty();  // Clear previous options
                                positionSelect.append();
                                if (positions && positions.length > 0) {
                                    positions.forEach(function(position) {
                                        var selected = license.position_id.includes(position.id) ? 'selected' : '';
                                        positionSelect.append('<option value="' + position.id + '" ' + selected + '>' + position.name + '</option>');
                                    });
                                }

                                // Reinitialize Select2 after content change
                                positionSelect.select2({
                                    dropdownParent: "#editLicenseModal",
                                    closeOnSelect: false,
                                });


                                // Populate the service select
                                var serviceSelect = $('#edit_service_id');
                                serviceSelect.empty();
                                serviceSelect.append();


                                if (services && services.length > 0) {
                                    services.forEach(function(service) {
                                        var selected = license.service_id.includes(service.id) ? 'selected' : '';
                                        serviceSelect.append('<option value="' + service.id + '" ' + selected + '>' + service.abbr + '</option>');
                                    });
                                }


                                 // Reinitialize Select2 after content change
                                serviceSelect.select2({
                                    dropdownParent: "#editLicenseModal",
                                    closeOnSelect: false,
                                });

                                $('#edit_notificationCheckBox').prop('checked', license.notification);

                                $('#editLicenseModal').modal('show');

                            }
                        });


                    });

                    // Update Licence Data
                    $('#updateLicenceForm').on('click', function() {
                        const id = $('#license_id').val();
                        const name = $('#edit_name').val();
                        const abbr = $('#edit_abbr').val();
                        const type = $('#edit_type').val();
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

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'License approval ' + (id ? 'updated' : 'saved') + ' successfully',
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                $('#editLicenseModal').modal('hide');
                                $('#licenceApprovalTable').DataTable().ajax.reload();
                                $('#airlineTable').DataTable().ajax.reload();
                                $('#airportTable').DataTable().ajax.reload();
                                $('#otherTypeTable').DataTable().ajax.reload();
                                $('#gsrmTable').DataTable().ajax.reload();
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon:
                                    'error',
                                    title: 'Error',
                                    text: 'Failed to ' + (id ? 'update' : 'save') + ' license approval',
                                });
                            }
                        });
                  });




                $(document).on('click', '.deleteLicense', function () {
                    var id = $(this).data('id');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You are about to delete this license approval.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '/license-approval/delete/' + id,
                                type: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (response) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: 'License approval deleted successfully.',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                    // Reload the main table and other relevant tables if they exist
                                    $('#licenceApprovalTable').DataTable().ajax.reload();
                                    if ($('#airlineTable').length) {
                                        $('#airlineTable').DataTable().ajax.reload();
                                    }
                                    if ($('#airportTable').length) {
                                        $('#airportTable').DataTable().ajax.reload();
                                    }
                                    if ($('#otherTypeTable').length) {
                                        $('#otherTypeTable').DataTable().ajax.reload();
                                    }
                                    if ($('#gsrmTable').length) {
                                        $('#gsrmTable').DataTable().ajax.reload();
                                    }
                                },
                                error: function (xhr, status, error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Failed to delete license approval: ' + error
                                    });
                                }
                            });
                        }
                    });
                });





                });
            </script>

    @endpush

</x-default-layout>
