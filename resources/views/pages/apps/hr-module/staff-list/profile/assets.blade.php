 <div class="data-table table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard" id="assetsTable">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                        {{-- <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th> --}}
                        <th class="text-center align-middle text-nowrap px-5">Condition </th>
                        <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                        <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Review Date </th>
                        <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
</div>


    <script>
        $(document).ready(function() {

            var assetsTable;

            $(document).on('click','#AssetManagementTab',function(){
                initializeAssetDataTable();
            });

            $(document).on('click','#assetTab',function(){
                initializeAssetDataTable();
            });

            function initializeAssetDataTable() {
                if ($.fn.DataTable.isDataTable('#assetsTable')) {
                    $('#assetsTable').DataTable().destroy();
                }

                assetsTable=  $('#assetsTable').DataTable({
                    initComplete: function() {
                        const $tableWrapper = $('#assetsTable').closest(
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
                        url: "{{ url('user-profile/assets/data') }}",
                        type: "GET",
                        data: function (d) {
                            d.staff_id = "{{ $edit_user_id }}";
                        },
                    },
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                        {data: 'asset_name', name: 'asset_name'},
                        {data: 'asset_id', name: 'asset_id'},
                        {data: 'asset_type', name: 'asset_type'},
                        {data: 'warranty_expiry_date', name: 'warranty_expiry_date'},
                        // {data: 'purchase_cost', name: 'purchase_cost'},
                        {data: 'condition', name: 'condition'},
                        {data: 'assigned_by', name: 'assigned_by'},
                        {data: 'assignment_date', name: 'assignment_date'}, // Adjust based on relationship
                        {data: 'review_date', name: 'review_date'},
                        {data: 'usage_purpose', name: 'usage_purpose'},
                    ],

                    order: [[1, 'asc']], // Adjust default sorting if needed
                });
            }

        });

    </script>


