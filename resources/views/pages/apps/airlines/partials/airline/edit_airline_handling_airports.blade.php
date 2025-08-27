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
        table.terminalsTable tr td {
            white-space: nowrap;
            padding: 4px;
        }

        .form-check-input[type=checkbox] {
            border-radius: 0.25em;
        }

        .form-check-input {
            --bs-form-check-bg: transparent;
            width: 1.25rem;
            height: 1.25rem;
            margin-top: 0.2rem;
            vertical-align: top;
            background-color: var(--bs-form-check-bg);
            background-image: var(--bs-form-check-bg-image);
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            border: 1px solid var(--bs-gray-300);
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .form-check {
            margin-bottom: 0px !important;
            padding-left: 0 !important;
        }
    </style>
@endpush

<div class="row mt-4">
    <div class="col-sm-12 mt-4 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1 mt-2" data-kt-menu-trigger="click"
                style="background-color: #00bec1 !important;" data-kt-menu-placement="bottom-end">
                Export
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns copyToClipboard5">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel5">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv5">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf5">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_edit_airline_handling_airports">
        <thead>
            <tr>
                <th class="text-center align-middle" style="width: 15px!important;">No</th>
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
        function edit_airline_handling_airports() {
            if ($.fn.DataTable.isDataTable('#kt_table_edit_airline_handling_airports')) {
                $('#kt_table_edit_airline_handling_airports').DataTable().destroy();
            }

            AirlineHandlingAiport2 = $('#kt_table_edit_airline_handling_airports').DataTable({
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
                    const $tableWrapper = $('#kt_table_edit_airline_handling_airports').closest(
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
                reportName: "Export Airline Handling Airports",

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
                fixedColumns: {
                    leftColumns: 2
                },
                ajax: {
                    url: "{{ route('admin.airline.airline_handling_airports') }}",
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
            });


            $('.exportCsv5').on('click', function() {
                AirlineHandlingAiport2.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel5').on('click', function() {
                AirlineHandlingAiport2.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf5').on('click', function() {
                AirlineHandlingAiport2.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard5').on('click', function() {
                AirlineHandlingAiport2.button('.buttons-copy').trigger();
            });
            $('#editAirlineHandlingAirportSearch').on('keyup', function() {
                AirlineHandlingAiport2.search($('#editAirlineHandlingAirportSearch').val()).draw();
            });
            AirlineHandlingAiport2.on('draw.dt', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('change', '.formCheckInput', function() {

            var is_checked = 0;
            if ($(this).is(':checked')) {
                var is_checked = 1;
            }
            var airline_id = $(this).attr('airline');
            var terminal = $(this).attr('terminal') ? $(this).attr('terminal') : 0;
            var airport_id = $(this).val();

            $.ajax({
                url: "{{ route('admin.airline.airline_handling_airports.submit') }}",
                method: 'POST',
                data: {
                    is_checked: is_checked,
                    airline_id: airline_id,
                    terminal: terminal,
                    airport_id: airport_id
                },
                success: function(data) {
                    if (data.status == false) {
                        toastr.error("", data.message, '');
                    } else {
                        DataTable.ajax.reload();
                        // toastr.success("", data.message, '');
                    }
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to remove flight";
                    toastr.error("", errorMessage, '');
                }
            });
        });
    </script>
@endpush
