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

    .csv-preview-container {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        background: white;
    }

    #csvTable {
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    #csvTable th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    #csvTable tr:hover td {
        background-color: #f8f9fa !important;
    }

    #csvTable td {
        border: 1px solid #ececec;
        vertical-align: top;
    }

    .csv-info {
        padding: 6px 12px;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }
</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            {{--            <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist" id="useradd-sidenav"> --}}
            <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist" id="useradd-sidenav">

                @can('General Info Profile')
                    <li class="nav-item-inner" role="presentation">
                        <a id="useradd-1-tab" role="tab" aria-selected="true" data-bs-toggle="tab" href="#useradd-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active">
                            {{ __('Profile') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Detail')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="detailstab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#details">
                            {{ __('Details') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Not Available')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="notAvailabletab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#not_available_for_work">
                            {{ __('Not Available') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Day Off')
                    <li class="nav-item-inner ms-1" role="presentation" id="daysOffTab">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#daysOff">
                            {{ __('Days Off') }}
                            <span class="underline"></span>
                        </a>

                    </li>
                @endcan

                @can('General Info Leave Information')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            id="myLeaveInformationTab" href="#my_leave_information">
                            {{ __('Leave Information') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan



                @can('General Info Request Leave')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="requestLeaveTab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            id="requestLeaveTab" href="#request_leave">
                            {{ __('Request Leave') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Leave Entitlement')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#leave_entitlement" id="entitlementTab">
                            {{ __('Leave Entitlement') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan


                @can('General Info Employee Leave Request')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            id="employeeLeaveRequestTab" href="#employee_leave_request">
                            {{ __('Employee Leave Request') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan


                @can('General Info Attendance')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            id="attendanceTab" href="#attendance2">
                            {{ __('Attendance') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Skills')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="skillsTab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#skills">
                            {{ __('Skills') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Asset')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#assets" id="assetTab">
                            {{ __('Assets') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                {{--                <li class="nav-item-inner ms-1" role="presentation"> --}}
                {{--                    <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" --}}
                {{--                       class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" --}}
                {{--                       href="#accountableAssets" id="accountableAssetTab"> --}}
                {{--                        {{ __('Accountable Assets') }} --}}
                {{--                        <span class="underline"></span> --}}
                {{--                    </a> --}}
                {{--                </li> --}}

                <li class="nav-item-inner ms-1" role="presentation">
                    <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                        class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative"
                        href="#accountableAssets" id="accountableAssetTab">
                        {{ __('Accountable Assets') }}
                        <span class="underline"></span>
                    </a>
                </li>

                @can('General Info Staff Equipment')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            id="staffEquipmentTab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#StaffEquipment">
                            {{ __('Staff Equipment') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Accountable Equipment')
                    <li class="nav-item-inner ms-1" role="presentation">
                        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                            href="#AccountableEquipment" id="accountableEquipmentTab">
                            {{ __('Accountable Equipment') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

            </ul>
            <div class="tab-content mb-1">
                @can('General Info Profile')
                    <div class="tab-pane fade show active" id="useradd-1" role="tabpanel"
                        aria-labelledby="useradd-1-tab">
                        @include('pages.apps.hr-module.staff-list.profile.user-info')
                    </div>
                @endcan

                @can('General Info Detail')
                    <div class="tab-pane fade" id="details" aria-labelledby="detailstab">
                        @include('pages.apps.hr-module.staff-list.profile.details')
                    </div>
                @endcan

                @can('General Info Not Available')
                    <div class="tab-pane fade" id="not_available_for_work" aria-labelledby="notAvailabletab">
                        @include('pages.apps.hr-module.staff-list.profile.not_work_days', [
                            'employeenotavailability' => $employeenotavailability,
                            'employeenotavailabilityDate' => $employeenotavailabilityDate,
                        ])
                    </div>
                @endcan

                @can('General Info Day Off')
                    <div class="tab-pane fade" id="daysOff" aria-labelledby="daysOffTab">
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
                                <div class="col-lg-2 col-sm-6">Thursday</div>
                                <div class="col-1">
                                    <input type="checkbox" name="days[]" value="Thursday" class="h-15px w-15px"
                                        {{ in_array('Thursday', $offDays) ? 'checked' : '' }}>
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

                            <input type="hidden" name="email" id="email4" value="{{ $userDetail->email }}">
                            <input type="hidden" name="employee_id" id="employee_id" value="{{ $userDetail->id }}">
                            <input type="hidden" name="user_profile" value="day_off">

                            @can('General Info Day Off Create')
                                <div class="col-lg-12 text-end">
                                    <input type="submit" value="{{ __('Save Changes') }}"
                                        class="submitButton submitButton-green" style="width: 8rem !important">
                                </div>
                            @endcan


                        </div>

                        </form>
                    </div>
                @endcan


                @can('General Info Leave Information')
                    <div class="tab-pane fade" id="my_leave_information" aria-labelledby="myLeaveInformationTab">
                        @include('pages.apps.hr-module.staff-list.profile.my_leave_information')
                    </div>
                @endcan

                @can('General Info Request Leave')
                    <div class="tab-pane fade" id="request_leave" aria-labelledby="requestLeaveTab">
                        @include('pages.apps.hr-module.staff-list.profile.request_leave')
                    </div>
                @endcan


                @can('General Info Leave Entitlement')
                    <div class="tab-pane fade" id="leave_entitlement" aria-labelledby="entitlementTab">
                        @include('pages.apps.hr-module.staff-list.profile.leave_entitlement')
                    </div>
                @endcan


                @can('General Info Employee Leave Request')
                    <div class="tab-pane fade" id="employee_leave_request" aria-labelledby="employeeLeaveRequestTab">

                        @include('pages.apps.hr-module.staff-list.profile.employee-leave-request')
                    </div>
                @endcan

                @can('General Info Attendance')
                    <div class="tab-pane fade" id="attendance2">
                        <div class="card-body py-3">
                            @include('pages.apps.hr-module.staff-list.profile.attendence2')
                        </div>
                    </div>
                @endcan

                @can('General Info Skills')
                    <div class="tab-pane fade" id="skills" aria-labelledby="skillsTab">
                        <div class="card-body">
                            <strong>Coming soon page</strong>
                        </div>
                    </div>
                @endcan

                @can('General Info Asset')
                    <div class="tab-pane fade" id="assets" aria-labelledby="assetTab">
                        <div class="card-body">
                            @include('pages.apps.hr-module.staff-list.profile.assets')
                        </div>
                    </div>
                @endcan

                {{--                <div class="tab-pane fade" id="accountableAssets" aria-labelledby="accountableAssetTab"> --}}
                {{--                    <div class="card-body"> --}}
                {{--                        @include('pages.apps.hr-module.staff-list.profile.assets') --}}
                {{--                    </div> --}}
                {{--                </div> --}}

                <div class="tab-content">
                    <div class="tab-pane fade" id="accountableAssets" aria-labelledby="accountableAssetTab">
                        <div class="card-body">
                            @include('pages.apps.hr-module.staff-list.profile.accountable-assets')
                        </div>
                    </div>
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
                @can('General Info Staff Equipment')
                    <div class="tab-pane fade" id="StaffEquipment" aria-labelledby="staffEquipmentTab">
                        <div class="card-body">
                            @include('pages.apps.hr-module.staff-list.profile.staff-equipment')
                        </div>
                    </div>
                @endcan

                @can('General Info Accountable Equipment')
                    <div class="tab-pane fade" id="AccountableEquipment" aria-labelledby="accountableEquipmentTab">
                        <div class="card-body">
                            @include('pages.apps.hr-module.staff-list.profile.accountable-equipment')
                        </div>
                    </div>
                @endcan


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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Find all tab buttons
        const tabButtons = document.querySelectorAll('#useradd-sidenav button[data-bs-toggle="tab"]');

        // Add click event listeners to each button
        tabButtons.forEach(function(button) {
            button.addEventListener('click', function(event) {
                // Explicitly hide all tab panes first
                const allPanes = document.querySelectorAll('.tab-content .tab-pane');
                allPanes.forEach(pane => {
                    pane.classList.remove('show', 'active');
                });

                // Remove active class from all tab buttons
                tabButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });

                // Add active class to clicked button
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');

                // Show only the corresponding tab pane
                const targetId = this.getAttribute('data-bs-target');
                const targetPane = document.querySelector(targetId);
                if (targetPane) {
                    targetPane.classList.add('show', 'active');
                }
            });
        });

        // Force re-initialize Bootstrap tabs
        try {
            // Try to properly dispose any existing tab instances
            const tabElements = document.querySelectorAll('[data-bs-toggle="tab"]');
            tabElements.forEach(function(tabElement) {
                const tabInstance = bootstrap.Tab.getInstance(tabElement);
                if (tabInstance) {
                    tabInstance.dispose();
                }
            });

            // Initialize fresh tab instances
            tabElements.forEach(function(tabElement) {
                new bootstrap.Tab(tabElement);
            });
        } catch (e) {
            console.log('Bootstrap tabs initialization error:', e);
        }
    });
</script>

<!-- Additional style to ensure tabs don't overlap -->
<style>
    .tab-pane {
        display: none;
    }

    .tab-pane.show.active {
        display: block;
    }
</style>
