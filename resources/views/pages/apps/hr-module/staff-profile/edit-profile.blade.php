<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
        Edit-profile
    @endsection
    <div class="card mb-5 mb-xl-10">
        <div id="kt_account_settings_profile_details" class="collapse show">
            <form id="kt_account_profile_details_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                novalidate="novalidate">
                <div class="card-body border-top p-9">
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Profile Image</label>
                        <div class="col-lg-8">
                            <div class="image-input image-input-outline" data-kt-image-input="true"
                                style="background-image: url('/metronic8/demo1/assets/media/svg/avatars/blank.svg')">
                                <div class="image-input-wrapper w-125px h-125px"
                                    style="background-image: url(assets/media/avatars/profile.jpg)"></div>
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                    aria-label="Change avatar" data-bs-original-title="Change avatar"
                                    data-kt-initialized="1">
                                    <i class="ki-duotone ki-pencil fs-7"><span class="path1"></span><span
                                            class="path2"></span></i>
                                    <input type="file" name="avatar" accept=".png, .jpg, .jpeg">
                                    <input type="hidden" name="avatar_remove">
                                </label>
                                <span
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow text-dark"
                                    data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                    aria-label="Cancel avatar" data-bs-original-title="Cancel avatar"
                                    data-kt-initialized="1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-15px w-15px">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </span>
                                <span
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow text-dark"
                                    data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                    aria-label="Remove avatar" data-bs-original-title="Remove avatar"
                                    data-kt-initialized="1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-15px w-15px">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </span>
                            </div>
                            <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Full Name</label>
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                    <input type="text" name="fname"
                                        class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0"
                                        placeholder="First name" value="John">
                                    <div
                                        class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                    </div>
                                </div>
                                <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                    <input type="text" name="lname"
                                        class="form-control form-control-lg rounded form-control-solid"
                                        placeholder="Last name" value="Albert">
                                    <div
                                        class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">DOB</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="31-Oct-2004">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Work Type</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="Full Time (F)">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Designated
                            Approver</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="No">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Contractor</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="No">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Department</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value=" Passenger Services">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Phone</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="Empty">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Mobile(Personal)</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="03026265462">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Mobile(Company)</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="Emergency Contact: Somkid Albert / +49 176 454545454">
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Company</label>
                        <div class="col-lg-8 fv-row fv-plugins-icon-container">
                            <input class="form-control form-control-lg rounded form-control-solid mb-3 mb-lg-0 lh-lg"
                                value="DHS GmbH">
                        </div>
                    </div>
                </div>
                <!--end::Card body-->

                <!--begin::Actions-->
                <div class="card-footer d-flex justify-content-end py-6 px-9">
                    <button type="reset" class="btn btn-light btn-active-light-primary me-2 text-dark">Discard</button>
                    <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">Save
                        Changes</button>
                </div>
                <!--end::Actions-->
                <input type="hidden">
            </form>
            <!--end::Form-->
        </div>
        <!--end::Content-->
    </div>
</x-default-layout>
