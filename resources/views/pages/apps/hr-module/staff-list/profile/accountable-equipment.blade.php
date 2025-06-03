<div class="table-responsive">

    <table class="table dataTable no-footer mt-4 tableStandard" id="accountableEquipmentTable">
        <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5">No</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                <th class="text-center align-middle text-nowrap px-5">Model</th>
                <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                <th class="text-center align-middle text-nowrap px-5">Registration Number
                </th>
                <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                <th class="text-center align-middle text-nowrap px-5">Last Maintenance Date
                </th>
                <th class="text-center align-middle text-nowrap px-5">Maintenance Schedule
                </th>
                <th class="text-center align-middle text-nowrap px-5">Condition</th>
                <th class="text-center align-middle text-nowrap px-5">Tracking Number</th>
                <th class="text-center align-middle text-nowrap px-5">Status</th>
                <th class="text-center align-middle text-nowrap px-5">Action</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>


<div class="modal fade" id="markMaintainance" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="acc_maintainance_form">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Mark Hours
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Last Maintenance Date</label>
                            <div class="input-group">
                                <input name="last_maintenance_date" type="text" autocomplete="off"
                                    class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Maintenance Schedule</label>
                            <div class="input-group">
                                <input type="text" name="maintenance_schedule" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Condition</label>
                            <div class="input-group">
                                <input type="text" name="condition" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Tracking Number</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" name="tracking_number">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Status</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" name="status">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton accountableBtn h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        var accountableEquipmentTable;

        $(document).on('click', '#accountableEquipmentTab', function() {
            initializeAccountableEquipmentDataTable();
        });

        function initializeAccountableEquipmentDataTable() {
            if ($.fn.DataTable.isDataTable('#accountableEquipmentTable')) {
                $('#accountableEquipmentTable').DataTable().destroy();
            }

            accountableEquipmentTable = $('#accountableEquipmentTable').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },
                initComplete: function() {
                    const $tableWrapper = $('#accountableEquipmentTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: {
                    url: "{{ url('accountable-equipment.data') }}",
                    type: "GET",
                    data: function(d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'equipment_id',
                        name: 'equipment_id'
                    },
                    {
                        data: 'equipment_type',
                        name: 'equipment_type'
                    },
                    {
                        data: 'equipment_name',
                        name: 'equipment_name'
                    },
                    {
                        data: 'model',
                        name: 'model'
                    },
                    {
                        data: 'serial_number',
                        name: 'serial_number'
                    },
                    {
                        data: 'registration_number',
                        name: 'registration_number'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    {
                        data: 'assigned_by',
                        name: 'assigned_by'
                    },
                    {
                        data: 'attachment',
                        name: 'attachment'
                    },
                    {
                        data: 'last_maintenance_date',
                        name: 'last_maintenance_date'
                    },
                    {
                        data: 'maintenance_schedule',
                        name: 'maintenance_schedule'
                    },
                    {
                        data: 'condition',
                        name: 'condition'
                    },
                    {
                        data: 'tracking_number',
                        name: 'tracking_number'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
                order: [
                    [1, 'asc']
                ],
            });
        }

        // When Edit Button Click
        let selectedEquipmentId = null;

        $(document).on('click', '.accountableEdit', function() {
            selectedEquipmentId = $(this).data('id');
        });


        // When Model Button Click
        $('.accountableBtn').click(function(e) {
            e.preventDefault(); // Prevent default form submission


            let formData = $('#acc_maintainance_form').serialize(); // Serialize form data

            $.ajax({
                url: '/store-equipment-maintenance',
                type: "POST",
                data: formData + '&equipment_id=' +
                selectedEquipmentId, // Append ID to formData
                success: function(response) {
                    if (response.success) {
                        $('#markMaintainance').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#acc_maintainance_form')[0].reset();
                        accountableEquipmentTable.ajax.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });



    });
</script>
