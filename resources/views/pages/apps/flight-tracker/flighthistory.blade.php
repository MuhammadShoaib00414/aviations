<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Flight History
    @endsection
    </style>
    <div class=" d-flex align-items-start mb-2">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">Flight Tracker</a></li>
                <li><a href="#">Flight History</a></li>
            </ul>
        </div>
    </div>
    <div class="flight-details">
        <h3>X2-123</h3>
        <h5>STD/PTD: 20 Aug 24 03:30</h5>
    </div>
    <div class="table-responsive">

        <table
            class="table table-striped table-sm table-primary mt-4 tableStandard border-top no-footer dataTable" >
            <thead>
                <tr>
                    <th rowspan="2" class="px-4 align-middle">Previous Values </th>
                    <th rowspan="2" class="px-4 align-middle text-nowrap">New Values </th>
                    <th rowspan="2" class="px-4 align-middle">Action From </th>
                    <th rowspan="2" class="px-4 align-middle">Date </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>

                        Flight Created by Schedule Upload
                    </td>
                    <td>
                       Leo morica</td>
                    <td>
                        2023-12-17 14.28</td>
                </tr>
                <tr>
                    <td></td>
                    <td>SCHEDULE: X3 FRA S24<br>
                        FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                        AIRCRAFT TYPE ID: 756<br>
                        AC: Removed <br>CAPACITY C<br>
                        CAPACITY Y:<br>
                        FLIGHT NUMBER ID: 2097<br>
                        PTD: 20-Aug-24 03:30<br>
                        STD: 20-Aug-24 03:30<br>
                        DEPARTURE DATE: 2024-08-20<br>
                        PTA: 20-Aug-24 05:45<br>
                        STA: 20-Aug-24 05:45<br>
                        ARRIVAL DATE: 2024-08-20<br>
                        PAX C BOOKED:<br>
                        PAXY BOOKED:<br>
                        REMARK<br>
                        ID: 56980<br>
                    </td>
                    <td> Leo morica
                    </td>
                    <td>2023-12-17 14:28
                    </td>
                </tr>
                <tr>
                    <td>DELETED AT</td>
                    <td>DELETED AT: 2024-01-12 11:57:59
                    </td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
                <tr>
                    <td>DELETED AT</td>
                    <td>DELETED AT: 2024-01-12 11:57:59
                    </td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
                <tr>
                    <td>DELETED AT</td>
                    <td>DELETED AT: 2024-01-12 11:57:59
                    </td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
                <tr>
                    <td>DELETED AT</td>
                    <td>DELETED AT: 2024-01-12 11:57:59
                    </td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
</x-default-layout>
