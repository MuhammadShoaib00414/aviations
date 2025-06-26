<div class="row">
    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="name">Name</label>
        <div class="input-group">
            <input type="text" name="name" id="name" autocomplete="off" class="input rounded" value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="iata_code">IATA</label>
        <div class="input-group">
            <input type="text" name="iata_code" id="iata_code" oninput="IATAData(this)" autocomplete="off"
                class="input rounded" value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="icao_code">ICAO</label>
        <div class="input-group">
            <input type="text" name="icao_code" id="icao_code" oninput="ICAOData(this)" autocomplete="off"
                class="input rounded" value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="local_code">LID</label>
        <div class="input-group">
            <input type="text" name="local_code" id="local_code" oninput="LIDData(this)" autocomplete="off" class="input rounded"
                value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="elevation_ft">Elevation</label>
        <div class="input-group">
            <input type="text" name="elevation_ft" id="elevation_ft" autocomplete="off" class="input rounded"
                value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="country_id">Country</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false"
                data-placeholder="Select Country" data-allow-clear="true" id="country_id" name="country_id">
                <option value=""></option>
                @foreach ($countries as $k => $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="city">City</label>
        <div class="input-group">
            <input type="text" name="city" id="city" autocomplete="off" class="input rounded" value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="latitude">Latitude</label>
        <div class="input-group">
            <input type="text" name="latitude" id="latitude" autocomplete="off" class="input rounded"
                value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="longitude">Longitude</label>
        <div class="input-group">
            <input type="text" name="longitude" id="longitude" autocomplete="off" class="input rounded"
                value="">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-200px" for="timezone_id">Time-zone</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false"
                data-placeholder="Select Time-zone" data-allow-clear="true" id="timezone_id" name="timezone_id">
                <option value=""></option>
                @foreach ($timezones as $k => $timezone)
                    <option value="{{ $timezone->id }}">{{ $timezone->timezone }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row newAirports3" style="margin:0px;padding: 0px;">
        <div class="col-sm-12 d-flex mt-6">

            <label class="w-200px t-lable">Terminal:</label>
            <div class="input-group ps-3">
                <input type="text" name="terminals[]" autocomplete="off" class="input rounded h-25px terminals3"
                    value="">
            </div>
            <div class="d-flex mt-1">
                <a href="javascript:void(0)" class="button ms-1 border-0 bg-transparent addMoreTerminal "
                    style="margin-top: -2px;" fdprocessedid="r7bcqs">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                            stroke-width="1.5"></path>
                        <path d="M8 12H16" stroke-width="1.5"></path>
                        <path d="M12 16V8" stroke-width="1.5"></path>
                    </svg>
                </a>
                <button class="button border-0 bg-transparent px-0 removeTerminal3 ps-1 mt-n1" fdprocessedid="n7b3is">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>



    <div class="col-sm-12 d-flex mt-6">
        <label class="w-175px" for="handling_airport">Handling Airport</label>
        <div class="input-group ps-5">
            <input type="checkbox" name="handling_airport" id="handling_airport" autocomplete="off"
                class="input rounded w-15px h-20px" value="1">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-6">
        <label class="w-175px" for="operated">Operated</label>
        <div class="input-group ps-5">
            <input type="checkbox" name="operated" id="operated" autocomplete="off"
                class="input rounded w-15px h-20px" value="1">
        </div>
    </div>


    <div class="col-sm-12 d-flex mt-6">
        <label class="w-175px" for="flight_watch">Flight Watch</label>
        <div class="input-group ps-5">
            <input type="checkbox" name="flight_watch" id="flight_watch" autocomplete="off"
                class="input rounded w-15px h-20px" value="1">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-175px" for="email_hub">Email Hub</label>
        <div class="input-group ps-5">
            <input type="checkbox" name="email_hub" id="email_hub" autocomplete="off"
                class="input rounded w-15px h-20px" value="1">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-6">
        <label class="w-175px" for="stop_emails">Stop Email Forwarding</label>
        <div class="input-group ps-5">
            <input type="checkbox" name="stop_emails" id="stop_emails" autocomplete="off"
                class="input rounded w-15px h-20px" value="1">
        </div>
    </div>
</div>

<script>
    function ICAOData(inputElement) {
        let cleanVal = inputElement.value
            .replace(/[^A-Za-z]/g, '')
            .toUpperCase()
            .substring(0, 4);
        inputElement.value = cleanVal;
    }

    function IATAData(inputElement) {
        let cleanVal = inputElement.value
            .replace(/[^A-Za-z]/g, '')
            .toUpperCase()
            .substring(0, 3);
        inputElement.value = cleanVal;
    }
    function LIDData(inputElement) {
        let cleanVal = inputElement.value
            .replace(/[^A-Za-z0-9]/g, '')
            .toUpperCase()
            .substring(0, 4);
        inputElement.value = cleanVal;
    }
</script>
