<input type="hidden" name="airline_sla_service_id" id="airline_sla_service_id">
<div class="row mt-5">
    <div class="col-12 ps-0">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" name="type" id="ac_type" value="A/C Type">
            <label class="serviceHeading fs-5 bg-transparent mt-1" for="ac_type">A/C Type</label>
        </div>
    </div>
</div>

<div class="row ps-6 mb-2">
    <div class="col-lg-3 px-0">
        <div class="input-group">
            <select class="input rounded aircraft_type_id" data-control="select2" data-close-on-select="false"
                data-placeholder="Select" data-allow-clear="true" id="aircraft_type_id"
                multiple="multiple" name="aircraft_type_id[0][]">
                @if(isset($aircraft_types) && count($aircraft_types) > 0)
                    @foreach($aircraft_types AS $aircraft_type)
                        <option value="{{$aircraft_type->id}}">{{$aircraft_type->name}}</option>
                    @endforeach
                @endif
            </select>
        
            <label class="user-label aircraft_type">A/C Type</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" min="0" name="staff_required[]" autocomplete="off" class="input rounded" value="">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" min="0" name="staff_minimum[]" autocomplete="off" class="input rounded" value="">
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
            <input class="h-15px w-15px form-check-input" type="radio" name="type" id="body_type" value="Body Type">
            <label class="serviceHeading fs-5 bg-transparent mt-1"
                for="body_type">Body Type</label>
        </div>
    </div>
</div>
<div class="row ps-6">
    <div class="col-lg-3 px-0 d-flex">
        <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
            id="wide_body" value="Wide Body">
        <span class="fs-8 ms-2" for="wide_body">Wide Body</span>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="wb_staff_required" autocomplete="off" class="input rounded" value="" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="wb_staff_minimum" autocomplete="off" class="input rounded" value="" min="0">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
</div>
<div class="row mt-3 ps-6">
    <div class="col-lg-3 px-0 d-flex">
        <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
            id="narrow_body" value="Narrow Body">
        <span class="fs-8 ms-2" for="narrow_body">Narrow Body</span>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="nb_staff_required" autocomplete="off" class="input rounded" value="" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="nb_staff_minimum" autocomplete="off" class="input rounded" value="" min="0">
            <label class="user-label">Staff Minimum</label>
        </div>
    </div>
</div>
<div class="row mt-5">
    <div class="col-3 px-0 mt-2">
        <div class=" d-flex">
            <input class="h-15px w-15px form-check-input" type="radio" name="type" id="booked_load" value="Booked Load">
            <label class="serviceHeading fs-5 bg-transparent mt-1" for="booked_load">Booked Load</label>
        </div>
    </div>
</div>
<div class="row ps-6 mb-2">
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="passengers[]" autocomplete="off" class="input rounded"
                value="" min="0">
            <label class="user-label">Passengers</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="p_staff_required[]" autocomplete="off" class="input rounded" value="" min="0">
            <label class="user-label">Staff Required</label>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="input-group">
            <input type="number" name="p_staff_minimum[]" autocomplete="off" class="input rounded" value="" min="0">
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