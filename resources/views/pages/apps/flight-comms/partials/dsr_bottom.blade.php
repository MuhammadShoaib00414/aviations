<div class="tab-pane fade bg-color-white editable_div" id="dsr" role="tabpanel">
    <div class="row mt-2">
        <div class="col-lg-2 col-sm-6 mt-2 ">
            <div class="">
                <div class="input-group">
                    <select type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50 h-25px" data-control="select2"
                    id="flight_no">
                    <option value="" disabled selected>Select flight no</option>
                    @foreach ($flightNbr as $flight)
                    <option value="{{ $flight->id }}">
                        {{ $flight->flight_info }}
                    </option>
                    @endforeach
                </select>
                <label class="user-label ">FLT No</label>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6  mt-2">
            <div class="input-group ">
                <input class="datepicker input rounded border border-dark border-opacity-50 h-25px" id="date">
                <label class="user-label ">DATE</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6  mt-2">
            <div class="input-group ">
                <input class="datepicker input rounded border border-dark border-opacity-50 h-25px" id="doi">
                <label class="user-label ">DOI</label>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt-2">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50 w-100 h-25px" id="pax_name">
                <label class="user-label ">PAX NAME</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-2">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50 h-25px" data-control="select2"
                    id="service_type">
                    <option value=""  disabled selected>Select Service Type</option>
                    <option value="TKT/EMD - NEW">TKT/EMD - NEW</option>
                    <option value="TKT/EMD - REISSUE">TKT/EMD - REISSUE</option>
                    <option value="DATE CHANGE">DATE CHANGE</option>
                    <option value="XSBG">XSBG</option>
                    <option value="EXST">EXST</option>
                </select>
                <label class="user-label">SERVICE TYPE</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-6">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50 w-100 h-25px"
                    data-control="select2" id="currency">
                    <option value="" disabled selected>Select currency</option>
                    <option value="EURO">EUR</option>
                    <option value="USD">USD</option>
                    <option value="GBP">GBP</option>
                </select>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-6">
            <div class="input-group">
                <input type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50  mb-1 w-100 h-25px"
                    id="amount">
                <label class="user-label ">AMOUNT</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 mt-6">
    
            <div class="input-group">
                <input type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50  mb-1 h-25px" id="pnr">
                <label class="user-label ">PNR</label>
            </div>
    
        </div>
        <div class="col-lg-2 col-sm-6 mt-6">
            <div class="input-group">
                <select type="text" name="text" autocomplete="off"
                    class="input rounded border border-dark border-opacity-50 h-25px" data-control="select2"
                    id="fop">
                    <option value="" disabled selected>Select FOP</option>
                    <option value="Cash">Cash</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Invoive">Invoice</option>
                </select>
                <label class="user-label">FOP</label>
            </div>
        </div>
    </div>
        @can('DSR Edit')
            <div class="d-flex mt-4 justify-content-end">
                <button class="submitButton submitButton-green saveChangesBtn me-0 w-100px float-end" onclick="dsr_save()">Save
                    Changes</button>
            </div>
        @endcan
</div>

<script>
    $(document).ready(function() {
        $('#flight_no').select2({});

        $('#currency').select2({

        });

        $('#fop').select2({

        });

        $('#service_type').select2({

        });

    });


    $(".datepicker").datetimepicker({
        format: 'd-M-Y',
        closeOnDateSelect: true,
        timepicker: false,
    });
</script>
