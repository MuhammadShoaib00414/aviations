@if(isset($airline_pts_fields) && count($airline_pts_fields) > 0)

    <div class="timeRadioBtns d-flex justify-content-center mt-4">
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local"
                   checked value="utc"> &nbsp;
            <label class="form-check-label text-danger fw-bold mt-1" for="flexRadioDefault2">
                UTC TIME
            </label>
        </div>
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local">
            &nbsp;
            <label class="form-check-label text-danger fw-bold mt-1" for="flexRadioDefault1">
                LOCAL TIME
            </label>
        </div>
    </div>

    @if(in_array('jetway/steps', $airline_pts_fields) || in_array('jetway_on', $airline_pts_fields) ||
        in_array('back_steps_used', $airline_pts_fields) || in_array('first_pax_off', $airline_pts_fields) ||
        in_array('last_pax_off', $airline_pts_fields) || in_array('cleaners_on_board', $airline_pts_fields) ||
        in_array('cleaners_off', $airline_pts_fields) || in_array('fuelling_start', $airline_pts_fields) ||
        in_array('fuelling_completed', $airline_pts_fields) || in_array('gate_open', $airline_pts_fields) ||
        in_array('crew_at_gate', $airline_pts_fields) || in_array('first_pax_on_board', $airline_pts_fields) ||
        in_array('last_pax_on_board', $airline_pts_fields) || in_array('first_bag_loaded', $airline_pts_fields) ||
        in_array('last_bag_loaded', $airline_pts_fields) || in_array('bag_search_started', $airline_pts_fields) ||
        in_array('bag_search_finished', $airline_pts_fields) || in_array('loadsheet_on_board', $airline_pts_fields) ||
        in_array('all_doors_closed', $airline_pts_fields) || in_array('jetway_steps_off', $airline_pts_fields) ||
        in_array('tug_connected', $airline_pts_fields) || in_array('final_walk_around', $airline_pts_fields) ||
        in_array('pilot_headset', $airline_pts_fields) || in_array('ready_to_go', $airline_pts_fields) ||
        in_array('pushback', $airline_pts_fields) || in_array('cabin_bags_at_checkin', $airline_pts_fields) ||
        in_array('cabin_bags_at_gate', $airline_pts_fields) || in_array('all_doors_and_panels_are_closed', $airline_pts_fields) ||
        in_array('first_bag_offloaded', $airline_pts_fields) || in_array('last_bag_offloaded', $airline_pts_fields) )

        <div class="tabLowerTrc1 tables-structure">
            <div class="row ptsRow h-100-md mt-5">

                @if(in_array('jetway/steps', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">JETWAY / STEPS</label>

                            <select id="jetway_steps" name="jetway_steps"
                                    class="input-field text-center border-0 w-100 h-15px  w-100-md">
                                <option value="" disabled selected>Select</option>
                                <option
                                    value="J" {{ !empty($lastpts) && $lastpts->jetway_steps == 'J' ? 'selected' : '' }}>
                                    J
                                </option>
                                <option
                                    value="S" {{ !empty($lastpts) && $lastpts->jetway_steps == 'S' ? 'selected' : '' }}>
                                    S
                                </option>
                            </select>
                        </div>
                    </div>
                @endif

                @if(in_array('jetway_on', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">JETWAY ON</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="jetway_on" name="jetway_on"
                                   value="{{!empty( $lastpts ) ? $lastpts->jetway_on : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('back_steps_used', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">

                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">BACK STEPS USED</label>

                            <select id="back_steps_used" name="back_steps_used"
                                    class="input-field text-center border-0 w-100 h-15px  w-100-md">
                                <option value="" disabled selected>Select</option>
                                <option
                                    value="Yes" {{ !empty($lastpts) && $lastpts->jetway_steps == 'Yes' ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option
                                    value="No" {{ !empty($lastpts) && $lastpts->jetway_steps == 'No' ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div>
                    </div>
                @endif


                @if(in_array('first_pax_off', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">FIRST PAX OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="first_pax_off" name="first_pax_off"
                                   value="{{!empty( $lastpts ) ? $lastpts->first_pax_off : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('last_pax_off', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LAST PAX OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="last_pax_off" name="last_pax_off"
                                   value="{{!empty( $lastpts ) ? $lastpts->last_pax_off : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('cleaners_on_board', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CLEANERS ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="clearners_on_board" name="clearners_on_board"
                                   value="{{!empty( $lastpts ) ? $lastpts->clearners_on_board : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('cleaners_off', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CLEANERS OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="clearners_off_board" name="clearners_off_board"
                                   value="{{!empty( $lastpts ) ? $lastpts->clearners_off_board : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('fuelling_start', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">FUELLING START</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="fueling_start" name="fueling_start"
                                   value="{{!empty( $lastpts ) ? $lastpts->fueling_start : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('fuelling_completed', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">FUELLING COMPLETED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="fueling_completed" name="fueling_completed"
                                   value="{{!empty( $lastpts ) ? $lastpts->fueling_completed : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('gate_open', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">GATE OPEN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="gate_open" name="gate_open"
                                   value="{{!empty( $lastpts ) ? $lastpts->gate_open : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('crew_at_gate', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CREW AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="crew_at_gate" name="crew_at_gate"
                                   value="{{!empty( $lastpts ) ? $lastpts->crew_at_gate : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('first_pax_on_board', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">1ST PAX ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="first_pax_on_board" name="first_pax_on_board"
                                   value="{{!empty( $lastpts ) ? $lastpts->first_pax_on_board : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('last_pax_on_board', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LAST PAX ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="last_pax_on_board" name="last_pax_on_board"
                                   value="{{!empty( $lastpts ) ? $lastpts->last_pax_on_board : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('first_bag_loaded', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">1ST BAG LOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="first_bag_loaded" name="first_bag_loaded"
                                   value="{{!empty( $lastpts ) ? $lastpts->first_bag_loaded : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('last_bag_loaded', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LAST BAG LOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="last_bag_loaded" name="last_bag_loaded"
                                   value="{{!empty( $lastpts ) ? $lastpts->last_bag_loaded : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('first_bag_offloaded', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">1ST BAG OFFLOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="first_bag_offloaded" name="first_bag_offloaded"
                                   value="{{!empty( $lastpts ) ? $lastpts->first_bag_offloaded : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('last_bag_offloaded', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LAST BAG OFFLOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="last_bag_offloaded" name="last_bag_offloaded"
                                   value="{{!empty( $lastpts ) ? $lastpts->last_bag_offloaded : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('bag_search_started', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">BAG SEARCH STARTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="bag_search_started" name="bag_search_started"
                                   value="{{!empty( $lastpts ) ? $lastpts->bag_search_started : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('bag_search_finished', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">BAG SEARCH FINISHED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="bag_search_finished" name="bag_search_finished"
                                   value="{{!empty( $lastpts ) ? $lastpts->bag_search_finished : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('loadsheet_on_board', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LOADSHEET ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="loadsheet_on_board" name="loadsheet_on_board"
                                   value="{{!empty( $lastpts ) ? $lastpts->loadsheet_on_board : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('all_doors_closed', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">ALL DOORS CLOSED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="all_doors_closed" name="all_doors_closed"
                                   value="{{!empty( $lastpts ) ? $lastpts->all_doors_closed : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('jetway_steps_off', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">JETWAY/STEPS OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="jetway_steps_off" name="jetway_steps_off"
                                   value="{{!empty( $lastpts ) ? $lastpts->jetway_steps_off : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('tug_connected', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">TUG CONNECTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="tug_connected" name="tug_connected"
                                   value="{{!empty( $lastpts ) ? $lastpts->tug_connected : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('final_walk_around', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">FINAL WALK AROUND</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="final_walk_around" name="final_walk_around"
                                   value="{{!empty( $lastpts ) ? $lastpts->final_walk_around : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('pilot_headset', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">PILOT HEADSET</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="pilot_headset" name="pilot_headset"
                                   value="{{!empty( $lastpts ) ? $lastpts->pilot_headset : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('ready_to_go', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">READY TO GO</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="ready_to_go" name="ready_to_go"
                                   value="{{!empty( $lastpts ) ? $lastpts->ready_to_go : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('pushback', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">PUSHBACK</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="pushback" name="pushback"
                                   value="{{!empty( $lastpts ) ? $lastpts->pushback : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('cabin_bags_at_checkin', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CABIN BAGS AT CHECK-IN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="cabin_bags_at_checkin" name="cabin_bags_at_checkin"
                                   value="{{!empty( $lastpts ) ? $lastpts->cabin_bags_at_checkin : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('cabin_bags_at_gate', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CABIN BAGS AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="cabin_bags_at_gate" name="cabin_bags_at_gate"
                                   value="{{!empty( $lastpts ) ? $lastpts->cabin_bags_at_gate : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('all_doors_and_panels_are_closed', $airline_pts_fields))
                    <div class="col col-lg-4 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex checkDiv" style="background-color: #f3f391;padding-top: 18px;">
                            <label class="y-row w-100-md h-30px text-center ptsLongCol"
                                   style="font-size: 0.9rem;font-weight: 800;">ALL DOORS AND PANEL ARE
                                CLOSED</label>
                            <div class="form-check ps-0">
                                <input class="form-check-input h-12px w-12px mb-1 ms-2 w-100-md" type="checkbox"
                                       value="" id="all_doors_and_panels_are_closed"
                                       name="all_doors_and_panels_are_closed" {{ isset($lastpts) && $lastpts->all_doors_and_panels_are_closed == 1 ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if(in_array('ckin_open', $airline_pts_fields) || in_array('ckin_closed', $airline_pts_fields) || in_array('accepted_pax',
        $airline_pts_fields) || in_array('boarding_start_time', $airline_pts_fields) || in_array('pre_boarding_started', $airline_pts_fields)
        || in_array('first_pax_boarded_gate', $airline_pts_fields) || in_array('last_pax_boarded_gate', $airline_pts_fields)
         || in_array('gate_bags_collected_by_loading_team', $airline_pts_fields)
         || in_array('catering_start', $airline_pts_fields) || in_array('catering_end', $airline_pts_fields) ||
         in_array('first_bag_baggage_belt', $airline_pts_fields) || in_array('last_bag_baggage_belt', $airline_pts_fields))

        <div class="tabLowerTrc1 tables-structure mt-3">
            <div class="row">

                @if(in_array('ckin_open', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CKIN OPEN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="ckin_open" name="ckin_open"
                                   value="{{!empty( $lastpts ) ? $lastpts->ckin_open : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('ckin_closed', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CKIN CLOSED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="ckin_closed" name="ckin_closed"
                                   value="{{!empty( $lastpts ) ? $lastpts->ckin_closed : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('catering_start', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CATERING LOADING STARTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="catering_start" name="catering_start"
                                   value="{{!empty( $lastpts ) ? $lastpts->catering_start : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('catering_end', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">CATERING LOADING COMPLETED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="catering_end" name="catering_end"
                                   value="{{!empty( $lastpts ) ? $lastpts->catering_end : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('accepted_pax', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">ACCEPTED PAX</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="accepted_pax" name="accepted_pax"
                                   value="{{!empty( $lastpts ) ? $lastpts->accepted_pax : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('boarding_start_time', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">BOARDING START TIME</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="boarding_start_time" name="boarding_start_time"
                                   value="{{!empty( $lastpts ) ? $lastpts->boarding_start_time : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('pre_boarding_started', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">PRE-BOARDING STARTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="pre_boarding_started" name="pre_boarding_started"
                                   value="{{!empty( $lastpts ) ? $lastpts->pre_boarding_started : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('first_pax_boarded_gate', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">1ST PAX BOARDED AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="first_pax_boarding_at_gate" name="first_pax_boarding_at_gate"
                                   value="{{!empty( $lastpts ) ? $lastpts->first_pax_boarding_at_gate : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('last_pax_boarded_gate', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center">LAST PAX BOARDED AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="last_pax_boarding_at_gate" name="last_pax_boarding_at_gate"
                                   value="{{!empty( $lastpts ) ? $lastpts->last_pax_boarding_at_gate : ''}}"
                                   class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('gate_bags_collected_by_loading_team', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md h-30px text-center ptsLongCol">GATE BAGS COLLECT BY LOADING
                                TEAM</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <input type="text" id="gate_bags_collects_by_loading_team"
                                   name="gate_bags_collects_by_loading_team"
                                   value="{{!empty( $lastpts ) ? $lastpts->gate_bags_collects_by_loading_team : ''}}"
                                   class="input-field shortInput kt_datepicker_8 utcTimeInput w-100-md">
                        </div>
                    </div>
                @endif

                @if(in_array('first_bag_baggage_belt', $airline_pts_fields))
                        <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                            <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                <label class="y-row w-100-md h-30px text-center">1ST BAG ON BAGGAGE BELT</label>
                                <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input type="text" id="first_bag_baggage_belt" name="first_bag_baggage_belt"
                                       value="{{!empty( $lastpts ) ? $lastpts->first_bag_baggage_belt : ''}}"
                                       class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                            </div>
                        </div>
                    @endif

                @if(in_array('last_bag_baggage_belt', $airline_pts_fields))
                        <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                            <div class="form-group d-flex flex-column justify-content-center align-items-center">
                                <label class="y-row w-100-md h-30px text-center">LAST BAG ON BAGGAGE BELT</label>
                                <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input type="text" id="last_bag_baggage_belt" name="last_bag_baggage_belt"
                                       value="{{!empty( $lastpts ) ? $lastpts->last_bag_baggage_belt : ''}}"
                                       class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                            </div>
                        </div>
                    @endif
            </div>
        </div>

    @endif

    @if(in_array('mhb_ahl', $airline_pts_fields) || in_array('mhb_ohd', $airline_pts_fields) || in_array('mhb_dhr', $airline_pts_fields))
        <div class="tabLowerTrc1 tables-structure mt-3 min-h-100">

            <div class="row">
                @if(in_array('mhb_ahl', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group ">
                            <label class="y-row w-100-md text-center">MHB AHL</label>
                            <input type="text" id="mhb_ahl" name="mhb_ahl" class="input-field"
                                   value="{{!empty( $lastpts ) ? $lastpts->mhb_ahl : ''}}">
                        </div>
                    </div>
                @endif

                @if(in_array('mhb_ohd', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group ">
                            <label class="y-row w-100-md text-center">MHB OHD</label>
                            <input type="text" id="mhb_ohd" name="mhb_ohd" class="input-field"
                                   value="{{!empty( $lastpts ) ? $lastpts->mhb_ohd : ''}}">
                        </div>
                    </div>
                @endif

                @if(in_array('mhb_dhr', $airline_pts_fields))
                    <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                        <div class="form-group ">
                            <label class="y-row w-100-md text-center">MHB DPR</label>
                            <input type="text" id="mhb_dhr" name="mhb_dhr" class="input-field"
                                   value="{{!empty( $lastpts ) ? $lastpts->mhb_dhr : ''}}">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

@else

    <div class="timeRadioBtns d-flex justify-content-center mt-4">
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local"
                   checked value="utc"> &nbsp;
            <label class="form-check-label text-danger fw-bold mt-1" for="flexRadioDefault2">
                UTC TIME
            </label>
        </div>
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local">
            &nbsp;
            <label class="form-check-label text-danger fw-bold mt-1" for="flexRadioDefault1">
                LOCAL TIME
            </label>
        </div>
    </div>
    <div class="tabLowerTrc1 tables-structure">
        <div class="row ptsRow h-100-md mt-5">
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">JETWAY / STEPS</label>

                    <select id="jetway_steps" name="jetway_steps"
                            class="input-field text-center border-0 w-100 h-15px  w-100-md">
                        <option value="" disabled selected>Select</option>
                        <option value="J" {{ !empty($lastpts) && $lastpts->jetway_steps == 'J' ? 'selected' : '' }}>J
                        </option>
                        <option value="S" {{ !empty($lastpts) && $lastpts->jetway_steps == 'S' ? 'selected' : '' }}>S
                        </option>
                    </select>
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">JETWAY ON</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="jetway_on" name="jetway_on"
                           value="{{!empty( $lastpts ) ? $lastpts->jetway_on : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">

                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BACK STEPS USED</label>

                    <select id="back_steps_used" name="back_steps_used"
                            class="input-field text-center border-0 w-100 h-15px  w-100-md">
                        <option value="" disabled selected>Select</option>
                        <option value="Yes" {{ !empty($lastpts) && $lastpts->jetway_steps == 'Yes' ? 'selected' : '' }}>
                            Yes
                        </option>
                        <option value="No" {{ !empty($lastpts) && $lastpts->jetway_steps == 'No' ? 'selected' : '' }}>
                            No
                        </option>
                    </select>
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">FIRST PAX OFF</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_pax_off" name="first_pax_off"
                           value="{{!empty( $lastpts ) ? $lastpts->first_pax_off : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST PAX OFF</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_pax_off" name="last_pax_off"
                           value="{{!empty( $lastpts ) ? $lastpts->last_pax_off : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CLEANERS ON BOARD</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="clearners_on_board" name="clearners_on_board"
                           value="{{!empty( $lastpts ) ? $lastpts->clearners_on_board : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CLEANERS OFF</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="clearners_off_board" name="clearners_off_board"
                           value="{{!empty( $lastpts ) ? $lastpts->clearners_off_board : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">FUELLING START</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="fueling_start" name="fueling_start"
                           value="{{!empty( $lastpts ) ? $lastpts->fueling_start : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">FUELLING COMPLETED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="fueling_completed" name="fueling_completed"
                           value="{{!empty( $lastpts ) ? $lastpts->fueling_completed : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">GATE OPEN</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="gate_open" name="gate_open"
                           value="{{!empty( $lastpts ) ? $lastpts->gate_open : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CREW AT GATE</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="crew_at_gate" name="crew_at_gate"
                           value="{{!empty( $lastpts ) ? $lastpts->crew_at_gate : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">1ST PAX ON BOARD</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_pax_on_board" name="first_pax_on_board"
                           value="{{!empty( $lastpts ) ? $lastpts->first_pax_on_board : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST PAX ON BOARD</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_pax_on_board" name="last_pax_on_board"
                           value="{{!empty( $lastpts ) ? $lastpts->last_pax_on_board : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">1ST BAG LOADED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_bag_loaded" name="first_bag_loaded"
                           value="{{!empty( $lastpts ) ? $lastpts->first_bag_loaded : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST BAG LOADED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_bag_loaded" name="last_bag_loaded"
                           value="{{!empty( $lastpts ) ? $lastpts->last_bag_loaded : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">1ST BAG OFFLOADED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_bag_offloaded" name="first_bag_offloaded"
                           value="{{!empty( $lastpts ) ? $lastpts->first_bag_offloaded : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST BAG OFFLOADED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_bag_offloaded" name="last_bag_offloaded"
                           value={{!empty( $lastpts ) ? $lastpts->last_bag_offloaded : ''}}""
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BAG SEARCH STARTED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="bag_search_started" name="bag_search_started"
                           value="{{!empty( $lastpts ) ? $lastpts->bag_search_started : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BAG SEARCH FINISHED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="bag_search_finished" name="bag_search_finished"
                           value="{{!empty( $lastpts ) ? $lastpts->bag_search_finished : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LOADSHEET ON BOARD</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="loadsheet_on_board" name="loadsheet_on_board"
                           value="{{!empty( $lastpts ) ? $lastpts->loadsheet_on_board : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">ALL DOORS CLOSED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="all_doors_closed" name="all_doors_closed"
                           value="{{!empty( $lastpts ) ? $lastpts->all_doors_closed : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">JETWAY/STEPS OFF</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="jetway_steps_off" name="jetway_steps_off"
                           value="{{!empty( $lastpts ) ? $lastpts->jetway_steps_off : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">TUG CONNECTED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="tug_connected" name="tug_connected"
                           value="{{!empty( $lastpts ) ? $lastpts->tug_connected : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">FINAL WALK AROUND</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="final_walk_around" name="final_walk_around"
                           value="{{!empty( $lastpts ) ? $lastpts->final_walk_around : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">PILOT HEADSET</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="pilot_headset" name="pilot_headset"
                           value="{{!empty( $lastpts ) ? $lastpts->pilot_headset : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">READY TO GO</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="ready_to_go" name="ready_to_go"
                           value="{{!empty( $lastpts ) ? $lastpts->ready_to_go : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">PUSHBACK</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="pushback" name="pushback"
                           value="{{!empty( $lastpts ) ? $lastpts->pushback : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CABIN BAGS AT CHECK-IN</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="cabin_bags_at_checkin" name="cabin_bags_at_checkin"
                           value="{{!empty( $lastpts ) ? $lastpts->cabin_bags_at_checkin : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CABIN BAGS AT GATE</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="cabin_bags_at_gate" name="cabin_bags_at_gate"
                           value="{{!empty( $lastpts ) ? $lastpts->cabin_bags_at_gate : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-4 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex checkDiv" style="background-color: #f3f391;padding-top: 18px;">
                    <label class="y-row w-100-md h-30px text-center ptsLongCol"
                           style="font-size: 0.9rem;font-weight: 800;">ALL DOORS AND PANEL ARE
                        CLOSED</label>
                    <div class="form-check ps-0">
                        <input class="form-check-input h-12px w-12px mb-1 ms-2 w-100-md" type="checkbox"
                               value="" id="all_doors_and_panels_are_closed"
                               name="all_doors_and_panels_are_closed" {{ isset($lastpts) && $lastpts->all_doors_and_panels_are_closed == 1 ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tabLowerTrc1 tables-structure mt-3">
        <div class="row">
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CKIN OPEN</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="ckin_open" name="ckin_open"
                           value="{{!empty( $lastpts ) ? $lastpts->ckin_open : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CKIN CLOSED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="ckin_closed" name="ckin_closed"
                           value="{{!empty( $lastpts ) ? $lastpts->ckin_closed : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CATERING LOADING STARTED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="catering_start" name="catering_start"
                           value="{{!empty( $lastpts ) ? $lastpts->catering_start : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">CATERING LOADING COMPLETED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="catering_end" name="catering_end"
                           value="{{!empty( $lastpts ) ? $lastpts->catering_end : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">ACCEPTED PAX</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="accepted_pax" name="accepted_pax"
                           value="{{!empty( $lastpts ) ? $lastpts->accepted_pax : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BOARDING START TIME</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="boarding_start_time" name="boarding_start_time"
                           value="{{!empty( $lastpts ) ? $lastpts->boarding_start_time : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">PRE-BOARDING STARTED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="pre_boarding_started" name="pre_boarding_started"
                           value="{{!empty( $lastpts ) ? $lastpts->pre_boarding_started : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">1ST PAX BOARDED AT GATE</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_pax_boarding_at_gate" name="first_pax_boarding_at_gate"
                           value="{{!empty( $lastpts ) ? $lastpts->first_pax_boarding_at_gate : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST PAX BOARDED AT GATE</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_pax_boarding_at_gate" name="last_pax_boarding_at_gate"
                           value="{{!empty( $lastpts ) ? $lastpts->last_pax_boarding_at_gate : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center ptsLongCol">GATE BAGS COLLECT BY LOADING
                        TEAM</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="gate_bags_collects_by_loading_team" name="gate_bags_collects_by_loading_team"
                           value="{{!empty( $lastpts ) ? $lastpts->gate_bags_collects_by_loading_team : ''}}"
                           class="input-field shortInput kt_datepicker_8 utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">1ST BAG ON BAGGAGE BELT</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="first_bag_baggage_belt" name="first_bag_baggage_belt"
                           value="{{!empty( $lastpts ) ? $lastpts->first_bag_baggage_belt : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>

            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">LAST BAG ON BAGGAGE BELT</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="last_bag_baggage_belt" name="last_bag_baggage_belt"
                           value="{{!empty( $lastpts ) ? $lastpts->last_bag_baggage_belt : ''}}"
                           class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>


        </div>
    </div>
    <div class="tabLowerTrc1 tables-structure mt-3 min-h-100">
        <div class="row">
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group ">
                    <label class="y-row w-100-md text-center">MHB AHL</label>
                    <input type="text" id="mhb_ahl" name="mhb_ahl" class="input-field"
                           value="{{!empty( $lastpts ) ? $lastpts->mhb_ahl : ''}}">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group ">
                    <label class="y-row w-100-md text-center">MHB OHD</label>
                    <input type="text" id="mhb_ohd" name="mhb_ohd" class="input-field"
                           value="{{!empty( $lastpts ) ? $lastpts->mhb_ohd : ''}}">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group ">
                    <label class="y-row w-100-md text-center">MHB DPR</label>
                    <input type="text" id="mhb_dhr" name="mhb_dhr" class="input-field"
                           value="{{!empty( $lastpts ) ? $lastpts->mhb_dhr : ''}}">
                </div>
            </div>
        </div>
    </div>

@endif
<div class="d-flex">
    <button class="submitButton saveChangesBtn submitButton-green w-100px" onclick="pts_save()">Save
        Changes
    </button>
</div>

