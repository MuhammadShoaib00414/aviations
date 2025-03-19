{{-- Aircraft Type--}}
<div class="row ps-5 mb-2" data-air-parent-id="parent-0">

    <input type="hidden" name="parent_id[]" value="parent-0">

    <div class="col-lg-2 mt-3">
        <div class="input-group">
            <select name="aircraft_type_id[0][]" multiple id="aircraft_type_id"
                    class="select2 input rounded aircraft_type_id">
                <option value="select-all">Select All</option>
                @if (isset($aircraft_types) && count($aircraft_types) > 0)
                    @foreach ($aircraft_types as $aircraft_type)
                        <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}
                        </option>
                    @endforeach
                @endif
            </select>
            <label class="user-label aircraft_type">A/C Type</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="aircraft_staff_req[]" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="aircraft_staff_minimum[]" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3">
        <div class=" d-flex">
            <label class="w-115px">Report Time</label>
            <input type="number" min="0" name="aircraft_report_time[]" id=""
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center aircraft-report-container">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                       name="aircraft_report_type[]" id="aircraft_report_type_a" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="aircraft_report_type_a">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 aircraft_report_type_radio">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="aircraft_report_type[]" id="aircraft_report_type_b" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="aircraft_report_type_b">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
        <div class=" d-flex">
            <label class="w-115px">Release Time</label>
            <input type="number" min="0" name="aircraft_release_time[]" id=""
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center aircraft-release-container">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                       name="aircraft_release_type[]" id="aircraft_release_type_a" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="aircraft_release_type_a">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                       name="aircraft_release_type[]" id="aircraft_release_type_b" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="aircraft_release_type_b">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 w-150px">
        <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
            <button type="button"
                    class="button  px-2  border-0 bg-transparent addMoreAircraftTypeBtn"
                    fdprocessedid="n74smr">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path
                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
            <button type="button" class="button border-0 bg-transparent px-0 removeAircraftTypeBtn"
                    fdprocessedid="dkuuqn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                </svg>
            </button>
            <button class="submitButton my-0 text-nowrap addMoreAircrafChildBtn"
                    aria-expanded="false" type="button">Config</button>
        </div>
    </div>
</div>
{{-- Child Data --}}
{{--                    <div id="aircraftOwnChildContainerData"></div>--}}

<div class="aircraftChildContainer" data-air-parent-id="parent-0"></div>

{{--End Child Data--}}

{{--Child Row--}}
<div id="aircraftChildContainer"></div>
{{--Child Data--}}

{{--Body Type --}}
<div class="row mt-5">
    <div class="col-12 ps-0">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" name="type"
                   id="body_type" value="Body Type">
            <label class="serviceHeading fs-5 bg-transparent mt-1 h-100" for="body_type">Body
                Type</label>
        </div>
    </div>
</div>

{{--Wide Body--}}
<div class="row ps-5">
    <div class="col-lg-2 mt-3">
        <div class="d-flex align-items-center">
            <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                   id="wide_body" value="Wide Body">
            <span class="fs-7 ms-2 bg-transparent text-dark" for="wide_body">Wide Body</span>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="wb_staff_require" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="wb_staff_minimum" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3">
        <div class=" d-flex">
            <label class="w-115px">Report Time</label>
            <input type="number" min="0" name="wb_report_time" id=""
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="wd_report_type" id="wd_report_type" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="wd_report_type">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="wd_report_type" id="wd_report_type_a" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="wd_report_type_a">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
        <div class=" d-flex">
            <label class="w-115px">Release Time</label>
            <input type="number" min="0" name="wd_release_time" id="wd_release_time"
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="wd_release_type" id="wd_release_time_a" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="wd_release_time_a">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="wd_release_type" id="wd_release_time_b" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="wd_release_time_b">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 w-150px">
        <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
            <button class="submitButton my-0 text-nowrap w-60px addMoreWideBodyBtn" aria-expanded="false"
                    type="button">Config
            </button>
        </div>
    </div>
</div>

<div id="wideBodyChildContainer"></div>

{{--End Wide Body--}}



{{-- Narrow Body--}}
<div class="row mt-3 ps-5">
    <div class="col-lg-2 col-sm-6 mt-3">
        <div class="d-flex align-items-center">
            <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                   id="narrow_body" value="Narrow Body">
            <span class="fs-7 ms-2 bg-transparent text-dark" for="narrow_body">Narrow
                                    Body</span>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="nb_staff_require" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="nb_staff_minimum" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3">
        <div class=" d-flex">
            <label class="w-115px">Report Time</label>
            <input type="number" min="0" name="nb_report_time" id="nb_report_time"
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="nb_report_type" id="nb_report_type" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="nb_report_type">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="nb_report_type" id="nd_report_type_a" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="nd_report_type_a">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
        <div class=" d-flex">
            <label class="w-115px">Release Time</label>
            <input type="number" min="0" name="nb_release_time" id="nb_release_time"
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="nb_release_type" id="nb_release_time_b" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="nb_release_time_b">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                       name="nb_release_type" id="nb_release_time_a" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="nb_release_time_a">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 w-150px">
        <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
            <button class="submitButton my-0 text-nowrap w-60px addMoreNarrowBodyBtn"
                    type="button">Config</button>
        </div>
    </div>
</div>

<div id="narrowBodyChildContainer"></div>

{{-- End Body Type --}}


{{-- Booked Load --}}
<div class="row mt-5">
    <div class="col-3 px-0 mt-2">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" name="type"
                   id="booked_load" value="Booked Load">
            <label class="serviceHeading fs-5 bg-transparent mt-1 h-100"
                   for="booked_load">Booked
                Load</label>
        </div>
    </div>
</div>
<div class="row ps-5 mb-2" data-parent-id="parent_0">
    {{-- Set Id --}}
    <input type="hidden" name="parent_ids[]" value="parent_0">

    <div class="col-lg-2 col-sm-6 mt-3">
        <div class="input-group">
            <input type="number" name="passengers[]" autocomplete="off"
                   class="input rounded" value="" min="0">
            <label class="user-label">No of Booked Passengers</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="book_staff_req[]" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-1 mt-3 w-115px">
        <div class="input-group">
            <input type="number" min="0" name="book_staff_minimum[]" autocomplete="off"
                   class="input rounded h-25px" value="">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3">
        <div class=" d-flex">
            <label class="w-115px">Report Time</label>
            <input type="number" min="0" name="book_report_time[]" id=""
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center book-report-container">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                       name="book_report_type[]" id="book_report_type" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="book_report_type">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                       name="book_report_type[]" id="book_report_type_a" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="book_report_type_a">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
        <div class=" d-flex">
            <label class="w-115px">Release Time</label>
            <input type="number" min="0" name="book_release_time[]" id="book_release_time"
                   autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-50px">
            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </a>
        </div>
        <div class="optionss mt-2 align-items-center book-release-container">
            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                       name="book_release_type[]" id="book_release_type" value="Before Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                       for="book_release_type">Before Arrival</label>
            </div>
            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                       name="book_release_type[]" id="book_release_type_a" value="After Arrival">
                <label class="form-check-label bg-transparent serviceLabel w-75px"
                       for="book_release_type_a">After Arrival</label>
            </div>
        </div>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 w-150px">
        <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
            <button type="button"
                    class="button  px-2  border-0 bg-transparent addMoreBookedLoadBtn"
                    fdprocessedid="n74smr">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path
                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
            <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoad"
                    fdprocessedid="dkuuqn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                </svg>
            </button>
            <button class="submitButton my-0 text-nowrap addMoreBookedLoadChildBtn" aria-expanded="false"
                    type="button">Config</button>
        </div>
    </div>
</div>

{{--Booked Load Child--}}
{{--                    <div class="bookedLoadChildContainer" data-parent="parent_initial" id="bookedLoadChildContainerData"></div>--}}

<div class="bookedLoadChildContainer" data-parent-id="parent_0"></div>



<div id="bookedLoadContainer"></div>


{{--End Booked Load--}}
</div>


<script>

    if (isset($request->passengers) && count($request->passengers) > 0) {

        for ($i = 0; $i < count($request->passengers); $i++) {

            // Find child data related to this parent
            $parentId = $request->parent_ids[$i] ?? null;
            $childData = [];
            $servicesData = [];

            if (!empty($request->book_child_data)) {
                foreach ($request->book_child_data as $child) {
                    if ($child['parentId'] === $parentId) {
                        $childData[] = [
                            'staff_req' => $child['staffRequired'] ?? 0,
                            'report_time'    => $child['reportTime'] ?? 0,
                            'report_type'    => $child['reportType'] ?? '',
                            'release_time'   => $child['releaseTime'] ?? 0,
                            'release_type'   => $child['releaseType'] ?? '',
                    ];
                    }
                }
                $servicesData['Booked Load'] = $childData;


            }

            // Determine if the parent has children
            $hasChild = !empty($childData) ? 1 : 0;

            $ass_new_data = [
                'airline_sla_id'    =>  $sla->id,
                'effective_from'    =>  $ass->effective_from,
                'effective_to'      =>  $ass->effective_to,
                'name'              =>  $ass->name,
                'abbr'              =>  $ass->abbr,
                'enabled'           =>  $ass->enabled,
                'position'          =>  $ass->position,
                'include_all_stations' => $ass->include_all_stations,
                'turnaround_service' => $ass->turnaround_service,
                'turn_staff_req'    =>  $ass->turn_staff_req,
                'turn_staff_min'    =>  $ass->turn_staff_min,
                'turn_report_time'  =>  $ass->turn_report_time,
                'turn_report_time_check' => $ass->turn_report_time_check,
                'turn_release_time' =>  $ass->turn_release_time,
                'turn_release_time_check' => $ass->turn_release_time_check,
                'departure_service' =>  $ass->departure_service,
                'dep_staff_req'     =>  $ass->dep_staff_req,
                'dep_staff_min'     =>  $ass->dep_staff_min,
                'dep_report_time'   =>  $ass->dep_report_time,
                'dep_report_time_check' => $ass->dep_report_time_check,
                'dep_release_time'  =>  $ass->dep_release_time,
                'dep_release_time_check' => $ass->dep_release_time_check,
                'arrival_service'   =>  $ass->arrival_service,
                'arr_staff_req'     =>  $ass->arr_staff_req,
                'arr_staff_min'     =>  $ass->arr_staff_min,
                'arr_report_time'   =>  $ass->arr_report_time,
                'arr_report_time_check' => $ass->arr_report_time_check,
                'arr_release_time'  =>  $ass->arr_release_time,
                'arr_release_time_check' => $ass->arr_release_time_check,
                'type'              =>  $type,
                'has_child'         =>  $hasChild,
                'child_service_data' => json_encode($servicesData),
        ];

            if ($ass->turnaround_service == 1) {
                $ass_new_data['turn_staff_req']     = $request->book_staff_require[$i] ?? 0;
                $ass_new_data['turn_staff_min']     = $request->book_staff_minimum[$i] ?? 0;
                $ass_new_data['turn_report_time']   = $request->book_report_time[$i] ?? 0;
                $ass_new_data['turn_report_type']   = $request->book_report_type[$i] ?? '';
                $ass_new_data['turn_release_time']  = $request->book_release_time[$i] ?? 0;
                $ass_new_data['turn_release_type']  = $request->book_release_type[$i] ?? '';
            } elseif ($ass->departure_service == 1) {
                $ass_new_data['dep_staff_req'] = $request->book_staff_require[$i] ?? 0;
                $ass_new_data['dep_staff_min'] = $request->book_staff_minimum[$i] ?? 0;
                $ass_new_data['dep_report_time'] = $request->book_report_time[$i] ?? 0;
                $ass_new_data['dep_report_type'] = $request->book_report_type[$i] ?? '';
                $ass_new_data['dep_release_time'] = $request->book_release_time[$i] ?? 0;
                $ass_new_data['dep_release_type'] = $request->book_release_type[$i] ?? '';
            } elseif ($ass->arrival_service == 1) {
                $ass_new_data['arr_staff_req'] = $request->book_staff_require[$i] ?? 0;
                $ass_new_data['arr_staff_min'] = $request->book_staff_minimum[$i] ?? 0;
                $ass_new_data['arr_report_time'] = $request->book_report_time[$i] ?? 0;
                $ass_new_data['arr_report_type'] = $request->book_report_type[$i] ?? '';
                $ass_new_data['arr_release_time'] = $request->book_release_time[$i] ?? 0;
                $ass_new_data['arr_release_type'] = $request->book_release_type[$i] ?? '';
            }

            $ass_new = AirlineSlaService::create($ass_new_data);

            if (!empty($request->passengers[$i])) {
                $data = [
                    'airline_sla_service_id' => $ass_new->id,
                    'type'                   => $type,
                    'passengers'             => $request->passengers[$i],
                    'staff_required'         => $request->book_staff_require[$i] ?? 0,
                    'staff_minimum'          => $request->book_staff_minimum[$i] ?? 0,
                    'created_by_id'          => Auth::user()->id ?? 0,
            ];
                AirlineSlaServiceConfig::create($data);
            }
        }
    }
</script>
