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
<div class="card my-2">
    <form id="expirySummaryReportForm">
        <div class="card-body py-3 px-5">
            <div class="row">
                <div class="col-lg-2 col-sm-6">
                    <label class="w-95px ps-2 mb-0">Airport</label>
                    <select class="input rounded h-25px" name="exp_airport_id" id="exp_airport_id">
                        <option value="" disabled selected>Select Airport</option>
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
                    <select class="input rounded h-25px" id="exp_department_id" name="exp_department_id">
                        <option value="" selected disabled>Select Department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Position</label>
                    <select class="input rounded h-25px" id="position_id" name="position_id">
                        <option value="" selected disabled>Select Position</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" data-name=" {{ $position->name }}">
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end">
                <button type="submit"
                    class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Search
                    <i class="fa-search  fa-solid"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table mt-4 tableStandard" id="expirySummaryTable">
        <thead class="text-center h-25px">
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
<div class="modal fade" id="datePickerModal" tabindex="-1" aria-labelledby="datePickerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="datePickerModalLabel">Select Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="text" id="selectedDate" class="form-control" placeholder="Select Date"
                    autocomplete="off">
                <input type="hidden" id="licenseId">
                <input type="hidden" id="employeeId">
                <input type="hidden" id="fieldType">
            </div>
            <div class="modal-footer pt-2">
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
                <button type="button" class="submitButton submitButton-green w-100px" id="saveDate">Save
                    changes</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        let expirySummaryDataTable;
        let expirySummaryDataTableInitialized = false;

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
            if (!$.fn.select2.expirySummaryInitialized) {
                $('#exp_airport_id').select2({
                    minimumResultsForSearch: Infinity,
                    maximumSelectionLength: 2,
                    placeholder: 'Select Airport',
                    dropdownAutoWidth: true,
                    templateResult: formatOption,
                    templateSelection: formatSelection
                });
                $.fn.select2.expirySummaryInitialized = true;
            }

            $("#exp_department_id").select2({
                minimumResultsForSearch: Infinity,
                maximumSelectionLength: 2,
                placeholder: 'Select Department',
                dropdownAutoWidth: true,

            });
            $("#position_id").select2({
                minimumResultsForSearch: Infinity,
                maximumSelectionLength: 2,
                placeholder: 'Select Position',
                dropdownAutoWidth: true,

            });
        }
        initSelect2();
        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text;
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');

            return $(
                `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 4px;">
            <span>${iata}</span>
            <span>|</span>
            <span>${icao}</span>
        </div>`
            );
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text;
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');

            return `${iata} | ${icao}`;
        }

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


                ajax: {
                    url: '{{ route('hr.staff.expiry.summary.data') }}',
                    type: 'POST',
                    data: function(d) {
                        d.exp_airport_id = $('#exp_airport_id').val() || '';
                        d.department_id = $('#exp_department_id').val();
                        d.position_id = $('#position_id').val();
                        d._token = $('meta[name="csrf-token"]').attr('content');
                    },
                    error: function(xhr, error, thrown) {
                        console.log('DataTables error:', error);
                        console.log(xhr.responseText);
                    }
                },
                columns: columnDefs,
                drawCallback: function(settings) {
                    attachClickEvents();
                },
                initComplete: function() {
                    expirySummaryDataTableInitialized = true;
                    const $scrollBody = $('.dataTables_scrollBody');
                    enableHorizontalScrollOnDrag($scrollBody);
                }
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
                        $('#datePickerModal').modal('hide');
                        toastr.success('Record updated successfully!');
                        if (expirySummaryDataTableInitialized) {
                            expirySummaryDataTable.ajax.reload(null,
                                false); // Reload data without resetting pagination
                        }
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
