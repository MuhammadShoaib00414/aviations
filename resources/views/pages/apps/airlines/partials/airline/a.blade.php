<div class="modal fade" id="serviceSettingModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="serviceSettingForm">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        SLA Configuration
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-toggle="modal"
                            data-bs-target="#editservicesSla">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2 ps-10">
                    @csrf
                    <input type="hidden" name="airline_sla_service_id" id="airline_sla_service_id">
                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                       id="ac_type" value="A/C Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100" for="ac_type">A/C
                                    Type</label>
                            </div>
                        </div>
                    </div>

                    {{-- Aircraft Type--}}
                    <div class="row ps-5 mb-2" data-air-parent-id="parent-0">

                        <input type="hidden" name="parent_id[]" value="parent-0">

                        <div class="col-lg-2 mt-3">
                            <div class="input-group">
                                <select name="aircraft_type_id[0][]" multiple id="aircraft_type_id"
                                        class="select2 input rounded aircraft_type_id">
                                    <option value="select-all">Select All</option>
                                    @if (isset($aircraft_types) && count($aircraft_types) > 0)
                                        @foreach ($aircraft_types as $aircraft_type)
                                            <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <label class="user-label aircraft_type">A/C Type</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="aircraft_staff_req[]" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="aircraft_staff_minimum[]" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-115px">Report Time</label>
                                <input type="number" min="0" name="aircraft_report_time[]" id=""
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center aircraft-report-container">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                           name="aircraft_report_type[]" id="aircraft_report_type_a" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="aircraft_report_type_a">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 aircraft_report_type_radio">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="aircraft_report_type[]" id="aircraft_report_type_b" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="aircraft_report_type_b">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-115px">Release Time</label>
                                <input type="number" min="0" name="aircraft_release_time[]" id=""
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center aircraft-release-container">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                           name="aircraft_release_type[]" id="aircraft_release_type_a" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="aircraft_release_type_a">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                           name="aircraft_release_type[]" id="aircraft_release_type_b" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="aircraft_release_type_b">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button type="button"
                                        class="button  px-2  border-0 bg-transparent addMoreAircraftTypeBtn"
                                        fdprocessedid="n74smr">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeAircraftTypeBtn"
                                        fdprocessedid="dkuuqn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                                <button class="submitButton my-0 text-nowrap addMoreAircrafChildBtn"
                                        aria-expanded="false" type="button">Config</button>
                            </div>
                        </div>
                    </div>
                    {{-- Child Data --}}
                    {{--                    <div id="aircraftOwnChildContainerData"></div>--}}

                    <div class="aircraftChildContainer" data-air-parent-id="parent-0"></div>

                    {{--End Child Data--}}

                    {{--Child Row--}}
                    <div id="aircraftChildContainer"></div>
                    {{--Child Data--}}

                    {{--Body Type --}}
                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                       id="body_type" value="Body Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100" for="body_type">Body
                                    Type</label>
                            </div>
                        </div>
                    </div>

                    {{--Wide Body--}}
                    <div class="row ps-5">
                        <div class="col-lg-2 mt-3">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                       id="wide_body" value="Wide Body">
                                <span class="fs-7 ms-2 bg-transparent text-dark" for="wide_body">Wide Body</span>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="wb_staff_require" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="wb_staff_minimum" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-115px">Report Time</label>
                                <input type="number" min="0" name="wb_report_time" id=""
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="wd_report_type" id="wd_report_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="wd_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="wd_report_type" id="wd_report_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="wd_report_type_a">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-115px">Release Time</label>
                                <input type="number" min="0" name="wd_release_time" id="wd_release_time"
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="wd_release_type" id="wd_release_time_a" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="wd_release_time_a">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="wd_release_type" id="wd_release_time_b" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="wd_release_time_b">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button class="submitButton my-0 text-nowrap w-60px addMoreWideBodyBtn" aria-expanded="false"
                                        type="button">Config
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="wideBodyChildContainer"></div>

                    {{--End Wide Body--}}



                    {{-- Narrow Body--}}
                    <div class="row mt-3 ps-5">
                        <div class="col-lg-2 col-sm-6 mt-3">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                       id="narrow_body" value="Narrow Body">
                                <span class="fs-7 ms-2 bg-transparent text-dark" for="narrow_body">Narrow
                                    Body</span>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="nb_staff_require" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="nb_staff_minimum" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-115px">Report Time</label>
                                <input type="number" min="0" name="nb_report_time" id="nb_report_time"
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="nb_report_type" id="nb_report_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="nb_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="nb_report_type" id="nd_report_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="nd_report_type_a">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-115px">Release Time</label>
                                <input type="number" min="0" name="nb_release_time" id="nb_release_time"
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="nb_release_type" id="nb_release_time_b" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="nb_release_time_b">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                           name="nb_release_type" id="nb_release_time_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="nb_release_time_a">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button class="submitButton my-0 text-nowrap w-60px addMoreNarrowBodyBtn"
                                        type="button">Config</button>
                            </div>
                        </div>
                    </div>

                    <div id="narrowBodyChildContainer"></div>

                    {{-- End Body Type --}}


                    {{-- Booked Load --}}
                    <div class="row mt-5">
                        <div class="col-3 px-0 mt-2">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                       id="booked_load" value="Booked Load">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100"
                                       for="booked_load">Booked
                                    Load</label>
                            </div>
                        </div>
                    </div>
                    <div class="row ps-5 mb-2" data-parent-id="parent_0">
                        {{-- Set Id --}}
                        <input type="hidden" name="parent_ids[]" value="parent_0">

                        <div class="col-lg-2 col-sm-6 mt-3">
                            <div class="input-group">
                                <input type="number" name="passengers[]" autocomplete="off"
                                       class="input rounded" value="" min="0">
                                <label class="user-label">No of Booked Passengers</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_req[]" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_minimum[]" autocomplete="off"
                                       class="input rounded h-25px" value="">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-115px">Report Time</label>
                                <input type="number" min="0" name="book_report_time[]" id=""
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-report-container">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                           name="book_report_type[]" id="book_report_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="book_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                           name="book_report_type[]" id="book_report_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="book_report_type_a">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-115px">Release Time</label>
                                <input type="number" min="0" name="book_release_time[]" id="book_release_time"
                                       autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-release-container">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                           name="book_release_type[]" id="book_release_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                           for="book_release_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                           name="book_release_type[]" id="book_release_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                           for="book_release_type_a">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button type="button"
                                        class="button  px-2  border-0 bg-transparent addMoreBookedLoadBtn"
                                        fdprocessedid="n74smr">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoad"
                                        fdprocessedid="dkuuqn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                                <button class="submitButton my-0 text-nowrap addMoreBookedLoadChildBtn" aria-expanded="false"
                                        type="button">Config</button>
                            </div>
                        </div>
                    </div>

                    {{--Booked Load Child--}}
                    {{--                    <div class="bookedLoadChildContainer" data-parent="parent_initial" id="bookedLoadChildContainerData"></div>--}}

                    <div class="bookedLoadChildContainer" data-parent-id="parent_0"></div>



                    <div id="bookedLoadContainer"></div>


                    {{--End Booked Load--}}
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                            class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                            data-bs-toggle="modal" data-bs-target="#editservicesSla"><i
                            class="fa-arrow-left fa-solid"></i>
                        Back</button>
                    <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade " id="editservicesSla" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit Service
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                        aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <!-- start -->
                <div id="serviceContent" class="">
                    <form id="editsla">
                        @csrf
                        <div class="row mt-4 align-items-center">
                            <div class="col-2 no-left-padding ">
                                <div class="input-group">
                                    <input class="input rounded" type="hidden" name="id" id="serviceId"
                                           autocomplete="off" value="" required="">
                                    <input type="text" autocomplete="off" name="abbr" id="abbr"
                                           class="input rounded" value="" required="">
                                    <label class="user-label">Abbrivation*</label>
                                </div>
                            </div>
                            <div class="col-4 no-left-padding ">
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="name" name="name"
                                           class="input rounded" value="" required="">
                                    <label class="user-label">Name*</label>
                                </div>
                            </div>
                            <div class="col ">
                                <div class="d-flex align-items-center">
                                    <label class="text-danger ps-2">Include all Station</label>
                                    <div class="form-check form-check-inline h-20px ps-1 mx-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                               name="include_all_stations" id="include_all_stations" value="1">
                                        <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                               for="include_all_stations">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ps-1 mt-1 me-0">

                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                               name="include_all_stations" id="include_all_stations" value="0">
                                        <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                               for="include_all_stations">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 d-flex justify-content-end pe-1">
                                <button
                                    class="submitButton me-0 h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1"
                                    type="button" id="btnservice_airport">Save Changes<i
                                        class="fa-save fa-solid"></i></button>
                            </div>
                        </div>
                        <div class="row border-bottom border-dark mt-3">

                        </div>

                        {{--Arrival Service Content--}}
                        <div class="row arrivalServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding ">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Arrival Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                   name="arrival_service" id="arrival_service_yes" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="arrival_service_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                                   name="arrival_service" id="arrival_service_no" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="arrival_service_no">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-info serviceSetting arrival"
                                                type="button">Setting</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="arr_staff_req" autocomplete="off"
                                                   class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input type="number" id="arr_report_time" name="arr_report_time"
                                                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>

                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="arr_report_type"
                                                       id="arr_report_time_check_b" value="Before Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="arr_report_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="arr_report_type"
                                                       id="arr_report_time_check_a" value="After Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="arr_report_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="arr_staff_min" autocomplete="off"
                                                   class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input type="number" id="arr_release_time" name="arr_release_time"
                                                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="arr_release_type"
                                                       id="arr_release_time_check_b" value="Before Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="arr_release_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="arr_release_type"
                                                       id="arr_release_time_check_a" value="After Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="arr_release_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="arivalAddBtn" type="button" class="button  px-2  border-0 bg-transparent"
                                                    aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button type="button" id="arivalMinusBtn" class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{--Child Row--}}
                                <div id="arrivalChildContainer"></div>
                                {{--Child Data--}}
                            </div>
                        </div>

                        {{-- Departure Service Content--}}
                        <div class="row departureServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Departure Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                   name="departure_service" id="departure_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="departure_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                                   name="departure_service" id="departure_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="departure_service_n">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-info serviceSetting departure"
                                                type="button">Setting</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_req" autocomplete="off"
                                                   class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input name="dep_report_time" id="dep_report_time" type="text"
                                                   name="text" autocomplete="off"
                                                   class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="dep_report_type"
                                                       id="dep_report_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="dep_report_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="dep_report_type"
                                                       id="dep_report_time_check_a" value="After Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="dep_report_time_check_a">After Departure</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_min" autocomplete="off"
                                                   class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input name="dep_release_time" type="text" name="text"
                                                   id="dep_release_time" autocomplete="off"
                                                   class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="dep_release_type"
                                                       id="dep_release_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="dep_release_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="dep_release_type"
                                                       id="dep_release_time_check_a" value="After Departure">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="dep_release_time_check_a">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="depAddBtn" type="button" class="button  px-2  border-0 bg-transparent"
                                                    aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button id="depMinusBtn" type="button" class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Child  Data--}}
                                <div id="depChildContainer"></div>

                            </div>
                        </div>

                        {{-- Turnaround Service Content--}}
                        <div class="row turnaroundServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Turnaround Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                   name="turnaround_service" id="turnaround_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="turnaround_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                   name="turnaround_service" id="turnaround_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                   for="turnaround_service_n">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-info serviceSetting  turnaround"
                                                type="button">Setting</button>
                                    </div>
                                </div>
                                <!-- Turnaround Services Details -->
                                <div class="row">
                                    <div class="col-5 no-left-padding">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_req" autocomplete="off"
                                                   class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input type="number" min="0" name="turn_report_time"
                                                   id="turn_report_time" autocomplete="off"
                                                   class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="turn_report_type"
                                                       id="turn_report_time_check_b" value="Before Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="turn_report_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="turn_report_type"
                                                       id="turn_report_time_check_a" value="After Arrival">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="turn_report_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                        <br>
                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_min" id="turn_staff_min"
                                                   autocomplete="off" class="input rounded w-225px" value="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>
                                        <br>

                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input type="number" min="0" name="turn_release_time"
                                                   id="turn_release_time" autocomplete="off"
                                                   class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                     class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                       type="radio" name="turn_release_type"
                                                       id="turn_release_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="turn_release_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                       type="radio" name="turn_release_type"
                                                       id="turn_release_time_check_a" value="After Departure">
                                                <label class="form-check-label serviceLabel bg-transparent w-100px"
                                                       for="turn_release_time_check_a">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="turnAddBtn" type="button" class="button  px-2  border-0 bg-transparent"
                                                    aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button id="turnMinusBtn" type="button" class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                     class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{--Child Data--}}
                                <div id="turnChildContainer"></div>

                            </div>

                        </div>

                        <div class="row border border-dark rounded mt-3 mb-2 p-3">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <label class="serviceHeading">Effective Time</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5 no-left-padding">
                                    <div class="input-group">
                                        <input type="text" name="text" id="effective_from" autocomplete="off"
                                               class="input rounded datepicker" value="">
                                        <label class="user-label"></label>
                                    </div>
                                    <br>
                                </div>
                                <div class="col-5 no-left-padding">
                                    <div class="">
                                        <input type="text" name="text" id="effective_to" autocomplete="off"
                                               class="input rounded datepicker" value="">
                                        <label class="user-label"></label>
                                    </div>

                                    <br>
                                </div>
                            </div>
                        </div>

                        <!-- end -->
                    </form>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button
                    class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1"
                    type="button" id="btnservice_airport">Save Changes<i class="fa-save fa-solid"></i></button>

            </div>
        </div>
    </div>
</div>



<script>

    $(document).on('click', '.addMoreBookedLoadChildBtn', function () {
        let parentRow = $(this).closest('.row');
        let parentId = parentRow.attr('data-parent-id');
        console.log("Child Parent ID: ", parentId);




        // Count the number of child rows within the parent
        let childCount = parentRow.children('.bookedLoadChildRow').length;



        if (childCount < 3) {
            let newChild = `

                    <input type="hidden" name="book_child_parent_ids[]" value="${parentId}">
                    <div class="row ps-5 bookedLoadChildRow">
                        <div class="col-1 w-45px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px pe-0">
                            <div class="input-group">
                                <input type="number" min="0" name="book_child_staff_required[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                            <div class=" d-flex">
                                <label class="w-115px">Report Time</label>
                                <input type="number" min="0" name="book_child_report_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="book_child_report_type_${parentId}_${childCount}[]" id="book_child_report_type_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_child_report_type_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="book_child_report_type_${parentId}_${childCount}[]" id="book_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-115px">Release Time</label>
                                <input type="number" min="0" name="book_child_release_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_check_b_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_child_release_time_check_b_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_checka_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_child_release_time_checka_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1">
                            <div class=" px-0 d-flex align-items-center h-40px">
                                <button type="button" class="button  px-2  border-0 bg-transparent addMoreBookedLoadChildBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoadChildBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-4">
                    </div>
        `;

            parentRow.append(newChild);
        } else {
            alert("Only 3 child rows can be added.");
        }
    });


    function populateBookedLoadChild(data) {
        let bookedLoadChildContainer = document.querySelector('.bookedLoadChildContainer[data-parent-id="parent_0"]');


        bookedLoadChildContainer.innerHTML = '';

        if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.booked_load)) {
            data.child_rows.booked_load.forEach((entry, index) => {
                let newChild = document.createElement("div");
                newChild.classList.add("row", "mt-3");

                // Hardcoded parentId
                let parentId = "parent_0";

                newChild.innerHTML = `
                <input type="hidden" name="book_child_parent_ids[]" value="${parentId}">
                      <div class="row mt-3">
                    <div class="col-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                        </svg>
                    </div>
                    <div class="col-11 ps-0">
                        <div class="row">
                            <div class="col-5 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="book_child_staff_required[]" autocomplete="off"
                                        class="input rounded w-225px" value="${entry.staff_req || ''}">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-125px">Report Time</label>
                                    <input type="number" id="book_child_report_time" name="book_child_report_time[]"
                                        autocomplete="off" value="${entry.report_time || ''}"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="book_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="book_child_report_typeaa_${index}" value="Before Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px"
                                            for="book_child_report_typeaa_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="book_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="book_child_report_typeaaw_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px"
                                            for="book_child_report_typeaaw_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5 no-left-padding">
                                <div class="d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="book_child_release_time"
                                        name="book_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px" value="${entry.release_time || ''}">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="book_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                            id="book_child_release_typeas_${index}" value="Before Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px"
                                            for="book_child_release_typeas_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="book_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                            id="book_child_release_typeass_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px"
                                            for="book_child_release_typeass_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                bookedLoadChildContainer.appendChild(newChild);
            });
        }
    }


</script>


{{-- Arrival Setting --}}
<div class="optionss mt-2 align-items-center aircraft-report-container arrival-settings service-settings"  >
    <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
        <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
               name="aircraft_report_type[]" id="aircraft_report_type_a" value="Before Arrival">
        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
               for="aircraft_report_type_a">Before Arrival</label>
    </div>
    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 aircraft_report_type_radio">
        <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
               name="aircraft_report_type[]" id="aircraft_report_type_b" value="After Arrival">
        <label class="form-check-label bg-transparent serviceLabel w-75px"
               for="aircraft_report_type_b">After Arrival</label>
    </div>
</div>

{{-- Departure Setting--}}
<div class="optionss mt-2 d-flex align-items-center aircraft-report-container departure-settings service-settings"  >
    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
               type="radio" name="aircraft_report_type[]"
               id="aircraft_report_type" value="Before Departure">
        <label
            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
            for="aircraft_report_type">Before Departure</label>
    </div>
    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
               type="radio" name="aircraft_report_type[]"
               id="aircraft_report_type" value="After Departure">
        <label class="form-check-label serviceLabel bg-transparent w-100px"
               for="aircraft_report_type">After Departure</label>
    </div>
</div>


{{-- Turnaround Setting--}}
<div class="optionss mt-2 d-flex align-items-center aircraft-report-container turnaround-settings service-settings" >
    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
               type="radio" name="aircraft_report_type[]"
               id="aircraft_report_type" value="Before Arrival">
        <label class="form-check-label serviceLabel bg-transparent w-100px"
               for="aircraft_report_type">Before Arrival</label>
    </div>
    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
               type="radio" name="aircraft_report_type[]"
               id="aircraft_report_type" value="After Arrival">
        <label class="form-check-label serviceLabel bg-transparent w-100px"
               for="aircraft_report_type">After Arrival</label>
    </div>
</div>
