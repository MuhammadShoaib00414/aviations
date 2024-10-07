@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp

<div class="data-table table-responsive align-middle">

    <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
        <thead>
            <tr>
                <th class="text-center align-middle py-3 px-5">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0" onclick="sortTableByLogo()">
                    Airline
                </th>
                <th class="text-center align-middle py-3 px-5">Name</th>
                {{-- <th class="text-center align-middle py-3 px-5">Airport</th> --}}
                <th class="text-center align-middle py-3 px-5">ICAO</th>
                <th class="text-center align-middle py-3 px-5">IATA</th>
                @forelse($services as $service)
                    <th class="text-center align-middle px-5 text-nowrap">{{ $service->abbr }}</th>
                @empty
                @endforelse
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
    <script>
        $('#airline_service').on('click', function() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                $('#kt_table_handling_airline_service').DataTable().destroy();
            }

            Airline_services_tables = $('#kt_table_handling_airline_service').DataTable({
                processing: true,
                serverSide: true,
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                enableExport: true,
                paging: false,
                reportName: "Export Handling Airlines services",
                lengthChange: false,
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3,
                },
                ajax: {
                    url: "{{ route('admin.airline-service.index') }}",
                    data: {
                        filter_status: 'Y',
                    },
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'picture',
                        render: function(data, type, row) {
                            if (type === 'sort') {
                                return row.picture; // Ensure this is sortable
                            }
                            return data; // Let DataTables handle the HTML rendering
                        },
                        class: 'p-0',
                        orderable: true
                    },

                    {
                        data: 'name',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    @forelse($services as $service)
                        {
                            data: 'sla.{{ $loop->index }}',
                            name: 'sla.{{ $loop->index }}',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return $('<div/>').html(data).text();
                                }
                                return data;
                            }
                        },
                    @empty
                    @endforelse
                ],
                columnDefs: [{
                    targets: 1, // Target the "Logo" column (picture)
                    orderable: true,
                    type: 'alt-text', // Ensure this is correct
                }],

                order: [
                    [2, 'asc']
                ]
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Airline_services_tables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Airline_services_tables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Airline_services_tables.ajax.reload();
            });
        });
    </script>
@endpush
