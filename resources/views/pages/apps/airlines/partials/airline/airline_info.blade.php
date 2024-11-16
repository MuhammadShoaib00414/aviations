
<div class="table-responsive ">
    <table class="table  no-footer mt-4 align-middle" id="kt_table_handling_airline_info">
        <thead>
            <tr>
                <th nowrap="nowrap"  class="text-center align-middle px-0 w-1">No.</th>
                <th nowrap="nowrap"  class="text-center align-middle px-0">Logo</th>
                <th nowrap="nowrap"  class="text-center align-middle px-0">Name</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">IATA</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">ICAO</th>
            </tr>
        </thead>
    </table>
</div>
@push('scripts')
<script>
    $('#airline_info').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_info')) {

            $('#kt_table_handling_airline_info').DataTable().destroy();
        }

        // var table_1 = $('#kt_table_handling_airline_info').DataTable();
        // table_1.destroy();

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
            fixedHeader: {
                header: true,
                footer: false
            },
            scrollX: true,
            // fixedColumns: {
            //     leftColumns: 3,
            //     rightColumns: 1
            // },
            order: [[2, 'asc']], // Order by the 'name' column (index 2)

            ajax: {
                url: "{{ route('admin.airline-info.index') }}",
                data: {
                    filter_status: 'Y',
                },
                type: "GET",
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, orderable: false, class: 'fw-bold p-0' }, // Not sortable
                { data: 'picture', class: 'p-0', orderable: false }, // Not sortable
                { data: 'name', class: 'w-150px text-start py-3 h-35px' }, // Sortable
                { data: 'icao' }, // Sortable
                { data: 'iata' }, // Sortable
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
