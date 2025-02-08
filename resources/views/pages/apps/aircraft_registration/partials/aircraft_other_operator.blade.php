

<div class="row mt-2">

    <div class="row mt-2 pe-0">


        <div class="col-lg-8 col-sm-6 mt-1 m-t-1 pe-0">
            <div class="d-flex justify-content-end exportBtns">

                <button type="button" class="submitButton mt-0 submitButton-red me-3" id="bulk-delete-btn">
                    Delete
                </button>
                <button type="button" class="btn btn-primary btn-sm w-95px"
                        data-kt-menu-trigger="click"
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
</div>
<div class="data-table table-responsive  ">
    <div class="scroll-buttons">
        <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollLeft">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollRight">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
           id="kt_table_other_operator">
        <thead class="text-center">
        <tr>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sel</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">AC Reg</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MVT</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">HEX Code</th>
            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Type</th>
            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Owner Operator</th>
            <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Configuration</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Delivered</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MSN</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Line Number</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">First Flight</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Status</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Email Forwarding</th>
            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>


        </tr>
        <tr>
            <th nowrap="nowrap" class="px-5">IATA</th>
            <th nowrap="nowrap" class="px-5">ICAO</th>
            <th nowrap="nowrap" class="px-5">Subfleet</th>
            <th nowrap="nowrap" class="px-5">Name</th>
            <th nowrap="nowrap" class="px-5">IATA</th>
            <th nowrap="nowrap" class="px-5">ICAO</th>
            <th nowrap="nowrap" class="px-5">F</th>
            <th nowrap="nowrap" class="px-5">C</th>
            <th nowrap="nowrap" class="px-5">W</th>
            <th nowrap="nowrap" class="px-5">Y</th>
        </tr>
        </thead>

    </table>
</div>
