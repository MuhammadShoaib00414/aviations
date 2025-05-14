<div class="row mt-2">
    @can('Department Position Create')
        <div class="add-button col-sm-6 col-lg-3 mt-1 text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewPosition">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add Position
            </button>

        </div>
    @endcan
    <div class="col-sm-12 col-lg-9 mt-1 ">
        <div class="d-flex justify-content-end exportBtns mt-1">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                        Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to
                        Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to
                        CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to
                        PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table  dataTable no-footer mt-4 tableStandard" id="positionTable">

        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5">No</th>
            <th class="text-center align-middle text-nowrap px-5">Name</th>
            <th class="text-center align-middle text-nowrap px-5">Reports To</th>
            <th class="text-center align-middle text-nowrap px-5">Alternate Reports To</th>
            <th class="text-center align-middle text-nowrap px-5">Department </th>
            <th class="text-center align-middle text-nowrap px-5">Role </th>
            <th class="text-center align-middle text-nowrap px-5">Head</th>
            <th class="text-center align-middle text-nowrap px-5">Type</th>
            <th class="text-center align-middle text-nowrap px-5">Show All Leave Requests</th>
            <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
            <th class="text-center align-middle text-nowrap px-5">Action</th>
        </tr>
        </thead>
        <tbody>

        </tbody>

    </table>

    <!-- Edit Position Modal -->

    <!-- Edit Position Modal -->
    <div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Position
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <form id="editPositionForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" autocomplete="off" class="input rounded"
                               value="">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">
                                    <input required type="text" name="name" autocomplete="off"
                                           class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Department</label>
                                <div class="input-group w-75">
                                    <select name="department_id" class="input rounded">
                                        <option value="">Select</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Type</label>
                                <div class="input-group w-75">
                                    <select name="type" class="input rounded">
                                        <option value="staff">Staff</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Roles</label>
                                <div class="input-group w-75">
                                    <select class="input rounded h-25px" name="role_id">
                                        <option value="">Select a role</option>
{{--                                        @foreach ($roles as $role)--}}
{{--                                            <option value="{{ $role->id }}"--}}
{{--                                                {{ $role->id == $position->role_id ? 'selected' : '' }}>--}}
{{--                                                {{ $role->name }}--}}
{{--                                            </option>--}}
{{--                                        @endforeach--}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-3">
                                <label class="w-175px">Head of Department</label>
                                <div class="input-group w-75 form-check">
                                    <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                           type="checkbox" name="is_head" value="1" id="editIsHead">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer pt-0 pe-0">
                            <button type="submit"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                                Changes<i class="fa-save fa-solid"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- add position --}}
    <div class="modal fade" id="addNewPosition" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Position
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <form id="addNewPositionForm" method="POST"
                          action="{{ route('hr.department-positions.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">
                                    <input required type="text" name="name" autocomplete="off"
                                           class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Department</label>
                                <div class="input-group w-75">
                                    <select name="department" class="input rounded">
                                        <option value="">Select</option>
                                        <!-- Assuming you have a departments collection passed to the view -->
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">
                                                {{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Type</label>
                                <div class="input-group w-75">
                                    <select name="type" class="input rounded">
                                        <option value="">Select</option>
                                        <!-- Assuming you have types collection or you can define them directly here -->
                                        <option value="staff">Staff</option>
                                        {{-- <option value="Management">Management</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Roles</label>
                                <div class="input-group w-75">
                                    <select class="input rounded h-25px" name="role_id">
                                        <option value="" selected>Select a role</option>
{{--                                        @foreach ($roles as $role)--}}
{{--                                            <option value="{{ $role->id }}">{{ $role->name }}</option>--}}
{{--                                        @endforeach--}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-3">
                                <label class="w-175px">Head of Department</label>
                                <div class="input-group w-75 form-check">
                                    <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                           type="checkbox" name="is_head" value="1" id="defaultCheck1">
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer py-2 pe-0">
                            <button type="submit"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                                <i class="fa-save fa-solid"></i></button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Confirm Deletion
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <p>Are you sure you want to delete this position?</p>
                    <form id="deletePositionForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <div class="modal-footer pt-0">
                            <button type="button" class="submitButton" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="submitButton submitButton-red">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var positionTable;

        $(document).on('click','#positionTab',function(){
            initializePositionDataTable();
        });

        function initializePositionDataTable() {
            if ($.fn.DataTable.isDataTable('#positionTable')) {
                $('#positionTable').DataTable().destroy();
            }

            positionTable= $('#positionTable').DataTable({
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
                    leftColumns: 2
                },

                ajax: {
                    url: "{{ url('position-data') }}",
                    type: "GET",
                },
               columns: [
                   { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center' },
                   { data: 'name', name: 'name' },
                   { data: 'report_to', name: 'report_to' },
                   { data: 'alternate_report_to', name: 'alternate_report_to' },
                   { data: 'department', name: 'department' },
                   { data: 'role', name: 'role' },
                   { data: 'is_head', name: 'is_head', className: 'text-center' },
                   { data: 'type', name: 'type' },
                   { data: 'show_all_leave_requests', name: 'show_all_leave_requests' },
                   { data: 'updated_at', name: 'updated_at' },
                   { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
               ],

                order: [[1, 'asc']],
            });
        }

        // Handle click on the "Reports To" cell to show the dropdown

        $(document).on('click', '.report-to-cell', function () {
            let $cell = $(this);
            $cell.find('.report-to-text').addClass('d-none');
            $cell.find('.report-to-dropdown').removeClass('d-none').focus();
        });

        $(document).on('change', '.report-to-dropdown', function () {
            let selectedValue = $(this).val();
            let $cell = $(this).closest('.report-to-cell');
            let id = $cell.data('id');

            $.ajax({
                url: `/admin/positions/${id}/update-report-to`,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    report_to: selectedValue
                },
                success: function (response) {
                    $cell.find('.report-to-text').text(selectedValue || 'N/A').removeClass('d-none');
                    $cell.find('.report-to-dropdown').addClass('d-none');
                }
            });
        });




        // Handle click outside the dropdown to save and hide it
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.report-to-cell').length) {
                $('.report-to-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.report-to-text').removeClass('d-none');
                    }
                });
            }
        });


        $(document).on('click', '.alternate-report-to-cell', function() {
            var $cell = $(this);
            $cell.find('.alternate-report-to-text').addClass('d-none');
            $cell.find('.alternate-report-to-dropdown').removeClass('d-none').focus();
        });
        $(document).on('change', '.alternate-report-to-dropdown', function() {
            var $dropdown = $(this);
            var newReportToId = $dropdown.val();
            var positionId = $dropdown.closest('.alternate-report-to-cell').data('id');
            $.ajax({
                url: '/positions-update/' + positionId,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    alternate_report_to: newReportToId
                },
                success: function(response) {
                    var newReportToName = $dropdown.find('option:selected').text();
                    $dropdown.addClass('d-none');
                    $dropdown.siblings('.alternate-report-to-text').text(newReportToName)
                        .removeClass(
                            'd-none');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating report_to:', error);
                }
            });
        });

        // Handle click outside the dropdown to save and hide it
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.report-to-cell').length) {
                $('.report-to-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.report-to-text').removeClass('d-none');
                    }
                });
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Handle the edit button click event
        $(document).on('click', '.editBtn', function() {
            var positionId = $(this).data('id');
            // Fetch the position details using AJAX or preload them in a data attribute
            $.get('/department-positions/' + positionId, function(data) {
                $('#editPositionForm').attr('action', '/department-positions/' + positionId);
                $('#editPositionForm input[name="id"]').val(positionId);
                $('#editPositionForm input[name="name"]').val(data.name);
                $('#editPositionForm select[name="department_id"]').val(data.department_id);
                $('#editPositionForm select[name="type"]').val(data.type);
                $('#editIsHead').prop('checked', data.is_head);
                $('#editPositionModal').modal('show');
            });
        });


        // Handle the delete button click event
        $(document).on('click', '.deleteBtns', function() {
            var positionId = $(this).data('id');
            $('#deletePositionForm').attr('action', '/department-positions/' + positionId);
            $('#deleteConfirmationModal').modal('show');
        });

    });
</script>
@endpush
