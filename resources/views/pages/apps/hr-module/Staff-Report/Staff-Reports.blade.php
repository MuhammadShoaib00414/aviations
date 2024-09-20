<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
        Staff Report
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
                <li><a href="#">Staff Report</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#Roster-&-Hours-Reports" data-bs-toggle="tab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active">
                Roster & Hours Reports
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#Expiry-Reports" data-bs-toggle="tab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
               id="airline_info" tabindex="-1">
                Expiry Report
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#Expiry-Summary-Report" data-bs-toggle="tab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
               id="airline_service" tabindex="-1">
                Expiry Summary Report
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="Roster-&-Hours-Reports" role="tabpanel"
             aria-labelledby="flightsTab-tab">
            <form id="rosterHoursReport">
                 <div class="row mt-4">
                <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
                    <label class="w-60px">Airline</label>
                    <select class="input w-115px rounded h-25px" id="airline_id">
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}">
                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                    <label class="w-60px">Airport</label>
                    <select class="input w-115px rounded h-25px" id="airport_id">
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">
                                 {{ $airport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                    <label class="w-60px">SLA</label>
                    <select class="input w-115px rounded h-25px" id="sla_service_id">
                        @foreach($sla_services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->abbr }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex">
                    <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
                    <label class="w-100px mt-4 fs-5">Report Type</label>
                    <select class="input w-115px rounded h-25px">
                        <option value="" disabled="" selected="">Select Sector</option>
                        <option value="airline1">Sector 1</option>
                        <option value="airline2">Sector 2</option>
                        <option value="airline3">Sector 3</option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex">
                    <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
                    <label class="w-115px mt-4 fs-5 ms-n2">Flight Number</label>
                    <select class="input w-115px rounded h-25px ms-n3">
                        <option value="" disabled="" selected="">Select Flight </option>
                        <option value="airline1">Flight Number 1</option>
                        <option value="airline2">Flight Number 2</option>
                        <option value="airline3">Flight Number 3</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
                    <label class="w-150px">Export & Allocation Report</label>
                    <input type="checkbox" class="input h-15px w-15px mt-2">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
                    <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
                    <label class="w-45px mt-4 fs-5">From</label>
                    <input class="datepicker  input w-115px rounded h-25px">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
                    <label class="w-60px">To </label>
                    <input class="datepicker input w-115px rounded h-25px" id="input4">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                    <label class="w-60px">Year</label>

                    <select class="input w-115px rounded h-25px">
                        <option value="flight1">2023</option>
                        <option value="flight2">2022</option>
                        <option value="flight3">2021</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                    <label class="w-60px">Month</label>

                    <select class="input w-115px rounded h-25px">
                        <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                    </select>
                </div>

                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex ">
                    <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
                    <label class="w-45px  mt-4 fs-5">Period</label>
                    <select class="input w-115px rounded h-25px">
                        <option>Yearly</option>
                        <option>Monthly</option>
                        <option>Daily</option>
                    </select>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
                    <button type="submit" class="submitButton">
                        Submit
                    </button>
                </div>
            </div>
            </form>

            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#Hours-Report" data-bs-toggle="tab"
                       class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
                        Hours Report
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#Export-Roster" data-bs-toggle="tab"
                       tabindex="-1">
                        Export Roster
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#Staff-Allocation-Report" data-bs-toggle="tab"
                       tabindex="-1">
                        Staff Allocation Report
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#By-Staff" data-bs-toggle="tab" tabindex="-1">
                        By Staff
                        <span class="underline"></span>
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#Office-Duties" data-bs-toggle="tab"
                       tabindex="-1">
                        Office Duties
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#By-Airline" data-bs-toggle="tab"
                       tabindex="-1">
                        By Airline
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#By-Flight" data-bs-toggle="tab" tabindex="-1">
                        By Flight
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#By-Flight-Date" data-bs-toggle="tab"
                       tabindex="-1">
                        By Flight Date
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="Hours-Report" role="tabpanel"
                     aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table dataTable tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Airline</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Flight Number</th>
                                <th class="px-5 align-middle" rowspan="2">Sector</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Service Type</th>
                                <th class="px-5 align-middle" rowspan="2">Type</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Date Time</th>
                                <th class="px-5 align-middle" rowspan="2">Type</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Date Time</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff Number</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">First Name</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Last Name</th>
                                <th class="px-5 align-middle" rowspan="2">Postion</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Base</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Service</th>
                                <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Start Date Time</th>
                                <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Release Date Time</th>
                            </tr>
                            <tr>
                                <th>PLN</th>
                                <th>ACT</th>
                                <th>PLN</th>
                                <th>ACT</th>
                            </tr>
                            </thead>
                            <tbody id="hoursReportTable">



                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="Export-Roster" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive  ">
                        <table id="staffExportRosterTable" class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Flight Number (Sector)</th>
                                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">STD</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">STA</th>
                                @foreach($services as $service)
                                    <th class="px-5" colspan="3">{{ $service->abbr }}</th>
                                @endforeach

                            </tr>
                            <tr>
                                @foreach($services as $service)
                                    <th nowrap="nowrap" class="px-5">Staff</th>
                                    <th nowrap="nowrap" class="px-5">Start - PLN</th>
                                    <th class="px-5" nowrap="nowrap">End - PLN</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody id="exportRostter">

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="Staff-Allocation-Report" role="tabpanel"
                     aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle"
                               id="staffAllocationTable">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5">Flight Number (Sector)</th>
                                <th class="px-5" nowrap="nowrap">STD</th>
                                <th nowrap="nowrap" class="px-5">STA</th>

                                 @foreach($services as $service)
                                    <th class="px-5" nowrap="nowrap">{{$service->abbr}}</th>
                                 @endforeach
                            </tr>
                            </thead>
                            <tbody id="allocation_report" >

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="By-Staff" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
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
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">No</th>
                                <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Staff No</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">First Name</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Last Name</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Postion</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Cost Crnter</th>
                                <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Company</th>
                                <th class="px-5 align-middle" rowspan="3">Base</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">P/F</th>
                                <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Office Duties</th>
                                <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Roster Hours</th>
                                <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Office Breaks</th>
                                <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Total Hours</th>
                            </tr>
                            <tr>
                                <th nowrap="nowrap" class="px-5" colspan="2">
                                Planned Hours
                                </th>
                                <th nowrap="nowrap" class="px-5" colspan="2">
                                    Actual Hours
                                </th>
                                <th nowrap="nowrap" class="px-5" colspan="2">
                                Planned Hours
                                </th>
                                <th nowrap="nowrap" class="px-5" colspan="2">
                                    Actual Hours
                                </th>

                            </tr>
                            <tr>
                                <th nowrap="nowrap" class="px-5">
                                    With Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    Without Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    With Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    Without Overlap
                                </th>

                                <th nowrap="nowrap" class="px-5">
                                    With Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    Without Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    With Overlap
                                </th>
                                <th nowrap="nowrap" class="px-5">
                                    Without Overlap
                                </th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td>1</td>
                                <td>1010</td>
                                <td>Donald</td>
                                <td>Liam</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="text-nowrap">1010</td>
                                <td>Adaora</td>
                                <td>Lens</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            <tr>
                                <td>3</td>
                                <td class="text-nowrap">1010</td>
                                <td>Ali</td>
                                <td>Khan</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            <tr>
                                <td>4</td>
                                <td class="text-nowrap">1010</td>
                                <td>Linda</td>
                                <td>John</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>

                            </tr>
                            <tr>
                                <td>5</td>
                                <td class="text-nowrap">1010</td>
                                <td>Jackie</td>
                                <td>Chan</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            <tr>
                                <td>6</td>
                                <td class="text-nowrap">1010</td>
                                <td>Jennifer</td>
                                <td>Jack</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            <tr>
                                <td>7</td>
                                <td class="text-nowrap">1010</td>
                                <td>Peter</td>
                                <td>Krause</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td>F</td>
                                <td>29:35
                                </td>

                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">31:05</td>
                                <td class="text-nowrap">31:05</td>

                                <td class="text-nowrap">00:00</td>
                                <td class="text-nowrap">00:00</td>


                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="Office-Duties" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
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
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff No</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">First Name</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Last Name</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Postion</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Cost Crnter</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Company</th>
                                <th class="px-5 align-middle" rowspan="2">Base</th>
                                <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Duty</th>
                                <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Planned</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">PLN-Duration</th>
                                <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Actual</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">ACT-Duration</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">RMKS</th>
                                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Created At</th>
                            </tr>
                            <tr>
                                <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                <th class="px-5 align-middle" nowrap="nowrap">To</th>
                                <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                <th class="px-5 align-middle" nowrap="nowrap">To</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td>1</td>
                                <td>1010</td>
                                <td>Donald</td>
                                <td>Liam</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>

                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="text-nowrap">1010</td>
                                <td>Adaora</td>
                                <td>Lens</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>


                            </tr>
                            <tr>
                                <td>3</td>
                                <td class="text-nowrap">1010</td>
                                <td>Ali</td>
                                <td>Khan</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>


                            </tr>
                            <tr>
                                <td>4</td>
                                <td class="text-nowrap">1010</td>
                                <td>Linda</td>
                                <td>John</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>

                            </tr>
                            <tr>
                                <td>5</td>
                                <td class="text-nowrap">1010</td>
                                <td>Jackie</td>
                                <td>Chan</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>


                            </tr>
                            <tr>
                                <td>6</td>
                                <td class="text-nowrap">1010</td>
                                <td>Jennifer</td>
                                <td>Jack</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>


                            </tr>
                            <tr>
                                <td>7</td>
                                <td class="text-nowrap">1010</td>
                                <td>Peter</td>
                                <td>Krause</td>
                                <td class="text-nowrap">
                                    Passenger Handling - Turnaround Coordinator
                                </td>
                                <td class="text-nowrap">1010</td>
                                <td class="text-nowrap">Company</td>
                                <td class="text-nowrap">FRA</td>
                                <td class="text-nowrap">OTHER DUTIES</td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">01 Feb 24 90:45
                                </td>
                                <td class="text-nowrap">90:45</td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>
                                <td class="text-nowrap">01 Feb 24 07:41
                                </td>


                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="By-Airline" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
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
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5" nowrap="nowrap">Logo</th>
                                <th nowrap="nowrap" class="px-5">Airline</th>
                                <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                <th nowrap="nowrap" class="px-5">Actual Hours</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-70px"
                                          src="{{ asset('storage/airline_img/bt.png') }}"></td>
                                <td>A</td>
                                <td>744:44</td>
                                <td class="text-nowrap">
                                    692:20
                                </td>



                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-70px"
                                          src="{{ asset('storage/airline_img/xc.png') }}"></td>
                                <td>Corendon Airlines</td>
                                <td>338:45</td>
                                <td class="text-nowrap">
                                    313:30
                                </td>



                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-70px"
                                          src="{{ asset('storage/airline_img/bt.png') }}"></td>
                                <td>A</td>
                                <td>61:48</td>
                                <td class="text-nowrap">
                                    93:20
                                </td>


                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-70px"
                                          src="{{ asset('storage/airline_img/xc.png') }}"></td>
                                <td>Corendon Airlines</td>
                                <td>58:20</td>
                                <td class="text-nowrap">
                                    100:30
                                </td>


                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="By-Flight" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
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
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5" nowrap="nowrap">Flight</th>
                                <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                <th nowrap="nowrap" class="px-5">Actual Hours</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td>1</td>
                                <td>A3-831 (FRA-ATH)</td>
                                <td>103:20</td>
                                <td class="text-nowrap">
                                    88:55
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>A3-831 (FRA-ATH)</td>
                                <td>744:44</td>
                                <td class="text-nowrap">
                                    692:20
                                </td>



                            </tr>
                            <tr>
                                <td>3</td>
                                <td>EC-831 (FRA-ATH)</td>
                                <td>338:45</td>
                                <td class="text-nowrap">
                                    313:30
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>A3-831 (FRA-ATH)</td>
                                <td>138:50</td>
                                <td class="text-nowrap">
                                    87:30
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>A3-831 (FRA-ATH)</td>
                                <td>61:48</td>
                                <td class="text-nowrap">
                                    93:20
                                </td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>EC-831 (FRA-ATH)</td>
                                <td>58:20</td>
                                <td class="text-nowrap">
                                    100:30
                                </td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>A3-831 (FRA-ATH)</td>
                                <td>991:80</td>
                                <td class="text-nowrap">
                                    62:39
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="By-Flight-Date" role="tabpanel"
                     aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                         data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Apply</button>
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
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5" nowrap="nowrap">Flight Number</th>
                                <th class="px-5" nowrap="nowrap">SVC Type</th>
                                <th nowrap="nowrap" class="px-5">STA</th>
                                <th nowrap="nowrap" class="px-5">STD</th>
                                <th class="px-5" nowrap="nowrap">ATA</th>
                                <th class="px-5" nowrap="nowrap">ATD</th>
                                <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                <th nowrap="nowrap" class="px-5">Actual Hours</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td>1</td>
                                <td>EI-651 (FRA-DUB)</td>
                                <td>Departure</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td>103:20</td>
                                <td class="text-nowrap">88:55</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>EI-657 (FRA-DUB)</td>
                                <td>Arrival</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td>744:44</td>
                                <td class="text-nowrap">692:20</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>EI-651 (FRA-DUB)</td>
                                <td>Departure</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td>338:45</td>
                                <td class="text-nowrap">
                                    313:30
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>EI-651 (FRA-DUB)</td>
                                <td>Turnaround</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td>138:50</td>
                                <td class="text-nowrap">
                                    87:30
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>EI-657 (FRA-DUB)</td>
                                <td>Arrival</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td>61:48</td>
                                <td class="text-nowrap">
                                    93:20
                                </td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>EI-651 (FRA-DUB)</td>
                                <td>Departure</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td>58:20</td>
                                <td class="text-nowrap">
                                    100:30
                                </td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>EI-657 (FRA-DUB)</td>
                                <td>Arrival</td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td class="text-nowrap">01 Feb 24 90:45</td>
                                <td class="text-nowrap"></td>
                                <td>991:80</td>
                                <td class="text-nowrap">
                                    62:39
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="Expiry-Reports" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-4">
                <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
                    <label class="w-60px">Airport</label>
                    <select class="input w-115px rounded h-25px">
                        <option value="airline1">EDDF | FRA</option>
                        <option value="airline2">EDDH | HAM</option>
                        <option value="airline3">EDDL | DUS</option>
                    </select>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
                    <button type="submit" class="submitButton">
                        Submit
                    </button>
                </div>
            </div>

            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#dailyReminder" data-bs-toggle="tab"
                       class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
                        Daily Reminder
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#7daysReminder" data-bs-toggle="tab"
                       tabindex="-1">
                        7 Days Reminder
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#14daysReminder" data-bs-toggle="tab"
                       tabindex="-1">
                        14 Days Reminder
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#30daysReminder" data-bs-toggle="tab" tabindex="-1">
                        30 Days Reminder
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#60daysReminder" data-bs-toggle="tab"
                       tabindex="-1">
                        60 Days Reminder
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                       role="tab" aria-selected="false" href="#90daysReminder" data-bs-toggle="tab"
                       tabindex="-1">
                        90 Days Reminder
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="dailyReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 7Hrs</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 1Hr</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 18Hrs</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 20Hrs</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="7daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 1 Days</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 3 Days</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 5 Days</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 7 Days</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="14daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 10 Days</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 13 Days</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="30daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 14 Days</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 23 Days</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 25 Days</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 27 Days</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="60daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 34 Days</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 43 Days</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 55 Days</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 57 Days</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="90daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th nowrap="nowrap" class="px-5 w-1">No</th>
                                <th class="px-5 w-50px" nowrap="nowrap">Picture</th>
                                <th nowrap="nowrap" class="px-5">First Name</th>
                                <th nowrap="nowrap" class="px-5">Last Name</th>
                                <th nowrap="nowrap" class="px-5">User Status</th>
                                <th nowrap="nowrap" class="px-5">Station</th>
                                <th nowrap="nowrap" class="px-5">License</th>
                                <th nowrap="nowrap" class="px-5">Expiry Date</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>2</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 77 Days</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 68 Days</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 81 Days</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td> <img class="ops-airline-logo w-35px"
                                          src="{{ asset('storage/uploads/avatar/avatar.png') }}"></td>
                                <td>Janglio Jane Yiu</td>
                                <td>Morito Despa Leo</td>
                                <td></td>
                                <td>FRA</td>
                                <td>AIRCRAFT TURNAROUND COORDINATOR</td>
                                <td>21 Nov 24</td>
                                <td>Expires in 89 Days</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="Expiry-Summary-Report" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.hr-module.Staff-Report.expiry_summary_reports')
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
<script>
    $(document).ready(function () {
        // Roster Hours Report
        $('#rosterHoursReport').submit(function(event) {
            event.preventDefault(); // Prevent the form from submitting the default way
            $airline_id = $('#airline_id').val();
            $airport_id = $('#airport_id').val();
            $sla_service_id = $('#sla_service_id').val();

            // Collect form data
            var formData = {
                airline_id: $airline_id,
                airport_id: $airport_id,
                sla_service_id: $sla_service_id,

            };

            // Send an Ajax request
            $.ajax({
                url: '/get-roster-hours-report', // Backend URL
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token for security
                },
                success: function(response) {
                    // Parse the response
                    var data = response.data;

                    // Clear the existing table rows
                    $('#hoursReportTable').empty();

                    // Append rows to the table with the response data
                    data.forEach(function(row, index) {
                        $('#hoursReportTable').append(`
                         <tr>
                            <td>${index + 1}</td>
                            <td><a href="#"><img src="${row.airline_logo}" class="w-80px"></a></td>
                            <td>${row.flight_number}</td>
                            <td>${row.sector}</td>
                            <td>
                                <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2">
                                    ${row.service_type}
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <div class="label-warning-ActStaff text-light text-center rounded w-30px fs-8 me-2">
                                    ${row.std_type}
                                </div>
                            </td>
                            <td class="text-nowrap">${row.std_date_time}</td>
                            <td class="text-nowrap">
                                <div class="label-warning-ActStaff text-light text-center rounded w-30px fs-8 me-2">
                                    ${row.atd_type}
                                </div>
                            </td>
                            <td>${row.atd_date_time}</td>
                            <td>${row.staff_number}</td>
                            <td class="text-nowrap">${row.first_name}</td>
                            <td class="text-nowrap">${row.last_name}</td>
                            <td class="text-nowrap">${row.position}</td>
                            <td class="text-nowrap">${row.base}</td>
                            <td class="text-nowrap">
                                <div class="label-warning-slaStaff text-light text-center rounded w-30px fs-8 me-2">
                                    ${row.service}
                                </div>
                            </td>
                            <td class="text-nowrap">${row.start_date_time}</td>
                            <td class="text-nowrap">${row.actual_start_date_time}</td>
                            <td class="text-nowrap">${row.release_date_time}</td>
                            <td class="text-nowrap">${row.actual_release_date_time}</td>
                        </tr>
                    `);
                 });
                },
                error: function(xhr, status, error) {
                    console.error("An error occurred: " + error);
                }
            });
        });

        // Export Roster Report
        $('a[href="#Export-Roster"]').on('shown.bs.tab', function () {
            // Check if DataTable is already initialized
            if (!$.fn.DataTable.isDataTable('#staffExportRosterTable')) {
                // Initialize DataTable if it hasn't been initialized already
                $('#staffExportRosterTable').DataTable({
                    serverSide: true,
                    pageLength: 500,
                    searching: true,
                    ordering: true,
                    ajax: {
                        url: '/export-roster-report',
                        type: 'GET',
                        dataType: 'json',
                        dataSrc: '', // Assuming the response is an array
                        error: function (xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                    },
                    columns: [
                        { data: 'flight_number', defaultContent: '' },
                        { data: 'sector', defaultContent: '' },
                        { data: 'std', defaultContent: '' },
                        { data: 'sta', defaultContent: '' },
                            @foreach($services as $service)
                        { data: 'services[{{ $loop->index }}].staff', orderable: false, defaultContent: '' },
                        { data: 'services[{{ $loop->index }}].time_in', orderable: false, defaultContent: '' },
                        { data: 'services[{{ $loop->index }}].time_out', orderable: false, defaultContent: '' },
                        @endforeach
                    ],
                    drawCallback: function(settings) {
                        renderExportTable(settings.json); // Use DataTable's JSON data
                    }
                });
            } else {
                // If already initialized, just reload the data
                $('#staffExportRosterTable').DataTable().ajax.reload();
            }
        });

        function renderExportTable(data) {
            const tbody = $('#staffExportRosterTable tbody');
            tbody.empty(); // Clear any existing rows

            data.forEach(function (row) {
                // Generate service columns
                const servicesColumns = row.services.map(service => `
            <td class="text-nowrap">${service.staff}</td>
            <td class="text-nowrap">${service.time_in}</td>
            <td class="text-nowrap">${service.time_out}</td>
        `).join('');

                // Create table row
                let tableRow = `
            <tr>
                <td rowspan="2">${row.flight_number} (${row.sector})</td>
                <td rowspan="2" class="text-nowrap"><a href="#">${row.std}</a></td>
                <td rowspan="2" class="text-nowrap"><a href="#">${row.sta}</a></td>
                ${servicesColumns}
            </tr>
            <tr></tr>
        `;

                // Append row to the table body
                tbody.append(tableRow);
            });
        }




        // Staff Allocation Report
        $('a[href="#Staff-Allocation-Report"]').on('shown.bs.tab', function () {
            // Check if DataTable is already initialized
            if (!$.fn.DataTable.isDataTable('#staffAllocationTable')) {

                $('#staffAllocationTable').DataTable({
                    serverSide: true,
                    pageLength: 500,
                    searching: true,
                    ordering: true,

                    "ajax": {
                        url: '/staff-allocation-report',
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            renderTable(data);
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                    }
                });
            } else {
                // If already initialized, just reload the data
                $('#staffAllocationTable').DataTable().ajax.reload();
            }
        });

        function renderTable(data) {
            const tbody = $('#staffAllocationTable tbody');
            tbody.empty(); // Clear any existing rows

            data.forEach(function (row) {
                const servicesColumns = row.services.map(service => `<td class="text-nowrap">${service}</td>`).join('');

                let tableRow = `
                <tr>
                    <td rowspan="3">${row.flight_number} (${row.sector})</td>
                    <td rowspan="3" class="text-nowrap"><a href="#">${row.std}</a></td>
                    <td rowspan="3" class="text-nowrap"><a href="#">${row.sta}</a></td>
                    ${servicesColumns}
                </tr>
                <tr>

                </tr>

                <tr>

                </tr>`;

                tbody.append(tableRow);
            });
        }

    });
</script>
