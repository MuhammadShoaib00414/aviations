<div class="tab-pane fade bg-color-white editable_div" id="dsr" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col-lg-2 col-sm-6 px-2 ">
                                <div class="table-heading-conf fw-semibold ps-2">
                                    Flight No.
                                </div>
                                <div class="d-flex">
                                    <div class="input-group">
                                        <input class="rounded input h-25px fs-8">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mt-1">
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-5">DOI</label>
                                <div class="input-group ">
                                    <input class="input rounded h-25px" type="date"
                                        value="<?php echo e(date('Y-m-d')); ?>" id="doi">
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-3">DATE</label>
                                <div class="input-group ">
                                    <input class="input rounded h-25px" type="date"
                                        value="<?php echo e(date('Y-m-d')); ?>" id="date">
                                </div>
                            </div>
                            <div class="col-10 mt-4">

                                <div class="input-group">
                                    <input type="text" name="text" autocomplete="off"
                                        class="input rounded w-100 mb-1" id="pax_name">
                                    <label class="user-label ">PAX NAME</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="row">
                                    <div class="col">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="input rounded w-100" id="currency">
                                                <option selected value="EURO">EURO</option>
                                                <option value="USD">USD</option>
                                                <option value="GBP">GBP</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="input-group">
                                            <input type="text" name="text" autocomplete="off"
                                                class="input rounded  mb-1 w-100" id="amount">
                                            <label class="user-label ">AMOUNT</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 mt-4">

                                <div class="input-group">
                                    <input type="text" name="text" autocomplete="off"
                                        class="input rounded  mb-1" id="pnr">
                                    <label class="user-label ">PNR</label>
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"   id="fop">
                                        <option value="Cash">Cash</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Invoive">Invoive</option>
                                    </select>
                                    <label class="user-label">FOP</label>
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 mt-4">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"   id="service_type">
                                        <option value="TKT/EMD - NEW">TKT/EMD - NEW</option>
                                        <option value="TKT/EMD - REISSUE">TKT/EMD - REISSUE</option>
                                        <option value="DATE CHANGE">DATE CHANGE</option>
                                        <option value="XSBG">XSBG</option>
                                        <option value="EXST">EXST</option>
                                    </select>
                                    <label class="user-label">SERVICE TYPE</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack">
                            <div class="d-flex mt-4">
                                <button class="submitButton w-100px" onclick="dsr_save()">Save Changes</button>
                            </div>
                        </div>
                    </div>

                    <?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_21_07_2024\partials\dsr_bottom.blade.php ENDPATH**/ ?>