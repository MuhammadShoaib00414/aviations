<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
    License/Approvals
    @endsection
    <style>
        .ck.ck-toolbar>.ck-toolbar__items>:not(.ck-toolbar__line-break) {
            margin-right: 0px !important;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page" class="w-200px">Email Notification</a></li>
                <li><a href="#" class="w-200px">License/Approvals</a></li>
            </ul>
        </div>
    </div>
    <div class="add-search row align-items-center mt-md-1">
        <div class="add-button px-1 col-11 ms-2 mb-2 col-lg-2 text-center text-md-start">
            <div class="col-sm-3">
                <button type="submit" class="submitButton ms-0" data-bs-toggle="modal"
                    data-bs-target="#addlicense">Create
                </button>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch" name="datatables-search" class="input rounded py-2 w-250px ps-4" placeholder="Search " fdprocessedid="li852g">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
            </div>
        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable mt-4 tableStandard">
            <thead class="h-25px">
                <tr>
                    <th class="text-nowrap align-middle px-5" rowspan="2">No</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Name</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Type</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Email Address</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Reminder Period</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Daily Reminder</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Disabled</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Notes</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Update</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                <tr>
                    <th>User</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Date</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                @forelse($licenseApprovals as $index => $license)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-nowrap">{{ $license->name }}</td>
                    <td class="text-nowrap">{{ $license->type }}</td>
                    <td>{{ $license->email_addresses }}</td>
                    <td>{{ $license->reminder_period_text }}</td>
                    <td class="text-center">
                        @if($license->daily_reminder)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg>
                        @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($license->disabled)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg>
                        @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg>
                        @endif
                    </td>
                    <td>{{ $license->notes }}</td>
                    <td class="text-nowrap">{{ $license->updated_by ?? '-' }}</td>
                    <td class="text-nowrap">{{ $license->updated_at ? $license->updated_at->format('d M y H:i') : '-' }}</td>
                    <td class="text-nowrap">{{ $license->created_by ?? '-' }}</td>
                    <td class="text-nowrap">{{ $license->created_at ? $license->created_at->format('d M y H:i') : '-' }}</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start" data-bs-toggle="modal" data-bs-target="#editlicense" data-id="{{ $license->id }}">Edit</button>
                            <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal" data-bs-target="#deletelicense" data-id="{{ $license->id }}">Delete</button>
                        </div>
                    </td>
                </tr>
                @empty
                {{-- <tr> --}}
                    {{-- <td colspan="13" class="text-center">No license/approvals found.</td> --}}
                {{-- </tr> --}}
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Add License Modal -->
    <div class="modal fade" id="addlicense" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add License/Approval
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="{{ route('admin.license-approvals.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" autocomplete="off"
                                        class="input rounded" value="{{ old('name') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Type</label>
                                <div class="input-group">
                                    <select class="input rounded" name="type" required>
                                        <option value="Staff License">Staff License</option>
                                        <option value="Company License">Company License</option>
                                        <option value="Aircraft License">Aircraft License</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Email Addresses (Separate Emails With Semicolon ';')</label>
                                <div class="input-group">
                                    <textarea required name="email_addresses" autocomplete="off" class="input rounded">{{ old('email_addresses') }}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Reminder Period</label>
                                <div class="input-group">
                                    <select class="input rounded" name="reminder_period" required>
                                        <option value="">Select Period</option>
                                        <option value="1">1 Days</option>
                                        <option value="7">7 Days</option>
                                        <option value="14">14 Days</option>
                                        <option value="30">30 Days</option>
                                        <option value="60">60 Days</option>
                                        <option value="90">90 Days</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Daily Reminder</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="daily_reminder" name="daily_reminder" {{ old('daily_reminder') ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" autocomplete="off" class="input rounded">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Disabled</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="disabled" name="disabled" {{ old('disabled') ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">Email subject</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="email_subject" autocomplete="off"
                                        class="input rounded" value="{{ old('email_subject', 'License Expiry Notification') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">CC</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="cc" autocomplete="off"
                                        class="input rounded" value="{{ old('cc') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">BCC</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="bcc" autocomplete="off"
                                        class="input rounded" value="{{ old('bcc') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">Email Body</label>
                                <div class="input-group mb-2">
                                    <textarea type="text" name="email_body" autocomplete="off" class="input rounded ckeditor"
                                        rows="3" id="editor1">{{ old('email_body', 'Dear (Employee Name)<br><br>Your license (license_name) is expiring on (expiry_date).<br><br>Kindly, Renew your license to avoid any issue<br><br>Regards<br><br>GSRM') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit License Modal -->
    <div class="modal fade" id="editlicense" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit License/Approval
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" id="edit_name" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Type</label>
                                <div class="input-group">
                                    <select class="input rounded" name="type" id="edit_type" required>
                                        <option value="Staff License">Staff License</option>
                                        <option value="Company License">Company License</option>
                                        <option value="Aircraft License">Aircraft License</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Email Addresses (Separate Emails With Semicolon ';')</label>
                                <div class="input-group">
                                    <textarea required name="email_addresses" id="edit_email_addresses" autocomplete="off" class="input rounded"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Reminder Period</label>
                                <div class="input-group">
                                    <select class="input rounded" name="reminder_period" id="edit_reminder_period" required>
                                        <option value="">Select Period</option>
                                        <option value="1">1 Days</option>
                                        <option value="7">7 Days</option>
                                        <option value="14">14 Days</option>
                                        <option value="30">30 Days</option>
                                        <option value="60">60 Days</option>
                                        <option value="90">90 Days</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Daily Reminder</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="edit_daily_reminder" name="daily_reminder">
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" id="edit_notes" autocomplete="off" class="input rounded"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Disabled</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="edit_disabled" name="disabled">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">Email subject</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="email_subject" id="edit_email_subject" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">CC</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="cc" id="edit_cc" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">BCC</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="bcc" id="edit_bcc" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 mt-2 d-flex">
                                <label class="mb-0 w-225px">Email Body</label>
                                <div class="input-group mb-2">
                                    <textarea type="text" name="email_body" id="edit_email_body" autocomplete="off" class="input rounded ckeditor"
                                        rows="3" id="edit_editor"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Update<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete License Modal -->
    <div class="modal fade" id="deletelicense" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Delete License/Approval
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body py-2">
                        <p>Are you sure you want to delete this license/approval? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="submitButton h-30px submitButton-red d-flex justify-content-between align-items-center">Delete<i class="fa-trash fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <script>
        // Initialize CKEditor 5 on all textareas with the class "ckeditor"
        document.addEventListener('DOMContentLoaded', function() {
            let editors = {}; // CKEditor instances ko store karne ke liye

            // Initialize CKEditor
            document.querySelectorAll('textarea.ckeditor').forEach((textarea) => {
                ClassicEditor
                    .create(textarea)
                    .then((editor) => {
                        editors[textarea.id] = editor; // Editor instance ko store karein
                    })
                    .catch((error) => {
                        console.error('Error initializing editor:', error);
                    });
            });

            // Handle edit button clicks
            const editButtons = document.querySelectorAll('.editBtn');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const editForm = document.getElementById('editForm');

                    // Set form action
                    editForm.action = 'license-approvals/' + id;

                    // Fetch license data and populate the form
                    fetch('license-approvals/' + id + '/edit')
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('edit_name').value = data.name;
                            document.getElementById('edit_type').value = data.type;
                            document.getElementById('edit_email_addresses').value = data.email_addresses;
                            document.getElementById('edit_reminder_period').value = data.reminder_period;
                            document.getElementById('edit_daily_reminder').checked = data.daily_reminder;
                            document.getElementById('edit_disabled').checked = data.disabled;
                            document.getElementById('edit_notes').value = data.notes;
                            document.getElementById('edit_email_subject').value = data.email_subject;
                            document.getElementById('edit_cc').value = data.cc;
                            document.getElementById('edit_bcc').value = data.bcc;

                            // Update CKEditor data
                            if (editors['edit_email_body']) {
                                editors['edit_email_body'].setData(data.email_body);
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching license data:', error);
                        });
                });
            });

            // Handle delete button clicks
            const deleteButtons = document.querySelectorAll('.deleteBtn[data-bs-target="#deletelicense"]');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const deleteForm = document.getElementById('deleteForm');
                    deleteForm.action = 'license-approvals/' + id;
                });
            });

            // Initialize DataTable
            $(document).ready(function() {
                $('.dataTable').DataTable({
                    "lengthMenu": [10, 25, 50, 100],
                    "pageLength": 10,
                    "order": [
                        [0, "asc"]
                    ], // Order by ID column ascending
                    "columnDefs": [{
                            "orderable": false,
                            "targets": [12]
                        } // Disable ordering for the Actions column
                    ]
                });

                // Search functionality
                $('#handlingAirportSearch').on('keyup', function() {
                    $('.dataTable').DataTable().search($(this).val()).draw();
                });

                // Export buttons
                const exportButtons = document.querySelectorAll('[data-kt-export]');
                exportButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const exportType = this.getAttribute('data-kt-export');
                        const table = $('.dataTable').DataTable();

                        switch (exportType) {
                            case 'copy':
                                table.button('.buttons-copy').trigger();
                                break;
                            case 'excel':
                                table.button('.buttons-excel').trigger();
                                break;
                            case 'csv':
                                table.button('.buttons-csv').trigger();
                                break;
                            case 'pdf':
                                table.button('.buttons-pdf').trigger();
                                break;
                        }
                    });
                });
            });
        });
    </script>
</x-default-layout>
