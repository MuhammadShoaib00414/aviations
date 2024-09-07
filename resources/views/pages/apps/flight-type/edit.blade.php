<div class="row">
    <input type="hidden" name="id" value="{{$flight_type->id}}">
    <div class="col-sm-12 d-flex mt-0">
        <label class="w-175px" for="name">Name</label>
        <div class="input-group">
            <input type="text" class="rounded input" name="name" id="e_name" value="{{$flight_type->name}}">
        </div>
    </div>
    
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="code">Code</label>
        <div class="input-group">
            <input type="text" class="rounded input" id="e_code" name="code" value="{{$flight_type->code}}">
        </div>
    </div>
   
</div>