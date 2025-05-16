<x-default-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

    @section('title')
        Assets
    @endsection
    <style>
        .select2-results__options {
            max-height: 200px;
            /* Adjust as needed */
            overflow-y: auto;
        }

        .modal-body {
            overflow-y: auto;
            max-height: 80vh;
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
    </style>
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Assets</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="false" href="#Assets" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                        tabindex="-1">Assets
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#EquipmentsMain" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        tabindex="-1">
                        Equipments
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#InventoryReport" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        tabindex="-1">
                        Inventory Report
                    </a>
                </li>
            </ul>
        </div>
        <div class="col-lg-2 d-flex justify-content-end">
            <a href="{{ url('Admin-Inventory') }}" target="_blank">
                <button class="submitButton w-150px me-0" fdprocessedid="4h9q9">Asset Inventory Report</button>
            </a>
            {{-- <a href="{{url('Admin-Inventory')}}" target="_blank">
                <button class="submitButton submitButton-orange w-90px" fdprocessedid="4h9q9">Asset Type</button>
            </a> --}}
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="Assets" role="tabpanel">
            <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="false" href="#Staff-Assets" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1">List
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#AssetType" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                        tabindex="-1">
                        Asset Type
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="Staff-Assets" role="tabpanel">
                    <div class="row">
                        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-8">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                                data-bs-target="#addNewAsset" id="addAsset">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Assets
                            </button>
                        </div>
                        <div class="col mt-1 ">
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
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 tableStandard" id="assetTable">
                            <thead class="h-20px">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Name
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset ID</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Type
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Brand</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Model</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Serial Number
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Details</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase Date
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Warranty
                                        Expiry Date
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase
                                        Cost/Value
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Condition
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Current
                                        Location
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Authorised By
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Ordered By
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Recieved By
                                    </th>
                                    <th colspan="4" class="text-center align-middle text-nowrap px-5">
                                        Accountability</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Status
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assigned By
                                    </th>
                                    <th colspan="2" class="text-center align-middle text-nowrap px-5">Assigned to
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assignment
                                        Date</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Review Date
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Usage Purpose
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset
                                        Location</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                                </tr>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                                    <th class="text-center align-middle text-nowrap px-5">Employee</th>
                                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                                    {{-- <th class="text-center align-middle text-nowrap px-5">Department</th>
                                    <th class="text-center align-middle text-nowrap px-5">Position</th> --}}
                                    <th class="text-center align-middle text-nowrap px-5">Employee</th>
                                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="AssetType" role="tabpanel">
                    <div class="row">
                        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-8">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                                data-bs-target="#addNewType" id="addAssetType">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Asset Type
                            </button>
                        </div>
                        <div class="col mt-1 ">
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
                    <!-- Device Data Table -->
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 tableStandard" id="assetTypeTable">
                            <thead class="h-20px">
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
                                </tr>
                                <tr>
                                    <th>User</th>
                                    <th>Datetime</th>
                                    <th>User</th>
                                    <th>Datetime</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="EquipmentsMain" role="tabpanel">
            <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                <li class="nav-item-inner ms-1" role="presentation">
                    <a role="tab" aria-selected="false" href="#Equipments" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1">
                        List
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#EquipmentType" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                        tabindex="-1">
                        Equipment Type
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="Equipments" role="tabpanel">
                    <div class="row">
                        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-8">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " id="addmewequip"
                                data-bs-toggle="modal" data-bs-target="#addNewEquipment">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Equipment
                            </button>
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
                    <!-- Device Data Table -->
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 tableStandard" id="EquipnmentTable">
                            <thead class="h-20px">
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Equipment
                                        Name</th>

                                    <th class="text-center align-middle text-nowrap px-5" colspan="12">Equipment
                                        Identification
                                    </th>
                                    <th colspan="4" class="text-center align-middle text-nowrap px-5">
                                        Accountability</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="3">Ownership and
                                        Location</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="4">
                                        Specifications</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="3">Financial
                                        Details
                                    </th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Equipment
                                        Status</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>

                                </tr>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                                    <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                                    <th class="text-center align-middle text-nowrap px-5">Owner/Company Name</th>
                                    <th class="text-center align-middle text-nowrap px-5">Model</th>
                                    <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                                    <th class="text-center align-middle text-nowrap px-5">Registration Number</th>
                                    <th class="text-center align-middle text-nowrap px-5">QR Code</th>
                                    <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                                    <th class="text-center align-middle text-nowrap px-5">Warranty Date</th>
                                    <th class="text-center align-middle text-nowrap px-5">Authorised By</th>
                                    <th class="text-center align-middle text-nowrap px-5">Ordered By</th>
                                    <th class="text-center align-middle text-nowrap px-5">Received By</th>
                                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                                    <th class="text-center align-middle text-nowrap px-5">Employee</th>
                                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                                    <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                                    <th class="text-center align-middle text-nowrap px-5">Assigned Employee</th>
                                    <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                                    <th class="text-center align-middle text-nowrap px-5">Year of Manufacture</th>
                                    <th class="text-center align-middle text-nowrap px-5">Specifications</th>
                                    <th class="text-center align-middle text-nowrap px-5">Fuel Type</th>
                                    <th class="text-center align-middle text-nowrap px-5">Operational Use</th>
                                    <th class="text-center align-middle text-nowrap px-5">Purchase Cost</th>
                                    <th class="text-center align-middle text-nowrap px-5">Current Value</th>
                                    <th class="text-center align-middle text-nowrap px-5">Asset Life Span</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="tab-pane fade" id="EquipmentType" role="tabpanel">
                    <div class="row">
                        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-8">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                                data-bs-target="#addEquipmentsNewType" id="addAssetType">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Equipment Type
                            </button>
                        </div>
                        <div class="col mt-1 ">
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
                    <!-- Device Data Table -->
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 tableStandard" id="equipmentTypeTable">
                            <thead class="h-20px">
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
                                </tr>
                                <tr>
                                    <th>User</th>
                                    <th>Datetime</th>
                                    <th>User</th>
                                    <th>Datetime</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <div class="tab-pane fade" id="InventoryReport" role="tabpanel">

        </div>
    </div>
    <div class="modal fade" id="addNewAsset" tabindex="-1" aria-labelledby="addNewAssetLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addAssetEditModalTitle">
                            Add New Asset
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <form id="addasset">
                            @csrf
                            <span id="output1" class="alert alert-success  py-3 px-4 mb-3 text-center rounded"
                                style="font-size: 1.2rem; display: none">
                            </span>
                            <div class="col-sm-12 d-flex mt-4">
                                <input type="hidden" name="asset_id" id="assetId">
                                <input type="hidden" name="id" id="assetId2">

                                <label class="w-250px">Asset Type</label>
                                <div class="input-group flex-nowrap">
                                    {{-- <select class="input rounded h-25px w-250px" name="asset_type" id="assetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                        @foreach ($assetTypes as $item)
                                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    <select class="input rounded h-25px" name="asset_type" id="assetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                    </select>
                                    <button type="button" class=" bg-transparent border-0 pe-0"
                                        data-bs-toggle="modal" data-bs-target="#addNewType">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset ID</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset" id="asset_id" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset_name" id="asset_name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Brand</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="brand" id="brand">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Model</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="model" id="model">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Serial Number</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="serial_number" id="serial_number">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Details</label>
                                <div class="input-group">
                                    <textarea class="input rounded" rows="1" id="details" name="details"> </textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Purchase Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="purchase_date" id="purchase_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Warranty Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="warranty_expiry_date" id="warranty_expiry_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Purchase Cost</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="purchase_cost" id="purchase_cost">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Condition</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="condition" id="condition">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Current Location</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px location"
                                        name="current_location">
                                        <option value="" selected disabled>Select Location</option>
                                        @foreach ($handling as $item)
                                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Authorised By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px auth" name="authorised_by"
                                        id="AssetAuthorisedBy">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Ordered By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px order" id="AssetOrderBy"
                                        name="order_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Received By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px recive"
                                        id="AssetReceiveBy" name="receive_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Do you want to allocate?</label>
                                <div class="d-flex">
                                    <div class="d-flex">
                                        <input class="AssetAllocate h-20px" type="radio" name="allocate_now"
                                            id="flexRadioDefault1" value="0">
                                        <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                            for="flexRadioDefault1">
                                            No
                                        </label>
                                    </div>
                                    <div class="d-flex ms-3">
                                        <input class="AssetAllocate h-20px" type="radio" name="allocate_now"
                                            id="flexRadioDefault2" value="1" checked>
                                        <label class="form-check-label  bg-transparent mt-1 fs-5 text-dark"
                                            for="flexRadioDefault2">
                                            Yes
                                        </label>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" value="Next"
                        class="submitButton h-30px d-flex justify-content-between align-items-center  nextButtonasset"
                        id="nextAssetButton">
                        Next
                        <i class="fa-arrow-right fa-solid"></i>
                    </button>
                    <button type="submit" disabled id="btnSubmit"
                        class="submitButton h-30px disabled submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="addNewEquipment" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="eqEditModalTitle">
                            Add New Equipment
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="EquipmentsForm">
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-6">
                                <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                    <div class="serviceHead d-flex mb-2">
                                        <div class="w-150px">
                                            <label class="serviceHeading">Asset Identification</label>
                                        </div>
                                    </div>
                                    <input type="hidden" id="Equipment_ID" name="Equipment_ID" value="">

                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Equipment Type</label>
                                        <div class="input-group flex-nowrap">
                                            <select class="input rounded h-25px" name="equipment_type"
                                                id="equipmentTypeDropdown">
                                                <option value="">Select Equipment Type</option>
                                            </select>
                                            <button type="button" class=" bg-transparent border-0 pe-0"
                                                data-bs-toggle="modal" data-bs-target="#addEquipmentsNewType">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Equipment ID</label>
                                        <div class="input-group">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="equipment"
                                                id="equipment_idrd" readonly>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Equipment Name</label>
                                        <div class="input-group">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Equipment_name"
                                                id="Equipment_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Company Name</label>
                                        <div class="input-group h-25px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Company_name"
                                                id="Company_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Model</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Model" id="Model">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Serial Number</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Serial_number" id="Serial_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Registration Number</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Registration_number" id="Registration_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">QR Code</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="QR_code" id="QR_code">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Purchase Date</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Purchase_date" id="Purchase_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Warranty Date</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Warranty_date" id="Warranty_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Authorised By</label>
                                        <div class="input-group">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="authorised_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px"
                                                name="authorised_by" id="authselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employee as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Ordered By</label>
                                        <div class="input-group">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px" name="order_by"
                                                id="orderselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employee as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-250px">Received By</label>
                                        <div class="input-group">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px" name="receive_by"
                                                id="reciveselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employee as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 pe-0 ">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                            <div class="serviceHead d-flex mb-2">
                                                <div class="w-250px">
                                                    <label class="serviceHeading">Specifications</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Year of Manufacture</label>
                                                <div class="input-group">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="year_of_manufacture"
                                                        id="year_of_manufacture">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Details</label>
                                                <div class="input-group">
                                                    <textarea type="text" id="detailseq" autocomplete="off" class="input rounded" rows="1" value=""
                                                        name="details"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Fuel Type</label>
                                                <div class="input-group">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="fuel_type" id="fuel_type">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Operational Use</label>
                                                <div class="input-group">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="operational_use" id="operational_use">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                            <div class="serviceHead d-flex mb-2">
                                                <div class="w-250px">
                                                    <label class="serviceHeading">Financial Details</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Purchase Cost</label>
                                                <div class="input-group">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="purchase_cost" id="purchase_costeq">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Current Value</label>
                                                <div class="input-group">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="current_value" id="current_value">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-250px">Asset Life Span</label>
                                                <div class="input-group">
                                                    <select class="input rounded h-25px" name="asset_life_span"
                                                        id="asset_life_span">
                                                        <option value="" selected disabled>Select Life Span
                                                        </option>
                                                        <option value="1">1 Year</option>
                                                        <option value="2">2 Years</option>
                                                        <option value="3">3 Years</option>
                                                        <option value="4">4 Years</option>
                                                        <option value="5">5 Years</option>
                                                    </select>
                                                    {{-- <input type="text" autocomplete="off"
                                                        class="AssetLifeSpan  input rounded" value=""
                                                        name="asset_life_span" id="asset_life_span"> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-175px">Do you want to allocate?</label>
                                        <div class="d-flex">
                                            <div class="d-flex">
                                                <input class="h-20px" type="radio" name="allocate_now2"
                                                    id="flexRadioDefault3" value="0">
                                                <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                                    for="flexRadioDefault3">
                                                    No
                                                </label>
                                            </div>
                                            <div class="d-flex ms-3">
                                                <input class="h-20px" type="radio" name="allocate_now2"
                                                    id="flexRadioDefault4" value="1" checked>
                                                <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                                    for="flexRadioDefault4">
                                                    Yes
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" id="nextEquipBtn"
                            class="submitButton h-30px d-flex justify-content-between align-items-center  nextButton">
                            Next
                            <i class="fa-arrow-right fa-solid"></i>
                        </button>
                        <button type="submit" disabled id="BtnSubmit"
                            class=" euipsbmbtn submitButton disabled h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i>
                        </button>
                    </div>
            </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="UnassignStaff" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Unassign Asset
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="returnForm">
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="asset_id" value="">

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset_name" readonly="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Returned From</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="returned_from" readonly="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input required="" type="file" autocomplete="off" class="input rounded"
                                        value="" name="return_attachment">
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Department Returned to</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px dep" name="department_id"
                                        id="d_id">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Position Returned To</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px pos" name="position_id"
                                        id="p_id">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Employee Returned To</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="employee_id"
                                        id="e_id">
                                        <option value="" selected disabled>Select employee</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->designation_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Return Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datepicker" value="" name="Return_Date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Reason Of Return</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="Return_Reason">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" id="returnsubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="AssetTypeModelTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Asset Type
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="asset-type">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" id="actionType" name="actionType" value="add">
                            <!-- Add or Edit -->
                            <input type="hidden" id="assetTypeId" name="id" value="">
                            <!-- ID for editing -->
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Type</label>
                                <div class="input-group">
                                    <input required="" name="name" type="text" autocomplete="off"
                                        class="input rounded" value="" id="name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                    <div class="modal-footer pt-0">
                        <button type="submit" id="btnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addEquipmentsNewType" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="EquipmentTypeModelTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Equipment Type
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="Equipment_type">
                    @csrf

                    <div class="modal-body py-2">
                        <input type="hidden" id="ActionMethod" name="ActionMethod" value="add">
                        <input type="hidden" id="equipmentTypeId" name="equipmentTypeId" value="">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Equipment Type</label>
                                <div class="input-group">
                                    <input required="" name="name" type="text" autocomplete="off"
                                        class="input rounded" value="" id="Ename">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                    <div class="modal-footer pt-0">

                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <div class="modal fade" id="allocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">

                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Assign Asset
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="assignAssetForm" enctype="multipart/form-data" class="">
                    @csrf
                    <input type="hidden" name="asset_id" id="asset_id" value="" />
                    <input type="hidden" name="asset_id" id="asset_id_new" value="" />
                    <div class="modal-body py-2">
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckAccountability"
                                id="flexCheckDefault" value="">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                for="flexCheckDefault">
                                Asset Accountability
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="attachmentD">
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="department_id"
                                        name="department_id">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Position</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px" id="position_id"
                                        name="position_id">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    {{-- <select autocomplete="off" class="input rounded h-25px" id="staff_id" name="staff_id" disabled>
                                        <option value="" selected disabled>Select Staff</option>
                                    </select> --}}
                                    <select autocomplete="off" class="input rounded h-25px" id="staff_id"
                                        name="staff_id">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-position="{{ $item->designation_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> --}}
                        </div>
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckstaff"
                                id="flexCheckDefault2" value="">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                for="flexCheckDefault">
                                Asset assign to staff
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="attachmentE">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Employee</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px"
                                        id="AssetAssigEmployeeId" name="employee_id[]"
                                        data-placeholder="Select Employee" data-close-on-select="false"
                                        data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employee as $item)
                                            <option data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}" value="{{ $item->id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Assigning Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="assigning_date" id="assigning_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Review Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="review_date" id="review_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Usage Purpose</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="usage_purpose"
                                        class="input rounded" value="" name="usage_purpose">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                            {{-- data-bs-toggle="modal" data-bs-target="#addNewAsset" --}} id="BackBtnassign"><i class="fa-arrow-left fa-solid"></i>
                            Back</button>
                        <button type="submit" id="btnsub"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="allocateEquipmentStaff" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Assign Equipment
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="equipmentassign">
                    <div class="modal-body py-2">
                        <div class="row">

                            <input type="hidden" name="equipment_ids" id="equipment_id_new" value="" />

                            <div class="d-flex mt-3">
                                <input class="h-15px w-15px" type="checkbox" name="accountability"
                                    id="accountability" value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                    for="accountability">
                                    Equipment Accountability
                                </label>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="acc_attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4" style="display: none !important">
                                <label class="w-250px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_department"
                                        name="acc_department">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4" style="display: none !important">
                                <label class="w-250px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_position"
                                        name="acc_position">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_staff"
                                        name="acc_staff">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}"
                                                data-position="{{ $item->designation_id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex mt-3">
                                <input class="h-15px w-15px" type="checkbox" name="assign_staff"
                                    id="assign_staff" value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                    for="assign_staff">
                                    Equipment Assign to Staff
                                </label>
                            </div>


                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Location</label>
                                <div class="input-group h-25px">
                                    {{-- <input required="" type="text" autocomplete="off"
                                            class="input rounded h-25px" value="" name="asset_location"> --}}
                                    <select autocomplete="off" class="input rounded h-25px" name="asset_location"
                                        id="asset_location" tabindex="1">
                                        <option value="" selected disabled>Select Location</option>
                                        @foreach ($handling as $item)
                                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4" style="display: none !important">
                                <label class="w-250px">Assigned Department</label>
                                <div class="input-group h-25px">
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="department_id" id="departmentid">
                                            <option value="" selected disabled>Select Department</option>
                                            @foreach ($department as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select> --}}
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="department_id[]" id="Assdepartmentid">
                                        <option value="select-all">Select All</option>
                                        @foreach ($department as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4" style="display: none !important">
                                <label class="w-250px">Assigned Position</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="position_id[]" id="Asspositionid">
                                        <option value="select-all">Select All</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="position_id" id="positionid">
                                            <option value="" selected disabled>Select Position</option>
                                        </select> --}}
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Assigned Employee</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="employee_id[]" id="Assemployeeid" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->designation_id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                        @endforeach
                                    </select>
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="employee_id" id="employeeid">
                                            <option value="" selected disabled>Select Employee</option>
                                        </select> --}}
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Assignment Date</label>
                                <div class="input-group h-25px">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded h-25px datepicker" value=""
                                        name="assignment_date" id="assignment_date">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                            data-bs-toggle="modal" data-bs-target="#addNewEquipment" id="BackBtn"><i
                                class="fa-arrow-left fa-solid"></i> Back</button>
                        <button type="submit" id="BtnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
            </div>
        </div>
        </form>
    </div>
    <div id="documentModal" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Document Viewer
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="documentImage" src="" alt="Document" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Edit Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentForm" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="documentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="input rounded h-25px" name="attachmentD"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green" id="saveDocument">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="uploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitle">
                            Upload Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentForm" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="uploadDocumentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="input rounded h-25px" name="attachmentD"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green"
                        id="uploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModalE" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Edit Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentFormE" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="documentIdE">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="input rounded h-25px" name="attachmentE"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green"
                        id="saveDocumentE">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModalEQ" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Edit Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentFormEQ" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="equipment_id" id="equipmentid">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="input rounded h-25px" name="attachment"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green"
                        id="saveDocumentEQ">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="EQuploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Upload Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentFormEQ" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="equipment_id" id="equipmentids">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="input rounded h-25px" name="attachment"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green"
                        id="EQuploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <div id="uploadDocumentModalE" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Upload Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentFormE" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="uploadDocumentIdE">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="input rounded h-25px" name="attachmentE"
                                id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton submitButton-green"
                        id="uploadDocumentButtonE">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <div id="uploadEquipmentAccDocument" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title  fs-6 text-white fw-bold" id="EquipAccModalTitle">
                            Upload Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="uploadEquipmentAccDocumentForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="equip_acc_id" id="equip_acc_id">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="input rounded h-25px" name="Accattachment"
                                id="Accattachment" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton submitButton-green">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        {{-- Equipment Js Code Here --}}
        <script>
            function ApplyEmployeeSelect2WithAirportCode(element, dropDownParent, placeholder) {

                $(element).select2({
                    dropdownParent: $(dropDownParent),
                    placeholder: placeholder,
                    allowClear: true,
                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');


                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 200px 5px 2fr; gap: 4px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${name}</span>

                </div>`
                    );
                }
                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');


                    return `${iata} | ${name}`;
                }
            }
            $(document).ready(function() {
                $(".location").select2({
                    dropdownParent: $("#addNewAsset"),
                });
                // $(".auth").select2({
                //     dropdownParent: $("#addNewAsset")
                // });
                // $(".order").select2({
                //     dropdownParent: $("#addNewAsset")
                // });
                // $(".recive").select2({
                //     dropdownParent: $("#addNewAsset")
                // });
                $("#asset_location").select2({
                    dropdownParent: $("#allocateEquipmentStaff")
                });

                ApplyEmployeeSelect2WithAirportCode(".auth", "#addNewAsset", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode(".order", "#addNewAsset", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode(".recive", "#addNewAsset", "Select Staff");



            });

            function applySelect2WithEllipsis(selector, parentSelector = null, charLimit = 15) {
                $(selector).select2({
                    dropdownParent: parentSelector ? $(parentSelector) : null,
                    templateSelection: function(data) {
                        if (!data.id) return data.text;

                        let text = data.text;
                        return text.length > charLimit ? text.substring(0, charLimit) + "..." : text;
                    }
                });
            }

            $(document).ready(function() {

                $('#departmentid').select2({
                    dropdownParent: $('#allocateEquipmentStaff'),
                    placeholder: "Select Department",
                    allowClear: true,
                });
                $('#positionid').select2({
                    dropdownParent: $('#allocateEquipmentStaff'),
                    placeholder: "Select Position",
                    allowClear: true,
                });
                $('#employeeid').select2({
                    dropdownParent: $('#allocateEquipmentStaff'),
                    placeholder: "Select Employee",
                    allowClear: true,
                });

                ApplyEmployeeSelect2WithAirportCode('#acc_staff', '#allocateEquipmentStaff', "Select Employee");
                // $('#acc_staff').select2({
                //     dropdownParent: $('#allocateEquipmentStaff'),
                //     placeholder: "Select Employee",
                //     allowClear: true,
                // });

                $('#acc_position').select2({
                    dropdownParent: $('#allocateEquipmentStaff'),
                    placeholder: "Select Position",
                    allowClear: true,
                });

                $('#acc_department').select2({
                    dropdownParent: $('#allocateEquipmentStaff'),
                    placeholder: "Select Deparment",
                    allowClear: true,
                });


                $("#acc_staff").on("change", function() {
                    const selectedOption = $(this).find('option:selected');
                    const departmentId = selectedOption.data('department');
                    const PositionId = selectedOption.data('position');


                    $('#acc_position')
                        .val(PositionId)
                        .trigger('change');

                    $('#acc_department')
                        .val(departmentId)
                        .trigger('change')
                });


                const allPositions = $('#positionid option').clone();
                const allEmployees = $('#employeeid option').clone();


                const allAssPositions = $('#Asspositionid option').clone();
                const allAssDepartments = $('#Assdepartmentid option').clone();
                const allAssEmployees = $('#Assemployeeid option').clone();

                function InitializeMultiSelect(element) {
                    $(`${element}`).select2({
                        dropdownParent: $('#allocateEquipmentStaff'),
                        closeOnSelect: false,
                    })

                    $(`${element}`).on('select2:select', function(e) {
                        const selectedValue = e.params.data.id;
                        const $select = $(this);
                        if (selectedValue === "select-all") {

                            $select.find('option').not(':selected').not('[value="select-all"]').prop(
                                'selected',
                                true);
                            $select.trigger('change');
                            $select.select2("close");
                        }
                    });

                    $(`${element}`).on('change', function() {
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


                InitializeMultiSelect('#Asspositionid')
                InitializeMultiSelect('#Assdepartmentid')






                $('#Assemployeeid').on('change', function() {

                    const selectedOption = $(this).find('option:selected');

                    const departmentId = selectedOption.data('department');
                    const positionId = selectedOption.data('position');

                    if ($(this).prop('multiple')) {

                        const selectedDepartments = [];
                        const selectedPositions = [];

                        $(this).find('option:selected').each(function() {
                            selectedDepartments.push($(this).data('department'));
                            selectedPositions.push($(this).data('position'));
                        });


                        $('#Assdepartmentid').val(selectedDepartments).trigger('change');


                        $('#Asspositionid').val(selectedPositions).trigger('change');
                    } else {

                        $('#Assdepartmentid').val(departmentId).trigger('change');


                        $('#Asspositionid').val(positionId).trigger('change');
                    }


                });
            });








            $(document).ready(function() {

                $('#d_id').select2({
                    dropdownParent: $("#UnassignStaff"),
                    placeholder: "Select Department",
                    allowClear: true,
                });
                $('#p_id').select2({
                    dropdownParent: $("#UnassignStaff"),
                    placeholder: "Select Position",
                    allowClear: true,
                });

                ApplyEmployeeSelect2WithAirportCode('#e_id', "#UnassignStaff", "Select Employee")
                // $('#e_id').select2({
                //     dropdownParent: $("#UnassignStaff"),
                //     placeholder: "Select Employee",
                //     allowClear: true,
                // });



                // const allPositions = $('#p_id option').clone();
                // const allEmployees = $('#e_id option').clone();


                // $('#d_id').on('change', function() {
                //     const departmentId = $(this).val();

                //     const filteredPositions = allPositions.filter(function() {
                //         return $(this).data('department') == departmentId || $(this).val() === "";
                //     });


                //     $('#p_id')
                //         .html(filteredPositions)
                //         .val("")
                //         .trigger('change');

                //     $('#e_id')
                //         .html('<option value="" selected disabled>Select Employee</option>')
                //         .val("")
                //         .trigger('change')
                //         .prop('disabled', true);
                // });


                // $('#p_id').on('change', function() {
                //     const positionId = $(this).val();

                //     const filteredEmployees = allEmployees.filter(function() {
                //         return $(this).data('position') == positionId || $(this).val() === "";
                //     });


                //     $('#e_id')
                //         .html(filteredEmployees)
                //         .val("")
                //         .trigger('change')
                //         .prop('disabled', false);
                // });
            });

            $(document).ready(function() {
                // $('#authselect2').select2({
                //     dropdownParent: $('#addNewEquipment'),
                //     allowClear: true
                // });

                // $('#orderselect2').select2({
                //     dropdownParent: $('#addNewEquipment'),
                //     allowClear: true
                // });

                // $('#reciveselect2').select2({
                //     dropdownParent: $('#addNewEquipment'),
                //     allowClear: true
                // });

                ApplyEmployeeSelect2WithAirportCode("#authselect2", "#addNewEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode("#orderselect2", "#addNewEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode("#reciveselect2", "#addNewEquipment", "Select Staff");
            });


            $(document).ready(function() {




                $('#department_id').select2({
                    dropdownParent: $('#allocateStaff'),
                    placeholder: "Select Department",
                    allowClear: true,
                });
                $('#position_id').select2({
                    dropdownParent: $('#allocateStaff'),
                    placeholder: "Select Position",
                    allowClear: true,
                });
                ApplyEmployeeSelect2WithAirportCode('#staff_id', '#allocateStaff', 'Select Employee');
                // $('#staff_id').select2({
                //     dropdownParent: $('#allocateStaff'),
                //     placeholder: "Select staff",
                //     allowClear: true,
                // });
                $('#employee_id').select2({
                    dropdownParent: $('#allocateStaff'),
                    placeholder: "Select Employee",
                    allowClear: true,
                });

                // const allPositions = $('#position_id option').clone();
                // const allEmployees = $('#staff_id option').clone();

                // $('#department_id').on('change', function() {
                //     const departmentId = $(this).val();

                //     const filteredPositions = allPositions.filter(function() {
                //         return $(this).data('department') == departmentId || $(this).val() === "";
                //     });

                //     $('#position_id')
                //         .html(filteredPositions)
                //         .val("")
                //         .trigger('change');

                //     $('#staff_id')
                //         .html('<option value="" selected disabled>Select Employee</option>')
                //         .val("")
                //         .trigger('change')
                //         .prop('disabled', true);
                // });

                // $('#position_id').on('change', function() {
                //     const positionId = $(this).val();
                //     const filteredEmployees = allEmployees.filter(function() {
                //         return $(this).data('position') == positionId || $(this).val() === "";
                //     });

                //     $('#staff_id')
                //         .html(filteredEmployees)
                //         .val("")
                //         .trigger('change')
                //         .prop('disabled', false);
                // });
            });

            $(document).ready(function() {
                $("#flexRadioDefault2").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
                        $("#btnSubmit").addClass("disabled").attr("disabled", "true");
                    }
                });
                $("#flexRadioDefault1").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButtonasset").addClass("disabled").attr("disabled", "true");
                        $("#btnSubmit").removeClass("disabled").removeAttr("disabled");

                    }
                });
                $("#flexRadioDefault4").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButton").removeClass("disabled").removeAttr("disabled");
                        $(".euipsbmbtn").addClass("disabled").attr("disabled", "true");

                    }
                });
                $("#flexRadioDefault3").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButton").addClass("disabled").attr("disabled", "true");
                        $(".euipsbmbtn").removeClass("disabled").removeAttr("disabled");

                    }
                });

                $(document).on('click', '#assignToStaff', function() {
                    $('#assignAssetForm #BackBtnassign').removeClass('d-flex').addClass('d-none');
                });

                $('#addAssetType').on('click', function() {
                    $('#typeBackBtn').addClass('d-none');
                });
                $('#addAsset').on('click', function() {
                    sessionStorage.removeItem('assignAssetData');

                    $('#BackBtn').removeClass('d-none');
                    $('#typeBackBtn').removeClass('d-none');
                });

                $('#addmewequip').on('click', function() {
                    sessionStorage.removeItem('assignEquipData');
                    // $('#BackBtn').removeClass('d-none');
                    // $('#typeBackBtn').removeClass('d-none');
                });
                $('input[name="flexCheckstaff"]').on('change', function() {
                    if ($(this).is(':checked')) {
                        $(this).val('1');
                    } else {
                        $(this).val(null);
                    }
                });
                $('input[name="flexCheckAccountability"]').on('change', function() {
                    if ($(this).is(':checked')) {
                        $(this).val('1'); // Set value to 1 when checked
                    } else {
                        $(this).val(null); // Set value to null when unchecked
                    }
                });
                // $('#nextAssetButton').on('click', function() {
                //     // $('#addNewAsset').addClass('d-none');
                //     // $('#typeBackBtn').removeClass('d-none');
                // });

                $('#asset_life_span').select2({
                    dropdownParent: $('#addNewEquipment'),

                });
            });


            // Asset Life Span Select 2 Here



            // $(".AssetLifeSpan").datetimepicker({
            //     format: 'Y',
            //     timepicker: false,
            //     datepicker: true,
            //     closeOnDateSelect: true,
            //     step: 5,
            //     startView: 'year',
            //     minView: 'year',
            //     todayButton: false,
            //     minDate: new Date(),
            //     onChangeMonth: function() {
            //         return false;
            //     },
            //     onChangeYear: function() {
            //         return false;
            //     }
            // });




            $('#EquipnmentTable').on('click', '.deleteEquipnment', function() {
                const equipmentId = $(this).data('id'); // Get the asset ID from the button's data-id attribute
                if (confirm("Are you sure you want to delete this?")) {

                    $.ajax({
                        url: `/equipment/${equipmentId}`, // Your API endpoint for deleting assets
                        type: 'DELETE',
                        success: function(response) {
                            // alert(response.message); // Show success message
                            $('#flash-message-container').html(response.flasher);

                            $('#EquipnmentTable').DataTable().ajax.reload(); // Reload the DataTable
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });


            $('#EquipnmentTable').on('click', '.deleteDocumentEQ', function() {
                const id = $(this).data('id');

                if (confirm("Are you sure you want to delete this?")) {

                    $.ajax({
                        url: `/equipment/${id}/delete-document`,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            $('#flash-message-container').html(response.flasher);

                            $('#EquipnmentTable').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });

            $('#uploadEquipmentAccDocument').on('hidden.bs.modal', function() {
                $('#uploadEquipmentAccDocumentForm')[0].reset();
                $("#EquipAccModalTitle").html("Upload Document");
            });
            $('#EQuploadDocumentModal').on('hidden.bs.modal', function() {
                $('#uploadDocumentFormEQ')[0].reset();
            });
            $('#editDocumentModalEQ').on('hidden.bs.modal', function() {
                $('#editDocumentFormEQ')[0].reset();
            });

            // Upload Eqipment Acc Document
            $(document).on('click', '.EQAccuploadDocumentBtn', function() {
                const id = $(this).data('id');
                $('#equip_acc_id').val(id);

                $('#uploadEquipmentAccDocument').modal('show');
            })

            $('#uploadEquipmentAccDocumentForm').on('submit', function(event) {
                event.preventDefault();
                const formData = new FormData($('#uploadEquipmentAccDocumentForm')[0]);

                $.ajax({
                    url: '/upload-equipment-acc-document',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        // alert('Document uploaded successfully!');
                        $('#uploadEquipmentAccDocument').modal('hide');
                        $('#EquipnmentTable').DataTable().ajax.reload();
                        $('#uploadEquipmentAccDocumentForm')[0].reset();
                        $("#EquipAccModalTitle").html("Upload Document");

                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });

            // Edit Equipment Acc Document

            $(document).on('click', '.EditEQAccuploadDocumentBtn', function() {
                const id = $(this).data('id');
                console.log('Upload Acc document for ID:', id);
                $("#EquipAccModalTitle").html("Edit Document");


                $('#equip_acc_id').val(id);

                $('#uploadEquipmentAccDocument').modal('show');
            });


            // Delete Equipment Doucment File
            $('#EquipnmentTable').on('click', '.DeleteEQAccuploadDocumentBtn', function() {
                const id = $(this).data('id');

                if (confirm("Are you sure you want to delete this?")) {

                    $.ajax({
                        url: `/equipment/Acc/${id}/delete-document`,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            $('#flash-message-container').html(response.flasher);

                            $('#EquipnmentTable').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });


            // Uplaod Equipment Documnet

            $(document).on('click', '.EQuploadDocument', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);


                $('#equipmentids').val(id);

                $('#EQuploadDocumentModal').modal('show');
            });

            $('#EQuploadDocumentButton').on('click', function() {
                const formData = new FormData($('#uploadDocumentFormEQ')[0]);

                $.ajax({
                    url: '/upload-equipment-document',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        // alert('Document uploaded successfully!');
                        $('#EQuploadDocumentModal').modal('hide');
                        $('#EquipnmentTable').DataTable().ajax.reload();
                        $('#uploadDocumentFormEQ')[0].reset();
                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });



            $(document).on('click', '.editDocumentEq', function() {
                const id = $(this).data('id');
                console.log(id);
                $('#equipmentid').val(id);
                $('#editDocumentModalEQ').modal('show');
            });

            $('#saveDocumentEQ').on('click', function() {
                const formData = new FormData($('#editDocumentFormEQ')[0]);

                $.ajax({
                    url: '/equipment.edit-document',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#editDocumentModalEQ').modal('hide');
                        $('#flash-message-container').html(response.flasher);

                        $('#EquipnmentTable').DataTable().ajax.reload();
                        $('#editDocumentModalEQ')[0].reset();

                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });
            $(document).ready(function() {
                let isTableInitialized = false;
                $('a[href="#Equipments"]').on('shown.bs.tab', function() {
                    if (!isTableInitialized) {
                        isTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#EquipnmentTable')) {
                            $('#EquipnmentTable').DataTable().destroy();
                        }
                        getEquipmentDetails();
                    }
                });
            });

            function getEquipmentDetails() {
                if ($.fn.DataTable.isDataTable('#EquipnmentTable')) {
                    $('#EquipnmentTable').DataTable().destroy();
                }
                $('#EquipnmentTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    scrollX: true,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    ajax: {
                        url: "/equipment/data",
                    },
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    columns: [{
                            data: null,
                            name: 'serial',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'equipment_name',
                            name: 'equipment_name',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'equipment_id',
                            name: 'equipment_id',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'equipment_type',
                            name: 'equipment_type',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'company_name',
                            name: 'company_name',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'model',
                            name: 'model',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'serial_number',
                            name: 'serial_number',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'registration_number',
                            name: 'registration_number',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'qr_code',
                            name: 'qr_code',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_date',
                            name: 'purchase_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'warranty_date',
                            name: 'warranty_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'authorised_by',
                            name: 'authorised_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'order_by',
                            name: 'order_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'receive_by',
                            name: 'receive_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'acc_department',
                            name: 'department',
                            defaultContent: ''
                        },
                        {
                            data: 'acc_position',
                            name: 'position',
                            defaultContent: ''
                        },
                        {
                            data: 'acc_staff',
                            name: 'employee',
                            defaultContent: ''
                        },
                        {
                            data: 'acc_attachment',
                            name: 'acc_attachment',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== 'N/A') {
                                    return `
                                      <div class="btn-group btn-group-sm" role="group">
                                          <button class="blueBtn w-70px viewDocument" data-url="${data}">View</button>
                                          <button class="editBtn w-70px EditEQAccuploadDocumentBtn " data-id="${row.id}">Edit</button>
                                          <button class="deleteBtn w-70px DeleteEQAccuploadDocumentBtn" data-id="${row.id}">Delete</button>
                                      </div>`;
                                } else if (row.employee) {
                                    return `<button class="uploadBtn rounded EQAccuploadDocumentBtn" data-id="${row.id}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
</svg>Upload</button>`;
                                } else {
                                    return ''; // Return empty string if employee data is null
                                }
                            },
                            defaultContent: '',
                        },
                        {
                            data: 'asset_location',
                            name: 'asset_location',
                            defaultContent: ''
                        },

                        {
                            data: 'employee',
                            name: 'employee',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'attachment',
                            name: 'attachment',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== 'N/A') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="blueBtn w-70px viewDocument rounded-start" data-url="${data}">View</button>
                              <button class="editBtn w-70px editDocumentEq" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-70px deleteDocumentEQ rounded-end" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.employee) {
                                    return `<button class="uploadBtn rounded EQuploadDocument" data-id="${row.id}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
</svg>Upload</button>`;
                                } else {
                                    return '';
                                }
                            },
                            defaultContent: '',
                        },
                        {
                            data: 'year_of_manufacture',
                            name: 'year_of_manufacture',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'details',
                            name: 'details',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'fuel_type',
                            name: 'fuel_type'
                        },
                        {
                            data: 'operational_use',
                            name: 'operational_use',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_cost',
                            name: 'purchase_cost',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'current_value',
                            name: 'current_value',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_life_span',
                            name: 'asset_life_span',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'equipment_status',
                            name: 'equipment_status',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'action',
                            class: 'text-center',
                            name: 'action',
                            render: function(data, type, row) {
                                // Check if the asset is assigned
                                if (row.employee) {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editequipment rounded-start w-65px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deleteEquipnment rounded-end w-65px" data-id="${row.id}">Delete</button>
                </div>`;
                                } else {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editequipment rounded-start w-65px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deleteEquipnment rounded-end w-65px" data-id="${row.id}">Delete</button>
                </div>`;
                                }
                            },
                            defaultContent: ''
                        }
                    ],
                    initComplete: function() {
                        $(window).trigger('resize');
                        this.api().columns.adjust();
                        const $tableWrapper = $('#EquipnmentTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    }
                });

                var table = $('#EquipnmentTable').DataTable();
                $('#search-input-EquipTable').on('keyup', function() {
                    table.search(this.value).draw();
                });

            };

            $("#allocateEquipmentStaff").on('hidden.bs.modal', function() {
                $("#equipmentassign")[0].reset();
                $('#Assdepartmentid').val('').change();
                $('#Asspositionid').val('').change();
                $('#Assemployeeid').val('').change();

            })

            $(document).ready(function() {
                $("#equipmentassign").submit(function(event) {
                    event.preventDefault();
                    var form = $("#equipmentassign")[0];
                    var formData = new FormData(form)

                    $.ajax({
                        url: '/equipment-assign',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(data) {

                            $('#flash-message-container').html(data.flasher);

                            $("#allocateEquipmentStaff").modal('hide');
                            $("#equipmentassign")[0].reset();
                            $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                        },
                        error: function(xhr) {
                            let errorMessage = 'Failed to save the equipment.';

                            if (xhr.responseJSON) {
                                const serverMessage = xhr.responseJSON.message || '';
                                const errors = xhr.responseJSON.errors;

                                if (serverMessage) {
                                    errorMessage = serverMessage;
                                }

                                if (errors) {
                                    errorMessage += '\n' + Object.values(errors).map(err => err[0])
                                        .join('\n');
                                }

                                if (xhr.responseJSON.flasher) {
                                    $('#flash-message-container').html(xhr.responseJSON.flasher);
                                }
                            }
                            $("#BtnSubmit").prop("disabled", false);
                        },
                    });
                });
            });


            $(document).ready(function() {
                $("#EquipmentsForm").submit(function(event) {
                    event.preventDefault();

                    const form = $("#EquipmentsForm")[0];
                    const formData = new FormData(form);

                    const equipmentid = $('#Equipment_ID').val();
                    const url = equipmentid ? `/new-equipment/${equipmentid}` : '/new-equipment';
                    const method = equipmentid ? 'POST' : 'POST';
                    console.log(equipmentid);
                    if (equipmentid) {
                        formData.append('_method', 'PUT');
                    }

                    $("#BtnSubmit").prop("disabled", true);

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {

                                if (response.redirect_to_assignment) {
                                    $('#allocateEquipmentStaff').modal('show');
                                    $('#addNewEquipment').modal('hide');

                                    $('#equipment_id_new').val(response.equipment_id);

                                    $('#acc_department').val(response.acc_department).trigger(
                                        'change');
                                    $('#acc_position').val(response.acc_position).trigger('change');
                                    $('#acc_staff').val(response.acc_staff).trigger('change');
                                    $('#assign_staff').prop('checked', !!response.assign_staff);
                                    $('#accountability').prop('checked', !!response.accountability);

                                    let departmentIds = JSON.parse(response.department_id);
                                    let positionIds = JSON.parse(response.position_id);
                                    let employeeIds = JSON.parse(response.employee_id);

                                    // $('#asset_location').val(response.asset_location);
                                    $('#Assdepartmentid').val(departmentIds).trigger('change');
                                    $('#Asspositionid').val(positionIds).trigger('change');
                                    $('#Assemployeeid').val(employeeIds).trigger('change');
                                    // $('#assignment_date').val(response.assignment_date);
                                    $('#addNewEquipment').modal('hide');
                                    sessionStorage.setItem('equipFormData', JSON.stringify(response
                                        .data));

                                }
                                if (!response.redirect_to_assignment) {
                                    $('#flash-message-container').html(response.flasher);
                                    $('#addNewEquipment').modal('hide');
                                }
                            } else {
                                // $('#addNewEquipment').modal('hide');
                                $('#flash-message-container').html(response.flasher);
                            }

                            // $('#addNewComment').modal('hide');
                            $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                            $("#BtnSubmit").prop("disabled", false);
                        },

                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                if (xhr.responseJSON.flasher) {
                                    $('#flash-message-container').html(xhr.responseJSON.flasher);
                                }
                                if (errors.equipment) {
                                    $('#equipmentError').text(errors.equipment[0]);
                                }
                            } else {
                                if (xhr.responseJSON.flasher) {
                                    $('#flash-message-container').html(xhr.responseJSON.flasher);
                                }
                            }
                            $("#BtnSubmit").prop("disabled", false);
                        },

                    });
                });

                function EquipInitializeMultiSelect(element) {
                    $(`${element}`).select2({
                        dropdownAutoWidth: true,
                        dropdownParent: $('#allocateEquipmentStaff'),
                        templateResult: formatOption,
                        templateSelection: formatSelection,
                        closeOnSelect: false,
                    })

                    function formatOption(option) {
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
                                '<span class="airport-option-name">' + option.element.dataset.name + '</span>' +
                                '</div>'
                            );
                        }
                    }


                    function formatSelection(option) {
                        if (!option.id) {
                            return option.text;
                        }
                        if (option.text === "Select All") {
                            return "Select All";
                        } else {
                            return option.element.dataset.iata + ' | ' + option.element.dataset.name;
                        }
                    }

                    $(`${element}`).on('select2:select', function(e) {
                        const selectedValue = e.params.data.id;
                        const $select = $(this);
                        if (selectedValue === "select-all") {

                            $select.find('option').not(':selected').not('[value="select-all"]').prop(
                                'selected',
                                true);
                            $select.trigger('change');
                            $select.select2("close");
                        }
                    });

                    $(`${element}`).on('change', function() {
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

                EquipInitializeMultiSelect('#Assemployeeid')
                $('#BackBtn').click(function() {
                    let savedData = sessionStorage.getItem('equipFormData');

                    if (savedData) {
                        try {
                            let equipData = JSON.parse(savedData); // Ensure it's valid JSON
                            console.log(equipData);

                            // Fill the first form with saved data
                            $('#equipmentTypeDropdown').val(equipData.equipment_type);
                            $('#equipment_idrd').val(equipData.equipment_id);
                            $('#Equipment_name').val(equipData.Equipment_name);
                            $('#Company_name').val(equipData.Company_name);
                            $('#Model').val(equipData.Model);
                            $('#Serial_number').val(equipData.Serial_number);
                            $('#Registration_number').val(equipData.Registration_number);
                            $('#QR_code').val(equipData.QR_code);
                            $('#Purchase_date').val(equipData.Purchase_date);
                            $('#Warranty_date').val(equipData.Warranty_date);
                            $('#authselect2').val(equipData.authorised_by).trigger('change');
                            $('#orderselect2').val(equipData.order_by).trigger('change');
                            $('#reciveselect2').val(equipData.receive_by).trigger('change');
                            $('#year_of_manufacture').val(equipData.year_of_manufacture);
                            $('#detailseq').val(equipData.details);
                            $('#fuel_type').val(equipData.fuel_type);
                            $('#operational_use').val(equipData.operational_use);
                            $('#purchase_costeq').val(equipData.purchase_cost);
                            $('#current_value').val(equipData.current_value);
                            $('#asset_life_span').val(equipData.asset_life_span);
                            if (equipData.allocate_now == "1") {
                                $('#flexRadioDefault4').prop('checked', true);
                                $('#nextEquipBtn').prop('disabled', false);
                                // $('#addNewEquipment #euipsbmbtn').prop('disabled', true);
                            }
                            // $('#asset_id').val(assetData.asset_id);
                            $('#flexRadioDefault4').prop('checked', equipData.allocate_now2 == "1");

                        } catch (error) {
                            console.error("Invalid JSON in sessionStorage:", error);
                        }
                    }
                });

                $('#allocateEquipmentStaff').on('hidden.bs.modal', function() {
                    $('#equipmentassign')[0].reset();
                    $('#departmentid').val('').trigger('change');
                    $('#positionid').val('').trigger('change');
                    $('#employeeid').val('').trigger('change');

                    $('#equipment_id').val('');
                    $('.text-danger').text('');
                    $("#BtnSubmit").prop("disabled", false);
                });

                $('#addNewEquipment').on('hidden.bs.modal', function() {
                    $('#eqEditModalTitle').text('Add New Equipment');
                    $('#EquipmentsForm')[0].reset();
                    $('#authselect2').val('').trigger('change');
                    $('#orderselect2').val('').trigger('change');
                    $('#reciveselect2').val('').trigger('change');
                    $('#Equipment_ID').val('');
                    $('.text-danger').text('');
                    $("#BtnSubmit").prop("disabled", false);
                });

                $('#BackBtn').on('click', function() {
                    let formData = {};
                    $('#equipmentassign :input').each(function() {
                        let name = $(this).attr('name');
                        if (name) {
                            formData[name] = $(this).val();
                        }
                    });
                    sessionStorage.setItem('assignEquipData', JSON.stringify(formData));
                    let assetData = JSON.parse(sessionStorage.getItem('assignEquipData'));
                    console.log('equip', assetData);
                });


                $('#nextEquipBtn').click(function() {
                    let savedData = sessionStorage.getItem('assignEquipData');
                    if (savedData) {
                        try {
                            let assetData = JSON.parse(savedData);
                            console.log(assetData);
                            $('#asset_location').val(assetData.asset_location).trigger('change');
                            $('#departmentid').val(assetData.department_id).trigger('change');
                            $('#positionid').val(assetData.position_id).trigger('change');
                            $('#employeeid').val(assetData.employee_id).trigger('change');

                            $('input[name="equipment_id"]').val(assetData.equipment_id);
                            $('input[name="assignment_date"]').val(assetData.assignment_date);
                            // $('#allocateStaff').find('input[name="assigning_date"]').val(rowData.usage_purpose ||
                            // '');
                        } catch (error) {
                            console.error("Invalid JSON in sessionStorage:", error);
                        }
                    }
                });

                $('#EquipnmentTable').on('click', '.editequipment', function() {
                    const rowData = $('#EquipnmentTable').DataTable().row($(this).closest('tr')).data();
                    console.log('Row Data:', rowData);
                    // $('#BackBtnassign').addClass('d-none');
                    sessionStorage.removeItem('assignEquipData');

                    if (rowData) {
                        $('#allocateEquipmentStaff').find('select[name="asset_location"]').val(rowData
                            .asset_location ||
                            '').trigger('change');
                        $('#allocateEquipmentStaff').find('select[name="department_id"]').val(rowData
                                .departmentid || '')
                            .trigger('change');
                        $('#allocateEquipmentStaff').find('select[name="position_id"]').val(rowData
                                .positionid || '')
                            .trigger('change');
                        $('#allocateEquipmentStaff').find('select[name="employee_id"]').val(rowData
                                .employeeid || '')
                            .trigger('change');

                        $('#allocateEquipmentStaff').find('input[name="assignment_date"]').val(rowData
                            .assignment_date || '');
                    } else {
                        console.error('Failed to fetch row data.');
                    }
                });



                function loadEquiptData(storedEuiptId) {
                    $('#eqEditModalTitle').text('Update Equipment');
                    const equipmentid = storedEuiptId;

                    $.get(`/equipment/${equipmentid}/edit`, function(data) {
                        console.log(data); // Ensure `data.id` exists
                        $('#Equipment_ID').val(data.id);
                        $('select[name="equipment_type"]').val(data.equipment_type);
                        $('input[name="equipment"]').val(data.equipment_id);
                        $('input[name="Equipment_name"]').val(data.equipment_name);
                        $('input[name="Company_name"]').val(data.company_name);
                        $('input[name="Model"]').val(data.model);
                        $('input[name="Serial_number"]').val(data.serial_number);
                        $('input[name="Registration_number"]').val(data.registration_number);
                        $('input[name="QR_code"]').val(data.qr_code);
                        $('input[name="Purchase_date"]').val(data.purchase_date);
                        $('input[name="Warranty_date"]').val(data.warranty_date);
                        $('select[name="authorised_by"]').val(data.authorised_by).trigger('change');
                        $('select[name="order_by"]').val(data.order_by).trigger('change');
                        $('select[name="receive_by"]').val(data.receive_by).trigger('change');
                        $('input[name="year_of_manufacture"]').val(data.year_of_manufacture);
                        $('textarea[name="details"]').val(data.details);
                        $('input[name="fuel_type"]').val(data.fuel_type);
                        $('input[name="operational_use"]').val(data.operational_use);
                        $('input[name="purchase_cost"]').val(data.purchase_cost);
                        $('input[name="current_value"]').val(data.current_value);
                        $('input[name="asset_life_span"]').val(data.asset_life_span);
                    });
                    $('#addNewEquipment').modal('show');

                }

                // Attach to click event
                $(document).on('click', '#BackBtn', function() {
                    let storedEuiptId = sessionStorage.getItem('tempEquipId');
                    console.log('back', storedEuiptId);
                    loadEquiptData(storedEuiptId);
                });

                $('#EquipnmentTable').on('click', '.editequipment', function() {
                    const equipmentid = $(this).data('id');
                    $('#eqEditModalTitle').text('Update Equipment');
                    sessionStorage.setItem('tempEquipId', $(this).data('id'));

                    $.get(`/equipment/${equipmentid}/edit`, function(data) {
                        console.log(data); // Ensure `data.id` exists
                        $('#Equipment_ID').val(data.id);
                        $('select[name="equipment_type"]').val(data.equipment_type);
                        $('input[name="equipment"]').val(data.equipment_id);
                        $('input[name="Equipment_name"]').val(data.equipment_name);
                        $('input[name="Company_name"]').val(data.company_name);
                        $('input[name="Model"]').val(data.model);
                        $('input[name="Serial_number"]').val(data.serial_number);
                        $('input[name="Registration_number"]').val(data.registration_number);
                        $('input[name="QR_code"]').val(data.qr_code);
                        $('input[name="Purchase_date"]').val(data.purchase_date);
                        $('input[name="Warranty_date"]').val(data.warranty_date);
                        $('select[name="authorised_by"]').val(data.authorised_by).trigger('change');
                        $('select[name="order_by"]').val(data.order_by).trigger('change');
                        $('select[name="receive_by"]').val(data.receive_by).trigger('change');
                        $('input[name="year_of_manufacture"]').val(data.year_of_manufacture);
                        $('textarea[name="details"]').val(data.details);
                        $('input[name="fuel_type"]').val(data.fuel_type);
                        $('input[name="operational_use"]').val(data.operational_use);
                        $('input[name="purchase_cost"]').val(data.purchase_cost);
                        $('input[name="current_value"]').val(data.current_value);
                        $('input[name="asset_life_span"]').val(data.asset_life_span);


                        $('#addNewEquipment').modal('show');
                    });
                });
            });
        </script>


        {{-- Asset Js Code Here --}}
        <script>
            $(document).ready(function() {
                $("#addasset").submit(function(event) {
                    event.preventDefault();


                    var form = $("#addasset")[0];
                    var formData = new FormData(form);

                    $("#btnSubmit").prop("disabled", true);

                    const assetId = $('#assetId').val();
                    if (assetId) {
                        formData.append('_method', 'PUT');
                    }

                    const url = assetId ? `/assets/${assetId}` : '{{ route('new.assets') }}';
                    const method = assetId ? 'POST' : 'POST';

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                // $('#flash-message-container').html(response.flasher);

                                $('#addNewAsset').modal('hide');
                                $('#assetTable').DataTable().ajax.reload(null,
                                    false);
                                if (response.redirect_to_assignment) {
                                    $('#allocateStaff').modal('show');
                                    $('input[name="asset_id_new"]').val(response.asset_id_new);
                                    // $('input[name="department_id"]').val(response.department_id);
                                    // $('input[name="position_id"]').val(response.position_id);
                                    // $('input[name="staff_id"]').val(response.staff_id);
                                    // $('input[name="employee_id"]').val(response.employee_id);
                                    // $('input[name="assigning_date"]').val(response.assigning_date);
                                    // $('input[name="review_date"]').val(response.review_date);
                                    // $('input[name="usage_purpose"]').val(response.usage_purpose);
                                    sessionStorage.setItem('assetFormData', JSON.stringify(response
                                        .data));

                                }
                                if (!response.redirect_to_assignment) {
                                    $('#flash-message-container').html(response.flasher);

                                }

                                $('#addNewAsset').modal('hide');
                                //    $('#addNewAsset').addClass('d-none');

                                $("#btnSubmit").prop("disabled", false);

                                // $('#addasset')[0].reset();
                            }

                        },
                        error: function(xhr) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);

                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;

                                if (errors.asset_name) {
                                    $('#nameError').text(errors.asset_name[
                                        0]);
                                }
                                $('#flash-message-container').html(xhr.responseJSON.flasher);
                            }

                            console.log(xhr);
                            $("#btnSubmit").prop("disabled", false);
                        }
                    });
                });
            });


            $('#uploadDocumentModal').on('hidden.bs.modal', function() {
                $('#uploadDocumentForm')[0].reset();
            })
            $('#editDocumentModal').on('hidden.bs.modal', function() {
                $('#editDocumentForm')[0].reset();
            })
            $('#uploadDocumentModalE').on('hidden.bs.modal', function() {
                $('#uploadDocumentFormE')[0].reset();
            })
            $('#editDocumentModalE').on('hidden.bs.modal', function() {
                $('#editDocumentFormE')[0].reset();
            })

            function AssetInitializeMultiSelect(element) {
                $(`${element}`).select2({
                    dropdownAutoWidth: true,
                    dropdownParent: $('#allocateStaff'),
                    templateResult: formatOption,
                    templateSelection: formatSelection,
                    closeOnSelect: false,
                })

                function formatOption(option) {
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
                            '<span class="airport-option-name">' + option.element.dataset.name + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.iata + ' | ' + option.element.dataset.name;
                    }
                }

                $(`${element}`).on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop(
                            'selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $(`${element}`).on('change', function() {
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

            AssetInitializeMultiSelect('#AssetAssigEmployeeId');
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

            $('#BackBtnassign').click(function() {
                let savedData = sessionStorage.getItem('assetFormData');

                if (savedData) {
                    try {
                        let assetData = JSON.parse(savedData);
                        console.log(assetData);
                        $('#addAssetEditModalTitle').text('Add New Asset');

                        $('#assetTypeDropdown').val(assetData.asset_type);
                        $('#asset_id').val(assetData.asset_id);
                        $('#asset_name').val(assetData.asset_name);
                        $('#brand').val(assetData.brand);
                        $('#model').val(assetData.model);
                        $('#serial_number').val(assetData.serial_number);
                        $('#details').val(assetData.details);
                        $('#purchase_date').val(assetData.purchase_date);
                        $('#warranty_expiry_date').val(assetData.warranty_expiry_date);
                        $('#purchase_cost').val(assetData.purchase_cost);
                        $('#condition').val(assetData.condition);
                        $('.location').val(assetData.current_location).trigger('change');
                        $('.auth').val(assetData.authorised_by).trigger('change');
                        $('.order').val(assetData.order_by).trigger('change');
                        $('.recive').val(assetData.receive_by).trigger('change');
                        $(`.AssetAllocate[name="allocate_now"][value="${assetData.assignment.is_assigned}"]`)
                            .prop('checked',
                                true);
                        if (assetData.assignment.is_assigned) {
                            $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
                            $("#btnSubmit").addClass("disabled").attr("disabled", "true");
                        }

                        if (assetData.allocate_now == "1") {
                            $('#flexRadioDefault2').prop('checked', true);
                            $('#nextAssetButton').prop('disabled', false);
                        }

                        if (assetData.asset_id) {
                            $('#asset_id').val(assetData.asset_id);
                            console.log('Assetid', assetData.asset_id);
                        }


                        // Check "allocate now" if applicable
                        $('#allocate_now').prop('checked', assetData.allocate_now == "1");

                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                }
                $('#allocateStaff').modal('hide');
                $('#addNewAsset').modal('show');
            });

            $('#nextAssetButton').on('click', function() {
                let formData = {};
                $('#addasset :input').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });
                sessionStorage.setItem('AssetData', JSON.stringify(formData));
                let assetData = JSON.parse(sessionStorage.getItem('AssetData'));
                console.log('asset', assetData);
            });


            $('#addNewAsset').on('hidden.bs.modal', function() {
                $('#addAssetEditModalTitle').text('Add New Asset');
                $('#addasset')[0].reset();
                $('#asset_id').val('');
                $('.order').val('').trigger('change');
                $('.location').val('').trigger('change');
                $('.auth').val('').trigger('change');
                $('.recive').val('').trigger('change');
                $('.text-danger').text('');
                $("#btnSubmit").addClass("disabled").attr("disabled", true);
                $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");

            });

            $('#allocateStaff').on('hidden.bs.modal', function() {
                $('#BackBtnassign').removeClass('d-none');
                $('#assignAssetForm')[0].reset();
                $('#department_id').val('').trigger('change');
                $('#position_id').val('').trigger('change');
                $('#staff_id').val('').trigger('change');
                $('#employee_id').val('').trigger('change');
                $('#asset_id').val('');
                $('.text-danger').text('');
                $("#btnsub").prop("disabled", false);
            });

            $('#BackBtnassign').on('click', function() {
                let formData = {};
                $('#assignAssetForm :input').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });
                sessionStorage.setItem('assignAssetData', JSON.stringify(formData));
                let assetData = JSON.parse(sessionStorage.getItem('assignAssetData'));
                console.log('check', assetData);
            });


            $('#nextAssetButton').click(function() {
                let savedData = sessionStorage.getItem('assignAssetData');
                console.log('savedata', savedData);

                if (savedData) {
                    try {
                        let assetData = JSON.parse(savedData);
                        console.log('assetdata', assetData);
                        let AssetAssigEmpId = JSON.parse(assetData.employee_id);
                        $('#AssetAssigEmployeeId').val(AssetAssigEmpId).trigger('change');
                        $('#department_id').val(assetData.department_id).trigger('change');
                        $('#position_id').val(assetData.position_id).trigger('change');
                        $('#staff_id').val(assetData.staff_id).trigger('change');
                        $('#flexCheckDefault2').prop('checked', assetData.flexCheckstaff === "1");
                        $('#flexCheckDefault').prop('checked', assetData.flexCheckAccountability === "1");
                        $('input[name="asset_id_new"]').val(assetData.asset_id_new);
                        $('input[name="assigning_date"]').val(assetData.assigning_date);
                        $('input[name="review_date"]').val(assetData.review_date);
                        $('input[name="usage_purpose"]').val(assetData.usage_purpose);
                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                }
            });
            $(document).ready(function() {
                $("#assignAssetForm").submit(function(event) {
                    event.preventDefault();

                    var form = $("#assignAssetForm")[0];
                    var formData = new FormData(form);
                    $("#btnSubmit").prop("disabled", true);

                    $.ajax({
                        url: "{{ route('assign.asset') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response.message);
                            $('#allocateStaff').modal('hide');
                            $("#btnSubmit").prop("disabled", false);
                            $('#assetTable').DataTable().ajax.reload(null,
                                false);
                            $('#flash-message-container').html(response.flasher);
                        },
                        error: function(xhr) {
                            $("#btnSubmit").prop("disabled", false);

                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;

                                if (errors.employee_id) {
                                    $('#employeeError').text(errors.employee_id[0]);
                                }

                                if (xhr.responseJSON.flasher) {
                                    $('#flash-message-container').html(xhr.responseJSON.flasher);
                                }
                            } else {
                                console.error("Unexpected Error: " + xhr.responseText);
                                $('#flash-message-container').html("Something went wrong");

                            }
                        }
                    });
                });
            });

            $(document).ready(function() {
                $('#assetTable').DataTable({
                    ajax: "{{ route('asset.assignments.data') }}",
                    processing: true,
                    searching: true,
                    scrollX: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#assetTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    fixedHeader: true,
                    columns: [{
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'asset_name',
                            name: 'asset_name',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_id',
                            name: 'asset_id',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_type',
                            name: 'asset_type',
                            defaultContent: 'N/A'
                        },

                        {
                            data: 'brand',
                            name: 'brand',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'model',
                            name: 'model',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'serial_number',
                            name: 'serial_number',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'details',
                            name: 'details',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_date',
                            name: 'purchase_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'warranty_expiry_date',
                            name: 'warranty_expiry_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_cost',
                            name: 'purchase_cost',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'condition',
                            name: 'condition',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'current_location',
                            name: 'current_location',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'authorised_by',
                            name: 'authorised_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'order_by',
                            name: 'order_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'receive_by',
                            name: 'receive_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'department_acc',
                            name: 'department',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'position',
                            name: 'position',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'staff_id',
                            name: 'employee',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'documentD',
                            name: 'documentD',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (row.department_acc && data && data !== 'N/A') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="blueBtn w-70px viewDocument rounded-start" data-url="${data}">View</button>
                              <button class="editBtn w-70px editDocument" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-70px deleteDocument rounded-end" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.department_acc) {
                                    return `<button class="uploadBtn rounded uploadDocument" data-id="${row.id}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
</svg>Upload</button>`;
                                } else {
                                    return '';
                                }
                            },
                            defaultContent: '',
                        },
                        {
                            data: 'asset_status',
                            name: 'asset_status',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'assigned_by',
                            name: 'assigned_by',
                            defaultContent: 'N/A'
                        },
                        // {
                        //     data: 'department',
                        //     name: 'department',
                        //     defaultContent: 'N/A'
                        // },
                        // {
                        //     data: 'position',
                        //     name: 'position',
                        //     defaultContent: 'N/A'
                        // },
                        {
                            data: 'employee',
                            name: 'employee',
                            defaultContent: 'N/A'
                        },

                        {
                            data: 'documentE',
                            name: 'documentE',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== 'N/A') {
                                    return `
            <div class="btn-group btn-group-sm" role="group">
            <button class="blueBtn w-70px viewDocument rounded-start" data-url="${data}">View</button>
            <button class="editBtn w-70px editDocumentE" data-id="${row.id}">Edit</button>
            <button class="deleteBtn w-70px deleteDocumentE rounded-end" data-id="${row.id}">Delete</button>
            </div>`;
                                } else if (row.employee) {
                                    return `<button class="uploadBtn rounded uploadDocumentE" data-id="${row.id}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
</svg>Upload</button>`;
                                } else {
                                    return '';
                                }
                            },
                            defaultContent: '',
                        },
                        // { data: 'documentE', name: 'document', defaultContent: `<button class="blueBtn rounded">Upload</button>` },
                        {
                            data: 'assignment_date',
                            name: 'assignment_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'review_date',
                            name: 'review_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'usage_purpose',
                            name: 'usage_purpose',
                            defaultContent: ' '
                        },
                        {
                            data: 'asset_location',
                            name: 'asset_location',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'action',
                            class: 'text-center',
                            name: 'action',
                            render: function(data, type, row) {

                                if (row.is_assigned) {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-65px" data-id="${row.id}">Edit</button>
                    <button class="darkbluebg text-white border-0 w-65px" data-bs-toggle="modal" data-bs-target="#UnassignStaff">Unassign</button>
                    <button class="deleteBtn deleteasset rounded-end w-65px" data-id="${row.id}">Delete</button>
                </div>`;
                                } else {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-65px" data-id="${row.id}">Edit</button>
                    <button class="darkbluebg text-white border-0 w-65px"  data-bs-toggle="modal" data-bs-target="#allocateStaff" id="assignToStaff">Assign</button>
                    <button class="deleteBtn deleteasset rounded-end w-65px" data-id="${row.id}">Delete</button>
                </div>`;
                                }
                            },
                            defaultContent: ''
                        }
                    ]
                });
                var table = $('#assetTable').DataTable();

                $('#search-input').on('keyup', function() {
                    table.search(this.value).draw();
                });
            });

            function loadAssetData(storedAssetId) {
                $('#addAssetEditModalTitle').text('Edit Asset');


                $.ajax({
                    url: `/assets/${storedAssetId}`,
                    type: 'GET',
                    success: function(response) {
                        console.log('resposne', response)
                        $('#assetId').val(response.id);
                        $('select[name="asset_type"]').val(response.asset_type).trigger('change');
                        $('input[name="asset"]').val(response.asset);
                        $('input[name="asset_name"]').val(response.asset_name);
                        $('input[name="brand"]').val(response.brand);
                        $('input[name="model"]').val(response.model);
                        $('input[name="serial_number"]').val(response.serial_number);
                        $('textarea[name="details"]').val(response.details);
                        $('input[name="purchase_date"]').val(response.purchase_date);
                        $('input[name="warranty_expiry_date"]').val(response.warranty_expiry_date);
                        $('input[name="purchase_cost"]').val(response.purchase_cost);
                        $('input[name="condition"]').val(response.condition);
                        $('select[name="current_location"]').val(response.current_location).trigger('change');
                        $('select[name="authorised_by"]').val(response.authorised_by).trigger('change');
                        $('select[name="order_by"]').val(response.order_by).trigger('change');
                        $('select[name="receive_by"]').val(response.receive_by).trigger('change');

                    },
                    error: function(xhr) {
                        console.error('Error fetching asset details:', xhr);
                    }
                });

                $('#addNewAsset').modal('show');
            }

            // Attach to click event
            $(document).on('click', '#BackBtnassign', function() {
                let storedAssetId = sessionStorage.getItem('tempAssetId');
                console.log(storedAssetId);
                loadAssetData(storedAssetId);
            });


            $(document).on('click', '.editasset', function() {
                const assetId = $(this).data('id');
                sessionStorage.setItem('tempAssetId', $(this).data('id'));


                $('#addAssetEditModalTitle').text('Edit Asset');

                $.ajax({
                    url: `/assets/${assetId}`,
                    type: 'GET',
                    success: function(response) {
                        console.log(response);
                        $('#assetId').val(response.id);
                        $('select[name="asset_type"]').val(response.asset_type).trigger(
                            'change');
                        $('input[name="asset"]').val(response.asset_id);
                        $('input[name="asset_name"]').val(response.asset_name);
                        $('input[name="brand"]').val(response.brand);
                        $('input[name="model"]').val(response.model);
                        $('input[name="serial_number"]').val(response.serial_number);
                        $('textarea[name="details"]').val(response.details);
                        $('input[name="purchase_date"]').val(response.purchase_date);
                        $('input[name="warranty_expiry_date"]').val(response.warranty_expiry_date);
                        $('input[name="purchase_cost"]').val(response.purchase_cost);
                        console.log(response.order_by);
                        $('input[name="condition"]').val(response.condition);
                        $('select[name="current_location"]').val(response.current_location).trigger(
                            'change');
                        $('select[name="authorised_by"]').val(response.authorised_by).trigger('change');
                        $('select[name="order_by"]').val(response.order_by).trigger('change');
                        $('select[name="receive_by"]').val(response.receive_by).trigger('change');
                        $(`.AssetAllocate[name="allocate_now"][value="${response.assignment.is_assigned}"]`)
                            .prop('checked',
                                true);
                        if (response.assignment.is_assigned) {
                            $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
                            $("#btnSubmit").addClass("disabled").attr("disabled", "true");
                        }

                    },
                    error: function(xhr) {
                        console.error('Error fetching asset details:', xhr);
                    }
                });


                $('#addNewAsset').modal('show');
            });





            $('#assetTable').on('click', '.deleteasset', function() {
                const assetId = $(this).data('id'); // Get the asset ID from the button's data-id attribute

                if (confirm("Are you sure you want to delete this?")) {
                    $.ajax({
                        url: `/assets/${assetId}`,
                        type: 'DELETE',
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            $('#assetTable').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });


            $(document).ready(function() {

                $('#assetTable').on('click', 'button[data-bs-target="#UnassignStaff"]', function() {

                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();


                    $('#UnassignStaff').find('input[name="asset_name"]').val(rowData.asset_name);
                    $('#UnassignStaff').find('input[name="returned_from"]').val(rowData.employee);
                    $('#UnassignStaff').find('input[name="asset_id"]').val(rowData.id);

                });
                $('#assetTable').on('click', '.editasset', function() {

                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();
                    console.log('Row Data:', rowData);
                    // $('#BackBtnassign').addClass('d-none');
                    sessionStorage.removeItem('assignAssetData'); // Clear stored data

                    if (rowData) {
                        if (rowData.department_id) {
                            $('#flexCheckDefault').prop('checked', true).val('1'); // Check and set value to 1
                        } else {
                            $('#flexCheckDefault').prop('checked', false).val(''); // Uncheck and clear value
                        }

                        if (rowData.employee_id) {
                            $('#flexCheckDefault2').prop('checked', true).val('1'); // Check and set value to 1
                        } else {
                            $('#flexCheckDefault2').prop('checked', false).val(''); // Uncheck and clear value
                        }

                        $('#allocateStaff').find('select[name="department_id"]').val(rowData.department_id ||
                            '').trigger('change');
                        $('#allocateStaff').find('select[name="position_id"]').val(rowData.position_id || '')
                            .trigger('change');
                        $('#allocateStaff').find('select[name="staff_id"]').val(rowData.staff_id_uni || '')
                            .trigger('change');
                        let jsonString = JSON.stringify(rowData.employee_id);
                        let AssetAssigEmpId = JSON.parse(jsonString);
                        console.log('AssetAssigEmpId', AssetAssigEmpId);
                        $('#allocateStaff').find('select[name="employee_id[]"]').val(AssetAssigEmpId || '')
                            .trigger('change');
                        $('#allocateStaff').find('input[name="assigning_date"]').val(rowData.assignment_date ||
                            '');
                        $('#allocateStaff').find('input[name="review_date"]').val(rowData.review_date || '');
                        $('#allocateStaff').find('input[name="usage_purpose"]').val(rowData.usage_purpose ||
                            '');
                        $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id || '');

                    } else {
                        console.error('Failed to fetch row data.');
                    }
                });

                $('#assetTable').on('click', 'button[data-bs-target="#allocateStaff"]', function() {
                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();
                    console.log('Row Data:', rowData);
                    // $('#BackBtnassign').addClass('d-none');

                    if (rowData) {

                        if (rowData.department_id) {
                            $('#flexCheckDefault').prop('checked', true);
                            $(this).val('1'); // Set value to 1 when checked
                        } else {
                            $('#flexCheckDefault').prop('checked', false);
                        }
                        if (rowData.employee_id) {
                            $('#flexCheckDefault2').prop('checked', true);
                            $(this).val('1'); // Set value to 1 when checked
                        } else {
                            $('#flexCheckDefault2').prop('checked', false);
                        }

                        $('#allocateStaff').find('select[name="department_id"]').val(rowData.department_id ||
                            '').trigger('change');
                        $('#allocateStaff').find('select[name="position_id"]').val(rowData.position_id || '')
                            .trigger('change');
                        $('#allocateStaff').find('select[name="staff_id"]').val(rowData.staff_id_uni || '')
                            .trigger('change');
                        $('#allocateStaff').find('select[name="employee_id"]').val(rowData.employee_id || '')
                            .trigger('change');
                        $('#allocateStaff').find('input[name="assigning_date"]').val(rowData.assignment_date ||
                            '');
                        $('#allocateStaff').find('input[name="review_date"]').val(rowData.review_date || '');
                        $('#allocateStaff').find('input[name="usage_purpose"]').val(rowData.usage_purpose ||
                            '');
                        $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id || '');

                    } else {
                        console.error('Failed to fetch row data.');
                    }
                });
            });


            $(document).ready(function() {

                $('#assetTable').on('click', 'button#allocateStaff', function() {

                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

                    // Populate the Assign modal fields with the row data
                    $('#allocateStaff').find('select[name="department_id"]').val(rowData.department);
                    $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id);

                    // Open the modal (Bootstrap automatically handles this via data-bs-target)
                });
            });


            // clear retrun form

            $(document).ready(function() {
                // Clear the form fields when the modal is closed
                $('#UnassignStaff').on('hidden.bs.modal', function() {
                    // Reset the form
                    $('#returnForm')[0].reset();
                    $('#e_id').val('').trigger('change');
                    // $('#p_id').empty();
                    // $('#d_id').empty();
                    // $('#e_id').empty();
                    // Clear specific fields if needed
                    $('#returnForm input[type="hidden"]').val('');
                    $('#returnForm select').prop('selectedIndex', 0);
                    $('#returnForm input').val('');
                });
            });



            $('#returnsubmit').on('click', function() {
                const formData = new FormData($('#returnForm')[0]);
                $("#returnsubmit").prop("disabled", true);

                $.ajax({
                    url: '/return-Form',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $("#returnsubmit").prop("disabled", false)
                        $('#flash-message-container').html(response.flasher);

                        $("#returnsubmit").prop("disabled", false);

                        // alert('Document Unassigne successfully!');
                        $('#UnassignStaff').modal('hide');
                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                        $("#returnsubmit").prop("disabled", false);
                    },
                });
            });

            $(document).on('click', '.editDocumentE', function() {
                const id = $(this).data('id');
                $('#documentIdE').val(id);
                console.log('Edit document for ID:', id);
                $('#editDocumentModalE').modal('show');
            });

            $('#saveDocumentE').on('click', function() {
                const formData = new FormData($('#editDocumentFormE')[0]);

                $.ajax({
                    url: '/edit-documentE',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // alert('Document updated successfully!');
                        $('#editDocumentModalE').modal('hide');
                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                        $('#flash-message-container').html(response.flasher);
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });



            $(document).on('click', '.deleteDocumentE', function() {
                const id = $(this).data('id');
                console.log('Delete document for ID:', id);

                if (confirm("Are you sure you want to delete this?")) {

                    // Perform the delete operation via AJAX
                    $.ajax({
                        url: `/asset-assignment/${id}/delete-documentE`, // Backend route for deleting the document
                        type: 'DELETE',
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                        },
                        error: function(xhr) {
                            $('#flash-message-container').html('There was an error deleting the document.');
                        },
                    });
                }
            });




            $(document).on('click', '.uploadDocumentE', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);

                // Set the assignment ID in the hidden input
                $('#uploadDocumentIdE').val(id);

                // Show the modal
                $('#uploadDocumentModalE').modal('show');
            });

            // Handle the file upload form submission
            $('#uploadDocumentButtonE').on('click', function() {
                const formData = new FormData($('#uploadDocumentFormE')[0]);

                $.ajax({
                    url: '/upload-documentE', // Backend route for upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#uploadDocumentModalE').modal('hide');
                        $('#flash-message-container').html(response.flasher);

                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });


            $(document).on('click', '.viewDocument', function() {
                const url = $(this).data('url');
                $('#documentImage').attr('src', url);
                $('#documentModal').modal('show');
            });

            $(document).on('click', '.editDocument', function() {
                const id = $(this).data('id');
                $('#documentId').val(id); // Populate the modal form with the document ID
                $('#editDocumentModal').modal('show');
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            // Save updated document
            $('#saveDocument').on('click', function() {
                const formData = new FormData($('#editDocumentForm')[0]);

                $.ajax({
                    url: '/edit-document', // Backend route for editing
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#editDocumentModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);

                        $('#assetTable').DataTable().ajax.reload();
                        // location.reload(); // Optionally refresh the table
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });


            $(document).on('click', '.deleteDocument', function() {
                const id = $(this).data('id');
                console.log('Delete document for ID:', id);

                if (confirm("Are you sure you want to delete this?")) {

                    $.ajax({
                        url: `/asset-assignment/${id}/delete-document`,
                        type: 'DELETE',
                        success: function(response) {
                            // Show success popup
                            $('#flash-message-container').html(response.flasher);

                            // Reload the DataTable
                            $('#assetTable').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            $('#flash-message-container').html(
                                'Failed to delete the document. Please try again.');
                        },
                    });
                }
            });

            $(document).on('click', '.uploadDocument', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);

                // Set the assignment ID in the hidden input
                $('#uploadDocumentId').val(id);

                // Show the modal
                $('#uploadDocumentModal').modal('show');
            });

            // Handle the file upload form submission
            $('#uploadDocumentButton').on('click', function() {
                const formData = new FormData($('#uploadDocumentForm')[0]);

                $.ajax({
                    url: '/upload-document', // Backend route for upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        // alert('Document uploaded successfully!');
                        $('#uploadDocumentModal').modal('hide');
                        $('#assetTable').DataTable().ajax.reload();

                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });
        </script>


        {{-- Equipment Type Js Code Here --}}
        <script>
            function refreshEquipmentTypeDropdown() {


                $.ajax({
                    url: '/equipment-types',
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {

                            let options = '<option value="">Select Equipment Type</option>';
                            response.data.forEach(function(type) {
                                options += `<option value="${type.id}">${type.name}</option>`;
                            });
                            $('#equipmentTypeDropdown').html(options);
                        }
                    },
                    error: function() {
                        alert('Failed to load equipment types.');
                    },
                });
            }
            refreshEquipmentTypeDropdown()

            $(document).ready(function() {
                $('#addEquipmentsNewType').on('hidden.bs.modal', function() {

                    $('#Equipment_type')[0].reset();
                    $('#EquipmentTypeModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Add Equipment Type');
                    });

                    $('#nameError').text('');


                    $('#ActionMethod').val('add');
                    $('#equipmentTypeId').val('');


                    $('#output').hide().text('');
                });
            });
            $(document).ready(function() {

                $("#addNewEquipment").click(function() {
                    $("#Equipment_type")[0].reset();
                    $("#ActionMethod").val("add");
                    $("#equipmentTypeId").val("");
                    // $("#btnSubmit").text("Add Equipment Type"); // Update button text
                    // $('#addEquipmentsNewType').modal('show'); // Show the modal
                });

                $('#equipmentTypeTable').on('click', '.edit-btn', function() {
                    const id = $(this).data('id');
                    $('#EquipmentTypeModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Edit Equipment Type');
                    });
                    $.ajax({
                        url: `/equipment-types/${id}/edit`,
                        type: 'GET',
                        success: function(response) {
                            const equipmentType = response.equipmentType;

                            if (equipmentType) {
                                $("#Ename").val(equipmentType.name);
                                $("#ActionMethod").val("edit");
                                $("#equipmentTypeId").val(equipmentType.id);
                                $('#addEquipmentsNewType').modal('show');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Unable to fetch equipment type data.',
                            });
                        },
                    });
                });


                $("#Equipment_type").on("submit", function(e) {
                    e.preventDefault();

                    const ActionMethod = $("#ActionMethod").val();
                    const id = $("#equipmentTypeId").val();
                    const formData = $(this).serialize();
                    const url = ActionMethod === "edit" ? `/equipment-types/${id}` : "/equipment-types";
                    const method = ActionMethod === "edit" ? "PUT" : "POST";

                    $("#btnSubmit").prop("disabled", true);

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);

                            $('#addEquipmentsNewType').modal('hide');
                            $("#Equipment_type")[0].reset();
                            $("#btnSubmit").prop("disabled", false);
                            $('#equipmentTypeTable').DataTable().ajax.reload(null,
                                false);
                            refreshEquipmentTypeDropdown()
                        },
                        error: function(xhr) {
                            $("#btnSubmit").prop("disabled", false);

                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;


                                if (errors && errors.name) {
                                    $('#flash-message-container').html(xhr.responseJSON
                                        .flasher); // Show flasher message
                                    $("#nameError").text(errors.name[0]);
                                }
                            } else {
                                $('#flash-message-container').html(
                                    '<div class="alert alert-danger">Something went wrong!</div>'
                                );
                            }
                        }
                    });
                });
            });
            $(document).ready(function() {
                const equipmentTypeTable = $('#equipmentTypeTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#equipmentTypeTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    ajax: {
                        url: '/equipment-types-data',
                        type: 'GET',
                    },
                    columns: [{
                            data: null,
                            name: 'serial',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by'
                        },
                        {
                            data: 'created_date',
                            name: 'created_date'
                        },
                        {
                            data: 'updated_by',
                            name: 'updated_by'
                        },
                        {
                            data: 'updated_date',
                            name: 'updated_date'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                    ],
                });
                var table = $('#equipmentTypeTable').DataTable();
                $('#search-input-equipment').on('keyup', function() {
                    table.search(this.value).draw();
                });


                $('#equipmentTypeTable').on('click', '.delete-btn', function() {
                    const id = $(this).data('id');
                    console.log(id);

                    if (confirm("Are you sure you want to delete this?")) {

                        $.ajax({
                            url: `/equipment-types/${id}/delete`,
                            type: 'DELETE',
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                equipmentTypeTable.ajax.reload();
                            },

                            error: function(xhr) {
                                alert('Error deleting asset type');
                            },
                        });
                    }
                });
            });
        </script>

        {{-- Asset Type Js Code Here --}}

        <script>
            function refreshAssetTypeDropdown() {

                $.ajax({
                    url: '/asset-types',
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {

                            let options = '<option value="">Select Asset Type</option>';
                            response.data.forEach(function(type) {
                                options += `<option value="${type.id}">${type.name}</option>`;
                            });
                            $('#assetTypeDropdown').html(options);
                        }
                    },
                    error: function() {
                        alert('Failed to load asset types.');
                    },
                });
            }
            refreshAssetTypeDropdown()





            $(document).ready(function() {

                $('#addNewType').on('hidden.bs.modal', function() {

                    $('#asset-type')[0].reset();
                    $('#AssetTypeModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Add Assest Type');
                    });
                    $('#nameError').text('');
                    $('#actionType').val('add');
                    $('#assetTypeId').val('');
                    $('#output').hide().text('');
                });
            });

            $(document).ready(function() {

                $("#addNewTypeBtn").click(function() {
                    $("#asset-type")[0].reset();
                    $("#actionType").val("add");
                    $("#assetTypeId").val("");
                    // $("#btnSubmit").text("Add Asset Type"); // Update button text
                    $('#addNewType').modal('show');
                });


                $('#assetTypeTable').on('click', '.edit-btn', function() {
                    const id = $(this).data('id');
                    $('#AssetTypeModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Edit Assest Type');
                    });

                    $.ajax({
                        url: `/asset-types/${id}/edit`,
                        type: 'GET',
                        success: function(response) {
                            const assetType = response.assetType;
                            $("#name").val(assetType.name);
                            $("#actionType").val("edit");
                            $("#assetTypeId").val(assetType.id);
                            $('#addNewType').modal('show');
                            refreshAssetTypeDropdown()

                        },
                        error: function(xhr) {
                            console.log(xhr);
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Failed to fetch asset type data.',
                            });
                        },
                    });
                });


                $("#asset-type").on("submit", function(e) {
                    e.preventDefault();

                    const actionType = $("#actionType").val();
                    const id = $("#assetTypeId").val();
                    const formData = $(this).serialize();
                    const url = actionType === "edit" ? `/asset-types/${id}` : "{{ route('Assets.type') }}";
                    const method = actionType === "edit" ? "PUT" : "POST";

                    $("#btnSubmit").prop("disabled", true);

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        success: function(response) {
                            if (response.success) {

                                $('#flash-message-container').html(response.flasher);

                                $('#addNewType').modal('hide');

                                $("#asset-type")[0].reset();

                                $("#btnSubmit").prop("disabled", false);

                                refreshAssetTypeDropdown()

                                const table = $('#assetTypeTable').DataTable();
                                table.ajax.reload(null, false);
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;

                                if (errors.name) {
                                    $('#nameError').text(errors.name[0]);
                                }

                                $('#flash-message-container').html(xhr.responseJSON.flasher);
                            }
                        },
                    });
                });
            });

            $(document).ready(function() {
                const assetTypeTable = $('#assetTypeTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    ajax: {
                        url: '/asset-types-data',
                        type: 'GET',
                    },
                    initComplete: function() {
                        const $tableWrapper = $('#assetTypeTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    columns: [{
                            data: null,
                            name: 'serial',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by'
                        },
                        {
                            data: 'created_date',
                            name: 'created_date'
                        },
                        {
                            data: 'updated_by',
                            name: 'updated_by'
                        },
                        {
                            data: 'updated_date',
                            name: 'updated_date'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                    ],
                });
                var table = $('#assetTypeTable').DataTable();
                $('#search-input-type').on('keyup', function() {
                    table.search(this.value).draw();
                });

                $('#assetTypeTable').on('click', '.delete-btn', function() {
                    const id = $(this).data('id');
                    if (confirm("Are you sure you want to delete this?")) {

                        $.ajax({
                            url: `/assets-types/${id}/delete`,
                            type: 'DELETE',
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                assetTypeTable.ajax.reload();
                            },
                            error: function(xhr) {
                                alert('Error deleting asset type');
                            },
                        });
                    }
                });
            });
        </script>


        {{-- Other Js Code Here --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const assetTypeDropdown = document.querySelector('select[name="asset_type"]');
                const assetIdInput = document.querySelector('input[name="asset"]');

                assetTypeDropdown.addEventListener('change', function() {
                    const assetType = assetTypeDropdown.value;

                    if (assetType) {
                        // Make an AJAX request to fetch the next asset ID
                        fetch(`/get-next-asset-id/${assetType}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.nextAssetId) {
                                    // Update the input field with the next asset ID
                                    assetIdInput.value = data.nextAssetId;
                                }
                            })
                            .catch(error => console.error('Error fetching asset ID:', error));
                    } else {
                        assetIdInput.value = ''; // Clear input if no asset type is selected
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const equipmentTypeDropdown = document.querySelector('select[name="equipment_type"]');
                const equipmentIdInput = document.querySelector('input[name="equipment"]');

                equipmentTypeDropdown.addEventListener('change', function() {
                    const equipmentType = equipmentTypeDropdown.value;

                    if (equipmentType) {
                        // Make an AJAX request to fetch the next equipment ID
                        fetch(`/get-next-equipment-id/${equipmentType}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.nextEquipmentId) {
                                    // Update the input field with the next equipment ID
                                    equipmentIdInput.value = data.nextEquipmentId;
                                }
                            })
                            .catch(error => console.error('Error fetching equipment ID:', error));
                    } else {
                        equipmentIdInput.value = ''; // Clear input if no equipment type is selected
                    }
                });
            });
        </script>
    @endpush


</x-default-layout>
