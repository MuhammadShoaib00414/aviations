<div class="tab-pane" id="flightMessagesTab">
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                role="tab" aria-selected="false" href="#autoCreatedTabMain" data-bs-toggle="tab"
                tabindex="-1">
                Auto Create
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                role="tab" aria-selected="true" href="#manualCreatedTabMain" data-bs-toggle="tab"
                tabindex="-1"> Manually Create
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                role="tab" aria-selected="false" href="#autoScheduleTabMain" data-bs-toggle="tab"
                tabindex="-1">
                Auto Schedule
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link bg-transparent subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                role="tab" aria-selected="false" href="#manualScheduleTabMain" data-bs-toggle="tab"
                tabindex="-1">
                Manual Schedule
                <span class="underline"></span>
            </a>
        </li>
    </ul>

    <div class="tab-content mt-5">
        <!-- Auto Create Begin -->
        <div class="tab-pane fade show active bg-color-white editable_div" id="autoCreatedTabMain">
            <div class="row">
                <div class="col-md-12 px-5">
                    <form accept-charset="UTF-8" class="form-horizontal" id="formParseMessages">
                        @csrf
                        <div class="form-group">
                            <div class="col-sm-8">
                                <label class="control-label">Input Flight No.<span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            {{-- CRF --}}
                            <div class="col-sm-12">
                                <textarea class="form-control input rounded" rows="10" placeholder="BA1234" required="required" name="message" id="message_main"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-12" style="text-align: right;">
                                <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center float-end me-0" id="auto_create_entry_main">
                                    <span class="indicator-label">Submit</span>
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Auto Create End -->

        <!-- Manually Create Begin -->
        <div class="tab-pane fade show  bg-color-white editable_div w-100" id="manualCreatedTabMain">
            <form id="manualCreatedFormMain">
                <div class=" w-100 m-0 pt-0" id="manualCreatedTabMainDiv">
                    <div class="row mb-2">
                        <div class="col-md-6 ">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="airline_id_main">Airline / Operator<span class="text-danger">*</span></label>
                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="airline_id_main" name="airline_id_main">
                                <option value="">Select</option>
                            </select>
                            <div class="text-danger" id="error_airline_id_main"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_id_main">Flight No.<span class="text-danger" >*</span></label>

                            <div class="d-flex">
                                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="flight_number_id_main" name="flight_number_id_main">
                                    <option value="">Select</option>
                                </select>

                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="showAddFlightFieldsBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon " style="width: 23px; height: 23px;" >
                                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="text-danger" id="error_flight_number_id_main"></div>

                        </div>
                    </div>

                    <!-- Add New Flight Number Begin-->
                    <div class="row addFlightNumberFields" style="display: none;">
                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_main">New Flight No.</label>

                            <input type="text" name="flight_number_main" id="flight_number_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" value="">
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="departure_airport_id_main">Dep Airport</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="departure_airport_id_main" name="departure_airport_id_main">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="arrival_airport_id_main">Arr Airport</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="arrival_airport_id_main" name="arrival_airport_id_main">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>
                    <!-- Add New Flight Number End -->

                    <div class="d-flex flex-wrap gap-2 mb-2 mc-multiple-rows">
                        <input type="hidden" name="mc_flight_id[]">
                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_datetime_main">Date<span class="text-danger" >*</span></label>
                        
                            <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker flight_datetime_main" value="" name="flight_datetime_main[]" id="flight_datetime_main" type="text" />
                            
                            <div class="text-danger" id="error_flight_datetime_main"></div>
                        </div>

                        <div class="flex-fill" style="width:20px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="std_main">STD<span class="text-danger">*</span></label>
                            <input  type="text" name="std_main[]" id="std_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 timePickerOnly required" value="">
                            <div class="text-danger" id="error_std_main"></div>
                        </div>

                        <div class="flex-fill" style="width:20px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="sta_main">STA<span class="text-danger">*</span></label>

                            <input  type="text" name="sta_main[]" id="sta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 timePickerOnly required" value="">

                            <div class="text-danger" id="error_sta_main"></div>
                        </div>

                        <div class="flex-fill" style="width:40px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="aircraft_type_id_main">A/C Type</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="aircraft_type_id_main" name="aircraft_type_id_main[]">
                                <option value="">Select</option>
                              
                            </select>
                        </div>

                        <div class="flex-fill" style="width:40px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="aircraft_id_main">A/C REGN</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="aircraft_id_main" name="aircraft_id_main[]">
                                <option value="">Select</option>
                               
                            </select>
                        </div>

                        <div class="flex-fill" style="width:40px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="svc_type_main">SVC Type</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="svc_type_main" name="svc_type_main[]">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <a class="button bg-transparent border-0 ms-1 addMoreMC" id="addMoreMC">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon " style="width: 23px; height: 23px;margin-top: 20px;" >
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>

                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1 text-center">
                                <select class="fs-8 h-25px input rounded timezone-sb" id="timezone_mc" name="timezone_mc">
                                    <option selected value="utc">UTC</option>
                                    <option value="local">Local</option>
                                </select>
                            </div>

                            <div>
                                <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn float-end me-0">
                                    <span class="indicator-label ">Save</span>
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <p class="text-danger" id="flightAlreadyExistMain"></p>
                    </div>

                </div>
            </form>
        </div>
        <!-- Manually Create Begin -->

        <!-- Auto Schedule Begin -->
        <div class="tab-pane fade show bg-color-white editable_div" id="autoScheduleTabMain">
            <div class="row">
                <div class="col-md-12 px-5">
                    <form accept-charset="UTF-8" class="form-horizontal" id="modalAutoScheduleForm">
                        @csrf
                        <div class="form-group mb-2">
                            {{-- CRF --}}
                            <div class="col-sm-12">
                                <textarea class="form-control input rounded" rows="10" placeholder="" required="required" name="auto_schedule_field" id="auto_schedule_field"></textarea>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <div class="col-sm-12" style="text-align: right;">
                                <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center float-end me-0" id="auto_schedule_submit_btn">
                                    <span class="indicator-label">Submit</span>
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div> --}}

                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1 text-center">
                                    <select class="fs-8 h-25px input rounded timezone-sb" id="timezone_as" name="timezone_as">
                                        <option selected value="utc">UTC</option>
                                        <option value="local">Local</option>
                                    </select>
                                </div>

                                <div>
                                    <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center float-end me-0" id="auto_schedule_submit_btn">
                                        <span class="indicator-label">Submit</span>
                                        <i class="fa-save fa-solid"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Auto Schedule End -->

        <!-- Manual Schedule Begin -->
        <div class="tab-pane fade show  bg-color-white editable_div w-100" id="manualScheduleTabMain">
            <form id="manualScheduleFormMain">
                <div class=" w-100 m-0 pt-0" id="manualScheduleTabMainDiv">
                    <div class="row mb-2">
                        
                        <div class="col-md-6 ">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="airline_id_ms">Airline / Operator<span class="text-danger">*</span></label>
                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="airline_id_ms" name="airline_id_ms">
                                <option value="">Select</option>
                                
                            </select>
                            <div class="text-danger" id="error_airline_id_ms"></div>
                        </div>

                        

                        <div class="col-md-6">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_id_ms">Flight No.<span class="text-danger" >*</span></label>
                            <div class="d-flex">
                                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="flight_number_id_ms" name="flight_number_id_ms">
                                    <option value="">Select</option>
                                   
                                </select>

                                <div class="d-flex align-items-center">
                                    <a class="button bg-transparent border-0 ms-1" id="showAddFlightFieldsBtn1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon " style="width: 23px; height: 23px;" >
                                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="text-danger" id="error_flight_number_id_ms"></div>
                        </div>
                    </div>

                    <!-- Add New Flight Number Begin-->
                    <div class="row addFlightNumberFields1" style="display: none;">
                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_ms">New Flight No.</label>
                            <input type="text" name="flight_number_ms" id="flight_number_ms" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" value="">
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="departure_airport_id_ms">Dep Airport</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="departure_airport_id_ms" name="departure_airport_id_ms">
                                <option value="">Select</option>
                                
                            </select>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="arrival_airport_id_ms">Arr Airport</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="arrival_airport_id_ms" name="arrival_airport_id_ms">
                                <option value="">Select</option>
                               
                            </select>
                        </div>
                    </div>
                    <!-- Add New Flight Number End -->

                    <div class="d-flex flex-wrap gap-2 mb-2 multiple-rows">
                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="from_ms">Start Date<span class="text-danger" >*</span></label>
                            <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="" name="from_ms[]" id="from_ms" type="text" />  
                            <div class="text-danger" id="error_from_ms"></div>
                        </div>

                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="to_ms">End Date<span class="text-danger" >*</span></label>
                            <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="" name="to_ms[]" id="to_ms" type="text" />  
                            <div class="text-danger" id="error_from_ms"></div>
                        </div>

                        <div class="flex-fill" style="width:50px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="period">Days<span class="text-danger">*</span></label>
                            <select autocomplete="off" class="input rounded period" name="period[0][]"
                                data-close-on-select="false" data-placeholder="Select" data-allow-clear="true" id="period" multiple="multiple" data-control="select2">
                                <option value="select-all" >All</option>
                                <option value="1" >1</option>
                                <option value="2" >2</option>
                                <option value="3" >3</option>
                                <option value="4" >4</option>
                                <option value="5" >5</option>
                                <option value="6" >6</option>
                                <option value="7" >7</option>
                            </select>
                            <div class="text-danger" id="error_period"></div>
                        </div>

                        <div class="flex-fill" style="width:30px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="std_ms">STD<span class="text-danger">*</span></label>
                            <input  type="text" name="std_ms[]" id="std_ms" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 timePickerOnly required" value="">
                            <div class="text-danger" id="error_std_main"></div>
                        </div>

                        <div class="flex-fill" style="width:30px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="sta_ms">STA<span class="text-danger">*</span></label>
                            <input  type="text" name="sta_ms[]" id="sta_ms" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 timePickerOnly required" value="">
                            <div class="text-danger" id="error_sta_main"></div>
                        </div>

                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="aircraft_type_id_ms">A/C Type</label>
                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="aircraft_type_id_ms" name="aircraft_type_id_ms[]">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="aircraft_id_ms">A/C REGN</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="aircraft_id_ms" name="aircraft_id_ms[]">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="flex-fill" style="width:65px!important">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="svc_type_ms">SVC Type</label>
                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="svc_type_ms" name="svc_type_ms[]">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <a class="button bg-transparent border-0 ms-1 addMoreMS" id="addMoreMS">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon " style="width: 23px; height: 23px;margin-top: 20px;" >
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>


                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1 text-center">
                                <select class="fs-8 h-25px input rounded timezone-sb" id="timezone_ms" name="timezone_ms">
                                    <option selected value="utc">UTC</option>
                                    <option value="local">Local</option>
                                </select>
                            </div>

                            <div>
                                <button type="submit" 
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualScheduleSubmitBtn">
                                    <span class="indicator-label">Save</span>
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                </div>
            </form>
        </div>
        <!-- Manual Schedule End -->
    </div>
</div>
