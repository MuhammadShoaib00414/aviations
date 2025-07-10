<style>
    #OtpReportTable_wrapper .dataTables_length {
        padding-right: 1rem !important;
    }
</style>
<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns pe-4">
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
<p id="errorMessage" class="text-danger"></p>
<div class="data-table table-responsive  " id="tableContainer">
    <table class="table  dataTable mt-4 tableStandard" id="OtpReportTable">
        <thead>
        <tr>
            <th class="px-4 align-middle text-nowrap">No</th>
            <th class="px-4 align-middle">Airline</th>
            <th class="px-4 align-middle">Date</th>
            <th class="px-4 align-middle text-nowrap">Flight Number</th>
            <th class="px-4 align-middle">Note</th>
            <th class="px-4 align-middle">From</th>
            <th class="px-4 align-middle">To</th>
            <th class="px-4 align-middle">AC</th>
            <th class="px-4 align-middle text-nowrap">AC Type</th>
            <th class="px-4 align-middle">STD</th>
            <th class="px-4 align-middle">PTD</th>
            <th class="px-4 align-middle">ETD</th>
            <th class="px-4 align-middle">ATD</th>
            <th class="px-4 align-middle">ABN</th>
            <th class="px-4 align-middle">DL</th>
            <th class="px-4 align-middle">TIME</th>
            <th class="px-4 align-middle">STA</th>
            <th class="px-4 align-middle">PTA</th>
            <th class="px-4 align-middle">ETA</th>
            <th class="px-4 align-middle">ATA</th>
            <th class="px-4 align-middle">TDN</th> 
        </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>


