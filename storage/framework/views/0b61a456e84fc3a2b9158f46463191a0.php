
<?php
$services = \App\Models\Admin\Service::select('id', 'abbr')->get();
?>

<div class="data-table table-responsive align-middle">

    <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
        <thead>
            <tr>
                <th class="text-center align-middle py-3 px-5 w-1">No</th>
                <th class="text-center align-middle py-3 px-5">logo</th>
                <th class="text-center align-middle py-3 px-5">Name</th>
                <th class="text-center align-middle py-3 px-5">Airport</th>
                <th class="text-center align-middle py-3 px-5">ICAO</th>
                <th class="text-center align-middle py-3 px-5">IATA</th>
                <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <th class="text-center align-middle px-5 text-nowrap"><?php echo e($service->abbr); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>
            </tr>

        </thead>
    </table>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$('#airline_service').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
            $('#kt_table_handling_airline_service').DataTable().destroy();
        }

        Airline_services_tables = $('#kt_table_handling_airline_service').DataTable({
            processing: true,
            serverSide: true,
            search: {
                custom: true,
                selector: $('[name="datatables-search"]')
            },
            enableExport: true,
            paging: false,
            reportName: "Export Handling Airlines services",
            lengthChange: false,
            ajax: {
                url: "<?php echo e(route('admin.airline-service.index')); ?>",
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
                    <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        {
                            data: 'sla.<?php echo e($loop->index); ?>',
                            name: 'sla.<?php echo e($loop->index); ?>',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return $('<div/>').html(data).text();
                                }
                                return data;
                            }
                        },
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php endif; ?>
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
                Airline_services_tables.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                Airline_services_tables.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            Airline_services_tables.ajax.reload();
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_service.blade.php ENDPATH**/ ?>