<div class="row">
    <input type="hidden" name="id" value="{{$flight_type->id}}">
    <div class="col-sm-12 d-flex mt-0">
        <label class="w-175px" for="code">Code</label>
        <div class="input-group">
            <input type="text" class="rounded input" id="e_code" name="code" value="{{$flight_type->code}}">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="name">Name</label>
        <div class="input-group">
            <input type="text" class="rounded input" name="name" id="e_name" value="{{$flight_type->name}}">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="description">Description</label>
        <div class="input-group">
            <input type="text" class="rounded input" name="description" id="e_description" value="{{$flight_type->description}}">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="application">Application</label>
        <div class="input-group">
            <input type="text" class="rounded input" name="application" id="e_application" value="{{$flight_type->application}}">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="content">Content</label>
        <div class="input-group">
            <input type="text" class="rounded input" name="content" id="e_content" value="{{$flight_type->content}}">
        </div>
    </div>
</div>
