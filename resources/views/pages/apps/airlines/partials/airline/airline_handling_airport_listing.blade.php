@php
    $h_airports = \App\Models\Admin\Airport::with('airportTerminals')
        ->select('id', 'iata_code')
        ->whereIn('id',$AuthEmployeeAirportIds)
        ->where('handling_airport', 1)
        ->orderBy('iata_code', 'ASC')
        ->get();
@endphp
@push('styles')
    <style>
        table.terminalsTable {
            margin-left: auto;
            margin-right: auto;
        }

        table.terminalsTable tr td {
            white-space: nowrap;
            padding: 2px !important;
        }

        .form-check-input:checked {
            background-color: #0075ff !important;
            border-color: #0075ff !important;
        }

        .form-check {
            margin-bottom: 0px !important;
            padding-left: 0 !important;
        }
    </style>
@endpush

<div class="row mt-4">
    <div class="col-12 mt-4 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1 mt-2" data-kt-menu-trigger="click"
                style="background-color: #00bec1 !important;" data-kt-menu-placement="bottom-end">
                {{-- <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i> --}}
                Export
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns copyToClipboard4">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel4">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv4">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf4">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airline_listing">
        <thead>
            <tr>
                <th class="text-center align-middle">No</th>
                <th class="text-center align-middle py-3 px-5">Airline</th>
                @forelse($h_airports as $h_airport)
                    <th class="text-center align-middle px-5 text-nowrap">{{ $h_airport->iata_code }}</th>
                @empty
                @endforelse
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
    <script>
        $(document).on('click', '.open-link', function() {
            const url = $(this).data('href');
            window.open(url, '_blank');
        });

        function airline_handling_airports() {

            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_listing')) {
                $('#kt_table_handling_airline_listing').DataTable().destroy();
            }

            AirlineHandlingAiport = $('#kt_table_handling_airline_listing').DataTable({
                reportName: "Export Airline Handling Airports",
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airline_listing').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2
                },
                ajax: {
                    url: "{{ route('admin.airport.handling_airline') }}",
                    type: "GET",
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline Handing Airport",
                        filename: 'Airline_Handing_Airport_' + new Date().toISOString().slice(
                            0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Airline Handing Airport",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10,
                                10
                            ]; // Reduce margins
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
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold p-0',
                        width: '15px',
                    },
                    {
                        data: 'picture',
                        class: 'text-start text-nowrap',
                        searchable: true,
                        sortable: true
                    },

                    @foreach ($h_airports as $h_airport)
                        @if (isset($h_airport->airportTerminals) && count($h_airport->airportTerminals))
                            {
                                orderable: false,
                                searchable: false,
                                data: 'h_airports.{{ $loop->index }}',
                                class: 'text-center',
                                render: function(data, type, row) {
                                    if (type === 'display') {
                                        return $('<span/>').html(data).text();
                                    }
                                    return data;
                                    return data ? data : '';
                                }
                            },
                        @else
                            {
                                data: 'h_airports.{{ $loop->index }}',
                                name: 'h_airports.{{ $loop->index }}',
                                class: 'text-center',
                                searchable: false,
                                orderable: false,
                                render: function(data, type, row) {
                                    if (type === 'display') {
                                        return $('<span/>').html(data).text();
                                    }
                                    return data;
                                    return data ? data : '';
                                }
                            },
                        @endif
                    @endforeach
                ],
                columnDefs: [{
                    targets: 1,
                    orderable: true,
                    type: 'data-attribute',
                }],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });

            $('.exportCsv4').on('click', function() {
                AirlineHandlingAiport.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel4').on('click', function() {
                AirlineHandlingAiport.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf4').on('click', function() {
                AirlineHandlingAiport.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard4').on('click', function() {
                AirlineHandlingAiport.button('.buttons-copy').trigger();
            });
            AirlineHandlingAiport.on('draw.dt', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        };
        $('#airline_handling_airports').on('click', function() {
            airline_handling_airports();
        });
    </script>
@endpush
