<x-default-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
        Show Flight
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="javascript:void(0);" aria-current="page" class="w-225px" onclick="history.back();">Aircraft
                        Registration</a></li>
                <li><a>Show Flight</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2 mb-0">
        <div class="col ms-0 searchCol">
            @can('Show Flight Delete')
                <button type="button" class="ms-0 submitButton submitButton-red" data-aircraft-id="{{ $aircraft_id }}"
                    onclick="deleteAircraft(this)">Delete
                </button>
            @endcan
            <h2 class="ps-7">Found Flights {{ $count_flights }}</h2>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                            Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="kt_table_aircraft">
            <thead class="text-center h-20px">
                <tr>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flight</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sector</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Aircraft</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Departure</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Arrival</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Message</th>
                    <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX BKD</th>
                    <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX ACT</th>


                </tr>
                <tr>
                    <th nowrap="nowrap">C</th>
                    <th nowrap="nowrap">Y</th>
                    <th nowrap="nowrap">INF</th>
                    <th nowrap="nowrap">C</th>
                    <th nowrap="nowrap">Y</th>
                    <th nowrap="nowrap">INF</th>

                </tr>
            </thead>
            <tbody>


                @foreach ($flights as $flight)
                    <tr>
                        <td class="text-nowrap">{{ $loop->iteration }}</td>
                        <td class="text-nowrap">{{ $flight->flight_info }}</td>

                        <td class="text-nowrap">
                            @foreach ($flight->sector_ldm as $sectorLdm)
                                <div>
                                    <strong>PAX Booked:</strong> {{ $sectorLdm->pax_c_booked }},
                                    {{ $sectorLdm->pax_y_booked }} <br>
                                    <strong>PAX Actual:</strong> {{ $sectorLdm->pax_c_actual }},
                                    {{ $sectorLdm->pax_y_actual }} <br>
                                    <strong>Baggage:</strong> {{ $sectorLdm->baggage }} pcs <br>
                                    <strong>Cargo:</strong> {{ $sectorLdm->cargo }} kg
                                </div>
                            @endforeach

                        </td>
                        <td class="text-nowrap">{{ $flight->aircraft->name }}</td>
                        <td class="text-nowrap">
                            STD: {{ date('d/M/y H:i', strtotime($flight->std)) }} <br>
                            PTD: {{ date('d/M/y H:i', strtotime($flight->ptd)) }} <br>
                            ETD: {{ date('d/M/y H:i', strtotime($flight->etd)) }} <br>
                            ATD: {{ date('d/M/y H:i', strtotime($flight->atd)) }} <br>
                            ABN: {{ date('d/M/y H:i', strtotime($flight->abn)) }} <br>
                            ETOT: {{ date('d/M/y H:i', strtotime($flight->etot)) }}
                        </td>
                        <td class="text-nowrap">
                            STA: {{ date('d/M/y H:i', strtotime($flight->sta)) }} <br>
                            PTA: {{ date('d/M/y H:i', strtotime($flight->pta)) }} <br>
                            ETA: {{ date('d/M/y H:i', strtotime($flight->eta)) }} <br>
                            TDN: {{ date('d/M/y H:i', strtotime($flight->tdn)) }} <br>
                            ATA: {{ date('d/M/y H:i', strtotime($flight->ata)) }} <br>
                            RTR : {{ date('d/M/y H:i', strtotime($flight->rtr)) }} <br>
                            FR : {{ date('d/M/y H:i', strtotime($flight->fr)) }} <br>
                            FRB : {{ date('d/M/y H:i', strtotime($flight->frb)) }} <br>
                        </td>

                        <td class="text-nowrap">
                            <div class="d-flex">

                                @foreach ($flight->messages as $message)
                                    @php

                                        $message_parts = explode("\n", $message->message);
                                    @endphp

                                    @foreach ($message_parts as $part)
                                        @if (Str::contains($part, 'PRL'))
                                            <span class="py-1 w-50px label text-center bg-color-pink">PRL</span>
                                        @elseif(Str::contains($part, 'MVT D'))
                                            <span class="py-1 w-50px label text-center bg-color-green">MVT D<span
                                                    class="py-1 label rounded bg-color-grayDark">5</span></span>
                                        @elseif(Str::contains($part, 'MVT A'))
                                            <span class="py-1 w-50px label text-center bg-color-blue">MVT A</span>
                                        @elseif(Str::contains($part, 'PSM'))
                                            <span class="py-1 w-50px label text-center bg-color-yellow">PSM</span>
                                        @elseif(Str::contains($part, 'PTM'))
                                            <span class="py-1 w-50px label text-center bg-color-pink">PTM<span
                                                    class="py-1 label rounded bg-color-grayDark">2</span></span>
                                        @elseif(Str::contains($part, 'CPM'))
                                            <span class="py-1 w-50px label text-center bg-color-green">CPM</span>
                                        @elseif(Str::contains($part, 'LDM'))
                                            <span class="py-1 w-50px label text-center bg-color-red">LDM</span>
                                        @elseif(Str::contains($part, 'LDS'))
                                            <span class="py-1 w-50px label text-center bg-color-grayDark">LDS</span>
                                        @endif
                                    @endforeach
                                @endforeach
                            </div>
                        </td>
                        <td class="text-nowrap">{{ $flight->pax_c_booked }}</td>
                        <td class="text-nowrap">{{ $flight->pax_y_booked }}</td>
                        <td class="text-nowrap">{{ $flight->pax_inf_booked }}</td>
                        <td class="text-nowrap">{{ $flight->pax_c_actual }}</td>
                        <td class="text-nowrap">{{ $flight->pax_y_actual }}</td>
                        <td class="text-nowrap">{{ $flight->pax_inf_actual }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            AircraftRegFlights = $('#kt_table_aircraft').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedColumns: {
                    leftColumns: 3
                },
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_aircraft').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Flights",
                        filename: 'Flights_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Flights"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Flights",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
            });

            // Export to CSV
            $('.exportCsv').on('click', function() {
                AircraftRegFlights.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                AircraftRegFlights.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                AircraftRegFlights.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                AircraftRegFlights.button('.buttons-copy').trigger();
            });
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#example tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });

        });
        // function deleteAircraft(button) {
        //     var aircraftId = $(button).data('aircraft-id');

        //     // Show a confirmation dialog
        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: 'You are about to delete this.',
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Yes, delete it!',
        //         cancelButtonText: 'Cancel'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $.ajax({
        //                 url: '/delete-aircraft_id/' + aircraftId,
        //                 type: 'DELETE',
        //                 headers: {
        //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //                 },
        //                 success: function (response) {
        //                     // Show a success message
        //                     Swal.fire({
        //                         icon: 'success',
        //                         title: 'Success',
        //                         text: 'Deleted successfully.',
        //                         showConfirmButton: false,
        //                         timer: 1500
        //                     });

        //                     window.location.reload();
        //                 },
        //                 error: function (xhr, status, error) {
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Error',
        //                         text: 'Failed to delete: ' + xhr.responseText
        //                     });
        //                 }
        //             });
        //         }
        //     });
        // }
        function deleteAircraft(button) {
            var aircraftId = $(button).data('aircraft-id');

            var confirmDelete = confirm("Are you sure you want to delete this?");

            if (confirmDelete) {
                $.ajax({
                    url: '/delete-aircraft_id/' + aircraftId,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert("Deleted successfully.");
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        alert("Failed to delete: " + xhr.responseText);
                    }
                });
            }
        }
    </script>
</x-default-layout>
