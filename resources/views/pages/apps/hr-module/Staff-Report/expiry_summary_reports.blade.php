<form id="expirySummaryReportForm">
    <div class="row mt-4">
        <div class="col-lg-2 col-sm-6 mt-4 d-flex">
            <label class="w-95px ps-1 pe-2">Airport</label>
            <select class="input w-115px rounded h-25px" name="exp_airport_id" id="exp_airport_id">
                <option value="" disabled selected>Select Airport</option>
                @foreach($airports as $airport)
                <option value="{{ $airport->id }}" data-icao="{{ $airport->icao_code }}"
                    data-iata="{{ $airport->iata_code }}">
                    {{ $airport->iata_code }} | {{ $airport->icao_code }} 
                </option>
                @endforeach
                
            </select>
        </div>

        <div class="col-lg-1 col-sm-6 mt-2 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table mt-4 tableStandard" id="expirySummaryTable">
        <thead class="text-center h-25px">
        <tr>
            <th class="px-5 align-middle text-center w-1" rowspan="2">No.</th>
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
                <input type="text" id="selectedDate" class="form-control" placeholder="Select Date" autocomplete="off">
                <input type="hidden" id="licenseId">
                <input type="hidden" id="employeeId">
                <input type="hidden" id="fieldType">
            </div>
            <div class="modal-footer pt-2">
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
                <button type="button" class="submitButton submitButton-green w-100px" id="saveDate">Save changes</button>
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
}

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

// Function to initialize DataTable with proper column definitions
function initExpirySummaryDataTable() {
    if (expirySummaryDataTableInitialized) {
        return;
    }

    // Define basic columns
    let columnDefs = [
        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        {data: 'station', name: 'station'},
        {data: 'company', name: 'company'},
        {data: 'department', name: 'department'},
        {data: 'position', name: 'position'},
        {data: 'employee_id', name: 'employee_id'},
        {data: 'email', name: 'email'},
        {data: 'company_doj', name: 'company_doj'},
        {data: 'min_hours', name: 'min_hours'},
        {data: 'max_hours', name: 'max_hours'}
    ];
    
    // Add columns for each license approval
    @foreach ($license_approvals as $licenseApproval)
        columnDefs.push({data: 'license_{{ $licenseApproval->id }}_doi', name: 'license_{{ $licenseApproval->id }}_doi', orderable: false, searchable: false});
        columnDefs.push({data: 'license_{{ $licenseApproval->id }}_dex', name: 'license_{{ $licenseApproval->id }}_dex', orderable: false, searchable: false});
        columnDefs.push({data: 'license_{{ $licenseApproval->id }}_status', name: 'license_{{ $licenseApproval->id }}_status', orderable: false, searchable: false});
    @endforeach
    
    // Initialize DataTable with performance optimizations
    expirySummaryDataTable = $('#expirySummaryTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        paging: true,
        pageLength: 500,
        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
        deferRender: true,
        ordering: true,
        order: [[0, 'asc']],
        stateSave: true,
        
        ajax: {
            url: '{{ route("hr.staff.expiry.summary.data") }}',
            data: function(d) {
                d.exp_airport_id = $('#exp_airport_id').val() || '';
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
        }
    });
}

// Initialize components when tab is activated
$(document).on('click', 'a[href="#Expiry-Summary-Report"]', function() {
    setTimeout(function() {
        initSelect2();
        initDatePicker();
        
        if (!expirySummaryDataTableInitialized) {
            initExpirySummaryDataTable();
        } else {
            // Adjust column widths if necessary
            expirySummaryDataTable.columns.adjust().draw();
        }
    }, 50);
});

// Handle form submission to filter by airport
$(document).on('submit', '#expirySummaryReportForm', function(e) {
    e.preventDefault();
    if (expirySummaryDataTableInitialized) {
        expirySummaryDataTable.ajax.reload();
    } else {
        initExpirySummaryDataTable();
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
            url: '{{ url("/hr/update-license-date") }}',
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
                    expirySummaryDataTable.ajax.reload(null, false); // Reload data without resetting pagination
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