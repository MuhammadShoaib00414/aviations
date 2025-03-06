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
        {{--$(document).ready(function() {--}}
        {{--    var staffList = $('#employeeTable').DataTable({--}}
        {{--        processing: true,--}}
        {{--        serverSide: false,--}}
        {{--        searching: true,--}}
        {{--        paging: true,--}}
        {{--        pageLength: 500,--}}
        {{--        lengthMenu: [--}}
        {{--            [10, 25, 50, 100, 500, -1],--}}
        {{--            [10, 25, 50, 100, 500, "All"]--}}
        {{--        ],--}}
        {{--        dom: 'lfrtip',--}}
        {{--        fixedHeader: true,--}}
        {{--        scrollX: true, // Enable horizontal scrolling--}}
        {{--        fixedColumns: {--}}
        {{--            leftColumns: 4,--}}
        {{--        },--}}
        {{--        ajax: {--}}
        {{--            url: "{{ url('get-employee-data') }}",--}}
        {{--            type: "GET",--}}
        {{--        },--}}
        {{--        columns: [--}}
        {{--            // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },--}}
        {{--            {--}}
        {{--                data: 'no',--}}
        {{--                name: 'no',--}}
        {{--                orderable: false,--}}
        {{--                searchable: false--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'picture',--}}
        {{--                name: 'picture',--}}
        {{--                orderable: false,--}}
        {{--                searchable: false--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'first_name',--}}
        {{--                name: 'first_name'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'last_name',--}}
        {{--                name: 'last_name'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'branch_id',--}}
        {{--                name: 'branch_id'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'station',--}}
        {{--                name: 'station'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'company',--}}
        {{--                name: 'company'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'department',--}}
        {{--                name: 'department'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'position',--}}
        {{--                name: 'position'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'staff_no',--}}
        {{--                name: 'staff_no'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'email',--}}
        {{--                name: 'email'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'company_doj',--}}
        {{--                name: 'company_doj'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'min_hours',--}}
        {{--                name: 'min_hours'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'max_hours',--}}
        {{--                name: 'max_hours'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'annual_leave',--}}
        {{--                name: 'annual_leave'--}}
        {{--            },--}}
        {{--            {--}}
        {{--                data: 'actions',--}}
        {{--                name: 'actions',--}}
        {{--                orderable: false,--}}
        {{--                searchable: false--}}
        {{--            }--}}
        {{--        ],--}}

        {{--    });--}}
        {{--    // Export to CSV--}}
        {{--    // $('.exportCsv').on('click', function() {--}}
        {{--    //     staffList.button('.buttons-csv').trigger(); // Trigger CSV export--}}
        {{--    // });--}}
        {{--    //--}}
        {{--    // // Export to Excel--}}
        {{--    // $('.exportExcel').on('click', function() {--}}
        {{--    //     staffList.button('.buttons-excel').trigger(); // Trigger Excel export--}}
        {{--    // });--}}
        {{--    //--}}
        {{--    // // Export to PDF--}}
        {{--    // $('.exportPdf').on('click', function() {--}}
        {{--    //     staffList.button('.buttons-pdf').trigger(); // Trigger PDF export--}}
        {{--    // });--}}
        {{--    //--}}
        {{--    // // Trigger Copy to Clipboard--}}
        {{--    // $('.copyToClipboard').on('click', function() {--}}
        {{--    //     staffList.button('.buttons-copy').trigger();--}}
        {{--    // });--}}

        {{--});--}}


        $(document).ready(function() {
            let page = 1; // Track the current page
            let isLoading = false; // Prevent multiple AJAX requests

            let staffList = $('#employeeTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                scrollY: "400px", // Enable vertical scrolling
                scrollCollapse: true,
                deferRender: true,
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: { leftColumns: 4 },
                order: [[0, 'asc']], // Default sorting
                columns: [
                    { data: 'no', orderable: false, searchable: false }, // Row number column
                    { data: 'picture', orderable: false, searchable: false },
                    { data: 'first_name' },
                    { data: 'last_name' },
                    { data: 'branch_id' },
                    { data: 'station' },
                    { data: 'company' },
                    { data: 'department' },
                    { data: 'position' },
                    { data: 'staff_no' },
                    { data: 'email' },
                    { data: 'company_doj' },
                    { data: 'min_hours' },
                    { data: 'max_hours' },
                    { data: 'annual_leave' },
                    { data: 'actions', orderable: false, searchable: false }
                ]
            });

            function loadMoreData() {
                if (isLoading) return; // Prevent extra calls
                isLoading = true;
                $("#loading").show();

                $.ajax({
                    url: `/get-employee-data?page=${page}`,
                    type: "GET",
                    success: function(response) {
                        if (response.data.length > 0) {
                            let currentData = staffList.rows().data().toArray();
                            let newData = response.data.map((item, index) => {
                                item.no = currentData.length + index + 1; // Recalculate numbering
                                return item;
                            });

                            staffList.rows.add(newData).draw(false); // Append new data
                            page++; // Move to next page
                        }
                        isLoading = false;
                        $("#loading").hide();
                    },
                    error: function() {
                        isLoading = false;
                        $("#loading").hide();
                    }
                });
            }

            // Load initial data
            loadMoreData();

            // Detect when user scrolls to the bottom
            $('#employeeTable_wrapper .dataTables_scrollBody').on('scroll', function() {
                let scrollPosition = $(this).scrollTop() + $(this).height();
                let scrollHeight = $(this)[0].scrollHeight;

                if (scrollPosition >= scrollHeight - 50) { // If close to bottom
                    loadMoreData();
                }
            });

        });






    </script>
@endpush
