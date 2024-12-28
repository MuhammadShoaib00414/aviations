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
        select.form-select.form-select-sm.form-select-solid{
            border: 1.5px solid #032e66 !important;
            /* width: 17%; */
            border-radius: 8px !important;
            background: none!important;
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
    <!-- <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff List</a></li>
            </ul>
        </div>
    </div> -->

    @include('pages.apps.hr-module.breadcrumb')
    

    <div class="row my-2">

        <div class="row mt-2 pe-0">
            <div class="col ms-0 searchCol">
                <div class="d-flex align-items-center position-relative my-1">
                    <!-- <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search"> -->

                    <div class="col ms-0 searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            @can('Staff Create')
                            <a href="{{ route('hr.staff.create') }}">
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2"
                                    data-toggle="modal" data-target="#addStaff">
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
            </div>
            <div class="col-sm-5 mt-1 m-t-1 pe-0">
                <div class="d-flex justify-content-end exportBtns pe-0">
                    @can('Staff Export')
                    <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export
                    </button>
                    @endCan
                    @can('Staff Clipboard')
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
                    @endCan
                    @can('Staff Filters')
                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                    <div data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-filter fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Filters
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                            id="kt-toolbar-filter">
                            <div class="px-7 py-5">
                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5">
                                <section class="mb-10">
                                    <label class="w-150px fs-5 fw-semibold mb-3">Status:</label>
                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                        <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">
                                            <option selected="" value="Y">Online</option>
                                            <option value="N">Offline</option>&gt;
                                        </select>
                                    </div>
                                </section>

                                <div class="d-flex justify-content-end">
                                    <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                    <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endCan
                </div>
            </div>
        </div>
    </div>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.staff-data')
        </div>
        <div class="tab-pane fade" id="kt_tab_handling_airlines" role="tabpanel">
        </div>
        <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
        </div>
    </div>
</x-default-layout>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
<script>
    const dataTable = new simpleDatatables.DataTable("#kt_table_handling_airports");
</script>
<script>
    $(document).ready(function () {
        // Handle the search functionality
        $('#search-input').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $('#kt_table_handling_airports tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>