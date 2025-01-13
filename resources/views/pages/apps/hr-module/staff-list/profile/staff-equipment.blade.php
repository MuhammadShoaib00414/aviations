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

    });
</script>
