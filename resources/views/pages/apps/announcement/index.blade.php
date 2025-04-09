<x-default-layout>
    @section('title')
        Announcement
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Announcement</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewAnnouncement">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Announcement
        </button>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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

            </div>
        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Title</th>
                    <th class="text-center align-middle text-nowrap px-5">Announcement</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                    <th class="text-center align-middle text-nowrap px-5">Start date</th>
                    <th class="text-center align-middle text-nowrap px-5">End Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Holiday Notice</td>
                    <td>Office will be closed for Eid holidays</td>
                    <td>FRA</td>
                    <td>HR</td>
                    <td>HR Manager</td>
                    <td>2025-04-10</td>
                    <td>2025-04-14</td>
                  <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>New Policy Update</td>
                    <td>Work-from-home policy has been revised</td>
                    <td>HAM</td>
                    <td>Operations</td>
                    <td>Operations Officer</td>
                    <td>2025-03-01</td>
                    <td>2025-03-31</td>
                  <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Team Building Event</td>
                    <td>Quarterly team building event scheduled</td>
                    <td>MUC</td>
                    <td>Marketing</td>
                    <td>Marketing Executive</td>
                    <td>2025-04-20</td>
                    <td>2025-04-20</td>
                  <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Position Transfer</td>
                    <td>Mr. Ahmed has been transferred to Head Office</td>
                    <td>STR</td>
                    <td>Finance</td>
                    <td>Accountant</td>
                    <td>2025-02-15</td>
                    <td>2025-12-31</td>
                  <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Promotion Announcement</td>
                    <td>Congratulations to Ms. Sara on her promotion</td>
                    <td>DUS</td>
                    <td>IT Department</td>
                    <td>Senior Developer</td>
                    <td>2025-01-01</td>
                    <td>2025-12-31</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addNewAnnouncement" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Announcement
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Title</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Announcement</label>
                            <div class="input-group">
                                <textarea required="" type="text" autocomplete="off" class="input rounded" rows="2"
                                value=""></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Station</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Position</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Start date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">End date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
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
