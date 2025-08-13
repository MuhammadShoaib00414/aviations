<style>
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

    .select2-container--bootstrap5 .select2-selection__clear {
        right: 0.5em !important
    }
</style>
<div class="row">
    @can('Equipment List Create')
        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-8">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " id="addmewequip" data-bs-toggle="modal"
                data-bs-target="#addNewEquipment">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Equipment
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

                <th class="text-center align-middle text-nowrap px-5" colspan="13">Equipment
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
                <th class="text-center align-middle text-nowrap px-5">Manual Equipment ID</th>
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
                <th class="text-center align-middle text-nowrap px-5">Authorized Employee</th>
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

@can('Equipment List Create')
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
                <form id="AddEquipmentsForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-6">
                                <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                    <div class="serviceHead d-flex mb-2">
                                        <div class="w-150px">
                                            <label class="serviceHeading">Asset Identification</label>
                                        </div>
                                    </div>
                                    {{-- <input type="hidden" id="Equipment_ID" name="Equipment_ID" value=""> --}}

                                    <div class="col-sm-12 d-flex mt-3">
                                        <label class="w-150px">Equipment Type</label>
                                        <div class="input-group w-200px flex-nowrap">
                                            <select class="input rounded h-25px" name="equipment_type"
                                                id="equipmentTypeDropdown">
                                                <option value="">Select Equipment Type</option>
                                            </select>
                                            @can('Equipment Type Create')
                                                <button type="button" class=" bg-transparent border-0 pe-0"
                                                    data-bs-toggle="modal" data-bs-target="#EquipmentAddEquipmentsNewType">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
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
                                        <label class="w-150px">Equipment ID</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="equipment"
                                                id="equipment_idrd" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Manual Equipment ID</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="manual_equipment_id"
                                                id="add_manual_equipment_id">
                                        </div>
                                    </div>

                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Equipment Name</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Equipment_name"
                                                id="Equipment_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Company Name</label>
                                        <div class="input-group w-200px h-25px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Company_name"
                                                id="Company_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Model</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Model" id="Model">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Serial Number</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Serial_number" id="Serial_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Registration Number</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Registration_number" id="Registration_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">QR Code</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="QR_code" id="QR_code">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Purchase Date</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Purchase_date" id="Purchase_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Warranty Date</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Warranty_date" id="Warranty_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Authorised By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="authorised_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px AddAuthSelect"
                                                name="authorised_by" id="authselect2">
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
                                        <label class="w-150px">Ordered By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px AddOrderSelect"
                                                name="order_by" id="orderselect2">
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
                                        <label class="w-150px">Received By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px AuthReceiveSelect"
                                                name="receive_by" id="reciveselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employees as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-position="{{ $item->position?->name ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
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
                                            <div class="col-sm-12 d-flex mt-3">
                                                <label class="w-150px">Year of Manufacture</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="year_of_manufacture"
                                                        id="year_of_manufacture">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Details</label>
                                                <div class="input-group w-200px">
                                                    <textarea type="text" id="detailseq" autocomplete="off" class="input rounded" rows="1" value=""
                                                        name="details"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Fuel Type</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="fuel_type" id="fuel_type">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Operational Use</label>
                                                <div class="input-group w-200px">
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
                                            <div class="col-sm-12 d-flex mt-3">
                                                <label class="w-150px">Purchase Cost</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="purchase_cost" id="purchase_costeq">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Current Value</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="current_value" id="current_value">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Asset Life Span</label>
                                                <div class="input-group w-200px">
                                                    <select class="input rounded h-25px AddAssetLifeSpan"
                                                        name="asset_life_span" id="asset_life_span">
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
                                    <div class="col-sm-12 d-flex mt-7">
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
                    <div class="modal-footer py-4">
                        <button type="button" id="AddEquipmentNextBtn"
                            class="submitButton h-30px d-flex justify-content-between align-items-center  nextButton">
                            Next
                            <i class="fa-arrow-right fa-solid"></i>
                        </button>
                        <button type="submit" disabled id="BtnSubmit"
                            class="AddEquipSaveBtn euipsbmbtn submitButton disabled h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan



@can('Equipment List Create')
    <div class="modal fade" id="AddAllocateEquipmentStaff" tabindex="-1" role="dialog"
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
                <form id="AddEquipmentAssign">
                    <div class="modal-body py-2">
                        <div class="row">

                            <div class="d-flex mt-3">
                                <input class="h-15px w-15px" type="checkbox" name="accountability" id="accountability"
                                    value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="accountability">
                                    Equipment Accountability
                                </label>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="acc_attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_department"
                                        name="acc_department">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($departments as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_position"
                                        name="acc_position">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($positions as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="acc_staff"
                                        name="acc_staff">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-positionID="{{ $item->designation_id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . ($item->airport?->iata_code ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex mt-7">
                                <input class="h-15px w-15px" type="checkbox" name="assign_staff" id="assign_staff"
                                    value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="assign_staff">
                                    Equipment Assign to Staff
                                </label>
                            </div>


                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset Location</label>
                                <div class="input-group h-25px">
                                    {{-- <input required="" type="text" autocomplete="off"
                                            class="input rounded h-25px" value="" name="asset_location"> --}}
                                    <select autocomplete="off" class="AddEquipAssignLocation input rounded h-25px"
                                        name="asset_location" id="asset_location" tabindex="1">
                                        <option value="" selected disabled>Select Location</option>
                                        @foreach ($handling as $item)
                                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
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
                                        @foreach ($departments as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Assigned Position</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="position_id[]" id="Asspositionid">
                                        <option value="select-all">Select All</option>
                                        @foreach ($positions as $item)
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

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Assigned Employee</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple"
                                        class="AddEquipAssignEmpId input rounded h-25px" name="employee_id[]"
                                        id="Assemployeeid" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-positionID="{{ $item->designation_id }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-department="{{ $item->department_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                        @endforeach
                                    </select>
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="employee_id" id="employeeid">
                                            <option value="" selected disabled>Select Employee</option>
                                        </select> --}}
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Assignment Date</label>
                                <div class="input-group h-25px">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded h-25px datepicker" value="" name="assignment_date"
                                        id="assignment_date">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-4">
                        <button type="button" id="AddEquipAssignBackBtn"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center"><i
                                class="fa-arrow-left fa-solid"></i> Back</button>
                        <button type="submit" id="AddEquipAssignBtnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan


@can('Equipment List Edit')
    <div class="modal fade" id="EditEquipment" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="eqEditModalTitle">
                            Edit Equipment
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="EditEquipmentsForm">
                    @csrf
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

                                    <div class="col-sm-12 d-flex mt-3">
                                        <label class="w-150px">Equipment Type</label>
                                        <div class="input-group w-200px flex-nowrap">
                                            <select class="input rounded h-25px" name="equipment_type"
                                                id="editequipmentTypeDropdown">
                                                <option value="">Select Equipment Type</option>
                                            </select>
                                            @can('Equipment Type Create')
                                                <button type="button" class=" bg-transparent border-0 pe-0"
                                                    data-bs-toggle="modal" data-bs-target="#EquipmentAddEquipmentsNewType">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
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
                                        <label class="w-150px">Equipment ID</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="equipment"
                                                id="equipment_idrd" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Manual Equipment ID</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="manual_equipment_id"
                                                id="edit_manual_equipment_id">
                                        </div>
                                    </div>

                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Equipment Name</label>
                                        <div class="input-group w-200px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Equipment_name"
                                                id="Equipment_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Company Name</label>
                                        <div class="input-group w-200px h-25px">
                                            <input required="" type="text" autocomplete="off"
                                                class="input rounded" value="" name="Company_name"
                                                id="Company_name">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Model</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Model" id="Model">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Serial Number</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Serial_number" id="Serial_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Registration Number</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="Registration_number" id="Registration_number">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">QR Code</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded"
                                                value="" name="QR_code" id="QR_code">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Purchase Date</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Purchase_date" id="Purchase_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Warranty Date</label>
                                        <div class="input-group w-200px">
                                            <input type="text" autocomplete="off" class="input rounded datepicker"
                                                value="" name="Warranty_date" id="Warranty_date">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Authorised By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="authorised_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px EditAuthSelect"
                                                name="authorised_by" id="authselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employees as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-position="{{ $item->position?->name ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Ordered By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px EditOrderSelect"
                                                name="order_by" id="orderselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employees as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-position="{{ $item->position?->name ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-150px">Received By</label>
                                        <div class="input-group w-200px">
                                            {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                            <select autocomplete="off" class="input rounded h-25px EditReceiveSelect"
                                                name="receive_by" id="reciveselect2">
                                                <option value="" selected disabled>Select Staff</option>
                                                @foreach ($employees as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                        data-position="{{ $item->position?->name ?? '' }}"
                                                        data-name="{{ $item->name }}">
                                                        {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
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
                                            <div class="col-sm-12 d-flex mt-3">
                                                <label class="w-150px">Year of Manufacture</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="year_of_manufacture"
                                                        id="year_of_manufacture">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Details</label>
                                                <div class="input-group w-200px">
                                                    <textarea type="text" id="detailseq" autocomplete="off" class="input rounded" rows="1" value=""
                                                        name="details"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Fuel Type</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="fuel_type" id="fuel_type">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Operational Use</label>
                                                <div class="input-group w-200px">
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
                                            <div class="col-sm-12 d-flex mt-3">
                                                <label class="w-150px">Purchase Cost</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="purchase_cost" id="purchase_costeq">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Current Value</label>
                                                <div class="input-group w-200px">
                                                    <input type="text" autocomplete="off" class="input rounded"
                                                        value="" name="current_value" id="current_value">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7">
                                                <label class="w-150px">Asset Life Span</label>
                                                <div class="input-group w-200px">
                                                    <select class="input rounded h-25px EditAssetLifeSpan"
                                                        name="asset_life_span" id="asset_life_span">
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
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-175px">Do you want to allocate?</label>
                                        <div class="d-flex">
                                            <div class="d-flex">
                                                <input class="h-20px EditAllocateRadioBtn" type="radio"
                                                    name="allocate_now2" id="flexRadioDefault3" value="0">
                                                <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                                    for="flexRadioDefault3">
                                                    No
                                                </label>
                                            </div>
                                            <div class="d-flex ms-3">
                                                <input class="h-20px EditAllocateRadioBtn" type="radio"
                                                    name="allocate_now2" id="flexRadioDefault4" value="1" checked>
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
                    <div class="modal-footer py-4">
                        <button type="button" id="EditEquipmentNextBtn"
                            class="submitButton h-30px d-flex justify-content-between align-items-center  nextButton">
                            Next
                            <i class="fa-arrow-right fa-solid"></i>
                        </button>
                        <button type="submit" disabled id="BtnSubmit"
                            class="EditEquipSaveBtn euipsbmbtn submitButton disabled h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan


@can('Equipment List Edit')
    <div class="modal fade" id="EditAllocateEquipmentStaff" tabindex="-1" role="dialog"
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
                <form id="EditEquipmentAssign">
                    <div class="modal-body py-2">
                        <div class="row">

                            <input type="hidden" name="EditAssignEquipId" id="EditAssignEquipId" value="">
                            <div class="d-flex mt-3">
                                <input class="h-15px w-15px" type="checkbox" name="accountability" id="accountability"
                                    value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="accountability">
                                    Equipment Accountability
                                </label>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="acc_attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="edit_acc_department"
                                        name="acc_department">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($departments as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="edit_acc_position"
                                        name="acc_position">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($positions as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="edit_acc_staff"
                                        name="acc_staff">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}"
                                                data-position="{{ $item->position?->name ?? '' }}"
                                                data-positionID="{{ $item->designation_id }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex mt-3">
                                <input class="h-15px w-15px" type="checkbox" name="assign_staff" id="assign_staff"
                                    value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="assign_staff">
                                    Equipment Assign to Staff
                                </label>
                            </div>


                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Asset Location</label>
                                <div class="input-group h-25px">
                                    {{-- <input required="" type="text" autocomplete="off"
                                            class="input rounded h-25px" value="" name="asset_location"> --}}
                                    <select autocomplete="off" class="EditEquipAssignLocation input rounded h-25px"
                                        name="asset_location" id="asset_location" tabindex="1">
                                        <option value="" selected disabled>Select Location</option>
                                        @foreach ($handling as $item)
                                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded" value=""
                                        name="attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Assigned Department</label>
                                <div class="input-group h-25px">
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="department_id" id="departmentid">
                                            <option value="" selected disabled>Select Department</option>
                                            @foreach ($department as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select> --}}
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="department_id[]" id="EditAssdepartmentid">
                                        <option value="select-all">Select All</option>
                                        @foreach ($departments as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7" style="display: none !important">
                                <label class="w-250px">Assigned Position</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple" class="input rounded h-25px"
                                        name="position_id[]" id="EditAsspositionid">
                                        <option value="select-all">Select All</option>
                                        @foreach ($positions as $item)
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

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Authorized users</label>
                                <div class="input-group h-25px">
                                    <select autocomplete="off" multiple="multiple"
                                        class="AddEquipAssignEmpId input rounded h-25px" name="employee_id[]"
                                        id="EditAssemployeeid" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true">
                                        <option value="select-all">Select All</option>
                                        @foreach ($employees as $item)
                                            <option value="{{ $item->id }}"
                                                data-positionID="{{ $item->designation_id }}"
                                                data-department="{{ $item->department_id }}"
                                                data-position="{{ $item->position?->name }}"
                                                data-iata="{{ $item->airport->iata_code ?? '' }}"
                                                data-name="{{ $item->name }}">
                                                {{ ($item->airport?->iata_code ?? '') . ' | ' . ($item->position?->name ?? '') . ' | ' . $item->name }}
                                        @endforeach
                                    </select>
                                    {{-- <select autocomplete="off" class="input rounded h-25px" name="employee_id" id="employeeid">
                                            <option value="" selected disabled>Select Employee</option>
                                        </select> --}}
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-250px">Assignment Date</label>
                                <div class="input-group h-25px">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded h-25px datepicker" value="" name="assignment_date"
                                        id="assignment_date">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-4">
                        <button type="button" id="EditEquipAssignBackBtn"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center"><i
                                class="fa-arrow-left fa-solid"></i> Back</button>
                        <button type="submit" id="EditEquipAssignBtnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

@can('Equipment Type Create')
    <div class="modal fade" id="EquipmentAddEquipmentsNewType" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Equipment Type
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="EquipmentEquipmentType">
                    @csrf

                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-4">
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

                    <div class="modal-footer py-4">

                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endcan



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
                        <input type="file" class="input rounded h-25px" name="attachment" id="documentFile"
                            required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="submitButton submitButton-green" id="saveDocumentEQ">Save</button>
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
                        <input type="file" class="input rounded h-25px" name="attachment" id="documentFile"
                            required>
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

<div class="modal fade" id="EquipmentviewDocument" tabindex="-1" role="dialog"
    aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="EquipViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="EquipViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- Equipment Js Code Here --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const equipmentTypeDropdown = document.querySelector(
                '#AddEquipmentsForm select[name="equipment_type"]');
            const equipmentIdInput = document.querySelector('#AddEquipmentsForm input[name="equipment"]');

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

        document.addEventListener('DOMContentLoaded', function() {
            const equipmentTypeDropdown = document.querySelector(
                '#EditEquipmentsForm select[name="equipment_type"]');
            const equipmentIdInput = document.querySelector('#EditEquipmentsForm input[name="equipment"]');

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
        let table = null;

        function AssetInventoryReport() {
            table = $('#InventoryTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                fixedColumns: {
                    leftColumns: 2,
                },
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#InventoryTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Asset-Inventory",
                        filename: 'Asset-Inventory_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Asset-Inventory"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Asset-Inventory",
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
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
                ajax: {
                    url: '{{ route('asset.inventory.data') }}',
                    data: function(d) {
                        d.asset_type = $('#filter-asset-type').val();
                        d.department = $('#filter-department').val();
                        d.asset_location = $('#filter-asset-location').val();
                        d.asset_status = $('#filter-asset-status').val();
                        d.date_from = $('#filter-from').val();
                        d.date_to = $('#filter-to').val();
                    }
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
                        name: 'asset_name'
                    },
                    {
                        data: 'asset_id',
                        name: 'asset_id'
                    },
                    {
                        data: 'asset_type',
                        name: 'asset_type'
                    },

                    {
                        data: 'brand',
                        name: 'brand'
                    },
                    {
                        data: 'model',
                        name: 'model'
                    },
                    {
                        data: 'serial_number',
                        name: 'serial_number'
                    },
                    {
                        data: 'details',
                        name: 'details'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    {
                        data: 'warranty_expiry_date',
                        name: 'warranty_expiry_date'
                    },
                    {
                        data: 'purchase_cost',
                        name: 'purchase_cost'
                    },
                    {
                        data: 'condition',
                        name: 'condition'
                    },
                    {
                        data: 'current_location',
                        name: 'current_location'
                    },
                    {
                        data: 'authorised_by',
                        name: 'authorised_by'
                    },
                    {
                        data: 'order_by',
                        name: 'order_by'
                    },
                    {
                        data: 'receive_by',
                        name: 'receive_by'
                    },
                    {
                        data: 'position',
                        name: 'position'
                    },
                    {
                        data: 'accountability',
                        name: 'accountability'
                    },
                    {
                        data: 'asset_status',
                        name: 'asset_status'
                    },
                    {
                        data: 'assigned_by',
                        name: 'assigned_by'
                    },
                    {
                        data: 'employee_assigned_to',
                        name: 'employee_assigned_to'
                    },
                    {
                        data: 'assignment_date',
                        name: 'assignment_date'
                    },
                    {
                        data: 'usage_purpose',
                        name: 'usage_purpose'
                    },
                    {
                        data: 'asset_location',
                        name: 'asset_location'
                    },
                    // { data: 'action', name: 'action', orderable: false, searchable: false },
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
        }

        $(document).ready(function() {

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
                            $('#editequipmentTypeDropdown').html(options)

                        }
                    },
                    error: function() {
                        alert('Failed to load equipment types.');
                    },
                });
            }
            refreshEquipmentTypeDropdown()
            // Initialize DataTable and assign it to the `table` variable



            // Apply filters
            $('#apply-filters').on('click', function() {
                table.ajax.reload();
            });

            // Reset filters
            $('#reset-filters').on('click', function() {
                $('#filter-asset-type').val('').trigger('change');
                $('#filter-department').val('').trigger('change');
                $('#filter-asset-location').val('').trigger('change');
                $('#filter-asset-status').val('').trigger('change');
                $('#filter-from').val('');
                $('#filter-to').val('');
                table.ajax.reload();
            });

            $('#search-input').on('keyup', function() {
                table.search(this.value).draw();
            });

            $('#EquipmentAddEquipmentsNewType').on('hidden.bs.modal', function() {
                $('#EquipmentEquipmentType')[0].reset();
            })

            // Equipment Add Equipment Type Work Here
            $("#EquipmentEquipmentType").on("submit", function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const url = "/equipment-types";
                const method = "POST";

                $("#EquipmentEquipmentType button[type='submit']").prop("disabled", true);

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                        $('#EquipmentAddEquipmentsNewType').modal('hide');
                        $("#EquipmentEquipmentType")[0].reset();
                        $("#EquipmentEquipmentType button[type='submit']").prop("disabled",
                            false);
                        $('#equipmentTypeTable').DataTable().ajax.reload(null,
                            false);
                        refreshEquipmentTypeDropdown()
                    },
                    error: function(xhr) {
                        $("#EquipmentEquipmentType button[type='submit']").prop("disabled",
                            false);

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







            $('#addNewEquipment').on('shown.bs.modal', function() {
                ApplyEmployeeSelect2WithAirportCode('#AddEquipmentsForm .AddAuthSelect',
                    "#addNewEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode('#AddEquipmentsForm .AddOrderSelect',
                    "#addNewEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode('#AddEquipmentsForm .AuthReceiveSelect',
                    "#addNewEquipment", "Select Staff");
                $('.AddAssetLifeSpan').select2({
                    dropdownParent: $('#addNewEquipment'),

                });
            });



            $('#AddAllocateEquipmentStaff').on('show.bs.modal', function() {
                $('.AddEquipAssignLocation').select2({
                    dropdownParent: $('#AddAllocateEquipmentStaff'),

                });
            })


            // Edit Equipment Form Select 2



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







            $('#EditEquipment').on('show.bs.modal', function() {

                ApplyEmployeeSelect2WithAirportCode('.EditAuthSelect', "#EditEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode('.EditOrderSelect', "#EditEquipment", "Select Staff");
                ApplyEmployeeSelect2WithAirportCode('.EditReceiveSelect', "#EditEquipment", "Select Staff");
                $('.EditAssetLifeSpan').select2({
                    dropdownParent: $('#EditEquipment'),

                });
            })


            $('.EditEquipAssignLocation').select2({
                dropdownParent: $('#EditAllocateEquipmentStaff'),

            });

            // $('#departmentid').select2({
            //     dropdownParent: $('#AddAllocateEquipmentStaff'),
            //     placeholder: "Select Department",
            //     allowClear: true,
            // });

            // $('#positionid').select2({
            //     dropdownParent: $('#AddAllocateEquipmentStaff'),
            //     placeholder: "Select Position",
            //     allowClear: true,
            // });

            // $('#employeeid').select2({
            //     dropdownParent: $('#AddAllocateEquipmentStaff'),
            //     placeholder: "Select Employee",
            //     allowClear: true,
            // });

            ApplyEmployeeSelect2WithAirportCode('#acc_staff', '#AddAllocateEquipmentStaff', "Select Employee");
            ApplyEmployeeSelect2WithAirportCode('#edit_acc_staff', '#EditAllocateEquipmentStaff',
                "Select Employee");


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
                const PositionId = selectedOption.data('positionID');


                $('#acc_position')
                    .val(PositionId)
                    .trigger('change');

                $('#acc_department')
                    .val(departmentId)
                    .trigger('change')
            });


            $('#edit_acc_position').select2({
                dropdownParent: $('#allocateEquipmentStaff'),
                placeholder: "Select Position",
                allowClear: true,
            });

            $('#edit_acc_department').select2({
                dropdownParent: $('#allocateEquipmentStaff'),
                placeholder: "Select Deparment",
                allowClear: true,
            });


            $("#edit_acc_staff").on("change", function() {
                const selectedOption = $(this).find('option:selected');
                const departmentId = selectedOption.data('department');
                const PositionId = selectedOption.data('positionID');


                $('#edit_acc_position')
                    .val(PositionId)
                    .trigger('change');

                $('#edit_acc_department')
                    .val(departmentId)
                    .trigger('change')
            });



            // const allPositions = $('#positionid option').clone();
            // const allEmployees = $('#employeeid option').clone();


            const allAssPositions = $('#Asspositionid option').clone();
            const allAssDepartments = $('#Assdepartmentid option').clone();
            const allAssEmployees = $('#Assemployeeid option').clone();

            function InitializeMultiSelect(element, parent) {
                $(`${element}`).select2({
                    dropdownParent: $(parent),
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


            InitializeMultiSelect('#Asspositionid', '#AddAllocateEquipmentStaff')
            InitializeMultiSelect('#Assdepartmentid', '#AddAllocateEquipmentStaff')






            $('#Assemployeeid').on('change', function() {

                const selectedOption = $(this).find('option:selected');

                const departmentId = selectedOption.data('department');
                const positionId = selectedOption.data('positionID');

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



            const allEditAssPositions = $('#EditAsspositionid option').clone();
            const allEditAssDepartments = $('#EditAssdepartmentid option').clone();
            const allEditAssEmployees = $('#EditAssemployeeid option').clone();

            function InitializeMultiSelect(element, parent) {
                $(`${element}`).select2({
                    dropdownParent: $(parent),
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


            InitializeMultiSelect('#EditAsspositionid', '#EditAllocateEquipmentStaff')
            InitializeMultiSelect('#EditAssdepartmentid', '#EditAllocateEquipmentStaff')






            $('#EditAssemployeeid').on('change', function() {

                const selectedOption = $(this).find('option:selected');

                const departmentId = selectedOption.data('department');
                const positionId = selectedOption.data('positionID');

                if ($(this).prop('multiple')) {

                    const selectedDepartments = [];
                    const selectedPositions = [];

                    $(this).find('option:selected').each(function() {
                        selectedDepartments.push($(this).data('department'));
                        selectedPositions.push($(this).data('position'));
                    });


                    $('#EditAssdepartmentid').val(selectedDepartments).trigger('change');


                    $('#EditAsspositionid').val(selectedPositions).trigger('change');
                } else {

                    $('#EditAssdepartmentid').val(departmentId).trigger('change');


                    $('#EditAsspositionid').val(positionId).trigger('change');
                }


            });



            // Equipment Next Button Here

            $(document).on('click', '#AddEquipmentNextBtn', function() {

                let formData = {};
                let isValid = true;
                let requiredFields = ['equipment_type', 'Equipment_name', 'equipment', 'Company_name',
                    'manual_equipment_id'
                ];
                let errorMessages = {
                    'equipment_type': 'Equipment type is required',
                    'Equipment_name': 'Equipment name is required',
                    'equipment': 'Equipment ID is required',
                    'Company_name': 'Company name is required',
                    'manual_equipment_id': 'Manual Equipment ID is required'
                };

                requiredFields.forEach(function(field) {
                    let input = $(`#AddEquipmentsForm [name="${field}"]`);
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

                $('#AddEquipmentsForm :input').not(
                    '[name="equipment_type"], [name="Equipment_name"], [name="equipment"],[name="Company_name"],[name="manual_equipment_id"]'
                ).each(
                    function() {
                        let name = $(this).attr('name');
                        if (name) {
                            formData[name] = $(this).val();
                        }
                    });


                sessionStorage.setItem('AddEquipmentData', JSON.stringify(formData));



                let savedData = sessionStorage.getItem('ADDAssignEquipmentData');

                if (savedData) {
                    try {
                        let AssignedData = JSON.parse(savedData);
                        if (AssignedData.accountability == 'yes') {
                            $('#AddEquipmentAssign input[name="accountability"]').prop('checked', true)
                        }

                        $('#AddEquipmentAssign select[name="asset_location"]').val(AssignedData
                            .asset_location).trigger('change');
                        $('#AddEquipmentAssign select[name="acc_department"]').val(AssignedData
                            .acc_department).trigger('change');
                        $('#AddEquipmentAssign select[name="acc_position"]').val(AssignedData.position_id)
                            .trigger('change');
                        $('#AddEquipmentAssign select[name="acc_staff"]').val(AssignedData.acc_staff)
                            .trigger('change');

                        if (AssignedData.assign_staff == 'yes') {
                            $('#AddEquipmentAssign input[name="assign_staff"]').prop('checked', true)
                        }

                        $('#AddEquipmentAssign .AddEquipAssignEmpId').val(AssignedData["employee_id[]"])
                            .trigger('change');
                        $('#AddEquipmentAssign input[name="assignment_date"]').val(AssignedData
                            .assignment_date);
                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                }

                $("#addNewEquipment").modal('hide');
                $('#AddAllocateEquipmentStaff').modal('show');

            });

            // Add Assigned Back Button Here

            $(document).on('click', '#AddEquipAssignBackBtn', function() {

                let formData = {};
                $('#AddEquipmentAssign :input').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });

                sessionStorage.setItem('ADDAssignEquipmentData', JSON.stringify(formData));
                // let assetData = JSON.parse(sessionStorage.getItem('assignAssetData'));
                let savedData = sessionStorage.getItem('AddEquipmentData');

                if (savedData) {
                    try {
                        let equipData = JSON.parse(savedData);
                        $('#AddEquipmentsForm select[name="equipment_type"]').val(equipData.equipment_type);
                        $('#AddEquipmentsForm input[name="equipment"]').val(equipData.equipment);
                        $('#AddEquipmentsForm input[name="manual_equipment_id"]').val(equipData
                            .manual_equipment_id);
                        $('#AddEquipmentsForm input[name="Equipment_name"]').val(equipData.Equipment_name);
                        $('#AddEquipmentsForm input[name="Company_name"]').val(equipData.Company_name);
                        $('#AddEquipmentsForm input[name="Model"]').val(equipData.Model);
                        $('#AddEquipmentsForm input[name="Serial_number"]').val(equipData.Serial_number);
                        $('#AddEquipmentsForm input[name="Registration_number"]').val(equipData
                            .Registration_number);
                        $('#AddEquipmentsForm input[name="QR_code"]').val(equipData.QR_code);
                        $('#AddEquipmentsForm input[name="Purchase_date"]').val(equipData.Purchase_date);
                        $('#AddEquipmentsForm input[name="Warranty_date"]').val(equipData.Warranty_date);
                        $('#AddEquipmentsForm select[name="authorised_by"]').val(equipData.authorised_by)
                            .trigger(
                                'change');
                        $('#AddEquipmentsForm select[name="order_by"]').val(equipData.order_by).trigger(
                            'change');
                        $('#AddEquipmentsForm select[name="receive_by"]').val(equipData.receive_by).trigger(
                            'change');
                        $('#AddEquipmentsForm input[name="year_of_manufacture"]').val(equipData
                            .year_of_manufacture);
                        $('#AddEquipmentsForm textarea[name="details"]').val(equipData.details);
                        $('#AddEquipmentsForm input[name="fuel_type"]').val(equipData.fuel_type);
                        $('#AddEquipmentsForm input[name="operational_use"]').val(equipData
                            .operational_use);
                        $('#AddEquipmentsForm input[name="purchase_cost"]').val(equipData.purchase_cost);
                        $('#AddEquipmentsForm input[name="current_value"]').val(equipData.current_value);
                        $('#AddEquipmentsForm select[name="asset_life_span"]').val(equipData
                                .asset_life_span)
                            .trigger(
                                'change');
                        if (equipData.allocate_now2 == "1") {
                            $('#AddEquipmentsForm #flexRadioDefault4').prop('checked', true);
                            $('#AddEquipmentsForm #nextEquipBtn').prop('disabled', false);
                            // $('#addNewEquipment #euipsbmbtn').prop('disabled', true);
                        }
                        // $('#asset_id').val(assetData.asset_id);
                        $('#AddEquipmentsForm #flexRadioDefault4').prop('checked', equipData
                            .allocate_now2 == "1");

                    } catch (error) {
                        console.error("Invalid JSON in sessionStorage:", error);
                    }
                }

                $('#AddAllocateEquipmentStaff').modal('hide');
                $("#addNewEquipment").modal('show');

            });



            // Add Equipment And Assigned Modal Here

            $("#AddAllocateEquipmentStaff").on('hidden.bs.modal', function() {
                $("#AddEquipmentAssign")[0].reset();
                $("#AddEquipmentAssign select[name='asset_location']").val('').trigger('change');
                $("#AddEquipmentAssign select[name='acc_department']").val('').trigger('change');
                $("#AddEquipmentAssign select[name='acc_position']").val('')
                    .trigger('change');
                $("#AddEquipmentAssign select[name='acc_staff']").val('')
                    .trigger('change');
                $('#AddEquipmentAssign .AddEquipAssignEmpId').val('')
                    .trigger('change');
            })

            $('#addNewEquipment').on('hidden.bs.modal', function() {
                $('#AddEquipmentsForm')[0].reset();
                $('.AddAuthSelect').val('').trigger(
                    'change');
                $('.AddOrderSelect').val('').trigger('change');
                $('.AuthReceiveSelect').val('').trigger('change');
                $('.AddAssetLifeSpan').val('').trigger('change');
            });

            // Add Equipment Button Here

            $('#addmewequip').on('click', function() {
                sessionStorage.removeItem('AddEquipmentData');
                sessionStorage.removeItem('ADDAssignEquipmentData');
            });


            // Add Assigned Form Request Work Here


            $("#AddEquipmentAssign").submit(function(event) {
                event.preventDefault();
                var form = $("#AddEquipmentAssign")[0];
                var formData = new FormData(form)
                let EquipmentData = JSON.parse(sessionStorage.getItem('AddEquipmentData'))
                formData.append('EquipmentData', JSON.stringify(EquipmentData));
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

                $('#AddEquipAssignBtnSubmit').prop("disabled", true)
                $.ajax({
                    url: '/equipment-assign',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        $('#AddEquipAssignBtnSubmit').prop("disabled", false)
                        $('#flash-message-container').html(data.flasher);
                        $("#AddAllocateEquipmentStaff").modal('hide');
                        $('#EquipnmentTable').DataTable().ajax.reload(null, false);
                        $("#AddEquipmentAssign")[0].reset();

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
                        $('#AddEquipAssignBtnSubmit').prop("disabled", false)
                    },
                });
            });


            // Add Equpment Form Work Here

            $("#AddEquipmentsForm").submit(function(event) {
                event.preventDefault();

                const form = $("#AddEquipmentsForm")[0];
                const formData = new FormData(form);

                // const equipmentid = $('#Equipment_ID').val();
                // /new-equipment/${equipmentid}`
            const url = '/new-equipment';
            const method = 'POST';

            // if (equipmentid) {
            //     formData.append('_method', 'PUT');
            // }

            $("#AddEquipmentsForm button[type='submit']").prop("disabled", true);

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {

                    $('#flash-message-container').html(response.flasher);
                    $('#addNewEquipment').modal('hide');
                    if (response.success) {

                        // if (response.redirect_to_assignment) {
                        //     $('#allocateEquipmentStaff').modal('show');
                        //     $('#addNewEquipment').modal('hide');

                        //     $('#equipment_id_new').val(response.equipment_id);

                        //     $('#acc_department').val(response.acc_department).trigger(
                        //         'change');
                        //     $('#acc_position').val(response.acc_position).trigger('change');
                        //     $('#acc_staff').val(response.acc_staff).trigger('change');
                        //     $('#assign_staff').prop('checked', !!response.assign_staff);
                        //     $('#accountability').prop('checked', !!response.accountability);

                        //     let departmentIds = JSON.parse(response.department_id);
                        //     let positionIds = JSON.parse(response.position_id);
                        //     let employeeIds = JSON.parse(response.employee_id);

                        //     // $('#asset_location').val(response.asset_location);
                        //     $('#Assdepartmentid').val(departmentIds).trigger('change');
                        //     $('#Asspositionid').val(positionIds).trigger('change');
                        //     $('#Assemployeeid').val(employeeIds).trigger('change');
                        //     // $('#assignment_date').val(response.assignment_date);
                        //     $('#addNewEquipment').modal('hide');
                        //     sessionStorage.setItem('equipFormData', JSON.stringify(response
                        //         .data));

                        // }
                        // if (!response.redirect_to_assignment) {
                        // }

                    } else {
                        // $('#addNewEquipment').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }

                    // $('#addNewComment').modal('hide');
                    $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                    $("#AddEquipmentsForm button[type='submit']").prop("disabled", false);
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
                    $("#AddEquipmentsForm button[type='submit']").prop("disabled", false);
                },

            });
        });


        // Edit Equipment  Work Here 


        // Edit Radio Button Here

        $(document).on('change', '.EditAllocateRadioBtn', function() {
            let value = $(this).val();


            if (value == 1) {
                $("#EditEquipmentNextBtn").prop("disabled", false).removeClass("disabled");
                $(".EditEquipSaveBtn").prop("disabled", true).addClass("disabled");
            } else {
                $(".EditEquipSaveBtn").prop("disabled", false).removeClass("disabled");
                $("#EditEquipmentNextBtn").prop("disabled", true).addClass("disabled");
            }
        });


        // Edit Modal Hidden Work Here


        $("#EditAllocateEquipmentStaff").on('hidden.bs.modal', function() {
            $("#EditEquipmentAssign")[0].reset();
            $("#EditEquipmentAssign select[name='asset_location']").val('').trigger('change');
            $("#EditEquipmentAssign select[name='acc_department']").val('').trigger('change');
            $("#EditEquipmentAssign select[name='acc_position']").val('')
                .trigger('change');
            $("#EditEquipmentAssign select[name='acc_staff']").val('')
                .trigger('change');
            $('#EditEquipmentAssign .AddEquipAssignEmpId').val('')
                .trigger('change');
        })

        $('#EditEquipment').on('hidden.bs.modal', function() {
            $('#EditEquipmentsForm')[0].reset();
            $('.EditAuthSelect').val('').trigger(
                'change');
            $('.EditOrderSelect').val('').trigger('change');
            $('.EditReceiveSelect').val('').trigger('change');
            $('.EditAssetLifeSpan').val('').trigger('change');
        });





        // Edit Equipment Data Fetch Here

        $('#EquipnmentTable').on('click', '.editequipment', function() {

            sessionStorage.removeItem('EditEquipmentData');
            sessionStorage.removeItem('EditAssignEquipmentData');

            const equipmentid = $(this).data('id');

            $.get(`/equipment/${equipmentid}/edit`, function(data) {

                $('#EditEquipmentsForm #Equipment_ID').val(data.id);
                $('#EditEquipmentsForm select[name="equipment_type"]').val(data
                    .equipment_type);
                $('#EditEquipmentsForm input[name="equipment"]').val(data.equipment_id);
                $('#EditEquipmentsForm input[name="manual_equipment_id"]').val(data
                    .manual_equipment_id);
                $('#EditEquipmentsForm input[name="Equipment_name"]').val(data
                    .equipment_name);
                $('#EditEquipmentsForm input[name="Company_name"]').val(data.company_name);
                $('#EditEquipmentsForm input[name="Model"]').val(data.model);
                $('#EditEquipmentsForm input[name="Serial_number"]').val(data
                    .serial_number);
                $('#EditEquipmentsForm input[name="Registration_number"]').val(data
                    .registration_number);
                $('#EditEquipmentsForm input[name="QR_code"]').val(data.qr_code);
                $('#EditEquipmentsForm input[name="Purchase_date"]').val(data
                    .purchase_date);
                $('#EditEquipmentsForm input[name="Warranty_date"]').val(data
                    .warranty_date);
                $('#EditEquipmentsForm select[name="authorised_by"]').val(data
                        .authorised_by)
                    .trigger(
                        'change');
                $('#EditEquipmentsForm select[name="order_by"]').val(data.order_by).trigger(
                    'change');
                $('#EditEquipmentsForm select[name="receive_by"]').val(data.receive_by)
                    .trigger(
                        'change');
                $('#EditEquipmentsForm input[name="year_of_manufacture"]').val(data
                    .year_of_manufacture);
                $('#EditEquipmentsForm textarea[name="details"]').val(data.details);
                $('#EditEquipmentsForm input[name="fuel_type"]').val(data.fuel_type);
                $('#EditEquipmentsForm input[name="operational_use"]').val(data
                    .operational_use);
                $('#EditEquipmentsForm input[name="purchase_cost"]').val(data
                    .purchase_cost);
                $('#EditEquipmentsForm input[name="current_value"]').val(data
                    .current_value);
                $('#EditEquipmentsForm select[name="asset_life_span"]').val(data
                        .asset_life_span)
                    .trigger(
                        'change');

                if (data.equipment_status == 'In Stock') {
                    $('.EditAllocateRadioBtn[value="0"]').prop('checked', true)
                    $("#EditEquipmentNextBtn").addClass("disabled").attr("disabled", "true");
                    $(".EditEquipSaveBtn").removeClass("disabled").removeAttr("disabled");
                } else if (data.equipment_status == 'In Use') {
                    $('.EditAllocateRadioBtn[value="1"]').prop('checked', true)
                    $("#EditEquipmentNextBtn").removeClass("disabled").removeAttr("disabled");
                    $(".EditEquipSaveBtn").addClass("disabled").attr("disabled", "true");
                }




                $('#EditEquipment').modal('show');
            });
        });


        // Edit Euipment Next Button Work Here

        $(document).on('click', '#EditEquipmentNextBtn', function() {

            let formData = {};
            let isValid = true;
            let requiredFields = ['equipment_type', 'Equipment_name', 'equipment', 'Company_name',
                'manual_equipment_id'
            ];
            let errorMessages = {
                'equipment_type': 'Equipment type is required',
                'Equipment_name': 'Equipment name is required',
                'equipment': 'Equipment ID is required',
                'Company_name': 'Company name is required',
                'manual_equipment_id': 'Manual Equipment ID is required'
            };

            requiredFields.forEach(function(field) {
                let input = $(`#EditEquipmentsForm [name="${field}"]`);
                let value = input.val().trim();

                if (!value) {
                    isValid = false;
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

            $('#EditEquipmentsForm :input').not(
                '[name="equipment_type"], [name="Equipment_name"], [name="equipment"],[name="Company_name"],[name="manual_equipment_id"]'
            ).each(
                function() {
                    let name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                    }
                });


            sessionStorage.setItem('EditEquipmentData', JSON.stringify(formData));



            let savedData = sessionStorage.getItem('EditAssignEquipmentData');
            let EquipmentID = $('#Equipment_ID').val()

            if (savedData) {
                try {
                    let AssignedData = JSON.parse(savedData);
                    if (AssignedData.accountability == 'yes') {
                        $('#EditEquipmentAssign input[name="accountability"]').prop('checked', true)
                    }

                    $("#EditEquipmentAssign input[name='EditAssignEquipId']").val(AssignedData
                        .EditAssignEquipId)
                    $('#EditEquipmentAssign select[name="asset_location"]').val(AssignedData
                        .asset_location).trigger('change');
                    $('#EditEquipmentAssign select[name="acc_department"]').val(AssignedData
                        .acc_department).trigger('change');
                    $('#EditEquipmentAssign select[name="acc_position"]').val(AssignedData.position_id)
                        .trigger('change');
                    $('#EditEquipmentAssign select[name="acc_staff"]').val(AssignedData.acc_staff)
                        .trigger('change');

                    if (AssignedData.assign_staff == 'yes') {
                        $('#EditEquipmentAssign input[name="assign_staff"]').prop('checked', true)
                    }

                    $('#EditEquipmentAssign .AddEquipAssignEmpId').val(AssignedData["employee_id[]"])
                        .trigger('change');
                    $('#EditEquipmentAssign input[name="assignment_date"]').val(AssignedData
                        .assignment_date);
                } catch (error) {
                    console.error("Invalid JSON in sessionStorage:", error);
                }
            } else {

                $.ajax({
                    url: '{{ route('equipments.getSpecificEquipAssignData') }}',
                    type: 'POST',
                    data: {
                        equipId: EquipmentID,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.accountability == 'yes') {
                            $('#EditEquipmentAssign input[name="accountability"]').prop(
                                'checked', true)
                        }

                        $("#EditEquipmentAssign input[name='EditAssignEquipId']").val(
                            response
                            .equipment_id)
                        $('#EditEquipmentAssign select[name="asset_location"]').val(
                            response
                            .asset_location).trigger('change');
                        $('#EditEquipmentAssign select[name="acc_department"]').val(
                            response
                            .acc_department).trigger('change');
                        $('#EditEquipmentAssign select[name="acc_position"]').val(
                                response.acc_position)
                            .trigger('change');
                        $('#EditEquipmentAssign select[name="acc_staff"]').val(response
                                .acc_staff)
                            .trigger('change');

                        if (response.assign_staff == 'yes') {
                            $('#EditEquipmentAssign input[name="assign_staff"]').prop(
                                'checked', true)
                        }
                        console.log("D:", response
                            .employee_id)

                        $('#EditAssemployeeid').val(JSON.parse(response.employee_id))
                            .trigger('change');
                        $('#EditEquipmentAssign input[name="assignment_date"]').val(
                            response
                            .assignment_date);
                    }
                })


            }

            $("#EditEquipment").modal('hide');
            $('#EditAllocateEquipmentStaff').modal('show');

        });


        // Edit Equipment Assignment Back Button Work Here


        $(document).on('click', '#EditEquipAssignBackBtn', function() {

            let formData = {};
            $('#EditEquipmentAssign :input').each(function() {
                let name = $(this).attr('name');
                if (name) {
                    formData[name] = $(this).val();
                }
            });

            sessionStorage.setItem('EditAssignEquipmentData', JSON.stringify(formData));
            // let assetData = JSON.parse(sessionStorage.getItem('assignAssetData'));
            let savedData = sessionStorage.getItem('EditEquipmentData');

            if (savedData) {
                try {
                    let equipData = JSON.parse(savedData);
                    $('#EditEquipmentsForm #Equipment_ID').val(equipData.Equipment_ID);
                    $('#EditEquipmentsForm select[name="equipment_type"]').val(equipData
                        .equipment_type);
                    $('#EditEquipmentsForm input[name="equipment"]').val(equipData.equipment);
                    $('#EditEquipmentsForm input[name="manual_equipment_id"]').val(equipData
                        .manual_equipment_id);
                    $('#EditEquipmentsForm input[name="Equipment_name"]').val(equipData.Equipment_name);
                    $('#EditEquipmentsForm input[name="Company_name"]').val(equipData.Company_name);
                    $('#EditEquipmentsForm input[name="Model"]').val(equipData.Model);
                    $('#EditEquipmentsForm input[name="Serial_number"]').val(equipData.Serial_number);
                    $('#EditEquipmentsForm input[name="Registration_number"]').val(equipData
                        .Registration_number);
                    $('#EditEquipmentsForm input[name="QR_code"]').val(equipData.QR_code);
                    $('#EditEquipmentsForm input[name="Purchase_date"]').val(equipData.Purchase_date);
                    $('#EditEquipmentsForm input[name="Warranty_date"]').val(equipData.Warranty_date);
                    $('#EditEquipmentsForm select[name="authorised_by"]').val(equipData.authorised_by)
                        .trigger(
                            'change');
                    $('#EditEquipmentsForm select[name="order_by"]').val(equipData.order_by).trigger(
                        'change');
                    $('#EditEquipmentsForm select[name="receive_by"]').val(equipData.receive_by)
                        .trigger(
                            'change');
                    $('#EditEquipmentsForm input[name="year_of_manufacture"]').val(equipData
                        .year_of_manufacture);
                    $('#EditEquipmentsForm textarea[name="details"]').val(equipData.details);
                    $('#EditEquipmentsForm input[name="fuel_type"]').val(equipData.fuel_type);
                    $('#EditEquipmentsForm input[name="operational_use"]').val(equipData
                        .operational_use);
                    $('#EditEquipmentsForm input[name="purchase_cost"]').val(equipData.purchase_cost);
                    $('#EditEquipmentsForm input[name="current_value"]').val(equipData.current_value);
                    $('#EditEquipmentsForm select[name="asset_life_span"]').val(equipData
                            .asset_life_span)
                        .trigger(
                            'change');
                    if (equipData.allocate_now2 == "1") {
                        $('#EditEquipmentsForm #flexRadioDefault4').prop('checked', true);
                        $('#EditEquipmentsForm #nextEquipBtn').prop('disabled', false);
                        // $('#addNewEquipment #euipsbmbtn').prop('disabled', true);
                    }
                    // $('#asset_id').val(assetData.asset_id);
                    $('#EditEquipmentsForm #flexRadioDefault4').prop('checked', equipData
                        .allocate_now2 == "1");

                } catch (error) {
                    console.error("Invalid JSON in sessionStorage:", error);
                }
            }

            $('#EditAllocateEquipmentStaff').modal('hide');
            $("#EditEquipment").modal('show');

        });


        // Edit Assignment Form Request Work Here

        $("#EditEquipmentAssign").submit(function(event) {
            event.preventDefault();
            var form = $("#EditEquipmentAssign")[0];
            var formData = new FormData(form)
            let EquipmentData = JSON.parse(sessionStorage.getItem('EditEquipmentData'))
            formData.append('EquipmentData', JSON.stringify(EquipmentData));
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

            $('#EditEquipmentAssign button[type="submit"]').prop("disabled", true)
            $.ajax({
                url: '/update-equipment-assign',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#EditEquipmentAssign button[type="submit"]').prop("disabled", false)
                    $('#flash-message-container').html(data.flasher);
                    $("#EditAllocateEquipmentStaff").modal('hide');
                    $('#EquipnmentTable').DataTable().ajax.reload(null, false);
                    $("#EditEquipmentAssign")[0].reset();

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
                    $('#EditEquipmentAssign button[type="submit"]').prop("disabled", false)
                },
            });
        });


        // Edit Equipment Form Work Here

        $("#EditEquipmentsForm").submit(function(event) {
            event.preventDefault();

            const form = $("#EditEquipmentsForm")[0];
            const formData = new FormData(form);

            const equipmentid = $('#EditEquipmentsForm #Equipment_ID').val();
            const url = `/new-equipment/${equipmentid}`;
            const method = 'POST';
            formData.append('_method', 'PUT');


            $("#EditEquipmentsForm button[type='submit']").prop("disabled", true);

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#flash-message-container').html(response.flasher);
                    if (response.success) {
                        $('#EditEquipment').modal('hide');


                    } else {
                        // $('#addNewEquipment').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }

                    // $('#addNewComment').modal('hide');
                    $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                    $("#EditEquipmentsForm button[type='submit']").prop("disabled", false);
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
                    $("#EditEquipmentsForm button[type='submit']").prop("disabled", false);
                },

            });
        });


    });


    $('#EquipnmentTable').on('click', '.deleteEquipnment', function() {
        const equipmentId = $(this).data('id');
        if (confirm("Are you sure you want to delete this?")) {

            $.ajax({
                url: `/equipment/${equipmentId}`, // Your API endpoint for deleting assets
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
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
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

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
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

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
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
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


    // Equipment View Modal Work Here
    $(document).on('click', '.EquipviewDocumentBtn', function() {
        let FileName = $(this).data("url");
        let Name = $(this).data("name");
        $("#EquipmentviewDocument #EquipViewerTitle").text(Name);
        let ext = FileName.split('.').pop().toLowerCase();
        let html = "";
        let fileUrl = FileName ? `{{ asset('attachments/${FileName}') }}` : null;

        if (ext == "pdf") {
            html = `<object class="pdfViewer" data="" type="application/pdf"
                                                     style="width: 100%; height: 550px;">
                                                  </object>`;
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);
            $('.pdfViewer').attr('data', fileUrl);

        } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif" || ext == "webp") {
            html =
                `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

        } else if (ext == "txt") {
            html =
                `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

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
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

        } else if (ext == "csv") {
            html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
                                                  <table class="table table-striped table-hover table-bordered" id="csvTable">
                                                      <thead class="thead-dark"></thead>
                                                      <tbody></tbody>
                                                  </table>
                                                  <div class="csv-info mt-2 text-muted small"></div>
                                                </div>`;
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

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
            $("#EquipmentviewDocument #EquipViewerModalBody").html(html);
        }

        $("#EquipmentviewDocument").modal("show");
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
                    data: 'manual_equipment_id',
                    name: 'manual_equipment_id',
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
                    class: 'text-center',
                    render: function(data, type, row) {
                        console.log("dd", row.employee)
                        if (row.employee && data && data !== 'N/A') {
                            return `
                                                                          <div class="btn-group btn-group-sm" role="group">
                                                                              <button class="blueBtn EquipviewDocumentBtn w-70px viewDocument rounded-start" data-name="${row.equipment_name}" data-url="${data}">View</button>
                                                                              <button class="editBtn w-70px EditEQAccuploadDocumentBtn " data-id="${row.id}">Edit</button>
                                                                              <button class="deleteBtn w-70px DeleteEQAccuploadDocumentBtn rounded-end" data-id="${row.id}">Delete</button>
                                                                          </div>`;
                        } else if (row.employee && row.hasAssignment) {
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
                                                                  <button class="blueBtn w-70px EquipviewDocumentBtn viewDocument rounded-start" data-name="${row.equipment_name}" data-url="${data}">View</button>
                                                                  <button class="editBtn w-70px editDocumentEq" data-id="${row.id}">Edit</button>
                                                                  <button class="deleteBtn w-70px deleteDocumentEQ rounded-end" data-id="${row.id}">Delete</button>
                                                              </div>`;
                        } else if (row.employee && row.hasAssignment) {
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
                                                        @can('Equipment List Edit')
                                                            
                                                        <button class="editBtn editequipment rounded-start w-45px" data-id="${row.id}">Edit</button>
                                                        @endcan
                                                        @can('Equipment List Delete')
                                                            
                                                        <button class="deleteBtn deleteEquipnment rounded-end w-45px" data-id="${row.id}">Delete</button>
                                                        @endcan
                                                    </div>`;
                        } else {
                            return `
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        @can('Equipment List Edit')
                                                            
                                                        <button class="editBtn editequipment rounded-start w-45px" data-id="${row.id}">Edit</button>
                                                        @endcan
                                                        @can('Equipment List Delete')
                                                            
                                                        <button class="deleteBtn deleteEquipnment rounded-end w-45px" data-id="${row.id}">Delete</button>
                                                        @endcan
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



    $(document).ready(function() {


        function EquipInitializeMultiSelect(element, parent) {
            $(`${element}`).select2({
                dropdownAutoWidth: true,
                dropdownParent: $(parent),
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


        EquipInitializeMultiSelect('#Assemployeeid', '#AddAllocateEquipmentStaff')
        EquipInitializeMultiSelect('#EditAssemployeeid', '#EditAllocateEquipmentStaff')

        // $('#BackBtn').click(function() {
        //     let savedData = sessionStorage.getItem('equipFormData');

        //     if (savedData) {
        //         try {
        //             let equipData = JSON.parse(savedData); // Ensure it's valid JSON
        //             console.log(equipData);

        //             // Fill the first form with saved data
        //             $('#equipmentTypeDropdown').val(equipData.equipment_type);
        //             $('#equipment_idrd').val(equipData.equipment_id);
        //             $('#Equipment_name').val(equipData.Equipment_name);
        //             $('#Company_name').val(equipData.Company_name);
        //             $('#Model').val(equipData.Model);
        //             $('#Serial_number').val(equipData.Serial_number);
        //             $('#Registration_number').val(equipData.Registration_number);
        //             $('#QR_code').val(equipData.QR_code);
        //             $('#Purchase_date').val(equipData.Purchase_date);
        //             $('#Warranty_date').val(equipData.Warranty_date);
        //             $('#authselect2').val(equipData.authorised_by).trigger('change');
        //             $('#orderselect2').val(equipData.order_by).trigger('change');
        //             $('#reciveselect2').val(equipData.receive_by).trigger('change');
        //             $('#year_of_manufacture').val(equipData.year_of_manufacture);
        //             $('#detailseq').val(equipData.details);
        //             $('#fuel_type').val(equipData.fuel_type);
        //             $('#operational_use').val(equipData.operational_use);
        //             $('#purchase_costeq').val(equipData.purchase_cost);
        //             $('#current_value').val(equipData.current_value);
        //             $('#asset_life_span').val(equipData.asset_life_span);
        //             if (equipData.allocate_now == "1") {
        //                 $('#flexRadioDefault4').prop('checked', true);
        //                 $('#nextEquipBtn').prop('disabled', false);
        //                 // $('#addNewEquipment #euipsbmbtn').prop('disabled', true);
        //             }
        //             // $('#asset_id').val(assetData.asset_id);
        //             $('#flexRadioDefault4').prop('checked', equipData.allocate_now2 == "1");

        //         } catch (error) {
        //             console.error("Invalid JSON in sessionStorage:", error);
        //         }
        //     }
        // });



        // $('#BackBtn').on('click', function() {
        //     let formData = {};
        //     $('#equipmentassign :input').each(function() {
        //         let name = $(this).attr('name');
        //         if (name) {
        //             formData[name] = $(this).val();
        //         }
        //     });
        //     sessionStorage.setItem('assignEquipData', JSON.stringify(formData));
        //     let assetData = JSON.parse(sessionStorage.getItem('assignEquipData'));
        //     console.log('equip', assetData);
        // });


        // $('#nextEquipBtn').click(function() {
        //     let savedData = sessionStorage.getItem('assignEquipData');
        //     if (savedData) {
        //         try {
        //             let assetData = JSON.parse(savedData);
        //             console.log(assetData);
        //             $('#asset_location').val(assetData.asset_location).trigger('change');
        //             $('#departmentid').val(assetData.department_id).trigger('change');
        //             $('#positionid').val(assetData.position_id).trigger('change');
        //             $('#employeeid').val(assetData.employee_id).trigger('change');

        //             $('input[name="equipment_id"]').val(assetData.equipment_id);
        //             $('input[name="assignment_date"]').val(assetData.assignment_date);
        //             // $('#allocateStaff').find('input[name="assigning_date"]').val(rowData.usage_purpose ||
        //             // '');
        //         } catch (error) {
        //             console.error("Invalid JSON in sessionStorage:", error);
        //         }
        //     }
        // });

        // $('#EquipnmentTable').on('click', '.editequipment', function() {
        //     const rowData = $('#EquipnmentTable').DataTable().row($(this).closest('tr')).data();
        //     console.log('Row Data:', rowData);
        //     // $('#BackBtnassign').addClass('d-none');
        //     sessionStorage.removeItem('assignEquipData');

        //     if (rowData) {
        //         $('#allocateEquipmentStaff').find('select[name="asset_location"]').val(rowData
        //             .asset_location ||
        //             '').trigger('change');
        //         $('#allocateEquipmentStaff').find('select[name="department_id"]').val(rowData
        //                 .departmentid || '')
        //             .trigger('change');
        //         $('#allocateEquipmentStaff').find('select[name="position_id"]').val(rowData
        //                 .positionid || '')
        //             .trigger('change');
        //         $('#allocateEquipmentStaff').find('select[name="employee_id"]').val(rowData
        //                 .employeeid || '')
        //             .trigger('change');

        //         $('#allocateEquipmentStaff').find('input[name="assignment_date"]').val(rowData
        //             .assignment_date || '');
        //     } else {
        //         console.error('Failed to fetch row data.');
        //     }
        // });



        // function loadEquiptData(storedEuiptId) {
        //     $('#eqEditModalTitle').text('Update Equipment');
        //     const equipmentid = storedEuiptId;

        //     $.get(`/equipment/${equipmentid}/edit`, function(data) {
        //         console.log(data); // Ensure `data.id` exists
            //         $('#Equipment_ID').val(data.id);
            //         $('select[name="equipment_type"]').val(data.equipment_type);
            //         $('input[name="equipment"]').val(data.equipment_id);
            //         $('input[name="Equipment_name"]').val(data.equipment_name);
            //         $('input[name="Company_name"]').val(data.company_name);
            //         $('input[name="Model"]').val(data.model);
            //         $('input[name="Serial_number"]').val(data.serial_number);
            //         $('input[name="Registration_number"]').val(data.registration_number);
            //         $('input[name="QR_code"]').val(data.qr_code);
            //         $('input[name="Purchase_date"]').val(data.purchase_date);
            //         $('input[name="Warranty_date"]').val(data.warranty_date);
            //         $('select[name="authorised_by"]').val(data.authorised_by).trigger('change');
            //         $('select[name="order_by"]').val(data.order_by).trigger('change');
            //         $('select[name="receive_by"]').val(data.receive_by).trigger('change');
            //         $('input[name="year_of_manufacture"]').val(data.year_of_manufacture);
            //         $('textarea[name="details"]').val(data.details);
            //         $('input[name="fuel_type"]').val(data.fuel_type);
            //         $('input[name="operational_use"]').val(data.operational_use);
            //         $('input[name="purchase_cost"]').val(data.purchase_cost);
            //         $('input[name="current_value"]').val(data.current_value);
            //         $('input[name="asset_life_span"]').val(data.asset_life_span);
            //     });
            //     $('#addNewEquipment').modal('show');

            // }

            // Attach to click event
            // $(document).on('click', '#BackBtn', function() {
            //     let storedEuiptId = sessionStorage.getItem('tempEquipId');
            //     console.log('back', storedEuiptId);
            //     loadEquiptData(storedEuiptId);
            // });


        });
    </script>
@endpush
