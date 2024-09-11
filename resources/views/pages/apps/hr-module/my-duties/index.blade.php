<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        My Duties
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#" class="w-200px">My Duties</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-4" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" href="#RosterDuties" class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active" tabindex="-1">
                Roster Duties
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#OfficeDuties" data-bs-toggle="tab" class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                Office Duties
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="RosterDuties">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative ">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="services-search-input" class="input rounded py-2 w-250px ps-15"
                            placeholder="Search">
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
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mt-1 tableStandard" id="">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5 align-middle text-center w-1">No.</th>
                            <th class="px-5" scope="col">Details</th>
                            <th class="px-5" scope="col" nowrap="nowrap">Service</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date Time</th>
                            <th class="px-5" scope="col">RMKS</th>
                            <th class="px-5" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>EY-126 (MUC-AUH)<br>
                                <div class="d-flex">
                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                        DEPARTURE</div> 06 Sep 24 10:00
                                </div>
                            </td>
                            <td>TRC</td>
                            <td>2024-09-06 08:15</td>
                            <td>2024-09-06 08:15</td>
                            <td>2024-09-06 10:45</td>
                            <td>2024-09-06 10:45</td>
                            <td></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded" data-bs-toggle="modal" data-bs-target="#inputTime">Input Actuals</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                            <div class="modal-header darkbluebg text-white px-2 py-2">
                                <h5 class="modal-title fs-6 text-white fw-bold">
                                    <div class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 " style="background-color:#099123">
                                        TRC</div>
                                        EY-126 (MUC-AUH)
                                </h5>
                                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body py-2">
                                <div class="row mt-3">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Start Time</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row w-100 mt-2">
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Planned</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                            <div class="col-1">
                                                <button class="border-0 bg-transparent px-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Actual</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Release Time</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row w-100 mt-2">
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Planned</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                            <div class="col-1">
                                                <button class="border-0 bg-transparent px-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                  </svg>
                                                </button>
                                            </div>
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Actual</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-sm-12 d-flex">
                                        <label class="w-65px">RMKS</label>
                                        <div class="input-group">
                                            <input required="" type="text" name="iata" autocomplete="off" class="input rounded w-375px ms-3" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pt-0">
                                <button type="submit" class="submitButton w-100px">Save Changes</button>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="OfficeDuties">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative ">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="services-search-input" class="input rounded py-2 w-250px ps-15"
                            placeholder="Search">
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
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mt-1 tableStandard" id="">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5 align-middle text-center w-1">No.</th>
                            <th class="px-5" scope="col">Staff</th>
                            <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                            <th class="px-5" scope="col" nowrap="nowrap">Condition</th>
                            <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                            <th class="px-5" scope="col" nowrap="nowrap">Note</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date Time</th>
                            <th class="px-5" scope="col">RMKS</th>
                            <th class="px-5" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Jane Moris
                            </td>
                            <td>FRA</td>
                            <td> </td>
                            <td>Aer Lingus</td>
                            <td> </td>
                            <td>2024-09-06 08:15</td>
                            <td>2024-09-06 08:15</td>
                            <td>2024-09-06 10:45</td>
                            <td>2024-09-06 10:45</td>
                            <td></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded" data-bs-toggle="modal" data-bs-target="#OfficeInputTime">Input Actuals</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="OfficeInputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                            <div class="modal-header darkbluebg text-white px-2 py-1">
                                <h5 class="modal-title fs-6 text-white fw-bold">
                      Condition Name
                                </h5>
                                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body py-2">
                                <div class="row mt-3">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Start Time</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row w-100 mt-2">
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Planned</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                            <div class="col-1">
                                                <button class="border-0 bg-transparent px-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Actual</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Release Time</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="row w-100 mt-2">
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Planned</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                            <div class="col-1">
                                                <button class="border-0 bg-transparent px-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                  </svg>
                                                </button>
                                            </div>
                                            <div class="col d-flex pe-0">
                                                <label class="w-65px">Actual</label>
                                                <div class="input-group w-125px">
                                                    <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-sm-12 d-flex">
                                        <label class="w-65px">RMKS</label>
                                        <div class="input-group">
                                            <input required="" type="text" name="iata" autocomplete="off" class="input rounded w-375px ms-3" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pt-0">
                                <button type="submit" class="submitButton w-100px">Save Changes</button>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-default-layout>
