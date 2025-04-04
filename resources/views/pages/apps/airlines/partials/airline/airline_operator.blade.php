<style>
    .babar{
        width: 120px !important
    }
</style>
<div class="row mt-2">
    <div class="col-sm-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            @can('Airline Operator Export')
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endCan
            @can('Airline Operator Clipboard')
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

<div class="align-middle ">
    <table class="table mt-4 align-middle" id="kt_table_handling_airlines">
        <thead>
            <tr>
                <th class="text-center text-nowrap align-middle py-3 px-5 w-1">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0">
                    Airline
                </th>
                <th class="text-center text-nowrap align-middle py-3 px-1 w-65px">IATA</th>
                <th class="text-center text-nowrap align-middle py-3 px-1 w-65px">ICAO</th>
                <th class="text-center text-nowrap align-middle py-3 px-2 w-65px">IATA Form No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Country</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 1</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 2</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 3</th>
                <th class="text-center text-nowrap align-middle py-3 px-5">Contact 4</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 w-175px">Action</th>
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
    <script>
        $.fn.dataTable.ext.order['data-attribute'] = function(settings, colIndex) {
            return this.api()
                .column(colIndex, {
                    order: 'applied'
                })
                .nodes()
                .map(function(td, i) {
                    return $(td).attr('data-sort') || '';
                });
        };
        $(window).on('load', function() {
            // var table_1 = $('#kt_table_handling_airlines').DataTable();
            // table_1.destroy();

            if ($.fn.DataTable.isDataTable('#kt_table_handling_airlines')) {

                $('#kt_table_handling_airlines').DataTable().destroy();
            }

            Operatortables = $('#kt_table_handling_airlines').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline/Operator",
                        filename: 'Airline/Operator_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Airline/Operator"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Airline/Operator",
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
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
                reportName: "Export Handling Airlines Services",
                ajax: {
                    url: "{{ route('admin.airlines.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.filter_status = $('[name="filter_status"]').val();
                    }
                },
                // initComplete: function(settings) {
                //     var api = this.api();

                //     // Check if table width is greater than its container
                //     if (api.table().header().offsetWidth > api.table().container().offsetWidth) {
                //         // Enable horizontal scrolling
                //         api.table().context[0].oInit.scrollX = true;
                //         api.draw();
                //     }
                // },

                columns: [{
                        data: null,
                        searchable: false,
                        orderable: false,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'picture',
                        class: 'babar',
                        orderable: true,
                    },
                    {
                        data: 'iata',
                        orderable: true
                    },
                    {
                        data: 'icao',
                        orderable: true,
                        class: 'h-35px'
                    },
                    {
                        data: 'iata_form',
                        orderable: true
                    },
                    {
                        data: 'country'
                    },
                    {
                        data: 'contact1'
                    },
                    {
                        data: 'contact2'
                    },
                    {
                        data: 'contact3'
                    },
                    {
                        data: 'contact4'
                    },
                    {
                        data: 'actions',
                        class: 'text-center w-150px',
                        orderable: false // Actions typically do not need sorting
                    }
                ],
                columnDefs: [{
                    width: "120px",
                    targets: 1
                }],
                order: [
                    [1, 'asc']
                ],
                columnDefs: [{
                    targets: 1,
                    orderable: true,
                    type: 'data-attribute',
                }],
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            Operatortables.columns.adjust().draw();

            // Export to CSV
            $('.exportCsv').on('click', function() {
                Operatortables.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                Operatortables.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                Operatortables.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                Operatortables.button('.buttons-copy').trigger();
            });
            Operatortables.on('draw.dt', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Operatortables.ajax.reload();
            });

            $(document).on('click', '[id^="AirlineDelete"]', function() {
                if (confirm('Are you sure you want to delete this item?')) {
                    var id = $(this).attr('data-id');
                    $.ajax({
                        url: '/admin/airlines/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE'
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Operatortables.ajax.reload();
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error deleting airline:', error);
                            toastr.error("Failed to delete airline.");
                        }
                    });
                }
            });

        });
    </script>
@endpush
