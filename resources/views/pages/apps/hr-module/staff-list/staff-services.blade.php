<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    <style>

    </style>
    @section('title')
        Edit Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>



    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php

    // use Illuminate\Support\Facades\DB;
    // $profile = asset(Storage::url('uploads/avatar/'));
    // $airport = \App\Models\Airport::where('id', $userDetail->user->airport_id)->first();
    // if(!empty($userDetail->report_id))
    // {
    //     $report_user = \App\Models\HRM\Employee::where('id', $userDetail->report_id)->first();

    //     $reported_to_airport = DB::table('airport_employee')
    //         ->where('employee_id', $report_user->id)
    //         ->get(); //\App\Models\Airport::where('id', $report_user->airport_id)->first();
    //     $reported_airport = \Illuminate\Support\Facades\DB::table('airports')->whereIn('id', $reported_to_airport->pluck('airport_id'))->get();

    // }
    ?>
    <div class="row">
        <div class="col-xl-12">
            {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
            @csrf
            @include('pages.apps.hr-module.staff-list.profile.employee-header')
            <div class="card">
                <div class="">
                    <div class="row">
                        <div class="col-12">
                            <div class="card-header card-body table-border-style">
                                <div class="table-responsive table-container">
                                    <div class="modal-footer pr-0 sticky-footer">
                                        <button type="button" class="blueBtn submitButton submitButton-green w-175px" id="submitSelection">Submit Selection</button>
                                    </div>
                                    <table class="table tableStandard" id="pc-dt-simple1">
                                        <thead class="text-center">
                                            <tr class="sticky">
                                                <th class="px-4 py-1">No</th>
                                                <th class="px-4 py-1">Name</th>
                                                <th class="px-4 py-1 text-nowrap">Select All</th>
                                                @foreach ($services as $service)
                                                    <th class="text-danger px-4 py-1 text-nowrap">{{ $service->abbr }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i = 1; @endphp
                                            @forelse($airlineData as $row)
                                                <tr>
                                                    <td class="text-center text-nowrap">{{ $i++ }}</td>
                                                    <td class="text-start text-nowrap d-none">
                                                        <?php
                                                        $image_path = $row->picture ? asset('storage/airline_img/' . $row->picture) : asset('storage/airline_img/no_logo.png');
                                                        ?>
                                                        <div class="btn-group btn-group-sm my-2" role="group">
                                                            <a href="">
                                                                <img src="{{ $image_path }}" alt="{{ $row->name }}"
                                                                    style="max-width: 80px; max-height: 35px;" />
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td class="text-start text-nowrap">{{ $row->icao }} | {{ $row->iata }} | {{ $row->name }}</td>
                                                    <td>
                                                        <input type="checkbox" class="form-check-input row-checkbox" id="select-all-checkbox">
                                                    </td>
                                                    @foreach ($services as $service)
                                                        <td>
                                                            @php
                                                                $isChecked = '';
                                                                $isCheckedDisable = '';
                                                                $serviceAssigned = $row->airlineSlas->contains('service_id', $service->id);
                                                                $serviceMarked = $userDetail->user->staffAirlineServices
                                                                    ->where('service_id', $service->id)
                                                                    ->where('airline_id', $row->id)
                                                                    ->isNotEmpty();
                                                                $isCheckedDisable = $serviceAssigned ? true : false;
                                                                $isChecked = $serviceMarked ? 'checked' : '';
                                                            @endphp
                                                            <div class="checkbox-container">
                                                                <input class="form-check-input single-checkbox {{ $isCheckedDisable ? '' : 'hidden' }}"
                                                                    value=""
                                                                    data-airline-id="{{ $row->id }}"
                                                                    data-service-id="{{ $service->id }}"
                                                                    data-airport-id="{{ $userDetail->user->airport_id }}"
                                                                    data-user-id="{{ $userDetail->user->id }}"
                                                                    type="checkbox" {{ $isChecked }}>
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <!-- Handle case when no data is available -->
                                            @endforelse
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-default-layout>
<script type="text/javascript">
    $(document).ready(function() {
        const options = {
            pagination: true,
            fixedHeader: true,
            perPage: 100,
            perPageSelect: [100, 50, 25, 10]
        };

        const dataTable = new simpleDatatables.DataTable("#pc-dt-simple1", options);
    });

    function getDesignation(did) {

        $.ajax({
            url: '{{ route('hr.employee.json') }}',
            type: 'POST',
            data: {
                "department_id": did,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                $('.designation_id').empty();
                // var emp_selct = ` <select class="form-control  designation_id" name="designation_id" id="choices-multiple"
                //                         placeholder="Select Designation" >
                //                         </select>`;
                var emp_selct = `<select class="form-control designation_id" name="designation_id"
                                                 placeholder="Select Designation" required>
                                            </select>`;
                $('.designation_div').html(emp_selct);
                $('.designation_id').append('<option value="">{{ __('Select Designation') }}</option>');
                $.each(data, function(key, value) {
                    var select = '';
                    if (key == '{{ $employee->designation_id }}') {
                        select = 'selected';
                    }

                    $('.designation_id').append('<option value="' + key + '"  ' + select + '>' +
                        value + '</option>');
                });
                new Choices('#choices-multiple', {
                    removeItemButton: true,
                });
            }
        });
    }

    function getdepartment(bid) {

        $.ajax({
            url: '{{ route('hr.employee.getdepartment') }}',
            type: 'POST',
            data: {
                "branch_id": bid,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                $('#department_id').empty();
                // var emp_selct = ` <select class="form-control department_id" name="department_id" id="choices-multiple"
                //                         placeholder="Select Department" >
                //                         </select>`;
                var emp_selct = `<select class="form-control select department_id" name="department_id"
                                            id="department_id" placeholder="Select Department" required>
                                        </select>`;
                $('.department_div').html(emp_selct);
                $('.department_id').append('<option value="">{{ __('Select Department') }}</option>');
                $.each(data, function(key, value) {
                    var select = '';
                    if (key == '{{ $employee->department_id }}') {
                        select = 'selected';
                    }

                    $('.department_id').append('<option value="' + key + '"  ' + select + '>' +
                        value + '</option>');
                });
                new Choices('#choices-multiple', {
                    removeItemButton: true,
                });
            }
        });
    }

    $(document).ready(function() {
        var d_id = $('#department_id').val();
        var designation_id = '{{ $employee->designation_id }}';
        getDesignation(d_id);
    });

    $(document).on('change', 'select[name=department_id]', function() {
        var department_id = $(this).val();
        getDesignation(department_id);
    });

    $(document).ready(function() {
        var b_id = $('#branch_id').val();
        var department_id = '{{ $employee->department_id }}';
        getdepartment(b_id);
    });

    $(document).on('change', 'select[name=branch_id]', function() {
        var branch_id = $(this).val();
        getdepartment(branch_id);
    });

    $(document).ready(function() {
    // Handle "Select All" checkbox for bulk updates
    $('.row-checkbox').change(function() {
        var isChecked = $(this).prop('checked');
        var rowCheckboxes = $(this).closest('tr').find('.single-checkbox');

        // Check all checkboxes in the same row
        rowCheckboxes.prop('checked', isChecked);
    });

    // Handle Submit Button Click
    $('#submitSelection').click(function() {
        var requests = [];

        $('.single-checkbox').each(function() {
            if ($(this).prop('checked') || !$(this).prop('checked')) {
                var temp = {}; // Use an object instead of an array
                temp['isChecked'] = $(this).prop('checked');
                temp['airlineId'] = $(this).data('airline-id');
                temp['serviceId'] = $(this).data('service-id');
                temp['userId'] = $(this).data('user-id');

                requests.push(temp);
            }
        });

        $.ajax({
            type: 'POST',
            url: '/hr/store-staff-all-services',
            contentType: 'application/json',
            data: JSON.stringify({
                allCheckboxes: requests,
                _token: '{{ csrf_token() }}'
            }),
            success: function(response) {
                toastr.success(response.success);
            },
            error: function(xhr, status, error) {
                var errorMessage = 'Error updating service.';
                try {
                    var errors = JSON.parse(xhr.responseText).errors;
                    if (errors) {
                        errorMessage = errors.join(', ');
                    }
                } catch (e) {}
                toastr.error(errorMessage);
                console.error('Error:', errorMessage);
            }
        });
    });

    // Function to update "Select All" checkbox based on row checkboxes
    function updateSelectAllCheckbox(row) {
        var allCheckboxes = row.find('.single-checkbox');
        var allChecked = true;

        allCheckboxes.each(function() {
            if (!$(this).prop('checked')) {
                allChecked = false;
                return false;
            }
        });

        row.find('.row-checkbox').prop('checked', allChecked);
    }

    $('tbody tr').each(function() {
        updateSelectAllCheckbox($(this));
    });
});

</script>
<style>
    .dataTable-sorter::before,
    .dataTable-sorter::after {
        content: "";
        height: 0;
        width: 0;
        position: absolute;
        right: -14px !important;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        opacity: 0.2;
    }

    #pc-dt-simple1 thead th {
        position: sticky;
        top: 0;
        background-color: white;
        /* Optional: Adjust background color as needed */
        z-index: 100;
        /* Optional: Ensure header stays above other content */
    }

    .table-container {
        max-height: 600px;
        /* Adjust the height as needed */
        overflow-y: auto;
        position: relative;
    }

    thead th {
        position: sticky;
        top: 0;
        background-color: white;
        /* Ensure header background color */
        z-index: 1;
        /* Ensure it is above the table rows */
    }
    .form-check-input {
    position: absolute;
    margin-top: 0rem !important;
    margin-left: -1rem !important;
}

.form-check-input {
    --bs-form-check-bg: transparent;
    width: 1.5rem !important;
    height: 1.5rem !important;
    margin-top: -0.125rem;
    vertical-align: top;
    background-color: var(--bs-form-check-bg);
    background-image: var(--bs-form-check-bg-image);
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
    border: 1px solid var(--bs-gray-300);
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    }
</style>
