<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">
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
        .cursor-pointer {
            cursor: pointer;
        }

        .invalid {
            border-color: #bf0707 !important;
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

      ?>
    <div class="row">
        <div class="col-xl-12 mt-4">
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
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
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
                            href="#daysOff">
                            {{ __('Days Off') }}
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
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#request_leave">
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

                    <div class="tab-pane fade" id="daysOff">
                        {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
                        @csrf
                        @php
                        $offDays = $day_off?->off_days;

                        @endphp


{{--                        <div class="card-body">--}}

{{--                            <div class="row">--}}
{{--                                <div class="col-lg-2 col-sm-6 fw-bolder">Days</div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Monday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Monday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Monday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Tuesday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Tuesday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Tuesday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Wednesday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Wednesday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Wednesday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Friday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Friday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Friday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Saturday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Saturday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Saturday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row mt-4">--}}
{{--                                <div class="col-lg-1 col-sm-6">Sunday</div>--}}
{{--                                <div class="col-1">--}}
{{--                                    <input type="checkbox" name="days[]" value="Sunday" class="h-15px w-15px"--}}
{{--                                        {{ in_array('Sunday', $offDays) ? 'checked' : '' }}>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">--}}
{{--                            <input type="hidden" name="employee_id" id="employee_id" value="{{ $userDetail->id }}">--}}
{{--                            <input type="hidden" name="user_profile" value="day_off">--}}

{{--                            <div class="col-lg-12 text-end">--}}
{{--                                <input type="submit" value="{{ __('Save Changes') }}" class="submitButton" style="width: 8rem !important">--}}
{{--                            </div>--}}

{{--                        </div>--}}

                        </form>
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
                        @include('pages.apps.hr-module.staff-list.profile.attendence')
                    </div>
                    <div class="tab-pane fade" id="skills">
                        <div class="card-body">
                            <strong>Coming soon page</strong>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="assets">
                        @include('pages.apps.hr-module.staff-list.profile.assets', ['assets' => $assets])
                    </div>
                    <div class="tab-pane fade" id="useradd-2">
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
    </div>

</x-default-layout>
@push('script-page')

    <script type="text/javascript">
    </script>
@endpush
