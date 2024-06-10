
<div class="data-table table-responsive  ">
    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_table_handling_airlines">
        <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5">No</th>
                <th class="text-center align-middle text-nowrap px-5">logo</th>
                <th class="text-center align-middle text-nowrap px-5">Name</th>
                <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                <th class="text-center align-middle text-nowrap px-5">IATA</th>
                <th class="text-center align-middle text-nowrap px-5">IATA Form No</th>
                <th class="text-center align-middle text-nowrap px-5">Contact 1</th>
                <th class="text-center align-middle text-nowrap px-5">Contact 2</th>
                <th class="text-center align-middle text-nowrap px-5">Contact 3</th>
                <th class="text-center align-middle text-nowrap px-5">Contact 4</th>
                <th class="text-center align-middle text-nowrap px-5">Action</th>
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
<script>
    $(window).on('load', function() {
        Operatortables = $('#kt_table_handling_airlines').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            enableExport: true,
            paging: false,
            reportName: "Export Handling Airlines Services",
            lengthChange: false,
            ajax: {
                url: "{{ route('admin.airlines.index') }}",
                type: "GET",
                data: function (d) {
                    d.filter_status = $('[name="filter_status"]').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold p-0' },
                { data: 'picture', class: ' p-0' },
                { data: 'name', class: 'text-start py-3' },
                { data: 'icao' },
                { data: 'iata' },
                { data: 'iata_form' },
                { data: 'contact1' },
                { data: 'contact2' },
                { data: 'contact3' },
                { data: 'contact4' },
                { data: 'actions' },
            ]
        });

        $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
            const btn = $(e.currentTarget);
            const filter_status = $('[name="filter_status"]');

            if (btn.is('.btn-filter-apply')) {
                Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            Operatortables.ajax.reload();
        });

        $(document).on('click','.deleteBtn',function(){
            if(confirm('Are you sure you want to delete this item?')) {
                var id =  $(this).attr('data-id');
                fetch('/admin/airlines/'+id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => {
                    if(response.ok) {
                        alert('Deleted successfully.');
                        Operatortables.ajax.reload();
                        // Optionally, remove the item from the DOM or refresh the page
                    } else {
                        alert('Failed to delete.');
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    alert('Failed to delete.');
                });
            }
        });
    });

</script>
@endpush
