<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
        Roaster Profile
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
                                    <div class="d-flex flex-column fw-semibold fs-6 mb-4 pe-2">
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
                                {{-- <button type="submit" class="submitButton px-0">
                                    History
                                </button> --}}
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
                        role="tab" aria-selected="false" href="#leaveinformation" data-bs-toggle="tab"
                        tabindex="-1">
                         Leave Information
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
                    <div class="card-body border-top p-5">

                        <div class="row mb-6">
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Work Type</label>
                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                <div
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                    Full Time (F)</div>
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
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Min Hours</label>
                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                <div
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                    150
                                </div>
                            </div>
                        </div>
                        <div class="row mb-6">
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Max Hours</label>
                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                <div
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                    170
                                </div>
                            </div>
                        </div>
                        <div class="row mb-6">
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">Days Off</label>
                            <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                <div
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 lh-lg rounded">
                                    Empty
                                </div>
                            </div>
                        </div>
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
                <div class="tab-pane fade " id="services" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  ">
                        <table class="table tableStandard table-bordered border-dark mt-2 align-middle">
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
                        <table class="table tableStandard table-bordered border-dark mt-2 align-middle">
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
                                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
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
                <div class="tab-pane fade " id="leaveinformation" role="tabpanel"
                aria-labelledby="flightsTab-tab">

                <div class="data-table table-responsive align-middle">

                    <table
                        class="table tableStandard table-bordered border-dark mt-0 align-middle">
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
                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8">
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
                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8">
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
