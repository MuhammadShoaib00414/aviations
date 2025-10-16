<div class="row mt-2">
    <div class="col-sm-5 d-flex align-items-center ps-9">
        <input class="border border-1 ms-1 mt-n1 border-black select-all-checkbox h-15px w-15px" flight-for="Live"
            type="checkbox" id="selectAllCurrentStaffCheckbox" aria-label="Select All">
        <label class="fs-5 mt-n2" for="selectAllCurrentStaffCheckbox">Select All</label>
        @can('All Current Staff Delete')
            <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px" id="deleteAllCheckedCurrentStaff">Delete
                selected Staff</button>
        @endcan

    </div>
    <div class="col mt-1">
        <div class="d-flex justify-content-end exportBtns pe-0">
            @can('Staff Export')
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endCan
            @can('Staff Clipboard')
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
            @endCan
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="employeeTable">
        <thead class="text-center">
            <tr>
                <th class="text-dark px-5 align-middle text-nowrap">Sel</th>
                <th class="text-dark px-5 align-middle text-nowrap">No</th>
                <th class="text-dark px-5 align-middle">Picture</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">First Name</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Last Name</th>
                <th class="text-dark px-5 align-middle">Location</th>
                <th class="text-dark px-5 align-middle">Station</th>
                <th class="text-dark px-5 align-middle text-nowrap">Work Type</th>
                <th class="text-dark px-5 align-middle">Company</th>
                <th class="text-dark px-5 align-middle">Department</th>
                <th class="text-dark px-5 align-middle">Position</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Staff No</th>
                <th class="text-dark px-5 align-middle">Email</th>
                <th class="text-dark px-5 align-middle">DOJ</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Min Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Max Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Annual Leave</th>
                <th class="text-dark px-5 align-middle">Actions</th>
            </tr>

        </thead>
        <tbody>

            @foreach ($data as $key => $row)
                <tr>
                    <td>{!! $row['sel'] !!}</td>
                    <td>{!! $row['no'] !!}</td>
                    <td>{!! $row['picture'] !!}</td>
                    <td>{!! $row['first_name'] !!}</td>
                    <td>{!! $row['last_name'] !!}</td>
                    <td>{!! $row['branch_id'] !!}</td>
                    <td>{!! $row['station'] !!}</td>
                    <td>{!! $row['work_type'] !!}</td>
                    <td>{!! $row['company'] !!}</td>
                    <td>{!! $row['department'] !!}</td>
                    <td>{!! $row['position'] !!}</td>
                    <td>{!! $row['staff_no'] !!}</td>
                    <td>{!! $row['email'] !!}</td>
                    <td>{!! $row['company_doj'] !!}</td>
                    <td>{!! $row['min_hours'] !!}</td>
                    <td>{!! $row['max_hours'] !!}</td>
                    <td>{!! $row['annual_leave'] !!}</td>
                    <td>{!! $row['actions'] !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Are you sure?
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                This action cannot be undone. Do you want to continue?
            </div>
            <div class="modal-footer">
                <button type="button" class="submitButton" id="confirmDeleteButton">Confirm</button>
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        const confirmDeleteButton = document.getElementById('confirmDeleteButton');
        let formId;

        confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            formId = button.getAttribute('data-form-id');
        });

        confirmDeleteButton.addEventListener('click', function() {
            document.getElementById('delete-form-' + formId).submit();
        });
    });
</script>

@push('scripts')
    <script>
        // $(document).ready(function() {
        //     var staffList = $('#employeeTable').DataTable({
        //         processing: true,
        //         serverSide: false,
        //         searching: true,
        //         paging: true,
        //         pageLength: 500,
        //         lengthMenu: [
        //             [10, 25, 50, 100, 500, -1],
        //             [10, 25, 50, 100, 500, "All"]
        //         ],


        //         dom: 'lfrtip',
        //         fixedHeader: true,
        //         scrollX: true,
        //         fixedColumns: {
        //             leftColumns: 4,
        //         },
        //         ajax: {
        //             url: "{{ url('get-employee-data') }}",
        //             type: "GET",
        //         },
        //         columns: [
        //             // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        //             {
        //                 data: 'no',
        //                 name: 'no',
        //                 orderable: false,
        //                 searchable: false
        //             },
        //             {
        //                 data: 'picture',
        //                 name: 'picture',
        //                 orderable: false,
        //                 searchable: false
        //             },
        //             {
        //                 data: 'first_name',
        //                 name: 'first_name'
        //             },
        //             {
        //                 data: 'last_name',
        //                 name: 'last_name'
        //             },
        //             {
        //                 data: 'branch_id',
        //                 name: 'branch_id'
        //             },
        //             {
        //                 data: 'station',
        //                 name: 'station'
        //             },
        //             {
        //                 data: 'company',
        //                 name: 'company'
        //             },
        //             {
        //                 data: 'department',
        //                 name: 'department'
        //             },
        //             {
        //                 data: 'position',
        //                 name: 'position'
        //             },
        //             {
        //                 data: 'staff_no',
        //                 name: 'staff_no'
        //             },
        //             {
        //                 data: 'email',
        //                 name: 'email'
        //             },
        //             {
        //                 data: 'company_doj',
        //                 name: 'company_doj'
        //             },
        //             {
        //                 data: 'min_hours',
        //                 name: 'min_hours'
        //             },
        //             {
        //                 data: 'max_hours',
        //                 name: 'max_hours'
        //             },
        //             {
        //                 data: 'annual_leave',
        //                 name: 'annual_leave'
        //             },
        //             {
        //                 data: 'actions',
        //                 name: 'actions',
        //                 orderable: false,
        //                 searchable: false
        //             }
        //         ],

        //     });
        // });
        $(document).ready(function() {
            var staffList = $('#employeeTable').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#employeeTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Staff-List-By-Station",
                        filename: 'Staff-List-By-Station_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Staff-List-By-Station"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Staff-List-By-Station",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10];
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5',
                        text: 'Copy to Clipboard',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 6,
                },
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(1, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                },
                order: []
            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                staffList.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                staffList.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                staffList.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                staffList.button('.buttons-copy').trigger();
            });

            $('#selectAllCurrentStaffCheckbox').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('input[class^="select-CS-checkbox"]').prop('checked', isChecked);
            });

            $(document).on('change', '.select-CS-checkbox', function() {
                if ($('.select-CS-checkbox:checked').length === $('.select-CS-checkbox').length) {
                    $("#selectAllCurrentStaffCheckbox").prop('checked', true);
                } else {
                    $("#selectAllCurrentStaffCheckbox").prop('checked', false);
                }
            });

            // Delete Single Staff
            $(document).on('click', '.staffDelBtn', function() {
                let id = $(this).data('id');

                if (confirm("Are you sure you want to delete this Employee?")) {
                    $.ajax({
                        url: '/hr/staff/' + id,
                        type: 'GET',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            if (data.success) {
                                $('#flash-message-container').html(data.flasher);
                                window.location.reload();
                            }else {
                                $('#flash-message-container').html(data.flasher);
                            }

                        },
                        error: function(err) {
                            alert("Error deleting schedule");
                        }
                    });
                }
            });


            //Delete Selected Staff

            $('#deleteAllCheckedCurrentStaff').on('click', function() {
                var selectedIds = [];

                $('input[class^="select-CS-checkbox"]:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one staff member to delete');
                    return;
                }
                var result = confirm("Are you sure you want to delete selected staff members?");

                if (result) {
                    $.ajax({
                        url: "{{ route('hr.staff.MultipleStaffDelete') }}",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status) {
                                $('#flash-message-container').html(response.flasher);
                                window.location.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    });
                }
            });
        });
    </script>
@endpush
