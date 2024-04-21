<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Create Flight Schedule
    @endsection

    <div class="row">
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Flight Number</label>
            <div class="input-group ">
                <select type="text" class="input rounded w-200px">
                    <option selected disabled>Select Flight Number</option>
                    <option value="1">Flight Number 1</option>
                    <option value="2">Flight Number 2</option>
                    <option value="3">Flight Number 3</option>
                    <option value="4">Flight Number 4</option>
                </select>
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Add Flight Number</label>
            <div class="input-group w-25px">
                <input required="" type="checkbox" name="text" id="toggleInputButton"  autocomplete="off" class="input rounded h-20px w-20px"
                    value="">
            </div>

        </div>
        <div id="toggleInput">
            <div class="row">
                <div class="col-sm-8 d-flex mt-4">
                    <label class=" w-150px text-danger">New Flight Number</label>
                    <div class="input-group">
                        <input type="text" required="" name="text" autocomplete="off" class="input rounded flatpickr-input w-200px" readonly="readonly">
                    </div>

                </div>
            </div>
            <div class="col-sm-3 d-flex mt-4">
                <label class=" w-125px text-danger">From</label>
                <div class="input-group me-4 ms-2">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-125px"
                        value="">
                </div>
                <label class=" w-125px text-danger">To</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-125px"
                        value="">
                </div>

            </div>

        </div>



        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Effective Date</label>
            <div class="input-group">
                <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                    value="">
            </div>

        </div>

        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Discontinue Date</label>
            <div class="input-group">
                <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                    value="">
            </div>

        </div>

        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Frequency</label>
            <div class="input-group">
                <select type="text" class="input rounded w-200px">
                    <option selected disabled>Select Flight Number</option>
                    <option value="1">Flight Number 1</option>
                    <option value="2">Flight Number 2</option>
                    <option value="3">Flight Number 3</option>
                    <option value="4">Flight Number 4</option>
                </select>
            </div>

        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Departure Time</label>
            <div class="input-group ">
                <input type="text"required="" name="text"
                                                    autocomplete="off" class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
            </div>

        </div>

        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Arrival Time</label>
            <div class="input-group">
                <input type="text"required="" name="text"
                autocomplete="off" class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
            </div>

        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Aircraft Type</label>
            <div class="input-group ">
                <select type="text" class="input rounded w-200px">
                    <option selected disabled>Select Aircraft Type</option>
                    <option value="1">Flight Number 1</option>
                    <option value="2">Flight Number 2</option>
                    <option value="3">Flight Number 3</option>
                    <option value="4">Flight Number 4</option>
                </select>
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-150px">Aircraft</label>
            <div class="input-group ">
                <select type="text" class="input rounded w-200px">
                    <option selected disabled>Select Aircraft</option>
                    <option value="1">Flight Number 1</option>
                    <option value="2">Flight Number 2</option>
                    <option value="3">Flight Number 3</option>
                    <option value="4">Flight Number 4</option>
                </select>
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4 ps-3">
            <button class="submitButton">Create</button>
        </div>
    </div>
    @push('scripts')

    <script type="text/javascript">
       $(document).ready(function() {
        $("#toggleInput").hide();

        $("#toggleInputButton").click(function() {
            $("#toggleInput").slideToggle(500);
        });
    });
        $(".kt_datepicker_8").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
        });

    </script>
    @endpush
</x-default-layout>
