<div class="tab-pane fade bg-color-white editable_div m-1" id="arr" role="tabpanel">
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4 mt-2">
                                    <input type="text" name="text" autocomplete="off" class="input rounded border border-dark border-opacity-50"
                                        id="lofo" value="{{isset($lastArr->lofo) ? $lastArr->lofo : ''}}">
                                    <label class="user-label">LOFO</label>
                                </div>
                            </div>
                            <div class="col displayNoneCol">

                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4">
                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="3" id="lofo_remarks">{{isset($lastArr->lofo_remarks) ? $lastArr->lofo_remarks : ''}}</textarea>
                                    <label class="user-label">LOFO RMKS</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 d-flex">
                                <label class="w-125px">START TIME</label>
                                <div class=" d-flex">
                                    <input type="text" name="text" autocomplete="off"
                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                        id="start_time" value="{{isset($lastArr->start_time) ? $lastArr->start_time : ''}}">
                                    <a
                                        class=" darkBlueBtn w-35px h-25px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex">
                                <label class="w-100px">END TIME</label>
                                <div class=" d-flex">
                                    <input type="text" name="text" autocomplete="off"
                                        class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px w-lg-70px"
                                        id="end_time" value="{{isset($lastArr->end_time) ? $lastArr->end_time : ''}}">
                                    <a
                                        class=" darkBlueBtn w-35px h-25px rounded-end fs-7 getTimeButton d-flex justify-content-center align-items-center ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="col pe-1">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded border border-dark border-opacity-50"
                                        id="mhb_ahl" value="{{isset($lastArr->mhb_ahl) ? $lastArr->mhb_ahl : ''}}">
                                    <label class="user-label">MHB AHL</label>
                                </div>
                            </div>
                            <div class="col pe-1">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded border border-dark border-opacity-50"
                                        id="ohd" value="{{isset($lastArr->ohd) ? $lastArr->ohd : ''}}">
                                    <label class="user-label">OHD</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <input type="text" name="text" autocomplete="off" class="input rounded border border-dark border-opacity-50"
                                        id="dpr" value="{{isset($lastArr->dpr) ? $lastArr->dpr : ''}}">
                                    <label class="user-label">DPR</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex flex-stack">
                                <div class="d-flex">
                                    <button class="submitButton saveChangesBtn submitButton-green w-100px ms-0" onclick="arr_save()">Save Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
