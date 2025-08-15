<x-default-layout>
    @section('title')
        Leave Hierarchy
    @endsection
    @include('pages.apps.inner-navbar')

    <div class="tab-content">
        <div class="row mt-2">
            <div class="col-sm-12 col-lg-12 mt-1 ">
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
                            <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to
                                Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcel3">Export to
                                Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsv3">Export to
                                CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdf3">Export to
                                PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="data-table table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard" id="leaveHeirarchy">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Department</th>
                        <th class="text-center align-middle text-nowrap px-5">Leave Approved by</th>
                        <th class="text-center align-middle text-nowrap px-5">Final Approver</th>
                        <th class="text-center align-middle text-nowrap px-5">Leave Override</th>
                        <th class="text-center align-middle text-nowrap px-5">Last Update</th>
                        <th class="text-center align-middle text-nowrap px-5">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($positions as $index => $position)
                        @php
                            // Get leave hierarchy for the current position
                            $leave = $leaveHierarchy->get($position->id);

                            // Retrieve employee names
                            $leaveApprovedByName =
                                $leave && $leave->leave_approved_by ? $leave->leave_approved_by : 'N/A';
                            $finalApproverName =
                                $leave && $leave->final_approver
                                    ? $leave->final_approver //$position->employees->find($leave->final_approver)->name
                                    : 'N/A';
                            $leaveOverrideName =
                                $leave && $leave->leave_override
                                    ? $leave->leave_override //$position->employees->find($leave->leave_override)->name
                                    : 'N/A';
                        @endphp
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                            <td class="text-start text-nowrap">{{ $position->name }}</td>
                            <td class="text-start text-nowrap">{{ $position->department->name ?? 'N/A' }}</td>

                            <td class="text-start text-nowrap leave-approved-by-cell"
                                data-position-id="{{ $position->id }}" style="cursor:pointer;">
                                <span class="leave-approved-by-text">{{ $leaveApprovedByName }}</span>
                                <select class="form-control leave-approved-by-dropdown d-none"
                                    data-position-id="{{ $position->id }}">
                                    {{--                                    <option value="">N/A --}}
                                    {{--                                    </option> --}}
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->name }}"
                                            {{ $pos->id == $position->leave_approved_by ? 'selected' : '' }}>
                                            {{ $pos->name }}
                                        </option>
                                    @endforeach
                                    <option value="" {{ !isset($leave->leave_approved_by) ? 'selected' : '' }}>N/A
                                    </option>
                                </select>
                            </td>

                            <td class="text-start text-nowrap final-approver-cell"
                                data-position-id="{{ $position->id }}" style="cursor:pointer;">
                                <span class="final-approver-text">{{ $finalApproverName }}</span>
                                <select class="form-control final-approver-dropdown d-none"
                                    data-position-id="{{ $position->id }}">
                                    {{--                                    <option value=""> N/A </option> --}}
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->name }}"
                                            {{ $pos->id == $position->final_approver ? 'selected' : '' }}>
                                            {{ $pos->name }}
                                        </option>
                                    @endforeach
                                    <option value="" {{ !isset($leave->final_approver) ? 'selected' : '' }}>N/A
                                    </option>
                                </select>
                            </td>

                            <td class="text-start text-nowrap leave-override-cell"
                                data-position-id="{{ $position->id }}" style="cursor:pointer;">
                                <span class="leave-override-text">{{ $leaveOverrideName }}</span>
                                <select class="form-control leave-override-dropdown d-none"
                                    data-position-id="{{ $position->id }}">
                                    {{--                                    <option value="">N/A</option> --}}
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->name }}"
                                            {{ $pos->id == $position->leave_override ? 'selected' : '' }}>
                                            {{ $pos->name }}
                                        </option>
                                    @endforeach
                                    <option value="" {{ !isset($leave->leave_override) ? 'selected' : '' }}>N/A
                                    </option>
                                </select>
                            </td>

                            <td class="text-center align-middle">{{ $position->updated_at->format('Y-m-d H:i') }}</td>

                            <td class="text-center align-middle">
                                @can('Leave Hierarchy Edit')
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded w-45px" data-bs-toggle="modal"
                                            data-bs-target="#editPositionModal" data-id="{{ $position->id }}">Edit</button>
                                    </div>
                                @endcan
                            </td>
                        </tr>
                        <!-- Edit Position Modal -->
                        <div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content bg-light">
                                    <div class="modal-header darkbluebg text-white px-2 py-0">
                                        <h5 class="modal-title fs-6 text-white fw-light">
                                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                                height="35px">
                                            Edit Position
                                        </h5>
                                        <button type="button"
                                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                            data-bs-dismiss="modal" aria-label="Close">
                                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body py-2">
                                        <form id="editPositionForm" method="POST"
                                            action="{{ route('admin.positions.updatePositionName', ['position' => $position->id]) }}">
                                            @csrf
                                            @method('PUT') <!-- Correct method for updating data -->
                                            <input type="hidden" name="id" id="positionId"
                                                value="{{ $position->id }}">
                                            <div class="row">
                                                <div class="col-sm-12 d-flex my-4">
                                                    <label class="w-175px">Name</label>
                                                    <div class="input-group w-75">
                                                        <input required type="text" name="name"
                                                            id="positionName" class="input rounded" value="">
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
                    @endforeach
                </tbody>
            </table>

        </div>


    </div>
</x-default-layout>
<script>
    $(document).ready(function() {
        var leaveTable = $('#leaveHeirarchy').DataTable({
            serverSide: false,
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
                const $tableWrapper = $('#leaveHeirarchy').closest(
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
            buttons: [{
                    extend: 'excelHtml5',
                    title: () => "Leave-Hierachy",
                    filename: 'Leave-Hierachy_' + new Date().toISOString().slice(0, 10),
                    exportOptions: {
                        columns: ':visible' // Export only visible columns
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: 'CSV',
                    title: () => "Leave-Hierachy"
                },
                {
                    extend: 'pdfHtml5',
                    title: () => "Leave-Hierachy",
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
            drawCallback: function(settings) {
                var table = this.api();
                table.column(0, {
                    order: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }
        });
        // Export to CSV
        $('.exportCsv3').on('click', function() {
            leaveTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel3').on('click', function() {
            leaveTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf3').on('click', function() {
            leaveTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard3').on('click', function() {
            leaveTable.button('.buttons-copy').trigger();
        });
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_dates').val(today);
    });
    $(document).ready(function() {
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#example tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

    });

    $(document).ready(function() {
        function handleDropdownChange(event, cellClass, inputName) {
            var $dropdown = $(event.target);
            var newEmployeeId = $dropdown.val();
            var positionId = $dropdown.data('position-id');

            $.ajax({
                url: '/leave-hierarchy/' + positionId,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    position_id: positionId,
                    [inputName]: newEmployeeId
                },
                success: function(response) {
                    var newEmployeeName = $dropdown.find('option:selected').text();
                    $dropdown.addClass('d-none');
                    $dropdown.siblings(`.${cellClass}-text`).text(newEmployeeName).removeClass(
                        'd-none');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error(`Error updating ${inputName}:`, error);
                }
            });
        }

        // Handle click on the "Leave Approved by" cell to show the dropdown
        $(document).on('click', '.leave-approved-by-cell', function() {
            var $cell = $(this);
            $cell.find('.leave-approved-by-text').addClass('d-none');
            $cell.find('.leave-approved-by-dropdown').removeClass('d-none').focus();
        });

        $(document).on('change', '.leave-approved-by-dropdown', function(event) {
            handleDropdownChange(event, 'leave-approved-by', 'leave_approved_by');
        });

        // Handle click on the "Final Approver" cell to show the dropdown
        $(document).on('click', '.final-approver-cell', function() {
            var $cell = $(this);
            $cell.find('.final-approver-text').addClass('d-none');
            $cell.find('.final-approver-dropdown').removeClass('d-none').focus();
        });

        $(document).on('change', '.final-approver-dropdown', function(event) {
            handleDropdownChange(event, 'final-approver', 'final_approver');
        });

        // Handle click on the "Leave Override" cell to show the dropdown
        $(document).on('click', '.leave-override-cell', function() {
            var $cell = $(this);
            $cell.find('.leave-override-text').addClass('d-none');
            $cell.find('.leave-override-dropdown').removeClass('d-none').focus();
        });

        $(document).on('change', '.leave-override-dropdown', function(event) {
            handleDropdownChange(event, 'leave-override', 'leave_override');
        });

        // Handle click outside the dropdown to save and hide it
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.leave-approved-by-cell').length) {
                $('.leave-approved-by-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.leave-approved-by-text').removeClass('d-none');
                    }
                });
            }

            if (!$(event.target).closest('.final-approver-cell').length) {
                $('.final-approver-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.final-approver-text').removeClass('d-none');
                    }
                });
            }

            if (!$(event.target).closest('.leave-override-cell').length) {
                $('.leave-override-dropdown').each(function() {
                    var $dropdown = $(this);
                    if (!$dropdown.hasClass('d-none')) {
                        $dropdown.addClass('d-none');
                        $dropdown.siblings('.leave-override-text').removeClass('d-none');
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
                // console.log(data.name);
                $('#positionName').val(data.name);
                $('#editPositionModal').modal('show');
            });
        });


    });
    $(document).ready(function() {
        $('.editBtn').on('click', function() {
            var positionId = $(this).data('id');
            var positionName = $(this).data('name');

            $('#editPositionForm').attr('action', '/leave-hierarchy-positions/' + positionId);
            $('#positionId').val(positionId);
            $('#positionName').val(positionName);
        });
    });
</script>
