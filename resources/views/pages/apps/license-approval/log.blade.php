<x-default-layout>
    @section('title')
        Licenses & Approvals Log
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep w-275px">Licenses & Approvals Log</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col me-4 mt-4  ">
                    <label class="ms-2 mb-0">Employee</label>
                     <select class="input rounded h-25px" id="employee"  >
                           <option value="" selected disabled>Select Employee</option>
                           @foreach ($employees as $employee)
                               <option value="{{ $employee->id }}" >
                                   {{ $employee->name }}
                               </option>
                           @endforeach
                     </select>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">From </label>
                    <input class="datepicker input  rounded h-25px" id="from">
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="to">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-2">Status</label>
                    </div>
                    <select class="input  rounded h-25px " id="status">
                        <option value="" selected disabled>Select Status</option>
                        <option value="Attached">Attached</option>
                        <option value="Not Attached">Not Attached</option>

                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-2">License</label>
                    </div>
                    <select class="input rounded h-25px" id="license"  >
                        <option value="" selected disabled>Select License</option>
                        @foreach ($licenses as $license)
                            <option value="{{ $license->name }}" >
                                {{ $license->name }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-3">
                    <button type="button"
                        class="submitButton resetBtn h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="nkv37y">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="button"
                        class="submitButton submitBtn  h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                        fdprocessedid="unnfva">
                        Search <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">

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
    <!-- Device Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="licenceLogTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Employee</th>
                    <th class="text-center align-middle text-nowrap px-5">D.O.B</th>
                    <th class="text-center align-middle text-nowrap px-5">License</th>
                    <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                    <th class="text-center align-middle text-nowrap px-5">Issue Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Expiry Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Type</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Reason</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    @push('scripts')
      <script>
            $(document).ready(function() {
                $('#employee').select2({
                    width: '110%',
                    closeOnSelect: false,
                });
                //
                $('#license').select2({
                    width: '110%',
                    closeOnSelect: false,
                });


                var licenceapprovaltable = $('#licenceLogTable').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    buttons: [{
                        extend: 'excelHtml5',
                        title: () => "License-Approval",
                        filename: 'License-Approval_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "License-Approval"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "License-Approval",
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
                    reportName: "Export Airline Handling Airports",
                    pageLength: 500,
                    scrollX: true,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],

                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 3,
                    },

                    ajax: {
                        url: "{{ url('/license-logs-data') }}",
                        data: function (d) {
                            d.employee = $('#employee').val();
                            d.from = $('#from').val();
                            d.to = $('#to').val();
                            d.status = $('#status').val();
                            d.license = $('#license').val();
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, },
                        { data: 'date', name: 'date' },
                        { data: 'employee_name', name: 'employee_name' },
                        { data: 'dob', name: 'dob' },
                        { data: 'license', name: 'license' },
                        { data: 'attachment', name: 'attachment', orderable: false, searchable: false },
                        { data: 'issue_date', name: 'issue_date' },
                        { data: 'expiry_date', name: 'expiry_date' },
                        { data: 'type', name: 'type' },
                        { data: 'status', name: 'status' },
                        { data: 'reason', name: 'reason' },
                    ],

                    order: [[1, 'asc']] // Initial sorting
                });
                // Export to CSV
                $('.exportCsv1').on('click', function() {
                    licenceapprovaltable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel1').on('click', function() {
                    licenceapprovaltable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf1').on('click', function() {
                    licenceapprovaltable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard1').on('click', function() {
                    licenceapprovaltable.button('.buttons-copy').trigger();
                });


            //  Submit  filter

                $('.submitBtn').on('click', function (e) {
                    e.preventDefault();
                    licenceapprovaltable.ajax.reload();
                });

                // 🔄 Reset button
                $('.resetBtn').on('click', function (e) {
                    e.preventDefault();
                    $('#employee').val('');
                    $('#from').val('');
                    $('#to').val('');
                    $('#status').val('');
                    $('#license').val('');
                    licenceapprovaltable.ajax.reload();
                });







            });
      </script>
    @endpush
</x-default-layout>
