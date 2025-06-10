@php
    $allAirports = \App\Models\HRM\Airport::where('handling_airport', 1)->get();
@endphp
@php
    $reported_airport = [];
    if (!empty($userDetail->report_id)) {
        $report_user = \App\Models\HRM\Employee::where('id', $userDetail->report_id)->first();
        if ($report_user) {
            $reported_to_airport = DB::table('airport_employee')->where('employee_id', $report_user->id)->get(); //\App\Models\Airport::where('id', $report_user->airport_id)->first();
            $reported_airport = \Illuminate\Support\Facades\DB::table('airports')
                ->whereIn('id', $reported_to_airport->pluck('airport_id'))
                ->get();
        }
    }
@endphp
<style>
    #editor-preview-container {
        display: flex;
    }

    #editor-container {
        flex: 1;
    }

    #editor-preview {
        flex: 1;
        text-align: center;
        padding-left: 20px;
    }

    #cropped-preview {
        max-width: 100%;
        border: 1px solid #ddd;
        padding: 5px;
    }

    .button-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }

    .button-container .btn {
        margin: 5px;
    }

    #imageEditorModal .modal-dialog {
        max-width: 900px;
    }

    #editor-container {
        flex: 2;
    }

    #editor-preview {
        flex: 1;
        text-align: center;
        margin-left: 20px;
    }

    #cropped-preview {
        max-width: 100%;
        border: 1px solid #ccc;
        padding: 5px;
    }

    .button-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }

    .button-container .btn {
        min-width: 100px;
        margin: 5px;
    }

    #editor-preview-container {
        display: flex;
    }

    #editor-container {
        flex: 1;
    }

    #editor-preview {
        flex: 1;
        text-align: center;
        padding-left: 20px;
    }

    #cropped-preview {
        max-width: 100%;
        border: 1px solid #ddd;
        padding: 5px;
    }

    .button-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }

    .button-container .btn {
        margin: 5px;
    }

    #imageEditorModal .modal-dialog {
        max-width: 900px;
    }

    #editor-container {
        flex: 2;
    }

    #editor-preview {
        flex: 1;
        text-align: center;
        margin-left: 20px;
    }

    #cropped-preview {
        max-width: 100%;
        border: 1px solid #ccc;
        padding: 5px;
    }

    .button-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }

    .button-container .btn {
        min-width: 100px;
        margin: 5px;
    }

    .symbol>img {
        width: 130px !important;
        height: 130px !important;
    }

    /* Profile Image Container */
    .profile-container {
        cursor: pointer;
        overflow: hidden;
        position: relative;
        border-radius: 0.5rem;
    }

    /* Profile Image */
    .profile-img {
        object-fit: cover;
        transition: all 0.3s ease;
    }

    /* Hover Overlay */
    .profile-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: none;
    }

    /* Show overlay on hover */
    .profile-container:hover .profile-overlay {
        opacity: 1;
        display: flex;
    }

    /* Button styling */
    .profile-overlay button {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease;
    }

    .profile-overlay button:hover {
        transform: scale(1.1);
    }


    /* Optional: Tooltip Styling */
    .custom-tooltip {
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        border-radius: 5px;
        padding: 5px;
    }
</style>
<div class="card mt-4">
    <div class=" pb-2 ps-5 pe-0">
        {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
        @csrf
        <div class="row pt-4">
            <div class="col-lg-3 col-sm-6">
                <div class="my-3 d-flex justify-content-center align-items-center">
                    <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                        {{-- <div class="d-flex justify-content-center flex-column">
                            @php
                                if (isset($employee->user) && !empty($employee->user->avatar)) {
                                    $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                } else {
                                    // Check gender and set default image
                                    if ($employee->gender === 'Male') {
                                        $profileImage = asset('uploads/avatar/male.jpg');
                                    } elseif ($employee->gender === 'Female') {
                                        $profileImage = asset('uploads/avatar/female.jpg');
                                    } else {
                                        $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                    }
                                }
                            @endphp
                            <img id="blah" width="100" class="uploadBtn h-150px w-150px bg-transparent"
                                onclick="document.getElementById('fileInput').click();" data-bs-toggle="tooltip"
                                data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                                data-bs-title="Click here to upload image" src='{{ $profileImage }}' />
                            <input type="file" name="profile" id="fileInput" style="display: none;" />
                            <button type="button" id="delImage" class="deleteBtn rounded mt-2"
                                data-user-id="{{ $userDetail->user_id }}">
                                Delete Image
                                {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6 h-20px w-20px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div> --}}
                        <div class="d-flex justify-content-center align-items-center flex-column">
                            @php
                                if (isset($employee->user) && !empty($employee->user->avatar)) {
                                    $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                } else {
                                    // Check gender and set default image
                                    if ($employee->gender === 'Male') {
                                        $profileImage = asset('uploads/avatar/male.jpg');
                                    } elseif ($employee->gender === 'Female') {
                                        $profileImage = asset('uploads/avatar/female.jpg');
                                    } else {
                                        $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                    }
                                }
                            @endphp
                            <div
                                class="profile-container position-relative w-150px symbol symbol-120px symbol-lg-130px flex-column">
                                <!-- Profile Image -->
                                <img id="blah" class="profile-img w-100 h-100" src="{{ $profileImage }}"
                                    alt="Profile Image" onclick="document.getElementById('fileInput').click();">

                                <!-- Hover Overlay -->
                                <div class="profile-overlay d-flex justify-content-center align-items-center">
                                    <!-- Upload Button -->
                                    <button type="button"
                                        class="btn btn-sm btn-icon btn-primary rounded-circle me-1 upload-btn"
                                        onclick="document.getElementById('fileInput').click();" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" data-bs-trigger="hover" title="Upload Image">
                                        <i class="bi bi-upload fs-4"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button" id="delImage"
                                        class="btn btn-sm btn-icon btn-danger rounded-circle remove-btn"
                                        data-user-id="{{ $userDetail->user_id }}" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" data-bs-trigger="hover" title="Delete Image">
                                        <i class="bi bi-trash fs-4"></i>
                                    </button>
                                </div>
                            </div>

                            <input type="file" name="profile" id="fileInput" style="display: none;"
                                accept="image/*" />
                            {{-- <button type="button" id="delImage" class="deleteBtn rounded mt-2"
                                data-user-id="{{ $userDetail->user_id }}">
                                Delete Image
                            </button> --}}
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-sm-6">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2 ">

                    <div class="d-flex flex-column">
                        <h2 class="mb-0 p-2"> <strong>{{ $userDetail->name }}</strong></h2>
                        <h5 class="mb-0 text-muted p-1">
                            <i class="fa fa-user"></i>
                            @php
                                $positions = null;
                                if (!is_null($userDetail)) {
                                    $positions = DB::table('positions')
                                        ->where('id', $userDetail->designation_id)
                                        ->first();
                                }
                            @endphp
                            {{ $positions->name ?? 'N/A' }}
                        </h5>



                        <h5 class="mb-0 text-muted p-1"> <i class="fa fa-envelope" aria-hidden="true"></i>
                            {{ $userDetail->email }}</h5>
                        <h5 class="mb-0 text-muted p-1">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                            @php
                                if (isset($userDetail) && $userDetail) {
                                    $airports = DB::table('users')->where('id', $userDetail->user_id)->first();

                                    if ($airports) {
                                        $airport_name = DB::table('airports')
                                            ->where('id', $airports->airport_id)
                                            ->first();
                                        if ($airport_name) {
                                            echo '<span class="badge text-muted">' .
                                                $airport_name->iata_code .
                                                '</span>'; // Assuming 'iata_code' is the field you want to display
                                        } else {
                                            echo '<span class="badge text-muted">No Airports found</span>';
                                        }
                                    } else {
                                        echo '<span class="badge text-muted">No Airports found</span>';
                                    }
                                } else {
                                    echo '<span class="badge text-muted">User details not available</span>';
                                }
                            @endphp
                        </h5>

                    </div>
                </div>
                <div class="d-flex flex-wrap flex-stack">
                    <div class="d-flex flex-column flex-grow-1 pe-8">
                        <div class="d-flex flex-wrap">
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-6 fw-bold">11</div>
                                </div>
                                <div class="fw-semibold fs-7 text-gray-500">Authorized Airlines</div>
                            </div>
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-6 fw-bold"></div>
                                </div>
                                <div class="fw-semibold fs-7 text-gray-500">KPIs</div>
                            </div>
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-6 fw-bold">25</div>
                                </div>
                                <div class="fw-semibold fs-7 text-gray-500">SLA Performed</div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <div class="col-lg-4 col-sm-6 border-start">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">

                    <div class="d-flex flex-column">
                        <h4 class="mb-0 p-2">Reports To {{ $employeesReportingTo->name ?? 'N/A' }}</h4>

                        <h5 class="mb-0 text-muted p-1 fs-6">
                            <i class="fa fa-user"></i>
                            @php
                                $positions = null;
                                if ($employeesReportingTo) {
                                    $positions = DB::table('positions')
                                        ->where('id', $employeesReportingTo->designation_id)
                                        ->select('name')
                                        ->first();
                                }
                            @endphp
                            {{ $positions->name ?? 'N/A' }}
                        </h5>

                        <h5 class="mb-0 text-muted p-1 fs-6"> <i class="fa fa-envelope" aria-hidden="true"></i>
                            {{ $employeesReportingTo->email ?? 'N/A' }}</h5>

                        <h5 class="mb-0 text-muted p-1">
                            <i class="fa fa-map-marker" aria-hidden="true"></i>

                            @php
                                if ($employeesReportingTo) {
                                    //                                    $airports = DB::table('users')
                                    //                                        ->where('id', $employeesReportingTo->user_id)
                                    //                                        ->first();

                                    $airport_name = DB::table('airports')
                                        ->where('id', $employeesReportingTo->airport_id)
                                        ->select('iata_code')
                                        ->first();

                                    if ($airport_name) {
                                        if ($airport_name) {
                                            echo '<span class="badge text-muted">' .
                                                $airport_name->iata_code .
                                                '</span>'; // Assuming 'iata_code' is the field you want to display
                                        } else {
                                            echo '<span class="badge text-muted">No Airports found</span>';
                                        }
                                    } else {
                                        echo '<span class="badge text-muted">No Airports found</span>';
                                    }
                                } else {
                                    echo '<span class="badge text-muted">No Employees Reporting To found</span>';
                                }
                            @endphp
                        </h5>

                    </div>

                </div>
            </div>
        </div>
        {{ Form::close() }}

    </div>


    <ul class="nav nav-tabs nav-line-tabs ps-3" role="tablist">
        @can('Staff Profile General Info')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active"
                    data-bs-toggle="tab" href="#general-info" role="tab">
                    {{ __('General Info') }}
                </a>
            </li>
        @endcan

        @can('Staff Profile Read & Sign')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#read-sign" role="tab" id="readSignTab">
                    {{ __('Read & Sign') }}
                </a>
            </li>
        @endcan

        @can('Staff Profile Service')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#services" role="tab" id="serviceTab">
                    {{ __('Services') }}
                </a>
            </li>
        @endcan

        @can('Staff Profile License Approvals')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#license-approvals" role="tab" id="licenseApprovalTab">
                    {{ __('Licenses & Approvals') }}
                </a>
            </li>
        @endcan
        {{-- @can('Staff Profile License Approvals') --}}
        <li class="nav-item-inner px-0" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                data-bs-toggle="tab" href="#LeaveManagement" role="tab" id="LeaveManagementTab">
                {{ __('Leave Information') }}
            </a>
        </li>
        {{-- @endcan --}}
        @can('Staff Profile Rosters / Hours')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#rosters-hours" role="tab">
                    {{ __('Rosters') }}
                </a>
            </li>
        @endcan
        @can('Staff Profile Permission')
            <li class="nav-item-inner px-0" role="presentation">
                <a id="PermissionTabBtn"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#permission" role="tab">
                    {{ __('Permissions') }}
                </a>
            </li>
        @endcan
        {{-- @can('Staff Profile License Approvals') --}}
        <li class="nav-item-inner px-0" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                data-bs-toggle="tab" href="#AssetManagement" role="tab" id="AssetManagementTab">
                {{ __('Assets Management') }}
            </a>
        </li>
        {{-- @endcan --}}
    </ul>

    <!-- Tab Content -->
    <div class="tab-content mt-3">
        @can('Staff Profile General Info')
            <div class="tab-pane fade show active" id="general-info" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.edit')
            </div>
        @endcan


        @can('Staff Profile Read & Sign')
            <div class="tab-pane fade" id="read-sign" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.staff-redesign')
            </div>
        @endcan

        @can('Staff Profile Service')
            <div class="tab-pane fade" id="services" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.staff-services')
            </div>
        @endcan

        @can('Staff Profile License Approvals')
            <div class="tab-pane fade" id="license-approvals" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.staff-license-approval')

            </div>
        @endcan
        {{-- @can('Staff Profile License Approvals') --}}
            <div class="tab-pane fade" id="LeaveManagement" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.leaveManagementMain')
            </div>
        {{-- @endcan --}}
        {{-- @can('Staff Profile License Approvals') --}}
            <div class="tab-pane fade" id="AssetManagement" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.AssetManagementMain')
            </div>
        {{-- @endcan --}}
        @can('Staff Profile Rosters / Hours')
            <div class="tab-pane fade" id="rosters-hours" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.staff-roster-hours')
            </div>
        @endcan

        @can('Staff Profile Permission')
            <div class="tab-pane fade" id="permission" role="tabpanel">
                @include('pages.apps.hr-module.staff-list.staff-permission')
            </div>
        @endcan


    </div>
</div>


<div id="imageEditorModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="imageEditorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <input type="hidden" name="user_profile_image" value="profile_image">
        <input type="text" name="email" id="email" value="{{ $userDetail->id }}">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="imageEditorModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px"> Edit
                    Image
                </h5>
                <button type="button" class="close closeBtn w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" style="display: flex; justify-content: space-between; align-items: center;">
                <div id="editor-container" style="flex: 2;">
                    <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
                </div>
                <div id="editor-preview" style="flex: 1; text-align: center; margin-left: 20px;">
                    <img id="cropped-preview" src="" alt="Cropped Image Preview"
                        style="max-width: 100%; border: 1px solid #ccc;">
                </div>
            </div>
            <div class="modal-footer py-3">
                <div class="button-container">
                    <div class="row">
                        <div class="col-9">
                            <button class="submitButton w-100px" type="button" id="zoom-in">Zoom In</button>
                            <button class="submitButton w-100px" type="button" id="move-up">Move Up</button>
                            <button class="submitButton w-100px" type="button" id="move-right">Move Right</button>
                            <button class="submitButton w-100px" type="button" id="rotate-right">Rotate
                                Right</button>
                            <button class="submitButton w-100px" type="button" id="scale-x">Flip
                                Horizontal</button>
                            <button class="submitButton w-100px" type="button" id="zoom-out">Zoom Out</button>
                            <button class="submitButton w-100px" type="button" id="move-down">Move Down</button>
                            <button class="submitButton w-100px" type="button" id="move-left">Move Left</button>
                            <button class="submitButton w-100px" type="button" id="rotate-left">Rotate Left</button>
                            <button class="submitButton w-100px" type="button" id="scale-y">Flip Vertical</button>
                        </div>
                        <div class="col-3">
                            <button class="submitButton submitButton-red" type="button"
                                id="reset">Reset</button>
                            <button class="submitButton submitButton-green w-90px" type="button"
                                id="save-button">Save
                                Image</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Wait a bit to make sure everything is fully rendered
            setTimeout(function() {
                let hash = window.location.hash;
                console.log("Hash detected:", hash);

                if (hash) {
                    let tabLink = document.querySelector(`a[href="${hash}"]`);
                    if (tabLink) {
                        console.log("Tab link found:", tabLink);
                        tabLink.click(); // 👈 trigger tab with a click
                        console.log("Tab clicked.");
                    } else {
                        console.log("Tab link not found for:", hash);
                    }
                }
            }, 10000); // 13 seconds delay to ensure everything is loaded
        });
    </script>



    <script>
        $(document).ready(function() {
            $(document).on('click', '#delImage', function(e) {
                e.preventDefault(); // Prevent default form submission or behavior

                // Get the user ID from the button's data attribute
                var userId = $(this).data('user-id');
                console.log(userId); // You can use this to check if the user ID is correct

                if (confirm('Are you sure you want to delete this image?')) {
                    $.ajax({
                        url: '/hr/user/delete-image/' + userId, // Use the user ID in the URL
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr(
                                'content'), // Include the CSRF token
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#blah').attr('src',
                                    '/storage/uploads/avatar/avatar.png'
                                ); // Change to default image
                                setTimeout(function() {
                                    location.reload(); // Reloads the page
                                }, 3000);

                            } else {
                                setTimeout(function() {
                                    location.reload(); // Reloads the page
                                }, 3000);

                            }
                        },
                        error: function(xhr) {
                            alert('Error: ' + xhr.responseText); // Show error details
                        }
                    });
                }
            });
        });


        // Image cropper
        let cropper, imageSaved = false;
        const fileInput = document.getElementById('fileInput');
        const imageToEdit = document.getElementById('image-to-edit');
        const croppedPreview = document.getElementById('cropped-preview');

        // Trigger file input click
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                imageSaved = false;
                const reader = new FileReader();
                reader.onload = function(e) {
                    openModalWithCropper(e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });


        function openModalWithCropper(imageSrc) {
            imageToEdit.src = imageSrc;
            $('#imageEditorModal').modal('show');
            $('#imageEditorModal').on('shown.bs.modal', function() {
                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(imageToEdit, {
                    aspectRatio: NaN, // Free aspect ratio
                    viewMode: 1,
                    autoCropArea: 1,
                    scalable: true,
                    zoomable: true,
                    movable: true,
                    rotatable: true,
                    responsive: true,
                    crop: function() {
                        updatePreview();
                    }
                });
                attachCropperEventListeners();
            });
        }

        function updatePreview() {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({
                    width: 150,
                    height: 150
                });
                const dataURL = canvas.toDataURL('image/png');
                croppedPreview.src = dataURL;
            }
        }

        function attachCropperEventListeners() {
            // Rotate left
            document.getElementById('rotate-left').addEventListener('click', function() {
                if (cropper) cropper.rotate(-90);
            });

            // Rotate right
            document.getElementById('rotate-right').addEventListener('click', function() {
                if (cropper) cropper.rotate(90);
            });

            // Zoom in
            document.getElementById('zoom-in').addEventListener('click', function() {
                if (cropper) cropper.zoom(0.1);
            });

            // Zoom out
            document.getElementById('zoom-out').addEventListener('click', function() {
                if (cropper) cropper.zoom(-0.1);
            });

            // Move up
            document.getElementById('move-up').addEventListener('click', function() {
                if (cropper) cropper.move(0, -10);
            });

            // Move down
            document.getElementById('move-down').addEventListener('click', function() {
                if (cropper) cropper.move(0, 10);
            });

            // Move left
            document.getElementById('move-left').addEventListener('click', function() {
                if (cropper) cropper.move(-10, 0);
            });

            // Move right
            document.getElementById('move-right').addEventListener('click', function() {
                if (cropper) cropper.move(10, 0);
            });

            // Flip horizontally
            let scaleX = 1;
            document.getElementById('scale-x').addEventListener('click', function() {
                scaleX = scaleX === 1 ? -1 : 1;
                if (cropper) cropper.scaleX(scaleX);
            });

            // Flip vertically
            let scaleY = 1;
            document.getElementById('scale-y').addEventListener('click', function() {
                scaleY = scaleY === 1 ? -1 : 1;
                if (cropper) cropper.scaleY(scaleY);
            });

            // Reset
            document.getElementById('reset').addEventListener('click', function() {
                if (cropper) cropper.reset();
            });
        }

        const saveButton = document.getElementById('save-button');
        const avatarPreview = document.getElementById('blah');

        // saveButton.addEventListener('click', function() {
        //     if (cropper) {
        //         const canvas = cropper.getCroppedCanvas({
        //             width: 800,
        //             height: 800
        //         });

        //         const dataURL = canvas.toDataURL('image/png');

        //         avatarPreview.src = dataURL;
        //         avatarPreview.style.display = 'block';

        //         imageSaved = true;

        //         $('#imageEditorModal').modal('hide');

        //         canvas.toBlob(function(blob) {
        //             const editedFile = new File([blob], fileInput.files[0].name, {
        //                 type: 'image/png'
        //             });

        //             const dataTransfer = new DataTransfer();
        //             dataTransfer.items.add(editedFile);
        //             fileInput.files = dataTransfer.files;
        //         });

        //         cropper.destroy();
        //         cropper = null;
        //     }
        // });
        saveButton.addEventListener('click', function() {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({
                    width: 800,
                    height: 800,
                });

                // Convert canvas to blob
                canvas.toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('profile', blob, 'profile.png'); // Appending the cropped image

                    // Retrieve hidden input values
                    const userProfile = document.querySelector('input[name="user_profile_image"]').value;
                    const email = document.querySelector('#email').value;

                    // Append hidden input values to FormData
                    formData.append('user_profile_image', userProfile);
                    formData.append('email', email);

                    // Make the AJAX request
                    $.ajax({
                        url: '/hr/update-user-profile', // Adjust to match your route
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                        },
                        success: function(response) {
                            if (response.is_success) {
                                avatarPreview.src = canvas.toDataURL('image/png');
                                avatarPreview.style.display = 'block';
                                $('#imageEditorModal').modal('hide');

                            } else {

                            }
                        },
                        error: function(xhr, status, error) {
                            alert('An error occurred: ' + xhr.responseText);
                        },
                    });
                });
            }
        });

        $('.closeBtn').click(function() {
            $('#imageEditorModal').modal('hide');
        });
    </script>
@endpush
