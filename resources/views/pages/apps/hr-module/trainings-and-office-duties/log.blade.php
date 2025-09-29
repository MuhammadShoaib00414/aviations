    <div class="row mt-2">
        <div class="col searchCol ps-12">
            {{-- <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 h-30px w-250px ps-4" placeholder="Search">
            </div> --}}
        </div>
        <div class="col-sm-5 mt-1 ">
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
    <div class="table-responsive">
        <table class="table mt-1 tableStandard" id="TanningsAndOfficeDutyLog">
            <thead class="text-center h-20px">
                <tr>
                    <th class="px-5 align-middle text-center" rowspan="2">No.</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Type</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Duty/Condition Name</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Staff Name</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Action</th>
                    <th class="px-5 align-middle text-center" colspan="2">Created / Updated</th>
                </tr>
                <tr>
                    <th class="px-5 align-middle text-center">User</th>
                    <th class="px-5 align-middle text-center">Time</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {


                function TanningsAndOfficeDutyLogDataTable() {

                    ServiceLogTable = $('#TanningsAndOfficeDutyLog').DataTable({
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
                            url: "{{ route('hr.TrainingsAndOfficeDutiesLogs') }}",
                            data: {
                                filter_status: 'Y',
                            },
                            type: "GET",
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                searchable: false,
                                sortable: false
                            },
                            {
                                data: 'type',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'name',
                                class: 'text-nowrap  text-start'
                            },
                            {
                                data: 'staff',
                                class: 'text-nowrap  text-start'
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
                            const $tableWrapper = $('#TanningsAndOfficeDutyLog').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        }

                    });

                }
                // TanningsAndOfficeDutyLogDataTable()

                $(document).on('click', '#LogTabButton', function() {

                    var table = $('#TanningsAndOfficeDutyLog').DataTable();

                    if ($.fn.DataTable.isDataTable('#TanningsAndOfficeDutyLog')) {
                        table.destroy();
                        $('#TanningsAndOfficeDutyLog tbody').empty();
                    }

                    TanningsAndOfficeDutyLogDataTable();
                })
            })
        </script>
    @endpush
