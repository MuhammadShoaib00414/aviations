<div class="tab-pane fade bg-color-white editable_div active  show" id="trc" role="tabpanel">
                        <div class="d-flex flex-stack">
                            <div class="d-flex align-items-center me-2">
                                <div class="row mt-1 px-1">
                                    <div class="col-lg-2 col-sm-6 px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Flight No.
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select class="input rounded h-25px fs-8 ps-0" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select Flight No" data-allow-clear="true"
                                                    id="flight_number" name="flight_number">

                                                    <?php $__currentLoopData = $flight_numbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                                            $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                                            // $flight_info = substr($flight->flight_info, 2);
                                                        ?>

                                                        <option
                                                            <?php echo e($flight_details['flight']['flight_info'] == $flight->id ? 'selected' : ''); ?>

                                                            value="<?php echo e($flight->id); ?>">
                                                            <?php echo e($flight_details['flight']['flight_info'] . ' ' . $airport_detail); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Callsign
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" value="<?php echo e($flight_details['flight']['call_sign']); ?>">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Date
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px"
                                                value='<?php echo e($flight_details['scheduled_departure_date'] ?? ''); ?>'>
                                        </div>
                                    </div>
                                    <div class="col px-2 ">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C Type
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">

                                                <select class="input rounded h-25px fs-8" data-control="select2"
                                                    data-close-on-select="false" data-placeholder="Select A/C Type" data-allow-clear="true"
                                                    id="aircraft_type_id">
                                                    <option disabled selected>Select A/C Type</option>

                                                    <?php $__currentLoopData = $aircraftTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraftType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option
                                                            <?php echo e($aircraftType->id == $flight_details['aircraft_type_id'] ? 'selected' : ''); ?>

                                                            value="<?php echo e($aircraftType->id); ?>">
                                                            <?php echo e($aircraftType->icao); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            A/C REGN
                                        </div>
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <select required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded h-25px fs-8">
                                                    <option disabled selected>A/C REGN</option>

                                                    <?php $__currentLoopData = $aircrafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aircraft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option <?php echo e($aircraft->id == $flight_details['aircraft_id'] ? 'selected' : ''); ?>

                                                            value="<?php echo e($aircraft->id); ?>">
                                                            <?php echo e($aircraft->name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Gate
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="gate_trc"
                                                value="<?php echo e($flight_details['flight']['gate']); ?>">
                                        </div>
                                    </div>
                                    <div class="col px-2">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Stand
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="stand_trc">
                                        </div>
                                    </div>
                                    <div class="col ps-2 pe-0">
                                        <div class="table-heading-conf fw-semibold ps-2">
                                            Baggage Belt
                                        </div>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded fs-8 h-25px" id="baggage_belt_trc">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-12 col-sm-6 ">
                                <div class="tables-structure d-flex justify-content-around tabLowerTrc1 min-h-100px py-3 mx-0">
                                    <table class=" tabLowerTrc2 float-start w-100">
                                        <tbody>
                                            <tr>
                                                <td class=" border border-0 w-100px">
                                                    TRC</td>
                                                <td class="tabLowerTrc4trc">
                                                    <div class="input-group pe-2">
                                                        <input type="text" name="text" autocomplete="off" class="input rounded"
                                                            id="name">
                                                        <label class="user-label">Name</label>
                                                    </div>
                                                </td>
                                                <td class="tabLowerTrc4trc">
                                                    <div class="input-group">
                                                        <input type="text" name="text" autocomplete="off" class="input rounded"
                                                            id="mobile">
                                                        <label class="user-label">Moblie No</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr >
                                                <td class=" border border-0 w-100px mt-4">
                                                    TRC RMKS</td>
                                                <td class="tabLowerTrc4trc " colspan="2">
                                                    <textarea type="text" name="text" autocomplete="off" class="input rounded mt-4" rows="2" id="remarks"></textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="row justify-content-between trcTableMain">
                            <div class="col-lg-6 col-sm-12">
                                <table class="inline-table ms-lg-1 w-100">
                                    <thead>
                                        <tr>
                                            <th colspan="10" class="table-heading-conf border-bottom py-0 border-dark fw-semibold"> A/C
                                                & Fuel Data</th>
                                        </tr>
                                        <tr class="h-25px">
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                        <tr>

                                            <td class="fs-9 text-dark">CREW</td>
                                            <td class="border-0 text-center">
                                                <input type="input" value="<?php echo e($flight_details['flight']['crew']); ?>" name="text"
                                                    autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    id="crew">
                                            </td>
                                            <td class="fs-9 text-dark">PANTRY</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->pantry ?? null); ?>" id="pantry">
                                            </td>
                                            <td class="fs-9 text-dark">DOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->dow ?? null); ?>" id="dow">
                                            </td>
                                            <td class="fs-9 text-dark">DOI</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->doi_trc ?? null); ?>" id="doi_trc">
                                            </td>


                                        </tr>

                                        <tr>
                                            <td class="fs-9 text-dark">MTOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->mtow ?? null); ?>" id="mtow">
                                            </td>
                                            <td class="fs-9 text-dark">RTOW</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->rtow ?? null); ?>" id="rtow">
                                            </td>
                                            <td class="fs-9 text-dark">E.E.T.</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->eet ?? null); ?>" id="eet">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-9 text-dark text-nowrap">BLOCK FUEL</td>
                                            <td class="text-center">
                                                <?php
                                                    $taxi = isset($flight_details['flight']['trcs']['taxi']) ? floatval($flight_details['flight']['trcs']['taxi']) : '-';
                                                    $tof_fuel = isset($flight_details['flight']['trcs']['tof_fuel']) ? floatval($flight_details['flight']['trcs']['tof_fuel']) : '-';
                                                    if (is_numeric($taxi) && is_numeric($tof_fuel)) {
                                                        $block = $taxi + $tof_fuel;
                                                    } else {
                                                        $block = '-';
                                                    }
                                                ?>
                                                <input type="text" disabled name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($block); ?>" id="block">
                                            </td>
                                            <td class="fs-9 text-dark text-nowrap ">TAXI </td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->taxi ?? null); ?>" id="taxi">
                                            </td>
                                            <td class="fs-9 text-dark text-nowrap ">TOF </td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->tof_fuel ?? null); ?>" id="tof_fuel">
                                            </td>
                                            <td class="fs-9 text-dark">TRIP</td>
                                            <td class="border-0 text-center">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                                    value="<?php echo e($trc->trip ?? null); ?>" id="trip">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td class="fs-9 text-dark">CAPTAIN</td>
                                            <td class="border-0 text-center px-1" colspan="7">
                                                <input type="input" value="" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1  fs-8"
                                                    id="captain">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-3 col-sm-12">
                                <div class="d-flex flex-column">
                                    <table class="">
                                        <thead>
                                            <tr>
                                                <th colspan="5" class="table-heading-conf border-bottom border-dark fw-bold">
                                                    TOTAL ONBOARD
                                                </th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                                $total_value = 0;
                                                $total_bags = 0;
                                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                                        $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                                                        $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                                                        $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                                                        $total_bags += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                                                    }
                                                }
                                                $total_value += is_numeric($flight_details['flight']['pax_a_actual']) ? $flight_details['flight']['pax_a_actual'] : 0;
                                                $total_value += is_numeric($flight_details['flight']['pax_c_actual']) ? $flight_details['flight']['pax_c_actual'] : 0;
                                                $total_value += is_numeric($flight_details['flight']['pax_w_actual']) ? $flight_details['flight']['pax_w_actual'] : 0;
                                                $total_value += is_numeric($flight_details['flight']['pax_y_actual']) ? $flight_details['flight']['pax_y_actual'] : 0;
                                                $total_bags += is_numeric($flight_details['flight']['baggage_pcs']) ? $flight_details['flight']['baggage_pcs'] : 0;

                                                $total_value_inf = 0;
                                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                        $total_value_inf += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                                                    }
                                                }
                                                $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual']) ? $flight_details['flight']['pax_inf_actual'] : 0;
                                            ?>
                                            <tr>
                                                <td class="d-flex pt-6 fs-2 fw-bolder text-danger ps-5">
                                                    <?php if($flight_details['airline']['flag_mvt_ldm'] == 1): ?>
                                                        PAX &nbsp; &nbsp;:
                                                        <?php echo e($flight_details['flight']['pax_mvt_total']); ?> +
                                                        <?php echo e($total_value_inf); ?> INF
                                                    <?php else: ?>
                                                        <?php if($total_value == 0 and $total_value_inf == 0): ?>
                                                        <?php else: ?>
                                                            PAX &nbsp; &nbsp;:
                                                            <?php echo e($total_value); ?>

                                                            <?php if($total_value_inf > 0): ?>
                                                                + <?php echo e($total_value_inf); ?> INF
                                                            <?php else: ?>
                                                                + 0 INF
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="d-flex pt-2 fs-2 fw-bolder text-danger ps-5">
                                                    <?php if($total_bags != 0): ?>
                                                        BAGS : <?php echo e($total_bags); ?> PCs
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack mt-5">

                            <div class="d-flex align-items-center mx-2">



                                <div class="d-flex flex-stack">

                                    <div class="d-flex align-items-center me-2">


                                        <div class="row mt-3">

                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="dest">
                                                    <label class="user-label">DEST</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="pos_2">
                                                        <option>11</option>
                                                        <option>12</option>
                                                        <option>13</option>
                                                        <option>14</option>
                                                        <option>21</option>
                                                        <option>22</option>
                                                        <option>23</option>
                                                        <option>31</option>
                                                        <option>32</option>
                                                        <option>33</option>
                                                        <option>41</option>
                                                        <option>42</option>
                                                        <option>43</option>
                                                        <option>5</option>
                                                        <option>51</option>
                                                        <option>52</option>
                                                        <option>53</option>
                                                    </select>
                                                    <label class="user-label">POS</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="lr">
                                                        <option>L</option>
                                                        <option>R</option>
                                                    </select>
                                                    <label class="user-label">L/R</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="content">
                                                        <option>B</option>
                                                        <option>C</option>
                                                        <option>M</option>
                                                        <option>E</option>
                                                        <option>B/C</option>
                                                        <option>B/M</option>
                                                        <option>B/F</option>
                                                        <option>B/C/M</option>
                                                        <option>B/C/M/E</option>
                                                        <option>C/M</option>
                                                        <option>C/E</option>
                                                        <option>C/M/E</option>
                                                        <option>M/E</option>
                                                    </select>
                                                    <label class="user-label">CONTENT</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="uld_id">
                                                        <option></option>
                                                    </select>
                                                    <label class="user-label">ULD ID</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="owner">
                                                    <label class="user-label">OWNER</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="pcs">
                                                    <label class="user-label">PCS</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="wt">
                                                    <label class="user-label">WT</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="vr">
                                                        <option>0</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                        <option>3</option>
                                                        <option>4</option>
                                                    </select>
                                                    <label class="user-label">VR</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="noctoc">
                                                    <label class="user-label">NOTOC</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <div class="input-group">
                                                    <input type="text" name="text" autocomplete="off" class="input rounded"
                                                        id="details">
                                                    <label class="user-label">DETAILS</label>
                                                </div>
                                            </div>
                                            <div class="col px-1">
                                                <button class="button ms-1 border-0 bg-transparent">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button border-0 bg-transparent px-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-stackmb-2 mt-5">

                            <div class="d-flex">
                                <div class="row">
                                    <div class="col-md-5 pe-0">
                                        <label class="control-label w-125px">Remove
                                            Position:</label>
                                    </div>
                                    <div class="col-md-6 ps-0 d-flex">
                                        <input type="text" name="text" autocomplete="off" class="input rounded h-25px">
                                        <button class="button ms-1 border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent px-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-stack">
                            <div class="d-flex">
                                <button class="submitButton w-100px ms-0" onclick="trc_save()">Save Changes</button>
                            </div>
                        </div>
                    </div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-comms\partials\trc_bottom.blade.php ENDPATH**/ ?>