<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Staff Turnover
    @endsection
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            text-align: end;
            margin-top: 0.15rem;
            padding-right: 8px;
            font-weight: 500;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            text-align: end !important;
            padding-right: 8px !important;
            font-weight: 500 !important;
            color: black
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }
        .dateRow{
            background-color:rgb(1 155 129 / 21%) !important;
        }
        .dateRowRemove{
            background-color: #ff000040 !important
        }
.text-success{
    color: green !important;
}
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff Turnover</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">

        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Airport</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Period</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Period</option>
                <option value="airline1">Period 1</option>
                <option value="airline2">Period 2</option>
                <option value="airline3">Period 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex ">
            <input class=" w-15px h-15px mt-1" type="checkbox">
            <label class="w-85px mt-4 fs-5">Total Only</label>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">From</label>
            <input type="date" class=" input w-115px rounded h-25px" placeholder="">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
            <label class="w-60px">To </label>
            <input type="date" placeholder="" class="input w-115px rounded h-25px" id="input4">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Year</label>

            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">2023</option>
                <option value="flight2">2022</option>
                <option value="flight3">2021</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">Month</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">Jan</option>
                <option value="flight2">Feb</option>
                <option value="flight3">Mar</option>
            </select>
        </div>
        <div class="col-lg-4 col-sm-6 mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="px-4 align-middle">No </th>
                    <th class="px-4 align-middle text-nowrap">First Name </th>
                    <th class="px-4 align-middle text-nowrap">Last Name </th>
                    <th class="px-4 align-middle">Station</th>
                    <th class="px-4 align-middle">Position </th>
                    <th class="px-4 align-middle">DOJ </th>
                    <th class="px-4 align-middle">DOT </th>
                    <th class="px-4 align-middle text-nowrap">Reason Of Termination </th>
                    <th class="px-4 align-middle">Total </th>
                </tr>
            </thead>
            <tbody>
                <tr class="dateRow">
                    <td>
                        Jan, 2018
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +5
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -0
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +5
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-01-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr>
                    <td>2</td>
                    <td>Lila</td>
                    <td>Verelio</td>
                    <td>DUS</td>
                    <td>Operation Manager</td>
                    <td>2018-01-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Omar</td>
                    <td>Ali</td>
                    <td>MUC</td>
                    <td>Passenger Handling-Station Manager</td>
                    <td>2018-01-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-01-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr>
                    <td>5</td>
                    <td>Lila</td>
                    <td>Verelio</td>
                    <td>DUS</td>
                    <td>Operation Manager</td>
                    <td>2018-01-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="dateRow">
                    <td>
                        Feb, 2018
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +1
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -0
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +1
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Dr. Jannat</td>
                    <td>Khan</td>
                    <td>HAM</td>
                    <td>Director Quality Management & Training</td>
                    <td>2018-02-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr class="dateRow">
                    <td>
                        Mar, 2018
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +3
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -0
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +3
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-03-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr>
                    <td>2</td>
                    <td>Lila</td>
                    <td>Verelio</td>
                    <td>DUS</td>
                    <td>Operation Manager</td>
                    <td>2018-03-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Omar</td>
                    <td>Ali</td>
                    <td>MUC</td>
                    <td>Passenger Handling-Station Manager</td>
                    <td>2018-03-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr class="dateRow">
                    <td>
                        Apr, 2018
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +4
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -0
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +4
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-04-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr>
                    <td>2</td>
                    <td>Lila</td>
                    <td>Verelio</td>
                    <td>DUS</td>
                    <td>Operation Manager</td>
                    <td>2018-04-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Omar</td>
                    <td>Ali</td>
                    <td>MUC</td>
                    <td>Passenger Handling-Station Manager</td>
                    <td>2018-04-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-04-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr class="dateRowRemove">
                    <td>
                        May, 2018
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        +0
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -2
                    </td>
                    <td>
                    </td>
                    <td class="fw-bolder fs-6 text-success">
                        -2
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Jane</td>
                    <td>Leo</td>
                    <td>FRA</td>
                    <td>Head of operation</td>
                    <td>2018-05-15</td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
                <tr>
                    <td>2</td>
                    <td>Lila</td>
                    <td>Verelio</td>
                    <td>DUS</td>
                    <td>Operation Manager</td>
                    <td>2018-05-15</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
