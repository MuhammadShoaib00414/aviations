<div class="row">
    <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-9">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#addNewAsset"
            id="addAssetBtn">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Assets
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
