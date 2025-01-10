 <div class="data-table table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard" id="assetsTable">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th>
                        <th class="text-center align-middle text-nowrap px-5">Condition </th>
                        <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                        <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Review Date </th>
                        <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                    </tr>
                </thead>
                <tbody>

{{--                    <tr>--}}
{{--                        <td class="">2</td>--}}
{{--                        <td class="">P45678</td>--}}
{{--                        <td class="">Smartphone</td>--}}
{{--                        <td class="">iPhone 15 Pro</td>--}}
{{--                        <td class="">2024-10-01</td>--}}
{{--                        <td class="">$1,300</td>--}}
{{--                        <td class="">New</td>--}}
{{--                        <td class="">Linana Dispaci</td>--}}
{{--                        <td class="">2024-12-11</td>--}}
{{--                        <td class="">2025-09-27</td>--}}
{{--                        <td class="">Personal Use</td>--}}
{{--                    </tr>--}}
                </tbody>
            </table>
</div>


    <script>
        $(document).ready(function() {
            $('#assetsTable').DataTable({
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
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'asset_id', name: 'asset_id'},
                    {data: 'asset_type', name: 'asset_type'}, // Adjust field based on your assetType relationship
                    {data: 'asset_name', name: 'asset_name'},
                    {data: 'warranty_expiry_date', name: 'warranty_expiry_date'},
                    {data: 'purchase_cost', name: 'purchase_cost'},
                    {data: 'condition', name: 'condition'},
                    {data: 'assigned_by', name: 'assigned_by'}, // Adjust for the assigned_by field
                    {data: 'assignment_date', name: 'assignment_date'}, // Adjust based on relationship
                    {data: 'review_date', name: 'review_date'},
                    {data: 'usage_purpose', name: 'usage_purpose'},
                ],

                order: [[1, 'asc']], // Adjust default sorting if needed
            });
        });

    </script>

 <style>
     div#assetsTable_length {
         position: absolute !important;
         right: 0 !important;
     }
     div.dataTables_wrapper div.dataTables_filter {
         text-align: left !important;
     }
 </style>

