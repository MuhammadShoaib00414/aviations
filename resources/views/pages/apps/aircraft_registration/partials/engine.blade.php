<div class="add-button px-0 col-11 ms-0 col-lg-4 text-md-start">
    @can('Engine Create')
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                data-bs-target="#engineModel">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Engine
        </button>
    @endcan
</div>

<div class="row mt-2 mb-4">
    <div class="col ms-0 searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i  >
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                   class="input rounded py-2 w-250px ps-4" placeholder="Search Engine">
        </div>
    </div>
    <div class="col-sm-5 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export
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
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                            </button>
                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="engineTable">
        <thead class="text-center">
        <tr>
            <th rowspan="2" class="px-5 align-middle">Id</th>
            <th rowspan="2" class="px-5 align-middle">Name</th>
            <th rowspan="2" class="px-5 align-middle">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($engines as $engine)
            <tr>
                <td class="text-nowrap">{{ $loop->iteration }}</td>
                <td class="text-nowrap">{{ $engine->name }}</td>
                <td class="text-nowrap">
                    @can('Engine Edit')
                        <a href="#" class="editBtn"
                           onclick="editEngine({{ $engine->id }})">Edit</a>
                    @endcan

                    @can('Engine Delete')
                        <a href="#" class="deleteBtn deleteEngineBtn"
                           data-id="{{ $engine->id }}">Delete</a>
                    @endcanany
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="col-lg-12 col-md-12 col-12">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-start mb-2">
            {{ $engines->links('pagination::bootstrap-5') }}
        </ul>
    </nav>
</div>
