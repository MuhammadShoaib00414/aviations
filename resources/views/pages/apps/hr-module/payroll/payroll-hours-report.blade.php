<x-default-layout>
    @section('title')
    Payroll Hours Report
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
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#" class="w-200px">Payroll Hours Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">2023</option>
                            <option value="flight2">2022</option>
                            <option value="flight3">2021</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Month</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1 me-2">
                    <button type="submit" class="submitButton mx-0 submitButton-red">
                        Reset
                    </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton mx-0">
                        Generate
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2 mb-4">
        <div class="col ms-0 searchCol ps-lg-10">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns pe-lg-8">
                <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
            <thead class="text-center">
                <tr>
                    <th nowrap="nowrap" class="px-5">Staff No</th>
                    <th class="px-5" nowrap="nowrap">First Name</th>
                    <th nowrap="nowrap" class="px-5">Last Name</th>
                    <th class="px-5" nowrap="nowrap">Base</th>
                    <th nowrap="nowrap" class="px-5">Cost Centter</th>
                    <th class="px-5" nowrap="nowrap">Company</th>
                    <th class="px-5" nowrap="nowrap">Works Type</th>
                    <th class="px-5" nowrap="nowrap">Total Hours</th>
                    <th nowrap="nowrap" class="px-5">Night Shift (NS)</th>
                    <th class="px-5" nowrap="nowrap">Weekend (WE)</th>
                    <th class="px-5" nowrap="nowrap">Public Holiday (PH)</th>




                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>1</td>
                    <td><a href="#">Donald</a></td>
                    <td>Liam</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">125.83</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">331</td>



                </tr>
                <tr>
                    <td>2</td>
                    <td><a href="#">Adaora</a></td>
                    <td>Lens</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">73</td>
                    <td>593</td>
                    <td>442
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
                <tr>
                    <td>3</td>
                    <td><a href="#">Ali</a></td>
                    <td>Khan</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">40</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
                <tr>
                    <td>4</td>
                    <td><a href="#">Linda</a></td>
                    <td>John</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">T</td>
                    <td class="text-nowrap">99</td>
                    <td>593</td>
                    <td>432
                    </td>

                    <td class="text-nowrap">31</td>

                </tr>
                <tr>
                    <td>5</td>
                    <td><a href="#">Jackie</a></td>
                    <td>Chan</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">22</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">231</td>


                </tr>
                <tr>
                    <td>6</td>
                    <td><a href="#">Jennifer</a></td>
                    <td>Jack</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">T</td>
                    <td class="text-nowrap">42</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">23</td>


                </tr>
                <tr>
                    <td>7</td>
                    <td><a href="#">Peter</a></td>
                    <td>Krause</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">92</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
            </tbody>
        </table>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
