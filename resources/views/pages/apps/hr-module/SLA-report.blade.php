<x-default-layout>
    @section('title')
    SLA Report
    @endsection
    <style>
        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">SLA Report</a></li>
            </ul>
        </div>
    </div>
     <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-2 me-4 mt-4 ">
                        <label class="mb-0 w-60px ms-2">SLA</label>
                        <select class="input rounded h-25px">
                            <option value="select-all" class="airline-option">select all</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end ">
                        <button id="reset" type="button"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                            Search <i class="fa-search fa-solid"> </i>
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
            <div class="d-flex justify-content-end exportBtns pe-5">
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
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Staff</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airport</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="">Ander Romaniaka</td>
                    <td class="">FRA</td>
                    <td class="">AY | FIN | Finnair</td>
                    <td class="">FRA | MUC
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Orge Mathew</td>
                    <td class="">HAM</td>
                    <td class="">BT | BTI |Air Baltic</td>
                    <td class="">FRA | HAM | MUC</td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">Linea Keblucia</td>
                    <td class="">FRA</td>
                    <td class="">XR | CXI | Corendon Airlines</td>
                    <td class="">FRA</td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">Carmelio Foller</td>
                    <td class="">MUC</td>
                    <td class="">U2 | EZY | EasyJet</td>
                    <td class="">FRA | HAM | MUC | STR</td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>