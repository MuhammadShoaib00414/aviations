<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
<style>
    .select2-results__options {
        max-height: 200px;
        /* Adjust as needed */
        overflow-y: auto;
    }

    .csv-preview-container {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        background: white;
    }

    #csvTable {
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    #csvTable th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    #csvTable tr:hover td {
        background-color: #f8f9fa !important;
    }

    #csvTable td {
        border: 1px solid #ececec;
        vertical-align: top;
    }

    .csv-info {
        padding: 6px 12px;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }

    #addNewAsset .select2-container .select2-selection--single {
        width: 284px !important
    }

    #UnassignStaff .select2-container .select2-selection--single {
        width: 293px !important
    }

    #EditAsset .select2-container .select2-selection--single {
        width: 284px !important
    }

    #EditallocateStaff .select2-container .select2-selection--single {
        width: 293px !important
    }

    #AddallocateStaff .select2-container .select2-selection--single {
        width: 293px !important
    }

    #AddAllocateEquipmentStaff .select2-container .select2-selection--single {
        width: 293px !important
    }

    #EditAllocateEquipmentStaff .select2-container .select2-selection--single {
        width: 293px !important
    }

    #addNewEquipment .select2-container .select2-selection--single {
        width: 194px !important
    }

    #ditEquipment .select2-container .select2-selection--single {
        width: 194px !important
    }

    #SpecificallocateStaff .select2-container .select2-selection--single {
        width: 294px !important
    }
</style>
<div class="row">
    @can('Asset List Create')
        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-9">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#addNewAsset"
                id="addAssetBtn">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Assets
            </button>
        </div>
    @endcan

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

        </div>
    </div>
</div>
<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="assetTable">
        <thead class="h-20px">
            <tr>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Name</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset ID</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Manual Asset ID</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Type</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Brand</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Model</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Serial Number</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Details</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Warranty Expiry Date
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase Cost/Value
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Condition </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Current Location
                </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Authorised By </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Ordered By </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Recieved By </th>
                <th colspan="4" class="text-center align-middle text-nowrap px-5">Accountability</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Status</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assigned By</th>
                <th colspan="2" class="text-center align-middle text-nowrap px-5">Assigned to</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Review Date </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Location</th>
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

@can('Asset List Create')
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
                            <div class="col-sm-12 d-flex mt-7">
                                {{-- <input type="hidden" name="asset_id" id="assetId">
                            <input type="hidden" name="id" id="assetId2"> --}}

                                <label class="w-250px">Asset Type</label>
                                <div class="input-group flex-nowrap">
                                    {{-- <select class="input rounded h-25px w-250px" name="asset_type"
                                    id="assetTypeDropdown">
                                    <option value="">Select Asset Type</option>
                                    @foreach ($assetTypes as $item)
                                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                                    @endforeach
                                </select> --}}
                                    <select class="input rounded h-25px" name="asset_type" id="AddassetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                    </select>
                                    @can('Asset Type Create')
                                        <button data-bs-toggle="modal" data-bs-target="#AssetaddNewType" type="button"
                                            class=" bg-transparent border-0 pe-0 AddAssetTypeModalBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                    @endcan

                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset ID</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset" id="asset_id" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Manually Asset ID</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="manually_asset_id" id="add_manually_asset_id">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset_name" id="asset_name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Brand</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="brand" id="brand">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Model</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="model" id="model">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Serial Number</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="serial_number" id="serial_number">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Details</label>
                                <div class="input-group">
                                    <textarea class="input rounded" rows="1" id="details" name="details"> </textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Purchase Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="purchase_date" id="purchase_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Warranty Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="warranty_expiry_date" id="warranty_expiry_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Purchase Cost</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="purchase_cost" id="purchase_cost">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Condition</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="condition" id="condition">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Authorised By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px auth" name="authorised_by"
                                        id="AddAssetAuthorisedBy">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Ordered By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px order" id="AddAssetOrderBy"
                                        name="order_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Received By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px recive" id="AddAssetReceiveBy"
                                        name="receive_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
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
                <div class="modal-footer py-4">
                    <button type="button" value="Next"
                        class="submitButton h-30px d-flex justify-content-between align-items-center  nextButtonasset"
                        id="AddNextAssetButton">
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
@endcan


@can('Asset List Edit')
    <div class="modal fade" id="EditAsset" tabindex="-1" aria-labelledby="addNewAssetLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addAssetEditModalTitle">
                            Edit Asset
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
                        <form id="EditassetForm">
                            @csrf
                            <input type="hidden" name="assetId" id="assetId">
                            <span id="output1" class="alert alert-success  py-3 px-4 mb-3 text-center rounded"
                                style="font-size: 1.2rem; display: none">
                            </span>
                            <div class="col-sm-12 d-flex mt-7">
                                {{-- <input type="hidden" name="asset_id" id="assetId">
                            <input type="hidden" name="id" id="assetId2"> --}}

                                <label class="w-250px">Asset Type</label>
                                <div class="input-group flex-nowrap">
                                    {{-- <select class="input rounded h-25px w-250px" name="asset_type"
                                    id="assetTypeDropdown">
                                    <option value="">Select Asset Type</option>
                                    @foreach ($assetTypes as $item)
                                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                                    @endforeach
                                </select> --}}
                                    <select class="input rounded h-25px" name="asset_type" id="EditassetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                    </select>
                                    @can('Asset Type Create')
                                        <button data-bs-toggle="modal" data-bs-target="#AssetaddNewType" type="button"
                                            class=" bg-transparent border-0 pe-0 AddAssetTypeModalBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                    @endcan

                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset ID</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset" id="asset_id" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Manually Asset ID</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="manually_asset_id" id="edit_manually_asset_id">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset_name" id="asset_name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Brand</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="brand" id="brand">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Model</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="model" id="model">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Serial Number</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="serial_number" id="serial_number">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Details</label>
                                <div class="input-group">
                                    <textarea class="input rounded" rows="1" id="details" name="details"> </textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Purchase Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="purchase_date" id="purchase_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Warranty Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="warranty_expiry_date" id="warranty_expiry_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Purchase Cost</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="purchase_cost" id="purchase_cost">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Condition</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded" value=""
                                        name="condition" id="condition">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Authorised By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px auth" name="authorised_by"
                                        id="EditAssetAuthorisedBy">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Ordered By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px order" id="EditAssetOrderBy"
                                        name="order_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Received By</label>
                                <div class="input-group">

                                    <select autocomplete="off" class="input rounded h-25px recive"
                                        id="EditAssetReceiveBy" name="receive_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Do you want to allocate?</label>
                                <div class="d-flex">
                                    <div class="d-flex">
                                        <input class="AssetAllocate EditAllocateBtn h-20px" type="radio"
                                            name="allocate_now" id="EditflexRadioDefault1" value="0">
                                        <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                            for="EditflexRadioDefault1">
                                            No
                                        </label>
                                    </div>
                                    <div class="d-flex ms-3">
                                        <input class="AssetAllocate h-20px EditAllocateBtn" type="radio"
                                            name="allocate_now" id="EditflexRadioDefault2" value="1" checked>
                                        <label class="form-check-label  bg-transparent mt-1 fs-5 text-dark"
                                            for="EditflexRadioDefault2">
                                            Yes
                                        </label>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="button" value="Next"
                        class="submitButton h-30px d-flex justify-content-between align-items-center  nextButtonasset"
                        id="EditNextAssetButton">
                        Next
                        <i class="fa-arrow-right fa-solid"></i>
                    </button>
                    <button type="submit" disabled id="btnSubmit"
                        class="submitButton EditSumitBtn h-30px disabled submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>
@endcan


@can('Asset List Create')
    <div class="modal fade" id="AddallocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
                <form id="AddassignAssetForm" enctype="multipart/form-data" class="">
                    @csrf
                    {{-- <input type="hidden" name="asset_id" id="asset_id" value="" />
                <input type="hidden" name="asset_id" id="asset_id_new" value="" /> --}}
                    <div class="modal-body py-2">
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckAccountability"
                                id="flexCheckDefault" value="">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                                Asset Accountability
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachmentD">
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    {{-- <select autocomplete="off" class="input rounded h-25px" id="staff_id" name="staff_id" disabled>
                                        <option value="" selected disabled>Select Staff</option>
                                    </select> --}}
                                    <select autocomplete="off" class="input rounded h-25px" id="staff_id"
                                        name="staff_id">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> --}}
                        </div>
                        <div class="d-flex mt-7">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckstaff" id="flexCheckDefault2"
                                value="">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                                Asset assign to staff
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachmentE">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Employee (users)</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="AssetAssigEmployeeId"
                                        name="employee_id[]" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employees as $item)
                                            <option data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-name="{{ $item->name }}" value="{{ $item->id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Assigning Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="assigning_date" id="assigning_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Review Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="review_date" id="review_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Usage Purpose</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="usage_purpose" class="input rounded"
                                        value="" name="usage_purpose">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="button"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center AssetAssignBackButton"
                            {{-- data-bs-toggle="modal" data-bs-target="#addNewAsset" --}} id="AddAssetAssignBackButton"><i class="fa-arrow-left fa-solid"></i>
                            Back</button>
                        <button type="submit" id="btnsub"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endcan


@can('Asset List Edit')
    <div class="modal fade" id="EditallocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
                <form id="EditassignAssetForm" enctype="multipart/form-data" class="">
                    @csrf
                    <input type="hidden" name="asset_id" id="EditAssetId" value="" />
                    {{-- <input type="hidden" name="asset_id" id="asset_id_new" value="" /> --}}
                    <div class="modal-body py-2">
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px EditAccCheck" type="checkbox" name="flexCheckAccountability"
                                id="flexCheckDefault" value="1">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                                Asset Accountability
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachmentD">
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    {{-- <select autocomplete="off" class="input rounded h-25px" id="staff_id" name="staff_id" disabled>
                                        <option value="" selected disabled>Select Staff</option>
                                    </select> --}}
                                    <select autocomplete="off" class="input rounded h-25px" id="Editstaff_id"
                                        name="staff_id">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> --}}
                        </div>
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px EditAssCheck" type="checkbox" name="flexCheckstaff"
                                id="flexCheckDefault2" value="1">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                                Asset assign to staff
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachmentE">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Employee</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="EditAssetAssigEmployeeId"
                                        name="employee_id[]" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employees as $item)
                                            <option data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-name="{{ $item->name }}" value="{{ $item->id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Assigning Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="assigning_date" id="assigning_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Review Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="review_date" id="review_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Usage Purpose</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="usage_purpose" class="input rounded"
                                        value="" name="usage_purpose">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="button"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center AssetAssignBackButton"
                            {{-- data-bs-toggle="modal" data-bs-target="#addNewAsset" --}} id="EditAssetAssignBackButton"><i class="fa-arrow-left fa-solid"></i>
                            Back</button>
                        <button type="submit" id="btnsub"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endcan



<div class="modal fade" id="SpecificallocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
            <form id="SpecificassignAssetForm" enctype="multipart/form-data" class="">
                @csrf
                <input type="hidden" name="asset_id" id="SpecificAssetId" value="" />
                {{-- <input type="hidden" name="asset_id" id="asset_id_new" value="" /> --}}
                <div class="modal-body py-2">
                    <div class="d-flex mt-3">
                        <input class="h-15px w-15px" type="checkbox" name="flexCheckAccountability"
                            id="flexCheckDefault" value="">
                        <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                            Asset Accountability
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input type="file" autocomplete="off" class="input rounded" value=""
                                    name="attachmentD">
                            </div>
                        </div>
                        {{-- <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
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
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Accountable (Staff)</label>
                            <div class="input-group">
                                {{-- <select autocomplete="off" class="input rounded h-25px" id="staff_id" name="staff_id" disabled>
                                        <option value="" selected disabled>Select Staff</option>
                                    </select> --}}
                                <select autocomplete="off" class="input rounded h-25px" id="Specificstaff_id"
                                    name="staff_id">
                                    <option value="" selected disabled>Select Staff</option>
                                    @foreach ($employees as $item)
                                        <option value="{{ $item->id }}"
                                            data-department="{{ $item->department_id }}"
                                            data-position="{{ $item->position?->name ?? '' }}"
                                            data-iata="{{ $item->airport->iata_code ?? '' }}"
                                            data-name="{{ $item->name }}">
                                            {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> --}}
                    </div>
                    <div class="d-flex mt-3">
                        <input class="h-15px w-15px" type="checkbox" name="flexCheckstaff" id="flexCheckDefault2"
                            value="">
                        <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                            Asset assign to staff
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input type="file" autocomplete="off" class="input rounded" value=""
                                    name="attachmentE">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Employee</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px"
                                    id="SpecificAssetAssigEmployeeId" name="employee_id[]"
                                    data-placeholder="Select Employee" data-close-on-select="false"
                                    data-allow-clear="true" multiple="multiple">
                                    <option value="select-all">Select All</option>
                                    @foreach ($employees as $item)
                                        <option data-iata="{{ $item->airport->iata_code ?? '' }}"
                                            data-position="{{ $item->position?->name ?? '' }}"
                                            data-name="{{ $item->name }}" value="{{ $item->id }}">
                                            {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Assigning Date</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded datepicker"
                                    value="" name="assigning_date" id="assigning_date">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Review Date</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded datepicker"
                                    value="" name="review_date" id="review_date">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Usage Purpose</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" id="usage_purpose" class="input rounded"
                                    value="" name="usage_purpose">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit" id="btnsub"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>

        </div>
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

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Asset Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="asset_name" readonly="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Returned From</label>
                            <div class="input-group">

                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="returned_from" readonly="" id="ReturnedForm">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input type="file" autocomplete="off" class="input rounded" value=""
                                    name="return_attachment">
                            </div>
                        </div>
                        {{-- <div class="col-sm-12 d-flex mt-7">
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
                            <div class="col-sm-12 d-flex mt-7">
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
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Employee Returned To</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px" name="employee_id"
                                    id="e_id">
                                    <option value="" selected disabled>Select employee</option>
                                    @foreach ($employees as $item)
                                        <option value="{{ $item->id }}"
                                            data-position="{{ $item->position?->name ?? '' }}"
                                            data-iata="{{ $item->airport->iata_code ?? '' }}"
                                            data-name="{{ $item->name }}">
                                            {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-250px">Return Date</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded datepicker"
                                    value="" name="Return_Date">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-250px">Reason Of Return</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" value=""
                                    name="Return_Reason">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit" id="returnsubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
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
                        <input type="file" class="input rounded h-25px" name="attachmentD" id="documentFile"
                            required>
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
                        <input type="file" class="input rounded h-25px" name="attachmentD" id="documentFile"
                            required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveDocument"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                    <i class="fa-save fa-solid"></i></button>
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
                        <input type="file" class="input rounded h-25px" name="attachmentE" id="documentFile"
                            required>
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
                        <input type="file" class="input rounded h-25px" name="attachmentE" id="documentFile"
                            required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="submitButton submitButton-green" id="saveDocumentE">Save</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="AssetviewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="ViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="ViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@can('Asset Type Create')
    <div class="modal fade" id="AssetaddNewType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Asset Type
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="assetAddTypeForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <!-- ID for editing -->
                            <div class="col-sm-12 d-flex my-4">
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

                    <div class="modal-footer py-4">
                        <button type="submit" id="btnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan




{{-- <script defer src="https://cdn.jsdelivr.net/npm/@flasher/flasher@1.2.4/dist/flasher.min.js"></script> --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const assetTypeDropdown = document.querySelector('#addasset select[name="asset_type"]');
            const assetIdInput = document.querySelector('#addasset input[name="asset"]');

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
            const assetTypeDropdown = document.querySelector('#EditassetForm select[name="asset_type"]');
            const assetIdInput = document.querySelector('#EditassetForm input[name="asset"]');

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
                        $('#AddassetTypeDropdown').html(options);
                        $('#EditassetTypeDropdown').html(options);
                    }
                },
                error: function() {
                    alert('Failed to load asset types.');
                },
            });
        }
        refreshAssetTypeDropdown()

        $(document).ready(function() {

            // $(document).on('click','.AddAssetTypeModalBtn' , function(){
            //     console.log("dd");
            //     $(document).find('#addNewType').modal('show')
            // })
            $("#addasset .location").select2({
                dropdownParent: $("#addNewAsset"),
            });
            $("#EditassetForm .location").select2({
                dropdownParent: $("#EditAsset"),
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

            $(document).on('click', '#assignToStaff', function() {
                $('#assignAssetForm .AssetAssignBackButton').removeClass('d-flex').addClass('d-none');
            });

            $('#addAssetType').on('click', function() {
                $('#typeBackBtn').addClass('d-none');
            });


            $("#asset_location").select2({
                dropdownParent: $("#allocateEquipmentStaff")
            });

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

            ApplyEmployeeSelect2WithAirportCode("#AddAssetAuthorisedBy", "#addNewAsset", "Select Staff");
            ApplyEmployeeSelect2WithAirportCode("#AddAssetOrderBy", "#addNewAsset", "Select Staff");
            ApplyEmployeeSelect2WithAirportCode("#AddAssetReceiveBy", "#addNewAsset", "Select Staff");


            ApplyEmployeeSelect2WithAirportCode("#EditAssetAuthorisedBy", "#EditAsset", "Select Staff");
            ApplyEmployeeSelect2WithAirportCode("#EditAssetOrderBy", "#EditAsset", "Select Staff");
            ApplyEmployeeSelect2WithAirportCode("#EditAssetReceiveBy", "#EditAsset", "Select Staff");

            $('#addAssetBtn').on('click', function() {

                sessionStorage.removeItem('assignAssetData');
                sessionStorage.removeItem('AssetData');
                $('#BackBtn').removeClass('d-none');
                $('#typeBackBtn').removeClass('d-none');
            });

            // $('#department_id').select2({
            //     dropdownParent: $('#AddallocateStaff'),
            //     placeholder: "Select Department",
            //     allowClear: true,
            // });
            // $('#position_id').select2({
            //     dropdownParent: $('#AddallocateStaff'),
            //     placeholder: "Select Position",
            //     allowClear: true,
            // });
            ApplyEmployeeSelect2WithAirportCode('#AddassignAssetForm #staff_id', '#AddallocateStaff',
                'Select Employee');
            ApplyEmployeeSelect2WithAirportCode('#EditassignAssetForm #Editstaff_id', '#EditallocateStaff',
                'Select Employee');
            ApplyEmployeeSelect2WithAirportCode('#SpecificassignAssetForm #Specificstaff_id',
                '#SpecificallocateStaff')
            // $('#staff_id').select2({
            //     dropdownParent: $('#allocateStaff'),
            //     placeholder: "Select staff",
            //     allowClear: true,
            // });

            // $('#employee_id').select2({
            //     dropdownParent: $('#allocateStaff'),
            //     placeholder: "Select Employee",
            //     allowClear: true,
            // });


            // Aseet Add New Asset Type Work Here

            $('#AssetaddNewType').on('hidden.bs.modal', function() {
                $('#assetAddTypeForm')[0].reset();
            })

            $("#assetAddTypeForm").on("submit", function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const url = "{{ route('Assets.type') }}";
                const method = "POST";

                $("#assetAddTypeForm button[type='submit']").prop("disabled", true);

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    success: function(response) {
                        if (response.success) {

                            $('#flash-message-container').html(response.flasher);

                            $('#AssetaddNewType').modal('hide');
                            $("#assetAddTypeForm")[0].reset();
                            $("#assetAddTypeForm button[type='submit']").prop("disabled",
                                false);
                            refreshAssetTypeDropdown()
                            const table = $('#assetTypeTable').DataTable();
                            table.ajax.reload(null, false);
                        }
                    },
                    error: function(xhr) {
                        $("#assetAddTypeForm button[type='submit']").prop("disabled", false);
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
            $("#addasset").submit(function(event) {
                event.preventDefault();


                var form = $("#addasset")[0];
                var formData = new FormData(form);

                $("#btnSubmit").prop("disabled", true);

                // const assetId = $('#assetId').val();
                // console.log("Asset IDD:", assetId);
                // if (assetId) {
                //    formData.append('_method', 'PUT');
                // }
                //  /assets/${assetId}
                const url = "{{ route('new.assets') }}";
                const method = 'POST';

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


            function AssetInitializeMultiSelect(element, dropdownparent) {
                $(`${element}`).select2({
                    dropdownAutoWidth: true,
                    dropdownParent: $(dropdownparent),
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
                            '<span class="airport-option-position">' + (option.element.dataset.position ||
                                ' ') +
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

            AssetInitializeMultiSelect('#AssetAssigEmployeeId', '#AddallocateStaff');
            AssetInitializeMultiSelect('#EditAssetAssigEmployeeId', '#EditallocateStaff');
            AssetInitializeMultiSelect('#SpecificAssetAssigEmployeeId', '#SpecificallocateStaff')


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
        });


        $(document).on('click', '#AddNextAssetButton', function() {

            let formData = {};
            let isValid = true;
            let requiredFields = ['asset_type', 'asset_name', 'asset', 'manually_asset_id'];
            let errorMessages = {
                'asset_type': 'Asset type is required',
                'asset_name': 'Asset name is required',
                'asset': 'Asset ID is required',
                'manually_asset_id': 'Manually Asset ID is required'
            };

            requiredFields.forEach(function(field) {
                let input = $(`#addasset [name="${field}"]`);
                let value = input.val().trim();

                if (!value) {
                    isValid = false;
                    // flasher.error(`${errorMessages[field]}`);
                    renderFlasher(
                        'warning', // Type (success/error/warning/info)
                        'Validation Errors', // Title
                        errorMessages[field] // Message
                    );
                    return

                } else {
                    formData[field] = value;
                }
            });
            if (!isValid) {
                return;
            }

            $('#addasset :input').not(
                '[name="asset_type"], [name="asset_name"], [name="asset"], [name="manually_asset_id"]').each(
                function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });


            sessionStorage.setItem('AssetData', JSON.stringify(formData));
            let assetData = JSON.parse(sessionStorage.getItem('AssetData'));


            let savedData = sessionStorage.getItem('assignAssetData');

            if (savedData) {
                try {
                    let assetData = JSON.parse(savedData);
                    // let AssetAssigEmpId = JSON.parse(assetData["employee_id[]"]);
                    $('#AddassignAssetForm #AssetAssigEmployeeId').val(assetData["employee_id[]"]).trigger(
                        'change');
                    $('#AddassignAssetForm #department_id').val(assetData.department_id).trigger('change');
                    $('#AddassignAssetForm #position_id').val(assetData.position_id).trigger('change');
                    $('#AddassignAssetForm #staff_id').val(assetData.staff_id).trigger('change');
                    $('#AddassignAssetForm #flexCheckDefault2').prop('checked', assetData.flexCheckstaff === "1");
                    $('#AddassignAssetForm #flexCheckDefault').prop('checked', assetData.flexCheckAccountability ===
                        "1");
                    // $('input[name="asset_id_new"]').val(assetData.asset_id_new);
                    $('#AddassignAssetForm input[name="assigning_date"]').val(assetData.assigning_date);
                    $('#AddassignAssetForm input[name="review_date"]').val(assetData.review_date);
                    $('#AddassignAssetForm input[name="usage_purpose"]').val(assetData.usage_purpose);
                } catch (error) {
                    console.error("Invalid JSON in sessionStorage:", error);
                }
            }

            $("#addNewAsset").modal('hide');
            $('#AddallocateStaff').modal('show');
            console.log('asset', assetData);
        });

        $(document).on('click', '#AddAssetAssignBackButton', function() {

            let formData = {};
            $('#AddassignAssetForm :input').each(function() {
                let name = $(this).attr('name');
                if (name) {
                    formData[name] = $(this).val();
                }
            });
            sessionStorage.setItem('assignAssetData', JSON.stringify(formData));
            // let assetData = JSON.parse(sessionStorage.getItem('assignAssetData'));
            let savedData = sessionStorage.getItem('AssetData');

            if (savedData) {
                try {
                    let assetData = JSON.parse(savedData);
                    console.log(assetData.asset);
                    $('#addAssetEditModalTitle').text('Add New Asset');
                    $('#AddassetTypeDropdown').val(assetData.asset_type);
                    $('#addasset input[name="asset"]').val(assetData.asset);
                    $('#addasset input[name="manually_asset_id"]').val(assetData.manually_asset_id);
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
                    $(`.AssetAllocate[name="allocate_now"][value="${assetData.allocate_now}"]`)
                        .prop('checked',
                            true);
                    if (assetData.allocate_now) {
                        $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
                        $("#btnSubmit").addClass("disabled").attr("disabled", "true");
                    }

                    if (assetData.allocate_now == "1") {
                        $('#flexRadioDefault2').prop('checked', true);
                        $('#nextAssetButton').prop('disabled', false);
                    }

                    // if (assetData.asset_id) {
                    //     $('#asset_id').val(assetData.asset_id);
                    //     console.log('Assetid', assetData.asset_id);
                    // }


                    // Check "allocate now" if applicable
                    $('#allocate_now').prop('checked', assetData.allocate_now == "1");

                } catch (error) {
                    console.error("Invalid JSON in sessionStorage:", error);
                }
            }
            $('#AddallocateStaff').modal('hide');
            $('#addNewAsset').modal('show');
        });





        // Add Assigned Asset Here

        $(document).ready(function() {
            $(document).on('hidden.bs.modal', '#addNewAsset', function() {
                $('#addasset')[0].reset();
                $('.order').val('').trigger('change');
                $('.location').val('').trigger('change');
                $('.auth').val('').trigger('change');
                $('.recive').val('').trigger('change');
                $('.text-danger').text('');
                $("#btnSubmit").addClass("disabled").attr("disabled", true);
                $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
            });

            $('#AddallocateStaff').on('hidden.bs.modal', function() {
                $('#BackBtnassign').removeClass('d-none');
                $('#AddassignAssetForm')[0].reset();
                $('#department_id').val('').trigger('change');
                $('#position_id').val('').trigger('change');
                $('#staff_id').val('').trigger('change');
                $('#AssetAssigEmployeeId').val('').trigger('change');
                // $('#asset_id').val('');
                $('.text-danger').text('');
                $("#btnsub").prop("disabled", false);
            });

            $(document).on('hidden.bs.modal', '#EditAsset', function() {
                $('#EditassetForm')[0].reset();
                $('#EditAssetOrderBy').val('').trigger('change');
                $('#EditassetForm select[name="current_location"]').val('').trigger('change');
                $('#EditAssetAuthorisedBy').val('').trigger('change');
                $('#EditAssetOrderBy').val('').trigger('change');
                $('.text-danger').text('');
                $("#EditassetForm button[type='submit']").addClass("disabled").attr("disabled", true);
                $("#EditassetForm button[type='button']").removeClass("disabled").removeAttr("disabled");
            });

            $('#EditallocateStaff').on('hidden.bs.modal', function() {
                $('#EditassignAssetForm')[0].reset();
                $('#EditassignAssetForm select[name="staff_id"]').val('').trigger('change');
                $('#EditassignAssetForm select[name="employee_id[]"]').val('').trigger('change');
                $('#EditAssetId').val('');
            });

            $("#AddassignAssetForm").submit(function(event) {
                event.preventDefault();

                var form = $("#AddassignAssetForm")[0];
                var formData = new FormData(form);
                let assetData = JSON.parse(sessionStorage.getItem('AssetData'))
                formData.append('assetData', JSON.stringify(assetData));
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                $("#btnSubmit").prop("disabled", true);

                $.ajax({
                    url: "{{ route('assign.asset') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response.message);
                        $('#AddallocateStaff').modal('hide');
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
            function AssetDataTableFunc() {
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
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    },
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
                            defaultContent: '-'
                        },
                        {
                            data: 'asset_id',
                            name: 'asset_id',
                            defaultContent: '-'
                        },
                        {
                            data: 'manually_asset_id',
                            name: 'manually_asset_id',
                            defaultContent: '-'
                        },
                        {
                            data: 'asset_type',
                            name: 'asset_type',
                            defaultContent: '-'
                        },

                        {
                            data: 'brand',
                            name: 'brand',
                            defaultContent: '-'
                        },
                        {
                            data: 'model',
                            name: 'model',
                            defaultContent: '-'
                        },
                        {
                            data: 'serial_number',
                            name: 'serial_number',
                            defaultContent: '-'
                        },
                        {
                            data: 'details',
                            name: 'details',
                            defaultContent: '-'
                        },
                        {
                            data: 'purchase_date',
                            name: 'purchase_date',
                            defaultContent: '-'
                        },
                        {
                            data: 'warranty_expiry_date',
                            name: 'warranty_expiry_date',
                            defaultContent: '-'
                        },
                        {
                            data: 'purchase_cost',
                            name: 'purchase_cost',
                            defaultContent: '-'
                        },
                        {
                            data: 'condition',
                            name: 'condition',
                            defaultContent: '-'
                        },
                        {
                            data: 'current_location',
                            name: 'current_location',
                            defaultContent: '-'
                        },
                        {
                            data: 'authorised_by',
                            name: 'authorised_by',
                            defaultContent: '-'
                        },
                        {
                            data: 'order_by',
                            name: 'order_by',
                            defaultContent: '-'
                        },
                        {
                            data: 'receive_by',
                            name: 'receive_by',
                            defaultContent: '-'
                        },
                        {
                            data: 'department_acc',
                            name: 'department',
                            defaultContent: ''
                        },
                        {
                            data: 'position_acc',
                            name: 'position_acc',
                            defaultContent: '-'
                        },
                        {
                            data: 'staff_id',
                            name: 'employee',
                            defaultContent: '-'
                        },
                        {
                            data: 'documentD',
                            name: 'documentD',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (row.department_acc && data && data !== '-') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="blueBtn w-70px AssetviewDocumentBtn rounded-start" data-name="${row.asset_name}" data-url="${data}">View</button>
                              <button class="editBtn w-70px editDocument" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-70px deleteDocument rounded-end" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.department_acc && row.hasAssignment) {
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
                            defaultContent: '-'
                        },
                        {
                            data: 'assigned_by',
                            name: 'assigned_by',
                            defaultContent: '-'
                        },
                        // {
                        //     data: 'department',
                        //     name: 'department',
                        //     defaultContent: '-'
                        // },
                        // {
                        //     data: 'position',
                        //     name: 'position',
                        //     defaultContent: '-'
                        // },
                        {
                            data: 'employee',
                            name: 'employee',
                            defaultContent: '-'
                        },

                        {
                            data: 'documentE',
                            name: 'documentE',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== '-') {
                                    return `
            <div class="btn-group btn-group-sm" role="group">
            <button class="blueBtn w-70px AssetviewDocumentBtn rounded-start" data-name="${row.asset_name}" data-url="${data}">View</button>
            <button class="editBtn w-70px editDocumentE" data-id="${row.id}">Edit</button>
            <button class="deleteBtn w-70px deleteDocumentE rounded-end" data-id="${row.id}">Delete</button>
            </div>`;
                                } else if (row.employee && row.hasAssignment) {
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
                            defaultContent: '-'
                        },
                        {
                            data: 'review_date',
                            name: 'review_date',
                            defaultContent: '-'
                        },
                        {
                            data: 'usage_purpose',
                            name: 'usage_purpose',
                            defaultContent: ' '
                        },
                        {
                            data: 'asset_location',
                            name: 'asset_location',
                            defaultContent: '-'
                        },
                        {
                            data: 'action',
                            class: 'text-center',
                            name: 'action',
                            render: function(data, type, row) {
                                let buttons = [];

                                // Edit button
                                @can('Asset List Edit')
                                    buttons.push(
                                        `<button class="editBtn editasset w-65px" data-id="${row.id}">Edit</button>`
                                    );
                                @endcan

                                // Assign / Unassign button
                                if (row.is_assigned) {
                                    buttons.push(
                                        `<button class="darkbluebg text-white border-0 w-65px" data-bs-toggle="modal" data-bs-target="#UnassignStaff">Unassign</button>`
                                    );
                                } else {
                                    buttons.push(
                                        `<button class="darkbluebg text-white border-0 w-65px assignToStaff" id="assignToStaff">Assign</button>`
                                    );
                                }

                                // Delete button
                                @can('Asset List Delete')
                                    buttons.push(
                                        `<button class="deleteBtn deleteasset w-65px" data-id="${row.id}">Delete</button>`
                                    );
                                @endcan

                                // Handle rounded classes dynamically
                                if (buttons.length === 1) {
                                    buttons[0] = buttons[0].replace('w-65px', 'w-65px rounded');
                                } else if (buttons.length === 2) {
                                    buttons[0] = buttons[0].replace('w-65px',
                                        'w-65px rounded-start');
                                    buttons[1] = buttons[1].replace('w-65px', 'w-65px rounded-end');
                                } else if (buttons.length > 2) {
                                    buttons[0] = buttons[0].replace('w-65px',
                                        'w-65px rounded-start');
                                    buttons[buttons.length - 1] = buttons[buttons.length - 1]
                                        .replace('w-65px', 'w-65px rounded-end');
                                    // middle buttons stay without rounded
                                }

                                return `<div class="btn-group btn-group-sm" role="group">${buttons.join('')}</div>`;
                            },
                            defaultContent: ''
                        }
                    ],
                    "order": [],
                    "columnDefs": [{
                        "orderable": true, // Columns sortable hain
                        "sorting": false, // Initial state me sorting off
                    }],
                });
            }
            AssetDataTableFunc();
            let isAssetTableInitialized = false;
            $('a[href="#Assets"]').on('shown.bs.tab', function() {
                if (!isAssetTableInitialized) {
                    isAssetTableInitialized = true;
                    if ($.fn.DataTable.isDataTable('#assetTable')) {
                        $('#assetTable').DataTable().destroy();
                    }
                    AssetDataTableFunc();
                }
            });
            var table = $('#assetTable').DataTable();

            $('#search-input').on('keyup', function() {
                table.search(this.value).draw();
            });
        });

        // function loadAssetData(storedAssetId) {
        //     $('#addAssetEditModalTitle').text('Edit Asset');


        //     $.ajax({
        //         url: `/assets/${storedAssetId}`,
        //         type: 'GET',
        //         success: function(response) {
        //             console.log('resposne', response)
        //             $('#assetId').val(response.id);
        //             $('select[name="asset_type"]').val(response.asset_type).trigger('change');
        //             $('input[name="asset"]').val(response.asset);
        //             $('input[name="asset_name"]').val(response.asset_name);
        //             $('input[name="brand"]').val(response.brand);
        //             $('input[name="model"]').val(response.model);
        //             $('input[name="serial_number"]').val(response.serial_number);
        //             $('textarea[name="details"]').val(response.details);
        //             $('input[name="purchase_date"]').val(response.purchase_date);
        //             $('input[name="warranty_expiry_date"]').val(response.warranty_expiry_date);
        //             $('input[name="purchase_cost"]').val(response.purchase_cost);
        //             $('input[name="condition"]').val(response.condition);
        //             $('select[name="current_location"]').val(response.current_location).trigger('change');
        //             $('select[name="authorised_by"]').val(response.authorised_by).trigger('change');
        //             $('select[name="order_by"]').val(response.order_by).trigger('change');
        //             $('select[name="receive_by"]').val(response.receive_by).trigger('change');

        //         },
        //         error: function(xhr) {
        //             console.error('Error fetching asset details:', xhr);
        //         }
        //     });

        //     $('#addNewAsset').modal('show');
        // }

        // Attach to click event

        $(document).ready(function() {
            $(document).on('click', '#EditAssetAssignBackButton', function() {
                let formData = {};
                $('#EditassignAssetForm :input').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });
                sessionStorage.setItem('EditassignAssetData', JSON.stringify(formData));
                // let assetData = JSON.parse(sessionStorage.getItem('EditassignAssetData'));
                let savedData = sessionStorage.getItem('EditAssetData');

                if (savedData) {
                    try {
                        let assetData = JSON.parse(savedData);
                        console.log(assetData);

                        $('#EditassetForm #EditassetTypeDropdown').val(assetData.asset_type);
                        $('#EditassetForm #asset_id').val(assetData.asset);
                        $('#EditassetForm #edit_manually_asset_id').val(assetData.manually_asset_id);
                        $('#EditassetForm #asset_name').val(assetData.asset_name);
                        $('#EditassetForm #brand').val(assetData.brand);
                        $('#EditassetForm #model').val(assetData.model);
                        $('#EditassetForm #serial_number').val(assetData.serial_number);
                        $('#EditassetForm #details').val(assetData.details);
                        $('#EditassetForm #purchase_date').val(assetData.purchase_date);
                        $('#EditassetForm #warranty_expiry_date').val(assetData.warranty_expiry_date);
                        $('#EditassetForm #purchase_cost').val(assetData.purchase_cost);
                        $('#EditassetForm #condition').val(assetData.condition);
                        $('#EditassetForm .location').val(assetData.current_location).trigger('change');
                        $('#EditassetForm .auth').val(assetData.authorised_by).trigger('change');
                        $('#EditassetForm .order').val(assetData.order_by).trigger('change');
                        $('#EditassetForm .recive').val(assetData.receive_by).trigger('change');
                        $(`#EditassetForm .AssetAllocate[name="allocate_now"][value="${assetData.allocate_now}"]`)
                            .prop('checked',
                                true);
                        if (assetData.allocate_now) {
                            $("#EditassetForm .nextButtonasset").removeClass("disabled").removeAttr(
                                "disabled");
                            // $("#btnSubmit").addClass("disabled").attr("disabled", "true");
                        }

                        if (assetData.allocate_now == "1") {
                            $('#EditassetForm #flexRadioDefault2').prop('checked', true);
                            $('#nextAssetButton').prop('disabled', false);
                        }

                        if (assetData.asset_id) {
                            $('#EditassetForm #asset_id').val(assetData.asset_id);
                            console.log('Assetid', assetData.asset_id);
                        }


                        // Check "allocate now" if applicable
                        $('#EditassetForm #allocate_now').prop('checked', assetData.allocate_now == "1");

                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                }

                $('#EditallocateStaff').modal('hide');
                $('#EditAsset').modal('show');
            });


            $(document).on('click', '.editasset', function() {
                $('#EditassignAssetForm .AssetAssignBackButton').removeClass('d-none').addClass('d-flex');
                sessionStorage.removeItem('EditassignAssetData');
                sessionStorage.removeItem('EditAssetData');
                const assetId = $(this).data('id');
                sessionStorage.setItem('tempAssetId', $(this).data('id'));


                $.ajax({
                    url: `/assets/${assetId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#EditassetForm #assetId').val(response.id);
                        $('#EditassetForm select[name="asset_type"]').val(response.asset_type)
                            .trigger(
                                'change');
                        $('#EditassetForm input[name="asset"]').val(response.asset_id);
                        $('#EditassetForm input[name="asset_name"]').val(response.asset_name);
                        $('#EditassetForm input[name="manually_asset_id"]').val(response
                            .manual_asset_id);
                        $('#EditassetForm input[name="brand"]').val(response.brand);
                        $('#EditassetForm input[name="model"]').val(response.model);
                        $('#EditassetForm input[name="serial_number"]').val(response
                            .serial_number);
                        $('#EditassetForm textarea[name="details"]').val(response.details);
                        $('#EditassetForm input[name="purchase_date"]').val(response
                            .purchase_date);
                        $('#EditassetForm input[name="warranty_expiry_date"]').val(response
                            .warranty_expiry_date);
                        $('#EditassetForm input[name="purchase_cost"]').val(response
                            .purchase_cost);
                        console.log(response.order_by);
                        $('#EditassetForm input[name="condition"]').val(response.condition);
                        $('#EditassetForm select[name="current_location"]').val(response
                                .current_location)
                            .trigger(
                                'change');
                        $('#EditassetForm select[name="authorised_by"]').val(response
                                .authorised_by)
                            .trigger('change');
                        $('#EditassetForm select[name="order_by"]').val(response.order_by)
                            .trigger(
                                'change');
                        $('#EditassetForm select[name="receive_by"]').val(response.receive_by)
                            .trigger(
                                'change');
                        if (response.asset_status == 'In Hand') {
                            $('#EditassetForm .EditAllocateBtn[name="allocate_now"][value="0"]')
                                .prop('checked', true)
                            $("#EditNextAssetButton").addClass("disabled").attr("disabled",
                                "true");
                            $(".EditSumitBtn").removeClass("disabled").removeAttr("disabled");
                        } else {

                            $('#EditassetForm .EditAllocateBtn[name="allocate_now"][value="1"]')
                                .prop('checked', true)
                            $("#EditNextAssetButton").removeClass("disabled").removeAttr(
                                "disabled")
                            $(".EditSumitBtn").addClass("disabled").attr("disabled",
                                "true");
                        }

                    },
                    error: function(xhr) {
                        console.error('Error fetching asset details:', xhr);
                    }
                });


                $('#EditAsset').modal('show');
            });

            $(document).on("click", "#EditNextAssetButton", function() {

                let formData = {};
                let isValid = true;
                let requiredFields = ['asset_type', 'asset_name', 'asset', 'manually_asset_id'];
                let errorMessages = {
                    'asset_type': 'Asset type is required',
                    'asset_name': 'Asset name is required',
                    'asset': 'Asset ID is required',
                    'manually_asset_id': 'Manually Asset ID is required'
                };

                requiredFields.forEach(function(field) {
                    let input = $(`#EditassetForm [name="${field}"]`);
                    let value = input.val().trim();

                    if (!value) {
                        isValid = false;
                        flasher.error(`${errorMessages[field]}`);
                        return

                    } else {
                        formData[field] = value;
                    }
                });
                if (!isValid) {
                    return;
                }

                $('#EditassetForm :input').not(
                        '[name="asset_type"], [name="asset_name"], [name="asset"], [name="manually_asset_id"]'
                    )
                    .each(
                        function() {
                            let name = $(this).attr('name');
                            if (name) {
                                formData[name] = $(this).val();
                            }
                        });




                sessionStorage.setItem('EditAssetData', JSON.stringify(formData));


                let AssetAssingData = JSON.parse(sessionStorage.getItem('EditassignAssetData'));
                let EditAssetID = $('#assetId').val();

                if (AssetAssingData) {

                    try {
                        $('#EditassignAssetForm #EditAssetId').val(AssetAssingData.asset_id);
                        $('#EditassignAssetForm #EditAssetAssigEmployeeId').val(AssetAssingData[
                                "employee_id[]"])
                            .trigger('change');
                        $('#EditassignAssetForm #Editstaff_id').val(AssetAssingData.staff_id).trigger(
                            'change');
                        $('#EditassignAssetForm #flexCheckDefault2').prop('checked', AssetAssingData
                            .flexCheckstaff ===
                            "1");
                        $('#EditassignAssetForm #flexCheckDefault').prop('checked', AssetAssingData
                            .flexCheckAccountability === "1");
                        $('#EditassignAssetForm input[name="asset_id_new"]').val(AssetAssingData
                            .asset_id_new);
                        $('#EditassignAssetForm input[name="assigning_date"]').val(AssetAssingData
                            .assigning_date);
                        $('#EditassignAssetForm input[name="review_date"]').val(AssetAssingData
                            .review_date);
                        $('#EditassignAssetForm input[name="usage_purpose"]').val(AssetAssingData
                            .usage_purpose);
                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                } else {
                    $.ajax({
                        url: '{{ route('assign.specific-assign-asset') }}',
                        type: 'POST',
                        data: {
                            assetId: EditAssetID,
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function(response) {
                            console.log(response[
                                "employee_id"])
                            $('#EditassignAssetForm #EditAssetId').val(response.asset_id);
                            $('#EditassignAssetForm #EditAssetAssigEmployeeId').val(JSON.parse(
                                response[
                                    "employee_id"])).trigger('change');
                            if (response["employee_id"]) {
                                $("#EditassignAssetForm .EditAssCheck").prop('checked', true)
                            }

                            $('#EditassignAssetForm #Editstaff_id').val(response.staff_id)
                                .trigger(
                                    'change');
                            if (response.staff_id) {
                                $("#EditassignAssetForm .EditAccCheck").prop('checked', true)
                            }

                            $('#EditassignAssetForm input[name="asset_id_new"]').val(response
                                .asset_id_new);
                            $('#EditassignAssetForm input[name="assigning_date"]').val(response
                                .assigning_date);
                            $('#EditassignAssetForm input[name="review_date"]').val(response
                                .review_date);
                            $('#EditassignAssetForm input[name="usage_purpose"]').val(response
                                .usage_purpose);

                        },
                        error: function(xhr) {
                            console.error('Error fetching asset details:', xhr);
                        }
                    });
                }


                $('#EditAsset').modal('hide');
                $('#EditallocateStaff').modal('show');


            })

            // Update Asset Assigned Work Here

            $("#EditassignAssetForm").submit(function(event) {
                event.preventDefault();

                var form = $("#EditassignAssetForm")[0];
                var formData = new FormData(form);
                let assetData = JSON.parse(sessionStorage.getItem('EditAssetData'))
                formData.append('assetData', JSON.stringify(assetData));
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                $("#btnSubmit").prop("disabled", true);

                $.ajax({
                    url: "{{ route('assign.asset.update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response.message);
                        $('#EditallocateStaff').modal('hide');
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


            // Update Asset Here

            $("#EditassetForm").submit(function(event) {
                event.preventDefault();


                var form = $("#EditassetForm")[0];
                var formData = new FormData(form);

                $("#EditassetForm .submitButton").prop("disabled", true);

                const assetId = $('#EditassetForm #assetId').val();
                formData.append('_method', 'PUT');
                const url = `/assets/${assetId}`;
                const method = 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);


                            $('#assetTable').DataTable().ajax.reload(null, false);

                            $('#EditAsset').modal('hide');
                            $("#EditassetForm .submitButton").prop("disabled", false);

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
                        $("#EditassetForm .submitButton").prop("disabled", false);
                    }
                });
            });

            // Edit Radio Button Here

            $(document).on('change', '.EditAllocateBtn', function() {
                let value = $(this).val();


                if (value == 1) {
                    $("#EditNextAssetButton").prop("disabled", false).removeClass("disabled");
                    $(".EditSumitBtn").prop("disabled", true).addClass("disabled");
                } else {
                    $(".EditSumitBtn").prop("disabled", false).removeClass("disabled");
                    $("#EditNextAssetButton").prop("disabled", true).addClass("disabled");
                }
            });





            $('#assetTable').on('click', '.deleteasset', function() {
                const assetId = $(this).data('id'); // Get the asset ID from the button's data-id attribute

                if (confirm("Are you sure you want to delete this?")) {
                    $.ajax({
                        url: `/assets/${assetId}`,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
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


        })

        $(document).ready(function() {

            $('#assetTable').on('click', 'button[data-bs-target="#UnassignStaff"]', function() {

                const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();


                $('#UnassignStaff').find('input[name="asset_name"]').val(rowData.asset_name);
                $('#UnassignStaff').find('#ReturnedForm').val(rowData.staff_name)
                    .trigger('change');
                $('#UnassignStaff').find('input[name="asset_id"]').val(rowData.id);

            });

            // $('#assetTable').on('click', '.editasset', function() {

            //     const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();
            //     console.log('Row Data:', rowData);
            //     // $('#BackBtnassign').addClass('d-none');
            //     sessionStorage.removeItem('assignAssetData'); // Clear stored data

            //     if (rowData) {
            //         if (rowData.department_id) {
            //             $('#flexCheckDefault').prop('checked', true).val('1'); // Check and set value to 1
            //         } else {
            //             $('#flexCheckDefault').prop('checked', false).val(''); // Uncheck and clear value
            //         }

            //         if (rowData.employee_id) {
            //             $('#flexCheckDefault2').prop('checked', true).val('1'); // Check and set value to 1
            //         } else {
            //             $('#flexCheckDefault2').prop('checked', false).val(''); // Uncheck and clear value
            //         }

            //         $('#allocateStaff').find('select[name="department_id"]').val(rowData.department_id ||
            //             '').trigger('change');
            //         $('#allocateStaff').find('select[name="position_id"]').val(rowData.position_id || '')
            //             .trigger('change');
            //         $('#allocateStaff').find('select[name="staff_id"]').val(rowData.staff_id_uni || '')
            //             .trigger('change');
            //         let jsonString = JSON.stringify(rowData.employee_id);
            //         let AssetAssigEmpId = JSON.parse(jsonString);
            //         console.log('AssetAssigEmpId', AssetAssigEmpId);
            //         $('#allocateStaff').find('select[name="employee_id[]"]').val(AssetAssigEmpId || '')
            //             .trigger('change');
            //         $('#allocateStaff').find('input[name="assigning_date"]').val(rowData.assignment_date ||
            //             '');
            //         $('#allocateStaff').find('input[name="review_date"]').val(rowData.review_date || '');
            //         $('#allocateStaff').find('input[name="usage_purpose"]').val(rowData.usage_purpose ||
            //             '');
            //         $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id || '');

            //     } else {
            //         console.error('Failed to fetch row data.');
            //     }
            // });

            $('#assetTable').on('click', '.assignToStaff', function() {
                const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();
                console.log('Row Data:', rowData);
                // $('#BackBtnassign').addClass('d-none');

                if (rowData) {

                    if (rowData.department_id) {
                        $('#SpecificassignAssetForm #flexCheckDefault').prop('checked', true);
                        $('#SpecificassignAssetForm #flexCheckDefault').val(
                            '1'); // Set value to 1 when checked
                    } else {
                        $('#SpecificassignAssetForm #flexCheckDefault').prop('checked', false);
                    }

                    if (rowData.employee_id) {
                        $('#SpecificassignAssetForm #flexCheckDefault2').prop('checked', true);
                        $('#SpecificassignAssetForm #flexCheckDefault2').val(
                            '1'); // Set value to 1 when checked
                    } else {
                        $('#SpecificassignAssetForm #flexCheckDefault2').prop('checked', false);
                    }

                    $('#SpecificassignAssetForm').find('select[name="department_id"]').val(rowData
                        .department_id ||
                        '').trigger('change');
                    $('#SpecificassignAssetForm').find('select[name="position_id"]').val(rowData
                            .position_id || '')
                        .trigger('change');
                    $('#SpecificassignAssetForm').find('select[name="staff_id"]').val(rowData
                            .staff_id_uni || '')
                        .trigger('change');
                    $('#SpecificassignAssetForm').find('select[name="employee_id[]"]').val(rowData
                            .employee_id || '')
                        .trigger('change');
                    $('#SpecificassignAssetForm').find('input[name="assigning_date"]').val(rowData
                        .assignment_date ||
                        '');
                    $('#SpecificassignAssetForm').find('input[name="review_date"]').val(rowData
                        .review_date || '');
                    $('#SpecificassignAssetForm').find('input[name="usage_purpose"]').val(rowData
                        .usage_purpose ||
                        '');
                    $('#SpecificassignAssetForm').find('input[name="asset_id"]').val(rowData.id || '');

                    $('#SpecificallocateStaff').modal('show')

                } else {
                    console.error('Failed to fetch row data.');
                }
            });


            // Specific Asset Assigned Here

            $("#SpecificassignAssetForm").submit(function(event) {
                event.preventDefault();

                var form = $("#SpecificassignAssetForm")[0];
                var formData = new FormData(form);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                $("#btnSubmit").prop("disabled", true);

                $.ajax({
                    url: "{{ route('assign.asset.specific') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response.message);
                        $('#SpecificallocateStaff').modal('hide');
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


        // $(document).ready(function() {

        //     $('#assetTable').on('click', 'button#allocateStaff', function() {

        //         const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

        //         // Populate the Assign modal fields with the row data
        //         $('#allocateStaff').find('select[name="department_id"]').val(rowData.department);
        //         $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id);

        //         // Open the modal (Bootstrap automatically handles this via data-bs-target)
        //     });
        // });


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
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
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
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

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
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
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
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));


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


        $(document).on('click', '.AssetviewDocumentBtn', function() {
            let FileName = $(this).data("url");
            let Name = $(this).data("name");
            $("#AssetviewDocument #ViewerTitle").text(Name);
            let ext = FileName.split('.').pop().toLowerCase();
            let html = "";
            let fileUrl = FileName ? `{{ asset('attachments/${FileName}') }}` : null;

            if (ext == "pdf") {
                html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                $("#AssetviewDocument #ViewerModalBody").html(html);
                $('.pdfViewer').attr('data', fileUrl);

            } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif" || ext == "webp") {
                html =
                    `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                $("#AssetviewDocument #ViewerModalBody").html(html);

            } else if (ext == "txt") {
                html =
                    `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                $("#AssetviewDocument #ViewerModalBody").html(html);

                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        $(".txt-preview-container").text(data);
                    },
                    error: function() {
                        $(".txt-preview-container").text(
                            "Error: File could not be loaded.");
                    }
                });

            } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                ext == "pptx") {
                html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                $("#AssetviewDocument #ViewerModalBody").html(html);

            } else if (ext == "csv") {
                html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                $("#AssetviewDocument #ViewerModalBody").html(html);

                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        let lines = data.split('\n').filter(line => line.trim() !== '');
                        let tableHead = '';
                        let tableBody = '';
                        let rowCount = 0;
                        let colCount = 0;

                        if (lines.length > 0) {
                            // Process headers
                            let headers = lines[0].split(',');
                            colCount = headers.length;
                            tableHead += '<tr>';
                            headers.forEach(header => {
                                tableHead +=
                                    `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                            });
                            tableHead += '</tr>';

                            // Process rows
                            for (let i = 1; i < lines.length; i++) {
                                let cells = lines[i].split(',');
                                if (cells.length === colCount) { // Only add complete rows
                                    rowCount++;
                                    tableBody += '<tr>';
                                    cells.forEach(cell => {
                                        tableBody +=
                                            `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                    });
                                    tableBody += '</tr>';
                                }
                            }
                        }

                        $("#csvTable thead").html(tableHead);
                        $("#csvTable tbody").html(tableBody);
                        $(".csv-info").html(
                            `Showing ${rowCount} rows × ${colCount} columns`);

                        // Apply additional styling after table is loaded
                        $("#csvTable").css('width', '100%');
                        $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                        $("#csvTable").addClass('table-sm'); // For more compact view
                    },
                    error: function() {
                        $("#csvTable").html(
                            '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                        );
                    }
                });
            } else {
                html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
                $("#AssetviewDocument #ViewerModalBody").html(html);
            }

            $("#AssetviewDocument").modal("show");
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
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));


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
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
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
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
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
@endpush
