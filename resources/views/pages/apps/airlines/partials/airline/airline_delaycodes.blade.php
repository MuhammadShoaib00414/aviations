<style>
    .delay .select2 {
        width: 91% !important;
    }
</style>
<div class="row">
    <div class="col ms-0 searchCol ps-0">
        @can('Airline Detail Delay Codes Create')
            @if ($mode === 'edit')
                <div class="d-flex align-items-center position-relative my-1">
                    <div class="add-button col-lg-4 text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                            data-bs-target="#addnewdelaymodal1" id="addNewDelayButton">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Delay
                        </button>
                    </div>
                </div>
            @endif
        @endCan
    </div>
    <div class="col-sm-5 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboardDelay">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcelDelay">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsvDelay">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdfDelay">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($mode === 'edit')
    <div class="delete-data fw-medium fs-5 dc-desk row align-items-center">
        @can('Airline Detail Delay Codes Delete')
            <div class="col-sm-7 d-flex ps-10 align-items-center">
                <div class="w-90px d-flex align-items-center">
                    <input class="border border-1 border-black select-all-checkbox h-15px w-15px" flight-for="Live"
                        type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
                    <label class="mb-3" for="selectAllFNCheckbox">Select All</label>
                </div>
                <div class="ps-1">
                    <button type="button" id="DeleteDelayButton" class="deleteBtn rounded fs-7 py-1">Delete selected delay
                        codes</button>
                </div>
            </div>
        @endCan
        <div class="col-lg-5 col-sm-6">
            <div class="d-flex justify-content-end">
                <label class="w-150px">Notification Group</label>
                <select name="email_notification_group" class="w-150px input rounded h-30px ms-lg-2">
                    <option value="" selected>Select</option>
                    @foreach ($emailNotificationGroups as $group)
                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                    @endforeach
                </select>
                <button type="button" class="ms-lg-2 btn btn-primary btn-sm apply-selected-btn">Apply</button>
            </div>

            <div class="d-flex justify-content-end mt-2">
                <label class="w-150px">Type</label>
                <select name="group_type" class="w-150px input rounded h-30px ms-lg-2">
                    <option value="" selected>Select</option>
                    <option value="controllable_delays">Controllable Delays</option>
                    <option value="uncontrollable_delays">Uncontrollable Delays</option>
                </select>
                <button type="button" class="ms-lg-2 btn btn-primary btn-sm apply-type-btn">Apply</button>
            </div>
        </div>

    </div>
@endif

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_deley1">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="px-2 sorting_disabled" scope="col" style="width: 50px !important">Sel</th>
                <th class="px-3 align-middle text-center" scope="col">No.</th>
                <th class="px-3" scope="col">Group</th>
                <th class="px-3" scope="col" nowrap="nowrap">Group (Local)</th>
                {{-- <th class="px-3" scope="col">Airline</th> --}}
                <th class="px-3" scope="col" nowrap="nowrap">Code - Numeric Alpha</th>
                <th class="px-3" scope="col" nowrap="nowrap">Code - Alpha</th>
                <th class="px-3" scope="col" nowrap="nowrap">Email Notification Group</th>
                <th class="px-3" scope="col" nowrap="nowrap">Group Type</th>
                <th class="px-3" scope="col">Description</th>
                <th class="px-3" scope="col" nowrap="nowrap">Description (Local)</th>
                <th class="px-3" scope="col">Explanation</th>
                <th class="px-3" scope="col" nowrap="nowrap">Explanation (Local)</th>
                <th class="px-3" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>
<div class="modal fade" id="addnewdelaymodal1" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add New Delay for {{ $airline_name->name }}
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">*Code (Numeric)</label>
                        <div class="input-group">
                            <input required="" type="text" id="numericCode" name="numeric_code"
                                autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">Code (Alpha)</label>
                        <div class="input-group">
                            <input required="" id="alphaCode" name="alpha_code" name="numeric_code"
                                autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">Description</label>
                        <div class="input-group">
                            <input required="" id="description" name="description" name="numeric_code"
                                autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">Description (Local)</label>
                        <div class="input-group">
                            <input required="" id="descriptionLocal" name="description_local" name="numeric_code"
                                autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">Explanation</label>
                        <div class="input-group">
                            <input required="" type="text" id="explanation" name="explanation"
                                name="numeric_code" autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class=" w-200px">Explanation (Local)</label>
                        <div class="input-group">
                            <input required="" type="text" id="explanationLocal" name="explanation_local"
                                name="numeric_code" autocomplete="off" class="input rounded">

                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Delay Codes</label>
                        <div class="input-group delay">
                            <select id="delayCodeGroupsDropdown" name="delay_code_group_id"
                                class="input rounded h-25px w-285px">
                                <option value="">Select Delay Codes</option>
                                @foreach ($delayCodeGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="bg-transparent border-0 pe-0" id="openNewGroupModal">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-7 mb-3">
                        <label class="w-200px">Email Notification</label>
                        <div class="input-group">
                            <select id="emailNotificationGroupsDropdown" name="email_notification_group_id"
                                class="input rounded h-25px">
                                <option value="" disabled selected>Select Email Notification</option>
                                @foreach ($emailNotificationGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-4">
                <button type="button"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                    id="add-btn" data-dismiss="modal">Save <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>
<!-- New Group Modal -->
<div class="modal fade" id="newGroupModal" style="z-index: 99999999" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add New Group
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-sm-12 d-flex">
                    <label for="newGroupName" class="w-150px">Group Name</label>
                    <input type="text" id="newGroupName" class="input rounded">
                </div>
                <div class="col-sm-12 d-flex mt-7">
                    <label for="newGroupLocalName" class="w-150px">Group Name (Local)</label>
                    <input type="text" id="newGroupLocalName" class="input rounded">
                </div>
            </div>
            <div class="modal-footer py-4">
                <button type="button" id="saveNewGroupBtn"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                    <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="Editnewdelaymodal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Update Delay for {{ $airline_name->name }}
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <!-- Code (Numeric) Field -->
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-200px">*Code (Numeric)</label>
                        <div class="input-group">
                            <input required="" type="text" id="editnumericCode" name="editnumeric_code"
                                autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Code (Alpha) Field -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Code (Alpha)</label>
                        <div class="input-group">
                            <input required="" type="text" id="editalphaCode" name="editalpha_code"
                                autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Description Field -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Description</label>
                        <div class="input-group">
                            <input required="" type="text" id="editdescription" name="editdescription"
                                autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Description (Local) Field -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Description (Local)</label>
                        <div class="input-group">
                            <input required="" type="text" id="editdescriptionLocal"
                                name="editdescription_local" autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Explanation Field -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Explanation</label>
                        <div class="input-group">
                            <input required="" type="text" id="editexplanation" name="editexplanation"
                                autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Explanation (Local) Field -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Explanation (Local)</label>
                        <div class="input-group">
                            <input required="" type="text" id="editexplanationLocal"
                                name="editexplanation_local" autocomplete="off" class="input rounded">
                        </div>
                    </div>
                    <!-- Delay Codes Dropdown -->
                    <div class="col-sm-12 d-flex mt-7">
                        <label class="w-200px">Delay Codes</label>
                        <div class="input-group delay">
                            <select id="editdelayCodeGroupsDropdown" name="editdelay_code_group"
                                class="input rounded h-25px w-285px">
                                <option value="">Select Delay Codes</option>
                                @foreach ($delayCodeGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="bg-transparent border-0 pe-0" id="openNewGroupModalEdit">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <!-- Email Notification Group Dropdown -->
                    <div class="col-sm-12 d-flex mt-7 mb-3">
                        <label class="w-200px">Email Notification</label>
                        <div class="input-group">
                            <select id="editemailNotificationGroupsDropdown" name="editemail_notification_group_id"
                                class="input rounded h-25px">
                                <option value="" disabled selected>Select Email Notification</option>
                                @foreach ($emailNotificationGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1"
                    id="edit-btndelay" data-dismiss="modal">Save Changes <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>



@push('scripts')
    <script>
        $(document).ready(function() {

            $('#delayCodeGroupsDropdown, #emailNotificationGroupsDropdown')
                .select2({
                    dropdownAutoWidth: true,
                    dropdownParent: $('#addnewdelaymodal1'),
                    width: '100%'
                });
            $('#editdelayCodeGroupsDropdown, #editemailNotificationGroupsDropdown').select2({
                dropdownAutoWidth: true,
                dropdownParent: $('#Editnewdelaymodal'),
                width: '100%'
            })
            $('#editnewGroup').prop('disabled', true);

            $('#editdelayCodeGroupsDropdown').change(function() {
                var selectedGroupId = $(this).val();
                if (selectedGroupId) {
                    $('#editnewGroup').prop('disabled', true);
                } else {
                    $('#editnewGroup').prop('disabled', false);
                }
            });

            $('#editnewGroup').on('input', function() {
                var newGroupValue = $(this).val();
                if (newGroupValue) {
                    $('#editdelayCodeGroupsDropdown').prop('disabled', true);
                } else {
                    $('#editdelayCodeGroupsDropdown').prop('disabled', false);
                }
            });

            $("#selectAllFNCheckbox").on("change", function() {
                var isChecked = $(this).prop("checked");

                $('.DelaySelect').prop("checked", isChecked);
            })
        });

        function clearFormFields() {
            $('#numericCode').val('');
            $('#alphaCode').val('');
            $('#description').val('');
            $('#descriptionLocal').val('');
            $('#explanation').val('');
            $('#explanationLocal').val('');
            $('#delayCodeGroupsDropdown').val('').trigger('change');
            $('#newGroup').val('');
            $('#newGroupLocal').val('');
            $('#emailNotificationGroupsDropdown').val('').trigger('change');
        }

        $(document).ready(function() {
                $('#editdelayCodeGroupsDropdown, #editnewGroup').prop('disabled', false);

                $('#editdelayCodeGroupsDropdown').on('change', function() {
                    var editselectedGroup = $(this).val();
                    $('#editnewGroup').prop('disabled', editselectedGroup !== '');
                });

                $('#editnewGroup').on('input', function() {
                    var newGroupValue = $(this).val();
                    $('#editdelayCodeGroupsDropdown').prop('disabled', newGroupValue !== '');
                });

                $('#addNewDelayButton').on('click', function() {
                    clearFormFields();
                    autofillActiveAirline();
                });

                var airlineId = window.location.pathname.split('/').pop();
                var delayTable;

                function initializeDelayCodeDataTable() {
                    if ($.fn.DataTable.isDataTable('#kt_table_deley1')) {
                        $('#kt_table_deley1').DataTable().destroy();
                    }
                    delayTable = $('#kt_table_deley1').DataTable({
                                processing: true,
                                serverSide: true,
                                searching: true,
                                enableExport: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [
                                    [10, 25, 50, 100, 500, -1],
                                    [10, 25, 50, 100, 500, "All"]
                                ],
                                initComplete: function() {
                                    const $tableWrapper = $('#kt_table_deley1').closest(
                                        '.dataTables_wrapper');
                                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                        .first(); // Use first to avoid multiple matches
                                    enableHorizontalScrollOnDrag($scrollBody);
                                },
                                dom: 'lfrtip',
                                buttons: [{
                                        extend: 'excelHtml5',
                                        title: () => "Airline-Delay_code",
                                        filename: 'Airline-Delay_code_' + new Date().toISOString().slice(0, 10),
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    },
                                    {
                                        extend: 'csvHtml5',
                                        text: 'CSV',
                                        title: () => "Airline-Delay_code"
                                    },
                                    {
                                        extend: 'pdfHtml5',
                                        title: () => "Airline-Delay_code",
                                        orientation: 'landscape',
                                        pageSize: 'A2',
                                        customize: (doc) => {
                                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                            doc.content[1].layout = {
                                                hLineWidth: () => 0.5,
                                                vLineWidth: () => 0.1,
                                                paddingLeft: () => 4,
                                                paddingRight: () => 4
                                            };
                                        }
                                    },
                                    {
                                        extend: 'copyHtml5', // Add Copy Button
                                        text: 'Copy to Clipboard', // Customize button text
                                        exportOptions: {
                                            columns: ':visible' // Export only visible columns
                                        }
                                    }
                                ],
                                fixedHeader: true,
                                scrollX: true,
                                fixedColumns: {
                                    leftColumns: 3,
                                },
                                ajax: {
                                    url: "{{ route('admin.airline.delaycodes.index') }}",
                                    data: {
                                        airline_id: airlineId
                                    },
                                    data1: function(d) {
                                        d.airline_id = airlineId;

                                    },
                                    type: "GET",
                                },
                                columns: [
                                    {
                                        data: 'sel',
                                        name: 'sel',
                                        orderable: false,
                                        searchable: false,
                                        className: 'text-center',
                                        render: function(data, type, full, meta) {
                                            return '<input type="checkbox" class="select-checkbox DelaySelect" data-id="' +
                                                data + '';
                                        }
                                    },
                                    {
                                        data: 'DT_RowIndex',
                                        name: 'DT_RowIndex',
                                        orderable: false,
                                        searchable: false,
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'group',
                                        name: 'group',
                                        class: 'text-nowrap',
                                        render: function(data, type, row) {
                                            return data !== '' ? data : '-';
                                        }
                                    },
                                    {
                                        data: 'groupLocal',
                                        name: 'groupLocal',
                                        class: 'text-nowrap'
                                    },
                                    // {
                                    //     data: 'airline',
                                    //     name: 'airline',
                                    //     class: 'text-nowrap',
                                    //     defaultContent: '-'
                                    // },
                                    {
                                        data: 'numeric_code',
                                        name: 'numeric_code',
                                        defaultContent: '-'
                                    },
                                    {
                                        data: 'alpha_code',
                                        name: 'alpha_code',
                                        class: 'text-nowrap',
                                        defaultContent: '-'
                                    },
                                    {
                                        data: 'email_notification_group',
                                        name: 'email_notification_group',
                                    },
                                    {
                                        data: 'group_type',
                                        name: 'group_type',
                                    },
                                    {
                                        data: 'description',
                                        class: 'text-nowrap',
                                        name: 'description',
                                        defaultContent: '-'
                                    },
                                    {
                                        data: 'description_local',
                                        name: 'description_local',
                                        defaultContent: '-'
                                    },
                                    {
                                        data: 'explanation',
                                        name: 'explanation',
                                        class: 'text-nowrap',
                                        defaultContent: '-'
                                    },
                                    {
                                        data: 'explanation_local',
                                        name: 'explanation_local',
                                        defaultContent: '-'
                                    },
                                    @if ($mode == 'edit') {
                            data: null,
                            name: 'Actions',
                            class: 'text-nowrap',
                            render: function (data, type, row) {
                                var actions = '';
                                var editUrl = "{{ route('admin.airline.delaycodes.update', ':id') }}"
                                    .replace(':id', row.id);
                                    @if (auth()->user()->can('Airline Detail Delay Codes Edit'))
                                actions +=
                                    '<button  class="editBtn rounded-start w-45px" id="edit-delay" data-toggle="modal" data-target="#Editnewdelaymodal" data-id="' +
                                    row.id + '">Edit</button>'; @endif
                                    @if (auth()->user()->can('Airline Detail Delay Codes Delete')) actions += '<button id="delaydlt-btn_' + row.id +
                                        '" class="deleteBtn rounded-end w-45px" data-id="' + row.id +
                                        '">Delete</button>'; @endif
                                    return actions;
                                }
                            }
                            @elseif($mode == 'view') {
                                data: null,
                                name: 'Actions',
                                render: function() {
                                    return '';
                                },
                                visible: false
                            },
                            @endif


                        ],
                         "order": [],
                    "columnDefs": [{
                        "orderable": true, // Columns sortable hain
                        "sorting": false, // Initial state me sorting off
                    }],
                    createdRow: function(row, data, dataIndex) {
                        $('td:eq(1)', row).html(dataIndex + 1);
                    },
                });
            // Export to CSV
            $('.exportCsvDelay').on('click', function() {
                delayTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcelDelay').on('click', function() {
                delayTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdfDelay').on('click', function() {
                delayTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboardDelay').on('click', function() {
                delayTable.button('.buttons-copy').trigger();
            }); delayTable.fixedHeader.adjust();
        }

        $(document).on('click', '#delcode', function() {
            initializeDelayCodeDataTable();
        })

        $(document).on('click', '#add-btn', function() {
            var airlineId = window.location.pathname.split('/').pop(); // Extract airline ID from URL

            var numericCode = $('input[name="numeric_code"]').val();
            var alphaCode = $('input[name="alpha_code"]').val();
            var description = $('input[name="description"]').val();
            var descriptionLocal = $('input[name="description_local"]').val();
            var explanation = $('input[name="explanation"]').val();
            var explanationLocal = $('input[name="explanation_local"]').val();

            var selectedGroup = $('#delayCodeGroupsDropdown').val();
            var newGroup = $('input[name="new_group"]').val();
            var newGroupLocal = $('input[name="new_group_local"]').val();
            var emailNotificationGroupId = $('#emailNotificationGroupsDropdown').val();
            var groupValue = selectedGroup !== '' ? selectedGroup : newGroup;

            // Proceed with the AJAX request to store the delay
            $.ajax({
                url: `/admin/airline/${airlineId}/delaycodes`, // Dynamically set the URL
                type: "POST",
                data: {
                    numeric_code: numericCode,
                    alpha_code: alphaCode,
                    description: description,
                    description_local: descriptionLocal,
                    explanation: explanation,
                    explanation_local: explanationLocal,
                    airline: airlineId, // Set airline from the URL, no need to get it from input field
                    delay_code_group_id: groupValue,
                    group_local: newGroupLocal,
                    email_notification_group_id: emailNotificationGroupId,
                    _token: "{{ csrf_token() }}",
                },
                success: function(data) {
                    if (data.success) {
                        var newGroupId = data.delay_code_group_id;
                        $('#addnewdelaymodal1').modal('hide');
                        delayTable.ajax.reload();
                        $('#flash-message-container').html(data.flasher);
                    }
                },

                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'An error occurred. Please try again.' // Message
                    );
                    // toastr.error('An error occurred. Please try again.');
                }
            });
        });


        $(document).on('click', '#edit-delay', function() {
            var editId = $(this).data('id'); // Get the selected delay code ID
            console.log(editId);
            $('#edit-btndelay').data('edit-id', editId); // Store the id in the button

            // AJAX request to fetch the data for the selected delay code
            $.ajax({
                url: "{{ route('admin.airline.delaycodes.fetchData') }}", // Ensure this route is correct
                type: "GET",
                data: {
                    id: editId
                },
                success: function(data) {
                    // Ensure data exists and populate fields with the fetched data
                    if (data) {
                        $('#editnumericCode').val(data.numeric_code);
                        $('#editalphaCode').val(data.alpha_code);
                        $('#editdescription').val(data.description);
                        $('#editdescriptionLocal').val(data.description_local);
                        $('#editexplanation').val(data.explanation);
                        $('#editexplanationLocal').val(data.explanation_local);

                        // Set the selected Delay Code Group in the dropdown
                        if (data.delay_code_group_id) {
                            $('#editdelayCodeGroupsDropdown').val(data.delay_code_group_id)
                                .trigger('change');
                        }

                        // Set the selected Email Notification Group in the dropdown
                        if (data.email_notification_group && data.email_notification_group
                            .id) {
                            $('#editemailNotificationGroupsDropdown').val(data
                                .email_notification_group.id).trigger('change');
                        }


                        // Now, open the modal
                        $('#Editnewdelaymodal').modal('show');
                    } else {
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'Failed to load delay code data.' // Message
                        );
                        // Swal.fire({
                        //     icon: 'error',
                        //     title: 'Error',
                        //     text: 'Failed to load delay code data.',
                        // });
                    }
                },
                error: function(xhr, status, error) {

                    console.error(xhr.responseText);
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'An error occurred while fetching the data.' // Message
                    );
                    // Swal.fire({
                    //     icon: 'error',
                    //     title: 'Error',
                    //     text: 'An error occurred while fetching the data.',
                    // });
                }
            });
        });


        $(document).on('click', '#edit-btndelay', function() {
            var editId = $('#edit-btndelay').data('edit-id'); // Get the selected delay code ID
            var selectedGroup = $('#editdelayCodeGroupsDropdown').val();
            var newGroup = $('#editnewGroup').val();
            var groupValue = selectedGroup !== '' ? selectedGroup : newGroup;

            // Extract the airline ID from the URL
            var airlineId = window.location.pathname.split('/')
                .pop(); // Extract airline ID from the URL

            // AJAX request to update the delay code
            $.ajax({
                url: "{{ route('admin.airline.delaycodes.update', ['id' => ':id']) }}".replace(
                    ':id', editId),
                type: "POST", // Use PUT or PATCH for updating, depending on your API setup
                data: {
                    id: editId,
                    editnumeric_code: $('#editnumericCode').val(),
                    editalpha_code: $('#editalphaCode').val(),
                    editdescription: $('#editdescription').val(),
                    editdescription_local: $('#editdescriptionLocal').val(),
                    editexplanation: $('#editexplanation').val(),
                    editexplanation_local: $('#editexplanationLocal').val(),
                    editairline: airlineId, // Pass the airline ID extracted from the URL
                    editgroup: groupValue,
                    editnew_group_local: $('#editnewGroupLocal').val(),
                    editemail_notification_group_id: $('#editemailNotificationGroupsDropdown')
                        .val(),
                    _token: "{{ csrf_token() }}",
                },

                success: function(response) {
                    if (response.success) {
                        $('#Editnewdelaymodal').modal('hide');
                        delayTable.ajax.reload();
                        $('#flash-message-container').html(response.flasher);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'An error occurred. Please try again.' // Message
                    );
                    // toastr.error('An error occurred. Please try again.');
                }
            });
        });

        function getSelectedAirlineId(inputElement, datalistId) {
            var enteredValue = inputElement.val().trim().toLowerCase();
            var matchingOption = $(datalistId + ' option').filter(function() {
                return $(this).text().trim().toLowerCase() === enteredValue;
            });

            if (matchingOption.length > 0) {
                return matchingOption.data('id'); // Return the ID of the selected airline
            } else {
                return null; // If no match is found, return null
            }
        }

        function resetForm() {
            $('#selectAllCheckbox').prop('checked', false);
            $('select[name="email_notification_group"]').val('');
            $('select[name="group_type"]').val('');
        }

        $(document).on('change', '#selectAllCheckbox', function() {
            var isChecked = $(this).prop('checked');
            $('.select-checkbox').prop('checked', isChecked);
        });
        $('.apply-selected-btn').click(function() {
            var selectedIds = $('.select-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            var selectedEmailNotificationGroupId = $('select[name="email_notification_group"]').val();
            if (selectedIds.length > 0 && selectedEmailNotificationGroupId) {
                $.ajax({
                    url: "{{ route('admin.airline.delaycodes.updateSelectedEntries') }}",
                    type: "POST",
                    data: {
                        ids: selectedIds,
                        email_notification_group: selectedEmailNotificationGroupId,
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            delayTable.ajax.reload();
                            resetForm();

                        }
                    },


                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'An error occurred while updating delay codes. Please check the console for more details.' // Message
                        );
                        // alert(
                        //     'An error occurred while updating delay codes. Please check the console for more details.'
                        // );
                    }
                });
            } else {
                renderFlasher(
                    'error', // Type (success/error/warning/info)
                    'Error', // Title
                    'Please select items and an email notification group to apply entries.' // Message
                );
                // alert('Please select items and an email notification group to apply entries.');
            }
        });
        $('#DeleteDelayButton').click(function() {
            var selectedIds = $('.select-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length > 0) {
                if (confirm('Are you sure you want to delete the selected items?')) {
                    $.ajax({
                        url: "{{ route('admin.airline.delaycodes.destroy') }}",
                        type: "DELETE",
                        data: {
                            ids: selectedIds,
                            airlineId: airlineId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                delayTable.ajax.reload();
                                $('#flash-message-container').html(response.flasher);
                            }
                        },

                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                'n error occurred while deleting delay codes. Please check the console for more details' // Message
                            );
                            // alert(
                            //     'An error occurred while deleting delay codes. Please check the console for more details.'
                            // );
                        }
                    });
                }

            } else {
                // alert('Please select items to delete.');
                renderFlasher(
                    'error', // Type (success/error/warning/info)
                    'Error', // Title
                    'Please select items to delete' // Message
                );
            }
        });

        // Type Delay Button

        $('.apply-type-btn').click(function() {
            var selectedIds = $('.select-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            var group_type = $('select[name="group_type"]').val();
            if (selectedIds.length > 0 && group_type) {
                $.ajax({
                    url: "{{ route('admin.airline.delaycodes.updateType') }}",
                    type: "POST",
                    data: {
                        ids: selectedIds,
                        group_type: group_type,
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            delayTable.ajax.reload();
                            resetForm();

                        }
                    },


                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'An error occurred while updating delay codes. Please check the console for more details.' // Message
                        );
                        // alert(
                        //     'An error occurred while updating delay codes. Please check the console for more details.'
                        // );
                    }
                });
            } else {
                renderFlasher(
                    'error', // Type (success/error/warning/info)
                    'Error', // Title
                    'Please select delay type and at least one item to apply changes.'
                );

            }
        });


        $(document).on('click', '[id^="delaydlt-btn_"]', function() {
        var selectedId = $(this).data('id');

        if (confirm('Are you sure?')) {
            $.ajax({
                url: "{{ route('admin.airline.delaycodes.destroy') }}",
                type: "DELETE",
                data: {
                    ids: [selectedId],
                    airlineId: airlineId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        delayTable.ajax.reload();
                        $('#flash-message-container').html(response.flasher);
                    }
                },

                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert(
                        'An error occurred while deleting the delay code. Please check the console for more details.'
                    );
                }
            });
        }
        })
        });




        $(document).ready(function() {
            $('#openNewGroupModal').on('click', function() {
                $('#newGroupModal').modal('show');
            });
            $('#openNewGroupModalEdit').on('click', function() {
                $('#newGroupModal').modal('show');
            });
            // When the Save Group button is clicked
            $('#saveNewGroupBtn').on('click', function() {
                var newGroupName = $('#newGroupName').val();
                var newGroupLocalName = $('#newGroupLocalName').val();

                // Validate the fields (you can add more validation if needed)
                if (!newGroupName) {
                    alert('Please enter a new group name.');
                    return;
                }

                // Send the data to the server to create the new group
                $.ajax({
                    url: "{{ route('admin.airline.delaycodes.addGroup') }}",
                    type: "POST",
                    data: {
                        new_group: newGroupName,
                        new_group_local: newGroupLocalName,
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {

                        if (response.success) {
                            // On success, append the new group to the "Delay Codes" dropdown
                            var newGroup = response.group;

                            // Append the new group to the dropdown
                            $('#delayCodeGroupsDropdown').append(
                                `<option value="${newGroup.id}">${newGroup.group_name}</option>`
                            );

                            // Automatically select the newly added group
                            $('#delayCodeGroupsDropdown').val(newGroup.id).trigger('change');

                            $('#editdelayCodeGroupsDropdown').append(
                                `<option value="${newGroup.id}">${newGroup.group_name}</option>`
                            );

                            // Clear the fields and close the modal
                            $('#newGroupModal').modal('hide');
                            $('#newGroupName').val('');
                            $('#newGroupLocalName').val('');

                            $('#flash-message-container').html(response.flasher);
                        }
                    },
                    error: function(xhr) {
                        // Display the error flash message
                        $('#flash-message-container').html(xhr.responseJSON.flasher);
                    }

                });
            });
        });
    </script>
@endpush
