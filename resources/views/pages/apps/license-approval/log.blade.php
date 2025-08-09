<x-default-layout>
    @section('title')
        Licenses & Approvals Log
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep w-275px">Licenses & Approvals Log</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col me-4 mt-4  ">
                    <label class="ms-2 mb-0">Employee</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">From </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-2">Status</label>
                    </div>
                    <select class="input  rounded h-25px ">
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-2">License</label>
                    </div>
                    <select class="input  rounded h-25px ">
                    </select>

                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-3">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="nkv37y">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                        fdprocessedid="unnfva">
                        Search <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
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
    <!-- Device Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Employee</th>
                    <th class="text-center align-middle text-nowrap px-5">D.O.B</th>
                    <th class="text-center align-middle text-nowrap px-5">License</th>
                    <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                    <th class="text-center align-middle text-nowrap px-5">Issue Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Expiry Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Type</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Reason</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>2025-03-01</td>
                    <td>Ademi</td>
                    <td>1990-01-15</td>
                    <td>Dangerous Goods 9/I</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded-start w-90px">View</button>
                            <button class="downloadBtn rounded-end w-90px"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
</svg>Download</button>
                        </div>
                    </td>
                    <td>2025-03-01</td>
                    <td>2027-03-01</td>
                    <td>Existing</td>
                    <td>Attached</td>
                    <td></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>2024-12-12</td>
                    <td>Adoun Ahmad</td>
                    <td>1989-06-20</td>
                    <td>AC Search</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded-start w-90px">View</button>
                            <button class="downloadBtn rounded-end w-90px"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
</svg>Download</button>
                        </div>
                    </td>
                    <td>2024-12-12</td>
                    <td>2026-12-12</td>
                    <td>New</td>
                    <td>Attached</td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>2024-09-10</td>
                    <td>Adrian Feistle</td>
                    <td>1992-03-05</td>
                    <td>Dangerous Goods 10/LM</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded-start w-90px">View</button>
                            <button class="downloadBtn rounded-end w-90px"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
</svg>Download</button>
                        </div>
                    </td>
                    <td>2024-09-10</td>
                    <td>2026-09-10</td>
                    <td>Existing</td>
                    <td>Attached</td>
                    <td></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td class="text-danger">2023-11-20</td>
                    <td class="text-danger">Ahmad Alhalawani</td>
                    <td class="text-danger">1991-12-09</td>
                    <td class="text-danger">Access Control</td>
                    <td class="text-danger">
                    </td>
                    <td class="text-danger">2023-11-20</td>
                    <td class="text-danger">2025-11-20</td>
                    <td class="text-danger">New</td>
                    <td class="text-danger">Not Attached</td>
                    <td class="text-danger">User Not Found</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>2024-05-02</td>
                    <td>Ahmad Nazari</td>
                    <td>1987-08-14</td>
                    <td>Checked Baggage</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded-start w-90px">View</button>
                            <button class="downloadBtn rounded-end w-90px"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
</svg>Download</button>
                        </div>
                    </td>
                    <td>2024-05-02</td>
                    <td>2026-05-02</td>
                    <td>New</td>
                    <td>Attached</td>
                    <td></td>
                </tr>

            </tbody>
        </table>
    </div>
</x-default-layout>
