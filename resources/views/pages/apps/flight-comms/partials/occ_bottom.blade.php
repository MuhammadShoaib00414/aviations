<style>
    #ms-list-3 button,
    #ms-list-2 button {
        width: 100% !important;
    }
</style>


<div class="tab-pane fade bg-color-white editable_div" id="occ" role="tabpanel">
    <div class="row mt-2">

                            <input type="hidden" id="occ_web" value="web" />


                            <div class="col-lg-2 col-sm-6 d-flex">
                                <label class="pe-3">From</label>
                                <div class="input-group mb-4">
                                    <input class="datepicker input rounded h-25px border border-dark border-opacity-50"
                                           id="occ_from">
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 d-flex">
                                <label class="pe-3">To</label>
                                <div class="input-group mb-4">
                                    <input class="datepicker input rounded h-25px border border-dark border-opacity-50"
                                           id="occ_to">
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 ">
                                <div class="input-group mb-4">
                                    <select class="input rounded h-25px" id="occ_airline_id" name="airline_ids"
                                            data-control="select2">
                                        <option value="" disabled selected>Select</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" class="airline-option"
                                                    data-icao="{{ $airline->icao }}"
                                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                                <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                            </option>
{{--                                            <option value="{{ $airline->id }}">--}}
{{--                                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}--}}
{{--                                            </option>--}}
                                        @endforeach
                                    </select>

                <label class="user-label">Select Airline</label>
            </div>
        </div>

        <div class="col-lg-2 col-sm-6 ">
            <div class="input-group mb-4">
                <select class="input rounded h-25px multiselect border border-dark border-opacity-50"
                    id="occ_flight_no_id" name="flight_no_id[]" multiple>


                </select>

                <label class="user-label">Select Flight Number</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 ">
            <div class="input-group mb-4">
                <select class="input rounded h-25px multiselect border border-dark border-opacity-50"
                    id="occ_airport_id" name="airport_ids[]"  data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true" multiple>

                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" data-icao=" {{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                            {{ $airport->iata_code }} | {{ $airport->icao_code }}
                        </option>
{{--                        <option value="{{ $airport->id }}">--}}
{{--                            {{ $airport->iata_code }} | {{ $airport->icao_code }}--}}
{{--                        </option>--}}
                    @endforeach
                </select>
                <label class="user-label">Select Airport</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 ">
            <div class="input-group mb-4">
                <select type="text" name="text" autocomplete="off" class="input rounded h-25px"
                    data-control="select2" id="occ_type">
                    <option value="" disabled selected>Select</option>
                    <option value="departure">DEPARTURE</option>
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
                <textarea type="text" name="text" autocomplete="off" class="input rounded" rows="5" id="broadcast_message"></textarea>
                <label class="user-label">Broadcast Message</label>
            </div>
        </div>
    </div>
    <div class="row">
        @can('Flight Comms OCC Edit')
            <div class="d-flex justify-content-end">
                <button class="submitButton saveChangesBtn submitButton-green me-0 me-0 w-100px float-end" onclick="occ_save()">Save
                    Changes</button>
            </div>
        @endcan

    </div>
</div>


<script>
    $(document).ready(function() {

        $('#occ_airline_id').select2({
            dropdownAutoWidth: true,
            templateResult: formatAirlineOption,
            templateSelection: formatAirlineOption,
        });

        function formatAirlineOption(option) {
            if (!option.id) {
                return option.text;
            }
            if (option.text === "select all") {
                var $option = $('<div class="airline-option">Select All</div>');
            } else {
                var $option = $(
                    '<div class="airline-option">' +
                    '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                    '</span> | ' +
                    '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                    option.text.split('|')[2].trim() +
                    '</div>'
                );
            }
            return $option;
        }

        $('#occ_flight_no_id').multiselect({
            columns: 1,
            texts: {
                placeholder: 'Select',
                search: 'Search'
            },
            width: '100%',
            search: true, // Enable search
            selectAll: true // Enable "Select All" option
        });

        // $('#occ_airport_id').multiselect({
        //     columns: 1,
        //     texts: {
        //         placeholder: 'Select',
        //         search: 'Search'
        //     },
        //     width: '100%',
        //     search: true, // Enable search
        //     selectAll: true // Enable "Select All" option
        // });

        // Initialize the multiselect for Airport

        $('#occ_airport_id').select2({
            dropdownAutoWidth: true,
            templateResult: formatAirportOption,
            templateSelection: formatAirportSelection,
            closeOnSelect: false
        });

        function formatAirportOption(option) {
            if (!option.id) {
                return option.text;
            }
            if (option.text === "Select All") {
                return $('<div class="airport-option">Select All</div>');
            } else {
                return $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                    '</span> | ' +
                    '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                    '</div>'
                );
            }
        }


        function formatAirportSelection(option) {
            if (!option.id) {
                return option.text;
            }
            if (option.text === "Select All") {
                return "Select All";
            } else {
                return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
            }
        }


        $('#occ_airport_id').on('select2:select', function(e) {
            const selectedValue = e.params.data.id;
            const $select = $(this);
            if (selectedValue === "select-all") {

                $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                    true);
                $select.trigger('change');
                $select.select2("close");
            }
        });


        $('#occ_airport_id').on('change', function() {
            const $select = $(this);
            const allOptions = $select.find('option:not([value="select-all"])');
            const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
            const allSelected = selectedOptions === allOptions.length;

            if (allSelected) {
                $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
            } else {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

            if (anyOptionUnselected) {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            if (selectedOptions > 0) {
                $select.next('span.select2').find('ul').html(
                    `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                );
            } else {
                $select.next('span.select2').find('ul').html('');
            }
        });

        $('#occ_type').select2({});

        $(document).on("change", "#occ_airline_id", function() {
            var airline_id = $(this).val();
            var request;
            var requestData = {
                type: "GET",
                dataType: "JSON",
                url: baseUrl + "/get-flight-number-by-airline",
                data: {
                    "airline_id": airline_id
                }
            };

            request = $.ajax(requestData);
            request.done(function(response) {
                if (response && response.length) {
                    $('#occ_flight_no_id').empty();

                    response.forEach(function(flight) {
                        let flightInfo = flight.flight_info; // Process as needed

                        let option = $('<option>', {
                            value: flight.id,
                            text: flightInfo
                        });

                        $('#occ_flight_no_id').append(option);
                    });


                    $('#occ_flight_no_id').multiselect('reload');
                }
            });
            request.fail(function(jqXHR, textStatus) {
                console.log(textStatus);
            });
        });


    });


    $(".datepicker").datetimepicker({
        format: 'd-M-Y',
        closeOnDateSelect: true,
        timepicker: false,
    });
</script>
