
@php
$h_airports = \App\Models\Admin\Airport::select('id', 'iata_code')->where('handling_airport',1)->get();
@endphp

<div class="data-table table-responsive align-middle">
    <form id="airline-airports-form" action="{{ route('admin.airline.airline_handling_airports.submit') }}" method="POST">
         @csrf
        <table class="table mt-4 align-middle" id="kt_table_airline_handling_airports">
            <thead>
                <tr>
                    <th class="text-center align-middle py-3 px-5">No</th>
                    <th class="text-center align-middle py-3 px-5">logo</th>
                    <th class="text-center align-middle py-3 px-5">Airline</th>
                    <th class="text-center align-middle py-3 px-5">ICAO</th>
                    <th class="text-center align-middle py-3 px-5">IATA</th>
                    @forelse($h_airports as $h_airport)
                        <th class="text-center align-middle px-5 text-nowrap">{{ $h_airport->iata_code }}</th>
                    @empty
                    @endforelse              
                </tr>

            </thead>
        </table>
        <button type="submit">Submit</button>
    </form>
</div>

@push('scripts')
<script>
    $('#airline_handling_airports').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_airline_handling_airports')) {
            $('#kt_table_airline_handling_airports').DataTable().destroy();
        }

        DataTable = $('#kt_table_airline_handling_airports').DataTable({
            processing: true,
            serverSide: true,
            search: {
                custom: true,
                selector: $('[name="datatables-search"]')
            },
            enableExport: true,
            paging: false,
            reportName: "Export Airline Handling Airports",
            lengthChange: false,
            ajax: {
                url: "{{ route('admin.airline.airline_handling_airports') }}",
                data: {
                    filter_status: 'Y',
                },
                type: "GET",
            },
            columns: [
                    { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold p-0' },
                    {
                        data: 'picture',
                        render: function(data, type, row) {
                            if (type === 'display') {
                                return data; // Let DataTables handle the HTML rendering
                            }
                            return data;
                        },
                        class: 'p-0'

                    },
                    { data: 'name', class: 'text-start text-nowrap' },
                    { data: 'icao' },
                    { data: 'iata' },
                    @forelse($h_airports as $h_airport)
                        {
                            data: 'h_airports.{{ $loop->index }}',
                            name: 'h_airports.{{ $loop->index }}',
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
                columnDefs: [
                {
                    targets: [1, 2, 3, 4],
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            return $('<div/>').html(data).text();
                        }
                        return data;
                    }
                }
            ],
            order: [[1, 'ASC']]
        });

        $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
            const btn = $(e.currentTarget);
            const filter_status = $('[name="filter_status"]');

            if (btn.is('.btn-filter-apply')) {
                DataTable.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                DataTable.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            DataTable.ajax.reload();
        });
    });
</script>
@endpush