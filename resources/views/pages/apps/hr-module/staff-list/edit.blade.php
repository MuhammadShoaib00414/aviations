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
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#details">
                            {{ __('Details') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#not_available_for_work">
                            {{ __('Not Available') }}
                            <span class="underline"></span>
                        </a>
                    </li>

                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#daysOff">
                            {{ __('Days Off') }}
                            <span class="underline"></span>
                        </a>

                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#my_leave_information">
                            {{ __('Leave Information') }}
                            <span class="underline"></span>
                        </a>
                    </li>

                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#request_leave">
                            {{ __('Request Leave') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#leave_entitlement">
                            {{ __('Leave Entitlement') }}
                            <span class="underline"></span>
                        </a>
                    </li>

                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#employee_leave_request">
                            {{ __('Employee Leave Request') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#attendance">
                            {{ __('Attendance') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#skills">
                            {{ __('Skills') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#assets">
                            {{ __('Assets') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#StaffEquipment">
                            {{ __('Staff Equipment') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#AccountableEquipment">
                            {{ __('Accountable Equipment') }}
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
                            'employeenotavailabilityDate' => $employeenotavailabilityDate,
                        ])
                    </div>

                    <div class="tab-pane fade" id="daysOff">
                        {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
                        @csrf
                        @php
                            $offDays = $day_off?->off_days ?? []; // If $day_off is null, $offDays will be an empty array.
                        @endphp



                        <div class="card-body">

                            <div class="row">
                                <div class="col-lg-2 col-sm-6 fw-bolder">Preferred Days Off</div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Monday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Monday" class="h-15px w-15px"
                                        {{ in_array('Monday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Tuesday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Tuesday" class="h-15px w-15px"
                                        {{ in_array('Tuesday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Wednesday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Wednesday" class="h-15px w-15px"
                                        {{ in_array('Wednesday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Friday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Friday" class="h-15px w-15px"
                                        {{ in_array('Friday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Saturday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Saturday" class="h-15px w-15px"
                                        {{ in_array('Saturday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-2 col-sm-6">Sunday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Sunday" class="h-15px w-15px"
                                        {{ in_array('Sunday', $offDays) ? 'checked' : '' }}>
                                </div>
                            </div>

                            <input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">
                            <input type="hidden" name="employee_id" id="employee_id"
                                value="{{ $userDetail->id }}">
                            <input type="hidden" name="user_profile" value="day_off">

                            <div class="col-lg-12 text-end">
                                <input type="submit" value="{{ __('Save Changes') }}"
                                    class="submitButton submitButton-green" style="width: 8rem !important">
                            </div>

                        </div>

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
                                {{ Form::submit(__('Save Changes'), ['class' => ' submitButton submitButton-green w-100px']) }}
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                    <div class="tab-pane fade" id="StaffEquipment">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table dataTable no-footer mt-4 tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">No</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Model</th>
                                            <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                                            <th class="text-center align-middle text-nowrap px-5">Registration Number
                                            </th>
                                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                                            <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                                            <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                                            <th class="text-center align-middle text-nowrap px-5">Last Location</th>
                                            <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
                                            <th class="text-center align-middle text-nowrap px-5">Mileage/Usage Count
                                            </th>
                                            <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">1</td>
                                            <td class="">ASSET001</td>
                                            <td class="">Ground Support Equipment</td>
                                            <td class="">Pushback Tug</td>
                                            <td class="">TLD TMX-150</td>
                                            <td class="">TMX15020231234</td>
                                            <td class="">REG12345TG</td>
                                            <td class="">2023-01-15</td>
                                            <td class="">Abdul Rehman Lodhi</td>
                                            <td><button class="greenBtn rounded">View</button></td>
                                            <td class="">Location</td>
                                            <td class="">3,000 hrs</td>
                                            <td class="">50,000 miles</td>
                                            <td class="">15 MPG</td>
                                            <td class="">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded-start w-80px"
                                                        data-bs-target="#markHours" data-bs-toggle="modal">Mark
                                                        Hours</button>
                                                        <a href="{{ url('EquipmentHistory') }}" target="_blank">
                                                            <button class="blueBtn rounded-end">History</button>
                                                        </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">2</td>
                                            <td class="">ASSET002</td>
                                            <td class="">Ground Support Equipment</td>
                                            <td class="">Aircraft Loader</td>
                                            <td class="">Genie GTH-844</td>
                                            <td class="">GTH84412345678</td>
                                            <td class="">ALD22344G</td>
                                            <td class="">2022-08-10</td>
                                            <td class="">Abdul Rehman Lodhi</td>
                                            <td><button class="greenBtn rounded">View</button></td>
                                            <td class="">Location</td>
                                            <td class="">1,200 hrs</td>
                                            <td class="">10,000 miles</td>
                                            <td class="">20 MPG</td>
                                            <td class="">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded-start w-80px"
                                                        data-bs-target="#markHours" data-bs-toggle="modal">Mark
                                                        Hours</button>
                                                    <a href="{{ url('EquipmentHistory') }}" target="_blank">
                                                        <button class="blueBtn rounded-end">History</button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="AccountableEquipment">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table dataTable no-footer mt-4 tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">No</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                                            <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Model</th>
                                            <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                                            <th class="text-center align-middle text-nowrap px-5">Registration Number
                                            </th>
                                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                                            <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                                            <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                                            <th class="text-center align-middle text-nowrap px-5">Last Maintenance Date
                                            </th>
                                            <th class="text-center align-middle text-nowrap px-5">Maintenance Schedule
                                            </th>
                                            <th class="text-center align-middle text-nowrap px-5">Condition</th>
                                            <th class="text-center align-middle text-nowrap px-5">Tracking Number</th>
                                            <th class="text-center align-middle text-nowrap px-5">Status</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">1</td>
                                            <td class="">ASSET001</td>
                                            <td class="">Ground Support Equipment</td>
                                            <td class="">Pushback Tug</td>
                                            <td class="">TLD TMX-150</td>
                                            <td class="">TMX15020231234</td>
                                            <td class="">REG12345TG</td>
                                            <td class="">2023-01-15</td>
                                            <td class="">Abdul Rehman Lodhi</td>
                                            <td><button class="greenBtn rounded">View</button></td>
                                            <td class="">2024-11-01</td>
                                            <td class="">Quarterly</td>
                                            <td class="">Good</td>
                                            <td class="">GPS enabled</td>
                                            <td class="">In use</td>
                                            <td class="">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded w-80px"
                                                        data-bs-target="#markMaintainance"
                                                        data-bs-toggle="modal">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="">2</td>
                                            <td class="">ASSET002</td>
                                            <td class="">Ground Support Equipment</td>
                                            <td class="">Aircraft Loader</td>
                                            <td class="">Genie GTH-844</td>
                                            <td class="">GTH84412345678</td>
                                            <td class="">ALD22344G</td>
                                            <td class="">2022-08-10</td>
                                            <td class="">Abdul Rehman Lodhi</td>
                                            <td><button class="greenBtn rounded">View</button></td>
                                            <td class="">2024-07-30</td>
                                            <td class="">Annually</td>
                                            <td class="">Excellent</td>
                                            <td class="">5486559</td>
                                            <td class="">In Stock</td>
                                            <td class="">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded w-80px"
                                                        data-bs-target="#markMaintainance"
                                                        data-bs-toggle="modal">Edit</button>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Add more sections as needed -->
        </div>
    </div>
    <div class="modal fade" id="markHours" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form method="POST" action="{{ route('admin.airlines.store') }}">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Mark Hours
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Location</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Operating Hours</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px">Mileage/Usage Count</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-225px"> Fuel Consumption</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="markMaintainance" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form method="POST" action="{{ route('admin.airlines.store') }}">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Mark Hours
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Last Maintenance Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datepicker" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Maintenance Schedule</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Condition</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Tracking Number</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Status</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-default-layout>
@push('script-page')
    <script type="text/javascript"></script>
@endpush
