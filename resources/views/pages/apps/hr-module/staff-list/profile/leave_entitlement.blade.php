<div class="card-body p-5 pt-2">
    <div class="row">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table tableStandard" id="entitlementTable">
                    <thead>
                    <tr>
                        <th class="px-4 align-middle py-1">{{ __('Year') }}</th>
                        <th class="px-4 align-middle py-1">{{ __('Entitlement (Days)') }}</th>
                        <th class="px-4 align-middle py-1">{{ __('Leave Type') }}</th>
                        <th class="px-4 align-middle py-1">{{ __('Pending (Days)') }}</th>
                        <th class="px-4 align-middle py-1">{{ __('Used (Days)') }}</th>
                        <th class="px-4 align-middle py-1">{{ __('Balance (Days)') }}</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        var entitlementTable;

        $(document).on('click','#entitlementTab',function(){
            initializeEntitlementDataTable();
        });

        function initializeEntitlementDataTable() {
            if ($.fn.DataTable.isDataTable('#entitlementTable')) {
                $('#entitlementTable').DataTable().destroy();
            }

            entitlementTable=  $('#entitlementTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                dom: 'lfrtip',
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                ajax: {
                    url: "{{ url('leave-entitlement-data') }}",
                    type: "GET",
                    data: function (d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [
                    { data: 'year', name: 'year' },
                    { data: 'entitlement', name: 'entitlement' },
                    { data: 'leave_type', name: 'leave_type' },
                    { data: 'pending', name: 'pending' },
                    { data: 'used', name: 'used' },
                    { data: 'balance', name: 'balance' }
                ],
                order: [[0, 'desc']]
            });
        }

    });

</script>
