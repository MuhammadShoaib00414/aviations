<table class="table dataTable no-footer mt-4 align-middle" id="kt_table_handling_active_flights_schedules">

    <thead class="text-center">
        <tr class="align-middle">
            <th rowspan="2">No</th>
            <th class="align-middle text-center w-150px" rowspan="2">Template</th>
            <th rowspan="2">Airline</th>
            <th rowspan="2">IATA</th>
            <th rowspan="2">ICAO</th>
            <th rowspan="2">Flights</th>
            <th colspan="2" class="text-center">Period</th>
            <th rowspan="2" class="w-125px">Created</th>
            <th colspan="2" class="text-center">Last Updated
            </th>
            <th rowspan="2">Status</th>
            <th class="w-200px" rowspan="2">Actions</th>
        </tr>
        <tr>
            <td>From</td>
            <td>To </td>
            <td>User</td>
            <td>Date</td>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
<?php $__env->startPush('scripts'); ?>
<script>
    $(window).on('load', function() {
        loadActiveFlightSchedules();
    });

    function loadActiveFlightSchedules(){
        if ($.fn.DataTable.isDataTable('#kt_table_handling_active_flights_schedules')) {
            $('#kt_table_handling_active_flights_schedules').DataTable().destroy();
        }
            
        Operatortables = $('#kt_table_handling_active_flights_schedules').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            enableExport: true,
            paging: false,
            reportName: "Active Flight Schedule",
            lengthChange: false,
            ajax: {
                url: "<?php echo e(route('occ.flightSchedule')); ?>",
                type: "GET",
                data: function (d) {
                    d.status    =   "Approved";
                    d.filter_status = $('[name="filter_status"]').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                { data: 'template_name' },
                { data: 'picture' },
                { data: 'iata' },
                { data: 'icao' },
                { data: 'flights_count' },
                { data: 'from_date' },
                { data: 'to_date' },
                { data: 'created_at' },
                { data: 'user' },
                { data: 'updated_at' },
                { data: 'status' },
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
    }

    $(document).on('click','#activeFlightSchedule',function(){
        loadActiveFlightSchedules();
    });
</script>
<?php $__env->stopPush(); ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule\partials\active_flight_schedule.blade.php ENDPATH**/ ?>