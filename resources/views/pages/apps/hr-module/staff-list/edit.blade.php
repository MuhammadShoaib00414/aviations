<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap CSS -->
    {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}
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
 .cursor-pointer {
        cursor: pointer;
    }
    .invalid {
        border-color: #bf0707!important;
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
                <li><a href="#">Edit Staff</a></li>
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
            <div class="col-xl-12 mt-4">
                {{-- {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
                @csrf --}}
                @include('pages.apps.hr-module.staff-list.profile.employee-header')
                <div class="card">
                    <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist" id="useradd-sidenav">
                        <li class="nav-item-inner" role="presentation">
                            <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#useradd-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active">
                                {{ __('Profile') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab"
                                tabindex="-1"class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#details">
                                {{ __('Details') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#not_available_for_work">
                                {{ __('Not Available') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#my_leave_information">
                                {{ __('My Leave Information') }}
                                <span class="underline"></span>
                            </a>
                        </li>

                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"href="#request_leave">
                                {{ __('Request Leave') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#leave_entitlement">
                                {{ __('Leave Entitlement') }}
                                <span class="underline"></span>
                            </a>
                        </li>

                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                               class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                               href="#employee_leave_request">
                                {{ __('Employee Leave Request') }}
                                <span class="underline"></span>
                            </a>
                        </li>
{{--                        <li class="nav-item-inner ms-2" role="presentation">--}}
{{--                            <a target="_blank"--}}
{{--                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"--}}
{{--                                href="/hr/leave-management-request">--}}
{{--                                {{ __('Employee Leave Request') }}--}}
{{--                                <span class="underline"></span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#attendance">
                                {{ __('Attendance') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#skills">
                                {{ __('Skills') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                                href="#assets">
                                {{ __('Assets') }}
                                <span class="underline"></span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content mb-1">
                        <div class="tab-pane fade show active" id="useradd-1">
                            @include('pages.apps.hr-module.staff-list.profile.user-info')
                        </div>
                        <div class="tab-pane fade" id="details">
                            @include('pages.apps.hr-module.staff-list.profile.details')
                        </div>
                        <div class="tab-pane fade" id="not_available_for_work">
                            @include('pages.apps.hr-module.staff-list.profile.not_work_days', [
                                'employeenotavailability' => $employeenotavailability,
                            ])
                        </div>
                        <div class="tab-pane fade" id="my_leave_information">
                            @include('pages.apps.hr-module.staff-list.profile.my_leave_information')
                        </div>
                        <div class="tab-pane fade" id="request_leave">
                            @include('pages.apps.hr-module.staff-list.profile.request_leave')
                        </div>
                        <div class="tab-pane fade" id="leave_entitlement">
                            @include('pages.apps.hr-module.staff-list.profile.leave_entitlement')
                        </div>
                        <div class="tab-pane fade" id="employee_leave_request">

                           @include('pages.apps.hr-module.staff-list.profile.employee-leave-request')
                        </div>
                        <div class="tab-pane fade" id="attendance">
                            {{-- <div class="card-header">
                            <h5 class="mb-0">{{ __('Attendance') }}</h5>
                            <small>{{ __('Coming soon') }}</small>
                        </div> --}}
                            <div class="card-body">
                                <strong>Coming soon page</strong>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="skills">
                            {{-- <div class="card-header">
                            <h5 class="mb-0">{{ __('Skills') }}</h5>
                            <small>{{ __('Coming soon') }}</small>
                        </div> --}}
                            <div class="card-body">
                                <strong>Coming soon page</strong>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="assets">
                            @include('pages.apps.hr-module.staff-list.profile.assets',['assets' => $assets])
                        </div>
                        <div class="tab-pane fade" id="useradd-2">
                            {{-- <div class="card-header">
                            <h5 class="mb-0">{{ __('Change Password') }}</h5>
                            <small> {{ __('Details about your account password change') }}</small>
                        </div> --}}
                            <div class="card-body">
                                {{ Form::model($userDetail, ['route' => ['hr.update.password', $userDetail->id], 'method' => 'post']) }}

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('current_password', __('Current Password'), ['class' => 'col-form-label text-dark']) }}
                                            {{ Form::password('current_password', ['class' => 'form-control', 'placeholder' => __('Enter Current Password')]) }}
                                            @error('current_password')
                                                <span class="invalid-current_password" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('new_password', __('New Password'), ['class' => 'col-form-label text-dark']) }}
                                            {{ Form::password('new_password', ['class' => 'form-control', 'placeholder' => __('Enter New Password')]) }}
                                            @error('new_password')
                                                <span class="invalid-new_password" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {{ Form::label('confirm_password', __('Re-type New Password'), ['class' => 'col-form-label text-dark']) }}
                                            {{ Form::password('confirm_password', ['class' => 'form-control', 'placeholder' => __('Enter Re-type New Password')]) }}
                                            @error('confirm_password')
                                                <span class="invalid-confirm_password" role="alert">
                                                    <strong class="text-danger">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer pr-0">
                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn  btn-primary']) }}
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add more sections as needed -->
            </div>
            {{-- <div class="col-xl-12">
                    <div id="useradd-Readnsign">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">{{ __('Personal Information') }}</h5>
                                <small> {{ __('Details about your personal information') }}</small>
                            </div>
                            General Info
                        </div>
                    </div>
                </div> --}}
        </div>

</x-default-layout>
@push('script-page')

    <script type="text/javascript">

        // function getDesignation(did) {

        //     $.ajax({
        //         url: '{{ route('hr.employee.json') }}',
        //         type: 'POST',
        //         data: {
        //             "department_id": did,
        //             "_token": "{{ csrf_token() }}",
        //         },
        //         success: function(data) {
        //             $('.designation_id').empty();
        //             // var emp_selct = ` <select class="form-control  designation_id" name="designation_id" id="choices-multiple"
        //         //                         placeholder="Select Designation" >
        //         //                         </select>`;
        //             var emp_selct = `<select class="form-control designation_id" name="designation_id"
        //                                          placeholder="Select Designation" required>
        //                                     </select>`;
        //             $('.designation_div').html(emp_selct);
        //             $('.designation_id').append('<option value="">{{ __('Select Designation') }}</option>');
        //             $.each(data, function(key, value) {
        //                 var select = '';
        //                 if (key == '{{ $employee->designation_id }}') {
        //                     select = 'selected';
        //                 }

        //                 $('.designation_id').append('<option value="' + key + '"  ' + select + '>' +
        //                     value + '</option>');
        //             });
        //             new Choices('#choices-multiple', {
        //                 removeItemButton: true,
        //             });
        //         }
        //     });
        // }

        // function getdepartment(bid) {

        //     $.ajax({
        //         url: '{{ route('hr.employee.getdepartment') }}',
        //         type: 'POST',
        //         data: {
        //             "branch_id": bid,
        //             "_token": "{{ csrf_token() }}",
        //         },
        //         success: function(data) {
        //             $('#department_id').empty();
        //             // var emp_selct = ` <select class="form-control department_id" name="department_id" id="choices-multiple"
        //         //                         placeholder="Select Department" >
        //         //                         </select>`;
        //             var emp_selct = `<select class="form-control select department_id" name="department_id"
        //                                     id="department_id" placeholder="Select Department" required>
        //                                 </select>`;
        //             $('.department_div').html(emp_selct);
        //             $('.department_id').append('<option value="">{{ __('Select Department') }}</option>');
        //             $.each(data, function(key, value) {
        //                 var select = '';
        //                 if (key == '{{ $employee->department_id }}') {
        //                     select = 'selected';
        //                 }

        //                 $('.department_id').append('<option value="' + key + '"  ' + select + '>' +
        //                     value + '</option>');
        //             });
        //             new Choices('#choices-multiple', {
        //                 removeItemButton: true,
        //             });
        //         }
        //     });
        // }

        // $(document).ready(function() {
        //     var d_id = $('#department_id').val();
        //     var designation_id = '{{ $employee->designation_id }}';
        //     getDesignation(d_id);
        // });

        // $(document).on('change', 'select[name=department_id]', function() {
        //     var department_id = $(this).val();
        //     getDesignation(department_id);
        // });

        // $(document).ready(function() {
        //     var b_id = $('#branch_id').val();
        //     var department_id = '{{ $employee->department_id }}';
        //     getdepartment(b_id);
        // });

        // $(document).on('change', 'select[name=branch_id]', function() {
        //     var branch_id = $(this).val();
        //     getdepartment(branch_id);
        // });
    </script>
@endpush
