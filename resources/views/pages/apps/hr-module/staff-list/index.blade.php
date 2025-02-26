<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    <style>
        .input.form-control.form-control-sm.form-control-solid {
            border: 1.5px solid #032e66 !important;
            /* width: 17%; */
            border-radius: 8px !important;
            background: none !important;
        }

        select.form-select.form-select-sm.form-select-solid {
            border: 1.5px solid #032e66 !important;
            /* width: 17%; */
            border-radius: 8px !important;
            background: none !important;
        }

        input.dataTable-input {
            outline: none;
            border: 1.5px solid #032e66;
            width: 17%;
            border-radius: 8px;
            background: none;
            padding-left: 5px;
            font-size: 1rem;
            color: #050505;
            transition: border 150ms cubic-bezier(0.4, 0, 0.2, 1);
            float: right;
            height: 34px;
            position: relative;
            top: -15px;
            display: none;
        }

        .dataTable-dropdown {
            position: relative;
            margin-bottom: 10px;
        }

        ul.dataTable-pagination-list {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        .staffListTable a {
            color: black
        }
    </style>
    @section('title')
        Staff List
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff List</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2 pe-0 align-items-center ">
        <div class="col ms-0">
            <div class="d-flex align-items-center">
                @can('Staff Create')
                    <a href="{{ route('hr.staff.create') }}">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                            data-target="#addStaff">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Staff
                        </button>
                    </a>
                @endCan
                @can('Upload Staff List')
                    <a href="{{ url('/upload-staff') }}" class="text-dark">
                        <button type="button" class="submitButton rounded w-100px ms-2">Upload
                            Staff</button></a>
                @endCan
            </div>
        </div>

    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                data-bs-toggle="tab" href="#allCurrentStaff" aria-selected="true" role="tab" tabindex="-1">
                All Current Staff</button>
        </li>

        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#byStation" aria-selected="false" role="tab" tabindex="-1">
                By Station</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#byDepartment" aria-selected="false" role="tab" tabindex="-1">
                By Department</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#terminatedStaff" aria-selected="false" role="tab" tabindex="-1">
                Terminated Staff</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#deletedStaff" aria-selected="false" role="tab" tabindex="-1">
                Deleted Staff</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="allCurrentStaff" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.staff-data')
        </div>
        <div class="tab-pane fade" id="byStation" role="tabpanel">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#byStation_all" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1"> All
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byStation_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        FRA
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byStation_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        DUS
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byStation_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        MUC
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byStation_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        HAM
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byStation_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        STR
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content mb-2">
                <div class="tab-pane fade show active" id="byStation_all" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    all station
                </div>
                <div class="tab-pane fade" id="byStation_airport" role="tabpanel" aria-labelledby="flightsTab-tab">
                    station
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="byDepartment" role="tabpanel">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#byDepartment_all" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1"> All
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byDepartment_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        PHS
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byDepartment_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        SEC
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byDepartment_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        HDQ
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#byDepartment_airport" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                        OCC
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content mb-2">
                <div class="tab-pane fade show active" id="byDepartment_all" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    all Department
                </div>
                <div class="tab-pane fade" id="byDepartment_airport" role="tabpanel" aria-labelledby="flightsTab-tab">
                    Department
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="terminatedStaff" role="tabpanel">
        </div>
        <div class="tab-pane fade" id="deletedStaff" role="tabpanel">
        </div>
    </div>
</x-default-layout>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
{{-- <script>
    const dataTable = new simpleDatatables.DataTable("#kt_table_handling_airports");
</script> --}}
<script>
    $(document).ready(function() {
        // Handle the search functionality
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#kt_table_handling_airports tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>
