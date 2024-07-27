<div class="tab-pane fade bg-color-white editable_div" id="occ" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col d-flex">
                                <label class="pe-3">DATE</label>
                                <div class="input-group mb-4">
                                    <input class="input rounded h-25px w-150px" type="date"
                                        value="<?php echo e(date('Y-m-d')); ?>" id="date">
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off"
                                    class="input rounded"  id="airline">
                                    <option value=" ">Select</option>
                                </select>
                                <label class="user-label">Select Airline</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded"  id="airport">
                                        <option value=" ">Select</option>
                                    </select>
                                    <label class="user-label">Select Airport</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                        id="type_departure_arrival">
                                        <option selected>DEPARTUE</option>
                                        <option>ARRIVAL</option>
                                        <option>ALL</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="input-group mb-4">
                                    <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="5"
                                        id="broadcast_message"></textarea>
                                    <label class="user-label">Broadcast Message</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="d-flex  float-end">
                                <button class="submitButton w-100px" onclick="occ_save()">Save
                                    Changes</button>
                            </div>
                        </div>
                    </div><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms_21_07_2024\partials\occ_bottom.blade.php ENDPATH**/ ?>