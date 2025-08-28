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
    </style>
@endpush

<div class="row mt-4">
    <div class="col-sm-12 mt-4 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-75px h-25px pt-1 mt-2" data-kt-menu-trigger="click" style="background-color: #00bec1 !important;"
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
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_edit_airline_handling_airports">
        <thead>
            <tr>
                <th class="text-center align-middle" style="width: 15px!important;">No</th>
                <th class="text-start align-middle">Airline</th>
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

            DataTable = $('#kt_table_edit_airline_handling_airports').DataTable({
                processing: true,
                serverSide: false,
                enableExport: true,
                "pageLength": 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                reportName: "Export Airline Handling Airports",
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2
                },
                dom: 'lfrtip',
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_edit_airline_handling_airports').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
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


            $('#editAirlineHandlingAirportSearch').on('keyup', function() {
                DataTable.search($('#editAirlineHandlingAirportSearch').val()).draw();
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
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            data.message // Message
                        );
                        // toastr.error("", data.message, '');
                    } else {
                        DataTable.ajax.reload();
                        // toastr.success("", data.message, '');
                    }
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to remove flight";
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        errorMessage // Message
                    );
                    // toastr.error("", errorMessage, '');
                }
            });
        });
    </script>
@endpush
