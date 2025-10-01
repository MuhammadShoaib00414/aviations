<x-default-layout>
    @section('title')
        Positions
    @endsection
    @include('pages.apps.inner-navbar')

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
        <div class="col mt-1 ">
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
        <table class="table  dataTable no-footer mt-4 tableStandard" id="example">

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
                @foreach ($positions as $index => $position)
                    <tr>
                        <td class="text-center align-middle">{{ $index + 1 }}</td>
                        <td class="text-start text-nowrap">{{ $position->name }}</td>
                        <td class="text-start text-nowrap report-to-cell" data-id="{{ $position->id }}"
                            style="cursor:pointer;">
                            <span class="report-to-text">{{ $position->report_to ?? 'N/A' }}</span>
                            <select class="form-control report-to-dropdown d-none">
                                <option value="">N/A
                                </option>
                                @foreach ($positions as $pos)
                                    <option value="{{ $pos->id }}"
                                        {{ $pos->id == $position->report_to ? 'selected' : '' }}>{{ $pos->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>


                        <td class="text-start text-nowrap alternate-report-to-cell" data-id="{{ $position->id }}"
                            style="cursor:pointer;">
                            <input type="hidden" name="alternate_report" value="alternate_report"
                                id="alternate_report">
                            <span class="alternate-report-to-text">{{ $position->alternate_report_to ?? 'N/A' }}</span>
                            <select class="form-control alternate-report-to-dropdown d-none">
                                <option value="">N/A
                                </option>
                                @foreach ($positions as $pos)
                                    <option value="{{ $pos->name }}"
                                        {{ $pos->id == $position->alternate_report_to ? 'selected' : '' }}>
                                        {{ $pos->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td class="text-start text-nowrap">{{ $position->department->name ?? 'N/A' }}</td>
                        <td> {{ $position->role->name ?? 'N/A' }}</td>
                        <td class="text-center align-middle">
                            @if ($position->is_head)
                                ✔️
                            @else
                                ❌
                            @endif
                        </td>
                        <td class="text-center align-middle">{{ ucwords($position->type) }}</td>
                        <td class="text-center align-middle">
                            <!-- Show All Leave Requests Logic Here -->
                        </td>
                        <td class="text-center align-middle">{{ $position->updated_at->format('Y-m-d H:i') }}</td>
                        <td class="text-center align-middle">
                            @php
                                $buttons = [];

                                if (auth()->user()->can('Department Position Edit')) {
                                    $buttons[] =
                                        '<button type="button" class="editBtn w-45px" data-bs-toggle="modal"
                data-bs-target="#editPositionModal" data-id="' .
                                        $position->id .
                                        '">Edit</button>';
                                }

                                if (auth()->user()->can('Department Position Delete')) {
                                    $buttons[] =
                                        '<form method="POST" action="' .
                                        route('hr.department-positions.destroy', $position->id) .
                                        '"
                onsubmit="return confirm(\'Are you sure you want to delete department ' .
                                        $position->name .
                                        '?\');"
                style="display:inline;">
                ' .
                                        csrf_field() .
                                        method_field('DELETE') .
                                        '
                <button type="submit" class="deleteBtn deleteBtns w-45px">Delete</button>
            </form>';
                                }

                                $count = count($buttons);

                                if ($count === 1) {
                                    $buttons[0] = str_replace('w-45px', 'w-45px rounded', $buttons[0]);
                                } elseif ($count === 2) {
                                    $buttons[0] = str_replace('w-45px', 'w-45px rounded-start', $buttons[0]);
                                    $buttons[1] = str_replace('w-45px', 'w-45px rounded-end', $buttons[1]);
                                }
                            @endphp

                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                {!! implode('', $buttons) !!}
                            </div>
                        </td>

                    </tr>
                @endforeach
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
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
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
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Department</label>
                                    <div class="input-group w-75">
                                        <select name="department_id" id="EditDepartmentDrop" class="input rounded">
                                            <option value="">Select</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Type</label>
                                    <div class="input-group w-75">
                                        <select name="type" class="input rounded">
                                            <option value="staff">Staff</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Roles</label>
                                    <div class="input-group w-75">
                                        <select class="input rounded h-25px" id="EditRole" name="role_id">
                                            <option value="">Select a role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    {{ $role->id == $position->role_id ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Cross Station Reporting Allowed</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                               type="checkbox" name="cross_reporting" value="1" id="editCrossReporting">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Head of Department</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                            type="checkbox" name="is_head" value="1" id="editIsHead">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7 mb-4">
                                    <label class="w-175px">Color</label>
                                    <div class="input-group w-75">
                                        <input type="color" name="color" id="color" class="p-0 border-0">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer py-4 pe-0">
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
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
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
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Department</label>
                                    <div class="input-group w-75">
                                        <select name="department" id ="AddDepartmentDrop" class="input rounded">
                                            <option value="">Select</option>
                                            <!-- Assuming you have a departments collection passed to the view -->
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">
                                                    {{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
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
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Roles</label>
                                    <div class="input-group w-75">
                                        <select class="input rounded h-25px" id="AddRole" name="role_id">
                                            <option value="" selected>Select a role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Cross Station Reporting Allowed</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                               type="checkbox" name="cross_reporting" value="1" id="defaultCheck0">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-175px">Head of Department</label>
                                    <div class="input-group w-75 form-check">
                                        <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                            type="checkbox" name="is_head" value="1" id="defaultCheck1">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-7 mb-4">
                                    <label class="w-175px">Color</label>
                                    <div class="input-group w-75">
                                        <input type="color" name="color" id="color" class="p-0 border-0">
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer py-4 pe-0">
                                <button type="submit"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center mb-0 me-0">Save
                                    <i class="fa-save fa-solid"></i></button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-default-layout>
<script>
    $(document).ready(function() {

        $('#EditDepartmentDrop').select2({
            dropdownParent: $('#editPositionModal'),
        })
        $('#EditRole').select2({
            dropdownParent: $('#editPositionModal'),
        })

        $('#AddDepartmentDrop').select2({
            dropdownParent: $('#addNewPosition'),
        })
        $('#AddRole').select2({
            dropdownParent: $('#addNewPosition'),
        })

        $('#addNewPosition').on('hidden.bs.modal', function() {
            $('#addNewPositionForm')[0].reset();
            $('#AddRole').val('').trigger('change');
            $('#AddDepartmentDrop').val('').trigger('change');
        })


        var example2 = $('#example').DataTable({
            processing: true,
            searching: true,
            enableExport: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [
                [10, 25, 50, 100, 500, -1],
                [10, 25, 50, 100, 500, "All"]
            ],
            initComplete: function() {
                const $tableWrapper = $('#example').closest(
                    '.dataTables_wrapper');
                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                enableHorizontalScrollOnDrag($scrollBody);
            },
            dom: 'lfrtip',
            fixedHeader: true,
            scrollX: true,
            fixedColumns: {
                leftColumns: 3
            },
            drawCallback: function(settings) {
                var table = this.api();
                table.column(0, {
                    order: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            },
            buttons: [{
                    extend: 'excelHtml5',
                    title: () => "Positions",
                    filename: 'Positions_' + new Date().toISOString().slice(0, 10),
                    exportOptions: {
                        columns: ':visible' // Export only visible columns
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: 'CSV',
                    title: () => "Positions"
                },
                {
                    extend: 'pdfHtml5',
                    title: () => "Positions",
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
            ]
        });
        // Export to CSV
        $('.exportCsv2').on('click', function() {
            example2.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            example2.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            example2.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            example2.button('.buttons-copy').trigger();
        });
        // Handle click on the "Reports To" cell to show the dropdown
        $(document).on('click', '.report-to-cell', function() {
            var $cell = $(this);
            $cell.find('.report-to-text').addClass('d-none');
            $cell.find('.report-to-dropdown').removeClass('d-none').focus();
        });
        $(document).on('change', '.report-to-dropdown', function() {
            var $dropdown = $(this);
            var newReportToId = $dropdown.val();
            var positionId = $dropdown.closest('.report-to-cell').data('id');
            $.ajax({
                url: '/positions-update/' + positionId,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    report_to: newReportToId
                },
                success: function(response) {
                    var newReportToName = $dropdown.find('option:selected').text();
                    $dropdown.addClass('d-none');
                    $dropdown.siblings('.report-to-text').text(newReportToName).removeClass(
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
                $('#editPositionForm input[name="color"]').val(data.color);
                $('#editPositionForm select[name="department_id"]').val(data.department_id)
                    .trigger('change');
                $('#editPositionForm select[name="type"]').val(data.type);
                $('#editCrossReporting').prop('checked', data.cross_reporting);
                $('#EditRole').val(data.role_id).trigger('change');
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
