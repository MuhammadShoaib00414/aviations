<div class="tab-pane fade bg-color-white editable_div" id="dsr" role="tabpanel">
                        <div class="row mt-2">
                            <div class="col-lg-12 col-sm-6 px-2 ">
                                <div class="table-heading-conf fw-semibold ps-2">
                                    Flight No.
                                </div>
                                <div class="d-flex">
                                    <div class="input-group">
                                        <select type="text" name="text" autocomplete="off"
                                                class="input rounded w-lg-25" data-control="select2" id="flight_no">
                                            <option value="" disabled selected >Select flight no</option>
                                             @foreach($flightNbr as $flight)
                                                <option value="{{$flight->id}}">
                                                    {{$flight->flight_info}}
                                                </option>
                                             @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mt-1">
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-5">DOI</label>
                                <div class="input-group ">
                                    <input class="datepicker input rounded h-25px"
                                         id="doi">
                                </div>
                            </div>
                            <div class="col-2 displayNone">

                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex mt-2">
                                <label class="pe-3">DATE</label>
                                <div class="input-group ">
                                    <input class="datepicker input rounded h-25px"
                                         id="date">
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
                                                class="input rounded w-100" data-control="select2" id="currency">
                                                <option value="" disabled selected>Select currency</option>
                                                <option  value="EURO">EUR</option>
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
                                        class="input rounded" data-control="select2" id="fop">
                                        <option value="" disabled selected>Select FOP</option>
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
                                        class="input rounded" data-control="select2" id="service_type">
                                        <option disabled selected>Select Service Type</option>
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
                                <button class="submitButton submitButton-green saveChangesBtn w-100px" onclick="dsr_save()">Save Changes</button>
                            </div>
                        </div>
                    </div>

<script>
    $(document).ready(function() {
        $('#flight_no').select2({
        });

        $('#currency').select2({

        });

        $('#fop').select2({

        });

        $('#service_type').select2({

        });

    });


    $(".datepicker").datetimepicker({
        format:'d-M-Y',
        closeOnDateSelect: true,
        timepicker:false,
    });


</script>

