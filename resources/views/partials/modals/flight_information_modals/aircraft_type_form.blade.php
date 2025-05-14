
<form action="{{ route('add_aircraft_type') }}" id="addAircraftTypeFIForm" method="POST">
    <div class="modal-header darkbluebg text-white py-0 px-2">
        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
            Add A/C Type
        </h5>

        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
            aria-label="Close">
            <span class="fs-3 pt-0" aria-hidden="true">×</span>
        </button>
    </div>
    <div class="modal-body py-4">
        <div class="row">
            <input type="hidden" value="{{$airline_id}}" id="addAircraftType_airline_id" name="airline_id">

            <div class="col-sm-12 d-flex mt-4">
                <label class=" w-175px">A/C Type</label>
                <div class="input-group ms-6">

                    <select class="input rounded h-25px fs-8 required" data-control="select2"
                        data-close-on-select="true"
                        style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                        data-placeholder="Select Aircraft Type"
                        id="aircraft_type" name="aircraft_type">
                        <option value=""></option>
                        @foreach ($master_aircraftTypes as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->iata_name }}-{{ $item->icao }}</option>
                        @endforeach
                    </select>
                    <div class="text-danger" id="error_aircraft_type"></div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer py-1">
        <div class=" d-flex mt-4">
            <button type="submit" class="submitButton lh-lg text-center">Add</button>
            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                data-bs-dismiss="modal" aria-label="Close">Back</button>
        </div>
    </div>
</form>
