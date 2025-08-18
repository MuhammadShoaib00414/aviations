<div class="table-responsive">
    <div id="items-table-container">
        <table class="table mt-4 align-middle tableStandard" id="approved_staff_listing">
            <thead>
                <tr>
                    <th class="text-center px-3 align-middle">No.</th>
                    <th class="text-center px-3 align-middle">Picture</th>
                    <th class="text-center px-3 align-middle">Name</th>
                    <th class="text-center px-3 align-middle">Station</th>
                    <th class="text-center text-nowrap px-3 align-middle">Authorized Airport</th>
                    @foreach ($staffServiceedit as $staffapproservice)
                        @if (in_array($staffapproservice->id, $servicesGroupedByUser))
                            <th class="text-center text-nowrap px-3 align-middle">{{ $staffapproservice->abbr }}</th>
                        @endif
                    @endforeach
                    <th class="text-center px-3 align-middle">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@push('scripts')
    <script>
        function view_airline_approved_staff(isEdit = 0) {

            if ($.fn.DataTable.isDataTable('#approved_staff_listing')) {
                $('#approved_staff_listing').DataTable().clear().destroy(); // Clear data and destroy
            }

            $('#approved_staff_listing').DataTable({
                reportName: "Export Airline Handling Airports",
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
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,

            });

            $.ajax({
                url: "{{ route('admin.airline.approvedStaffList', $airline_id) }}",
                method: 'GET',
                data: {
                    "isEdit": isEdit
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function(response) {
                    $('#items-table-container').html(response.html);

                    if ($.fn.DataTable.isDataTable('#approved_staff_listing')) {
                        $('#approved_staff_listing').DataTable().destroy();
                    }

                    ApprovedStaff = $('#approved_staff_listing').DataTable({
                        reportName: "Export Airline Handling Airports",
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
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Approved-Staff",
                                filename: 'Approved-Staff_' + new Date().toISOString().slice(0,
                                    10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "Approved-Staff"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Approved-Staff",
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
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 5
                        },
                        initComplete: function() {
                            const $tableWrapper = $('#approved_staff_listing').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        ordering: true, // Enable ordering globally
                        order: [], // Remove default ordering
                        columnDefs: [{
                                targets: 0, // First column (No.)
                                orderable: false // Disable ordering for first column
                            },
                            {
                                targets: '_all', // All other columns
                                orderable: true
                            },
                             {
                                targets: 1, // "No." column
                                orderable: false
                            }
                        ],
                        drawCallback: function(settings) {
                            let api = this.api();
                            // Recalculate numbers for "No." column (index 1)
                            api.column(1, {
                                search: 'applied',
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1; // restart numbering on each page
                            });
                        }

                    });
                    // Export to CSV
                    $('.exportCsvStaff').on('click', function() {
                        ApprovedStaff.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.exportExcelStaff').on('click', function() {
                        ApprovedStaff.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.exportPdfStaff').on('click', function() {
                        ApprovedStaff.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.copyToClipboardStaff').on('click', function() {
                        ApprovedStaff.button('.buttons-copy').trigger();
                    });
                },
                error: function(error) {
                    console.error("Error fetching data", error);
                    $('#loader').hide();
                },
                complete: function() {
                    $('#loader').hide();
                }
            });

        };
    </script>
@endpush
