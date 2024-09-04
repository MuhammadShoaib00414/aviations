<div class="row">
                    
        <div class="col-sm-12 d-flex mt-4">
            <input type="hidden" id="airline_id" name="airline_id" value="{{ $airlineId }}">
            <label class="w-175px">Location</label>

            <div class="input-group w-100">
                <select id="locationMultiselect" class="form-control" multiple="multiple">
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">
                            {{ $location->iata_code . '-' . $location->icao_code }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-sm-12 d-flex mt-4" id="nameDiv">
            <label class="w-175px">Name</label>
            <div class="input-group">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                    value="" id="library_name">
            </div>
        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Abbr</label>
            <div class="input-group">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                    value="" id="library_abbr">
            </div>

        </div>
        <div class="col-sm-12 d-flex mt-4">
            <label class="w-175px">Folder</label>
            <div class="input-group">
                
                <select class="form-select input rounded" id="folder_id"
                    style="padding: 0.075rem 1.5rem 0.375rem 0.75rem;">
                    <option value="">Select a folder</option>
                    @foreach ($folders ?? [] as $folder)
                        <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                    @endforeach
                </select>

            </div>
        </div>
        <div class="col-sm-12 d-flex">
            {{-- <input type="hidden" id="airline_id" name="airline_id" value=""> --}}
            <input type="hidden" id="library_id" name="library_id" value="">
        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">New Folder</label>
            <div class="input-group">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                    value="" id="new_folder">
            </div>
        </div>
        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Type</label>
            <div class="input-group">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                    value="" id="type">
            </div>

        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Issue Date</label>
            <div class="input-group">
                <input required="" name="text" autocomplete="off" class="input rounded " value=""
                    id="issue_date">
            </div>

        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Effective Date</label>
            <div class="input-group">
                <input required="" name="text" autocomplete="off" class="input rounded " value=""
                    id="effective_date">
            </div>

        </div>
        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-125px">Read & Sign</label>
            <div class="input-group ms-6 w-25px">
                <input required="" type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                    class="input rounded w-20px h-20px" value="">
            </div>

        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Edition No</label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                    value="" id="edition">
            </div>

        </div>

        <div class="col-sm-12 d-flex mt-4">
            <label class=" w-175px">Details / Notes</label>
            <div class="input-group">
                <textarea required="" name="text" autocomplete="off" class="input rounded "
                    id="details"></textarea>
            </div>

        </div>
    </div>