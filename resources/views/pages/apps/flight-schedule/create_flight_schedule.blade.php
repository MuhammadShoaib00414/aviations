<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Create Flight Schedule
    @endsection
    <form method="POST" action="{{ route('occ.saveFlightSchedule') }}">
        @csrf
        <div class="row">
            <input type="hidden" name="import_flight_schedule_id" value="{{ $id }}">
            <input type="hidden" name="airline_id" value="{{ \Request::get('airline_id') }}">

            <div class="col-sm-8 d-flex mt-4">

                <label class="w-150px" for="flight_number_id">Flight Number</label>
                <div class="input-group w-200px">
                    <select class="form-select w-200px" data-control="select2" data-close-on-select="false"
                        data-placeholder="Select Flight" data-allow-clear="true" id="flight_number_id"
                        name="flight_number_id[]" multiple="multiple">
                        @if (isset($flight_numbers) && count($flight_numbers) > 0)
                            @foreach ($flight_numbers as $flight_number)
                                <option value="{{ $flight_number->id }}">{{ $flight_number->flight_info }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>


            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px">Add Flight Number</label>
                <div class="input-group w-25px">
                    <input type="checkbox" name="create_flight" id="toggleInputButton" autocomplete="off"
                        class="input rounded h-20px w-20px" value="">
                </div>
            </div>

            <div id="toggleInput">
                <div class="row">
                    <div class="col-sm-8 d-flex mt-4">
                        <label class=" w-150px text-danger">New Flight Number</label>
                        <div class="input-group w-200px">
                            <input type="text" name="new_flight_number" autocomplete="off"
                                class="input rounded flatpickr-input w-200px">
                        </div>
                    </div>
                </div>

                <div class="col-sm-3 d-flex mt-4">
                    <label class="w-125px text-danger" for="departure_airport">Dept Airport</label>
                    <div class="input-group me-4 ms-2">
                        <input type="text" name="departure_airport" class="input rounded w-200px">
                    </div>

                    <label class="w-125px text-danger" for="arrival_airport">Arr Airport</label>
                    <div class="input-group w-200px">
                        <input type="text" name="arrival_airport" class="input rounded w-200px">
                    </div>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="from_date">Effective Date</label>
                <div class="input-group w-200px">
                    <input required="" type="date" name="from_date" autocomplete="off"
                        class="input rounded w-200px" value="">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="to_date">Discontinue Date</label>
                <div class="input-group w-200px">
                    <input required="" type="date" name="to_date" autocomplete="off" class="input rounded w-200px"
                        value="">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="schedule_days">Frequency</label>
                <div class="input-group w-200px">
                    <select name="schedule_days[]" required class="form-select w-200px" data-control="select2"
                        data-close-on-select="false" data-placeholder="Select Frequency" data-allow-clear="true"
                        multiple>
                        @for ($i = 1; $i <= 7; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="departure_time">Departure Time</label>
                <div class="input-group w-200px">
                    <input type="text" required="" name="departure_time" autocomplete="off"
                        class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="arrival_time">Arrival Time</label>
                <div class="input-group w-200px">
                    <input type="text" required="" name="arrival_time" autocomplete="off"
                        class="input rounded flatpickr-input  kt_datepicker_8 w-200px">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class="w-150px" for="aircraft_type_id">Aircraft Type</label>
                <div class="input-group w-200px">
                    <select name="aircraft_type_id" class="input rounded w-200px">
                        <option selected disabled value="">Select Aircraft Type</option>
                        @if (isset($aircraft_types) && count($aircraft_types) > 0)
                            @foreach ($aircraft_types as $aircraft_type)
                                <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>


            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-150px" form="aircraft_id">Aircraft</label>
                <div class="input-group w-200px">
                    <select name="aircraft_id" class="input rounded w-200px">
                        <option selected disabled value="">Select Aircraft</option>
                        @if (isset($aircrafts) && count($aircrafts) > 0)
                            @foreach ($aircrafts as $aircraft)
                                <option value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center ms-0">Save <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </form>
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
