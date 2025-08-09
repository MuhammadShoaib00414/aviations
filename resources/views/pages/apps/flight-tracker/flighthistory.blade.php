<x-default-layout>
    @section('title')
        Flight History
    @endsection
    </style>
    <div class=" d-flex align-items-start mb-2">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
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

        <table class="table mt-4 tableStandard dataTable">
                            <thead class="text-center h-20px">
                    <tr>
                        <th class="px-5 align-middle text-center text-nowrap" rowspan="2">No.</th>
                        <th class="px-5 align-middle text-center text-nowrap" rowspan="2">Flight Acton</th>
                        <th class="px-5 align-middle text-center text-nowrap" rowspan="2">Previous Values</th>
                        <th class="px-5 align-middle text-center text-nowrap" rowspan="2">New Values</th>
                        <th class="px-5 align-middle text-center text-nowrap" rowspan="2">Action</th>
                        <th class="px-5 align-middle text-center text-nowrap" colspan="2">Created / Updated</th>
                    </tr>
                    <tr>
                        <th class="px-5 align-middle text-center">User</th>
                        <th class="px-5 align-middle text-center">Time</th>
                    </tr>
                </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Flight Created by Schedule Upload</td>
                    <td></td>
                    <td>SCHEDULE: X3 FRA S24<br>
                        FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                        AIRCRAFT TYPE ID: 756<br>
                        AC:<span class="text-danger"> Removed</span> <br>CAPACITY C<br>
                        CAPACITY Y:<br>
                        FLIGHT NUMBER ID: 2097<br>
                        PTD: <span class="text-success">20-Aug-24 03:30</span><br>
                        STD: <span class="text-success">20-Aug-24 03:30</span><br>
                        DEPARTURE DATE: <span class="text-success">2024-08-20</span><br>
                        PTA: <span class="text-success">20-Aug-24 05:45</span><br>
                        STA: <span class="text-success">20-Aug-24 05:45</span><br>
                        ARRIVAL DATE:<span class="text-success"> 2024-08-20</span><br>
                        PAX C BOOKED:<br>
                        PAXY BOOKED:<br>
                        REMARK<br>
                        ID: 56980<br>
                    </td>
                    <td class="text-success">Created</td>
                    <td> Leo morica
                    </td>
                    <td>2023-12-17 14:28
                    </td>

                <tr>
                    <td>4</td>
                    <td></td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-danger">Deleted</td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
                                <tr>
                    <td>5</td>
                    <td></td>
                    <td>SCHEDULE: X3 FRA S24<br>
                        FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                        AIRCRAFT TYPE ID: 756<br>
                    </td>
                    <td>SCHEDULE: X3 FRA-LHR S24<br>
                        FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                        AIRCRAFT TYPE ID: 756<br>
                    </td>
                    <td class="text-info">Updated</td>
                    <td> Leo morica
                    </td>
                    <td>2023-12-17 14:28
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td></td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td class="text-danger">Deleted</td>
                    <td>Savash Aley
                    </td>
                    <td>2024-01-12 12:00
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
</x-default-layout>
