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
       // For Bulk Delete



   </script>

@endpush
