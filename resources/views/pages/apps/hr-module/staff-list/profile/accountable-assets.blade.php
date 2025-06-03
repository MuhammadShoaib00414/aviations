<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="accountableAssetsTable">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
            <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
            <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
            <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
            <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
            {{-- <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th> --}}
            <th class="text-center align-middle text-nowrap px-5">Condition </th>
            <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
            <th class="text-center align-middle text-nowrap px-5">Authorize Staff</th>
            <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
            <th class="text-center align-middle text-nowrap px-5">Review Date </th>
            <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
        </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
<script>

    $(document).ready(function() {

        var accountableAssetsTable;

        $(document).on('click','#accountableAssetTab',function(){
            initializeAccountableAssetDataTable();
        });

        function initializeAccountableAssetDataTable() {
            if ($.fn.DataTable.isDataTable('#accountableAssetsTable')) {
                $('#accountableAssetsTable').DataTable().destroy();
            }

            accountableAssetsTable=  $('#accountableAssetsTable').DataTable({
                initComplete: function() {
                    const $tableWrapper = $('#accountableAssetsTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                processing: true,
                searching: true,
                paging: true,
                dom: 'lfrtip',
                pageLength: 500,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },


                ajax: {
                    url: "{{ url('accountable-assets-data') }}",
                    type: "GET",
                    data: function (d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'asset_id', name: 'asset_id'},
                    {data: 'asset_type', name: 'asset_type'},
                    {data: 'asset_name', name: 'asset_name'},
                    {data: 'warranty_expiry_date', name: 'warranty_expiry_date'},
                    // {data: 'purchase_cost', name: 'purchase_cost'},
                    {data: 'condition', name: 'condition'},
                    {data: 'assigned_by', name: 'assigned_by'},
                    {data: 'authorize_staff', name: 'authorize_staff'},
                    {data: 'assignment_date', name: 'assignment_date'}, // Adjust based on relationship
                    {data: 'review_date', name: 'review_date'},
                    {data: 'usage_purpose', name: 'usage_purpose'},
                ],

                order: [[1, 'asc']], // Adjust default sorting if needed
            });
        }

    });

</script>
@endpush


