@php
    $staff_required = "";
    $staff_minimum = "";

    $wb_checked = 0;
    $wb_staff_required = "";
    $wb_staff_minimum = "";
    $nb_checked = 0;
    $nb_staff_required = "";
    $nb_staff_minimum = "";

    $passengers = "";
    $p_staff_required = "";
    $p_staff_minimum = "";

    $aircraft_type_ids  =   [];
    if($ass->type == "A/C Type"){
        $aircraft_type_ids = $airlineSlaServiceConfigs->pluck('aircraft_type_id')->toArray();
        if($ass->arrival_service == 1){
            $staff_required =   $ass->arr_staff_req;
            $staff_minimum  =   $ass->arr_staff_min;
        } elseif($ass->departure_service == 1){
            $staff_required =   $ass->dep_staff_req;
            $staff_minimum  =   $ass->dep_staff_min;
        } elseif($ass->turnaround_service == 1){
            $staff_required =   $ass->turn_staff_req;
            $staff_minimum  =   $ass->turn_staff_min;
        }
    } elseif($ass->type == "Body Type"){
        if(isset($airlineSlaServiceConfigs) && count($airlineSlaServiceConfigs) > 0){
            foreach($airlineSlaServiceConfigs AS $airlineSlaServiceConfig){
                if($airlineSlaServiceConfig->body_type == "Wide Body"){
                    $wb_checked = 1;
                    $wb_staff_required = $airlineSlaServiceConfig->staff_required;
                    $wb_staff_minimum = $airlineSlaServiceConfig->staff_minimum;
                } elseif($airlineSlaServiceConfig->body_type == "Narrow Body") {
                    $nb_checked = 1;
                    $nb_staff_required = $airlineSlaServiceConfig->staff_required;
                    $nb_staff_minimum = $airlineSlaServiceConfig->staff_minimum;
                }
            }
        }
    } elseif($ass->type == "Booked Load"){
        if(isset($airlineSlaServiceConfigs) && count($airlineSlaServiceConfigs) > 0){
            foreach($airlineSlaServiceConfigs AS $airlineSlaServiceConfig){
                $passengers = $airlineSlaServiceConfig->passengers;
                $p_staff_required = $airlineSlaServiceConfig->staff_required;
                $p_staff_minimum = $airlineSlaServiceConfig->staff_minimum;
            }
        }
    }

@endphp
<input type="hidden" name="airline_sla_service_id" id="e_airline_sla_service_id" value="{{$ass->id}}">
@csrf
<div class="row mt-5">
    <div class="col-12 ps-0">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" {{($ass->type == 'A/C Type')?'checked':''}} name="type" id="e_ac_type" value="A/C Type">
            <label class="serviceHeading fs-5 bg-transparent mt-1" for="e_ac_type">A/C Type</label>
        </div>
    </div>
</div>

<div class="row ps-6 mb-2">
    <div class="col-lg-3 px-0">
        <div class="input-group">
            <div class="input-group">
                <select name="aircraft_type_id[0][]" multiple id="e_aircraft_type_id" class="form-control select2">
                    <option value="select-all">Select All</option>
                    @if (isset($aircraft_types) && count($aircraft_types) > 0)
                        @foreach ($aircraft_types as $aircraft_type)
                            <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}</option>
                        @endforeach
                    @endif
                </select>
            <label class="user-label aircraft_type">A/C Type</label>
            </div>

        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" min="0" name="staff_required[]" autocomplete="off" class="input rounded" value="{{$staff_required}}">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" min="0" name="staff_minimum[]" autocomplete="off" class="input rounded" value="{{$staff_minimum}}">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-2 px-0 d-flex">
        <button type="button" class="button  px-2  border-0 bg-transparent aircraft_type_add_more">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                    stroke-width="1.5"></path>
                <path d="M8 12H16" stroke-width="1.5"></path>
                <path d="M12 16V8" stroke-width="1.5"></path>
            </svg>
        </button>
        <button type="button" class="button border-0 bg-transparent px-0 aircraft_type_remove">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
            </svg>
        </button>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12 ps-0">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio"  name="type" id="e_body_type" value="Body Type" {{($ass->type == 'Body Type')?'checked':''}}>
            <label class="serviceHeading fs-5 bg-transparent mt-1"
                for="e_body_type">Body Type</label>
        </div>
    </div>
</div>
<div class="row ps-6">
    <div class="col-lg-3 px-0 d-flex">
        <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
            id="e_wide_body" value="Wide Body" {{$wb_checked?'checked':''}}>
        <label class="fs-6 ms-2 mt-2 bg-transparent text-dark" for="e_wide_body">Wide Body</label>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="wb_staff_required" autocomplete="off" class="input rounded" value="{{$wb_staff_required}}" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="wb_staff_minimum" autocomplete="off" class="input rounded" value="{{$wb_staff_minimum}}" min="0">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
</div>
<div class="row mt-3 ps-6">
    <div class="col-lg-3 px-0 d-flex">
        <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
            id="e_narrow_body" value="Narrow Body" {{$nb_checked?'checked':''}}>
        <label class="fs-6 ms-2 mt-2 bg-transparent text-dark" for="e_narrow_body">Narrow Body</label>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="nb_staff_required" autocomplete="off" class="input rounded" value="{{$nb_staff_required}}" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="nb_staff_minimum" autocomplete="off" class="input rounded" value="{{$nb_staff_minimum}}" min="0">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-3 px-0 mt-2">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" {{($ass->type == 'Booked Load')?'checked':''}} name="type" id="e_booked_load" value="Booked Load">
            <label class="serviceHeading fs-5 bg-transparent mt-1" for="e_booked_load">Booked Load</label>
        </div>
    </div>
</div>
<div class="row ps-6 mb-2">
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="passengers[]" autocomplete="off" class="input rounded"
                value="{{$passengers}}" min="0">
            <label class="user-label">Passengers</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="p_staff_required[]" autocomplete="off" class="input rounded" value="{{$p_staff_required}}" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="p_staff_minimum[]" autocomplete="off" class="input rounded" value="{{$p_staff_minimum}}" min="0">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
    <div class="col-2 px-0 d-flex">
        <button type="button" class="button  px-2  border-0 bg-transparent addMoreBookedLoad" fdprocessedid="n74smr">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                <path
                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                    stroke-width="1.5"></path>
                <path d="M8 12H16" stroke-width="1.5"></path>
                <path d="M12 16V8" stroke-width="1.5"></path>
            </svg>
        </button>
        <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoad" fdprocessedid="dkuuqn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
            </svg>
        </button>
    </div>
</div>
<script>
    $('.select2').select2({
        placeholder: "Select Aircraft Types", // Placeholder text
        allowClear: true, // Allow clearing selected options
        width: '100%' // Set width to 100%
    });
    $('#e_aircraft_type_id').on('change', function() {
        const $select = $(this);
        const selectedValues = $select.val() || [];

        if (selectedValues.includes("select-all")) {
            // If "Select All" is selected, select all other options
            $select.find('option').prop('selected', true);
        } else {
            // If any option is deselected, make sure "Select All" is also deselected
            $select.find('option[value="select-all"]').prop('selected', false);
        }

        // Trigger Select2 update
        $select.trigger('change.select2');
    });

    $('#e_aircraft_type_id').on('change', function() {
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
    </script>
