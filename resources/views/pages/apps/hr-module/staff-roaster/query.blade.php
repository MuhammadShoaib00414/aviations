
<form id="queryDataForm">
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">

                <div class="col-lg-2 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Airport</label>
                    <div class="input-group">
                        <select name="airport_ids[]" id="airport_field_id" class="airport_field_id input rounded h-25px" multiple>

                            @foreach($handling_airlines as $airports )
                                <option value="{{ $airports->id }}">  {{ $airports->icao_code }} | {{ $airports->iata_code }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Staff</label>
                    <div class="input-group">
                        <select name="staff_ids[]"  class="staff_field_id input rounded h-25px" id="staff_field_id" multiple>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Condition</label>
                    <div class="input-group d-flex">
                        <select name="condition_ids[]"  id="condition_field_id"
                                class="condition_field_id input rounded h-25px"  multiple>
                            @foreach($conditions as $condition)
                                <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                            @endforeach

                        </select>
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">SLA</label>
                    <div class="input-group">
                        <select name="sla_ids[]" id="sla_field_id" class="sla_field_id input rounded h-25px" multiple>
                            @foreach($sla as $service )
                                <option value="{{ $service->id }}">{{ $service->abbr }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Airline</label>
                    <div class="input-group">
                        <select name="airline_ids[]" id="airline_field_id" multiple class="multiselect input rounded h-25px" >
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}">
                                    {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Shift</label>
                    <div class="input-group">

                        <select name="shift_ids[]" id="shift_field_id" class="shift_field_id input rounded h-25px" multiple>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                            @endforeach

                        </select>

                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Start Date</label>
                    <div class="input-group">
                        <input id="startTime" name="text" autocomplete="off"
                               class="input rounded h-25px datetimepicker-input" value="">
                    </div>
                </div>
                <div class="col-lg-1 col-sm-6 mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">End Date</label>
                    <div class="input-group">
                        <input id="endTime" name="text" autocomplete="off"
                               class="input rounded h-25px datetimepicker-input" value="">
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-0">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4" fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="button" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px" id="searchBtn">
                        Search<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px" viewBox="0 0 512.000000 512.000000" fill="white" stroke="white" preserveAspectRatio="xMidYMid meet">

                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                        40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                        -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                        20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                        45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                        -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                        293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z">
                                </path>
                                <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                        49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                        -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                        96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                        -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                        24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                        -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                        115 -145 321 -181 364 -47 55 -115 77 -176 55z"></path>
                                <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                        -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                        -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                        -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                        202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                        105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                        154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                        -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                        -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                        23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"></path>
                            </g>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
 </form>


    <div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search"
                   id="airlineOperatorSearch" name="datatables-search"
                   class="input rounded py-2 w-250px ps-15" placeholder="Search"
                   fdprocessedid="ol4mhp">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns pe-4">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                    id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                    id="filter_status">

                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table mt-1 tableStandard" id="queryTable">
        <thead class="text-center">
        <tr>
            <th class="px-5 align-middle text-center w-1">No.</th>
            <th class="px-5 align-middle text-center w-1">Staff</th>
            <th class="px-5 align-middle text-center w-1">Station</th>
            <th class="px-5 align-middle text-center w-1">Condition</th>
            <th class="px-5 align-middle text-center w-1">Shift</th>
            <th class="px-5 align-middle text-center w-1">Airline</th>
            <th class="px-5 align-middle text-center w-1">Service</th>
            <th class="px-5 align-middle text-center w-1">Note</th>
            <th class="px-5 align-middle text-center w-1" nowrap="nowrap">PLN-Start Date Time</th>
            <th class="px-5 align-middle text-center w-1" nowrap="nowrap">ACT-Start Date Time</th>
            <th class="px-5 align-middle text-center w-1" nowrap="nowrap">PLN-Release Date Time</th>
            <th class="px-5 align-middle text-center w-1" nowrap="nowrap">ACT-Release Date Time</th>
            <th class="px-5 align-middle text-center w-1" >Actions</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>





<div class="modal fade" id="EditQuery" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="modelFormData">
                <div class="modal-body py-2">
                    <div class="row">
                        <input type="hidden" id="query_id" value="">
                        <!-- Other input fields as in your HTML -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Staff</label>
                            <div class="input-group">
                                <input id="staff_id" type="text" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <!-- Condition Multi-select -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Condition</label>
                            <select name="condition_ids" id="conditions_id" class=" input rounded h-25px" >
                            </select>
                        </div>
                        <!-- SLA Multi-select -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">SLA</label>
                            <select name="sla_ids" id="slas_id" class="input rounded h-25px" >
                            </select>
                        </div>
                        <!-- Airline Multi-select -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Airline</label>
                            <select name="airline_ids" id="airlines_id" class=" input rounded h-25px" >
                            </select>
                        </div>
                        <!-- Shift Select -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Shift</label>
                            <select name="shift_ids" id="shift_ids" class="shift_field_id input rounded h-25px">
                            </select>
                        </div>
                        <!-- Start and End Time Inputs -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Start</label>
                            <div class="input-group">
                                <input id="start_time" type="text" autocomplete="off" class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">End</label>
                            <div class="input-group">
                                <input id="end_time" type="text" autocomplete="off" class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" id="submitEdit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.staff_field_id').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
            $('.condition_field_id').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
            $('.sla_field_id').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
            $('.airport_field_id').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
            $('.shift_field_id').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
        });

        // var queryDataTable = $('#queryTable').DataTable({});
        $(document).on('click', '#searchBtn', function () {
            const staff_field_id = $('#staff_field_id').val();
            const condition_field_id = $('#condition_field_id').val();
            const sla_field_id = $('#sla_field_id').val();
            const airport_field_id = $('#airport_field_id').val();
            const airline_field_id = $('#airline_field_id').val();
            const shift_field_id = $('#shift_field_id').val();
            const start = $('#startTime').val();
            const end = $('#endTime').val();

            $.ajax({
                url: '{{ url('querySearchReport') }}',
                type: 'get',
                data: {
                    staff_id: staff_field_id,
                    condition_id: condition_field_id,
                    sla_id: sla_field_id,
                    airport_id: airport_field_id,
                    airline_id: airline_field_id,
                    shift_id: shift_field_id,
                    start: start,
                    end: end
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if ($.fn.DataTable.isDataTable('#queryTable')) {
                        $('#queryTable').DataTable().clear().destroy();
                    }

                   queryDataTable =   $('#queryTable').DataTable({
                        processing: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                        fixedHeader: true,
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 3
                        },
                        data: response.data,
                        columns: [
                            { data: 'no' },
                            { data: 'staff' },
                            { data: 'station' },
                            { data: 'condition' },
                            { data: 'shift' },
                            { data: 'airline' },
                            { data: 'service' },
                            { data: 'note' },
                            { data: 'time_in' },
                            { data: 'actual_time_in' },
                            { data: 'time_out' },
                            { data: 'actual_time_out' },
                            {
                                data: null,
                                render: function (data, type, row) {
                                    return `
                                <button class="editBtn editQueryModel rounded-start" data-bs-toggle="modal"  data-id="${row.id}">Edit</button>
                                <button class="deleteBtn delQueryData rounded-end" data-id="${row.id}">Delete</button>`;
                                }
                            }
                        ],
                        drawCallback: function () {
                            // Event listeners for dynamically added elements
                            $('.editBtn').on('click', function () {
                                const id = $(this).data('id');
                                prefillEditModal(id);
                            });

                            $('.deleteBtn').on('click', function () {
                                const id = $(this).data('id');
                                console.log('Delete button clicked for ID:', id);
                                // Add delete logic here if needed
                            });
                        }
                    });
                },
                error: function (xhr) {
                    alert('An error occurred: ' + xhr.responseText);
                }
            });
        });


        // Edit Model Data
        $(document).on('click', '.editQueryModel', function () {
            const id = $(this).data('id');

            $.ajax({
                url: `/query/${id}/edit`, // Endpoint to fetch data
                method: 'GET',
                success: function (data) {

                    $('#query_id').val(data.id);
                    $('#staff_id').val(data.staff);

                    // Populate select fields with options from the server
                    $('#conditions_id').empty().append(
                        data.conditions.map(cond => `<option value="${cond.id}">${cond.name}</option>`)
                    ).val(data.condition_ids).trigger('change');
                    $('#conditions_id').select2();

                    $('#slas_id').empty().append(
                        data.slas.map(sla => `<option value="${sla.id}">${sla.abbr}</option>`)
                    ).val(data.sla_ids).trigger('change');
                    $('#slas_id').select2();


                    $('#airlines_id').empty().append(
                        data.airlines.map(airline => `<option value="${airline.id}">${airline.iata} | ${airline.icao}</option>`)
                    ).val(data.airline_ids).trigger('change');
                    $('#airlines_id').select2();

                    $('#shift_ids').empty().append(
                        data.shifts.map(shift => `<option value="${shift.id}">${shift.shift_name}</option>`)
                    ).val(data.shift_ids);
                    $('#shift_ids').select2();

                    $('#start_time').val(data.start);
                    $('#end_time').val(data.end);


                    $('#EditQuery').modal('show'); // Open the modal
                },
                error: function () {
                    alert('Failed to load data. Please try again.');
                }
            });
        });

    // Update Model Data
        $(document).on('click', '#submitEdit', function (e) {
            e.preventDefault();

            const id = $('#query_id').val();

            // Collect the form data
            const formData = {
                id: id,
                staff: $('#staff_id').val(),
                condition_id: $('#conditions_id').val(),
                sla_id: $('#slas_id').val(),
                airline_id: $('#airlines_id').val(),
                shift_id: $('#shift_ids').val(),
                start: $('#start_time').val(),
                end: $('#end_time').val(),
            };

            // Send the data via Ajax to the update route
            $.ajax({
                url: `/query/${id}`,
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    $('#EditQuery').modal('hide');
                    toastr.success(response.message);
                    $("#searchBtn").click();
                },
                error: function () {
                    alert('Failed to update data. Please try again.');
                }
            });
        });

        // Delete Data
        $(document).on('click', '.delQueryData', function () {
            const id = $(this).data('id');

            if (confirm('Are you sure you want to delete this record?')) {

                $.ajax({
                    url: `/query-delete/${id}`,  // URL for delete action
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  // CSRF token for security
                    },
                    success: function (response) {
                        // Reload DataTable and show a success message
                        toastr.success(response.message);
                        $("#searchBtn").click();
                    },
                    error: function () {
                        alert('Failed to delete data. Please try again.');
                    }
                });
            }
        });








    </script>

@endpush
