
        <div class="modal-header darkbluebg text-white py-0 px-2">
            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                Add Flight No
            </h5>

            <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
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
                        <label class=" w-200px">From <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="input rounded h-25px fs-8 required" data-control="select2"
                                data-close-on-select="true"
                                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                                data-placeholder="Select Airport" 
                                id="departure_airport_id" name="departure_airport_id">
                                <option value=""></option>
                                @if(isset($airport) && count($airport) > 0)
                                    @foreach ($airport as $item)
                                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                            {{ $item->iata_code }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="text-danger" id="error_departure_airport_id"></div>
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-2">
                        <label class=" w-200px">To <span class="text-danger">*</span></label>
                        <div class="input-group">

                            <select class="input rounded h-25px fs-8 required" data-control="select2"
                                data-close-on-select="true"
                                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                                data-placeholder="Select Airport"
                                id="arrival_airport_id" name="arrival_airport_id">
                                <option value=""></option>
                                @if(isset($airport) && count($airport) > 0)
                                    @foreach ($airport as $item)
                                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                            {{ $item->iata_code }}</option>
                                    @endforeach
                                @endif
                            </select>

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
