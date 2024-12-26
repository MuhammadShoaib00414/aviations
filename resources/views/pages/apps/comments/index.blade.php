<x-default-layout>
    @section('title')
        Comments
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Comments</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Resource</label>
                    <select name="" id="" class="input rounded h-25px">
                        <option>
                            Jannat
                        </option>
                        <option>
                            Aleem
                        </option>
                        <option>
                            Fahad
                        </option>
                        <option>
                            Shoaib
                        </option>
                        <option>
                            Junaid
                        </option>
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px ms-2">Status</label>
                    <select class="input  rounded h-25px" fdprocessedid="fcsr1t">
                        <option>
                            Done
                        </option>
                        <option>
                            Pending
                        </option>
                        <option>
                            In process
                        </option>
                    </select>
                </div>
                <div class="col mx-4 mt-4 ">
                    <label class="my-0 ms-2">From </label>
                    <input class="datepicker  input  rounded h-25px   " fdprocessedid="giuci">
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4" fdprocessedid="qjftja">
                </div>
                <div class="col"></div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-3"
                        fdprocessedid="8vi54g">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0"
                        fdprocessedid="8lf33b">
                        Search<i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewComment">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Comment
        </button>

    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 pe-6">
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
    <!-- Device Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Comment</th>
                    <th class="text-center align-middle text-nowrap px-5">Resource Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="">Ask to add white border of 5px align with breadcrumb with sharp edges</td>
                    <td class="">Jannat</td>
                    <td class="">2024-12-10</td>
                    <td class=""><button class="blueBtn rounded">Upload </button></td>
                    <td class="d-flex justify-content-center align-items-center">
                        <select class="input rounded w-100px">
                            <option>
                                Done
                            </option>
                            <option>
                                Pending
                            </option>
                            <option>
                                In process
                            </option>
                        </select>
                    </td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">1</td>
                    <td class="">Ask to add white border of 5px align with breadcrumb with sharp edges</td>
                    <td class="">Jannat</td>
                    <td class="">2024-12-10</td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="greenBtn rounded-start w-45px h-20px">View</button>
                            <button class="editBtn w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                    <td class="d-flex justify-content-center align-items-center">
                        <select class="input rounded w-100px">
                            <option>
                                Done
                            </option>
                            <option>
                                Pending
                            </option>
                            <option>
                                In process
                            </option>
                        </select>
                    </td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card mt-4 p-5">
        <h4>Documents View</h4>
    </div>
    <div class="modal fade" id="addNewComment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Comment
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Comment</label>
                            <div class="input-group">
                                <textarea required="" type="text" autocomplete="off" class="input rounded" value=""></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Resource</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>
                                        Jannat
                                    </option>
                                    <option>
                                        Aleem
                                    </option>
                                    <option>
                                        Fahad
                                    </option>
                                    <option>
                                        Shoaib
                                    </option>
                                    <option>
                                        Junaid
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datetimepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Document</label>
                            <div class="input-group">
                                <input required="" type="file" autocomplete="off" class="input rounded h-25px"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
