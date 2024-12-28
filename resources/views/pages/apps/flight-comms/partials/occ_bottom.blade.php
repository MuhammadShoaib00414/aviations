
<div class="tab-pane fade bg-color-white editable_div" id="occ" role="tabpanel">
                        <div class="row mt-2">
{{--                            <div class="col d-flex">--}}
{{--                                <label class="pe-3">DATE</label>--}}
{{--                                <div class="input-group mb-4">--}}
{{--                                    <input class="datepicker input rounded h-25px"--}}
{{--                                           id="occ_date">--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col d-flex">
                                <label class="pe-3">From</label>
                                <div class="input-group mb-4">
                                    <input class="datepicker input rounded h-25px"
                                           id="occ_from">
                                </div>
                            </div>
                            <div class="col d-flex">
                                <label class="pe-3">To</label>
                                <div class="input-group mb-4">
                                    <input class="datepicker input rounded h-25px"
                                           id="occ_to">
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select class="input rounded h-25px multiselect" id="occ_airline_id" name="airline_ids[]"
                                            multiple>

                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}">
                                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <label class="user-label">Select Airline</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select class="input rounded h-25px multiselect" id="occ_airport_id" name="airport_ids[]"
                                            multiple>

                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">
                                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label class="user-label">Select Airport</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="input-group mb-4">
                                    <select type="text" name="text" autocomplete="off" class="input rounded"
                                            data-control="select2" id="occ_type">
                                        <option value="" disabled selected>Select</option>
                                        <option value="departure" >DEPARTURE</option>
                                        <option value="arrival">ARRIVAL</option>
                                        <option value="all">ALL</option>
                                    </select>
                                    <label class="user-label">Type</label>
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
                    </div>


<script>

    $(document).ready(function() {

        $('#occ_airline_id').multiselect({
            columns: 1,
            texts: {
                placeholder: 'Select',
                search: 'Search'
            },
            width: '100%',
            search: true, // Enable search
            selectAll: true // Enable "Select All" option
        });

        $('#occ_airport_id').multiselect({
            columns: 1,
            texts: {
                placeholder: 'Select',
                search: 'Search'
            },
            width: '100%',
            search: true, // Enable search
            selectAll: true // Enable "Select All" option
        });

        $('#occ_type').select2({
        });




    });


    $(".datepicker").datetimepicker({
        format:'d-M-Y',
        closeOnDateSelect: true,
        timepicker:false,
    });
</script>
