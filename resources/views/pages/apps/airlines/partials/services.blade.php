<ul class="nav nav-tabs nav-line-tabs ps-5" id="myTab" role="tablist">
    @can('Services List View')
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#tablists" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                tabindex="-1"> List
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Services Log View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" href="#tablog" data-bs-toggle="tab" id="ServiceLog"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                Log
                <span class="underline"></span>
            </a>
        </li>
    @endCan
</ul>

<div class="tab-content">
    <div class="tab-pane fade active show" id="tablists" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="row mt-2">
            @can('Services Create')
                <div class="add-button px-1 ms-2 col-lg-2 text-center text-md-start">
                    <a href="{{ route('admin.services.create') }}">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Service
                        </button>
                    </a>
                </div>
            @endCan
            <div class="col mt-1 ">
                <div class="d-flex justify-content-end exportBtns">
                    @can('Services Export')
                        <button type="button" class="btn btn-primary btn-sm  w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                    @endCan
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
        <div class="data-table table-responsive align-middle">
            <table class="table align-middle" id="kt_table_airline_service">
                <thead class="text-center h-20px">
                    <tr class="align-middle">
                        <th nowrap="nowrap" class="align-middle text-center px-2" rowspan="2">No.</th>
                        <th nowrap="nowrap" class="px-5" rowspan="2">Service</th>
                        <th nowrap="nowrap" class="px-5" rowspan="2">Decode</th>
                        <th nowrap="nowrap" class="px-5" rowspan="2">Include All Stations</th>
                        <th nowrap="nowrap" class="px-5 text-center" colspan="5">Turnaround
                            Services
                        </th>
                        <th nowrap="nowrap" colspan="5" class="text-center">
                            Arrival Services
                        </th>
                        <th nowrap="nowrap" colspan="5" class="text-center">
                            Departure Services
                        </th>
                        <th nowrap="nowrap" colspan="2" class="px-5     text-center">
                            Effective Time
                        </th>
                        <th nowrap="nowrap" rowspan="2">Actions</th>
                    </tr>
                    <tr>
                        <th nowrap="nowrap" class="px-5">Staff Req
                        </th>
                        <th nowrap="nowrap" class="px-5">Staff Min
                        </th>
                        <th nowrap="nowrap" class="px-5">Start Time
                        </th>
                        <th nowrap="nowrap" class="px-1">Release Time</th>
                        <th nowrap="nowrap" class="px-5">Duration
                        </th>
                        <th nowrap="nowrap" class="px-5">Staff Req
                        </th>
                        <th nowrap="nowrap" class="px-5">Staff Min
                        </th>
                        <th nowrap="nowrap" class="px-5">Start Time
                        </th>
                        <th nowrap="nowrap" class="px-1">Release Time</th>
                        <th nowrap="nowrap" class="px-5">Duration
                        </th>
                        <th nowrap="nowrap" class="px-5">Staff Req
                        </th>
                        <th nowrap="nowrap" class="px-5">Staff Min
                        </th>
                        <th nowrap="nowrap" class="px-5">Start Time
                        </th>
                        <th nowrap="nowrap" class="px-1">Release Time</th>
                        <th nowrap="nowrap" class="px-5">Duration
                        </th>
                        <th nowrap="nowrap" class="px-5">
                            From</th>
                        <th nowrap="nowrap">To
                        </th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <div class="tab-pane fade" role="tabpanel" id="tablog">
        <div class="table-responsive">
            <table class="table mt-1 tableStandard" id="ServiceLogTable">
                <thead class="text-center">
                    <tr>
                        <th class="px-5 align-middle text-center">No.</th>
                        <th class="px-5 align-middle text-center">SLA</th>
                        <th class="px-5 align-middle text-center">Previous Values</th>
                        <th class="px-5 align-middle text-center">New Values</th>
                        <th class="px-5 align-middle text-center">Action</th>                    
                        <th class="px-5 align-middle text-center">User</th>
                        <th class="px-5 align-middle text-center">Time</th>
                    </tr>
                </thead>
                <tbody>
                    
                   
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#service_sla').on('click', function() {
                if ($.fn.DataTable.isDataTable('#kt_table_airline_service')) {
                    $('#kt_table_airline_service').DataTable().destroy();
                }
                Servicetables = $('#kt_table_airline_service').DataTable({
                    reportName: "Export Handling Airlines Services",
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Airline Services",
                            filename: 'Airline_Services_' + new Date().toISOString().slice(0,
                                10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Airline Services",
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
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    scrollX: true,
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 2,
                        rightColumns: 1
                    },
                    ajax: {
                        url: "{{ route('admin.services.index') }}",
                        data: {
                            filter_status: 'Y',
                        },
                        type: "GET",
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            sortable: false,
                            class: 'fw-bold'
                        },
                        {
                            data: 'abbr',
                            class: 'text-nowrap text-start'
                        },
                        {
                            data: 'name',
                            class: 'text-nowrap  text-start'
                        },
                        {
                            data: 'include_all_stations',
                            render: function(data) {
                                return data ?
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                    '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
                            }
                        },
                        {
                            data: 'turn_staff_req'
                        },
                        {
                            data: 'turn_staff_min'
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.turn_report_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.turn_report_type !== null) {
                                        arrivalStatus = row.turn_report_type ===
                                            'Before Arrival' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.turn_report_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.turn_report_type + '</span>';
                                    }

                                    return row.turn_report_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.turn_release_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.turn_release_type !== null) {
                                        arrivalStatus = row.turn_release_type ===
                                            'Before Departure' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.turn_release_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.turn_release_type + '</span>';
                                    }

                                    return row.turn_release_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            data: 'tur_duration',
                            searchable: false
                        },
                        {
                            data: 'arr_staff_req'
                        },
                        {
                            data: 'arr_staff_min'
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.arr_report_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.arr_report_type !== null) {
                                        arrivalStatus = row.arr_report_type ===
                                            'Before Arrival' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.arr_report_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.arr_report_type + '</span>';
                                    }

                                    return row.arr_report_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.arr_release_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.arr_release_type !== null) {
                                        arrivalStatus = row.arr_release_type ===
                                            'Before Arrival' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.arr_release_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.arr_release_type + '</span>';
                                    }

                                    return row.arr_release_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            data: 'arr_duration',
                            searchable: false
                        },
                        {
                            data: 'dep_staff_req'
                        },
                        {
                            data: 'dep_staff_min'
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.dep_report_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.dep_report_type !== null) {
                                        arrivalStatus = row.dep_report_type ===
                                            'Before Departure' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.dep_report_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.dep_report_type + '</span>';
                                    }

                                    return row.dep_report_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                if (row.dep_release_time === null) {
                                    return null;
                                } else {
                                    var arrivalStatus = "";
                                    if (row.dep_release_type !== null) {
                                        arrivalStatus = row.dep_release_type ===
                                            'Before Departure' ?
                                            '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">' +
                                            row.dep_release_type + '</span>' :
                                            '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">' +
                                            row.dep_release_type + '</span>';
                                    }

                                    return row.dep_release_time + '<br>' + arrivalStatus;
                                }
                            }
                        },
                        {
                            data: 'dep_duration',
                            searchable: false
                        },
                        {
                            data: 'effective_from'
                        },
                        {
                            data: 'effective_to'
                        },
                        {
                            data: 'actions'
                        },
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_airline_service').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    }

                });

                function ServiceLogDataFetch() {
                    ServiceLogTable = $('#ServiceLogTable').DataTable({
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
                            url: "{{ route('admin.services.getServiceLog') }}",
                            data: {
                                filter_status: 'Y',
                            },
                            type: "GET",
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                searchable: false,
                                sortable: false,
                                class: 'fw-bold'
                            },
                            {
                                data: 'sla',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'previous_value',
                                class: 'text-nowrap  text-start'
                            },
                            {
                                data: 'new_value',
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
                        initComplete: function() {
                            const $tableWrapper = $('#ServiceLogTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        }

                    });
                }

                let ServiceLogTableInitialize = false
                $('#ServiceLog').on('click', function() {
                    if (!ServiceLogTableInitialize) {
                        ServiceLogDataFetch()
                        ServiceLogTableInitialize = true;
                    }
                })


                $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                    const btn = $(e.currentTarget);
                    const filter_status = $('[name="filter_status"]');
                    if (btn.is('.btn-filter-apply')) {
                        TblCrudAirlineService.data.filter_status = filter_status.val();
                    }
                    if (btn.is('.btn-filter-reset')) {
                        TblCrudAirlineService.data.filter_status = 'Y';
                        filter_status.eq(1).prop('selected', true);
                    }
                    TblCrudAirlineService.refreshTable();
                });
                $('.exportCsv').on('click', function() {
                    Servicetables.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    Servicetables.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    Servicetables.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    Servicetables.button('.buttons-copy').trigger();
                });
            });
            $(document).on('click', '[id^="editBtn_"]', function() {
                var rowId = $(this).data('service-id');

                window.location.href = '/admin/airline/service/edit/' + rowId;
            });
            $(document).on('click', '[id^="Delete_"]', function() {
                if (confirm('Are you sure you want to delete this Service?')) {
                    var rowId = $(this).data('service-id');
                    $.ajax({
                        url: '/admin/airline/service/delete/' + rowId,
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
                            console.error('Error deleting service:', error);
                            toastr.error("Failed to delete service.");
                        }
                    });
                }
            });
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

        });
    </script>
@endpush
