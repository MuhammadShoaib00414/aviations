<x-default-layout>
    @section('title')
        SLA Report
    @endsection
    <style>
        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">SLA Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col-2 me-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">SLA</label>
                    <select class="input rounded h-25px" id="service-select">
                        @if (!empty($services))
                            <option value="" class="service-option">Select Service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" class="service-option">{{ $service->abbr }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end ">
                    <button id="reset" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="submitBtn"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                        Search <i class="fa-search fa-solid"> </i>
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
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="ServiceTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Staff</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airport</th>
                </tr>
            </thead>
            <tbody>
                {{-- <tr>
                    <td class="">1</td>
                    <td class="">Ander Romaniaka</td>
                    <td class="">FRA</td>
                    <td class="">AY | FIN | Finnair</td>
                    <td class="">FRA | MUC
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Orge Mathew</td>
                    <td class="">HAM</td>
                    <td class="">BT | BTI |Air Baltic</td>
                    <td class="">FRA | HAM | MUC</td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">Linea Keblucia</td>
                    <td class="">FRA</td>
                    <td class="">XR | CXI | Corendon Airlines</td>
                    <td class="">FRA</td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">Carmelio Foller</td>
                    <td class="">MUC</td>
                    <td class="">U2 | EZY | EasyJet</td>
                    <td class="">FRA | HAM | MUC | STR</td>
                </tr> --}}
            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#service-select').select2();

                function FetchData() {
                    table = $('#ServiceTable').DataTable({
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
                            url: "{{ route('hr.slaReportData') }}",
                            data: {
                                filter_status: 'Y',
                                service_id: $('#service-select').val(),
                                _token: $('meta[name="csrf-token"]').attr('content'),
                            },
                            type: "POST",
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "SLAReport",
                                filename: 'SLAReport_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "SLAReport"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "SLAReport",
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
                        columns: [{
                                data: 'DT_RowIndex',
                                searchable: false,
                                sortable: true,
                                // class: 'fw-bold'
                            },
                            {
                                data: 'staff',
                            },
                            {
                                data: 'station',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'airline',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'airport',
                                class: 'text-nowrap  text-start'
                            },
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                        initComplete: function() {
                            const $tableWrapper = $('#ServiceTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        }

                    });

                    $('.exportCsv').on('click', function() {
                        table.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.exportExcel').on('click', function() {
                        table.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.exportPdf').on('click', function() {
                        table.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.copyToClipboard').on('click', function() {
                        table.button('.buttons-copy').trigger();
                    });

                }



                $('#submitBtn').on("click", function() {

                    if ($.fn.DataTable.isDataTable('#ServiceTable')) {
                        table.destroy();
                        $('#ServiceTable tbody').empty();
                    }


                    FetchData();

                })

                $('#reset').on("click", function() {

                    var table = $('#ServiceTable').DataTable();
                    $('#service-select').val('').trigger('change');

                    if ($.fn.DataTable.isDataTable('#ServiceTable')) {
                        table.destroy();
                        $('#ServiceTable tbody').empty();
                    }
                })

            })
        </script>
    @endpush
</x-default-layout>
