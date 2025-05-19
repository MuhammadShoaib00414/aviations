
        <div class="modal-header darkbluebg text-white py-0 px-2">
            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                Add Flight No
            </h5>

            <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                aria-label="Close">
                <span class="fs-3 pt-0" aria-hidden="true">×</span>
            </button>
        </div>

        <form action="{{ route('add_flight_no') }}" id="edit_add_flight_no_form" method="POST">

            <div class="modal-body py-4">
                <div class="row">
                    <input type="hidden" name="airline_id" id="addFlightNo_airline_id" value="{{$airline_id}}">
                    <div class="col-sm-12 d-flex mt-2">
                        <label class=" w-200px"> Flight No <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="rounded input required" id="flight_info"
                                name="flight_info">
                            <div class="text-danger" id="error_flight_info"></div>
                        </div>
                    </div>


                    <div class="col-sm-12 d-flex mt-2">
                        <label class="w-200px">From <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="input rounded h-25px fs-8 required"
                                   id="departure_airport"
                                   placeholder="Enter ICAO or IATA code">
                            <input type="hidden" id="departure_id" name="departure_airport_id">
                            <div class="text-danger" id="error_departure_airport_id"></div>
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-2">
                        <label class=" w-200px">To <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="input rounded h-25px fs-8 required"
                                   id="arrival_airport"
                                   placeholder="Enter ICAO or IATA code">
                            <input type="hidden" id="arrival_id" name="arrival_airport_id">
                            <div class="text-danger" id="error_arrival_airport_id"></div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer py-1">
                <div class=" d-flex mt-4">
                    <button type="submit" class="submitButton">Add</button>
                    <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                        data-bs-dismiss="modal" aria-label="Close">Back</button>
                </div>
            </div>
        </form>

        <script>

            $(document).ready(function () {
                $('#departure_airport').on('change', function () {
                    var query = $(this).val().trim(); // Get input value

                    if (query === '') {
                        return; // Stop if input is empty
                    }

                    $.ajax({
                        url: '/search-airport', // API Route
                        type: 'GET',
                        data: { query: query },
                        success: function (response) {
                            if (response && response.icao_code && response.iata_code) {
                                $('#departure_airport').val(response.icao_code + " | " + response.iata_code);
                                $('#departure_id').val(response.id); // Assign ID to hidden field
                            } else {
                                alert('Airport Not Found');
                                $('#departure_airport').val(''); // Clear input field
                                $('#departure_id').val(''); // Clear hidden field
                            }
                        },
                        error: function () {
                            alert('Error fetching airport data');
                        }
                    });
                });

                $('#arrival_airport').on('change', function () {
                    var query = $(this).val().trim(); // Get input value

                    if (query === '') {
                        return; // Stop if input is empty
                    }

                    $.ajax({
                        url: '/search-airport', // API Route
                        type: 'GET',
                        data: { query: query },
                        success: function (response) {
                            if (response && response.icao_code && response.iata_code) {
                                $('#arrival_airport').val(response.icao_code + " | " + response.iata_code);
                                $('#arrival_id').val(response.id); // Assign ID to hidden field
                            } else {
                                alert('Airport Not Found');
                                $('#arrival_airport').val(''); // Clear input field
                                $('#arrival_id').val(''); // Clear hidden field
                            }
                        },
                        error: function () {
                            alert('Error fetching airport data');
                        }
                    });
                });
            });



        </script>
