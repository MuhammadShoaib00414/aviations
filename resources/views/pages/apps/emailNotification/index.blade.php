<x-default-layout>
    <style>
        .ck.ck-toolbar>.ck-toolbar__items>:not(.ck-toolbar__line-break) {
            margin-right: 0px !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title', 'Delay Diversion')
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page" class="w-200px">Email Notification</a></li>
                <li><a href="#" class="w-200px">Delay Diversion</a></li>
            </ul>
        </div>
    </div>

    <div class="row mt-2">
        <div class="add-button col-lg-3 col-sm-6  text-md-start mt-1">

            @can('Delay Diversion Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 " data-bs-toggle="modal"
                    data-bs-target="#{{ $modalId }}">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Email Group
                </button>
            @endcan
        </div>
        <div class="col-lg-9 col-sm-6 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable mt-4 tableStandard" id="emailGroupsTable">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 w-1">No</th>
                    <th class="text-nowrap px-5">Group Name</th>
                    <th class="text-nowrap px-5">Email Address</th>
                    <th class="text-nowrap px-5">Diverted Flights</th>
                    <th class="text-nowrap px-5">Auto Created Flights</th>
                    <th class="text-nowrap px-5">Disabled</th>
                    <th class="text-nowrap px-5">Details</th>
                    <th class="text-nowrap px-5">Actions</th>
                </tr>
            </thead>
        </table>
    </div>
    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalLabel }}"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light" id="{{ $modalLabel }}">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        {{ $modalTitle }}
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">

                    <div class="row">
                        <div class="col-sm-12 my-5 d-flex">
                            <label class="mb-0 w-225px">{{ $groupNameLabel }}</label>
                            <div class="input-group">
                                <input required="" type="text" name="group_name" autocomplete="off"
                                    class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Addresses</label>
                            <div class="input-group mb-2">
                                <textarea required="" type="text" name="email_addresses" autocomplete="off" class="input rounded" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">

                            <label class="w-175px text-start mt-1"></label>
                            <label class="w-115px text-start mt-1">Diverted Flights</label>
                            <div class="form-check ps-0 pe-15">
                                <input name="diverted_flights" class="mt-2 border-0" type="checkbox" role="switch"
                                    id="divertedFlightsSwitch">
                            </div>
                            <label class="w-150px text-start mt-1">Auto Created
                                Flights</label>
                            <div class="form-check ps-0 pe-15">
                                <input name="auto_created_flights" class="mt-2 border-0" type="checkbox"
                                    role="switch" id="autoCreatedFlightsSwitch">
                            </div>
                            <label class="w-50px text-start mt-1">Disabled</label>
                            <div class="form-check ps-8">
                                <input name="disabled" class="mt-2 border-0" type="checkbox" role="switch"
                                    id="disabledSwitch">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Details</label>
                            <div class="input-group mb-2">
                                <textarea required="" type="text" name="details" autocomplete="off" class="input rounded" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Subject</label>
                            <div class="input-group mb-2">
                                <input required type="text" name="email_subject" autocomplete="off" class="input rounded" value="Flight {Flight_No} Delayed">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">CC</label>
                            <div class="input-group mb-2">
                                <input required="" type="text" name="cc" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">BC</label>
                            <div class="input-group mb-2">
                                <input required="" type="text" name="bc" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                        <label class="mb-0 w-225px">Email Body</label>
                        <div class="input-group mb-2">
                            <textarea required="" type="text" name="email_body" autocomplete="off" class="input rounded ckeditor" rows="3" id="editor1">
                                Dear Concerned,<br><br>
                                Flight {Flight_No} has been delayed.<br><br>
                                <strong>Delay Details:</strong><br>
                                - <strong>Delay Type:</strong> {delay_type}<br>
                                - <strong>Delay Code:</strong> {delay_code}<br>
                                - <strong>Delay Time:</strong> {delay_date}<br><br>
                                Regards,<br><br>
                                GSRM
                            </textarea>
                        </div>
                    </div>



                    </div>
                </div>
                <div class="modal-footer">
                    <button
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                        id="submitFormBtn">{{ $submitButtonLabel }} <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editEmailGroupModal" tabindex="-1" role="dialog"
        aria-labelledby="editEmailGroupLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Email Group
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row mt-3">
                        <div class="col-sm-12 d-flex">
                            <label class="mb-0 w-225px">Group Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="editgroup_name" autocomplete="off"
                                    class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Addresses</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="editemail_addresses" autocomplete="off" class="input rounded"
                                    rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="w-175px text-start mt-1"></label>
                            <label class="w-115px text-start mt-1">Diverted Flights</label>
                            <div class="form-check ps-0 pe-15">
                                <input name="editdiverted_flights" class="mt-2 border-0" type="checkbox"
                                    role="switch" id="editdivertedFlightsSwitch">
                            </div>
                            <label class="w-150px text-start mt-1">Auto Created
                                Flights</label>
                            <div class="form-check ps-0 pe-15">
                                <input name="editauto_created_flights" class="mt-2 border-0" type="checkbox"
                                    role="switch" id="editautoCreatedFlightsSwitch">
                            </div>
                            <label class="w-50px text-start mt-1">Disabled</label>
                            <div class="form-check ps-8">
                                <input name="editdisabled" class="mt-2 border-0" type="checkbox" role="switch"
                                    id="editdisabledSwitch">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Details</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="editdetails" autocomplete="off" class="input rounded"
                                    rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Subject</label>
                            <div class="input-group mb-2">
                                <input required type="text" name="editemail_subject" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">CC</label>
                            <div class="input-group mb-2">
                                <input required type="text" name="editcc" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">BC</label>
                            <div class="input-group mb-2">
                                <input required type="text" name="editbc" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Body</label>
                            <div class="input-group mb-2">
                                <textarea required type="text" name="editemail_body" autocomplete="off" class="input rounded ckeditor" rows="3" id="editor2">
                                    Dear Concerned<br>
                                    <br>
                                    Flight {Flight_No} has been delayed because of {delay_reason} for {delay_duration} minutes.<br>
                                    <br>
                                    Regards,

                                    <br><br><br>

                                    GSRM
                                </textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1"
                        id="editemailbtn">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
        <script>
            let editorInstance = null; // Store the CKEditor instance globally

            document.querySelectorAll('textarea.ckeditor').forEach((textarea) => {
                ClassicEditor
                    .create(textarea)
                    .then((editor) => {
                        console.log('Editor initialized:', editor);
                        editorInstance = editor; // Store the editor instance

                        // Update the editor content when the modal is shown
                        $('#editEmailGroupModal').on('show.bs.modal', function() {
                            if (editorInstance) {
                                // Fetch the email_body data from the fetched record
                                const emailBody = $('textarea[name="editemail_body"]').val();
                                editorInstance.setData(emailBody); // Set CKEditor content
                            }
                        });
                    })
                    .catch((error) => {
                        console.error('Error initializing editor:', error);
                    });
            });
        </script>

        <script>
            $(document).ready(function() {

                $('#{{ $modalId }}').on('hidden.bs.modal', function() {
                    resetFormFields();
                });
                $('#{{ $modalId }}').on('show.bs.modal', function(e) {
                    if ($(e.relatedTarget).hasClass('add-new-btn')) {
                        resetFormFields();
                    }
                });
                $('#submitFormBtn').on('click', function() {
                    var formData = {
                        group_name: $('input[name="group_name"]').val(),
                        email_addresses: $('textarea[name="email_addresses"]').val(),
                        diverted_flights: $('#divertedFlightsSwitch').prop('checked') ? 1 : 0,
                        auto_created_flights: $('#autoCreatedFlightsSwitch').prop('checked') ? 1 : 0,
                        details: $('textarea[name="details"]').val(),
                        disabled: $('#disabledSwitch').prop('checked') ? 1 : 0,
                        cc: $('input[name="cc"]').val(),
                        bc: $('input[name="bc"]').val(),
                        email_body: $('textarea[name="email_body"]').val(),
                        email_subject: $('input[name="email_subject"]').val(),
                    };
                    var url = "{{ route('admin.emailNotificationGroups.store') }}";

                    $.ajax({
                        type: 'POST',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#{{ $modalId }}').modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                $('#emailGroupsTable').DataTable().ajax.reload();
                            }
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            var response = xhr.responseJSON;
                            if (response.errors) {
                                console.log(response.errors);
                            } else {
                                console.error(xhr.responseText);
                            }
                        }
                    });
                });
                var EmailGroup = $('#emailGroupsTable').DataTable({
                    ajax: "{{ route('admin.emailNotificationGroups.index') }}",
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    reportName: "Export Airline Handling Airports",
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Delay-Diversion",
                            filename: 'Delay-Diversion_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Delay-Diversion"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Delay-Diversion",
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
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'group_name',
                            name: 'group_name'
                        },
                        {
                            data: 'email_addresses',
                            name: 'email_addresses'
                        },
                        {
                            data: 'diverted_flights',
                            name: 'diverted_flights',
                            class: 'text-center',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'auto_created_flights',
                            name: 'auto_created_flights',
                            class: 'text-center',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'disabled',
                            name: 'disabled',
                            class: 'text-center',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'details',
                            name: 'details'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                var action = '';

                                var canEdit = @json(auth()->user()->can('Delay Diversion Edit'));
                                var canDelete = @json(auth()->user()->can('Delay Diversion Delete'));
                                if (canEdit) {
                                    action +=
                                        '<button class=" editBtn edit-btn rounded-start w-45px" data-id="' +
                                        row
                                        .id + '">Edit</button>'
                                }
                                if (canDelete) {
                                    action +=
                                        '<button class=" deleteBtn delete-btn rounded-end w-45px" data-id="' +
                                        row
                                        .id + '">Delete</button>';
                                }
                                // return '<button class=" editBtn edit-btn rounded-start" data-id="' + row
                                //     .id + '">Edit</button>' +
                                //     '<button class=" deleteBtn delete-btn rounded-end" data-id="' + row
                                //     .id + '">Delete</button>';
                                return action;
                            }
                        }
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#emailGroupsTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    }
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    EmailGroup.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    EmailGroup.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    EmailGroup.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    EmailGroup.button('.buttons-copy').trigger();
                });
                $('#emailGroupsTable').on('click', '.edit-btn', function() {
                    var groupId = $(this).data('id');

                    $.ajax({
                        type: 'GET',
                        url: "{{ route('admin.emailNotificationGroups.edit', ':id') }}".replace(':id',
                            groupId),
                        success: function(data) {
                            console.log("Received Data:", data);
                            if (data.status === 'success') {
                                populateEditModal(data.emailNotificationGroup);
                            } else {
                                console.error(data.message);
                            }
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            console.error(xhr.responseText);
                        }
                    });
                });

                function populateEditModal(data) {
                    if (data) {
                        console.log("Data received for edit modal:", data); // Debugging: Log the data

                        // Populate basic fields
                        $('input[name="editgroup_name"]').val(data.group_name);
                        $('textarea[name="editemail_addresses"]').val(data.email_addresses);
                        $('#editdivertedFlightsSwitch').prop('checked', data.diverted_flights == 1);
                        $('#editautoCreatedFlightsSwitch').prop('checked', data.auto_created_flights == 1);
                        $('textarea[name="editdetails"]').val(data.details);
                        $('#editdisabledSwitch').prop('checked', data.disabled == 1);

                        // Populate new fields
                        $('input[name="editcc"]').val(data.cc); // Populate CC field
                        $('input[name="editbc"]').val(data.bc); // Populate BC field
                        $('input[name="editemail_subject"]').val(data.email_subject);
                        // Populate Email Body field
                        $('textarea[name="editemail_body"]').val(data.email_body); // Set the value in the textarea

                        // Update CKEditor content if it's initialized
                        if (editorInstance) {
                            editorInstance.setData(data.email_body); // Set CKEditor content
                        } else {
                            console.error("CKEditor instance not found.");
                        }

                        // Set the ID for the update button
                        $('#editemailbtn').data('id', data.id);

                        // Show the modal
                        $('#editEmailGroupModal').modal('show');
                    } else {
                        console.error("Data is undefined or null.");
                    }
                }

                $('#editemailbtn').on('click', function() {
                    // Check if CKEditor is initialized
                    if (!editorInstance) {
                        console.error("CKEditor instance is not initialized.");
                        return;
                    }

                    // Update the <textarea> with the current content of CKEditor
                    const updatedEmailBody = editorInstance.getData(); // Get the updated content from CKEditor
                    $('textarea[name="editemail_body"]').val(updatedEmailBody); // Update the <textarea>

                    // Prepare the form data
                    var formData = {
                        group_name: $('input[name="editgroup_name"]').val(),
                        email_addresses: $('textarea[name="editemail_addresses"]').val(),
                        diverted_flights: $('#editdivertedFlightsSwitch').prop('checked') ? 1 : 0,
                        auto_created_flights: $('#editautoCreatedFlightsSwitch').prop('checked') ? 1 : 0,
                        details: $('textarea[name="editdetails"]').val(),
                        disabled: $('#editdisabledSwitch').prop('checked') ? 1 : 0,
                        cc: $('input[name="editcc"]').val(), // Add CC field
                        bc: $('input[name="editbc"]').val(), // Add BC field
                        email_subject: $('input[name="editemail_subject"]').val(),
                        email_body: $('textarea[name="editemail_body"]').val(), // Add Email Body field
                    };

                    var groupId = $(this).data('id');
                    var url = "{{ route('admin.emailNotificationGroups.update', ':id') }}".replace(':id', groupId);

                    // Submit the form data via AJAX
                    $.ajax({
                        type: 'PUT',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#editEmailGroupModal').modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                $('#emailGroupsTable').DataTable().ajax.reload();
                            }
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            var response = xhr.responseJSON;
                            if (response.errors) {
                                console.log(response.errors);
                            } else {
                                console.error(xhr.responseText);
                            }
                        }
                    });
                });


                $('#emailGroupsTable').on('click', '.delete-btn', function() {
                    var groupId = $(this).data('id');
                    var deleteUrl = "{{ route('admin.emailNotificationGroups.destroy', ':id') }}";
                    deleteUrl = deleteUrl.replace(':id', groupId);

                    var result = confirm('Are you sure you want to delete this record?');


                    if (result) {

                        axios.delete(deleteUrl)
                            .then(function(response) {
                                if (response.data.success) { // Ensure response format matches backend
                                    // Display the flash message
                                    $('#flash-message-container').html(response.data.flasher);

                                    // Reload the DataTable
                                    $('#emailGroupsTable').DataTable().ajax.reload();
                                }
                            })
                            .catch(function(error) {
                                console.error('Error deleting record:', error);
                                alert('Failed to delete the record. Please try again later.');
                            });

                    }

                });


                function resetFormFields() {
                    $('input[name="group_name"]').val('');
                    $('textarea[name="email_addresses"]').val('');
                    $('#divertedFlightsSwitch').prop('checked', false);
                    $('#autoCreatedFlightsSwitch').prop('checked', false);
                    $('textarea[name="details"]').val('');
                    $('#disabledSwitch').prop('checked', false);
                    $('#submitFormBtn').removeAttr('data-edit-id');
                }
            });
        </script>
    @endpush
</x-default-layout>
