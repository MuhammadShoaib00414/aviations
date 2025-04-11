<style>

    .select2-container .select2-selection--single .select2-selection__rendered {
        margin-top: 2px !important;
        padding-left: 3px !important;
    }

    .ms-options-wrap {
        display: flex;
        justify-content: center
    }

    .airline-option span {
        display: inline-block;
    }

    .airline-option span.airline-option-iata {
        width: 20px;
    }

    .airline-option span.airline-option-icao {
        width: 27px;
    }

</style>
<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist" style="border-bottom: none;">
    @can('Airline Detail A/c Type')
        <li class="nav-item-inner cursor-pointer" role="presentation">
            <a role="tab" aria-selected="true" id="subTabActype" href="#tabactype" data-bs-toggle="tab"
               class="nav-link top-button py-0 px-2 fs-6 mt-2 active"
               style="background:#eeeeef;border-radius: 0;margin: 4px;color: black;">
                A/C Type
            </a>
        </li>
    @endCan
    @can('Airline Detail Sub Fleet')
        <li class="nav-item-inner cursor-pointer" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2" id="subTabSubfleet" role="tab" aria-selected="false"
               href="#tabsubfleet" data-bs-toggle="tab"
               style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                Sub Fleet
            </a>
        </li>
    @endCan
    @can('Airline Detail A/c Registration')
        <li class="nav-item-inner cursor-pointer" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2" id="subTabRegistration" role="tab"
               aria-selected="false" href="#tabreg" data-bs-toggle="tab"
               style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                A/C Registration
            </a>
        </li>
    @endCan

</ul>

<div class="tab-content mb-2">
    <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">

        <div class="row mt-2">
            {{-- <div class="col searchCol ">
                        <div class="d-flex align-items-center position-relative">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch"
                                name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                placeholder="Search" fdprocessedid="1ijwd">
                        </div>
                    </div> --}}
            <div class="col mt-1 ">
                <div class="d-flex justify-content-end exportBtns">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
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

        <div class="data-table table-responsive align-middle">
            <table class="table mt-4 align-middle" id="kt_table_handling_aircraft">
                <thead class="text-center">
                <tr>
                    <th rowspan="2" class="px-1 align-middle">Id</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
                </tr>
                <tr>
                    <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">F</th>
                    <th class="px-5 align-middle" nowrap="nowrap">C</th>
                    <th class="px-5 align-middle" nowrap="nowrap">W</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                    <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                    <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">

        <div class="row">
            {{-- <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-filter="search" name="datatables-search"
                                class="form-control form-control-solid w-250px ps-15" placeholder="Search ">
                        </div>
                    </div> --}}
            <div class="col mt-1 m-t-1">
                <div class="d-flex justify-content-end exportBtns">
                    <button type="button" class="btn btn-primary btn-sm w-95px"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
        <div class="data-table table-responsive align-middle">
            <table class="table mt-4 align-middle" id="kt_table_handling_subfleet">
                <thead class="text-center">
                <tr>
                    <th rowspan="2" class="px-1 align-middle">Id</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
                </tr>
                <tr>
                    <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">F</th>
                    <th class="px-5 align-middle" nowrap="nowrap">C</th>
                    <th class="px-5 align-middle" nowrap="nowrap">W</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                    <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                    <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">


        <ul class="nav nav-tabs nav-line-tabs" role="tablist">

            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#tabactype2" data-bs-toggle="tab"
                   class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                   tabindex="-1"> Airline
                    <span class="underline"></span>
                </a>
            </li>


            <li class="nav-item-inner ms-3" role="presentation">
                <a role="tab" aria-selected="false" href="#other_operator_tab" data-bs-toggle="tab"
                   id="other_operator"
                   class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                    Other Operators
                    <span class="underline"></span>
                </a>
            </li>

        </ul>

        <div class="tab-content mb-2">
            <div class="tab-pane fade show active" id="tabactype2" role="tabpanel"
                 aria-labelledby="flightsTab-tab">
                <div class="row">
                    {{-- <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-filter="search" name="datatables-search"
                                    class="form-control form-control-solid w-250px ps-15" placeholder="Search ">
                            </div>
                        </div> --}}
                    <div class="col mt-1 m-t-1">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="submitButton mt-0 submitButton-red me-3" id="bulk-delete-btn">
                                Delete
                            </button>
                            <button type="button" class="submitButton mt-0 submitButton-orange me-4 w-125px"
                                    id="bulk-change-btn">
                                Bulk Change
                            </button>

                            <button type="button" class="btn btn-primary btn-sm w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                <div class="table-responsive">
                    <table class="table mt-4 align-middle tableStandard"
                           id="kt_table_handling_aircraft_registration">
                        <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sel</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Type</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Airline</th>
                            <th colspan="4" class="text-center align-middle px-5 text-nowrap">Configuration
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                Forwarding
                            </th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            <th class="text-center align-middle px-5 text-nowrap">F</th>
                            <th class="text-center align-middle px-5 text-nowrap">C</th>
                            <th class="text-center align-middle px-5 text-nowrap">W</th>
                            <th class="text-center align-middle px-5 text-nowrap">Y</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="other_operator_tab" role="tabpanel" aria-labelledby="other_operator">
                <div class="table-responsive">
                    <table class="table mt-4 align-middle tableStandard"
                           id="kt_table_other_operator">
                        <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">No</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">AC Reg</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MVT</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">HEX Code</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Type</th>
                            <th colspan="3" class="text-center align-middle px-5 text-nowrap">Owner
                                Operator
                            </th>
                            <th colspan="4" class="text-center align-middle px-5 text-nowrap">Configuration
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Flexi Config
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Engine</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Delivered
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">MSN</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Line Number
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">First Flight
                            </th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Status</th>
                            <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Email
                                Forwarding
                            </th>
                            {{-- <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th> --}}
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            <th class="text-center align-middle px-5 text-nowrap">Subfleet</th>
                            <th class="text-center align-middle px-5 text-nowrap">Name</th>
                            <th class="text-center align-middle px-5 text-nowrap">IATA</th>
                            <th class="text-center align-middle px-5 text-nowrap">ICAO</th>
                            <th class="text-center align-middle px-5 text-nowrap">F</th>
                            <th class="text-center align-middle px-5 text-nowrap">C</th>
                            <th class="text-center align-middle px-5 text-nowrap">W</th>
                            <th class="text-center align-middle px-5 text-nowrap">Y</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>


    </div>

</div>

<div class="modal fade" id="addNewaircraftreg" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Aircraft Registration
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form id="aircraftRegForm">
                    <div class="row d-flex">
                        <div class="col-sm-12 col-lg-5">
                            <div class="row">
                                <div class="col-sm-10 d-flex mt-4">
                                    <input type="hidden" id="editAcreg">
                                    <label class=" w-325px">Name</label>
                                    <div class="input-group ">
                                        <input type="text" id="name" name="text" autocomplete="off"
                                               class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">MVT Name</label>
                                    <div class="input-group ">
                                        <input type="text" id="mvt_name" name="text" autocomplete="off"
                                               class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">HEX Code</label>
                                    <div class="input-group ">
                                        <input type="Email" id="hex_code" name="text" autocomplete="off"
                                               class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Owner Operator</label>
                                    <div class="input-group">

                                        <select class="input rounded w-200px" id="owner_operator_id"
                                                data-control="select2" data-placeholder="Select Owner Operator">
                                            <option value=""></option>
                                            @foreach ($other_operators as $airline)
                                                <option value="{{ $airline->id }}"
                                                        data-iata="{{ $airline->iata }}"
                                                        data-icao="{{ $airline->icao }}"
                                                        data-name="{{ $airline->name }}">
                                                    {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Airline</label>
                                    <div class="input-group">
                                        <select class="input rounded w-200px" id="airline_aircraft_id"
                                                data-control="select2" data-placeholder="Select airline">
                                            <option value=""></option>
                                            @foreach ($airlines as $airline)
                                                <option value="{{ $airline->id }}"
                                                        data-iata="{{ $airline->iata }}"
                                                        data-icao="{{ $airline->icao }}"
                                                        data-name="{{ $airline->name }}">
                                                    {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class="w-325px">Type</label>
                                    <div class="input-group">
                                        <select id="aircraft_type" class="input rounded w-200px"
                                                data-control="select2">
                                            <option value="" selected disabled="">Select Type</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Engine</label>
                                    <div class="input-group">
                                        <select type="text" class="input rounded w-200px"
                                                data-control="select2" id="engine_id">
                                            <option value="" selected="" disabled="">Select Engine
                                            </option>
                                            @foreach ($engines as $engine)
                                                <option value="{{ $engine->id }}">{{ $engine->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>

                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Delivery Date</label>
                                    <div class="input-group ">
                                        <input type="text" id="delivery_date" name="text"
                                               autocomplete="off" class="input rounded w-200px datepicker"
                                               value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Description</label>
                                    <div class="input-group ">
                                            <textarea type="text area" id="description" name="text" autocomplete="off"
                                                      class="input rounded w-200px"
                                                      value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Construction Number MSN</label>
                                    <div class="input-group ">
                                        <input type="text" id="msn" name="text" autocomplete="off"
                                               class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Line Number</label>
                                    <div class="input-group">
                                        <input type="text" id="line_number" name="text" autocomplete="off"
                                               class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">First Flight</label>
                                    <div class="input-group">
                                        <input type="text" id="first_flight" name="text"
                                               autocomplete="off" class="input rounded w-200px datepicker"
                                               value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Airline Status</label>
                                    <div class="input-group">
                                        <select id="status_select" data-control="select2" type="text"
                                                class="input rounded w-200px">
                                            <option value="" selected="" disabled="">Select Status
                                            </option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Noise Category</label>
                                    <div class="input-group ">
                                        <input type="text" id="noise_category" name="text"
                                               autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Cargo Compartments
                                    </label>
                                    <div class="input-group ">
                                        <input type="text" id="cargo_compartments" name="text"
                                               autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Total Cargo Volume
                                    </label>
                                    <div class="input-group ">
                                        <input type="text" id="cargo_volume" name="text"
                                               autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Hourly Feul Consumption
                                    </label>
                                    <div class="input-group ">
                                        <input type="text" id="hourly_fuel_consumption" name="text"
                                               autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Email Recipients
                                    </label>
                                    <div class="input-group ">
                                            <textarea type="text area" id="email_recipients" name="text"
                                                      autocomplete="off" class="input rounded w-200px"
                                                      value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class="w-325px">Stop Email Forwarding</label>
                                    <div class="input-group">
                                            <span class="d-flex">
                                                <input type="checkbox" id="stop_emails" name="text"
                                                       class="input rounded w-20px h-20px">
                                            </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-7">
                            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="true" href="#firstclass"
                                       data-bs-toggle="tab"
                                       class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                                        First Class (F)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                       role="tab" aria-selected="false" href="#businessclass"
                                       data-bs-toggle="tab" tabindex="-1">
                                        Business Class (B)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                       role="tab" aria-selected="false" href="#premiumeconomyclass"
                                       data-bs-toggle="tab" tabindex="-1">
                                        Premium Economy Class (W)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-0" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                       role="tab" aria-selected="false" href="#economyclass"
                                       data-bs-toggle="tab" tabindex="-1">
                                        Economy Class (Y)
                                        <span class="underline"></span>
                                    </a>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="firstclass" role="tabpanel"
                                     aria-labelledby="flightsTab-tab">

                                    <div class="row">

                                        <input type="hidden" id="first_class" value="first_class">
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Capactiy</label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_capacity"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row Starts</label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_row_starts"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row End</label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_row_end"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group w-80px">
                                                    <input type="text" name="text" id="f_seat_letters"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" name="text" id="f_seat_letters_2"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" name="text" id="f_seat_letters_3"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Rows
                                            </label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_empty_rows"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Seats
                                            </label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_empty_seats"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Extra Space
                                            </label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f-extra_seat"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Flexi Config
                                            </label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input " id="flexi_config"
                                                       type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Number Of Decks
                                            </label>
                                            <div class="input-group ">
                                                <input type="text" name="text" id="f_number_decks"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                    <span class="d-flex">

                                                        <input type="checkbox" id="f_default_configuration"
                                                               name="text" class="input rounded w-20px h-20px">

                                                    </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade" id="businessclass" role="tabpanel"
                                     aria-labelledby="flightsTab-tab">
                                    <div class="row">
                                        <input type="hidden" id="bussiness_class" value="bussiness_class">
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Capacity</label>
                                            <div class="input-group">
                                                <input type="text" id="b_capacity" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row Starts</label>
                                            <div class="input-group">
                                                <input type="text" id="b_row_starts" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row End</label>
                                            <div class="input-group">
                                                <input type="text" id="b_row_end" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group w-80px">
                                                    <input type="text" id="b_seat_letters_1" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="b_seat_letters_2" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="b_seat_letters_3" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Rows</label>
                                            <div class="input-group">
                                                <input type="text" id="b_empty_rows" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Seats</label>
                                            <div class="input-group">
                                                <input type="text" id="b_empty_seats" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Extra Space</label>
                                            <div class="input-group">
                                                <input type="text" id="b_extra_seat" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Flexi Config</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id="b_flexi_config"
                                                       type="checkbox" role="switch">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Number Of Decks</label>
                                            <div class="input-group">
                                                <input type="text" id="b_number_decks" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <input type="checkbox" id="b_default_configuration"
                                                       name="text" class="input rounded w-20px h-20px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade" id="premiumeconomyclass" role="tabpanel"
                                     aria-labelledby="flightsTab-tab">
                                    <div class="row">
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Capacity</label>
                                            <div class="input-group">
                                                <input type="text" id="p_capacity" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row Starts</label>
                                            <div class="input-group">
                                                <input type="text" id="p_row_starts" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row End</label>
                                            <div class="input-group">
                                                <input type="text" id="p_row_end" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group w-80px">
                                                    <input type="text" id="p_seat_letters_1" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="p_seat_letters_2" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="p_seat_letters_3" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Rows</label>
                                            <div class="input-group">
                                                <input type="text" id="p_empty_rows" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Seats</label>
                                            <div class="input-group">
                                                <input type="text" id="p_empty_seats" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Extra Space</label>
                                            <div class="input-group">
                                                <input type="text" id="p_extra_seat" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Flexi Config</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id="p_flexi_config"
                                                       type="checkbox" role="switch">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Number Of Decks</label>
                                            <div class="input-group">
                                                <input type="text" id="p_number_decks" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <input type="checkbox" id="p_default_configuration"
                                                       name="text" class="input rounded w-20px h-20px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade" id="economyclass" role="tabpanel"
                                     aria-labelledby="flightsTab-tab">
                                    <div class="row">
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Capacity</label>
                                            <div class="input-group">
                                                <input type="text" id="e_capacity" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row Starts</label>
                                            <div class="input-group">
                                                <input type="text" id="e_row_starts" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Row End</label>
                                            <div class="input-group">
                                                <input type="text" id="e_row_end" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group w-80px">
                                                    <input type="text" id="e_seat_letters_1" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="e_seat_letters_2" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                                <div class="input-group w-80px">
                                                    <input type="text" id="e_seat_letters_3" name="text"
                                                           autocomplete="off" class="input rounded h-25px w-40px"
                                                           value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Rows</label>
                                            <div class="input-group">
                                                <input type="text" id="e_empty_rows" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Empty Seats</label>
                                            <div class="input-group">
                                                <input type="text" id="e_empty_seats" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Extra Space</label>
                                            <div class="input-group">
                                                <input type="text" id="e_extra_seat" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-225px">Flexi Config</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id="e_flexi_config"
                                                       type="checkbox" role="switch">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Number Of Decks</label>
                                            <div class="input-group">
                                                <input type="text" id="e_number_decks" name="text"
                                                       autocomplete="off" class="input rounded w-200px"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <input type="checkbox" id="e_default_configuration"
                                                       name="text" class="input rounded w-20px h-20px">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </form>

            </div>
            <div class="modal-footer pt-0">
                <div class="col-sm-8 d-flex mt-4 justify-content-end">
                    <button type="button" onclick="Aircraftreg_save()"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">
                        Save
                        Change<i class="fa-save fa-solid"></i></button>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="quickeditaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Bulk Change
                    </h5>
                    <button type="button" class="close w-30px rounded-circle closebulk deleteBtn"
                            data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <div class="modal-body" id="bulkChanges">
                <form id="bulkchangeForm">
                    <div class="row">
                        <input type="hidden" id="QeditAcreg">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Airline</label>
                            <div class="input-group ms-6">
                                <select class="input rounded h-25px" id="airlineID" data-allow-clear="true"
                                        data-placeholder="Select airline">
                                    <option value=""></option>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Type</label>
                            <div class="input-group ms-6" id="type">
                                <select id="aircraftType" data-control="select2" class="input rounded">
                                    <option value="" selected disabled>Select Type</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Owner Operator</label>
                            <div class="input-group ms-6">

                                <select class="input rounded w-200px" id="owner_operator_ID"
                                        data-control="select2" data-placeholder="Select Owner Operator">
                                    <option value=""></option>
                                    @foreach ($other_operators as $airline)
                                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Body Type</label>
                            <div class="input-group ms-6">
                                <select class="input rounded w-200px" id="body_type"
                                        data-control="select2" data-placeholder="Select Body Type">
                                    <option value=""></option>
                                    <option value="narrow body">Narrow Body</option>
                                    <option value="wide body">Wide Body</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px"><b>Default Configuration</b></label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px" for="fInput">F</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="fInput">
                            </div>
                            <label class="w-150px" for="cInput">C</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="cInput">
                            </div>
                            <label class="w-150px" for="wInput">W</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="wInput">
                            </div>
                            <label class="w-150px" for="yInput">Y</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px" id="yInput">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-125px">Flexi Config
                            </label>
                            <div class="form-check form-switch ms-4">
                                <input class="form-check-input " id="f_flexi_config" type="checkbox"
                                       role="switch" id="flexSwitchCheckDefault">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer pt-0">
                <div class=" d-flex ">
                    <button
                        class="bulk_save  submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // DataTables for Aircraft Type
        function loadAircraftTypes() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft')) {
                $('#kt_table_handling_aircraft').DataTable().destroy();
            }
            var aicraftTable = $('#kt_table_handling_aircraft').DataTable({
                processing: true,
                serverSide: false,
                pageLength: 500,
                fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                ajax: "{{ route('admin.airport-aircraft.index', ['id' => $id]) }}",
                columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    class: 'fw-bold'
                },
                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'airline_name'
                    },
                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },
                    {
                        data: 'sub_fleet'
                    },
                    {
                        "data": "config_a"
                    },
                    {
                        "data": "config_c"
                    },
                    {
                        "data": "config_w"
                    },
                    {
                        "data": "config_y"
                    },
                    {
                        "data": "min_ccm"
                    },
                    {
                        "data": "policy_ccm"
                    },
                    {
                        "data": "min_fcm"
                    },
                    {
                        "data": "policy_fcm"
                    },
                    {
                        "data": "crew"
                    },
                    {
                        "data": "passenger"
                    },
                    {
                        "data": "speed"
                    },
                    {
                        "data": "ceiling"
                    },
                    {
                        "data": "range"
                    },
                    {
                        "data": "mtow"
                    },
                    {
                        "data": "landing_weight"
                    }

                ],
                order: [
                    [1, 'ASC']
                ]
            });
            // $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aicraftTable.search(searchText).draw();
            // });
            aicraftTable.fixedHeader.adjust();
        }

        // DataTables for Subfleet
        function loadAircraftSubfleet() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_subfleet')) {
                $('#kt_table_handling_subfleet').DataTable().destroy();
            }
            var subfleetTable = $('#kt_table_handling_subfleet').DataTable({
                // processing: true,
                // serverSide: true,
                // pageLength: 500,
                processing: true,
                serverSide: false,
                pageLength: 500,
                fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                ajax: "{{ route('admin.airport-subfleet.index', ['id' => $id]) }}",
                columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    class: 'fw-bold'
                },
                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'airline_name'
                    },
                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },
                    {
                        data: 'sub_fleet'
                    },
                    {
                        "data": "config_a"
                    },
                    {
                        "data": "config_c"
                    },
                    {
                        "data": "config_w"
                    },
                    {
                        "data": "config_y"
                    },
                    {
                        "data": "min_ccm"
                    },
                    {
                        "data": "policy_ccm"
                    },
                    {
                        "data": "min_fcm"
                    },
                    {
                        "data": "policy_fcm"
                    },
                    {
                        "data": "crew"
                    },
                    {
                        "data": "passenger"
                    },
                    {
                        "data": "speed"
                    },
                    {
                        "data": "ceiling"
                    },
                    {
                        "data": "range"
                    },
                    {
                        "data": "mtow"
                    },
                    {
                        "data": "landing_weight"
                    }

                ],
                order: [
                    [1, 'ASC']
                ]
            });
            subfleetTable.fixedHeader.adjust();
            /*$('[data-kt-docs-filter="search"]').on('keyup', function () {
                var searchText = $(this).val();
                subfleetTable.search(searchText).draw();
            });*/
        }

        var aircraftRegTable;

        function loadAircraftRegistration() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft_registration')) {
                $('#kt_table_handling_aircraft_registration').DataTable().destroy();
            }
            aircraftRegTable = $('#kt_table_handling_aircraft_registration').DataTable({
                processing: true,
                searching: true,
                serverSide: false,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                scrollX: true,
                dom: 'lfrtip',

                // autoWidth: false,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: "{{ route('admin.airport-aircraft_registration.index', ['id' => $id]) }}",
                columns: [
                    {
                        "data": null,
                        "orderable": false,
                        "searchable": false,
                        "class": "text-center",
                        "render": function (data, type, row) {
                            return '<input type="checkbox" class="row-select" data-id="' + row.id +
                                '">';
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        class: 'fw-bold'
                    },

                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: "mvt_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "hex_code",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: "type_subfleet",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },

                    {
                        data: "airline_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },

                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },
                    {
                        data: "config_a",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_c",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_w",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_y",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "flexi_config",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Yes</span>';
                            } else {
                                return '<span class="badge badge-light-danger">No</span>';
                            }
                        }
                    },
                    {
                        data: "engine_name",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "delivery_date",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "msn",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "line_number",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "first_flight",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "airframe_status",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Active</span>';
                            } else {
                                return '<span class="badge badge-light-danger">Inactive</span>';
                            }
                        }
                    },
                    {
                        data: "stop_emails",
                        "render": function (data, type, row) {
                            if (data === null || data === 0) {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                    '</svg>';
                            } else {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                    '</svg>';
                            }
                        }
                    },
                    {
                        "data": null,
                        "class": "text-nowrap px-5",
                        "orderable": false,
                        "searchable": false,
                        "render": function (data, type, row) {
                            var editBtnId = 'editBtn_' + row.id;
                            var deleteBtnId = 'deleteBtn_' + row.id;

                            var action = '';

                            var canEdit = @json(auth()->user()->can('Aircraft Registration Edit'));
                            var canDelete = @json(auth()->user()->can('Aircraft Registration Delete'));
                            var showFlight = @json(auth()->user()->can('Show Flight View'));
                            var view = @json(auth()->user()->can('Aircraft Registration View'));

                            if (showFlight) {
                                action += '<a href="/admin/aircraft_registration/show-flight/' + row
                                        .id +
                                    '" class="blueBtn rounded-start">Show Flight</a>';
                            }

                            if (canEdit) {
                                action += '<button id="' + editBtnId +
                                    '" class="editBtn w-50px" onclick="editAircraftreg(' + row.id +
                                    ')">Edit</button>';
                            }

                            if (view) {
                                action +=
                                    '<button type="button" class="greenBtn w-50px">View</button>';
                            }

                            if (canDelete) {
                                action += '<button type="button" id="' + deleteBtnId +
                                    '" class="deleteBtn aircraftDelBtn rounded-end" data-id="' + row.id +
                                    '">Remove</button>';
                            }

                            return action;

                        }
                    }

                    // { data: 'actions' },
                ],
                // order: [[1, 'ASC']]
            });

            // $('[data-kt-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aircraftRegTable.search(searchText).draw();
            // });
            // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
            aircraftRegTable.fixedHeader.adjust();
        }

        function loadOtherOperators() {
            if ($.fn.DataTable.isDataTable('#kt_table_other_operator')) {
                $('#kt_table_other_operator').DataTable().destroy();
            }
            var aircraftRegTable = $('#kt_table_other_operator').DataTable({
                processing: true,
                searching: true,
                serverSide: false,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                scrollX: true,
                dom: 'lfrtip',

                // autoWidth: false,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: "{{ route('admin.airport-aircraft_operator.index', ['id' => $id]) }}",
                columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    class: 'fw-bold'
                },

                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: "mvt_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "hex_code",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: "type_subfleet",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "owner_operator_name",
                        "class": "text-nowrap px-5 align-middle",
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },
                    {
                        "data": "owner_operator_iata",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },
                    {
                        "data": "owner_operator_icao",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },

                    {
                        data: "config_a",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_c",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_w",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_y",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "flexi_config",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Yes</span>';
                            } else {
                                return '<span class="badge badge-light-danger">No</span>';
                            }
                        }
                    },
                    {
                        data: "engine_name",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "delivery_date",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "msn",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "line_number",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "first_flight",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "airframe_status",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Active</span>';
                            } else {
                                return '<span class="badge badge-light-danger">Inactive</span>';
                            }
                        }
                    },
                    {
                        data: "stop_emails",
                        "render": function (data, type, row) {
                            if (data === null || data === 0) {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                    '</svg>';
                            } else {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                    '</svg>';
                            }
                        }
                    },

                    // { data: 'actions' },
                ],
                // order: [[1, 'ASC']]
            });

            // $('[data-kt-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aircraftRegTable.search(searchText).draw();
            // });
            // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
            aircraftRegTable.fixedHeader.adjust();
        }


        $(document).ready(function () {
            $(document).on("click", "#aircraft", function () {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabActype", function () {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabSubfleet", function () {
                loadAircraftSubfleet();
            });

            $(document).on("click", "#subTabRegistration", function () {
                loadAircraftRegistration();
            });

            $(document).on("click", "#other_operator", function () {
                loadOtherOperators();
            });


            // For Delete Aircraft Registration
            $(document).on('click', '.aircraftDelBtn', function () {


                if (confirm('Are you sure you want to delete aircraft registration?')) {
                    var id = $(this).data('id');
                    $.ajax({
                        url: '/airline-aircraft/delete/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE'
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                aircraftRegTable.ajax.reload();
                            } else {
                                $('#flash-message-container').html(response.flasher);

                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error deleting aircraft registration:', error);
                            toastr.error("Failed to delete aircraft registration.");
                        }
                    });
                }
            });
        });


        // For Bulk Delete
        $('#bulk-delete-btn').on('click', function () {
            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            if (selectedIds.length > 0) {
                if (confirm('Are you sure you want to delete the selected records?')) {
                    $.ajax({
                        url: '/aircraft-bulk-delete',
                        type: "GET",
                        data: {
                            ids: selectedIds // Send selected IDs
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#kt_table_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function (xhr) {
                            alert("An error occurred: " + xhr.responseText);
                        }
                    });
                }
            } else {
                alert('No rows selected for deletion.');
            }

        });

        // For Bulk Change
        $('#bulk-change-btn').on('click', function () {
            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            if (selectedIds.length > 0) {
                $('#quickeditaircraft').modal('show'); // Show the modal
                // Optionally prefill or adjust modal contents based on selected IDs
            } else {
                alert('No rows selected for bulk change.');
            }
        });

        // Save bulk changes
        $('.bulk_save').on('click', function () {

            event.preventDefault();

            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            var airlineId = $('#airlineID').val();
            var aircraftType = $('#aircraftType').val();
            var owner_operator_id = $('#owner_operator_ID').val();
            var fInput = $('#fInput').val();
            var cInput = $('#cInput').val();
            var wInput = $('#wInput').val();
            var yInput = $('#yInput').val();
            var flexiConfig = $('#flexi_config').is(':checked') ? 1 : 0;


            $.ajax({
                url: '/aircraf/bulk-change',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    ids: selectedIds,
                    airline_id: airlineId,
                    aircraft_type: aircraftType,
                    owner_operator_id: owner_operator_id,
                    f_input: fInput,
                    c_input: cInput,
                    w_input: wInput,
                    y_input: yInput,
                    flexi_config: flexiConfig
                },
                success: function (response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_aircraft_registration').DataTable().ajax.reload();
                        $('#quickeditaircraft').modal('hide');
                        $('#bulkchangeForm')[0].reset();
                        $('#owner_operator_ID').val(null).trigger('change');
                        $('#airline_id').val(null).trigger('change');
                        $('#aircraft_type').html(
                            '<option value="" selected disabled>Select Type</option>')
                            .trigger('change');
                    } else {
                        alert("Failed to update records.");
                    }
                },
                error: function (xhr) {
                    console.error('Failed to apply bulk changes', xhr);
                }
            });
        });


        // Select Aircratft Type through airline
        $('#airline_aircraft_id').on('change', function () {
            var airlineId = $(this).val();

            if (airlineId) {
                $.ajax({
                    url: '/aircraft/types/' + airlineId,
                    method: 'GET',
                    success: function (data) {
                        var $typeSelect = $('#aircraft_type');
                        var $statusSelect = $('#status_select');

                        $typeSelect.empty();
                        $statusSelect.empty();

                        $typeSelect.append();
                        $.each(data.types, function (index, type) {
                            $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                '</option>');
                        });

                        $statusSelect.append();
                        if (data.airline_status === 'Y') {
                            $statusSelect.append('<option value="Y">Active</option>');
                        } else {
                            $statusSelect.append('<option value="N">Inactive</option>');
                        }
                    },
                    error: function (xhr) {
                        console.error('Failed to fetch aircraft types and airline status', xhr);
                    }
                });
            } else {
                $('#type_select').empty().append('<option selected disabled>Select Type</option>');
                $('#status_select').empty().append('<option selected disabled>Select Status</option>');
            }
        });

        // Select Aircraft Data For Bulk Change
        $('#airlineID').on('change', function () {
            var airlineId = $(this).val();
            if (airlineId) {
                $.ajax({
                    url: '/airline/types/' + airlineId,
                    method: 'GET',
                    success: function (data) {
                        var $typeSelect = $('#aircraftType');
                        $typeSelect.empty(); // Clear previous options

                        $typeSelect.append();

                        $.each(data, function (index, type) {
                            $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                '</option>');
                        });
                    },
                    error: function (xhr) {
                        console.error('Failed to fetch aircraft types', xhr);
                    }
                });
            } else {
                $('#aircraftType').empty().append('<option selected disabled>Select Type</option>');
            }
        });


        // For Edit Aircraft Registration
        function editAircraftreg(id) {
            $.ajax({
                url: '/aircraft_registration/edit/' + id,
                type: 'GET',
                success: function (response) {
                    var aircraftreg = response.aircraftreg;
                    var aircraftClasses = response.aircraftClass;

                    // Populate general aircraft registration fields
                    $('#editAcreg').val(aircraftreg.id);
                    $('#name').val(aircraftreg.name);
                    $('#mvt_name').val(aircraftreg.mvt_name);
                    $('#hex_code').val(aircraftreg.hex_code);
                    $('#aircraft_type').val(aircraftreg.type_select);

                    var selectedValue = aircraftreg.owner_operator_id;
                    if (selectedValue) {
                        $('#owner_operator_id').val(selectedValue).trigger('change');
                    }

                    var airline_value = aircraftreg.airline_id;
                    if (airline_value) {
                        $('#airline_aircraft_id').val(airline_value).trigger('change');
                    }

                    $('#engine_id').val(aircraftreg.engine_id);
                    $('#delivery_date').val(aircraftreg.delivery_date);
                    $('#description').val(aircraftreg.description);
                    $('#msn').val(aircraftreg.msn);
                    $('#line_number').val(aircraftreg.line_number);
                    $('#first_flight').val(aircraftreg.first_flight);
                    $('#status_select').val(aircraftreg.status_select);
                    $('#noise_category').val(aircraftreg.noise_category);
                    $('#cargo_compartments').val(aircraftreg.cargo_compartments);
                    $('#cargo_volume').val(aircraftreg.cargo_volume);
                    $('#hourly_fuel_consumption').val(aircraftreg.hourly_fuel_consumption);
                    $('#email_recipients').val(aircraftreg.email_recipients);
                    $('#stop_emails').val(aircraftreg.stop_emails);

                    // Populate class-specific fields
                    aircraftClasses.forEach(function (aircraftClass) {
                        if (aircraftClass.class_type === 'First Class') {
                            $('#f_capacity').val(aircraftClass.capacity);
                            $('#f_row_starts').val(aircraftClass.row_starts);
                            $('#f_row_end').val(aircraftClass.row_end);

                            var seatLetters = JSON.parse(aircraftClass.seat_letters);
                            $('#f_seat_letters').val(seatLetters[0] || '');
                            $('#f_seat_letters_2').val(seatLetters[1] || '');
                            $('#f_seat_letters_3').val(seatLetters[2] || '');
                            $('#f_empty_rows').val(aircraftClass.empty_rows);
                            $('#f_empty_seats').val(aircraftClass.empty_seats);
                            $('#f-extra_seat').val(aircraftClass.extra_space);
                            $('#flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#f_number_decks').val(aircraftClass.number_decks);
                            $('#f_default_configuration').prop('checked', aircraftClass
                                .set_aircraft_default);
                        }
                        if (aircraftClass.class_type === 'Business Class') {
                            $('#b_capacity').val(aircraftClass.capacity);
                            $('#b_row_starts').val(aircraftClass.row_starts);
                            $('#b_row_end').val(aircraftClass.row_end);

                            // Parse the seat letters from JSON
                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#b_seat_letters_1').val(seatLetters[0] || '');
                            $('#b_seat_letters_2').val(seatLetters[1] || '');
                            $('#b_seat_letters_3').val(seatLetters[2] || '');

                            $('#b_empty_rows').val(aircraftClass.empty_rows);
                            $('#b_empty_seats').val(aircraftClass.empty_seats);
                            $('#b_extra_seat').val(aircraftClass.extra_space);
                            $('#b_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#b_number_decks').val(aircraftClass.number_decks);
                            $('#b_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                        if (aircraftClass.class_type === 'Premium Economy') {
                            $('#p_capacity').val(aircraftClass.capacity);
                            $('#p_row_starts').val(aircraftClass.row_starts);
                            $('#p_row_end').val(aircraftClass.row_end);

                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#p_seat_letters_1').val(seatLetters[0] || '');
                            $('#p_seat_letters_2').val(seatLetters[1] || '');
                            $('#p_seat_letters_3').val(seatLetters[2] || '');

                            $('#p_empty_rows').val(aircraftClass.empty_rows);
                            $('#p_empty_seats').val(aircraftClass.empty_seats);
                            $('#p_extra_seat').val(aircraftClass.extra_space);
                            $('#p_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#p_number_decks').val(aircraftClass.number_decks);
                            $('#p_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                        if (aircraftClass.class_type === 'Economy') {
                            $('#e_capacity').val(aircraftClass.capacity);
                            $('#e_row_starts').val(aircraftClass.row_starts);
                            $('#e_row_end').val(aircraftClass.row_end);

                            // Parse the seat letters from JSON
                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#e_seat_letters_1').val(seatLetters[0] || '');
                            $('#e_seat_letters_2').val(seatLetters[1] || '');
                            $('#e_seat_letters_3').val(seatLetters[2] || '');

                            $('#e_empty_rows').val(aircraftClass.empty_rows);
                            $('#e_empty_seats').val(aircraftClass.empty_seats);
                            $('#e_extra_seat').val(aircraftClass.extra_space);
                            $('#e_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#e_number_decks').val(aircraftClass.number_decks);
                            $('#e_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                    });

                    // Show the modal for editing
                    $('#addNewaircraftreg').modal('show');
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching aircraft registration:', error);
                }
            });
        }

        function Aircraftreg_save() {
            const id = document.getElementById('editAcreg').value;
            const name = document.getElementById('name').value;
            const mvt_name = document.getElementById('mvt_name').value;
            const hex_code = document.getElementById('hex_code').value;
            const owner_operator_id = document.getElementById('owner_operator_id').value;
            const airline_id = document.getElementById('airline_aircraft_id').value;
            const type_select = document.getElementById('aircraft_type').value;
            const engine_id = document.getElementById('engine_id').value;
            const delivery_date = document.getElementById('delivery_date').value;
            const status_select = document.getElementById('status_select').value;
            const description = document.getElementById('description').value;
            const msn = document.getElementById('msn').value;
            const line_number = document.getElementById('line_number').value;
            const first_flight = document.getElementById('first_flight').value;
            const noise_category = document.getElementById('noise_category').value;
            const cargo_compartments = document.getElementById('cargo_compartments').value;
            const cargo_volume = document.getElementById('cargo_volume').value;
            const hourly_fuel_consumption = document.getElementById('hourly_fuel_consumption').value;
            const email_recipients = document.getElementById('email_recipients').value;
            const stop_emails = document.getElementById('stop_emails').checked ? 1 : 0;


            // First class specific fields

            const fcapacity = document.getElementById('f_capacity').value;
            const frowStarts = document.getElementById('f_row_starts').value;
            const frowEnd = document.getElementById('f_row_end').value;
            const fseatLetters = Array.from(document.querySelectorAll('#firstclass input.h-25px')).map(input => input
                .value);
            // const fseatLetters = document.getElementById('f_seat_letters').value;
            const femptyRows = document.getElementById('f_empty_rows').value;
            const femptySeats = document.getElementById('f_empty_seats').value;
            const fextraSpace = document.getElementById('f-extra_seat').value;
            const fflexiConfig = document.getElementById('f_flexi_config').checked; // checkbox, so use checked property
            const fnumberDecks = document.getElementById('f_number_decks').value;
            const fdefaultConfig = document.getElementById('f_default_configuration').checked; // checkbox

            // Business class specific fields
            const bcapacity = document.getElementById('b_capacity').value;
            const browStarts = document.getElementById('b_row_starts').value;
            const browEnd = document.getElementById('b_row_end').value;
            const bseatLetters1 = document.getElementById('b_seat_letters_1').value;
            const bseatLetters2 = document.getElementById('b_seat_letters_2').value;
            const bseatLetters3 = document.getElementById('b_seat_letters_3').value;
            const bemptyRows = document.getElementById('b_empty_rows').value;
            const bemptySeats = document.getElementById('b_empty_seats').value;
            const bextraSpace = document.getElementById('b_extra_seat').value;
            const bflexiConfig = document.getElementById('b_flexi_config').checked;
            const bnumberDecks = document.getElementById('b_number_decks').value;
            const bdefaultConfig = document.getElementById('b_default_configuration').checked;

            // Premium economy class specific fields
            const pcapacity = document.getElementById('p_capacity').value;
            const prowStarts = document.getElementById('p_row_starts').value;
            const prowEnd = document.getElementById('p_row_end').value;
            const pseatLetters1 = document.getElementById('p_seat_letters_1').value;
            const pseatLetters2 = document.getElementById('p_seat_letters_2').value;
            const pseatLetters3 = document.getElementById('p_seat_letters_3').value;
            const pemptyRows = document.getElementById('p_empty_rows').value;
            const pemptySeats = document.getElementById('p_empty_seats').value;
            const pextraSpace = document.getElementById('p_extra_seat').value;
            const pflexiConfig = document.getElementById('p_flexi_config').checked;
            const pnumberDecks = document.getElementById('p_number_decks').value;
            const pdefaultConfig = document.getElementById('p_default_configuration').checked;

            // Economy class specific fields
            const ecapacity = document.getElementById('e_capacity').value;
            const erowStarts = document.getElementById('e_row_starts').value;
            const erowEnd = document.getElementById('e_row_end').value;
            const eseatLetters1 = document.getElementById('e_seat_letters_1').value;
            const eseatLetters2 = document.getElementById('e_seat_letters_2').value;
            const eseatLetters3 = document.getElementById('e_seat_letters_3').value;
            const eemptyRows = document.getElementById('e_empty_rows').value;
            const eemptySeats = document.getElementById('e_empty_seats').value;
            const eextraSpace = document.getElementById('e_extra_seat').value;
            const eflexiConfig = document.getElementById('e_flexi_config').checked;
            const enumberDecks = document.getElementById('e_number_decks').value;
            const edefaultConfig = document.getElementById('e_default_configuration').checked;

            const payload = {
                id: id,
                name: name,
                mvt_name: mvt_name,
                hex_code: hex_code,
                owner_operator_id: owner_operator_id,
                airline_id: airline_id,
                engine_id: engine_id,
                type_select: type_select,
                delivery_date: delivery_date,
                description: description,
                msn: msn,
                status_select: status_select,
                line_number: line_number,
                first_flight: first_flight,
                noise_category: noise_category,
                cargo_compartments: cargo_compartments,
                cargo_volume: cargo_volume,
                hourly_fuel_consumption: hourly_fuel_consumption,
                email_recipients: email_recipients,
                stop_emails: stop_emails,

                // Include First class specific fields
                first_class: first_class,
                fcapacity: fcapacity,
                frowStarts: frowStarts,
                frowEnd: frowEnd,
                fseatLetters: fseatLetters,
                femptyRows: femptyRows,
                femptySeats: femptySeats,
                fextraSpace: fextraSpace,
                fflexiConfig: fflexiConfig,
                fnumberDecks: fnumberDecks,
                fdefaultConfig: fdefaultConfig,
                //
                /// Business class specific fields
                bcapacity: bcapacity,
                browStarts: browStarts,
                browEnd: browEnd,
                bseatLetters: [bseatLetters1, bseatLetters2, bseatLetters3],
                bemptyRows: bemptyRows,
                bemptySeats: bemptySeats,
                bextraSpace: bextraSpace,
                bflexiConfig: bflexiConfig,
                bnumberDecks: bnumberDecks,
                bdefaultConfig: bdefaultConfig,


                // Premium economy class specific fields
                pcapacity: pcapacity,
                prowStarts: prowStarts,
                prowEnd: prowEnd,
                pseatLetters: [pseatLetters1, pseatLetters2, pseatLetters3], // Array of seat letters
                pemptyRows: pemptyRows,
                pemptySeats: pemptySeats,
                pextraSpace: pextraSpace,
                pflexiConfig: pflexiConfig,
                pnumberDecks: pnumberDecks,
                pdefaultConfig: pdefaultConfig,

                // Economy class specific fields
                ecapacity: ecapacity,
                erowStarts: erowStarts,
                erowEnd: erowEnd,
                eseatLetters: [eseatLetters1, eseatLetters2, eseatLetters3], // Array of seat letters
                eemptyRows: eemptyRows,
                eemptySeats: eemptySeats,
                eextraSpace: eextraSpace,
                eflexiConfig: eflexiConfig,
                enumberDecks: enumberDecks,
                edefaultConfig: edefaultConfig


            };

            const method = id ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: '/aircraft_registration/' + (id ? 'update/' + id : 'add'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        $("#aircraftRegForm")[0].reset();
                        $('#airline_aircraft_id').val(null).trigger('change');
                        $('#aircraft_type').html('<option value="" selected disabled>Select Type</option>')
                            .trigger(
                                'change');
                        $('#kt_table_aircraft_registration').DataTable().ajax.reload();
                        $('#addNewaircraftreg').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }

                },
                error: function(xhr, status, error) {

                }
            });
        }


    </script>

    <script>
        $(document).ready(function () {

            $('#airlineID').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatbulkOption,
                templateSelection: formatbulkSelection
            });

            $('#airline_aircraft_id').select2({
                dropdownParent: $('#addNewaircraftreg'),
                dropdownAutoWidth: true,
                templateResult: formatbulkOption,
                templateSelection: formatbulkSelection
            });


            function formatbulkOption(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return $(
                    `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
                );
            }

            // Format the selected option
            function formatbulkSelection(option) {
                if (!option.id) return option.text; // For placeholder
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return `${iata} | ${icao} | ${name}`;
            }


            $('#owner_operator_Id').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatOperatorBulkResult,
                templateSelection: formatOperatorBulkSelection
            });

            $('#owner_operator_ID').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatOperatorBulkResult,
                templateSelection: formatOperatorBulkSelection
            });

            function formatOperatorBulkResult(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return $(`
                    <div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                        <span>${iata}</span>
                        <span>|</span>
                        <span>${icao}</span>
                        <span>|</span>
                        <span>${name}</span>
                    </div>
                `);
            }

            function formatOperatorBulkSelection(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return `${iata} | ${icao} | ${name}`;
            }
        });
    </script>


@endpush
