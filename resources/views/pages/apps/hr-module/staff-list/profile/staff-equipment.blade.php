<div class="table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="staffEquipmentTable">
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
            <th class="text-center align-middle text-nowrap px-5">Last Location</th>
            <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
            <th class="text-center align-middle text-nowrap px-5">Mileage/Usage Count
            </th>
            <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
            <th class="text-center align-middle text-nowrap px-5">Action</th>
        </tr>
        </thead>
        <tbody>
{{--        <tr>--}}
{{--            <td class="">1</td>--}}
{{--            <td class="">ASSET001</td>--}}
{{--            <td class="">Ground Support Equipment</td>--}}
{{--            <td class="">Pushback Tug</td>--}}
{{--            <td class="">TLD TMX-150</td>--}}
{{--            <td class="">TMX15020231234</td>--}}
{{--            <td class="">REG12345TG</td>--}}
{{--            <td class="">2023-01-15</td>--}}
{{--            <td class="">Abdul Rehman Lodhi</td>--}}
{{--            <td><button class="greenBtn rounded">View</button></td>--}}
{{--            <td class="">Location</td>--}}
{{--            <td class="">3,000 hrs</td>--}}
{{--            <td class="">50,000 miles</td>--}}
{{--            <td class="">15 MPG</td>--}}
{{--            <td class="">--}}
{{--                <div class="btn-group btn-group-sm" role="group">--}}
{{--                    <button class="editBtn rounded-start w-80px"--}}
{{--                            data-bs-target="#markHours" data-bs-toggle="modal">Mark--}}
{{--                        Hours</button>--}}
{{--                    <a href="{{ url('EquipmentHistory') }}" target="_blank">--}}
{{--                        <button class="blueBtn rounded-end">History</button>--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--            </td>--}}
{{--        </tr>--}}


        </tbody>
    </table>
</div>

<div class="modal fade" id="markHour" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="equipment_mark_form">

                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Mark Hours
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Location</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" id="eq_location"
                                       value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Operating Hours</label>
                            <div class="input-group">
                                <input  type="text" autocomplete="off" class="input rounded" id="eq_operating_hours"
                                       value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Mileage/Usage Count</label>
                            <div class="input-group">
                                <input  type="text" autocomplete="off" class="input rounded" id="eq_mileage"
                                       value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px"> Fuel Consumption</label>
                            <div class="input-group">
                                <input  type="text" autocomplete="off" class="input rounded" id="eq_fuel_consumption"
                                       value="">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var staffEquipmenttable;

        $(document).on('click','#staffEquipmentTab',function(){
            initializeStaffEquipmentDataTable();
        });

        function initializeStaffEquipmentDataTable() {
            if ($.fn.DataTable.isDataTable('#staffEquipmentTable')) {
                $('#staffEquipmentTable').DataTable().destroy();
            }

            staffEquipmenttable= $('#staffEquipmentTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                paging: true,
                dom: 'lfrtip',
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: {
                    url: "{{ url('staff-equipment.data') }}",
                    type: "GET",
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'equipment_id', name: 'equipment_id'},
                    {data: 'equipment_type', name: 'equipment_type'},
                    {data: 'equipment_name', name: 'equipment_name'},
                    {data: 'model', name: 'model'},
                    {data: 'serial_number', name: 'serial_number'},
                    {data: 'registration_number', name: 'registration_number'},
                    {data: 'purchase_date', name: 'purchase_date'},
                    {data: 'assigned_by', name: 'assigned_by'},
                    {data: 'attachment', name: 'attachment', orderable: false, searchable: false},
                    {data: 'last_location', name: 'last_location'},
                    {data: 'operating_hours', name: 'operating_hours'},
                    {data: 'mileage_usage', name: 'mileage_usage'},
                    {data: 'fuel_consumption', name: 'fuel_consumption'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                order: [[1, 'asc']],
            });
        }

        // Set id in the form when the modal is opened
        $(document).on('click', '.eq-model', function () {
            const equipmentId = $(this).data('id');
            $('#equipment_mark_form').data('id', equipmentId); // Store ID in the form
        });

        $('#equipment_mark_form').on('submit', function (e) {
            e.preventDefault(); // Prevent the default form submission

            const equipmentId = $(this).data('id');


            let formData = {
                equipment_id: equipmentId,
                location: $('#eq_location').val(),
                operating_hours: $('#eq_operating_hours').val(),
                mileage: $('#eq_mileage').val(),
                fuel_consumption: $('#eq_fuel_consumption').val(),
            };

            // AJAX Request
            $.ajax({
                url: '/save-equipment-mark-hours', // Replace with your backend route
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token for Laravel
                },

                success: function(response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#markHour').modal('hide');
                        staffEquipmenttable.ajax.reload();


                    }
                },

                error: function (xhr) {
                    // Show error messages

                        alert('An unexpected error occurred.');
                }
            });
        });

    });
</script>
