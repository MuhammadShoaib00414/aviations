@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush
<style>
    table {
        transition: opacity 0.5s ease;
    }

    #table1,
    #table2 {
        opacity: 1;
    }

    #table1.hidden,
    #table2.hidden {
        opacity: 0;
    }

    table.terminalsTable {
        margin-left: auto;
        margin-right: auto;
    }

    table.terminalsTable tr td {
        white-space: nowrap;
        padding: 2px !important;
    }

    table.terminalsTable tr {
        background-color: transparent !important;
        border: 0px !important;
    }

    .form-check-input:checked {
        background-color: #0075ff !important;
        border-color: #0075ff !important;
    }

    .form-check {
        margin-bottom: 0px !important;
        padding-left: 0 !important;
        margin-right: 8px !important;
        margin-left: 7px !important;
    }

    #kt_table_handling_airline_service_1 tr,
    #kt_table_handling_airline_service_2 tr {
        background-color: white !important;
        height: 33px;
    }

    .unchecked_data {
        display: none;
    }
</style>

{{--<div class="row">--}}
{{--    <div class="col-12">--}}
{{--        <div class="card p-5">--}}
{{--            @php--}}
{{--                $staffAssignments = App\Models\StaffAirport::where('employee_id', $employee->id)->get();--}}

{{--                $staffairlineIds = $staffAssignments->unique('airline_id')->pluck('airline_id')->toArray();--}}

{{--                $staffairports = $staffAssignments->unique('airport_id')->pluck('airport_id')->toArray();--}}

{{--                $staff_sla = \DB::table('airline_sla')--}}
{{--                    ->whereIn('airline_id', $staffairlineIds)--}}
{{--                    ->whereIn('airport_id', $staffairports)--}}
{{--                    ->distinct('service_id')--}}
{{--                    ->pluck('service_id')--}}
{{--                    ->toArray();--}}

{{--                // dd(  $staffairlineIds, $staffairports);--}}
{{--                $checkstaffServices = \DB::table('staff_airline_slas')--}}
{{--                    ->where('staff_id', $employee->user_id)--}}
{{--                    ->whereIn('airline_id', $staffairlineIds)--}}
{{--                    ->whereIn('airport_id', $staffairports)--}}
{{--                    ->whereIn('service_id', $staff_sla)--}}
{{--                    ->groupBy('service_id')--}}
{{--                    ->pluck('service_id')--}}
{{--                    ->toArray();--}}

{{--                $staffservices = \App\Models\Admin\Service::whereIn('id', $checkstaffServices)->get();--}}

{{--                $customOrder = ['CKIN', 'GATE', 'ADMN', 'LOFO', 'QHOST', 'ASVC', 'SPVR', 'TRC'];--}}
{{--                $orderByCase = [];--}}
{{--                foreach ($customOrder as $index => $abbr) {--}}
{{--                    $orderByCase[] = "WHEN abbr = '{$abbr}' THEN {$index}";--}}
{{--                }--}}
{{--                $orderByQuery = implode(' ', $orderByCase);--}}

{{--                $services = \App\Models\Admin\Service::whereIn('id', $staff_sla)--}}
{{--                    ->orderByRaw("CASE {$orderByQuery} ELSE 99 END")--}}
{{--                    ->get();--}}
{{--            @endphp--}}
{{--            <div class="d-flex justify-content-end w-100">--}}
{{--                <button type="button" onclick="toggleTables()" id="editButton"--}}
{{--                    class="submitButton h-30px w-95px px-3 submitButton-yellow d-flex justify-content-between align-items-center text-nowrap float-end mx-0 my-0">Edit--}}
{{--                    <i class="fa-edit fa-solid"></i> </button>--}}
{{--                <button type="button" id="submitSelection"--}}
{{--                    class="submitButton h-30px w-95px px-3 submitButton-green d-flex justify-content-between  my-0 me-0 ms-5 align-items-center d-none">Save--}}
{{--                    <i class="fa-save fa-solid"></i></button>--}}
{{--            </div>--}}
{{--            @if (\Auth::user()->type === 'admin')--}}
{{--            @endif--}}

{{--            <div class="data-table table-responsive align-middle" id="service_table_view">--}}
{{--                <div class="table-responsive">--}}
{{--                    <table class="table mt-2 align-middle table tableStandard" id="kt_table_handling_airline_service_1">--}}
{{--                        <thead>--}}
{{--                            <tr>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">No</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Airline</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Name</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">IATA</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">ICAO</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Authorized Airport</th>--}}
{{--                                @foreach ($services as $service)--}}
{{--                                    <th class="text-center text-nowrap align-middle px-2">{{ $service->abbr }}</th>--}}
{{--                                @endforeach--}}
{{--                            </tr>--}}
{{--                        </thead>--}}
{{--                        <tbody>--}}
{{--                            @php--}}
{{--                                $airports = \App\Models\Admin\Airport::where('handling_airport', 1)->get();--}}
{{--                                $airlines = \App\Models\Admin\Airline::with(['airlineSlas'])--}}
{{--                                    ->orderBy('name', 'asc')--}}
{{--                                    ->get();--}}

{{--                            @endphp--}}
{{--                            @php $i = 1; @endphp--}}
{{--                            @forelse($airlines as $airline)--}}
{{--                                @if (in_array($airline->id, $staffairlineIds))--}}
{{--                                    @php--}}
{{--                                        // Fetch assigned airports for the current airline--}}
{{--                                        $staffAirports = \App\Models\StaffAirport::where('employee_id', $employee->id)--}}
{{--                                            ->where('airline_id', $airline->id)--}}
{{--                                            ->get();--}}
{{--                                        $airportIds = $staffAirports->pluck('airport_id')->toArray();--}}
{{--                                        $airports = \App\Models\Admin\Airport::whereIn('id', $airportIds)--}}
{{--                                            ->where('handling_airport', 1)--}}
{{--                                            ->get();--}}
{{--                                    @endphp--}}

{{--                                    @foreach ($airports as $airport)--}}
{{--                                        <tr>--}}
{{--                                            <!-- Row number -->--}}
{{--                                            <td class="text-center text-nowrap">{{ $i++ }}</td>--}}

{{--                                            <!-- Airline details (only for the first airport) -->--}}
{{--                                            <td class="text-center">--}}
{{--                                                @if ($loop->first)--}}
{{--                                                    @php--}}
{{--                                                        $image_path = $airline->picture--}}
{{--                                                            ? asset('storage/airline_img/' . $airline->picture)--}}
{{--                                                            : asset('storage/airline_img/no_logo.png');--}}
{{--                                                    @endphp--}}
{{--                                                    <img src="{{ $image_path }}" alt="{{ $airline->name }}"--}}
{{--                                                        style="max-width: 80px; max-height: 35px;" />--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                            <td class="">--}}
{{--                                                @if ($loop->first)--}}
{{--                                                    <a href="#" target="_blank">{{ $airline->name ?? '' }}</a>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="#" target="_blank">{{ $airline->iata ?? '' }}</a>--}}
{{--                                            </td>--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="#" target="_blank">{{ $airline->icao ?? '' }}</a>--}}
{{--                                            </td>--}}

{{--                                            <!-- Airport IATA code -->--}}
{{--                                            --}}{{-- <td class="text-center">--}}
{{--                                                {{ $airport->iata_code }} | {{ $airport->icao_code }}--}}
{{--                                            </td> --}}
{{--                                            <td>--}}
{{--                                                <div class="d-flex">--}}
{{--                                                    <p class="mb-0 w-30px">{{ $airport->iata_code }}</p> |--}}
{{--                                                    {{ $airport->icao_code }}--}}
{{--                                                </div>--}}
{{--                                            </td>--}}
{{--                                            <!-- Checkboxes for services -->--}}
{{--                                            @foreach ($services as $service)--}}
{{--                                                @php--}}
{{--                                                    // Determine if the service is assigned--}}
{{--                                                    $isServiceAssigned = $airline->airlineSlas->contains(--}}
{{--                                                        'service_id',--}}
{{--                                                        $service->id,--}}
{{--                                                    );--}}
{{--                                                    $isChecked = $userDetail->user->staffAirlineServices--}}
{{--                                                        ->where('service_id', $service->id)--}}
{{--                                                        ->where('airline_id', $airline->id)--}}
{{--                                                        ->where('airport_id', $airport->id)--}}
{{--                                                        ->isNotEmpty()--}}
{{--                                                        ? 'checked'--}}
{{--                                                        : '';--}}

{{--                                                    $filteredServicedata = DB::table('airline_sla')--}}
{{--                                                        ->where('airline_id', $airline->id)--}}
{{--                                                        ->where('airport_id', $airport->id)--}}
{{--                                                        ->where('service_id', $service->id)--}}
{{--                                                        ->first();--}}
{{--                                                @endphp--}}
{{--                                                <td class="text-center">--}}
{{--                                                    @if ($filteredServicedata?->airport_id == $airport->id)--}}
{{--                                                        <input--}}
{{--                                                            class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox {{ !$isChecked ? 'unchecked_data' : '' }}"--}}
{{--                                                            data-airline-id="{{ $airline->id }}"--}}
{{--                                                            data-service-id="{{ $service->id }}"--}}
{{--                                                            data-airport-id="{{ $airport->id }}"--}}
{{--                                                            data-user-id="{{ $employee->id }}" type="checkbox"--}}
{{--                                                            {{ $isChecked }}--}}
{{--                                                            {{ !$isServiceAssigned ? 'disabled' : '' }}--}}
{{--                                                            style="border-radius: 3px !important;" />--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}
{{--                                            @endforeach--}}
{{--                                        </tr>--}}
{{--                                    @endforeach--}}
{{--                                @endif--}}
{{--                            @empty--}}
{{--                                <tr>--}}
{{--                                    <td colspan="7" class="text-center">No data available</td>--}}
{{--                                </tr>--}}
{{--                            @endforelse--}}

{{--                        </tbody>--}}
{{--                    </table>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="data-table table-responsive align-middle" style="display: none;" id="service_table_edit">--}}
{{--                <div class="table-responsive">--}}
{{--                    <table class="table mt-2 align-middle table tableStandard" id="kt_table_handling_airline_service_2">--}}
{{--                        <thead>--}}
{{--                            <tr>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">No</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Airline</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Name</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">IATA</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">ICAO</th>--}}
{{--                                <th class="text-center text-nowrap align-middle px-2">Authorized Airport</th>--}}
{{--                                @foreach ($services as $service)--}}
{{--                                    <th class="text-center text-nowrap align-middle px-2">{{ $service->abbr }}</th>--}}
{{--                                @endforeach--}}
{{--                            </tr>--}}
{{--                        </thead>--}}
{{--                        <tbody>--}}
{{--                            @php--}}
{{--                                $airports = \App\Models\Admin\Airport::where('handling_airport', 1)->get();--}}
{{--                                $airlines = \App\Models\Admin\Airline::with(['airlineSlas'])--}}
{{--                                    ->orderBy('name', 'asc')--}}
{{--                                    ->get();--}}

{{--                            @endphp--}}
{{--                            @php $i = 1; @endphp--}}
{{--                            @forelse($airlines as $airline)--}}
{{--                                @if (in_array($airline->id, $staffairlineIds))--}}
{{--                                    @php--}}
{{--                                        // Fetch assigned airports for the current airline--}}
{{--                                        $staffAirports = \App\Models\StaffAirport::where('employee_id', $employee->id)--}}
{{--                                            ->where('airline_id', $airline->id)--}}
{{--                                            ->get();--}}
{{--                                        $airportIds = $staffAirports->pluck('airport_id')->toArray();--}}
{{--                                        $airports = \App\Models\Admin\Airport::whereIn('id', $airportIds)--}}
{{--                                            ->where('handling_airport', 1)--}}
{{--                                            ->get();--}}
{{--                                    @endphp--}}

{{--                                    @foreach ($airports as $airport)--}}
{{--                                        <tr>--}}
{{--                                            <!-- Row number -->--}}
{{--                                            <td class="text-center text-nowrap">{{ $i++ }}</td>--}}

{{--                                            <!-- Airline details (only for the first airport) -->--}}
{{--                                            <td class="text-center">--}}
{{--                                                @if ($loop->first)--}}
{{--                                                    @php--}}
{{--                                                        $image_path = $airline->picture--}}
{{--                                                            ? asset('storage/airline_img/' . $airline->picture)--}}
{{--                                                            : asset('storage/airline_img/no_logo.png');--}}
{{--                                                    @endphp--}}
{{--                                                    <img src="{{ $image_path }}" alt="{{ $airline->name }}"--}}
{{--                                                        style="max-width: 80px; max-height: 35px;" />--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                            <td class="">--}}
{{--                                                @if ($loop->first)--}}
{{--                                                    <a href="#" target="_blank">{{ $airline->name ?? '' }}</a>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="#" target="_blank">{{ $airline->iata ?? '' }}</a>--}}
{{--                                            </td>--}}
{{--                                            <td class="text-center">--}}
{{--                                                <a href="#" target="_blank">{{ $airline->icao ?? '' }}</a>--}}
{{--                                            </td>--}}

{{--                                            <!-- Airport IATA code -->--}}
{{--                                            --}}{{-- <td class="text-center">--}}
{{--                                                {{ $airport->iata_code }} | {{ $airport->icao_code }}--}}
{{--                                            </td> --}}
{{--                                            <td>--}}
{{--                                                <div class="d-flex">--}}
{{--                                                    <p class="mb-0 w-30px">{{ $airport->iata_code }}</p> |--}}
{{--                                                    {{ $airport->icao_code }}--}}
{{--                                                </div>--}}
{{--                                            </td>--}}
{{--                                            <!-- Checkboxes for services -->--}}
{{--                                            @foreach ($services as $service)--}}
{{--                                                @php--}}
{{--                                                    // Determine if the service is assigned--}}
{{--                                                    $isServiceAssigned = $airline->airlineSlas->contains(--}}
{{--                                                        'service_id',--}}
{{--                                                        $service->id,--}}
{{--                                                    );--}}
{{--                                                    $isChecked = $userDetail->user->staffAirlineServices--}}
{{--                                                        ->where('service_id', $service->id)--}}
{{--                                                        ->where('airline_id', $airline->id)--}}
{{--                                                        ->where('airport_id', $airport->id)--}}
{{--                                                        ->isNotEmpty()--}}
{{--                                                        ? 'checked'--}}
{{--                                                        : '';--}}

{{--                                                    $filteredServicedata = DB::table('airline_sla')--}}
{{--                                                        ->where('airline_id', $airline->id)--}}
{{--                                                        ->where('airport_id', $airport->id)--}}
{{--                                                        ->where('service_id', $service->id)--}}
{{--                                                        ->first();--}}
{{--                                                @endphp--}}
{{--                                                <td class="text-center">--}}
{{--                                                    @if ($filteredServicedata?->airport_id == $airport->id)--}}
{{--                                                        <input--}}
{{--                                                            class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"--}}
{{--                                                            data-airline-id="{{ $airline->id }}"--}}
{{--                                                            data-service-id="{{ $service->id }}"--}}
{{--                                                            data-airport-id="{{ $airport->id }}"--}}
{{--                                                            data-user-id="{{ $employee->id }}" type="checkbox"--}}
{{--                                                            {{ $isChecked }}--}}
{{--                                                            {{ !$isServiceAssigned ? 'disabled' : '' }}--}}
{{--                                                            style="border-radius: 3px !important;" />--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}
{{--                                            @endforeach--}}
{{--                                        </tr>--}}
{{--                                    @endforeach--}}
{{--                                @endif--}}
{{--                            @empty--}}
{{--                                <tr>--}}
{{--                                    <td colspan="7" class="text-center">No data available</td>--}}
{{--                                </tr>--}}
{{--                            @endforelse--}}

{{--                        </tbody>--}}
{{--                    </table>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{-- </x-default-layout> --}}


{{--<script type="text/javascript">--}}
{{--    $(document).ready(function() {--}}
{{--        // Initialize the first table--}}
{{--        if (!$.fn.DataTable.isDataTable('#kt_table_handling_airline_service_1')) {--}}
{{--            var staffList1 = $('#kt_table_handling_airline_service_1').DataTable({--}}
{{--                processing: true,--}}
{{--                searching: true,--}}
{{--                pageLength: 500,--}}
{{--                lengthMenu: [--}}
{{--                    [10, 25, 50, 100, 500, -1],--}}
{{--                    [10, 25, 50, 100, 500, "All"]--}}
{{--                ],--}}
{{--                dom: 'lfrtip',--}}
{{--                fixedHeader: true,--}}

{{--                fixedColumns: {--}}
{{--                    leftColumns: 5 // Freeze the first three columns--}}
{{--                },--}}
{{--                language: {--}}
{{--                    info: "_TOTAL_ entries"--}}
{{--                }--}}
{{--            });--}}

{{--            $('#search-input').on('keyup', function() {--}}
{{--                staffList1.search($(this).val()).draw();--}}
{{--            });--}}
{{--        }--}}

{{--        // Initialize the second table--}}
{{--        if (!$.fn.DataTable.isDataTable('#kt_table_handling_airline_service_2')) {--}}
{{--            var staffList2 = $('#kt_table_handling_airline_service_2').DataTable({--}}
{{--                processing: true,--}}
{{--                searching: true,--}}
{{--                paging: true,--}}
{{--                pageLength: 500,--}}
{{--                lengthMenu: [--}}
{{--                    [10, 25, 50, 100, 500, -1],--}}
{{--                    [10, 25, 50, 100, 500, "All"]--}}
{{--                ],--}}
{{--                dom: 'lfrtip',--}}
{{--                fixedHeader: true,--}}
{{--                scrollX: true, // Enable horizontal scrolling--}}
{{--                fixedColumns: {--}}
{{--                    leftColumns: 5 // Freeze the first three columns--}}
{{--                },--}}
{{--                language: {--}}
{{--                    info: "_TOTAL_ entries"--}}
{{--                }--}}
{{--            });--}}

{{--            $('#search-input').on('keyup', function() {--}}
{{--                staffList2.search($(this).val()).draw();--}}
{{--            });--}}
{{--        }--}}
{{--        $('#editButton').on('click', function() {--}}
{{--            var table = $('#kt_table_handling_airline_service_2').DataTable();--}}
{{--            table.columns.adjust().fixedColumns().relayout();--}}
{{--        });--}}
{{--    });--}}

{{--    function toggleTables() {--}}
{{--        var table1 = document.getElementById("service_table_edit");--}}
{{--        var table2 = document.getElementById("service_table_view");--}}
{{--        var submitSelection = document.getElementById("submitSelection");--}}

{{--        // Toggle visibility--}}
{{--        if (table1.style.display === "none") {--}}
{{--            table1.style.display = "block"; // Show table1--}}
{{--            // table1.classList.add('d-inline-block');--}}
{{--            table2.style.display = "none"; // Hide table2--}}

{{--            $('#submitSelection').removeClass('d-none');--}}

{{--        } else {--}}
{{--            table1.style.display = "none"; // Hide table1--}}
{{--            table1.classList.remove('d-inline-block');--}}
{{--            table2.style.display = "block"; // Show table2--}}
{{--            $('#submitSelection').addClass('d-none');--}}

{{--        }--}}
{{--    }--}}


{{--    function fetchData() {--}}
{{--        const options = {--}}
{{--            processing: true,--}}
{{--            searching: false,--}}
{{--            paging: false,--}}
{{--            lengthChange: false,--}}
{{--            perPage: 100,--}}
{{--            perPageSelect: [100, 50, 25, 10]--}}
{{--        };--}}

{{--        $.ajax({--}}
{{--            url: "{{ route('hr.staff-service.index', ['id' => $employee->id]) }}",--}}
{{--            method: "GET",--}}
{{--            success: function(data) {--}}
{{--                console.log(data); // Log the response to see its structure--}}
{{--                let tableBody = '';--}}
{{--                let noCounter = 1;--}}

{{--                // Check if `data` is an array--}}
{{--                if (Array.isArray(data.data)) {--}}
{{--                    data.data.forEach((row, index) => {--}}
{{--                        tableBody += '<tr class="h-30px">';--}}

{{--                        if (row.rowspan > 0) {--}}
{{--                            tableBody += `--}}
{{--                            <td class="text-center" rowspan="${row.rowspan}">${noCounter++}</td>--}}
{{--                            <td class="text-center" rowspan="${row.rowspan}">--}}
{{--                                <a href="${row.picture_link}" target="_blank">--}}
{{--                                    ${row.picture ? '<img src="' + row.picture + '" style="max-width: 80px; max-height: 35px;">' : ''}--}}
{{--                                </a>--}}
{{--                            </td>--}}
{{--                            <td class="" rowspan="${row.rowspan}">--}}
{{--                                <a href="${row.name_link}" target="_blank">${row.name ?? ''}</a>--}}
{{--                            </td>--}}
{{--                            <td class="text-center" rowspan="${row.rowspan}">--}}
{{--                                <a href="${row.iata_link}" target="_blank">${row.iata ?? ''}</a>--}}
{{--                            </td>--}}
{{--                            <td class="text-center" rowspan="${row.rowspan}">--}}
{{--                                <a href="${row.icao_link}" target="_blank">${row.icao ?? ''}</a>--}}
{{--                            </td>`;--}}
{{--                        }--}}

{{--                        tableBody += `<td class="text-center">${row.airport}</td>`;--}}

{{--                        let services = @json($services);--}}
{{--                        services.forEach(service => {--}}
{{--                            // Check if the service matches with staff_airline_slas--}}
{{--                            let isChecked = row['service_' + service.id] ? 'checked' : '';--}}
{{--                            let isDisabled = row['service_' + service.id] ? '' : 'disabled';--}}

{{--                            tableBody += `--}}
{{--                            <td class="text-center checkbox-container">--}}
{{--                                <input--}}
{{--                                    type="checkbox"--}}
{{--                                    class="form-check-input single-checkbox h-15px w-15px rounded-0 my-1"--}}
{{--                                    data-airline-id="${row.airline_id}"--}}
{{--                                    data-service-id="${service.id}"--}}
{{--                                    data-airport-id="${row.airport_id}"--}}
{{--                                    data-user-id="${row.staff_id}"--}}
{{--                                    ${isChecked}--}}
{{--                                    ${isDisabled}--}}
{{--                                >--}}
{{--                            </td>`;--}}
{{--                        });--}}

{{--                        tableBody += '</tr>';--}}
{{--                    });--}}
{{--                    $('#airline_service_body').html(tableBody);--}}
{{--                } else {--}}
{{--                    console.error('Data is not an array:', data);--}}
{{--                }--}}
{{--            },--}}
{{--            error: function(xhr) {--}}
{{--                console.error("An error occurred while fetching data:", xhr);--}}
{{--            }--}}
{{--        });--}}
{{--    }--}}


{{--    function fetchDataSelected() {--}}
{{--        const options = {--}}
{{--            processing: true,--}}
{{--            searching: false,--}}
{{--            paging: false,--}}
{{--            lengthChange: false,--}}
{{--            perPage: 100,--}}
{{--            perPageSelect: [100, 50, 25, 10]--}}
{{--        };--}}

{{--        $.ajax({--}}
{{--            url: "{{ route('hr.staff-service.index', ['id' => $employee->id]) }}",--}}
{{--            method: "GET",--}}
{{--            success: function(data) {--}}
{{--                console.log(data); // Log the response to see its structure--}}
{{--                let tableBody = '';--}}
{{--                let noCounter = 1;--}}

{{--                // Check if `data` is actually an array--}}
{{--                if (Array.isArray(data.data)) {--}}
{{--                    data.data.forEach((row, index) => {--}}
{{--                        tableBody += '<tr class="h-30px">';--}}
{{--                        if (row.rowspan > 0) {--}}
{{--                            tableBody +=--}}
{{--                                `<td class="text-center" rowspan="${row.rowspan}">${noCounter++}</td>`;--}}
{{--                            tableBody += `<td class="text-center" rowspan="${row.rowspan}">--}}
{{--                                            <a href="${row.picture_link}" target="_blank">--}}
{{--                                                ${row.picture ? '<img src="' + row.picture + '" style="max-width: 80px; max-height: 35px;">' : ''}--}}
{{--                                            </a>--}}
{{--                                        </td>`;--}}
{{--                            tableBody +=--}}
{{--                                `<td class="" rowspan="${row.rowspan}"><a href="${row.name_link}" target="_blank">${row.name ?? ''}</a></td>`;--}}
{{--                            tableBody +=--}}
{{--                                `<td class="text-center" rowspan="${row.rowspan}"><a href="${row.iata_link}" target="_blank">${row.iata ?? ''}</a></td>`;--}}
{{--                            tableBody +=--}}
{{--                                `<td class="text-center" rowspan="${row.rowspan}"><a href="${row.icao_link}" target="_blank">${row.icao ?? ''}</a></td>`;--}}
{{--                        }--}}

{{--                        tableBody += `<td class="text-center">${row.airport}</td>`;--}}

{{--                        let services = @json($services);--}}
{{--                        services.forEach(service => {--}}
{{--                            if (row['service_' + service.id]) {--}}
{{--                                tableBody +=--}}
{{--                                    `<td class="text-center checkbox-container"><input type="checkbox" ></td>`;--}}
{{--                            } else {--}}
{{--                                tableBody +=--}}
{{--                                    `<td class="text-center checkbox-container disabled-checkbox"></td>`;--}}
{{--                            }--}}
{{--                        });--}}

{{--                        tableBody += '</tr>';--}}
{{--                    });--}}
{{--                    $('#airline_service_body').html(tableBody);--}}
{{--                } else {--}}
{{--                    console.error('Data is not an array:', data);--}}
{{--                }--}}
{{--            }--}}

{{--        });--}}
{{--    }--}}

{{--    $(document).ready(function() {--}}
{{--        fetchDataSelected();--}}
{{--    });--}}




{{--    $(document).ready(function() {--}}
{{--        // Handle "Select All" checkbox for bulk updates--}}
{{--        $('.row-checkbox').change(function() {--}}
{{--            var isChecked = $(this).prop('checked');--}}
{{--            var rowCheckboxes = $(this).closest('tr').find('.single-checkbox');--}}

{{--            // Check all checkboxes in the same row--}}
{{--            rowCheckboxes.prop('checked', isChecked);--}}
{{--        });--}}

{{--        $('#submitSelection').click(function() {--}}
{{--            var requests = [];--}}

{{--            $('.single-checkbox').each(function() {--}}
{{--                var temp = {};--}}
{{--                temp['isChecked'] = $(this).prop('checked');--}}
{{--                temp['airlineId'] = $(this).data('airline-id');--}}
{{--                temp['serviceId'] = $(this).data('service-id');--}}
{{--                temp['userId'] = $(this).data('user-id');--}}
{{--                temp['airportId'] = $(this).data('airport-id'); // Add airport_id here--}}

{{--                requests.push(temp);--}}
{{--            });--}}

{{--            $.ajax({--}}
{{--                type: 'POST',--}}
{{--                url: '/hr/store-staff-all-services',--}}
{{--                contentType: 'application/json',--}}
{{--                data: JSON.stringify({--}}
{{--                    allCheckboxes: requests,--}}
{{--                    _token: '{{ csrf_token() }}'--}}
{{--                }),--}}
{{--                success: function(response) {--}}
{{--                    $.get('/get-flash-message', function(flasherHtml) {--}}
{{--                        $('#flash-message-container').html(flasherHtml);--}}
{{--                    });--}}
{{--                    setTimeout(function() {--}}
{{--                        location.reload();--}}
{{--                    }, 3000);--}}
{{--                },--}}

{{--                error: function(xhr) {--}}
{{--                    console.error("An error occurred: ", xhr);--}}
{{--                    alert('An error occurred while authorizing access.');--}}
{{--                    if (xhr.responseJSON && xhr.responseJSON.message) {--}}
{{--                        toastr.error(xhr.responseJSON.message);--}}
{{--                    } else {--}}
{{--                        toastr.error('An unexpected error occurred.');--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}

{{--        // Function to update "Select All" checkbox based on row checkboxes--}}
{{--        function updateSelectAllCheckbox(row) {--}}
{{--            var allCheckboxes = row.find('.single-checkbox');--}}
{{--            var allChecked = true;--}}

{{--            allCheckboxes.each(function() {--}}
{{--                if (!$(this).prop('checked')) {--}}
{{--                    allChecked = false;--}}
{{--                    return false;--}}
{{--                }--}}
{{--            });--}}

{{--            row.find('.row-checkbox').prop('checked', allChecked);--}}
{{--        }--}}

{{--        $('tbody tr').each(function() {--}}
{{--            updateSelectAllCheckbox($(this));--}}
{{--        });--}}
{{--    });--}}
{{--</script>--}}
