<x-default-layout>

    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    <style>

    </style>
    @section('title')
        Edit Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <div class="row">
        <div class="col-xl-12">

            @include('pages.apps.hr-module.staff-list.profile.employee-header')
            <div class="card p-5 pt-0">

                <div class="row  align-items-center mt-4">
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px text-end pe-1">Period</label>
                        <div class="input-group">
                            <select type="text" class="input rounded w-125px h-25px">
                                <option selected="" disabled="">Select Period</option>
                                <option value="1">Period 1</option>
                                <option value="2">Period 2</option>
                                <option value="3">Period 3</option>
                                <option value="4">Period 4</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px text-end pe-1">From</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                   class="input rounded w-125px h-25px" value="">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px text-end pe-1">To</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                   class="input rounded w-125px h-25px" value="">
                        </div>
                    </div>

                    <div class="col-lg-1 col-sm-6 ps-3">
                        <button class="submitButton">Submit</button>
                    </div>
                </div>

                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="true" href="#roster" data-bs-toggle="tab"
                           class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                            Roster
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" aria-selected="false" href="#office" data-bs-toggle="tab"
                           tabindex="-1">
                            Office Duties
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" aria-selected="false" href="#total" data-bs-toggle="tab"
                           tabindex="-1">
                            Total
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" aria-selected="false" href="#daily" data-bs-toggle="tab"
                           tabindex="-1">
                            Daily
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" aria-selected="false" href="#monthly" data-bs-toggle="tab"
                           tabindex="-1">
                            Monthly
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" aria-selected="false" href="#yearly" data-bs-toggle="tab"
                           tabindex="-1">
                            Yearly
                        </a>
                    </li>
                </ul>
                <div class="tab-content ">
                    <div class="tab-pane fade show active " id="roster" role="tabpanel"
                         aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                           name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                           placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns pe-9">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                         class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                         data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="pdf">Export as PDF</a>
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
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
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
                        <div class="data-table table-responsive align-middle">
                            <table id="rosterTable"
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                <tr>
                                    <th class="px-5" nowrap="nowrap">Flight Number</th>
                                    <th class="px-5" nowrap="nowrap">Sector</th>
                                    <th class="px-5" nowrap="nowrap">Service Type</th>
                                    <th class="px-5" nowrap="nowrap">Date Time</th>
                                    <th class="px-5" nowrap="nowrap">Service</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Duration</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Duration</th>
                                    <th class="px-5" nowrap="nowrap">RMKS</th>
                                    <th class="px-5" nowrap="nowrap">Signature</th>
                                    <th class="px-5" nowrap="nowrap">Date</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($rosterEmployees as $rosEmployee)
                                    @php
                                        $rosterService = $rosEmployee->rosterService;
                                        $flight = $rosterService->flight;
                                        $slaService= $rosterService->slaService;


                                        if($flight){
                                             $departureAirport = \App\Models\HRM\Airport::where('id', $flight->departure_airport_id)->first();
                                              $arrivalAirport = \App\Models\HRM\Airport::where('id', $flight->arrival_airport_id)->first();
                                              $departureAirport = $departureAirport->iata_code;
                                              $arrivalAirport = $arrivalAirport->iata_code;
                                        }else{
                                            $departureAirport = '';
                                            $arrivalAirport = '';
                                        }

                                        // Planned Duration
                                        $pln_duration = \Carbon\Carbon::parse($rosEmployee->time_in)->diffInMinutes($rosEmployee->time_out);

                                        // Actual Duration
                                       $act_duration = $rosEmployee->actual_time_in ? \Carbon\Carbon::parse($rosEmployee->actual_time_in)->diffInMinutes($rosEmployee->actual_time_out) : '-';



                                    @endphp
                                    <tr>
                                        <td class="text-nowrap">
                                           {{ $flight->flight_info ?? 'N/A' }}
                                        </td>
                                        <td class="text-nowrap">
                                            {{ $departureAirport }} - {{ $arrivalAirport }}
                                        </td>
                                        <td class="text-nowrap">
                                            @if($slaService)
                                                @if($slaService->turnaround_service == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 ">
                                                        Turnaround
                                                    </div>
                                                @elseif($slaService->departure_service == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 ">
                                                        Departure
                                                    </div>
                                                @elseif($slaService->arrival_service == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 ">
                                                        Arrival
                                                    </div>
                                                @endif
                                            @else
                                                <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 ">
                                                    N/A
                                                </div>
                                            @endif
                                        </td>

                                        <td class="text-nowrap">
                                            @if($slaService)
                                                @if($slaService->turnaround_service == 1)
                                                   {{ $flight->std}}
                                                 @elseif($slaService->departure_service == 1)
                                                    {{ $flight->scheduled_departure_time}}
                                                 @elseif ($slaService->arrival_service == 1)
                                                    {{ $flight->scheduled_arrival_time}}
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="text-nowrap">{{ $slaService->abbr ?? 'N/A' }} </td>
                                        <td class="text-nowrap"> {{ $rosEmployee->time_in ? date('d-M-Y h:i', strtotime($rosEmployee->time_in)) : '-' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->actual_time_in ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_in)) : '-' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->time_out ? date('d-M-Y h:i', strtotime($rosEmployee->time_out)) : '-' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->actual_time_out ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_out)) : '-' }}</td>
                                        <td class="text-nowrap">{{ $pln_duration ?? '-' }}</td>
                                        <td class="text-nowrap">{{ $act_duration ?? '-' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->remark ?? '' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->signature ?? '' }}</td>
                                        <td class="text-nowrap">{{ $rosEmployee->created_at ?? '' }}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade " id="office" role="tabpanel"
                         aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                           name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                           placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns pe-9">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                         class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                         data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="pdf">Export as PDF</a>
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
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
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
                        <div class="data-table table-responsive align-middle">
                            <table id="officeDutiesTable"
                                   class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5">Duty</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">Service</th>
                                    <th class="px-5">Shift</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Star Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Release Date Time</th>
                                    <th class="px-5" nowrap="nowrap">PLN - Duration</th>
                                    <th class="px-5" nowrap="nowrap">ACT - Duration</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5">Signature</th>
                                    <th class="px-5">Date</th>


                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade " id="total" role="tabpanel"
                         aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                           name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                           placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns pe-9">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                         class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                         data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                               data-kt-export="pdf">Export as PDF</a>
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
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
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
                        <div class="data-table table-responsive align-middle">
                            <table id="totalDutiesTable"
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                <tr>
                                    <th colspan="">Total Office Duties</th>
                                    <th colspan="">Total Planned Hours</th>
                                    <th colspan="">Total Actual Hours</th>
                                    <th colspan="">Total Total Hours</th>
                                    <th colspan="">Normal Hours</th>
                                    <th colspan="">Night Shift (NS)</th>
                                    <th colspan="">Weekend (WE)</th>
                                    <th colspan="">Public Holiday (PH)</th>



                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade " id="daily" role="tabpanel"
                         aria-labelledby="flightsTab-tab">
                        Daily
                    </div>
                    <div class="tab-pane fade " id="monthly" role="tabpanel"
                         aria-labelledby="flightsTab-tab">
                        Monthly
                    </div>
                    <div class="tab-pane fade " id="yearly" role="tabpanel"
                         aria-labelledby="flightsTab-tab">

                        Yearly
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-default-layout>
<script type="text/javascript">
    $(document).ready(function () {

        $('#rosterTable').DataTable({
            processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            fixedHeader: true,
            scrollX: true,   // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 3,
            },
        });


        $('a[href="#office"]').on('shown.bs.tab', function () {

            if (!$.fn.DataTable.isDataTable('#officeDutiesTable')) {
                $('#officeDutiesTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 3
                    },
                    ajax: {
                        url: '/get-profile-office-duties', // URL to fetch office duties data
                        type: 'GET',

                        error: function (xhr, status, error) {
                            console.error('Error fetching office duties data:', error);
                        }
                    },
                    columns: [
                        { data: 'no', class: 'w-1 text-center' },
                        { data: 'duty', class: 'text-nowrap' },
                        { data: 'airline', class: 'text-nowrap' },
                        { data: 'service', class: 'text-nowrap' },
                        { data: 'shift', class: 'text-nowrap' },
                        { data: 'pln_start_time', class: 'text-nowrap' },
                        { data: 'act_start_time', class: 'text-nowrap' },
                        { data: 'pln_release_time', class: 'text-nowrap' },
                        { data: 'act_release_time', class: 'text-nowrap' },
                        { data: 'pln_duration', class: 'text-nowrap' },
                        { data: 'act_duration', class: 'text-nowrap' },
                        { data: 'remarks', class: 'text-nowrap' },
                        { data: 'signature', class: 'text-nowrap' },
                        { data: 'date', class: 'text-nowrap' }
                    ]
                });
            } else{
                $('#officeDutiesTable').DataTable().ajax.reload();
            }
        });



        $('a[href="#total"]').on('shown.bs.tab', function () {

            if (!$.fn.DataTable.isDataTable('#totalDutiesTable')) {
                $('#totalDutiesTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: false,
                    ajax: {
                        url: '/get-total-roster-hours',
                        type: 'GET',

                        error: function (xhr, status, error) {
                            console.error('Error fetching total duties data:', error);
                        }
                    },
                    columns: [
                        { data: 'total_office_duties', class: 'text-center' },
                        { data: 'total_planned_hours', class: 'text-center' },
                        { data: 'total_actual_hours', class: 'text-center' },
                        { data: 'total_hours', class: 'text-center' },
                        { data: 'normal_hours', class: 'text-center' },
                        { data: 'night_shift', class: 'text-center' },
                        { data: 'weekend', class: 'text-center' },
                        { data: 'public_holiday', class: 'text-center' }
                    ]
                });
            }else{
                $('#totalDutiesTable').DataTable().ajax.reload();
            }
        });


    });




</script>


