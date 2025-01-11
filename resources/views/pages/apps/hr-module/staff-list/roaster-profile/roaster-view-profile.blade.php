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
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Edit Staff</a></li>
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
            @include('pages.apps.hr-module.staff-list.roaster-profile.employee-header')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6 mt-6">
                            <div class="row">
                                <div class="col-4">
                                    <label class="text-nowrap text-dark" for="work_type">{{ __('Work Type') }}</label>
                                </div>
                                <div class="col-7 px-0">
                                    <input class="input rounded h-30px" name="work_type" type="text" id="work_type"
                                        placeholder="{{ __('Enter Work Type') }}" value="{{ $userDetail->work_type }}"
                                        autocomplete="off" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 mt-6">
                            <div class="row">
                                <div class="col-4">
                                    {{ Form::label('department_id', __('Select Department'), ['class' => 'text-dark']) }}
                                </div>
                                <div class="col-7 px-0">
                                    <div class="form-icon-user">
                                        {{ Form::select('department_id', $departments, null, ['class' => 'input rounded h-30px department_id', 'placeholder' => 'Select Department', 'id' => 'department_id']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 mt-6">
                            <div class="row">
                                <div class="col-4">
                                    <label for="min_hours" class="text-dark">{{ __('Min Hours') }}</label>
                                </div>
                                <div class="col-7 px-0">
                                    <input class="input rounded h-30px " name="min_hours" type="text" id="min_hours"
                                        value="{{ $userDetail->min_hours }}" autocomplete="min_hours" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6 mt-6">
                            <div class="row">
                                <div class="col-4">
                                    <label for="max_hours" class="text-dark">{{ __('Max Hours') }}</label>
                                </div>
                                <div class="col-7 px-0">
                                    <input class="input rounded h-30px " name="max_hours" type="text" id="max_hours"
                                        value="{{ $userDetail->max_hours }}" autocomplete="max_hours" disabled>

                                </div>

                            </div>
                        </div>
                        @php
                            $offDays = $day_off?->off_days ?? []; // If $day_off is null, $offDays will be an empty array.
                        @endphp

                        <div class="col-lg-6 col-sm-6 mt-4">
                            @include('pages.apps.hr-module.staff-list.roaster-profile.not_work_days', [
                                'employeenotavailability' => $employeenotavailability,
                                'employeenotavailabilityDate' => $employeenotavailabilityDate,
                            ])
                        </div>
                        <div class="col-lg-6 col-sm-6 mt-4">
                            <h6>Preferred Days Off</h6>
                            <div class="row">
                                <div class="col-4">
                                    <label for="max_hours" class="text-dark mb-0 py-5"></label>
                                </div>
                            </div>
                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Monday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Monday" class="h-15px w-15px"
                                        {{ in_array('Monday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Tuesday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Tuesday" class="h-15px w-15px"
                                        {{ in_array('Tuesday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Wednesday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Wednesday" class="h-15px w-15px"
                                        {{ in_array('Wednesday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Friday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Friday" class="h-15px w-15px"
                                        {{ in_array('Friday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Saturday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Saturday" class="h-15px w-15px"
                                        {{ in_array('Saturday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                            <div class="row h-40px align-items-center">
                                <div class="col-lg-4 col-sm-6">Sunday</div>
                                <div class="col-1 ps-1">
                                    <input type="checkbox" name="days[]" value="Sunday" class="h-15px w-15px"
                                        {{ in_array('Sunday', $offDays) ? 'checked' : 'disabled' }}>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>

            </div>
            <!-- Add more sections as needed -->
        </div>
    </div>

</x-default-layout>
@push('script-page')
    <script type="text/javascript"></script>
@endpush
