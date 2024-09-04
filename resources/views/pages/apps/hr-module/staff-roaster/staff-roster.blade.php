<x-default-layout>

    @section('title')
        Staff Roster
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="container-fluid">
        <div class="main-logo mt-6">
            <img alt="Logo" src="assets/media/logo/logo_client.png" class="h-60px">

        </div>
        <hr>
        <ul class="nav nav-tabs nav-line-tabs mt-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#Roster"
                    class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                    Roster
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                    role="tab" aria-selected="false" href="#TrainingsandOfficeDuties" data-bs-toggle="tab"
                    tabindex="-1">
                    Trainings and Office Duties
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                    role="tab" aria-selected="false" href="#LoadAndPublish" data-bs-toggle="tab" tabindex="-1">
                    Load And Publish
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active " id="Roster" role="tabpanel" aria-labelledby="flightsTab-tab">
                <form id="generateReportForm">
                    @csrf
                    <div class="row mt-4">
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airport
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-25px" name="airport_id" required>
                                    <option value="">Select Airport</option>
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                           {{$airport->icao_code}} | {{ $airport->iata_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airline
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-20px select2" name="airline_ids[]" multiple required>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}">
                                            {{ $airline->iata }}  | {{ $airline->icao }} |   {{ $airline->name }}


                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
                                From
                            </div>
                            <div class="input-group">
                                <input required type="text" name="from_date" autocomplete="off"
                                    class="input rounded h-25px current_date datepicker">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
                                To
                            </div>
                            <div class="input-group">
                                <input required type="text" name="to_date" autocomplete="off"
                                    class="input rounded h-25px current_date datepicker">
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-2" type="radio" name="time_zone"
                                    value="UTC" checked>
                                <p class="form-check-label text-dark fs-6 ms-2 mt-2" for="flexRadioDefault2">
                                    UTC
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="" role="group" aria-label="Basic example">
                                <button type="button" class="submitButton" id="generateReportButton">Generate</button>
                                <button type="button" class="submitButton submitButton-green">Save</button>
                                <button type="button" class="submitButton submitButton-red">Reset</button>
                            </div>
                        </div>
                        {{-- <div class="col-lg-3 col-sm-6">
                            <div class="" role="group" aria-label="Basic example">
                                <button type="button" id="generateReportButton" class="btn btn-primary">Generate</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </div> --}}
                    </div>
                </form>
                <div id="reportResults" class="mt-4"></div>
                <hr>
                <div class="row">
                    <div class="col-lg-2 col-sm-6">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                            Type
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="form-check d-flex">
                            <input class="form-check-input h-20px w-20px mt-1" type="radio" name="flexRadioDefault2"
                                id="flexRadioDefault2">
                            <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexRadioDefault2">
                                Auto Roster
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="form-check d-flex">
                            <input class="form-check-input h-20px w-20px mt-1" type="radio"
                                name="flexRadioDefault2" id="flexRadioDefault2">
                            <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexRadioDefault2">
                                Manual Roster
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="form-check d-flex">
                            <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value=""
                                id="flexCheckDefault4">
                            <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexCheckDefault4">
                                Include Rostered Staff
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-2 col-sm-6">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                            Staff Setting
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <label class="w-150px mt-1">Max Hours</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded w-200px h-25px" value="" id="name">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <label class="w-150px mt-1">Min Hours</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded w-200px h-25px" value="" id="name">
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 d-flex">
                        <label class="w-200px mt-1">Min Rest Time</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded w-200px h-25px" value="" id="name">
                        </div>
                    </div>
                </div>
                <div class="row mt-6">
                    <div class="col-lg-2 col-sm-6">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                            Other Setting
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <div class="form-check d-flex">
                            <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value=""
                                id="flexCheckDefault5">
                            <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexCheckDefault5">
                                Airport License Check
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <div class="form-check d-flex">
                            <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value=""
                                id="flexCheckDefault6">
                            <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexCheckDefault6">
                                Airline License Check
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-2 col-sm-6">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                            Manual Staff Assignment
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <label class="w-150px mt-1">Date</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded w-200px h-25px" value="" id="name">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <label class="w-100px mt-1">Flights</label>
                        <div class="input-group w-200px">
                            <select autocomplete="off" class="input rounded w-200px h-25px">

                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 d-flex">
                        <div class="mt-n2" role="group" aria-label="Basic example">
                            <button type="button" class="submitButton submitButton-yellow w-100px">Load
                                Flights</button>
                            <button type="button" class="submitButton submitButton-green w-100px">Add
                                Flights</button>
                            <button type="button" class="submitButton ">Add all</button>
                            <button  id="saveReportButton"  class="submitButton w-100px">Save Changes</button>
                            {{-- <button type="button" class="submitButton w-100px" id="saveReportButton">Save Changes</button> --}}

                        </div>
                    </div>
                </div>
                <hr>
                <div class="flights-content px-3">
                    <div id="loader" style="display:none;text-align: center;">
                        <img src="https://media0.giphy.com/media/y1ZBcOGOOtlpC/200w.gif?cid=82a1493b7y99egos9cm4yks2287tujcyx51sgri7dhhvmzy1&ep=v1_gifs_related&rid=200w.gif&ct=g" alt="">
                    </div>
                    <div id="reportResult">
                        @include('pages.apps.hr-module.staff-roaster.partial.flights-service')
                    </div>




                </div>
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                            role="tab" aria-selected="false" href="#Charts" data-bs-toggle="tab"
                            tabindex="-1">
                            Charts
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#StaffList" data-bs-toggle="tab"
                            tabindex="-1">
                            Staff List
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#StaffNotAvailable" data-bs-toggle="tab"
                            tabindex="-1">
                            Staff Not Available
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#Flights" data-bs-toggle="tab"
                            tabindex="-1">
                            Flights
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#Settings" data-bs-toggle="tab"
                            tabindex="-1">
                            Settings
                            <span class="underline"></span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade  " id="Charts" role="tabpanel" aria-labelledby="flightsTab-tab">
                    </div>
                    <div class="tab-pane fade  " id="StaffList" role="tabpanel" aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-top">
                            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                                <thead class="">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th nowrap="nowrap" class="px-5">Details</th>
                                        <th class="w-75">Roster</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Miguel
                                                        Gael
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            4
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>60%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 60%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0 ">
                                                                <div
                                                                    class="data-table table-responsive align-top toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-25.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Daniel
                                                        Théo
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            3
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>50%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 50%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">
                                                        Julie Alvin
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            4
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>72%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 72%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-15.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Bautista Dyllan
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            3
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>72%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 72%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-14.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">
                                                        Mateo Juan
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            2
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>15%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 15%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade  " id="StaffNotAvailable" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-middle">
                            <table
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5">No</th>
                                        <th nowrap="nowrap" class="px-5">Name</th>
                                        <th nowrap="nowrap" class="px-5">Start Time</th>
                                        <th nowrap="nowrap" class="px-5">End Time</th>
                                        <th nowrap="nowrap" class="px-5">Reason</th>
                                        <th nowrap="nowrap" class="px-5">RMKS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="text-nowrap">Hellen Kellen</td>
                                        <td class="text-nowrap">12 Feb 24 00:05</td>
                                        <td class="text-nowrap">12 Feb 24 00:05</td>
                                        <td>Day off</td>
                                        <td class="text-danger">Leave Applied</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">28 Jan 24 00:14</td>
                                        <td class="text-nowrap">12 Feb 24 23:14</td>
                                        <td class="text-nowrap">Not Available</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="text-nowrap">Alena Herich</td>
                                        <td class="text-nowrap">12 Feb 24 00:05</td>
                                        <td class="text-nowrap">12 Feb 24 00:05</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">13 Feb 24 00:05</td>
                                        <td class="text-nowrap">13 Feb 24 23:05</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">18 Feb 24 00:00</td>
                                        <td class="text-nowrap">18 Feb 24 23:59</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="text-nowrap">Cristiana Casan</td>
                                        <td class="text-nowrap">13 Feb 24 00:05</td>
                                        <td class="text-nowrap">13 Feb 24 23:05</td>
                                        <td>Off time</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">18 Feb 24 00:00</td>
                                        <td class="text-nowrap">18 Feb 24 23:59</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="text-nowrap">Jane Alito</td>
                                        <td class="text-nowrap">13 Feb 24 00:05</td>
                                        <td class="text-nowrap">13 Feb 24 23:05</td>
                                        <td>Off time</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td>Other Duties</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">18 Feb 24 00:00</td>
                                        <td class="text-nowrap">18 Feb 24 23:59</td>
                                        <td>Day off</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-nowrap">18 Feb 24 00:00</td>
                                        <td class="text-nowrap">18 Feb 24 23:59</td>
                                        <td>Other Duties</td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade  " id="Flights" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-top">
                            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                                <thead class="">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th nowrap="nowrap" class="px-5">Details</th>
                                        <th class="w-50">Services</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/lot.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        LOT-8714
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LCY
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>2</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Eloise Ophelia</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>3</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Nora Nicholas</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>4</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Emma Charlotte Ava</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>5</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Isabella Mia</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/pc.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        PA-1963
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-MAD
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="greenBtn rounded py-1 min-w-90px">
                                                        Requirement Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/bt.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        BA-2965
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LHR
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                ADMIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/u2.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        BA-2965
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LHR
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                ADMIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade  " id="Settings" role="tabpanel"
                        aria-labelledby="flightsTab-tab">

                    </div>
                </div>
            </div>
            <div class="tab-pane fade  " id="TrainingsandOfficeDuties" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                            role="tab" aria-selected="false" href="#List" data-bs-toggle="tab"
                            tabindex="-1">
                            List
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#Create" data-bs-toggle="tab"
                            tabindex="-1">
                            Create
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#MultipleInput" data-bs-toggle="tab"
                            tabindex="-1">
                            Multiple Input
                            <span class="underline"></span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="List" role="tabpanel"
                        aria-labelledby="flightsTab-tab">

                        <div class="data-table table-responsive align-middle mb-5">
                            <table class="table align-middle width100 tableStandard" id="emailGroupsTable">
                                <thead class="text-center">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th class="px-5" nowrap="nowrap">Staff No</th>
                                        <th class="px-5" nowrap="nowrap">First Name</th>
                                        <th class="px-5" nowrap="nowrap">Last Name</th>
                                        <th class="px-5" nowrap="nowrap">Position</th>
                                        <th class="px-5" nowrap="nowrap">Cost Center</th>
                                        <th class="px-5">Company</th>
                                        <th class="px-5">Base</th>
                                        <th class="px-5">Condition</th>
                                        <th class="px-5">Airline</th>
                                        <th class="px-5">From</th>
                                        <th class="px-5">To</th>
                                        <th class="px-5">RMKS</th>
                                        <th class="px-5 text-nowrap">Created at</th>
                                        <th class="px-5 text-nowrap">Created by</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Feb 24 00:00</td>
                                        <td class="text-nowrap">20 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">12 Feb 24 00:00</td>
                                        <td class="text-nowrap">14 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">16 Feb 24 00:00</td>
                                        <td class="text-nowrap">16 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">20 Feb 24 00:00</td>
                                        <td class="text-nowrap">21 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Feb 24 00:00</td>
                                        <td class="text-nowrap">20 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">12 Feb 24 00:00</td>
                                        <td class="text-nowrap">14 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">16 Feb 24 00:00</td>
                                        <td class="text-nowrap">16 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">20 Feb 24 00:00</td>
                                        <td class="text-nowrap">21 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Feb 24 00:00</td>
                                        <td class="text-nowrap">20 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>325</td>
                                        <td class="text-start">Elijah </td>
                                        <td class="text-start">Ryan </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DAY OFF</td>
                                        <td></td>
                                        <td class="text-nowrap">15 Feb 24 00:00</td>
                                        <td class="text-nowrap">15 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">29 Feb 24 00:00</td>
                                        <td class="text-nowrap">30 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>113</td>
                                        <td class="text-start">James </td>
                                        <td class="text-start">Patricia </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                            Agent</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">DUTY OFFICER</td>
                                        <td></td>
                                        <td class="text-nowrap">12 Feb 24 00:00</td>
                                        <td class="text-nowrap">14 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">William Richard </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">16 Feb 24 00:00</td>
                                        <td class="text-nowrap">16 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td>121</td>
                                        <td class="text-start">Bertram </td>
                                        <td class="text-start">Ciaran </td>
                                        <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                        <td>1010</td>
                                        <td class="text-nowrap">ABCDEFGHIJ</td>
                                        <td>FRA</td>
                                        <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                        <td></td>
                                        <td class="text-nowrap">20 Feb 24 00:00</td>
                                        <td class="text-nowrap">21 Feb 24 23:59</td>
                                        <td></td>
                                        <td class="text-nowrap">19 Jan 24 22:16</td>
                                        <td class="text-nowrap">Farley Egon </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade  " id="Create" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-middle">
                            <table class="table align-middle width100 tableStandard" id="emailGroupsTable">
                                <thead class="text-center">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th class="px-5" nowrap="nowrap">Staff Name</th>
                                        <th class="px-5">Condition</th>
                                        <th class="px-5">Airline</th>
                                        <th class="px-5">From</th>
                                        <th class="px-5">To</th>
                                        <th class="px-5">RMKS</th>
                                        <th class="px-5" colspan="2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="input-group w-200px">
                                                <select autocomplete="off" class="input rounded w-175px h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group w-200px">
                                                <select autocomplete="off" class="input rounded w-175px h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group w-200px">
                                                <select autocomplete="off" class="input rounded w-175px h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-200px h-25px"
                                                    value="" id="name">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-200px h-25px"
                                                    value="" id="name">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input required="" type="text" name="text"
                                                    autocomplete="off" class="input rounded w-200px h-25px"
                                                    value="" id="name">
                                            </div>
                                        </td>
                                        <td>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="h-25px W-25PX bi bi-floppy"
                                                viewBox="0 0 16 16">
                                                <path d="M11 2H9v3h2z" />
                                                <path
                                                    d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z" />
                                            </svg>
                                        </td>
                                        <td>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="h-25px W-25PX bi bi-x-circle"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                                <path
                                                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                                            </svg>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <button type="button" class="submitButton ">Add</button>
                    </div>
                    <div class="tab-pane fade  " id="MultipleInput" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="row px-3">
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-75px">Staff</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px">
                                        <option>SELECT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-125px">Condition</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px">
                                        <option>SELECT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-75px">SLA</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px">
                                        <option>SELECT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-100px">Date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded h-25px" value="" id="name">
                                </div>
                            </div>
                        </div>
                        <div class="row px-3 mt-4">
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-75px">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px">
                                        <option>SELECT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-125px">Start</label>
                                <div class="input-group">
                                    <input required="" type="date" name="text" autocomplete="off"
                                        class="input rounded h-25px" value="" id="name">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-75px">End</label>
                                <div class="input-group">
                                    <input required="" type="date" name="text" autocomplete="off"
                                        class="input rounded h-25px" value="" id="name">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <div class="d-flex align-items-center mt-1 ">
                                    <button class="button bg-transparent border-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </button>
                                    <button class="button bg-transparent border-0 ps-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="iconMinus">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="submitButton mt-2">Submit</button>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade " id="LoadAndPublish" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row mt-4">
                    <div class="col-lg-4 col-sm-6 d-flex">
                        <label class="w-75px">Flights</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input rounded h-25px">
                                <option selected>FRA | Published on: 27/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                                <option>FRA | Published on: 27/Jan/24 | From: 15/Feb/24 To: 29/Feb/24</option>
                                <option>FRA | Published on: 22/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                                <option>FRA | Published on: 20/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 d-flex">
                        <div class="mt-n2" role="group" aria-label="Basic example">
                            <button type="button" class="submitButton submitButton-yellow w-100px">Load
                                Flights</button>
                            <button type="button" class="submitButton submitButton-green w-100px">Publish</button>
                        </div>
                    </div>
                </div>
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                            role="tab" aria-selected="false" href="#StaffListLoad" data-bs-toggle="tab"
                            tabindex="-1">
                            Staff List
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#FlightsLoad" data-bs-toggle="tab"
                            tabindex="-1">
                            Flights
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#SettingsLoad" data-bs-toggle="tab"
                            tabindex="-1">
                            Settings
                            <span class="underline"></span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade  show active" id="StaffListLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-top">
                            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                                <thead class="">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th nowrap="nowrap" class="px-5">Details</th>
                                        <th class="w-75">Roster</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Miguel
                                                        Gael
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            4
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>60%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 60%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0 ">
                                                                <div
                                                                    class="data-table table-responsive align-top toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-25.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Daniel
                                                        Théo
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            3
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>50%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 50%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">
                                                        Julie Alvin
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            4
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>72%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 72%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-15.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">

                                                        Bautista Dyllan
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            3
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>72%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 72%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                                        FRA
                                                    </div>
                                                    <div class="staff-img d-flex align-items-start ">
                                                        <img src="assets/media/avatars/300-14.jpg" height="75px"
                                                            class="align-self-start rounded">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex">
                                                    <div class="w-175px fs-5">
                                                        Mateo Juan
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">
                                                            40:00
                                                        </div>
                                                        Shifts:
                                                        <div class="text-warning fw-bold">
                                                            2
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex">
                                                            <div class="w-175px h-50px fs-5">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold">
                                                                    160:00
                                                                </div>
                                                            </div>
                                                            <div class="w-125px h-50px fs-5">
                                                                Actual:
                                                                <div class="text-warning fw-bold">
                                                                    00:00
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="d-flex align-items-center flex-column mt-3 w-200px">
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                                <span>Monthly Progress</span>
                                                                <span>15%</span>
                                                            </div>
                                                            <div
                                                                class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px"
                                                                    role="progressbar" style="width: 15%;"
                                                                    aria-valuenow="50" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-middle">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                No</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Shift</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Start Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                End Time</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Duration</th>
                                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                                Rest Time</th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Max</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                <div
                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                                    Day</div>
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                06:00
                                                            </td>
                                                            <td>
                                                                18:00
                                                            </td>
                                                            <td>
                                                                10:00
                                                            </td>
                                                            <td>
                                                                03:00
                                                            </td>
                                                            <td>
                                                                10:30
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div
                                                                    class="data-table table-responsive align-middle toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">No
                                                                                </th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Flight Number</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Sector</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Departure Arrival</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Service</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td>LA-8071</td>
                                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                                </td>
                                                                                <td>TKGT</td>
                                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                                </td>
                                                                                <td>06:00</td>
                                                                                <td>18:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>

                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade  " id="FlightsLoad" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="data-table table-responsive align-top">
                            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                                <thead class="">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th nowrap="nowrap" class="px-5">Details</th>
                                        <th class="w-50">Services</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/lot.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        LOT-8714
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LCY
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>2</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Eloise Ophelia</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>3</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Nora Nicholas</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>4</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Emma Charlotte Ava</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>5</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Isabella Mia</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/pc.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        PA-1963
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-MAD
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="greenBtn rounded py-1 min-w-90px">
                                                        Requirement Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>4</td>
                                                            <td>
                                                                CKIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/bt.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        BA-2965
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LHR
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                ADMIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="staff-img d-flex align-items-start mb-2">
                                                        <img src="storage/airline_img/u2.png"
                                                            class="align-self-start rounded mh-45px mw-100px">
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        BA-2965
                                                    </div>
                                                    <div class="text-warning text-start mb-2">
                                                        FRA-LHR
                                                    </div>
                                                    <div class="aircraft text-start  mb-2">
                                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png"
                                                            height="35px">
                                                    </div>
                                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                                        Minimun Not Met
                                                    </div>
                                                </div>
                                                <div class="col-9">
                                                    <div class="d-flex align-items-center w-100">
                                                        <div class="w-125px fs-5 text-start">
                                                            Status:
                                                        </div>
                                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-125px fs-5 text-start">
                                                            Service Type:
                                                        </div>
                                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                                            DEPARTURE</div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-100px fs-5 text-start">
                                                            STA/PTA:
                                                        </div>
                                                        <div
                                                            class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                                            PTA</div>
                                                        <div class="text-warning fs-5">
                                                            12-Feb-24 18:25
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center w-100 mt-4">
                                                        <div class="w-80px fs-5 text-start">
                                                            Staff Req:
                                                        </div>
                                                        <div class="w-40px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Min:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                        <div class="w-40px fs-5 text-start">
                                                            Act:
                                                        </div>
                                                        <div class="w-50px text-warning fs-5 text-start">
                                                            5
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-0">
                                            <div class="data-table table-responsive align-top">
                                                <table
                                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">No</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Service</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Report Time</th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Release Time
                                                            </th>
                                                            <th rowspan="2"
                                                                class="align-middle text-nowrap px-5">Duration (mins)
                                                            </th>
                                                            <th colspan="3">Setting (Hrs)</th>
                                                        </tr>
                                                        <tr>
                                                            <th nowrap="nowrap" class="px-5">Req</th>
                                                            <th nowrap="nowrap" class="px-5">Min</th>
                                                            <th nowrap="nowrap" class="px-5">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="toggleRow">
                                                            <td>1</td>
                                                            <td>
                                                                ADMIN
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                75
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>2</td>
                                                            <td>
                                                                SPVR
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                45
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                            <td>
                                                                2
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="toggleRow">
                                                            <td>3</td>
                                                            <td>
                                                                GATE
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 15:05
                                                            </td>
                                                            <td class="text-nowrap">
                                                                12 Feb 24 21:05
                                                            </td>
                                                            <td>
                                                                15
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                            <td>
                                                                1
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" class="p-0">
                                                                <div class="data-table table-responsive toggleTable">
                                                                    <table
                                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                        <thead class="">
                                                                            <tr>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    No</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Staff Details</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Report Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Release Time</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Duration</th>
                                                                                <th nowrap="nowrap" class="px-5">
                                                                                    Rest Time</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1</td>
                                                                                <td class="d-flex">
                                                                                    <div
                                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                                        FRA</div>
                                                                                    <div
                                                                                        class="fs-5 me-2 text-nowrap">
                                                                                        Elodie Kahlani Eloise</div>
                                                                                    <div
                                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                                        Manually Rosterred</div>
                                                                                </td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    15:05</td>
                                                                                <td class="text-nowrap">14 Feb 24
                                                                                    21:05</td>
                                                                                <td>06:00</td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade  " id="SettingsLoad" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="table-responsive">
                            <table class="table tableStandard my-2">
                                <thead>
                                <tr>
                                    <td><h3>General Settings</h3></td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Staff Assignment</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Max Hours</td>
                                    <td>10</td>
                                </tr>
                                <tr>
                                    <td>Min Hours</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>Min Rest Time</td>
                                    <td>10.5</td>
                                </tr>
                                <tr>
                                    <td>Airport License Check</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg></td>
                                </tr>
                                <tr>
                                    <td>Airline License Check</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg></td>
                                </tr>
                            </tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table tableStandard my-2">
                                <thead>
                                <tr>
                                    <td><h3>Manual Staff Assignment</h3></td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                        1. Flight</div></td>
                                    <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                                </tr>
                                <tr>
                                    <td>Services Assigned</td>
                                    <td>Staff Assigned</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT</td>
                                    <td>1) FRA-Mahesh Gur</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT-T</td>
                                    <td>1) FRA-Lingou Ratatouille</td>
                                </tr>
                                <tr>
                                    <td><div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                        2. Flight</div></td>
                                    <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                                </tr>
                                <tr>
                                    <td>Services Assigned</td>
                                    <td>Staff Assigned</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT</td>
                                    <td>1) FRA-Mahesh Gur</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT-T</td>
                                    <td>1) FRA-Lingou Ratatouille</td>
                                </tr>
                                <tr>
                                    <td><div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                        3. Flight</div></td>
                                    <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                                </tr>
                                <tr>
                                    <td>Services Assigned</td>
                                    <td>Staff Assigned</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT</td>
                                    <td>1) FRA-Mahesh Gur</td>
                                </tr>
                                <tr>
                                    <td><div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                        4. Flight</div></td>
                                    <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                                </tr>
                                <tr>
                                    <td>Services Assigned</td>
                                    <td>Staff Assigned</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT</td>
                                    <td>1) FRA-Mahesh Gur</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT-T</td>
                                    <td>1) FRA-Lingou Ratatouille</td>
                                </tr>
                                <tr>
                                    <td><div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                        5. Flight</div></td>
                                    <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                                </tr>
                                <tr>
                                    <td>Services Assigned</td>
                                    <td>Staff Assigned</td>
                                </tr>
                                <tr>
                                    <td>1) TKGT-T</td>
                                    <td>1) FRA-Lingou Ratatouille</td>
                                </tr>
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            var $ = jQuery;
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>
    @endpush
</x-default-layout>
{{-- <script>
    < script src = "https://code.jquery.com/jquery-3.6.0.min.js" >
</script> --}}
<script>
    $(document).ready(function() {
        $('#generateReportButton').on('click', function() {
            // Show loader
            $('#loader').show();

            $.ajax({
                url: '{{ route('admin.generateReport') }}',
                type: 'POST',
                data: $('#generateReportForm').serialize(),
                success: function(response) {
                    // Hide loader
                    $('#loader').hide();

                    if (response.html) {
                        $('#reportResult').html(response.html);
                    }
                },
                error: function(xhr) {
                    // Hide loader
                    $('#loader').hide();

                    if (xhr.status === 422) {
                        // Validation error
                        let errors = JSON.parse(xhr.responseText).errors;
                        let errorMessage = '';
                        for (let key in errors) {
                            errorMessage += errors[key].join('<br>');
                        }
                        // Show validation errors
                        $('#reportResult').html('<div class="alert alert-danger">' +
                            errorMessage + '</div>');
                    } else if (xhr.status === 404) {
                        // Show message if no records found
                        $('#reportResult').html('<p>No records found.</p>');
                    } else {
                        console.log(xhr.responseText);
                        alert('An error occurred. Please try again.');
                    }
                }

            });
        });
    });



</script>
