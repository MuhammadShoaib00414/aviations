<x-default-layout>


    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp

    @section('title')
        Home
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff List</a></li>
            </ul>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col searchCol">
            <a href="{{ route('hr.staff.create') }}"
                class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                data-target="#addStaff">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Staff
            </a>
        </div>
        {{-- <div class="add-button px-0 col-11 ms-0 col-lg-4  text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                data-target="#addStaff">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Staff
            </button>

            <!-- <button class="btn btn-success btn-sm rounded" type="button">Upload Staff</button> -->
        </div> --}}
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <a href="{{ route('hr.employee.export') }}" type="button" class="btn btn-primary btn-sm  me-3"
                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </a>

                <a href="#" data-url="{{ route('hr.employee.file.import') }}" data-ajax-popup="true"
                    data-title="{{ __('Import  Staff CSV File') }}" data-bs-toggle="tooltip" title=""
                    class="btn btn-sm btn-primary ms-1" data-bs-original-title="{{ __('Import') }}">
                    <i class="ti ti-file"></i> Import Report
                </a>


            </div>
        </div>
    </div>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.staff-data')
        </div>
        <div class="tab-pane fade" id="kt_tab_handling_airlines" role="tabpanel">
            {{-- @include('pages.apps.hr-module.staff-list.partials.handling_airlines') --}}
        </div>
        <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
            {{-- @include('pages.apps.hr-module.staff-list.partials.staff_locations') --}}
        </div>
    </div>
</x-default-layout>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
<script>
    const dataTable = new simpleDatatables.DataTable("#kt_table_handling_airports");
</script>
