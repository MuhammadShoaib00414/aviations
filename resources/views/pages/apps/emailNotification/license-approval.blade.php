
 <x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
    License Approvals
    @endsection
    <style>
        .ck.ck-toolbar>.ck-toolbar__items>:not(.ck-toolbar__line-break) {
            margin-right: 0px !important;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page" class="w-200px">Email Notification</a></li>
                <li><a href="#" class="w-200px">License Approvals</a></li>
            </ul>
        </div>
    </div>
     <div class="add-search row align-items-center mt-md-1">
        <div class="add-button px-1 col-11 ms-2 mb-2 col-lg-2 text-center text-md-start">
            <div class="col-sm-3">
                <button type="submit" class="submitButton ms-0" data-bs-toggle="modal"
                data-bs-target="#addlicense">Create
                </button>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i  >
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch" name="datatables-search"  class="input rounded py-2 w-250px ps-4" placeholder="Search " fdprocessedid="li852g">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="i2p6oo">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-nowrap align-middle px-5" rowspan="2">No</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Name</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Type</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Email Address</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Reminder Period</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Daily Reminder</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Disabled</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Notes</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Update</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                <tr>
                    <th>User</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Date</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>


                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>


                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>


                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>


                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td class="text-nowrap">Staff cense--30 days render</td>
                    <td class="text-nowrap">Staff License
                    </td>
                    <td>my.name@demo.aero; your.name@demo.aero; demo.demo@demo.aero
                    </td>
                    <td>4 May 23</td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger w-15px h-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                        </svg></td>
                    <td class="text-center"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg w-15px h-16px text-success" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z" />
                        </svg></td>
                    <td></td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td class="text-nowrap">John Hana
                    </td>
                    <td class="text-nowrap">08 Aug 23 12:21
                    </td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal fade" id="addlicense" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add License Approval
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4" >
                            <label class="w-225px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Type</label>
                            <div class="input-group">
                                <select class=" input rounded" >
                                    <option value="">Staff License</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-225px">Email Addresses (Separate Emails With Semicolon ';')</label>
                            <div class="input-group">
                                <textarea required="" name="text" autocomplete="off" class="input rounded "></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Reminder Period</label>
                            <div class="input-group">
                                <select class=" input rounded" >
                                    <option value="">Select Period</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Daily Reminder</label>
                            <div class="input-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                  </div>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-225px">Notes</label>
                            <div class="input-group">
                                <textarea required="" name="text" autocomplete="off" class="input rounded "></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-225px">Disabled</label>
                            <div class="input-group">
                                <div class="form-check form-switch">
                                    <input class="form-check-input border-dark border-opacity-50" type="checkbox" role="switch" id="flexSwitchCheckDefault2">
                                  </div>
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email subject</label>
                            <div class="input-group mb-2">
                                <input required="" type="text" name="" autocomplete="off"
                                    class="input rounded" value="Flight {Flight_No} Delayed">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">CC</label>
                            <div class="input-group mb-2">
                                <input required="" type="text" name="" autocomplete="off"
                                    class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">BC</label>
                            <div class="input-group mb-2">
                                <input required="" type="text" name="" autocomplete="off"
                                    class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 mt-2 d-flex">
                            <label class="mb-0 w-225px">Email Body</label>
                            <div class="input-group mb-2">
                                <textarea required="" type="text" name="details" autocomplete="off" class="input rounded ckeditor"
                                    rows="3" id="editor1">
                                        Dear (Employee Name)<br>
                                        <br>
                                        Your license (license_name) is expiring on (expiry_date).<br>
                                        <br>
                                        Kindly, Renew your license to avoid any issue
                                        <br><br>
                                        Regards
                                        <br>

                                        GSRM</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
    <script>
        // Initialize CKEditor 5 on all textareas with the class "ckeditor"
        document.querySelectorAll('textarea.ckeditor').forEach((textarea) => {
            ClassicEditor
                .create(textarea)
                .then((editor) => {
                    console.log('Editor initialized:', editor);
                })
                .catch((error) => {
                    console.error('Error initializing editor:', error);
                });
        });
        </script>
</x-default-layout>
