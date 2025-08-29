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
        }
    </style>
@endpush

<div class="row mt-6">
    <div class="col-12 mt-2 ">
        <div class="d-flex justify-content-end exportBtns mt-2">
            <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1" data-kt-menu-trigger="click" style="background-color: #00bec1 !important;"
                data-kt-menu-placement="bottom-end">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel3">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv3">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf3">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airlines">
        <thead>
            <tr>
                <th class="text-center align-middle w-1">No</th>
                <th class="text-start align-middle px-5">Airline</th>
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
        function airline_handling_airports() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airlines')) {
                $('#kt_table_handling_airlines').DataTable().destroy();
            }

            DataTable = $('#kt_table_handling_airlines').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                reportName: "Export Airline Handling Airports",
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airlines').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline-Handling-Airport",
                        filename: 'Airline-Handling-Airport_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Airline-Handling-Airport"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Airline-Handling-Airport",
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
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2,
                },
                ajax: {
                    url: "{{ route('admin.airport.handling_airline') }}",
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold p-0',
                        width: '15px',
                    },
                    {
                        data: 'name',
                        class: 'text-start text-nowrap h-35px',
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
                 drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
            });
            $('.exportCsv3').on('click', function() {
                DataTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel3').on('click', function() {
                DataTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf3').on('click', function() {
                DataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard3').on('click', function() {
                DataTable.button('.buttons-copy').trigger();
            });
            $('#airlineHandlingAirportSearch').on('keyup', function() {
                DataTable.search($('#airlineHandlingAirportSearch').val()).draw();
            });

        };
        $('#handlingAirlines').on('click', function() {
            airline_handling_airports();
        });
    </script>
@endpush
