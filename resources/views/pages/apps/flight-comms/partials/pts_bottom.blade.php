
{{-- <div class="tab-pane fade bg-color-white editable_div " id="pts" role="tabpanel">
                            <div class="timeRadioBtns d-flex justify-content-center mt-2">
                                <div class="form-check">
                                    <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                        name="flexRadioDefault" id="utc_or_local" checked value="utc"> &nbsp;
                                    <label class="form-check-label text-danger fw-bold" for="flexRadioDefault2">
                                        UTC TIME
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ms-1 w-15px h-15px" type="radio"
                                        name="flexRadioDefault" id="utc_or_local" id="local"> &nbsp;
                                    <label class="form-check-label text-danger fw-bold" for="flexRadioDefault1">
                                        LOCAL TIME
                                    </label>
                                </div>
                            </div>
                            <div class="row ptsRow h-100-md mt-5">
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">JETWAY / STEPS</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">JETWAY ON</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">BACK STEPS USED</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">FIRST PAX OFF</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">LAST PAX OFF</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">CLEANERS ON BOARD</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">CLEANERS OFF</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">FUELLING START</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">FUELLING COMPLETED</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">GATE OPEN</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">CREW AT GATE</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">BOARDING START TIME</label>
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
                                <div class="col col-lg-3 col-md-12 col-sm-6 mt-3">
                                    <div
                                        class="form-group d-flex flex-column justify-content-center align-items-center">
                                        <label class="y-row w-100-md h-30px text-center">PRE-BOARDING STARTED</label>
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
                                <div class="modal-footer pt-0">
                                    <button class=" submitButton" data-kt-element="send"
                                        onclick="attach_send()"data-bs-dismiss="modal" aria-label="Close">Attach</button>
                                </div>
                                </form>
                            </div>
                        </div> --}}

<div class="tab-pane fade bg-color-white editable_div " id="pts" role="tabpanel">
    <div class="timeRadioBtns d-flex justify-content-center mt-4">
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local"
                checked value="utc"> &nbsp;
            <label class="form-check-label text-danger fw-bold mt-1" for="flexRadioDefault2">
                UTC TIME
            </label>
        </div>
        <div class="form-check d-flex">
            <input class="form-check-input ms-1 w-15px h-15px" type="radio" name="flexRadioDefault" id="utc_or_local"
                id="local"> &nbsp;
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
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="jetway_steps"
                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">JETWAY ON</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="jetway_on"
                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BACK STEPS USED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="back_steps_used"
                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">FIRST PAX OFF</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="first_pax_off"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="last_pax_off"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="clearners_on_board"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="clearners_off_board"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="fueling_start"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="fueling_completed"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="gate_open"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="crew_at_gate"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="first_pax_on_board"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="last_pax_on_board"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="first_bag_loaded"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="last_bag_loaded"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="gate_bags_collects_by_loading_team"
                        class="input-field shortInput kt_datepicker_8 utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BAG SEARCH STARTED</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="bag_search_started"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="bag_search_finished"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="loadsheet_on_board"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="all_doors_closed"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="jetway_steps_off"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="tug_connected"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="final_walk_around"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="pilot_headset"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="ready_to_go"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="pushback"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="cabin_bags_at_checkin"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="cabin_bags_at_gate"
                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-4 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex checkDiv" style="background-color: #f3f391;padding-top: 18px;">
                    <label class="y-row w-100-md h-30px text-center ptsLongCol" style="font-size: 0.9rem;font-weight: 800;">ALL DOORS AND PANEL ARE
                        CLOSED</label>
                    <div class="form-check ps-0">
                        <input class="form-check-input h-12px w-12px mb-1 ms-2 w-100-md" type="checkbox"
                            value="" id="all_doors_and_panels_are_closed">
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="ckin_open"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="ckin_closed_pts"
                        class="input-field kt_datepicker_8 text-center border-0 w-100 h-15px utcTimeInput w-100-md">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">ACCEPTED PAX</label>
                    <input type="text" id="accepted_pax" class="input-field  text-center border-0 w-100 h-15px">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group d-flex flex-column justify-content-center align-items-center">
                    <label class="y-row w-100-md h-30px text-center">BOARDING START TIME</label>
                    <div class="clockDiv d-flex justify-content-center mb-1 getTimeButton">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-30px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="boarding_start_time"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="pre_boarding_started"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="first_pax_boarding_at_gate"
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
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input type="text" id="last_pax_boarding_at_gate"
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
                    <input type="text" id="mhb_ahl_pts" class="input-field">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group ">
                    <label class="y-row w-100-md text-center">MHB OHD</label>
                    <input type="text" id="mhb_ohd_pts" class="input-field">
                </div>
            </div>
            <div class="col col-lg-2 col-md-4 col-sm-4 mt-8">
                <div class="form-group ">
                    <label class="y-row w-100-md text-center">MHB DPR</label>
                    <input type="text" id="mhb_dhr_pts" class="input-field">
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex">
        <button class="submitButton w-100px" onclick="pts_save()">Save
            Changes</button>
    </div>
</div>
