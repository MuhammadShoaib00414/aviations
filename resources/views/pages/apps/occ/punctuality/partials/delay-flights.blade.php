<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                   class="input rounded py-2 w-250px ps-4" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns pe-9">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                     id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid"
                                        name="filter_status" id="filter_status">

                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button
                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="reset">Reset
                            </button>
                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                    data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table  dataTable mt-4 tableStandard" id="OtpReportTable">
        <thead>
        <tr>
            <th class="px-4">No</th>
            <th class="px-4">Airline</th>
            <th class="px-4">Date</th>
            <th class="px-4 text-nowrap">Flight Number</th>
            <th class="px-4">Note</th>
            <th class="px-4">From</th>
            <th class="px-4">To</th>
            <th class="px-4">AC</th>
            <th class="px-4 text-nowrap">AC Type</th>
            <th class="px-4">STD</th>
            <th class="px-4">PTD</th>
            <th class="px-4">ETD</th>
            <th class="px-4">ATD</th>
            <th class="px-4">ABN</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">STA</th>
            <th class="px-4">PTA</th>
            <th class="px-4">ETA</th>
            <th class="px-4">ATA</th>
            <th class="px-4">TDN</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>1</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>
        </tbody>
    </table>
</div>
s
<script>
      $(document).ready(function() {
        let dataTable;

        // Initialize DataTable only when necessary

        function initializeDataTable() {
            dataTable = $('#OtpReportTable').DataTable({
                dom: 'frtip', // Define the layout, but the buttons won't appear automatically
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Billing-Report",
                        filename: 'Biling_Report_' + new Date().toISOString().slice(0, 10),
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
                        title: () => "Billing-Report",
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
                serverSide: false,
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 6,
                },
                ajax: {
                    url: '/get-OtpReport-Data',
                    type: 'GET',
                    data: function(d) {
                        d.airlines_ids = $('#airline_id').val();
                        d.airport_iata_code = $('#airport').val();
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                        d.year = $('#yearSelect').val();
                        d.month = $('#monthSelect').val();
                        d.period = $('#periodSelect').val();
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        $('#tableContainer').hide();
                        if (response && response.error) {
                            $('#errorMessage').text(response.message).show(); // Show error message
                        } else {
                            $('#errorMessage').text('An unexpected error occurred.').show();
                        }
                    },
                    dataSrc: function(json) {
                        if (!json || !json.data || json.data.length === 0) {
                            $('#tableContainer').hide(); // Hide the table
                            $('#errorMessage').text(
                                'No data available. Please adjust your filters.').show();
                            return []; // Return empty data
                        }
                        $('#errorMessage').hide();
                        $('#tableContainer').show();
                        return json.data;
                    }
                },
                //     error: function(xhr, error, thrown) {
                //         const response = xhr.responseJSON;
                //         if (response && response.error) {
                //             alert(response.message);
                //         } else {
                //             alert('An unexpected error occurred.');
                //         }
                //     }
                // },
                columns: [

                    {
                        data: 'flight_datetime',
                        name: 'flight_datetime',

                    }, // Date
                    {
                        data: 'departure_airport_code',
                        name: 'departure_airport_code'
                    }, // Station
                    {
                        data: 'flight_info', // The data field
                        name: 'flight_info', // The column name
                        render: function(data, type, row) {
                            if (type === 'display' && data) {
                                // Return the formatted HTML with styled text
                                return `<span class="text-danger">${data}</span>`;
                            }
                            return data; // Fallback for other types or if data is missing
                        }
                    },
                    {
                        data: 'ACR',
                        name: 'ACR'
                    }, // A/C Reg
                    {
                        data: 'aircraft_type',
                        name: 'aircraft_type'
                    }, // A/C Type
                    {
                        data: 'fo',
                        name: 'fo',
                        render: function(data, type, row) {
                            if (type === 'display' && data) {
                                return `<span class="text-success">${data}</span>`;
                            }
                            return data; // Fallback for other types or if data is missing
                        }
                    }, //I/B FLT NO
                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // TO
                    {
                        data: 'statime',
                        name: 'statime',

                    },

                    {
                        data: 'atatime',
                        name: 'atatime',
                    }, // STD
                    {
                        data: 'late_arrival_minutes', // Custom rendering logic
                        name: 'late_arrival_minutes',
                    },

                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // FROM
                    // STA
                    {
                        data: 'std',
                        name: 'std',
                    },
                    // ATA
                    {
                        data: 'atd',
                        name: 'atd',
                    },
                    // ATD
                    {
                        data: 'delay_type',
                        render: function(data, type, row) {
                            if (data) {
                                return ` <span class="text-danger"">${row.delay_type} ${row.delay_code} </span>`;
                            }
                            return data || '';
                        },
                        name: 'delay_type',
                        class: 'text-danger'

                    }, // DL Code - Code
                    {
                        data: 'delay_time_combined', // Use null to handle custom rendering logic for multiple fields
                        name: 'delay_time_combined',
                        class: 'text-danger'

                    },

                    {
                        data: 'total_delay_time', // Use null for custom rendering
                        name: 'total_delay',
                    }, // DL Code - Time
                    {
                        data: 'total_delay', // Use null for custom rendering logic
                        name: 'total_delay',
                    },
                    {
                        data: 'total_pax_In', // This matches the computed column from the query
                        name: 'total_pax_In', // The column name
                        render: function(data, type, row) {
                            return data !== null ? data : ''; // Show 'N/A' if the data is null
                        }
                    },
                    {
                        data: 'pax_inf_fo',
                        name: 'pax_inf_fo'
                    },
                    {
                        data: 'pax_tra',
                        name: 'pax_tra',
                        render: function(data) {
                            return data ? data : ''; // Return empty string for null values
                        }
                    },
                    {
                        data: 'inf',
                        name: 'inf',
                        render: function(data) {
                            return data ? data : ''; // Return empty string for null values
                        }
                    },
                    {
                        data: 'total_pax_out', // Use null because the data will be computed
                        name: 'total_pax_out', // Name for the column
                    },
                    {
                        data: 'pax_inf_actual',
                        name: 'pax_inf_actual'
                    }, // PAX - INF
                    {
                        data: 'umnr_value',
                        name: 'UMNR'
                    },
                    {
                        data: 'umnr_out_value',
                        name: 'UMNR_out'
                    }, // Baggage IN - PCs
                    {
                        data: 'Mass_value',
                        name: 'MAAS'
                    },
                    {
                        data: 'Mass_out_value',
                        name: 'MAAS'
                    },
                    {
                        data: 'VIP_value',
                        name: 'VIP'
                    },
                    {
                        data: 'VIP_out_value',
                        name: 'VIP'
                    },
                    {
                        data: 'No_Of_Ckin',
                        name: 'No_Of_Ckin'
                    }, // No_Of_Ckin Counter
                    {
                        data: 'cancel_by_name',
                        name: 'cancel_by_name'
                    },
                    {
                        data: 'cancellation_received_at',
                        name: 'DateTime'
                    }, // Cancelation Date Time
                    {
                        data: 'cancellation_received_at',
                        name: 'cancel_time'
                    }, // Cancellation Recived At
                    {
                        data: 'cancellation_reason',
                        name: 'cancellation_reason'
                    }, //cancellation_reason
                    // { data: 'cargo_pcs', name: 'cargo_pcs' },             // Cargo IN - PCs

                    // No. of CKIN Counters

                ],
                order: [
                    [0, 'desc']
                ]
            });
        }




        // Reset Filters and Reload DataTable
        $('#resetButton').on('click', function() {
            $('#airline_id').val('').trigger('change');
            $('#airport').val('').trigger('change');
            $('#fromDate').val('');
            $('#toDate').val('');
            $('#yearSelect').val('');
            $('#monthSelect').val('');
            $('#periodSelect').val('');
            $('#airline_idexport').val('').trigger('change');
            $('#airportexport').val('').trigger('change');
            $('#fromDateexport').val('');
            $('#toDateexport').val('');
            $('#yearSelectexport').val('');
            $('#monthSelectexport').val('');
            $('#periodSelectexport').val('');
            $('#search').val('');
            $('#tableContainer').hide();

            if ($.fn.DataTable.isDataTable('#BillingReportTable')) {
                dataTable.destroy();
            }
        });

        // Custom Search
        $('#search').on('keyup', function() {
            if (dataTable) {
                dataTable.search(this.value).draw();
            }
        });
        // Export to CSV
        $('#exportCsv').on('click', function() {
            dataTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('#exportExcel').on('click', function() {
            dataTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('#exportPdf').on('click', function() {
            dataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('#copyToClipboard').on('click', function() {
            dataTable.button('.buttons-copy').trigger();
        });
        // Initialize table on page load
        // initializeDataTable();
    });

</script>
