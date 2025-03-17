<ul class="nav nav-tabs nav-line-tabs mt-2 ps-6" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a class="active nav-link subNav rounded-0 p-1 cursor-pointer fs-6 mt-2 text-dark border-0 position-relative" role="tab"
            aria-selected="true" href="{{ url('/hr/leave-management') }}">
            All
            <span class="underline"></span>
        </a>
    </li>
    <ul class="nav">
        @foreach ($airports as $id => $iata_code)
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 cursor-pointer fs-6 mt-2 text-dark border-0 position-relative filter-airport"
                    role="tab" aria-selected="true" data-id="{{ $id }}">
                    {{ $iata_code }}
                    <span class="underline"></span>
                </a>
            </li>
        @endforeach
    </ul>
</ul>


<div class="tab-content">
    <div class="tab-pane fade show active " id="all" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="col-sm-12 col-lg-12 mt-1 ">
            <div class="d-flex justify-content-end exportBtns mt-1">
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="data-table table-responsive">
            <table class="table table-bordered border-dark mt-0 align-middle" id="entitlementTable">
                <thead class="text-center">
                    <tr>
                        <th class="align-middle px-5" nowrap="nowrap">No</th>
                        <th class="align-middle px-5" nowrap="nowrap">Picture</th>
                        <th class="align-middle px-5" nowrap="nowrap">First Name</th>
                        <th class="align-middle px-5" nowrap="nowrap">Last Name</th>
                        <th class="align-middle px-5" nowrap="nowrap">Station</th>
                        <th class="align-middle px-5" nowrap="nowrap">Department</th>
                        <th class="align-middle px-5" nowrap="nowrap">Position</th>
                        <th class="align-middle px-5" nowrap="nowrap">Work Type</th>
                        <th class="align-middle px-5" nowrap="nowrap">Entitlement (days)</th>
                        <th class="align-middle px-5" nowrap="nowrap">Leave Type</th>
                        <th class="align-middle px-5" nowrap="nowrap">Used (days)</th>
                        <th class="align-middle px-5" nowrap="nowrap">Pending (days)</th>
                        <th class="align-middle px-5" nowrap="nowrap">Balance (days)</th>

                    </tr>
                </thead>
                <tbody>



                </tbody>

            </table>
        </div>
    </div>

</div>
