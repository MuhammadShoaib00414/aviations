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

            #LogTable_wrapper .dataTables_length {
                padding-right: 1rem !important;
            }

            #PageLogTable_wrapper .dataTables_length {
                padding-right: 1rem !important;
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
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Activity Log View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                        data-bs-toggle="tab" href="#LogTab" aria-selected="true" role="tab" tabindex="-1">
                        Logs</button>
                </li>
            @endcan
            @can('Page View Log View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" href="#pageView" aria-selected="false" role="tab" tabindex="-1">
                        Page View Logs</button>
                </li>
            @endcan

        </ul>
        <div class="tab-content">
            @can('Activity Log View')
                <div class="tab-pane show  active" id="LogTab" role="LogTab">
                    <form id="FilterForm">
                        <div class="card my-2">
                            <div class="card-body py-3 px-5">
                                <div class="row ">
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">Module</label>
                                        <select autocomplete="off" class="input rounded h-25px" id="module_id"
                                            name="module_id[]" data-allow-clear="true" data-close-on-select="false"
                                            data-placeholder="Select Module" multiple="multiple">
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
                                            data-allow-clear="true" data-close-on-select="false"
                                            data-placeholder="Select User" multiple="multiple">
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
                            </tbody>
                        </table>
                    </div>
                </div>
            @endcan

            @can('Page View Log View')
                <div class="tab-pane" id="pageView">
                    <form id="PageFilterForm">
                        <div class="card my-2">
                            <div class="card-body py-3 px-5">
                                <div class="row ">
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">Module</label>
                                        <select autocomplete="off" class="input rounded h-25px" id="page_module_id"
                                            name="module_id[]" data-allow-clear="true" data-close-on-select="false"
                                            data-placeholder="Select Module" multiple="multiple">
                                            <option value="select-all">Select all</option>
                                            @foreach ($modules as $module)
                                                <option value="{{ $module->id }}">{{ ucwords($module->subname) }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">User</label>
                                        <select class="input rounded h-25px " id="page_user_id" name="user_id[]"
                                            data-allow-clear="true" data-close-on-select="false"
                                            data-placeholder="Select User" multiple="multiple">
                                            <option value="select-all">Select all</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ ucwords($user->name) }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">Actions</label>
                                        <select class="input rounded h-25px " id="page_action" name="action">
                                            <option value="">Select Action</option>
                                            <option value="View">View</option>
                                            <option value="Edit">Edit</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">From</label>
                                        <input name="fromDate" id="page_fromDate"
                                            class="input rounded h-25px datepicker">
                                    </div>
                                    <div class="col-lg-2 mt-4">
                                        <label class="mb-0 ms-2">To</label>
                                        <input name="toDate" id="page_toDate" class="input rounded h-25px datepicker">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer p-3">

                                <div class=" mt-2 d-flex justify-content-end">
                                    <button type="button" id="PageResetBtn"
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
                    <div class="row mt-2">
                        <div class="col mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns pe-4">
                                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table tableStandard mt-2" id="PageLogTable">
                            <thead class="h-20px">
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">No</th>
                                    <th class="text-center align-middle text-nowrap px-5">Name</th>
                                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                                    <th class="text-center align-middle text-nowrap px-5">Module</th>
                                    <th class="text-center align-middle text-nowrap px-5">URL</th>
                                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                                    <th class="text-center align-middle text-nowrap px-5">User Role</th>
                                    <th class="text-center align-middle text-nowrap px-5">Log Date</th>
                                </tr>

                            </thead>
                            <tbody>
                                {{-- <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 06:31</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:31</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:51</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 08:15</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 06:31</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:31</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:51</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 08:15</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 06:31</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:31</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>View</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 07:51</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Shubh</td>
                                <td>Opmanyu</td>
                                <td>DUS</td>
                                <td>Staff Watch</td>
                                <td>Staff-watch/123321/edit</td>
                                <td>Edit</td>
                                <td></td>
                                <td class="text-success">GRANTED</td>
                                <td>2024-07-30 08:15</td>
                            </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            @endcan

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

                    MultiSelect2('#page_module_id')
                    MultiSelect2('#page_user_id')
                    $('#page_action').select2()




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
                                    class: 'text-start'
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

                    function PageLogDataFetch() {
                        PageLogTable = $('#PageLogTable').DataTable({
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
                                url: "{{ route('admin.pageLog.data') }}",
                                data: {
                                    filter_status: 'Y',
                                    module_id: $('#page_module_id').val(),
                                    user_id: $('#page_user_id').val(),
                                    action: $('#page_action').val(),
                                    fromDate: $('#page_fromDate').val(),
                                    toDate: $('#page_toDate').val(),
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
                                    data: 'name',
                                    class: 'text-nowrap text-start'
                                },

                                {
                                    data: 'base',
                                    class: 'text-nowrap text-start'
                                },
                                {
                                    data: 'module',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'path',
                                    class: 'text-start'
                                },
                                {
                                    data: 'action',
                                    class: 'text-nowrap  text-start'
                                },
                                {
                                    data: 'user_role',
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
                                const $tableWrapper = $('#PageLogTable').closest(
                                    '.dataTables_wrapper');
                                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                    .first(); // Use first to avoid multiple matches
                                enableHorizontalScrollOnDrag($scrollBody);
                            }

                        });
                    }

                    let PageLogDataTable = false;

                    $('button[href="#pageView"]').on('shown.bs.tab', function() {
                        if (!PageLogDataTable) {
                            PageLogDataTable = true;
                            if ($.fn.DataTable.isDataTable('#PageLogTable')) {
                                $('#PageLogTable').DataTable().destroy();
                                $('#PageLogTable tbody').empty();

                            }
                            PageLogDataFetch();
                        }
                    });

                    $('#PageFilterForm').submit(function(e) {
                        e.preventDefault();

                        var table = $('#PageLogTable').DataTable();

                        if ($.fn.DataTable.isDataTable('#PageLogTable')) {
                            table.destroy();
                            $('#PageLogTable tbody').empty();
                        }

                        PageLogDataFetch();

                    })

                    $('#PageResetBtn').on('click', function() {
                        $('#PageFilterForm')[0].reset();

                        $('#page_module_id').val('').trigger('change')
                        $('#page_user_id').val('').trigger('change')
                        $('#page_action').val('').trigger('change')

                        var table = $('#PageLogTable').DataTable();

                        if ($.fn.DataTable.isDataTable('#PageLogTable')) {
                            table.destroy();
                            $('#PageLogTable tbody').empty();
                        }

                    })
                })
            </script>
        @endpush
    </x-default-layout>
