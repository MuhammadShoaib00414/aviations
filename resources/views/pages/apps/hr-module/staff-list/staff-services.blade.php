<x-default-layout>
<div id="flash-message-container"></div>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>
    @php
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
        table {
            transition: opacity 0.5s ease;
        }

        #table1,
        #table2 {
            opacity: 1;
        }

        #table1.hidden,
        #table2.hidden {
            opacity: 0;
        }
    </style>
    @section('title')
    Edit Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#"> Staff Service</a></li>
            </ul>
        </div>
    </div>



    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php
    ?>
    <div class="card row">
        <div class="col-xl-12">
            {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
            @csrf

            @if(\Auth::user()->type === 'user')
                @include('pages.apps.hr-module.staff-list.user-profile.employee-header')
            @elseif(\Auth::user()->type === 'roaster')
                @include('pages.apps.hr-module.staff-list.roaster-profile.employee-header')
            @else
                @include('pages.apps.hr-module.staff-list.profile.employee-header')
            @endif
            {{ Form::close() }}

            <div class="d-flex justify-content-start w-100">
                <button  type="button" id="toggleButton" class="blueBtn p-2" onclick="toggleTables()">Edit <i class="fa-edit fa-solid"></i> </button>
            </div>
            @php
                // Get services grouped by staff_id and count services per user
                $airlineIds = DB::table('staff_airline_slas')
                    ->where('staff_id', $employee->user_id)
                    ->select('airline_id')
                    ->pluck('airline_id');

                $filteredServiceIds = DB::table('airline_sla')
                    ->whereIn('airline_id', $airlineIds)
                    ->select('service_id')
                    ->pluck('service_id')
                    ->unique()
                    ->toArray();

                $staffapproservices = DB::table('services')
                    ->whereIn('id', $filteredServiceIds)
                    ->select('id', 'abbr')
                    ->get();
            @endphp
            <div class="table-responsive">

                <table class="table tableStandard" id="pc-dt-simple2"  style="display: none;">
                    <thead class="text-center">
                        <tr>
                            <th class="px-4 py-1">No</th>
                            <th class="px-4 py-1">Name</th>
                            <th class="px-4 py-1 text-nowrap">Select All</th>

                            @foreach($staffapproservices as $staffapproservice)
                                <th scope="col" class="text-nowrap px-3">{{ $staffapproservice->abbr }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>

                        @php $i = 1; @endphp
                        @forelse($airlineData as $row)
                                                <tr>
                                                    <td class="text-center text-nowrap">{{ $i++ }}</td>
                                                    <td class="text-start text-nowrap text-center d-none">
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
                                                    <td class="text-start text-nowrap text-center">{{ $row->icao }} | {{ $row->iata }} | {{ $row->name }}
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox"
                                                            class="form-check-input row-checkbox h-15px w-15px rounded-0 my-1"
                                                            @if(\Auth::user()->type === 'user' || \Auth::user()->type === 'roaster') disabled @endif
                                                            id="select-all-checkbox" style="border-radius: 3px !important;">
                                                    </td>
                                                    <!-- airline_sla -->
                                                    @foreach ($staffapproservices as $service)
                                                                            @php
                                                                                $isCheckeddisbled = $row->airlineSlas->contains('service_id', $service->id) ? 'true' : '';
                                                                             @endphp
                                                                            <td class="text-center">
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
                                                                                    @if(\Auth::user()->type == 'user' || \Auth::user()->type == 'roaster')
                                                                                        <input
                                                                                            class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox {{ $isCheckedDisable ? '' : 'hidden' }}"
                                                                                            value="" @if(\Auth::user()->type == 'user' || \Auth::user()->type == 'roaster')
                                                                                            disabled @endif @if($isCheckeddisbled != 'true') disabled @endif
                                                                                            data-airline-id="{{ $row->id }}" data-service-id="{{ $service->id }}"
                                                                                            data-airport-id="{{ $userDetail->user->airport_id }}"
                                                                                            data-user-id="{{ $userDetail->user->id }}" type="checkbox" {{ $isChecked }}
                                                                                            style="border-radius: 3px !important;">
                                                                                    @else
                                                                                        <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                                                                            value="" @if($isCheckeddisbled != 'true') disabled @endif
                                                                                            data-airline-id="{{ $row->id }}" data-service-id="{{ $service->id }}"
                                                                                            data-airport-id="{{ $userDetail->user->airport_id }}"
                                                                                            data-user-id="{{ $userDetail->user->id }}" type="checkbox" {{ $isChecked }}
                                                                                            style="border-radius: 3px !important;">
                                                                                    @endif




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

            <div class="table-responsive">

                <table class="table tableStandard" id="pc-dt-simple1">
                    <thead class="text-center">
                        <tr>
                            <th class="px-4 py-1">No</th>
                            <th class="px-4 py-1">Name</th>
                            <!-- <th class="px-4 py-1 text-nowrap">Select All</th> -->

                            @if($staffapproservices->isNotEmpty())
                                                    @foreach($staffapproservices as $staffapproservice)
                                                                            @php
                                                                                $serviceMarked = $userDetail->user->staffAirlineServices
                                                                                    ->where('service_id', $staffapproservice->id)
                                                                                    //->where('airline_id', $row->id)
                                                                                    ->isNotEmpty();
                                                                            @endphp
                                                                            @if($serviceMarked)

                                                                                <th scope="col" class="text-nowrap px-3">{{ $staffapproservice->abbr }}</th>
                                                                            @endif
                                                    @endforeach
                            @endif
                        </tr>
                    </thead>
                    <tbody>

                        @php $i = 1; @endphp
                        @forelse($airlineData as $row)
                        <tr>
                            <td class="text-center text-nowrap">{{ $i++ }}</td>
                            <td class="text-start text-nowrap text-center d-none">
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
                            <td class="text-start text-nowrap text-center">{{ $row->icao }} | {{ $row->iata }} | {{ $row->name }}
                            </td>
                            <!-- <td class="text-center"> -->
                                <!-- <input type="checkbox" class="form-check-input row-checkbox h-15px w-15px rounded-0 my-1" 
                                                        @if(\Auth::user()->type === 'user' || \Auth::user()->type === 'roaster') disabled @endif 
                                                        id="select-all-checkbox" style="border-radius: 3px !important;"> -->
                            <!-- </td> -->
                            @if($staffapproservices->isNotEmpty())
                            <!-- airline_sla -->
                            @foreach ($staffapproservices as $service)
                            @php
                                $isChecked = '';
                                $serviceMarked = $userDetail->user->staffAirlineServices
                                    ->where('service_id', $service->id)
                                    ->where('airline_id', $row->id)
                                    ->isNotEmpty();
                                $isChecked = $serviceMarked ? 'checked' : '';
                            @endphp
                            @if($isChecked)


                                <td class="text-center">
                                    <div class="checkbox-container">
                                        <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                            value="" @if(!$isChecked) disabled @endif data-airline-id="{{ $row->id }}"
                                                            data-service-id="{{ $service->id }}"
                                                            data-airport-id="{{ $userDetail->user->airport_id }}"
                                                            data-user-id="{{ $userDetail->user->id }}" type="checkbox" {{ $isChecked }}
                                                            style="border-radius: 3px !important;">
                                                    </div>
                                                </td>
                                            @endif
                                @endforeach
                            @endif
                        </tr>
                        @empty
                        <!-- Handle case when no data is available -->
                        @endforelse
                    </tbody>
                </table>

            </div>
            @if(\Auth::user()->type === 'admin')
                <div class="d-flex justify-content-end w-100">
                    <button type="button" id="submitSelection" 
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center d-none">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            @endif
        </div>
    </div>

</x-default-layout>
<script type="text/javascript">
    $(document).ready(function () {
        const options = {
            processing: true,
            // serverSide: true,
            searching: false,
            paging: false,
            lengthChange: false,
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
            success: function (data) {
                $('.designation_id').empty();
                var emp_selct = `<select class="form-control designation_id" name="designation_id"
                                                 placeholder="Select Designation" required>
                                            </select>`;
                $('.designation_div').html(emp_selct);
                $('.designation_id').append('<option value="">{{ __('Select Designation') }}</option>');
                $.each(data, function (key, value) {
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
            success: function (data) {
                $('#department_id').empty();
                var emp_selct = `<select class="form-control select department_id" name="department_id"
                                            id="department_id" placeholder="Select Department" required>
                                        </select>`;
                $('.department_div').html(emp_selct);
                $('.department_id').append('<option value="">{{ __('Select Department') }}</option>');
                $.each(data, function (key, value) {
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

    $(document).ready(function () {
        var d_id = $('#department_id').val();
        var designation_id = '{{ $employee->designation_id }}';
        getDesignation(d_id);
    });

    $(document).on('change', 'select[name=department_id]', function () {
        var department_id = $(this).val();
        getDesignation(department_id);
    });

    $(document).ready(function () {
        var b_id = $('#branch_id').val();
        var department_id = '{{ $employee->department_id }}';
        getdepartment(b_id);
    });

    $(document).on('change', 'select[name=branch_id]', function () {
        var branch_id = $(this).val();
        getdepartment(branch_id);
    });

    $(document).ready(function () {
        // Handle "Select All" checkbox for bulk updates
        $('.row-checkbox').change(function () {
            var isChecked = $(this).prop('checked');
            var rowCheckboxes = $(this).closest('tr').find('.single-checkbox');

            // Check all checkboxes in the same row
            rowCheckboxes.prop('checked', isChecked);
        });

        // Handle Submit Button Click
        $('#submitSelection').click(function () {
            var requests = [];

            $('.single-checkbox').each(function () {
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
                success: function (response) {
                    // toastr.success(response.success);
                    $.get('/get-flash-message', function (flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });
                },
                error: function (xhr) {
                        console.error("An error occurred: ", xhr);
                        alert('An error occurred while authorizing access.');
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('An unexpected error occurred.');
                        }
                    }
            });
        });

        // Function to update "Select All" checkbox based on row checkboxes
        function updateSelectAllCheckbox(row) {
            var allCheckboxes = row.find('.single-checkbox');
            var allChecked = true;

            allCheckboxes.each(function () {
                if (!$(this).prop('checked')) {
                    allChecked = false;
                    return false;
                }
            });

            row.find('.row-checkbox').prop('checked', allChecked);
        }

        $('tbody tr').each(function () {
            updateSelectAllCheckbox($(this));
        });
    });
    function toggleTables() {
        var table1 = document.getElementById("pc-dt-simple1");
        var table2 = document.getElementById("pc-dt-simple2");
        var submitSelection = document.getElementById("submitSelection");

        // Toggle visibility
        if (table1.style.display === "none") {
            table1.style.display = "table";  // Show table1
            table2.style.display = "none";   // Hide table2
            submitSelection.style.display = "none";
            $('#submitSelection').addClass('d-none');
        } else {
            table1.style.display = "none";   // Hide table1
            table2.style.display = "table";  // Show table2
            submitSelection.style.display = "block";

            $('#submitSelection').removeClass('d-none');
        }
    }
</script>