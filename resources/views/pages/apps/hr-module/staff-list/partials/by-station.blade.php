<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#byStation_all" data-bs-toggle="tab"
           class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active"
           tabindex="-1"> All
            <span class="underline"></span>
        </a>
    </li>

    @foreach ($airports as $id => $iata_code)
        <li class="nav-item-inner ms-1" role="presentation">
            <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative filter-airport"
               role="tab" aria-selected="false" data-id="{{ $id }}">
                {{ $iata_code }}
                <span class="underline"></span>
            </a>
        </li>
    @endforeach


</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="byStation_all" role="tabpanel"
         aria-labelledby="flightsTab-tab">
         <div class="row">
             <div class="col mt-1">
                <div class="d-flex justify-content-end exportBtns pe-0">
                    @can('Staff Export')
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                    @endCan
                    @can('Staff Clipboard')
                        <div id="kt_datatable_export_menu"
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to Clipboard</button>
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
                    @endCan
                </div>
            </div>
         </div>
         <div class="data-table table-responsive  ">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="byStationEmployeeTable">
                <thead class="text-center">
                <tr>
                    <th style="line-height:2" class="text-dark px-3">No</th>
                    <th style="line-height:2" class="text-dark px-5">Picture</th>
                    <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">First Name</th>
                    <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Last Name</th>
                    <th style="line-height:2" class="text-dark px-5">Location</th>
                    <th style="line-height:2" class="text-dark px-5">Station</th>
                    <th style="line-height:2" class="text-dark px-5">Company</th>
                    <th style="line-height:2" class="text-dark px-5">Department</th>
                    <th style="line-height:2" class="text-dark px-5">Position</th>
                    <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Staff No</th>
                    <th style="line-height:2" class="text-dark px-5">Email</th>
                    <th style="line-height:2" class="text-dark px-5">DOJ</th>
                    <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Min Hrs</th>
                    <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Max Hrs</th>
                    <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Annual Leave</th>
                    <th style="line-height:2" class="text-dark px-5">Actions</th>
                </tr>

                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

</div>


