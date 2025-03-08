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
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="employeeTable">
        <thead class="text-center">
            <tr>
                <th style="line-height:2" class="text-dark px-3">No</th>
                <th style="line-height:2" class="text-dark px-5">Picture</th>
                <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">First Name</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Last Name</th>
                <th style="line-height:2" class="text-dark px-5">Location</th>
                <th style="line-height:2" class="text-dark px-5">Station</th>
                <th style="line-height:2" class="text-dark px-5">Company</th>
                <th style="line-height:2" class="text-dark px-5">Department</th>
                <th style="line-height:2" class="text-dark px-5">Position</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Staff No</th>
                <th style="line-height:2" class="text-dark px-5">Email</th>
                <th style="line-height:2" class="text-dark px-5">DOJ</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Min Hrs</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Max Hrs</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Annual Leave</th>
                <th style="line-height:2" class="text-dark px-5">Actions</th>
            </tr>

        </thead>
        <tbody>
              @foreach($employees as $key => $employee)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ $employee->profile_picture_url }}" width="50" height="50" class="rounded-circle">
                    </td>
                    <td>
                        <a href="" class="text-black ps-2 pe-1">{{ $employee->first_name }}</a>
                    </td>
                    <td>
                        <a href="" class="text-black ps-2 pe-1">{{ $employee->last_name }}</a>
                    </td>
                    <td>{{ $employee->branch_id ?? 'N/A' }}</td>
                    <td>{{ $employee->airport?->iata_code ?? '' }}</td>
                    <td>{{ $employee->staffcompany?->name ?? '' }}</td>
                    <td>{{ $employee->department?->name ?? '' }}</td>
                    <td>{{ $employee->position?->name ?? '' }}</td>
                    <td>#EMP00{{ $employee->id }}</td>
                    <td>
                        <span>{{ $employee->user?->email }}<br>
                        <a href="" target="_blank" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end">
                            Login as user
                        </a></span>
                    </td>
                    <td>{{ $employee->company_doj ?? 'N/A' }}</td>
                    <td>{{ $employee->min_hours ?? 0 }}</td>
                    <td>{{ $employee->max_hours ?? 0 }}</td>
                    <td>{{ $employee->annual_leave ?? 0 }}</td>
                    <td>
                        <a href="" class="btn btn-warning btn-sm">Edit</a>
                        <form action="" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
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
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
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
        //     // Export to CSV
        //     $('.exportCsv').on('click', function() {
        //         staffList.button('.buttons-csv').trigger(); // Trigger CSV export
        //     });

        //     // Export to Excel
        //     $('.exportExcel').on('click', function() {
        //         staffList.button('.buttons-excel').trigger(); // Trigger Excel export
        //     });

        //     // Export to PDF
        //     $('.exportPdf').on('click', function() {
        //         staffList.button('.buttons-pdf').trigger(); // Trigger PDF export
        //     });

        //     // Trigger Copy to Clipboard
        //     $('.copyToClipboard').on('click', function() {
        //         staffList.button('.buttons-copy').trigger();
        //     });

        // });


        <script>
    $(document).ready(function() {
        $('#employeeTable').DataTable();
    });
</script>








    </script>
@endpush
