
<table class="table  dataTable no-footer mt-4 align-middle" id="kt_table_handling_airline_info">
    <thead>
        <tr>
            <th rowspan="2" class="text-center align-middle px-0 w-1">No.</th>
            <th rowspan="2" class="text-center align-middle px-0">Logo</th>
            <th rowspan="2" class="text-center align-middle px-0">Name</th>
            <th rowspan="2" class="text-center align-middle px-0">IATA</th>
            <th rowspan="2" class="text-center align-middle px-0">ICAO</th>
            <th colspan="4" class="text-center align-middle px-0">Handling Airport (Terminal)</th>
        </tr>
        <tr>
            <th>
                FRA
            </th>
            <th>
                MUC
            </th>
            <th>
                HAM
            </th>
            <th>
                DUS
            </th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
@push('scripts')
<script>
    $('#airline_info').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_info')) {

            $('#kt_table_handling_airline_info').DataTable().destroy();
        }

        Airline_Info_tables = $('#kt_table_handling_airline_info').DataTable({
            processing: true,
            serverSide: true,
            search: {
                custom: true,
                selector: $('[name="datatables-search"]')
            },
            enableExport: true,
            paging: false,
            reportName: "Export Handling Airlines Infos",
            lengthChange: false,
            fixedHeader: true,
            scrollX: false,
            fixedColumns: {
                leftColumns: 3,
                rightColumns: 1
            },
            order: [[2, 'asc']],

            ajax: {
                url: "{{ route('admin.airline-info.index') }}",
                data: {
                    filter_status: 'Y',
                },
                type: "GET",
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold p-0' },
                { data: 'picture', class: ' p-0' },
                { data: 'name', class: 'w-150px text-start py-3 h-35px' },
                { data: 'icao' },
                { data: 'iata' },
                { data: 'handling_airport_terminal',class: 'w-200px text-start' },
            ],

        });

        $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
            const btn = $(e.currentTarget);
            const filter_status = $('[name="filter_status"]');

            if (btn.is('.btn-filter-apply')) {
                Airline_Info_tables.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                Airline_Info_tables.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            Airline_Info_tables.ajax.reload();
        });
    });

</script>
@endpush
