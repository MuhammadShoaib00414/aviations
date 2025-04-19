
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
        <tbody>
        @foreach ($hrm_employees as $employee)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}" target="_blank">
                        {{ $employee->first_name ?? 'N/A' }}
                    </a>
                </td>

                <td>
                    <a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}" target="_blank">
                        {{ $employee->last_name ?? 'N/A' }}
                    </a>
                </td>
                <td>{{ $employee->user && $employee->user->airport ? $employee->user->airport->icao_code : 'N/A' }}</td>
                <td>{{ $employee->company ?? '-' }}</td>
                <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                <td>{{ $employee->position ? $employee->position->name : '-' }}</td>
                <td>{{ $employee->employee_id }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->company_doj ? \Carbon\Carbon::parse($employee->company_doj)->format('d M Y') : '-' }}</td>
                <td>{{ $employee->min_hours }}</td>
                <td>{{ $employee->max_hours }}</td>
                @foreach ($license_approvals as $licenseApproval)
                    @php
                        $license = $employee->attachLicenses->firstWhere('license_id', $licenseApproval->id);
                        $dex = $license ? $license->dex : null;
                    @endphp
                        <!-- DOI Field -->
                    <td>
                        @if ($license && $license->doi)
                            <span class="clickable-na text-center" data-license-id="{{ $licenseApproval->id }}" data-employee-id="{{ $employee->id }}" data-field="doi">
                                    {{ \Carbon\Carbon::parse($license->doi)->format('d M Y') }}
                                </span>
                        @else
                            <span class="text-center">-</span>
                        @endif
                    </td>
                    <!-- DEX Field -->
                    <td>
                        @if ($license && $license->dex)
                            <span class="clickable-na text-center" data-license-id="{{ $licenseApproval->id }}" data-employee-id="{{ $employee->id }}" data-field="dex">
                                    {{ \Carbon\Carbon::parse($license->dex)->format('d M Y') }}
                                </span>
                        @else
                            <span class="text-center">Un Assign</span>
                        @endif
                    </td>
                    <!-- Status Field -->
                    <td>
                        @if (is_null($dex))
                            <span class="text-center">-</span>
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
            <div class="modal-footer pt-2">
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
                <button type="button" class="submitButton submitButton-green w-100px" id="saveDate">Save changes</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')

    <script>

$(document).ready(function() {
                $('#exp_airport_id').select2({
                    minimumResultsForSearch: Infinity, // Hides the search box
                    maximumSelectionLength: 2,
                    placeholder: 'Select Airport',

                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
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
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');


                    return `${iata} | ${icao}`;
                }

            });

        $(document).ready(function() {
            $('#expirySummaryTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                // fixedHeader: true,
                // scrollX: true,
                // fixedColumns: {
                //     leftColumns: 3
                // }
                initComplete: function() {
                    const $tableWrapper = $('#expirySummaryTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
            });
        });

        $('#expirySummaryReportForm').submit(function (e) {
            e.preventDefault();
            var airportId = $('#exp_airport_id').val();

            $.ajax({
                url: '{{ url("/staff-reports") }}', // Server-side route
                type: 'GET',
                data: { exp_airport_id: airportId },
                success: function(response) {
                    // Clear existing table rows
                    $('#expirySummaryTable tbody').empty();

                    // Loop through the employees and append rows
                    $.each(response.hrm_employees, function(index, employee) {
                        var row = '<tr>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + employee.first_name + '</td>' +
                            '<td>' + employee.last_name + '</td>' +
                            '<td>' + (employee.user && employee.user.airport ? employee.user.airport.icao_code : 'N/A') + '</td>' +
                            '<td>' + (employee.company || '-') + '</td>' +
                            '<td>' + (employee.department ? employee.department.name : '-') + '</td>' +
                            '<td>' + (employee.position ? employee.position.name : '-') + '</td>' +
                            '<td>' + employee.employee_id + '</td>' +
                            '<td>' + employee.email + '</td>' +
                            '<td>' + (employee.company_doj ? moment(employee.company_doj).format('D MMM YYYY') : '-') + '</td>' +
                            '<td>' + employee.min_hours + '</td>' +
                            '<td>' + employee.max_hours + '</td>';

                        // Loop through license approvals
                        $.each(response.license_approvals, function(index, licenseApproval) {
                            var license = employee.attach_licenses ? employee.attach_licenses.find(lic => lic.license_id === licenseApproval.id) : null;
                            var dex = license ? license.dex : null;

                            // DOI Field
                            row += '<td>' + (license && license.doi ? moment(license.doi).format('D MMM YYYY') : '-') + '</td>';

                            // DEX Field
                            row += '<td>';
                            if (license && dex) {
                                row += '<span class="clickable-na text-center" data-license-id="' + licenseApproval.id + '" data-employee-id="' + employee.id + '" data-field="dex">';
                                row += moment(dex).format('D MMM YYYY') + '</span>';
                            } else {
                                row += '<span class="text-center">Un Assign</span>';
                            }
                            row += '</td>';

                            // Status Field
                            row += '<td>';
                            if (!dex) {
                                row += '<span class="text-center">-</span>';
                            } else if (moment(dex).isBefore(moment())) {
                                row += '<div class="bg-danger text-light text-center rounded w-75px fs-8 me-2">Expired</div>';
                            } else {
                                row += '<div class="greenBtn text-light text-center rounded w-75px fs-8 me-2">Valid</div>';
                            }
                            row += '</td>';
                        });

                        row += '</tr>';
                        $('#expirySummaryTable tbody').append(row);
                    });
                },
                error: function(xhr) {
                    alert('Something went wrong! Please try again.');
                }
            });
        });




        $(document).ready(function() {
            // Initialize date picker (using jQuery UI or Bootstrap Date Picker)
            // $('#selectedDate').datepicker({
            //     format: 'yyyy-mm-dd',
            //     autoclose: true,
            // });

            // $('#exp_airport_id').select2({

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
