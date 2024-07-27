<!-- <div class="tab-pane fade bg-color-white editable_div " id="pts" role="tabpanel">
                <div class="timeRadioBtns d-flex justify-content-center mt-2">
                    <div class="form-check">
                        <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                            name="flexRadioDefault" id="utc_or_local" checked> &nbsp;
                        <label class="form-check-label text-danger fw-bold" for="flexRadioDefault2">
                            UTC TIME
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                            name="flexRadioDefault" id="utc_or_local"> &nbsp;
                        <label class="form-check-label text-danger fw-bold" for="flexRadioDefault1">
                            LOCAL TIME
                        </label>
                    </div>
                </div>
                <div class="row ptsRow h-100-md mt-5">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">JETWAY / STEPS</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="jetway_steps"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">JETWAY ON</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="jetway_on"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">BACK STEPS USED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="back_steps_used"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">FIRST PAX OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="first_pax_off"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">LAST PAX OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="last_pax_off"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CLEANERS ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="clearners_on_board"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CLEANERS OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="clearners_off_board"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">FUELLING START</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="fueling_start"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">FUELLING COMPLETED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="fueling_completed"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">GATE OPEN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="gate_open"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CREW AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="crew_at_gate"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">BOARDING START TIME</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="boarding_start_time"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">PRE-BOARDING STARTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="pre_boarding_started"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">1ST PAX BOARDED AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="first_pax_boarding_at_gate"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">LAST PAX BOARDED AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="last_pax_boarding_at_gate"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">1ST PAX ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="first_pax_on_board"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">LAST PAX ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="last_pax_on_board"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">ACCEPTED PAX</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="accepted_pax"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">1ST BAG LOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="first_bag_loaded"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">LAST BAG LOADED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="last_bag_loaded"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md ptsLongCol">GATE BAGS COLLECT BY LOADING
                                TEAM</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="gate_bags_collects_by_loading_team"
                                class="input-field shortInput kt_datepicker_8 utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">BAG SEARCH STARTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="bag_search_started"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">BAG SEARCH FINISHED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="bag_search_finished"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">LOADSHEET ON BOARD</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="loadsheet_on_board"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">ALL DOORS CLOSED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="all_doors_closed"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">JETWAY/STEPS OFF</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="jetway_steps_off"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">TUG CONNECTED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="tug_connected"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">FINAL WALK AROUND</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="final_walk_around"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">PILOT HEADSET</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="pilot_headset"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">READY TO GO</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="ready_to_go"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">PUSHBACK</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="pushback"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CABIN BAGS AT CHECK-IN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="cabin_bags_at_checkin"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CABIN BAGS AT GATE</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="cabin_bags_at_gate"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div class="form-group d-flex checkDiv">
                            <label class="y-row w-100-md ptsLongCol">ALL DOORS AND PANEL ARE
                                CLOSED</label>
                            <div class="form-check ps-0">
                                <input class="form-check-input h-12px w-12px mb-1 ms-2 w-100-md"
                                    type="checkbox" value="" id="all_doors_and_panels_are_closed">
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CKIN OPEN</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="ckin_open"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div
                            class="form-group d-flex flex-column justify-content-center align-items-center">
                            <label class="y-row w-100-md">CKIN CLOSED</label>
                            <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-30px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input type="text" id="ckin_closed"
                                class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                        </div>
                    </div>
                </div>
                <div class="row ptsRow h-100-md">
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div class="form-group ">
                            <label class="y-row w-100-md">MHB AHL</label>
                            <input type="text" id="mhb_ahl" class="input-field">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div class="form-group ">
                            <label class="y-row w-100-md">MHB OHD</label>
                            <input type="text" id="mhb_ohd" class="input-field">
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-12 col-sm-6">
                        <div class="form-group ">
                            <label class="y-row w-100-md">MHB DHR</label>
                            <input type="text" id="mhb_dhr" class="input-field">
                        </div>
                    </div>
                </div>
                <div class="d-flex  float-end">
                    <button class="submitButton" onclick="pts_save()">Save
                        Changes</button>
                </div>
            </div>
            

            <script>
                function pts_save() {
    var flight_id = document.getElementById('flight_id').value;

    // Add all the fields based on the Laravel migration
    var utc_or_local = document.getElementById('utc_or_local').value;
    var jetway_steps = document.getElementById('jetway_steps').value;
    var jetway_on = document.getElementById('jetway_on').value;
    var back_steps_used = document.getElementById('back_steps_used').value;
    var first_pax_off = document.getElementById('first_pax_off').value;
    var last_pax_off = document.getElementById('last_pax_off').value;
    var clearners_on_board = document.getElementById('clearners_on_board').value;
    var clearners_off_board = document.getElementById('clearners_off_board').value;
    var fueling_start = document.getElementById('fueling_start').value;
    var fueling_completed = document.getElementById('fueling_completed').value;
    var gate_open = document.getElementById('gate_open').value;
    var crew_at_gate = document.getElementById('crew_at_gate').value;
    var boarding_start_time = document.getElementById('boarding_start_time').value;
    var pre_boarding_started = document.getElementById('pre_boarding_started').value;
    var first_pax_boarding_at_gate = document.getElementById('first_pax_boarding_at_gate').value;
    var last_pax_boarding_at_gate = document.getElementById('last_pax_boarding_at_gate').value;
    var first_pax_on_board = document.getElementById('first_pax_on_board').value;
    var last_pax_on_board = document.getElementById('last_pax_on_board').value;
    var accepted_pax = document.getElementById('accepted_pax').value;
    var first_bag_loaded = document.getElementById('first_bag_loaded').value;
    var last_bag_loaded = document.getElementById('last_bag_loaded').value;
    var gate_bags_collects_by_loading_team = document.getElementById('gate_bags_collects_by_loading_team').value;
    var bag_search_started = document.getElementById('bag_search_started').value;
    var bag_search_finished = document.getElementById('bag_search_finished').value;
    var loadsheet_on_board = document.getElementById('loadsheet_on_board').value;
    var all_doors_closed = document.getElementById('all_doors_closed').value;
    var jetway_steps_off = document.getElementById('jetway_steps_off').value;
    var tug_connected = document.getElementById('tug_connected').value;
    var final_walk_around = document.getElementById('final_walk_around').value;
    var pilot_headset = document.getElementById('pilot_headset').value;
    var ready_to_go = document.getElementById('ready_to_go').value;
    var pushback = document.getElementById('pushback').value;
    var cabin_bags_at_checkin = document.getElementById('cabin_bags_at_checkin').value;
    var cabin_bags_at_gate = document.getElementById('cabin_bags_at_gate').value;
    var all_doors_and_panels_are_closed = document.getElementById('all_doors_and_panels_are_closed').value;
    var ckin_open = document.getElementById('ckin_open').value;
    var ckin_closed = document.getElementById('ckin_closed').value;
    var mhb_ahl = document.getElementById('mhb_ahl').value;
    var mhb_ohd = document.getElementById('mhb_ohd').value;
    var mhb_dhr = document.getElementById('mhb_dhr').value;

    $.ajax({
        type: 'POST',
        url: 'flight-comm/pts_save',
        data: {
            flight_id: flight_id,
            utc_or_local: utc_or_local,
            jetway_steps: jetway_steps,
            jetway_on: jetway_on,
            back_steps_used: back_steps_used,
            first_pax_off: first_pax_off,
            last_pax_off: last_pax_off,
            clearners_on_board: clearners_on_board,
            clearners_off_board: clearners_off_board,
            fueling_start: fueling_start,
            fueling_completed: fueling_completed,
            gate_open: gate_open,
            crew_at_gate: crew_at_gate,
            boarding_start_time: boarding_start_time,
            pre_boarding_started: pre_boarding_started,
            first_pax_boarding_at_gate: first_pax_boarding_at_gate,
            last_pax_boarding_at_gate: last_pax_boarding_at_gate,
            first_pax_on_board: first_pax_on_board,
            last_pax_on_board: last_pax_on_board,
            accepted_pax: accepted_pax,
            first_bag_loaded: first_bag_loaded,
            last_bag_loaded: last_bag_loaded,
            gate_bags_collects_by_loading_team: gate_bags_collects_by_loading_team,
            bag_search_started: bag_search_started,
            bag_search_finished: bag_search_finished,
            loadsheet_on_board: loadsheet_on_board,
            all_doors_closed: all_doors_closed,
            jetway_steps_off: jetway_steps_off,
            tug_connected: tug_connected,
            final_walk_around: final_walk_around,
            pilot_headset: pilot_headset,
            ready_to_go: ready_to_go,
            pushback: pushback,
            cabin_bags_at_checkin: cabin_bags_at_checkin,
            cabin_bags_at_gate: cabin_bags_at_gate,
            all_doors_and_panels_are_closed: all_doors_and_panels_are_closed,
            ckin_open: ckin_open,
            ckin_closed: ckin_closed,
            mhb_ahl: mhb_ahl,
            mhb_ohd: mhb_ohd,
            mhb_dhr: mhb_dhr
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            console.log(response);
        },
        error: function () {
            alert('Error occurred.');
        },
    });
}

            </script>



$utc_or_local =  isset($request->utc_or_local) ?  'utc or local : '.$request->utc_or_local  : ' ';
$jetway_steps = isset($request->jetway_steps) ?  'jetway steps : '.$request->jetway_steps  : ' ';
$jetway_on  =  isset($request->jetway_on) ?  'jetway on : '.$request->jetway_on  : ' ';
$back_steps_used =  isset($request->back_steps_used) ?  'back steps used : '.$request->back_steps_used  : ' ';
$first_pax_off     =  isset($request->first_pax_off) ?  'first pax noff : '.$request->first_pax_off  : ' ';
$last_pax_off =  isset($request->last_pax_off) ?  'last pax off : '.$request->last_pax_off  : ' ';
$clearners_on_board = isset($request->clearners_on_board) ?  'clearners on board : '.$request->clearners_on_board  : ' ';
$clearners_off_board  =  isset($request->clearners_off_board) ?  'clearners off board : '.$request->clearners_off_board  : ' ';
$fueling_start =  isset($request->fueling_start) ?  'fueling start : '.$request->fueling_start  : ' ';
$fueling_completed     =  isset($request->fueling_completed) ?  'fueling completed : '.$request->fueling_completed  : ' ';
$gate_open =  isset($request->gate_open) ?  'gate open : '.$request->gate_open  : ' ';
$crew_at_gate = isset($request->crew_at_gate) ?  'crew at gate : '.$request->crew_at_gate  : ' ';
$boarding_start_time  =  isset($request->boarding_start_time) ?  'boarding start time : '.$request->boarding_start_time  : ' ';
$pre_boarding_started =  isset($request->pre_boarding_started) ?  'pre boarding started : '.$request->pre_boarding_started  : ' ';
$first_pax_boarding_at_gate     =  isset($request->first_pax_boarding_at_gate) ?  'first pax boarding at gate : '.$request->first_pax_boarding_at_gate  : ' ';
$last_pax_boarding_at_gate =  isset($request->last_pax_boarding_at_gate) ?  'last pax boarding at gate : '.$request->last_pax_boarding_at_gate  : ' ';
$first_pax_on_board = isset($request->first_pax_on_board) ?  'first pax on board : '.$request->first_pax_on_board  : ' ';
$last_pax_on_board  =  isset($request->last_pax_on_board) ?  'last pax on board : '.$request->last_pax_on_board  : ' ';
$accepted_pax =  isset($request->accepted_pax) ?  'accepted pax : '.$request->accepted_pax  : ' ';
$first_bag_loaded     =  isset($request->first_bag_loaded) ?  'first bag loaded : '.$request->first_bag_loaded  : ' ';

$last_bag_loaded =  isset($request->last_bag_loaded) ?  'last bag loaded : '.$request->last_bag_loaded  : ' ';
$gate_bags_collects_by_loading_team = isset($request->gate_bags_collects_by_loading_team) ?  'gate bags collects by loading team : '.$request->gate_bags_collects_by_loading_team  : ' ';
$bag_search_started  =  isset($request->bag_search_started) ?  'bag search started : '.$request->bag_search_started  : ' ';
$bag_search_finished =  isset($request->bag_search_finished) ?  'bag search finished : '.$request->bag_search_finished  : ' ';
$loadsheet_on_board     =  isset($request->loadsheet_on_board) ?  'loadsheet on board : '.$request->loadsheet_on_board  : ' ';
$all_doors_closed =  isset($request->all_doors_closed) ?  'all doors closed : '.$request->all_doors_closed  : ' ';
$jetway_steps_off = isset($request->jetway_steps_off) ?  'jetway steps off : '.$request->jetway_steps_off  : ' ';
$tug_connected  =  isset($request->tug_connected) ?  'tug connected : '.$request->tug_connected  : ' ';
$final_walk_around     =  isset($request->final_walk_around) ?  'final walk around : '.$request->final_walk_around  : ' ';
$pilot_headset =  isset($request->pilot_headset) ?  'pilot headset : '.$request->pilot_headset  : ' ';
$ready_to_go = isset($request->ready_to_go) ?  'ready to go : '.$request->ready_to_go  : ' ';
$pushback  =  isset($request->pushback) ?  'pushback : '.$request->pushback  : ' ';
$cabin_bags_at_checkin =  isset($request->cabin_bags_at_checkin) ?  'cabin bags at checkin : '.$request->cabin_bags_at_checkin  : ' ';
$cabin_bags_at_gate     =  isset($request->cabin_bags_at_gate) ?  'cabin bags at gate : '.$request->cabin_bags_at_gate  : ' ';
$all_doors_and_panels_are_closed =  isset($request->all_doors_and_panels_are_closed) ?  'all doors and panels are closed : '.$request->all_doors_and_panels_are_closed  : ' ';
$ckin_open = isset($request->ckin_open) ?  'ckin open : '.$request->ckin_open  : ' ';
$ckin_closed  =  isset($request->ckin_closed) ?  'ckin closed : '.$request->ckin_closed  : ' ';
$mhb_ahl =  isset($request->mhb_ahl) ?  'mhb ahl : '.$request->mhb_ahl  : ' ';
$mhb_ohd     =  isset($request->mhb_ohd) ?  'mhb ohd : '.$request->mhb_ohd  : ' ';
$mhb_dhr     =  isset($request->mhb_dhr) ?  'mhb dhr : '.$request->mhb_dhr  : ' ';



$data = [
'flight_id' => $request->flight_id,
 'sender_id' => Auth::user()->id,
 'other' => "<table class='table'>
                <thead>
                    <tr>
                     <th scope='col'>$utc_or_local</th><br>
                     <th scope='col'>$jetway_steps</th><br>
                     <th scope='col'>$jetway_on</th><br>
                     <th scope='col'>$back_steps_used</th><br>
                     <th scope='col'>$first_pax_off</th><br>
                     <th scope='col'>$last_pax_off</th><br>
                     <th scope='col'>$clearners_on_board</th><br>
                     <th scope='col'>$clearners_off_board</th><br>
                     <th scope='col'>$fueling_start</th><br>
                     <th scope='col'>$fueling_completed</th><br>
                     <th scope='col'>$gate_open</th><br>
                     <th scope='col'>$crew_at_gate</th><br>
                     <th scope='col'>$boarding_start_time</th><br>
                     <th scope='col'>$pre_boarding_started</th><br>
                     <th scope='col'>$first_pax_boarding_at_gate</th><br>
                     <th scope='col'>$last_pax_boarding_at_gate</th><br>
                     <th scope='col'>$first_pax_on_board</th><br>
                     <th scope='col'>$last_pax_on_board</th><br>
                     <th scope='col'>$accepted_pax</th><br>
                     <th scope='col'>$first_bag_loaded</th><br>
                     <th scope='col'>$last_bag_loaded</th><br>
                     <th scope='col'>$gate_bags_collects_by_loading_team</th><br>
                     <th scope='col'>$bag_search_started</th><br>
                     <th scope='col'>$bag_search_finished</th><br>
                     <th scope='col'>$loadsheet_on_board</th><br>
                     <th scope='col'>$all_doors_closed</th><br>
                     <th scope='col'>$jetway_steps_off</th><br>
                     <th scope='col'>$tug_connected</th><br>
                     <th scope='col'>$final_walk_around</th><br>
                     <th scope='col'>$pilot_headset</th><br>
                     <th scope='col'>$ready_to_go</th><br>
                     <th scope='col'>$pushback</th><br>
                     <th scope='col'>$cabin_bags_at_checkin</th><br>
                     <th scope='col'>$cabin_bags_at_gate</th><br>
                     <th scope='col'>$all_doors_and_panels_are_closed</th><br>
                     <th scope='col'>$ckin_open</th><br>
                     <th scope='col'>$ckin_closed</th><br>
                     <th scope='col'>$mhb_ahl</th><br>
                     <th scope='col'>$mhb_ohd</th><br>
                     <th scope='col'>$mhb_dhr</th><br>
                
                    </tr>
                    </thead>
                </table>" --><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\test.blade.php ENDPATH**/ ?>