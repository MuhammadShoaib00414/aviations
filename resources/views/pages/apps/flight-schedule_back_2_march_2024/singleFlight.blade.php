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
                                role="tab" tabindex="-1">LO DUS 12JUL24-30MAR25 Period (12 JUL 24 - 30 MAR 25) </a>
                        </li>
                    </ul>
                    <div class="data-table table-responsive align-middle mt-3">
                        <table class="table align-middle tableStandard">
                            <thead class="text-center">
                                <tr class="align-middle">
                                    <th rowspan="1">No</th>
                                    <th rowspan="1">Logo</th>
                                    <th rowspan="1">Airline</th>
                                    <th rowspan="1">IATA</th>
                                    <th rowspan="1">Flights</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                           <img class="ops-airline-logo w-70px"
                                                        src="{{ asset('storage/airline_img/lot.png') }}">
                                    </td>
                                    <td><a href="{{ url('/sinlgeFlightDetails') }}">LOT Polish Airline</a></td>
                                    <td>LO </td>
                                    <td>256</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>



    </x-default-layout>
