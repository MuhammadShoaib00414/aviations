<x-default-layout>
    @section('title')
        Shifts
    @endsection
    @include('pages.apps.inner-navbar')
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#addNewShift">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Shift
        </button>

    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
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
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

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
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable no-footer mt-4 tableStandard" id="example">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Shift Type</th>
                    <th class="text-center align-middle text-nowrap px-5">From</th>
                    <th class="text-center align-middle text-nowrap px-5">To </th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>

                    <td>1</td>
                    <td>Shift 1</td>
                    <td>Flight Roster</td>
                    <td>06:15</td>
                    <td>09:00</td>
                    <td>Enabled</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start" data-bs-toggle="modal"
                                data-bs-target="#">Edit</button>
                            <button class="deleteBtn rounded-end" data-bs-toggle="modal"
                                data-bs-target="#">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>

                    <td>1</td>
                    <td>Shift 1</td>
                    <td>Flight Roster</td>
                    <td>06:15</td>
                    <td>09:00</td>
                    <td>Disabled</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start" data-bs-toggle="modal"
                                data-bs-target="#">Edit</button>
                            <button class="deleteBtn rounded-end" data-bs-toggle="modal"
                                data-bs-target="#">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>

        </table>

    </div>
    <div class="modal fade" id="addNewShift" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form method="POST" action="{{ route('admin.airlines.store') }}">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add New Shift
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px">Shift Type</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px">
                                        <option>Operation Roster</option>
                                        <option>Flight Roster</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex my-5">
                                <label class="w-175px">From</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded utcTimeInput flatpickr-input input kt_datepicker_8"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px">To</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded utcTimeInput flatpickr-input input kt_datepicker_8"
                                        value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" class="submitButton ">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript">
            $(function() {
                $(".kt_datepicker_8").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                });

            });
        </script>
    @endpush
</x-default-layout>
