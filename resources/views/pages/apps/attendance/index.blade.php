<x-default-layout>
    @section('title')
        Attendance
    @endsection
    <style>
        #attendanceTable tr {
            background: white !important
        }

        #attendanceTable td {
            border: 1px solid #ddd !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Attendance</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">


                <div class="col-lg-2 col-sm-6 mt-4  ">
                    <label class="mb-0 ms-2">Employee</label>
                    <select class="input  rounded h-25px">
                        <option>Aleksandar Caranovic</option>
                        <option>Alicia Okupinska</option>
                        <option>Alphy Mathew</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  ">
                    <label class="mb-0 ms-2">Station</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 ">
                    <label class="my-0 ms-2">From</label>
                    <input class="datepicker input  rounded h-25px">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px">
                </div>
            </div>

        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Search <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row-mt-2">
        <div class="add-button col-12 col-lg-2 text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                data-bs-target="#manualEntry">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Manual Entry
            </button>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col searchCol ps-4">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 pe-4">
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
        <table class="table dataTable no-footer mt-4 tableStandard" id="attendanceTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Day</th>
                    <th class="text-center align-middle text-nowrap px-5">Staff Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Clock In</th>
                    <th class="text-center align-middle text-nowrap px-5">Clock Out</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Hours</th>
                    <th class="text-center align-middle text-nowrap px-5">Updated By</th>
                    <th class="text-center align-middle text-nowrap px-5">Updated At</th>
                    <th class="text-center align-middle text-nowrap px-5">Attendance Info</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="">2025-02-18</td>
                    <td class="">Monday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">18:07:00</td>
                    <td class="">15:04:00</td>
                    <td> 3.05</td>
                    <td></td>
                    <td> 3:05</td>
                    <td class="text-center">
                        <button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></button>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2">2</td>
                    <td rowspan="2">2025-02-19</td>
                    <td rowspan="2">Tuesday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">12:11:34</td>
                    <td class="">17:59:31</td>
                    <td class="">5.78</td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">10:05:10</td>
                    <td class="">11:55:02</td>
                    <td>1.82</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">2025-02-20</td>
                    <td class="">Wednesday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">10:14:23</td>
                    <td class="">20:16:43</td>
                    <td>10.03</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="totalTd text-center text-light oceanBg" colspan="6"></td>
                    <td class="totalTd text-center text-light oceanBg">Employee Total</td>
                    <td class="totalTd  text-light oceanBg">20.68</td>
                    <td class="totalTd  text-light oceanBg" colspan="4"></td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">2025-02-18</td>
                    <td class="">Monday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">18:07:00</td>
                    <td class="">15:04:00</td>
                    <td> 3.05</td>
                    <td></td>
                    <td> 3:05</td>
                    <td class="text-center">
                        <button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></button>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4">2</td>
                    <td rowspan="4">2025-02-19</td>
                    <td rowspan="4">Tuesday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">12:11:34</td>
                    <td class="">17:59:31</td>
                    <td class="">5.78</td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">10:05:10</td>
                    <td class="">11:55:02</td>
                    <td>1.82</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">18:05:10</td>
                    <td class="">18:35:02</td>
                    <td>0.5</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">19:15:10</td>
                    <td class="">19:55:02</td>
                    <td>0.6</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">2025-02-20</td>
                    <td class="">Wednesday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">10:14:23</td>
                    <td class="">20:16:43</td>
                    <td>10.03</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="totalTd text-center text-light oceanBg" colspan="6"></td>
                    <td class="totalTd text-center text-light oceanBg">Employee Total</td>
                    <td class="totalTd  text-light oceanBg">21.78</td>
                    <td class="totalTd  text-light oceanBg" colspan="4"></td>
                </tr>
                <tr>
                    <td class="">1</td>
                    <td class="">2025-02-18</td>
                    <td class="">Monday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">18:07:00</td>
                    <td class="">15:04:00</td>
                    <td> 3.05</td>
                    <td></td>
                    <td> 3:05</td>
                    <td class="text-center">
                        <button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></button>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2">2</td>
                    <td rowspan="2">2025-02-19</td>
                    <td rowspan="2">Tuesday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">12:11:34</td>
                    <td class="">17:59:31</td>
                    <td class="">5.78</td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">10:05:10</td>
                    <td class="">11:55:02</td>
                    <td>1.82</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">2025-02-20</td>
                    <td class="">Wednesday</td>
                    <td class="">Aleksandar Caranovic</td>
                    <td class="">FRA</td>
                    <td class="">10:14:23</td>
                    <td class="">20:16:43</td>
                    <td>10.03</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="totalTd text-center text-light oceanBg" colspan="6"></td>
                    <td class="totalTd text-center text-light oceanBg">Employee Total</td>
                    <td class="totalTd  text-light oceanBg">20.68</td>
                    <td class="totalTd  text-light oceanBg" colspan="4"></td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">2025-02-18</td>
                    <td class="">Monday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">18:07:00</td>
                    <td class="">15:04:00</td>
                    <td> 3.05</td>
                    <td></td>
                    <td> 3:05</td>
                    <td class="text-center">
                        <button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></button>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4">2</td>
                    <td rowspan="4">2025-02-19</td>
                    <td rowspan="4">Tuesday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">12:11:34</td>
                    <td class="">17:59:31</td>
                    <td class="">5.78</td>
                    <td class=""></td>
                    <td class=""></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">10:05:10</td>
                    <td class="">11:55:02</td>
                    <td>1.82</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">18:05:10</td>
                    <td class="">18:35:02</td>
                    <td>0.5</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">19:15:10</td>
                    <td class="">19:55:02</td>
                    <td>0.6</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">2025-02-20</td>
                    <td class="">Wednesday</td>
                    <td class="">Alicia Okupinska</td>
                    <td class="">FRA</td>
                    <td class="">10:14:23</td>
                    <td class="">20:16:43</td>
                    <td>10.03</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button data-bs-toggle="modal" data-bs-target="#deviceInfo"
                            class="outline-0 border-0 bg-transparent"><i class="fa-solid fa-circle-info mt-3"
                                style="color: rgb(71, 69, 69) !important"></i></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            @can('Shifts Edit')
                                <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            @endcan
                            @can('Shifts Delete')
                                <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                            @endcan
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="totalTd text-center text-light oceanBg" colspan="6"></td>
                    <td class="totalTd text-center text-light oceanBg">Employee Total</td>
                    <td class="totalTd  text-light oceanBg">21.78</td>
                    <td class="totalTd  text-light oceanBg" colspan="4"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal fade" id="manualEntry" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Manual Entry
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Employee</label>
                            <div class="input-group">
                                <select class="input  rounded h-25px">
                                    <option>Aleksandar Caranovic</option>
                                    <option>Alicia Okupinska</option>
                                    <option>Alphy Mathew</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Station</label>
                            <div class="input-group">
                                <select class="input  rounded h-25px">
                                    <option>EDDF | FRA</option>
                                    <option>EDDH | HAM</option>
                                    <option>EDDL | DUS</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Date</label>
                            <div class="input-group">
                                <input class="datepicker input  rounded h-25px">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-4">
                            <label class="w-125px">Clock In</label>
                            <div class="input-group w-80px">
                                <input class="input  rounded h-25px input-field kt_datepicker_8 w-80px">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-4">
                            <label class="w-150px text-end pe-10">Clock Out</label>
                            <div class="input-group w-80px">
                                <input class="input  rounded h-25px input-field kt_datepicker_8 w-80px">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Reason</label>
                            <div class="input-group">
                                <input class=" input  rounded h-25px">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Remarks</label>
                            <div class="input-group">
                                <textarea class=" input  rounded "></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deviceInfo" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Attendance Info
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    {{-- <div class="row">
                        <div class="w-150px">
                            <label class="serviceHeading">Attendance Type</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                           By Admin
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                          Biometric
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                           Manual Input
                        </div>
                    </div> --}}
                    <div class="row mt-2">
                        <div class="w-150px">
                            <label class="serviceHeading">Clock-In Details</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="table-responsive">
                                <table class="table tableStandard">
                                    <tr >
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">Device </th>
                                        <td>Mozilla/5.0 (Windows NT 10.0; Win64; x64)</td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">Lat/Lng</th>
                                        <td>41.719276093852535|-86.19034474840234 Address: undefined</td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">IP</th>
                                        <td>19034474840234</td>
                                    </tr>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="w-150px">
                            <label class="serviceHeading">Clock-Out Details</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="table-responsive">
                                <table class="table tableStandard">
                                    <tr >
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">Device </th>
                                        <td>Mozilla/5.0 (Windows NT 10.0; Win64; x64)</td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">Lat/Lng</th>
                                        <td>41.719276093852535|-86.19034474840234 Address: undefined</td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align:start !important ">IP</th>
                                        <td>19034474840234</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
