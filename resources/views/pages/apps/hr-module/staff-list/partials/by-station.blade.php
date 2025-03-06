<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#byStation_all" data-bs-toggle="tab"
           class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active"
           tabindex="-1"> All
            <span class="underline"></span>
        </a>
    </li>

    @foreach ($airports as $id => $iata_code)
        <li class="nav-item-inner ms-1" role="presentation">
            <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative filter-airport"
               role="tab" aria-selected="false" data-id="{{ $id }}">
                {{ $iata_code }}
                <span class="underline"></span>
            </a>
        </li>
    @endforeach


</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="byStation_all" role="tabpanel"
         aria-labelledby="flightsTab-tab">
         <div class="row">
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                            </div>
                        </div>
                    @endCan
                </div>
            </div>
         </div>
         <div class="data-table table-responsive  ">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="byStationEmployeeTable">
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
    </div>

</div>

@push('scripts')
    <script>
        // by Station

        var byStationEmployeeTable; // Declare globally

        $(document).on('click', '#byStationTab', function() {
            initializeByStationEmployeeDataTable();
        });

        function initializeByStationEmployeeDataTable(airportId = null) {
            if ($.fn.DataTable.isDataTable('#byStationEmployeeTable')) {
                $('#byStationEmployeeTable').DataTable().destroy();
            }

            let page = 1;
            let isLoading = false;

            byStationEmployeeTable = $('#byStationEmployeeTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                scrollY: "400px",
                scrollCollapse: true,
                deferRender: true,
                fixedHeader: true,
                scrollX: true,
                fixedColumns: { leftColumns: 4 },
                order: [[0, 'asc']],
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: () => "Staff-List-By-Station",
                        filename: 'Staff-List-By-Station_' + new Date().toISOString().slice(0, 10),
                        exportOptions: { columns: ':visible' }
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
                        exportOptions: { columns: ':visible' }
                    }
                ],
                columns: [
                    { data: 'no', orderable: false, searchable: false },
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



            function loadMoreData(airportId, resetNumbering = false) {
                if (isLoading) return;
                isLoading = true;
                $("#loading").show();

                $.ajax({
                    url: `/get-employee-data?page=${page}`,
                    type: "GET",
                    data: { airport_id: airportId },
                    success: function(response) {
                        if (response.data.length > 0) {
                            let newData = response.data.map((item, index) => {
                                item.no = resetNumbering ? index + 1 : byStationEmployeeTable.rows().count() + index + 1;
                                return item;
                            });

                            console.log("New Data to Add:", newData); // Debugging

                            byStationEmployeeTable.clear().rows.add(newData).draw();
                            page = resetNumbering ? 2 : page + 1;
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

            $(document).on('click', '.filter-airport', function() {
                var airportId = $(this).data('id');

                $('.filter-airport, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');
                $(this).addClass('active').attr('aria-selected', 'true');

                initializeByStationEmployeeDataTable(airportId, true);
            });

            $(document).on('click', '[href="#byStation_all"]', function() {
                $('.filter-airport, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');
                $(this).addClass('active').attr('aria-selected', 'true');

                initializeByStationEmployeeDataTable(null, true);
            });


            loadMoreData(airportId);

            $('#byStationEmployeeTable_wrapper .dataTables_scrollBody').on('scroll', function() {
                let scrollPosition = $(this).scrollTop() + $(this).height();
                let scrollHeight = $(this)[0].scrollHeight;

                if (scrollPosition >= scrollHeight - 50) {
                    loadMoreData(airportId);
                }
            });
        }






        $('.exportCsv2').on('click', function() {
            byStationEmployeeTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            byStationEmployeeTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            byStationEmployeeTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            byStationEmployeeTable.button('.buttons-copy').trigger();
        });



    </script>
@endpush

