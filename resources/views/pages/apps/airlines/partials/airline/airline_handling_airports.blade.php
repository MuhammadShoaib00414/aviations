
@php
$h_airports = \App\Models\Admin\Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport',1)->get();
@endphp

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_airline_handling_airports">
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
    $('#airline_handling_airports').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_airline_handling_airports')) {
            $('#kt_table_airline_handling_airports').DataTable().destroy();
        }

        DataTable = $('#kt_table_airline_handling_airports').DataTable({
            processing: true,
            serverSide: false,
            // search: {
            //     custom: true,
            //     selector: $('[name="datatables-search"]')
            // },
            enableExport: true,
            paging: false,
            reportName: "Export Airline Handling Airports",
            lengthChange: false,
            ajax: {
                url: "{{ route('admin.airline.airline_handling_airports') }}",
                // data: {
                //     filter_status: 'Y',
                // },
                type: "GET",
            },
            columns: [
                    { data: 'DT_RowIndex', searchable: false, sortable: true, class: 'fw-bold p-0',width: '15px',
                        // render: function(data, type, row, meta) {
                        //     return meta.row + meta.settings._iDisplayStart + 1;
                        // }
                    },
                    { data: 'name', class:'text-start text-nowrap',searchable: true,sortable: true },
                    // { data: 'icao' },
                    // { data: 'iata' },
                    @forelse($h_airports as $h_airport)
                        {
                            data: 'h_airports.{{ $loop->index }}',
                            name: 'h_airports.{{ $loop->index }}',
                            searchable: false,
                            sortable: false,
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
            //     columnDefs: [
            //     {
            //         targets: [1,2],
            //         render: function(data, type, row, meta) {
            //             if (type === 'display') {
            //                 return $('<div/>').html(data).text();
            //             }
            //             return data;
            //         }
            //     }
            // ],
            // order: [[0, 'ASC']]
        });

        // $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
        //     const btn = $(e.currentTarget);
        //     const filter_status = $('[name="filter_status"]');

        //     if (btn.is('.btn-filter-apply')) {
        //         DataTable.settings()[0].ajax.data.filter_status = filter_status.val();
        //     }

        //     if (btn.is('.btn-filter-reset')) {
        //         DataTable.settings()[0].ajax.data.filter_status = 'Y';
        //         filter_status.eq(1).prop('selected', true);
        //     }

        //     DataTable.ajax.reload();
        // });
    });
</script>
@endpush