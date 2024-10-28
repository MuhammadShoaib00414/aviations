<x-default-layout>
    <style>
        #emailGroupsTable_filter {
        display: none;
    }
    </style>
        @section('title', 'Flight Schedule')
        <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

        <main class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <ul class="nav nav-tabs nav-line-tabs mb-2" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" aria-selected="true"
                                role="tab" tabindex="-1">{{$import_flight_schedule->template_name}} ({{\Carbon\Carbon::parse($import_flight_schedule->from_date)->format('d M y') .'-'. \Carbon\Carbon::parse($import_flight_schedule->to_date)->format('d M y') }})</a>
                        </li>
                    </ul>

                    <div class="add-search row align-items-center mt-md-1">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                        name="datatables-search" id="dataTableSearchInput"
                                        class="rounded py-2 mt-1 w-250px ps-15"
                                        placeholder="Search Group">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 ps-0">
                                <div class="d-flex justify-content-end exportBtns pe-9">
                                    <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-up fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export
                                                as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                                PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="data-table table-responsive align-middle mt-3">
                        <table class="table align-middle tableStandard">
                            <thead class="text-center">
                                <tr class="align-middle">
                                    <th rowspan="1">No</th>
                                    <th rowspan="1">Logo</th>
                                    <th rowspan="1">Airline</th>
                                    <th rowspan="1">IATA</th>
                                    <th rowspan="1">ICAO</th>
                                    <th rowspan="1">Flights</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($import_flight_schedule) && !empty($import_flight_schedule) > 0)
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            @php
                                            $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');

                                            @endphp
                                            <a href="{{route('occ.sinlgeFlightDetails',$import_flight_schedule->id)}}" target="_blank">
                                                <img class="ops-airline-logo w-70px" src="{{ $image_path }}">
                                            </a>
                                        </td>

                                        <td><a href="{{route('occ.sinlgeFlightDetails',$import_flight_schedule->id)}}" target="_blank"> {{$import_flight_schedule->Airline?$import_flight_schedule->Airline->name:'-'}}</a></td>

                                        <td>{{$import_flight_schedule->Airline?$import_flight_schedule->Airline->iata:'-'}}</td>
                                        <td>{{$import_flight_schedule->Airline?$import_flight_schedule->Airline->icao:'-'}}</td>

                                        <td>{{$import_flight_schedule->totalFlights()??'-'}}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>



    </x-default-layout>
