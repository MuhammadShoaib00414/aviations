<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
    Admin Profile View
    @endsection
    <div class="card mb-2">
        <div class="card-body pt-9 pb-5 px-6">
            <div class="d-flex flex-wrap flex-sm-nowrap">
                <div class="me-7 mb-4">
                    <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                        <img src="assets/media/avatars/300-1.jpg" alt="image">
                        <div
                            class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-body h-20px w-20px">
                        </div>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="row">
                        <div class="col">
                            <!--begin::Title-->
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <!--begin::User-->
                                <div class="d-flex flex-column">
                                    <!--begin::Name-->
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#"
                                            class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">John
                                            Albert</a>
                                        <a href="#"><i class="ki-duotone ki-verify fs-1 text-primary"><span
                                                    class="path1"></span><span class="path2"></span></i></a>
                                    </div>
                                    <!--end::Name-->

                                    <!--begin::Info-->
                                    <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                            <i class="ki-duotone ki-profile-circle fs-4 me-1"><span
                                                    class="path1"></span><span class="path2"></span><span
                                                    class="path3"></span></i> Customer Services
                                            Supervisor
                                        </a>
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                            <i class="ki-duotone ki-sms fs-4"><span class="path1"></span><span
                                                    class="path2"></span></i> John.Albert@dhs.aero
                                        </a>
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary mb-2">
                                            <i class="ki-duotone ki-geolocation fs-4 me-1"><span
                                                    class="path1"></span><span class="path2"></span></i> FRA
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap flex-stack">
                                <div class="d-flex flex-column flex-grow-1 pe-8">
                                    <div class="d-flex flex-wrap">
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-4 fw-bold">11</div>
                                            </div>
                                            <div class="fw-semibold fs-6 text-gray-500">Authorized Airlines</div>
                                        </div>
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-4 fw-bold"></div>
                                            </div>
                                            <div class="fw-semibold fs-6 text-gray-500">KPIs</div>
                                        </div>
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-4 fw-bold">25</div>
                                            </div>
                                            <div class="fw-semibold fs-6 text-gray-500">SLA Performed</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Stats-->
                        </div>
                        <div class="col border-start">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <!--begin::User-->
                                <div class="d-flex flex-column">
                                    <!--begin::Name-->
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#"
                                            class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">Reports To</a>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#"
                                            class="text-gray-900 text-hover-primary fs-3   fw-bold me-1">Michael
                                            Starlette</a>
                                        <a href="#"><i class="ki-duotone ki-verify fs-1 text-primary"><span
                                                    class="path1"></span><span class="path2"></span></i></a>
                                    </div>
                                    <!--end::Name-->

                                    <!--begin::Info-->
                                    <div class="d-flex flex-column fw-semibold fs-6 mb-4 pe-2">
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                            <i class="ki-duotone ki-profile-circle fs-4 me-1"><span
                                                    class="path1"></span><span class="path2"></span><span
                                                    class="path3"></span></i> Customer Services
                                            Manager
                                        </a>
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                            <i class="ki-duotone ki-sms fs-4"><span class="path1"></span><span
                                                    class="path2"></span></i> Michael.Starlette@dhs.aero
                                        </a>
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-500 text-hover-primary mb-2">
                                            <i class="ki-duotone ki-geolocation fs-4 me-1"><span
                                                    class="path1"></span><span class="path2"></span></i> FRA
                                        </a>
                                    </div>
                                </div>
                                <button type="submit" class="submitButton px-0">
                                    History
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#general" data-bs-toggle="tab"
                        class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0 active">
                        General

                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#read&sign" data-bs-toggle="tab" tabindex="-1">
                        Read & Sign

                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#services" data-bs-toggle="tab" tabindex="-1">
                        Services

                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#licenseapprovals" data-bs-toggle="tab"
                        tabindex="-1">
                        license Approvals

                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#modulespermissions" data-bs-toggle="tab"
                        tabindex="-1">
                        Modules Permissions

                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#rostershours" data-bs-toggle="tab"
                        tabindex="-1">
                        Rosters / Hours

                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#officedutiestraining" data-bs-toggle="tab"
                        tabindex="-1">
                        Office Duties / Training

                    </a>
                </li>

            </ul>
        </div>
    </div>
    <div class="card mb-5 mb-xl-10">
        <div class="card-body pt-2 pb-0 px-6">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="general" role="tabpanel"
                    aria-labelledby="flightsTab-tab">

                            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="true" href="#Profile" data-bs-toggle="tab"
                                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                                        Profile
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#details" data-bs-toggle="tab"
                                        tabindex="-1">
                                        Details
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#workingDays"
                                        data-bs-toggle="tab" tabindex="-1">
                                        Working Days
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#myleaveinformation"
                                        data-bs-toggle="tab" tabindex="-1">
                                        My Leave Information
                                        <span class="underline"></span>
                                    </a>
                                </li>

                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#requestleave"
                                        data-bs-toggle="tab" tabindex="-1">
                                        Request Leave
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#leaveentitlements"
                                        data-bs-toggle="tab" tabindex="-1">
                                        Leave Entitlement
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#Attendence" data-bs-toggle="tab"
                                        tabindex="-1">
                                        Attendence
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#Skills" data-bs-toggle="tab"
                                        tabindex="-1">
                                        Skills
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                        role="tab" aria-selected="false" href="#assets" data-bs-toggle="tab"
                                        tabindex="-1">
                                        Assets
                                        <span class="underline"></span>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content mb-1">
                                <div class="tab-pane fade show active" id="Profile" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <div class="card-header cursor-pointer ps-0">
                                        <!--begin::Card title-->
                                        <div class="card-title m-0">
                                            <h3 class="fw-bold m-0">Profile Details</h3>
                                        </div>
                                        <!--end::Card title-->

                                        <!--begin::Action-->
                                        <a href="{{ url('/Edit-profile') }}"
                                            class="btn btn-sm btn-primary align-self-center">Edit Profile</a>
                                        <!--end::Action-->
                                    </div>
                                    <div class="card-body border-top p-5">
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Full Name</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            John</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Albert</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">DOB</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    31-Oct-2004</div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Work Type</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Full Time (F)</div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Designated
                                                Approver</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Contractor</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Department</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Passenger Services
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Phone</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label
                                                class="col-lg-4 col-form-label fw-semibold fs-6">Mobile(Personal)</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    03026265462
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label
                                                class="col-lg-4 col-form-label fw-semibold fs-6">Mobile(Company)</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Emergency Contact: Somkid Albert / +49 176 454545454
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Company</label>
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    DHS GmbH
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade " id="details" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <div class="card-body border-top p-5">
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Tax Code</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty</div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Passport No</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty</div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Passport
                                                DOI</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Passport
                                                DEX</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Staff No</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    468
                                                </div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">ID Card No</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Cost Center</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Nationality</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Place of
                                                Birth</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">City</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Address</label>
                                            <div class="col-lg-9 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Oberdorfer Stadtweg 1559, 5646 Weiterstadt
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Min Hours</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    150
                                                </div>
                                            </div>
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Max Hours</label>
                                            <div class="col-lg-3 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    170
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Date Of
                                                Termination</label>
                                            <div class="col-lg-9 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Reason Of
                                                Termination</label>
                                            <div class="col-lg-9 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-6">
                                            <label class="col-lg-3 col-form-label fw-semibold fs-6">Perferred Days
                                                Off</label>
                                            <div class="col-lg-9 fv-row fv-plugins-icon-container">
                                                <div
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                    Empty
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade " id="workingDays" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <div class="card-body border-top p-5">
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Day</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            To</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            From</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Monday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Tuesday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Wednesday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Thursday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Friday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Saturday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Sunday</label>
                                            <div class="col-lg-8">
                                                <div class="row">
                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>

                                                    <div class="col-lg-6 fv-row fv-plugins-icon-container">
                                                        <div
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                                            Empty</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade " id="myleaveinformation" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">

                                    <div class="data-table table-responsive align-middle">

                                        <table
                                            class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th colspan="">No</th>
                                                    <th colspan="">Status</th>
                                                    <th colspan="">Leave Type</th>
                                                    <th colspan="">Days</th>
                                                    <th colspan="">From</th>
                                                    <th colspan="">To</th>
                                                    <th colspan="">Document</th>
                                                    <th colspan="">Reason</th>
                                                    <th colspan="">Notes</th>
                                                    <th colspan="">Last Update</th>
                                                    <th colspan="">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        <div
                                                            class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8">
                                                            Cancelled</div>
                                                    </td>
                                                    <td class="text-nowrap">Annual Leave</td>
                                                    <td>5</td>
                                                    <td>19 Oct 23</td>
                                                    <td>25 Oct 23</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-nowrap">-Declined(Noah Oliver, 12 Sep 23 19:50)
                                                    </td>
                                                    <td class="text-nowrap">15 Sep 23 17:19</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">
                                                            Approved
                                                        </div>
                                                    </td>
                                                    <td class="text-nowrap">Annual Leave</td>
                                                    <td>5</td>
                                                    <td>19 Oct 23</td>
                                                    <td>25 Oct 23</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-nowrap">-Declined(Noah Oliver, 12 Sep 23 19:50)
                                                    </td>
                                                    <td class="text-nowrap">15 Sep 23 17:19</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        <div
                                                            class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8">
                                                            Cancelled</div>
                                                    </td>
                                                    <td class="text-nowrap">Annual Leave</td>
                                                    <td>5</td>
                                                    <td>19 Oct 23</td>
                                                    <td>25 Oct 23</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-nowrap">-Declined(Noah Oliver, 12 Sep 23 19:50)
                                                    </td>
                                                    <td class="text-nowrap">15 Sep 23 17:19</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">
                                                            Approved
                                                        </div>
                                                    </td>
                                                    <td class="text-nowrap">Annual Leave</td>
                                                    <td>5</td>
                                                    <td>19 Oct 23</td>
                                                    <td>25 Oct 23</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-nowrap">-Declined(Noah Oliver, 12 Sep 23 19:50)
                                                    </td>
                                                    <td class="text-nowrap">15 Sep 23 17:19</td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">
                                                            Approved
                                                        </div>
                                                    </td>
                                                    <td class="text-nowrap">Annual Leave</td>
                                                    <td>5</td>
                                                    <td>19 Oct 23</td>
                                                    <td>25 Oct 23</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-nowrap">-Declined(Noah Oliver, 12 Sep 23 19:50)
                                                    </td>
                                                    <td class="text-nowrap">15 Sep 23 17:19</td>
                                                    <td></td>
                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                                <div class="tab-pane fade " id="requestleave" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <div class="row">
                                        <div class="col">
                                            <button class="submitButton" data-bs-toggle="modal"
                                                data-bs-target="#applyLeave">Apply For Leave</button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col ms-0 searchCol">
                                            <div class="d-flex align-items-center position-relative my-1">
                                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <input type="text" data-kt-docs-table-filter="search"
                                                    name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                                    placeholder="Search ">
                                            </div>
                                        </div>
                                        <div class="col-sm-5 mt-1 m-t-1">
                                            <div class="d-flex justify-content-end exportBtns">
                                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                    <i class="ki-duotone ki-exit-down fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Export Report
                                                </button>
                                                <div id="kt_datatable_export_menu"
                                                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                                    data-kt-menu="true">
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="copy">Copy to
                                                            clipboard</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="excel">Export as
                                                            Excel</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="csv">Export as
                                                            CSV</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="pdf">Export as
                                                            PDF</a>
                                                    </div>
                                                </div>
                                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                                <div data-kt-docs-table-toolbar="base">
                                                    <button type="button" class="btn btn-primary btn-sm"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-placement="bottom-end">
                                                        <i class="ki-duotone ki-filter fs-2">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        Filters
                                                    </button>
                                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                        data-kt-menu="true" id="kt-toolbar-filter">
                                                        <div class="px-7 py-5">
                                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                        </div>
                                                        <div class="separator border-gray-200"></div>
                                                        <div class="px-7 py-5">
                                                            <section class="mb-10">
                                                                <label
                                                                    class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                    <select
                                                                        class="form-select form-select-sm form-select-solid"
                                                                        name="filter_status" id="filter_status">
                                                                        <option selected="" value="Y">Online
                                                                        </option>
                                                                        <option value="N">Offline</option>&gt;
                                                                    </select>
                                                                </div>
                                                            </section>

                                                            <div class="d-flex justify-content-end">
                                                                <button
                                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                    data-kt-menu-dismiss="true"
                                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                                    data-kt-menu-dismiss="true"
                                                                    data-kt-docs-table-filter="filter">Apply</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="data-table table-responsive align-middle">
                                        <table
                                            class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th colspan="">Year</th>
                                                    <th colspan="">Entitlement (Days)</th>
                                                    <th colspan="">Leave Type</th>
                                                    <th colspan="">Pandding (Days)</th>
                                                    <th colspan="">Used (Days)</th>
                                                    <th colspan="">Balance (Days)</th>


                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>2023</td>
                                                    <td></td>
                                                    <td>Calendar days</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>2023</td>
                                                    <td></td>
                                                    <td>Calendar days</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="6">Showing 0 To 0 entries</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog"
                                        aria-labelledby="toddlersLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content bg-light">
                                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                                    <h5 class="modal-title fs-6 text-white fw-ligh"
                                                        id="editEmailGroupLabel">
                                                        <img class="py-2 px-1"
                                                            src="{{ asset('assets/media/modal-icon.png') }}"
                                                            height="35px">
                                                        Apply for Leave
                                                    </h5>
                                                    <button type="button"
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class=" w-150px">Leave Type</label>
                                                            <div class="input-group ms-6">
                                                                <select type="text" class="input rounded">
                                                                    <option selected="" disabled="">Select Leave
                                                                        Type</option>
                                                                    <option value="1">Leave Type 1</option>
                                                                    <option value="2">Leave Type 2</option>
                                                                    <option value="3">Leave Type 3</option>
                                                                    <option value="4">Leave Type 4</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class=" w-175px">Attach Document</label>
                                                            <div class="input-group">
                                                                <input id="file" name="file" type="file"
                                                                    class="rounded input">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class=" w-150px">Period</label>
                                                            <div class="input-group ms-6">
                                                                <select type="text" class="input rounded">
                                                                    <option value="" disabled=""
                                                                        selected="">Select Date
                                                                        Range
                                                                    </option>
                                                                    <option value="">Date 1</option>
                                                                    <option value="">Date 2</option>
                                                                    <option value="">Date 3</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="modal-footer pt-0">
                                                    <div class=" d-flex mt-4">
                                                        <button class="submitButton submitButton-red">Cancel</button>
                                                        <button class="submitButton">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade " id="leaveentitlements" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <div class="row">
                                        <div class="col ms-0 searchCol">
                                            <div class="d-flex align-items-center position-relative my-1">
                                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <input type="text" data-kt-docs-table-filter="search"
                                                    name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                                    placeholder="Search ">
                                            </div>
                                        </div>
                                        <div class="col-sm-5 mt-1 m-t-1">
                                            <div class="d-flex justify-content-end exportBtns">
                                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                    <i class="ki-duotone ki-exit-down fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Export Report
                                                </button>
                                                <div id="kt_datatable_export_menu"
                                                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                                    data-kt-menu="true">
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="copy">Copy to
                                                            clipboard</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="excel">Export as
                                                            Excel</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="csv">Export as
                                                            CSV</a>
                                                    </div>
                                                    <div class="menu-item px-3">
                                                        <a href="#" class="menu-link px-3"
                                                            data-kt-export="pdf">Export as
                                                            PDF</a>
                                                    </div>
                                                </div>
                                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                                <div data-kt-docs-table-toolbar="base">
                                                    <button type="button" class="btn btn-primary btn-sm"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-placement="bottom-end">
                                                        <i class="ki-duotone ki-filter fs-2">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        Filters
                                                    </button>
                                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                        data-kt-menu="true" id="kt-toolbar-filter">
                                                        <div class="px-7 py-5">
                                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                        </div>
                                                        <div class="separator border-gray-200"></div>
                                                        <div class="px-7 py-5">
                                                            <section class="mb-10">
                                                                <label
                                                                    class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                    <select
                                                                        class="form-select form-select-sm form-select-solid"
                                                                        name="filter_status" id="filter_status">
                                                                        <option selected="" value="Y">Online
                                                                        </option>
                                                                        <option value="N">Offline</option>&gt;
                                                                    </select>
                                                                </div>
                                                            </section>

                                                            <div class="d-flex justify-content-end">
                                                                <button
                                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                    data-kt-menu-dismiss="true"
                                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                                    data-kt-menu-dismiss="true"
                                                                    data-kt-docs-table-filter="filter">Apply</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="data-table table-responsive align-middle">
                                        <table
                                            class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th colspan="">Year</th>
                                                    <th colspan="">Entitlement (Days)</th>
                                                    <th colspan="">Leave Type</th>
                                                    <th colspan="">Pandding (Days)</th>
                                                    <th colspan="">Used (Days)</th>
                                                    <th colspan="">Balance (Days)</th>


                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>2023</td>
                                                    <td></td>
                                                    <td>Calendar days</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td>2023</td>
                                                    <td></td>
                                                    <td>Calendar days</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="6">Showing 0 To 0 entries</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="assets" role="tabpanel"
                                    aria-labelledby="flightsTab-tab">
                                    <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Name</th>
                                                <th>Asset ID</th>
                                                <th>Assigned Date</th>
                                                <th>Assignee</th>
                                                <th>Action</th>


                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <td>1</td>
                                                <td><img src="assets/media/products/1.png" height="50px" alt="Watch Image">Watch</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">John Paul Ra john@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">


                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td><img src="assets/media/products/2.png" height="50px" alt="Asset Image">Headset</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">Vinod Selvara vinod.s@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td><img src="assets/media/products/15.png" height="50px" alt="Asset Image">Harika</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">Harika harika.v@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td><img src="assets/media/products/21.png" height="50px" alt="Asset Image">AirPods</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">Mythili mythili@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td><img src="assets/media/products/1.png" height="50px" alt="Watch Image">Watch</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">John Paul Ra john@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td><img src="assets/media/products/2.png" height="50px" alt="Asset Image">Headset</td>
                                                <td>AST - 001</td>
                                                <td>22 Nov, 2022 10:32AM</td>
                                                <td class="text-nowrap">Vinod Selvara vinod.s@dreamguystech.com</td>
                                                <td>
                                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal" data-target="#exampleModal">View</button>

                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="6">Showing 6 To 6 entries</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="modal fade modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content bg-light">
                                                <div class="modal-content bg-light">
                                                    <div class="modal-header darkbluebg text-white px-2 py-0">
                                                        <h5 class="modal-title fs-6 text-white fw-ligh"
                                                            id="editEmailGroupLabel">
                                                            <img class="py-2 px-1"
                                                                src="{{ asset('assets/media/modal-icon.png') }}"
                                                                height="35px">
                                                            Assets
                                                        </h5>
                                                        <button type="button"
                                                            class="close w-30px rounded-circle deleteBtn"
                                                            data-dismiss="modal" aria-label="Close">
                                                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="card asset-box">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-lg-7">
                                                                    <h5>Asset Info</h5>
                                                                    <div class="asset-info">
                                                                        <div class="asset-info-det">
                                                                            <h6>Wired Keyboard</h6>
                                                                            <p>SE5214 - 2022 2022 2022 </p>
                                                                            <ul class="list-unstyled">
                                                                                <li>Type <span>Keybaord</span></li>
                                                                                <li>Serial Number <span>3647952145678</span></li>
                                                                                <li>Brand <span>Dell</span></li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <div class="assets-image">
                                                                        <h5>Asset Images</h5>
                                                                        <ul class="d-flex list-unstyled">
                                                                            <li>

                                                                                <img src="assets/media/products/1.png" height="70px" alt="Keyboard Image">
                                                                            </li>
                                                                            <li>
                                                                                <img src="assets/media/products/2.png" height="70px" alt="Asset Image">
                                                                            </li>
                                                                            <li>
                                                                                <img src="assets/media/products/15.png" height="70px" alt="Asset Image">
                                                                            </li>
                                                                            <li>
                                                                                <img src="assets/media/products/21.png" height="70px" alt="Asset Image">
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-5">
                                                                    <div class="asset-history">
                                                                        <h5>Asset Images</h5>
                                                                        <ul class=" list-unstyled">
                                                                            <li class="d-flex">
                                                                                <div class="mx-4">
                                                                                    <i class="bi bi-hash fs-1"></i>

                                                                                </div>
                                                                                <div class="asset-inf">
                                                                                    <h6>Vendor</h6>
                                                                                    <p>Compusoft Systems Ltd.,</p>
                                                                                </div>
                                                                            </li>
                                                                            <li class="d-flex">
                                                                                <div class="mx-4">
                                                                                    <i class="bi bi-laptop fs-1"></i>

                                                                                </div>
                                                                                <div class="asset-inf">
                                                                                    <h6>Category</h6>
                                                                                    <p>Computer</p>
                                                                                </div>
                                                                            </li>
                                                                            <li class="d-flex">
                                                                                <div class="mx-4">
                                                                                    <i class="bi bi-currency-dollar fs-1"></i>

                                                                                </div>
                                                                                <div class="asset-inf">
                                                                                    <h6>Cost</h6>
                                                                                    <p>$ 1,200</p>
                                                                                </div>
                                                                            </li>
                                                                            <li class="d-flex">
                                                                                <div class="mx-4">
                                                                                    <i class="bi bi-geo-alt-fill fs-1"></i>

                                                                                </div>
                                                                                <div class="asset-inf">
                                                                                    <h6>Location</h6>
                                                                                    <p>123 Street, Vivekanandhar Road, Coimbatore - 32</p>
                                                                                </div>
                                                                            </li>
                                                                            <li class="d-flex">
                                                                                <div class="mx-4">
                                                                                    <i class="bi bi-calendar-date-fill fs-1"></i>

                                                                                </div>
                                                                                <div class="asset-inf">
                                                                                    <h6>Warranty</h6>
                                                                                    <p>From 11-12-2022 - To 11-12-2022</p>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="modal-footer">

                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </div>
                <div class="tab-pane fade " id="read&sign" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mt-2 mb-1">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm  me-3"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    <i class="ki-duotone ki-exit-down fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Export Report
                                </button>
                                <div id="kt_datatable_export_menu"
                                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive  ">
                        <table
                            class="table tableStandard table-bordered table-hover table-striped ops-table dataTable no-footer border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Airline</th>
                                    <th>Created</th>
                                    <th nowrap="nowrap">Last Viewed</th>
                                    <th>Actions</th>
                                    <th nowrap="nowrap">Viewed & Signed</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                            Procedure</a></td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>
                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td class="text-nowrap text-start"><a href="">Gate Reports</a></td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>

                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td class="text-nowrap text-start"><a href="">GOSA24-001 - TUI Airline -
                                            Ground Operations Safety Bulletin January 2024</a></td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>

                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td class="text-nowrap text-start"><a href="">Pegasus Lucky Passengers</a>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>

                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                            Procedure</a></td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>

                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                            Procedure</a></td>
                                    <td></td>
                                    <td class="text-nowrap">2024-02-08 15:48</td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start ">View</button>
                                            <button type="button" class="blueBtn rounded-end">Download</button>
                                        </div>
                                    </td>
                                    <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                            </path>
                                        </svg></td>
                                    <td class="text-start">
                                        <div class="text-danger text-nowrap">
                                            Please view or download the document and then sign it.
                                        </div>

                                        <div class="input-group my-2">
                                            <input class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                type="checkbox">
                                            <span class="ms-2 w-250px">Check here to indicate that you have read
                                                and signed
                                                the
                                                document</span>
                                        </div>

                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start rounded-end">Confirm</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="services" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <div class="btn-group btn-group-sx p-0 mt-2" role="group" aria-label="Basic example">
                                <button type="button" class="editBtn rounded-start rounded-end">Edit All</button>
                            </div>
                            <thead class="text-center navsitck">
                                <tr>
                                    <th class="w-25">Airline / Service</th>
                                    <th><a class="text-danger" href="#">CKIN</a></th>
                                    <th><a class="text-danger" href="#">GATE</a></th>
                                    <th><a class="text-danger" href="#">TRC</a></th>
                                    <th><a class="text-danger" href="#">LOFO</a></th>
                                    <th><a class="text-danger" href="#">LDCL</a></th>
                                    <th><a class="text-danger" href="#">HOST</a></th>
                                    <th><a class="text-danger" href="#">CASH</a></th>
                                    <th><a class="text-danger" href="#">B-COOR</a></th>
                                    <th><a class="text-danger" href="#">C-COOR</a></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start text-nowrap">Air Baltic </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">airseven</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Alba Star</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Biman Bangladesh</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Corendon Airlines Europe</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Corendon Dutch Airlines</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">easyJet Europe</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">easyJet UK</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Finnair</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">FlyOne</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Hi Fly Malta</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">HiSky</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">lbero Jet</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">ITA Airways</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Leav Aviation</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">LOT Polish Airlines</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">easyJet UK</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Air Baltic </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">Corendon Airlines Europe</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">airseven</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-start text-nowrap">FlyOne</td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                    <td> <input type="checkbox" class="form-check-input rounded"
                                            id="exampleCheck1">
                                    </td>
                                </tr>



                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="licenseapprovals" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col">
                            <button class="submitButton w-175px" data-bs-toggle="modal"
                                data-bs-target="#attachLicenseApproval">Attach License Approval</button>
                        </div>
                    </div>
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>License Approvals</th>
                                    <th>Abbr</th>
                                    <th>ODI</th>
                                    <th>DEX</th>
                                    <th>Remove</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                    <th>Upload</th>
                                    <th>Created</th>
                                    <th>Updated</th>
                                    <th>History</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td class="text-nowrap text-start">11.2.3.8 - Baggage Reconciliation</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td class="text-nowrap text-start">Live Animals Regulations</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td class="text-nowrap text-start">ZUEP - Background Check</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td class="text-nowrap text-start">11.2.6. Aviation Security</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td class="text-nowrap text-start">Dangerous Goods</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td class="text-nowrap text-start">Health & Safety</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td class="text-nowrap text-start">Fire Safety</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td class="text-nowrap text-start">Basic Security Awareness</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td class="text-nowrap text-start">Safety Management Systems</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td class="text-nowrap text-start">Human Factors</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td class="text-nowrap text-start">Data Protection</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td class="text-nowrap text-start">Intro to Customer Services</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td class="text-nowrap text-start">Check-in</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td class="text-nowrap text-start">Customer with Additional Needs</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td class="text-nowrap text-start">Dangerous Goods</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>16</td>
                                    <td class="text-nowrap text-start">Safety Management Systems</td>
                                    <td>All</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td class="text-nowrap text-start">Dangerous Goods</td>
                                    <td>PAX</td>
                                    <td class="text-primary text-nowrap">16-Nov-2022</td>
                                    <td class="text-primary text-nowrap">30-Nov-2024</td>
                                    <td><button type="button" class="deleteBtn rounded">Delete</button></td>
                                    <td> <button type="button" class="greenBtn rounded ">Valid</button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded-start">View</button>
                                            <button type="button" class="blueBtn">Download</button>
                                            <button type="button" class="deleteBtn">Remove</button>
                                            <button type="button" class="greenBtn rounded-end ">Upload</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-nowrap">23-Jun-23 12:28</td>
                                    <td class="text-danger text-nowrap">Show History</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="attachLicenseApproval" tabindex="-1" role="dialog"
                    aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                    <h5 class="modal-title fs-6 text-white fw-ligh"
                                        id="editEmailGroupLabel">
                                        <img class="py-2 px-1"
                                            src="{{ asset('assets/media/modal-icon.png') }}"
                                            height="35px">
                                            Attach License Approval
                                    </h5>
                                    <button type="button"
                                        class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body py-2">
                                    <div class="row">
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class=" w-175px">Satff</label>
                                            <div class="input-group">
                                                John Albert
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class=" w-150px">License</label>
                                            <div class="input-group ms-6">
                                                <select type="text" class="input rounded">
                                                    <option selected="" disabled="">Airport SMS</option>
                                                    <option value="1">License Type 1</option>
                                                    <option value="2">License Type 2</option>
                                                    <option value="3">License Type 3</option>
                                                    <option value="4">License Type 4</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class=" w-175px">DOI</label>
                                            <div class="input-group">
                                                <input type="text"
                                                    class="rounded input">
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class=" w-175px">DEX</label>
                                            <div class="input-group">
                                                <input type="text"
                                                    class="rounded input">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer pt-0">
                                    <div class=" d-flex mt-4">
                                        <button class="submitButton">Attach</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="modulespermissions" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive align-middle">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="">
                                <tr>
                                    <th colspan="2">Preferences</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Airport</td>
                                    <td class="text-primary text-start">FRA</td>
                                </tr>
                                <tr>
                                    <td>Airline</td>
                                    <td class="text-primary d-flex">
                                        <div class="input-group w-100px">
                                            <select type="text" class="input rounded w-150px">
                                                <option selected="" disabled="">Select Airline</option>
                                                <option value="1">Airline 1</option>
                                                <option value="2">Airline 2</option>
                                                <option value="3">Airline 3</option>
                                                <option value="4">Airline 4</option>
                                            </select>
                                        </div>
                                        <div class="btn-group btn-group-sx ms-6 p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="blueBtn rounded-start"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16"
                                                    height="16" fill="currentColor" class="bi bi-check-lg "
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                                    </path>
                                                </svg></button>
                                            <button type="button" class="deleteBtn rounded-end"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16"
                                                    height="16" fill="currentColor"
                                                    class="bi bi-x-lg  w-15px h-16px" viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="data-table table-responsive align-middle">
                        <div class="" role="group" aria-label="Basic example">
                            <button type="button" class="greenBtn">Select All</button>
                            <button type="button" class="editBtn ">Deselect All</button>
                            <button type="button" class="blueBtn ">Save</button>
                            <button type="button" class="deleteBtn ">Cancel</button>
                        </div>
                        <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="">
                                <tr>
                                    <th colspan="5">Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Aircraft Registration</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Aircraft Types</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Airline</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Airport</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Department</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Organisaion</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Users Admin</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Flight Numbers</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Delay Codes</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Flights</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Email Notification</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                                <tr>
                                    <td>Airline Service</td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded-" id="exampleCheck1"><span
                                            class="ms-2">View</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Create</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Edit</span></td>
                                    <td class="text-primary"><input type="checkbox"
                                            class="form-check-input rounded" id="exampleCheck1"><span
                                            class="ms-2">Delete</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="rostershours" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row  align-items-center mt-4">
                        <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                            <label class="w-50px me-3">Period</label>
                            <div class="input-group">
                                <select type="text" class="input rounded w-125px h-25px">
                                    <option selected="" disabled="">Select Period</option>
                                    <option value="1">Period 1</option>
                                    <option value="2">Period 2</option>
                                    <option value="3">Period 3</option>
                                    <option value="4">Period 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                            <label class="w-50px me-3">From</label>
                            <div class="input-group">
                                <input required="" type="date" name="text" autocomplete="off"
                                    class="input rounded w-125px h-25px" value="">
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                            <label class="w-50px me-3">To</label>
                            <div class="input-group">
                                <input required="" type="date" name="text" autocomplete="off"
                                    class="input rounded w-125px h-25px" value="">
                            </div>
                        </div>

                        <div class="col-lg-1 col-sm-6 ps-3">
                            <button class="submitButton">Submit</button>
                        </div>
                    </div>
                    <div>
                        <h5 class="text-danger">All times in UTC</h5>
                    </div>
                    <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                        <li class="nav-item-inner" role="presentation">
                            <a role="tab" aria-selected="true" href="#roster" data-bs-toggle="tab"
                                class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                                Roster
                                <span class="underline"></span>

                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#office" data-bs-toggle="tab"
                                tabindex="-1">
                                Office Duties
                                <span class="underline"></span>

                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#total" data-bs-toggle="tab"
                                tabindex="-1">
                                Total
                                <span class="underline"></span>

                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#daily" data-bs-toggle="tab"
                                tabindex="-1">
                                Daily
                                <span class="underline"></span>

                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#monthly" data-bs-toggle="tab"
                                tabindex="-1">
                                Monthly
                                <span class="underline"></span>

                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#yearly" data-bs-toggle="tab"
                                tabindex="-1">
                                Yearly
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content ">
                        <div class="tab-pane fade show active " id="roster" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                            placeholder="Search ">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
                                        </button>
                                        <div id="kt_datatable_export_menu"
                                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                            data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="copy">Copy to clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="excel">Export as Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="csv">Export as CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="pdf">Export as PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label
                                                            class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select
                                                                class="form-select form-select-sm form-select-solid"
                                                                name="filter_status" id="filter_status">
                                                                <option selected="" value="Y">Online
                                                                </option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button
                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                    <thead class="">
                                        <tr>
                                            <th class="px-5" nowrap="nowrap">Flight Number</th>
                                            <th class="px-5" nowrap="nowrap">Sector</th>
                                            <th class="px-5" nowrap="nowrap">Service Type</th>
                                            <th class="px-5" nowrap="nowrap">Date Time</th>
                                            <th class="px-5" nowrap="nowrap">Service</th>
                                            <th class="px-5" nowrap="nowrap">PLN - Star Date Time</th>
                                            <th class="px-5" nowrap="nowrap">ACT - Star Date Time</th>
                                            <th class="px-5" nowrap="nowrap">PLN - Release Date Time</th>
                                            <th class="px-5" nowrap="nowrap">ACT - Release Date Time</th>
                                            <th class="px-5" nowrap="nowrap">PLN - Duration</th>
                                            <th class="px-5" nowrap="nowrap">ACT - Duration</th>
                                            <th class="px-5" nowrap="nowrap">RMKS</th>
                                            <th class="px-5" nowrap="nowrap">Signature</th>
                                            <th class="px-5" nowrap="nowrap">Date</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td class="text-nowrap"><a href="#">AZ-407</a></td>
                                            <td class="text-nowrap">FRA-FCO</td>
                                            <td class="text-nowrap">
                                                <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                    DEPARTURE</div>
                                            </td>
                                            <td class="text-nowrap">2024-02-10 16:55</td>
                                            <td class="text-nowrap"><a href="#">CKIN</a></td>
                                            <td class="text-nowrap">2024-02-10 14:55</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">2024-02-10 16:10</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">01:15</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap"><a href="#">LO-380</a></td>
                                            <td class="text-nowrap">FRA-WAW</td>
                                            <td class="text-nowrap">
                                                <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                    DEPARTURE</div>
                                            </td>
                                            <td class="text-nowrap">2024-02-10 18:50</td>
                                            <td class="text-nowrap"><a href="#">B-COOR</a></td>
                                            <td class="text-nowrap">2024-02-10 17:50</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">2024-02-10 18:50</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">01:00</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap"><a href="#">LO-380</a></td>
                                            <td class="text-nowrap">FRA-WAW</td>
                                            <td class="text-nowrap">
                                                <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                    DEPARTURE</div>
                                            </td>
                                            <td class="text-nowrap">2024-02-10 18:50</td>
                                            <td class="text-nowrap"><a href="#">C-COOR</a></td>
                                            <td class="text-nowrap">2024-02-10 16:50</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">2024-02-10 17:50</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap">01:00</td>
                                            <td class="text-nowrap">-</td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                            <td class="text-nowrap"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-nowrap" colspan="14">Showing 1 to 3 of 3 entries</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade " id="office" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                            placeholder="Search ">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
                                        </button>
                                        <div id="kt_datatable_export_menu"
                                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                            data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="copy">Copy to clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="excel">Export as Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="csv">Export as CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="pdf">Export as PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label
                                                            class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select
                                                                class="form-select form-select-sm form-select-solid"
                                                                name="filter_status" id="filter_status">
                                                                <option selected="" value="Y">Online
                                                                </option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button
                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                    <thead class="">
                                        <tr>
                                            <th colspan="">No</th>
                                            <th colspan="">Duty</th>
                                            <th colspan="">Airline</th>
                                            <th colspan="">From</th>
                                            <th colspan="">To</th>
                                            <th colspan="">Duration</th>
                                            <th colspan="">RMKS</th>
                                            <th colspan="">Signature</th>
                                            <th colspan="">Date</th>


                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td>Total</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>00:00</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td colspan="9">Showing 1 to 1 of 1 entries</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="tab-pane fade " id="total" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                            placeholder="Search ">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 m-t-1">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
                                        </button>
                                        <div id="kt_datatable_export_menu"
                                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                            data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="copy">Copy to clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="excel">Export as Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="csv">Export as CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3"
                                                    data-kt-export="pdf">Export as PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label
                                                            class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select
                                                                class="form-select form-select-sm form-select-solid"
                                                                name="filter_status" id="filter_status">
                                                                <option selected="" value="Y">Online
                                                                </option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button
                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                                            data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                    <thead class="">
                                        <tr>
                                            <th colspan="">Total Office Duties</th>
                                            <th colspan="">Total Planned Hours</th>
                                            <th colspan="">Total Actual Hours</th>
                                            <th colspan="">Total Total Hours</th>
                                            <th colspan="">Normal Hours</th>
                                            <th colspan="">Night Shift (NS)</th>
                                            <th colspan="">Weekend (WE)</th>
                                            <th colspan="">Public Holiday (PH)</th>



                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td>0</td>
                                            <td>3.25</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>

                                        </tr>

                                        <tr>
                                            <td colspan="8">Showing 1 to 1 of 1 entries</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="tab-pane fade " id="daily" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            Daily
                        </div>
                        <div class="tab-pane fade " id="monthly" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            Monthly
                        </div>
                        <div class="tab-pane fade " id="yearly" role="tabpanel"
                            aria-labelledby="flightsTab-tab">

                            Yearly
                        </div>
                    </div>



                </div>
                <div class="tab-pane fade " id="officedutiestraining" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div>
                        <button type="submit" class="btn btn-primary py-1 px-2 fs-7 ms-3">Export</button>
                        <button type="submit" class="btn btn-primary py-1 px-2 fs-7">Edit</button>

                    </div>
                    <div class="data-table table-responsive align-middle">
                        <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                            <thead class="">
                                <tr>
                                    <th>No</th>
                                    <th>Condition</th>
                                    <th>Airline</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>RMKS</th>
                                    <th>Created at</th>
                                    <th>Created by</th>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="8"> </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>
        </div>
    </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    {{-- <script>
        $(document).ready(function() {
            $(window).scroll(function() {
                if ($(this).scrollTop() >= 400) {

                    $(".navsitck").addClass("navfixed");
                    $(".navsitck").addClass("text-center");

                } else {
                    $(".navsitck").removeClass("navfixed");
                }
            });
        });
    </script> --}}
</x-default-layout>
