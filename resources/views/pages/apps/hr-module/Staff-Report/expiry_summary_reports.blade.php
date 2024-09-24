<div class="row mt-4">
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-60px">Airport</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">Select Airport</option>
            <option value="airline1">Airport 1</option>
            <option value="airline2">Airport 2</option>
            <option value="airline3">Airport 3</option>
        </select>
    </div>
    <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-100px mt-4 fs-5">Report Type</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">Select Sector</option>
            <option value="airline1">Sector 1</option>
            <option value="airline2">Sector 2</option>
            <option value="airline3">Sector 3</option>
        </select>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
        <button type="submit" class="submitButton">
            Submit
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table mt-4 tableStandard" id="expirySummaryTable">
        <thead class="text-center">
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
                <th class="px-5 align-middle" colspan="3" nowrap="nowrap">
                    {{ $licenseApproval->name }}
                </th>
            @endforeach

        </tr>
        <tr>
            @foreach ($license_approvals as $licenseApproval)
                <th nowrap="nowrap">DOI</th>
                <th nowrap="nowrap">DEX</th>
                <th nowrap="nowrap">Status</th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        @foreach ($hrm_employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->first_name }}</td>
                <td>{{ $employee->last_name }}</td>
                <td>
                    {{ $employee->user && $employee->user->airport ? $employee->user->airport->icao_code : 'N/A' }}
                </td>

                <td>{{ $employee->company }}</td>
                <td>{{ $employee->department ? $employee->department->name : 'No Department' }}</td>
                <td>{{ $employee->position ? $employee->position->name : 'No Position' }}</td>
                <td>{{ $employee->staff_no }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->company_doj ? \Carbon\Carbon::parse($employee->company_doj)->format('d M Y') : 'N/A' }}</td>
                <td>{{ $employee->min_hours }}</td>
                <td>{{ $employee->max_hours }}</td>
                @foreach ($license_approvals as $licenseApproval)
                    @php
                        // Find the attached license for this employee and license approval
                        $license = $employee->attachLicenses->firstWhere('license_id', $licenseApproval->id);
                        $dex = $license ? $license->dex : null;
                        $currentDate = \Carbon\Carbon::now();
                    @endphp

                        <!-- DOI Field (Make it clickable to open the modal) -->
                    <!-- DOI Field (Only clickable if DOI exists) -->
                    <td>
                        @if (!$license || !$license->doi)
                            <span class="text-center"></span>
                        @else
                            <span class="clickable-na text-center" data-license-id="{{ $licenseApproval->id }}" data-employee-id="{{ $employee->id }}" data-field="doi">
                        {{ \Carbon\Carbon::parse($license->doi)->format('d M Y') }}
                    </span>
                        @endif
                    </td>

                    <!-- DEX Field (Only clickable if DEX exists) -->
                    <td>
                        @if (!$license || !$license->dex)
                            <span class="text-center">Un Assign</span>
                        @else
                            <span class="clickable-na text-center" data-license-id="{{ $licenseApproval->id }}" data-employee-id="{{ $employee->id }}" data-field="dex">
                        {{ \Carbon\Carbon::parse($license->dex)->format('d M Y') }}
                    </span>
                        @endif
                    </td>

                    <!-- Status Field (No changes needed for status field) -->
                    <td>
                        @if (is_null($dex))
                        @elseif (\Carbon\Carbon::parse($dex)->lt(\Carbon\Carbon::now()))
                            <div class="bg-danger text-light text-center rounded w-75px fs-8 me-2">Expired</div>
                        @else
                            <div class="greenBtn text-light text-center rounded w-75px fs-8 me-2">Valid</div>
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
        </tbody>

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
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveDate">Save changes</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')

    <script>
        $(document).ready(function() {
            $('#expirySummaryTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                // fixedHeader: true,
                // scrollX: true,
                // fixedColumns: {
                //     leftColumns: 2
                // }
            });
        });
        $(document).ready(function() {
            // Initialize date picker (using jQuery UI or Bootstrap Date Picker)
            // $('#selectedDate').datepicker({
            //     format: 'yyyy-mm-dd',
            //     autoclose: true,
            // });
            $('#selectedDate').datetimepicker({
                format: 'Y-m-d', // Only display Year-Month-Day
                timepicker: false, // Disable time selection
                todayButton: true, // Show a "Today" button if you want
            });


            // Handle click on N/A to open modal
            $('.clickable-na').on('click', function() {
                var licenseId = $(this).data('license-id');
                var employeeId = $(this).data('employee-id');
                var fieldType = $(this).data('field');

                // Set values in the modal
                $('#licenseId').val(licenseId);
                $('#employeeId').val(employeeId);
                $('#fieldType').val(fieldType);

                // Show the modal
                $('#datePickerModal').modal('show');
            });


            $('#saveDate').on('click', function() {
            var selectedDate = $('#selectedDate').val();
            var licenseId = $('#licenseId').val();
            var employeeId = $('#employeeId').val();
            var fieldType = $('#fieldType').val(); 
            var status = $('#statusField').val();

            if (selectedDate) {
                $.ajax({
                    url: '{{ url("/hr/update-license-date") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        license_id: licenseId,
                        employee_id: employeeId,
                        field: fieldType,
                        date: selectedDate,
                        status: status
                    },
                    success: function(response) {
                        console.log('Success:', response);

                       
                        $('#datePickerModal').modal('hide');

                        
                        toastr.success('Record updated successfully!');

                        
                        var targetSpan = $('.clickable-na[data-license-id="' + licenseId + '"][data-employee-id="' + employeeId + '"][data-field="' + fieldType + '"]');
                        targetSpan.text(selectedDate); 

                       
                        if (fieldType === 'dex') {
                            var dexDate = new Date(selectedDate); 
                            var currentDate = new Date(); 

                            var statusDiv = $('td').find('.clickable-na[data-license-id="' + licenseId + '"][data-employee-id="' + employeeId + '"][data-field="dex"]').closest('td').next('td'); // Get the status cell

                         
                            if (dexDate < currentDate) {
                                statusDiv.html('<div class="bg-danger text-light text-center rounded w-75px fs-8 me-2">Expired</div>');
                            } else {
                                statusDiv.html('<div class="greenBtn text-light text-center rounded w-75px fs-8 me-2">Valid</div>');
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error); 
                        console.log(xhr.responseText); 
                    }
                });
            }
        });
        });
    </script>
@endpush
