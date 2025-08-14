<style>
    .dataTables_scrollBody {
        overflow-x: auto;
        overflow-y: hidden;
        cursor: grab;
        user-select: none;
        white-space: nowrap;
        padding-bottom: 10px;
    }

    .dataTables_scrollBody.dragging {
        cursor: grabbing;
    }
</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<div class="card my-2">
    <form id="expirySummaryReportForm">
        <div class="card-body py-3 px-5">
            <div class="row">
                <div class="col-lg-2 col-sm-6">
                    <label class="w-95px ps-2 mb-0">Airport</label>
                    <select class="input rounded h-25px" id="exp_airport_id" name="exp_airport_id[]"
                        data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                        multiple="multiple">
                        <option value="select-all">Select All</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}" data-icao="{{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Department</label>
                    <select class="input rounded h-25px" id="exp_department_id" name="exp_department_id[]"
                        multiple="multiple" data-close-on-select="false" data-allow-clear="true"
                        data-placeholder="Select Department">
                        <option value="select-all">Select All</option>

                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Position</label>
                    <select class="input rounded h-25px" id="position_id" name="position_id[]" multiple="multiple"
                        data-close-on-select="false" data-allow-clear="true" data-placeholder="Select Position">
                        <option value="select-all">Select All</option>

                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" data-name=" {{ $position->name }}"
                                data-department="{{ $position->department_id }}">
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end">
                <button type="button" id="ExpSumReset"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                    Reset
                    <i class="fa-refresh  fa-solid"></i> </button>
                <button type="submit"
                    class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Search
                    <i class="fa-search  fa-solid"></i>
                </button>
            </div>
        </div>
    </form>
</div>
<div class="row mt-2">
    <div class="col-sm-12 mt-1 ">
        <div class="d-flex justify-content-end exportBtns me-5">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboardSummary">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcelSummary">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsvSummary">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdfSummary">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table mt-4 tableStandard" id="expirySummaryTable">
        <thead class="text-center h-20px">
            <tr>
                <th class="px-5 align-middle text-center" rowspan="2">No.</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">First Name</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Last Name</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Station</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Company</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Department</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Position</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Staff No</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Email</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">DOJ</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Min Hrs</th>
                <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Max Hrs</th>
                @foreach ($license_approvals as $licenseApproval)
                    <th class="px-5 align-middle" colspan="3" nowrap="nowrap">{{ $licenseApproval->name }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach ($license_approvals as $licenseApproval)
                    <th nowrap="nowrap" class="px-5 align-middle">DOI</th>
                    <th nowrap="nowrap" class="px-5 align-middle">DEX</th>
                    <th nowrap="nowrap" class="px-5 align-middle">Status</th>
                @endforeach
            </tr>
        </thead>
    </table>
</div>

<!-- Modal for Date Picker -->
{{-- <div class="modal fade" id="datePickerModal" tabindex="-1" aria-labelledby="datePickerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh" id="datePickerModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">Select
                    Date
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="text" id="selectedDate" class="input rounded" placeholder="Select Date"
                    autocomplete="off">
                <input type="hidden" id="licenseId">
                <input type="hidden" id="employeeId">
                <input type="hidden" id="fieldType">
            </div>
            <div class="modal-footer pt-2">
                <button type="button" class="submitButton submitButton-green w-100px" id="saveDate">Save
                    changes</button>
            </div>
        </div>
    </div>
</div> --}}

@push('scripts')
    <script>
        let expirySummaryDataTable;
        let expirySummaryDataTableInitialized = false;

        function MultiSelect2(element) {
            $(element).select2({

                dropdownAutoWidth: true,

            });



            $(element).on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });
            $(element).on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });
        }


        $('#exp_airport_id').select2({
            dropdownAutoWidth: true,
            templateResult: formatAirportOption,
            templateSelection: formatAirportSelection,
            closeOnSelect: false
        });

        function formatAirportOption(option) {
            if (!option.id) {
                return option.text;
            }
            if (option.text === "Select All") {
                return $('<div class="airport-option">Select All</div>');
            } else {
                return $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                    '</span> | ' +
                    '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                    '</div>'
                );
            }
        }


        function formatAirportSelection(option) {
            if (!option.id) {
                return option.text;
            }
            if (option.text === "Select All") {
                return "Select All";
            } else {
                return option.element.dataset.iata + ' | ' + option.element.dataset.icao;
            }
        }


        $('#exp_airport_id').on('select2:select', function(e) {
            const selectedValue = e.params.data.id;
            const $select = $(this);
            if (selectedValue === "select-all") {

                $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                    true);
                $select.trigger('change');
                $select.select2("close");
            }
        });


        $('#exp_airport_id').on('change', function() {
            const $select = $(this);
            const allOptions = $select.find('option:not([value="select-all"])');
            const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
            const allSelected = selectedOptions === allOptions.length;

            if (allSelected) {
                $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
            } else {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

            if (anyOptionUnselected) {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            if (selectedOptions > 0) {
                $select.next('span.select2').find('ul').html(
                    `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                );
            } else {
                $select.next('span.select2').find('ul').html('');
            }
        });

        // Initialize date picker once
        function initDatePicker() {
            if (!$.fn.datetimepicker.initialized) {
                $('#selectedDate').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false,
                    todayButton: true,
                });
                $.fn.datetimepicker.initialized = true;
            }
        }
        initDatePicker()
        // Initialize select2 for airport dropdown
        function initSelect2() {

            MultiSelect2('#exp_department_id');
            MultiSelect2('#position_id');
        }
        initSelect2();

        const allPositions = $('#position_id option').clone();

        $('#exp_department_id').on('change', function() {
            const departmentIds = $(this).val();

            if (departmentIds && departmentIds.length > 0) {
                const filteredPositions = allPositions.filter(function() {
                    return departmentIds.includes($(this).attr('data-department')) || $(this)
                        .val() === "";
                });

                $('#position_id')
                    .html(filteredPositions)
                    .val("")
                    .trigger('change');
            } else {

                $('#position_id')
                    .html(allPositions)
                    .val("")
                    .trigger('change');
            }
        });


        // Attach event listeners to clickable elements
        function attachClickEvents() {
            $('.clickable-na').off('click').on('click', function() {
                var licenseId = $(this).data('license-id');
                var employeeId = $(this).data('employee-id');
                var fieldType = $(this).data('field');

                $('#licenseId').val(licenseId);
                $('#employeeId').val(employeeId);
                $('#fieldType').val(fieldType);
                $('#datePickerModal').modal('show');
            });
        }

        function enableHorizontalScrollOnDrag($wrapper) {
            let isDragging = false;
            let startX;
            let scrollLeft;

            $wrapper.on('mousedown', function(e) {
                isDragging = true;
                startX = e.pageX - $wrapper.offset().left;
                scrollLeft = $wrapper.scrollLeft();
                $wrapper.addClass('dragging');
            });

            $(document).on('mouseup', function() {
                isDragging = false;
                $wrapper.removeClass('dragging');
            });

            $(document).on('mousemove', function(e) {
                if (!isDragging) return;
                e.preventDefault();
                const x = e.pageX - $wrapper.offset().left;
                const walk = (x - startX) * 1.5;
                $wrapper.scrollLeft(scrollLeft - walk);
            });
        }

        // Function to initialize DataTable with proper column definitions

        function initExpirySummaryDataTable() {
            // if (expirySummaryDataTableInitialized) {
            //     return;
            // }

            // Define basic columns
            let columnDefs = [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'first_name',
                    name: 'first_name'
                },
                {
                    data: 'last_name',
                    name: 'last_name'
                },
                {
                    data: 'station',
                    name: 'station'
                },
                {
                    data: 'company',
                    name: 'company'
                },
                {
                    data: 'department',
                    name: 'department'
                },
                {
                    data: 'position',
                    name: 'position'
                },
                {
                    data: 'employee_id',
                    name: 'employee_id'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'company_doj',
                    name: 'company_doj'
                },
                {
                    data: 'min_hours',
                    name: 'min_hours'
                },
                {
                    data: 'max_hours',
                    name: 'max_hours'
                }
            ];

            // Add columns for each license approval
            @foreach ($license_approvals as $licenseApproval)
                columnDefs.push({
                    data: 'license_{{ $licenseApproval->id }}_doi',
                    name: 'license_{{ $licenseApproval->id }}_doi',
                    orderable: false,
                    searchable: false
                });
                columnDefs.push({
                    data: 'license_{{ $licenseApproval->id }}_dex',
                    name: 'license_{{ $licenseApproval->id }}_dex',
                    orderable: false,
                    searchable: false
                });
                columnDefs.push({
                    data: 'license_{{ $licenseApproval->id }}_status',
                    name: 'license_{{ $licenseApproval->id }}_status',
                    orderable: false,
                    searchable: false
                });
            @endforeach

            // Initialize DataTable with performance optimizations
            expirySummaryDataTable = $('#expirySummaryTable').DataTable({
                processing: true,
                serverSide: true, // Enable server-side processing
                searching: true,
                paging: true,
                dom: '<"top"lf>rt<"bottom"ip>',
                pageLength: 50,
                lengthMenu: [10, 25, 50, 100, 500],
                // deferRender: true,
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                scrollX: true,
                order: [
                    [1, 'asc']
                ],
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Expiry-Summary-Report",
                        filename: 'Expiry-Summary-Report_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Expiry-Summary-Report"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Expiry-Summary-Report",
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
                ajax: {
                    url: '{{ route('hr.staff.expiry.summary.data') }}',
                    type: 'POST',
                    data: function(d) {
                        d.exp_airport_id = $('#exp_airport_id').val() || '';
                        d.exp_department_id = $('#exp_department_id').val();
                        d.position_id = $('#position_id').val();
                        d._token = $('meta[name="csrf-token"]').attr('content');
                    },
                    dataFilter: function(response) {
                        var json = JSON.parse(response);
                        if (json.error) {
                            $('#flash-message-container').html(json.flasher);
                            // Return a properly formatted empty response
                            return JSON.stringify({
                                draw: json.draw,
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: [],
                                error: json.error
                            });
                        }
                        return response;
                    },
                    error: function(xhr) {
                        expirySummaryDataTable.clear().draw();
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.flasher) {
                                $('#flash-message-container').html(response.flasher);
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                        }
                    }
                },
                columns: columnDefs,
                drawCallback: function(settings) {
                    attachClickEvents();
                },
                initComplete: function() {
                    const $tableWrapper = $('#expirySummaryTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });

            // Export to CSV
            $('.exportCsvSummary').on('click', function() {
                expirySummaryDataTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcelSummary').on('click', function() {
                expirySummaryDataTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdfSummary').on('click', function() {
                expirySummaryDataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboardSummary').on('click', function() {
                expirySummaryDataTable.button('.buttons-copy').trigger();
            });
        }

        // Define the license click handler function





        // Initialize components when tab is activated
        // $(document).on('click', 'a[href="#Expiry-Summary-Report"]', function() {
        //     setTimeout(function() {
        //         initDatePicker();

        //         if (!expirySummaryDataTableInitialized) {
        //             initExpirySummaryDataTable();
        //         } else {
        //             // Adjust column widths if necessary
        //             expirySummaryDataTable.columns.adjust().draw();
        //         }
        //     }, 50);
        // });

        // Handle form submission to filter by airport
        $(document).on('submit', '#expirySummaryReportForm', function(e) {
            e.preventDefault();

            if ($.fn.DataTable.isDataTable('#expirySummaryTable')) {
                $('#expirySummaryTable').DataTable().destroy();
            }

            initExpirySummaryDataTable();
        });

        $(document).on('click', '#ExpSumReset', function() {
            $('#expirySummaryReportForm')[0].reset();
            $('#exp_airport_id').val('').trigger('change');
            $('#exp_department_id').val('').trigger('change');
            $('#position_id').val('').trigger('change');

            if ($.fn.DataTable.isDataTable('#expirySummaryTable')) {
                let table = $('#expirySummaryTable').DataTable();
                table.destroy();
                $('#expirySummaryTable tbody').empty();

            }

        });

        // Date save functionality
        $(document).on('click', '#saveDate', function() {
            var selectedDate = $('#selectedDate').val();
            var licenseId = $('#licenseId').val();
            var employeeId = $('#employeeId').val();
            var fieldType = $('#fieldType').val();

            if (selectedDate) {
                $.ajax({
                    url: '{{ url('/hr/update-license-date') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        license_id: licenseId,
                        employee_id: employeeId,
                        field: fieldType,
                        date: selectedDate
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        $('#datePickerModal').modal('hide');
                        console.log(response.flasher);
                        expirySummaryDataTable.ajax.reload(null,
                            false);

                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        toastr.error('Failed to update record. Please try again.');
                    }
                });
            } else {
                toastr.warning('Please select a date first.');
            }
        });
    </script>
@endpush
