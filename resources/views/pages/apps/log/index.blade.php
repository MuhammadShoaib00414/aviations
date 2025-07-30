    <x-default-layout>
        @section('title')
            Logs
        @endsection
        <style>
            #LogTable tr {
                background: white !important
            }

            #LogTable td {
                border: 1px solid #ddd !important
            }
        </style>
        <div class=" d-flex align-items-start">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="#">Admin</a></li>
                    <li><a href="#" class="secondStep w-200px">Logs</a></li>
                </ul>
            </div>
        </div>
        <form id="FilterForm">
            <div class="card my-2">
                <div class="card-body py-3 px-5">
                    <div class="row ">
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">Module</label>
                            <select autocomplete="off" class="input rounded h-25px" id="module_id" name="module_id[]"
                                data-allow-clear="true" data-close-on-select="false" data-placeholder="Select Module"
                                multiple="multiple">
                                <option value="select-all">Select all</option>
                                @foreach ($modules as $module)
                                    <option value="{{ $module->id }}">{{ ucwords($module->subname) }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">Sub Module</label>
                            <select autocomplete="off" disabled class="input rounded h-25px" id="sub_module_id"
                                name="sub_module_id[]" data-allow-clear="true" data-close-on-select="false"
                                data-placeholder="Select Sub Module" multiple="multiple">
                                <option value="select-all">Select all</option>
                                @foreach ($submodules as $module)
                                    <option value="{{ $module->id }}" data-parent="{{ $module->parent_id }}">
                                        {{ ucwords($module->subname) }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">User</label>
                            <select class="input rounded h-25px " id="user_id" name="user_id[]"
                                data-allow-clear="true" data-close-on-select="false" data-placeholder="Select User"
                                multiple="multiple">
                                <option value="select-all">Select all</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ ucwords($user->name) }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">Actions</label>
                            <select class="input rounded h-25px " id="action" name="action">
                                <option value="">Select Action</option>
                                <option value="Created">Create</option>
                                <option value="Updated">Update</option>
                                <option value="Deleted">Delete</option>
                            </select>
                        </div>
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">From</label>
                            <input name="fromDate" id="fromDate" class="input rounded h-25px datepicker">
                        </div>
                        <div class="col-lg-2 mt-4">
                            <label class="mb-0 ms-2">To</label>
                            <input name="toDate" id="toDate" class="input rounded h-25px datepicker">
                        </div>
                    </div>
                </div>
                <div class="card-footer p-3">

                    <div class=" mt-2 d-flex justify-content-end">
                        <button type="button" id="resetBtn"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button type="submit"
                            class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                            Search
                            <i class="fa-search  fa-solid"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table mt-4 tableStandard" id="LogTable">
                <thead class="text-center">
                    <tr>
                        <th class="px-3 align-middle text-center">S.No</th>
                        <th class="px-5 align-middle" nowrap="nowrap">Module</th>
                        <th class="px-5 align-middle" nowrap="nowrap">Sub Module</th>
                        <th class="px-5 align-middle" nowrap="nowrap">Detail</th>
                        <th class="px-5 align-middle text-center">Previous Values</th>
                        <th class="px-5 align-middle text-center">New Values</th>
                        <th class="px-5 align-middle text-center">Action</th>
                        <th class="px-5 align-middle text-center">User</th>
                        <th class="px-5 align-middle text-center">Time</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- <tr>
                        <td>1</td>
                        <td>Flights</td>
                        <td>X3 FRA S24</td>
                        <td></td>
                        <td>SCHEDULE: X3 FRA S24<br>
                            FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                            AIRCRAFT TYPE ID: 756<br>
                            AC:<span class="text-danger"> Removed</span> <br>CAPACITY C<br>
                            CAPACITY Y:<br>
                            FLIGHT NUMBER ID: 2097<br>
                            PTD: <span class="text-success">20-Aug-24 03:30</span><br>
                            STD: <span class="text-success">20-Aug-24 03:30</span><br>
                            DEPARTURE DATE: <span class="text-success">2024-08-20</span><br>
                            PTA: <span class="text-success">20-Aug-24 05:45</span><br>
                            STA: <span class="text-success">20-Aug-24 05:45</span><br>
                            ARRIVAL DATE:<span class="text-success"> 2024-08-20</span><br>
                            PAX C BOOKED:<br>
                            PAXY BOOKED:<br>
                            REMARK<br>
                            ID: 56980<br>
                        </td>
                        <td class="text-success">Created</td>
                        <td> Leo morica
                        </td>
                        <td>2023-12-17 14:28
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Flights</td>
                        <td> X3 FRA S24</td>
                        <td>SCHEDULE: X3 FRA S24<br>
                            FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                            AIRCRAFT TYPE ID: 756<br>
                        </td>
                        <td>SCHEDULE: X3 FRA-LHR S24<br>
                            FLIGHT: X3-2128 (STD: 03:30:00 - STA:05:45:00)<br>
                            AIRCRAFT TYPE ID: 756<br>
                        </td>
                        <td class="text-info">Updated</td>
                        <td> Leo morica
                        </td>
                        <td>2023-12-17 14:28
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Flights</td>
                        <td> X3 FRA S24</td>
                        <td>
                        </td>
                        <td>
                        </td>
                        <td class="text-danger">Deleted</td>
                        <td>Savash Aley
                        </td>
                        <td>2024-01-12 12:00
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Services</td>
                        <td>CKIN</td>
                        <td>
                            INCLUDE ALL STATIONS: False<br>
                            DEPARTURE SERVICE: True<br>
                            DEP STAFF REQ: 2<br>
                            DEP STAFF MIN: 1<br>
                            DEP REPORT TIME: 90<br>
                            DEP RELEASE TIME: 15<br>
                            ARRIVAL SERVICE: True<br>
                            ARR STAFF REQ: 2<br>
                            ARR STAFF MIN: 1<br>
                            ARR REPORT TIME: 45<br>
                            ARR RELEASE TIME: 15<br>
                            TURNAROUND SERVICE: True<br>
                            TURN STAFF REQ: 1<br>
                            TURN STAFF MIN: 1<br>
                            TURN REPORT TIME: 60<br>
                            TURN RELEASE TIME: 15
                        </td>
                        <td>
                            INCLUDE ALL STATIONS: False<br>
                            DEPARTURE SERVICE: True<br>
                            DEP STAFF REQ: 2<br>
                            DEP STAFF MIN: 1<br>
                            DEP REPORT TIME: 90<br>
                            DEP RELEASE TIME: 15<br>
                            ARRIVAL SERVICE: True<br>
                            ARR STAFF REQ: 2<br>
                            ARR STAFF MIN: 1<br>
                            ARR REPORT TIME: 45<br>
                            ARR RELEASE TIME: 15<br>
                            TURNAROUND SERVICE: True<br>
                            TURN STAFF REQ: 1<br>
                            TURN STAFF MIN: 1<br>
                            TURN REPORT TIME: 60<br>
                            TURN RELEASE TIME: 15
                        </td>
                        <td class="text-info">Updated</td>
                        <td>John Doe</td>
                        <td>2025-05-01 10:30</td>
                    </tr>

                    <!-- New QH-GATE Row -->
                    <tr>
                        <td>5</td>
                        <td>Services</td>

                        <td>GATE</td>
                        <td></td>
                        <td>
                            INCLUDE ALL STATIONS: False<br>
                            DEPARTURE SERVICE: True<br>
                            DEP STAFF REQ: 2<br>
                            DEP STAFF MIN: 1<br>
                            DEP REPORT TIME: 60<br>
                            DEP RELEASE TIME: 0<br>
                            ARRIVAL SERVICE: False
                        </td>
                        <td class="text-success">Created</td>
                        <td>Cecilia Schumacher</td>
                        <td>2025-05-06 08:47</td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Training And Ofice Duty</td>
                        <td>OPS Duty</td>
                        <td>
                            CONDITION FROM: 14-May-25<br>
                            CONDITION TO: 14-May-25
                        </td>
                        <td>
                            CONDITION FROM: 14-May-25<br>
                            CONDITION TO: 14-May-25
                        </td>
                        <td class="text-info">Updated</td>
                        <td>John Smith</td>
                        <td>2025-05-27 10:00</td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Training And Ofice Duty</td>
                        <td>Admin Duty</td>
                        <td>
                            CONDITION FROM: 25-Apr-25<br>
                            CONDITION TO: 25-Apr-25
                        </td>
                        <td>
                            CONDITION FROM: 25-Apr-25<br>
                            CONDITION TO: 25-Apr-25
                        </td>
                        <td class="text-info">Updated</td>
                        <td>Sarah Johnson</td>
                        <td>2025-05-27 10:01</td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Training And Ofice Duty</td>
                        <td>William Smith,Finance Duty</td>
                        <td>

                        </td>
                        <td>
                            CONDITION: TRAINING<br>
                            AIRLINE: Removed<br>
                            CONDITION FROM: 05-May-25<br>
                            CONDITION TO: 05-May-25<br>
                            NOTES: airport college
                        </td>
                        <td class="text-success">Created</td>
                        <td>Carsten Folker</td>
                        <td>2025-05-27 10:02</td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Training And Ofice Duty</td>
                        <td>William Smith,Ground Service</td>
                        <td>

                        </td>
                        <td>
                            CONDITION: TRAINING<br>
                            AIRLINE: Removed<br>
                            CONDITION FROM: 18-Apr-25<br>
                            CONDITION TO: 18-Apr-25<br>
                            NOTES: DGR9/10
                        </td>
                        <td class="text-success">Created</td>
                        <td>Anjaleena Baburaj</td>
                        <td>2025-05-27 10:03</td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>Training And Ofice Duty </td>
                        <td>William Smith,Ramp Duty</td>
                        <td>

                        </td>
                        <td>
                            CONDITION: TRAINING<br>
                            AIRLINE: Removed<br>
                            CONDITION FROM: 17-Apr-25<br>
                            CONDITION TO: 17-Apr-25<br>
                            NOTES: 11.2.6/SMS
                        </td>
                        <td class="text-success">Created</td>
                        <td>Raza Hussain</td>
                        <td>2025-05-27 10:04</td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>Training And Ofice Duty </td>
                        <td>William Smith,CKIN Duty</td>
                        <td>

                        </td>
                        <td>
                            CONDITION: TRAINING<br>
                            AIRLINE: Removed<br>
                            CONDITION FROM: 16-Apr-25<br>
                            CONDITION TO: 16-Apr-25<br>
                            NOTES: 11.2.3.8
                        </td>
                        <td class="text-success">Created</td>
                        <td>Wajiha Siddiqui</td>
                        <td>2025-05-27 10:05</td>
                    </tr>
                    <tr>
                        <td>12</td>
                        <td>Training And Ofice Duty </td>
                        <td>William Smith,TRC Duty</td>
                        <td>

                        </td>
                        <td>
                            CONDITION: TRAINING<br>
                            AIRLINE: Removed<br>
                            CONDITION FROM: 24-Apr-25<br>
                            CONDITION TO: 24-Apr-25<br>
                            NOTES: BA training Dennis
                        </td>
                        <td class="text-success">Created</td>
                        <td>Faraz Noor</td>
                        <td>2025-05-27 10:06</td>
                    </tr> --}}
                </tbody>
            </table>
        </div>
        @push('scripts')
            <script>
                $(document).ready(function() {

                    function MultiSelect2(element) {
                        $(element).select2({
                            dropdownAutoWidth: true,
                            closeOnSelect: false,
                            templateSelection: function(data) {
                                if (data.id === 'select-all') return data.text; // don't show × for select-all
                                return data.text;
                            }
                        });

                        $(element).on('select2:select', function(e) {
                            const selectedValue = e.params.data.id;
                            const $select = $(this);

                            if (selectedValue === "select-all") {
                                $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                                    true);
                                $select.trigger('change');
                                $select.select2("close");
                            }
                        });

                        $(element).on('change', function() {
                            const $select = $(this);
                            const allOptions = $select.find('option:not([value="select-all"])');
                            const selectedOptions = $select.find('option:not([value="select-all"]):selected')
                                .length;
                            const allSelected = selectedOptions === allOptions.length;

                            if (allSelected) {
                                $select.find('option[value="select-all"]').prop('selected', true).text(
                                    "Select All");
                            } else {
                                $select.find('option[value="select-all"]').prop('selected', false).text(
                                    "Select All");
                            }

                            const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);
                            if (anyOptionUnselected) {
                                $select.find('option[value="select-all"]').prop('selected', false).text(
                                    "Select All");
                            }

                            // Show count like "3 selected"
                            if (selectedOptions > 0) {
                                $select.next('span.select2').find('ul').html(
                                    `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                                );
                            } else {
                                $select.next('span.select2').find('ul').html('');
                            }
                        });
                    }

                    MultiSelect2('#module_id')
                    MultiSelect2('#sub_module_id')
                    MultiSelect2('#user_id')
                    $('#action').select2()


                    const allSubModules = $('#sub_module_id option').clone();


                    $('#module_id').on('change', function() {
                        const moduleIds = $(this).val();

                        if (moduleIds && moduleIds.length > 0) {

                            const filteredSubModules = allSubModules.filter(function() {

                                const isSelectAllOption = $(this).val() === "select-all" || $(this).text()
                                    .toLowerCase().includes("select-all");

                                return !isSelectAllOption && moduleIds.includes($(this).data(
                                    'parent').toString()) || $(
                                    this).val() === "";
                            });

                            var firstOption = $('#sub_module_id option:first');
                            $('#sub_module_id').empty()
                                .append(firstOption)
                                .append(filteredSubModules)
                                .val("")
                                .show()
                                .trigger('change');
                            $("#sub_module_id").prop("disabled", false);

                        } else {
                            $("#sub_module_id").val([]).trigger("change");
                            $("#sub_module_id").prop("disabled", true);
                        }
                    });

                    function LogDataFetch() {
                        LogTable = $('#LogTable').DataTable({
                            processing: true,
                            searching: true,
                            enableExport: true,
                            paging: true,
                            pageLength: 500,

                            lengthMenu: [
                                [10, 25, 50, 100, 500, -1],
                                [10, 25, 50, 100, 500, "All"]
                            ],
                            dom: 'lfrtip',
                            scrollX: true,
                            fixedHeader: true,
                            fixedColumns: {
                                leftColumns: 2,
                            },
                            ajax: {
                                url: "{{ route('admin.logs.data') }}",
                                data: {
                                    filter_status: 'Y',
                                    module_id: $('#module_id').val(),
                                    submodule_id: $('#sub_module_id').val(),
                                    user_id: $('#user_id').val(),
                                    action: $('#action').val(),
                                    fromDate: $('#fromDate').val(),
                                    toDate: $('#toDate').val(),
                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                },
                                type: "POST",
                            },
                            columns: [{
                                    data: 'DT_RowIndex',
                                    searchable: false,
                                    sortable: true,
                                    // class: 'fw-bold'
                                },
                                {
                                    data: 'module',
                                    class: 'text-nowrap text-start'
                                },
                                {
                                    data: 'subModule',
                                    class: 'text-nowrap text-start'
                                },
                                {
                                    data: 'detail',
                                    class: 'text-nowrap text-start'
                                },
                                {
                                    data: 'previous_value',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'new_value',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'action',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'user',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'time',
                                    class: 'text-nowrap  text-start'
                                },

                            ],
                            "order": [],
                            "columnDefs": [{
                                "orderable": true, // Columns sortable hain
                                "sorting": false, // Initial state me sorting off
                            }],
                            initComplete: function() {
                                const $tableWrapper = $('#LogTable').closest(
                                    '.dataTables_wrapper');
                                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                    .first(); // Use first to avoid multiple matches
                                enableHorizontalScrollOnDrag($scrollBody);
                            }

                        });
                    }

                    LogDataFetch()

                    $('#FilterForm').submit(function(e) {
                        e.preventDefault();

                        var table = $('#LogTable').DataTable();

                        if ($.fn.DataTable.isDataTable('#LogTable')) {
                            table.destroy();
                            $('#LogTable tbody').empty();
                        }

                        LogDataFetch();

                    })

                    $('#resetBtn').on('click', function() {
                        $('#FilterForm')[0].reset();

                        $('#module_id').val('').trigger('change')
                        $('#sub_module_id').val('').trigger('change')
                        $('#user_id').val('').trigger('change')
                        $('#action').val('').trigger('change')

                        var table = $('#LogTable').DataTable();

                        if ($.fn.DataTable.isDataTable('#LogTable')) {
                            table.destroy();
                            $('#LogTable tbody').empty();
                        }

                    })
                })
            </script>
        @endpush
    </x-default-layout>
