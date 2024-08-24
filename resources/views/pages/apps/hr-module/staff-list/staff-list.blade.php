<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
input.dataTable-input {
    outline: none;
    border: 1.5px solid #032e66;
    width: 17%;
    /* border: solid 1.5px #9e9e9e; */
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
}
    </style>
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
    <div class="add-button px-0 col-11 ms-0 col-lg-4  text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal" data-target="#addStaff">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Staff
        </button>
        <a href="{{ url('/upload-staff') }}" class="text-dark">
            <button type="button" class="greenBtn rounded fs-6 py-1 ms-2">Upload Staff</button></a>
        <!-- <button class="btn btn-success btn-sm rounded" type="button">Upload Staff</button> -->
    </div>
    <div class="modal fade" id="addStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh"
                            id="editEmailGroupLabel">
                            <img class="py-2 px-1"
                                src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px">
                                Add New Staff
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn"
                            data-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">First Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Last Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Email</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-150px">Location</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Locations</option>
                                    <option value="1">Location 1</option>
                                    <option value="2">Location 2</option>
                                    <option value="3">Location 3</option>
                                    <option value="4">Location 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-150px">Department</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Department</option>
                                    <option value="1">Department 1</option>
                                    <option value="2">Department 2</option>
                                    <option value="3">Department 3</option>
                                    <option value="4">Department 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Password</label>
                            <div class="input-group">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Date Of Birth</label>
                            <div class="input-group">
                                <input type="date" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Date Of Birth</label>
                            <div class="input-group">
                                <input type="date" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Contractor</label>
                            <div class="input-group">
                                <span class="d-flex">
                                    <label class="w-25px">Yes</label>
                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">
                                    <label class="w-25px ms-2 mt-3 fs-5">No</label>
                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">
                                </span>
                            </div>

                        </div>
                        <div class="col-sm-12 d-flex mt-0">
                            <label class=" w-175px">Company</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">ID Card No</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">ID Card Expiry</label>
                            <div class="input-group">
                                <input type="text" class="rounded input">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer pt-0">
                    <div class=" d-flex mt-4">
                        <button class="submitButton">Add</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red" data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" role="tab" aria-selected="false" href="#allcurrentstaff" data-bs-toggle="tab" tabindex="-1">
                All Current Staff
            </a>
        </li>
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" role="tab" aria-selected="false" href="#bystation" data-bs-toggle="tab" tabindex="-1">
                By Station
            </a>
        </li>
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" role="tab" aria-selected="false" href="#terminatedstaff" data-bs-toggle="tab" tabindex="-1">
                Terminated Staff
            </a>
        </li>
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" role="tab" aria-selected="false" href="#deletedstaff" data-bs-toggle="tab" tabindex="-1">
                Deleted Staff
            </a>
        </li>

    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active " id="allcurrentstaff" role="tabpanel" aria-labelledby="flightsTab-tab">


            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5">No</th>
                            <th class="px-5">Picture</th>
                            <th class="px-5" nowrap="nowrap">First Name</th>
                            <th nowrap="nowrap" class="px-5">Last Name</th>
                            <th class="px-5">Station</th>
                            <th class="px-5">Company</th>
                            <th class="px-5">Department</th>
                            <th class="px-5">Position</th>
                            <th nowrap="nowrap" class="px-5">Staff No</th>
                            <th class="px-5">Email</th>
                            <th class="px-5">DOJ</th>
                            <th nowrap="nowrap" class="px-5">Min Hrs</th>
                            <th nowrap="nowrap" class="px-5">Max Hrs</th>
                            <th class="px-5">Actions</th>



                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>
                                <img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Donald</a></td>
                            <td>Liam</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>DonaldLiam@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <img src="assets/media/avatars/300-10.jpg" height="35px" alt="Adaora Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Adaora</a></td>
                            <td>Lens</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AdaoraLens@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>3</td>
                            <td>
                                <img src="assets/media/avatars/300-13.jpg" height="35px" alt="Ali Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Ali</a></td>
                            <td>Khan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AliKhan001@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <img src="assets/media/avatars/300-18.jpg" height="35px" alt="Linda Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Linda</a></td>
                            <td>John</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>LindaJohn@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>5</td>
                            <td>
                                <img src="assets/media/avatars/300-29.jpg" height="35px" alt="Jackie Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Jackie</a></td>
                            <td>Chan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JackieChan@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>6</td>
                            <td>
                                <img src="assets/media/avatars/300-12.jpg" height="35px" alt="Jennifer Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Jennifer</a></td>
                            <td>Jack</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JenniferJack@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>7</td>
                            <td>
                                <img src="assets/media/avatars/300-19.jpg" height="35px" alt="Peter Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Peter</a></td>
                            <td>Krause</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>PeterKrause@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade " id="bystation" role="tabpanel" aria-labelledby="flightsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#Profile" data-bs-toggle="tab" class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                        DUS
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#details" data-bs-toggle="tab" tabindex="-1">
                        FRA
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#workingDays" data-bs-toggle="tab" tabindex="-1">
                        HAM
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#myleaveinformation" data-bs-toggle="tab" tabindex="-1">
                        HDQ
                        <span class="underline"></span>
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#requestleave" data-bs-toggle="tab" tabindex="-1">
                        MUC
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#leaveentitlements" data-bs-toggle="tab" tabindex="-1">
                        N/A
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>
            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5">No</th>
                            <th class="px-5">Picture</th>
                            <th class="px-5" nowrap="nowrap">First Name</th>
                            <th nowrap="nowrap" class="px-5">Last Name</th>
                            <th class="px-5">Station</th>
                            <th class="px-5">Company</th>
                            <th class="px-5">Department</th>
                            <th class="px-5">Position</th>
                            <th nowrap="nowrap" class="px-5">Staff No</th>
                            <th class="px-5">Email</th>
                            <th class="px-5">DOJ</th>
                            <th nowrap="nowrap" class="px-5">Min Hrs</th>
                            <th nowrap="nowrap" class="px-5">Max Hrs</th>
                            <th class="px-5">Actions</th>



                        </tr>
                    </thead>
                    <tbody>


                        <tr>
                            <td>1</td>
                            <td>
                                <img src="assets/media/avatars/300-18.jpg" height="35px" alt="Linda Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Linda</a></td>
                            <td>John</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>LindaJohn@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <img src="assets/media/avatars/300-29.jpg" height="35px" alt="Jackie Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Jackie</a></td>
                            <td>Chan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JackieChan@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>3</td>
                            <td>
                                <img src="assets/media/avatars/300-12.jpg" height="35px" alt="Jennifer Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Jennifer</a></td>
                            <td>Jack</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JenniferJack@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <img src="assets/media/avatars/300-19.jpg" height="35px" alt="Peter Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Peter</a></td>
                            <td>Krause</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>PeterKrause@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>5</td>
                            <td>
                                <img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Donald</a></td>
                            <td>Liam</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>DonaldLiam@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>6</td>
                            <td>
                                <img src="assets/media/avatars/300-10.jpg" height="35px" alt="Adaora Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Adaora</a></td>
                            <td>Lens</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AdaoraLens@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>7</td>
                            <td>
                                <img src="assets/media/avatars/300-13.jpg" height="35px" alt="Ali Image">
                            </td>
                            <td><a href="{{ url('/Staff-profile') }}">Ali</a></td>
                            <td>Khan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AliKhan001@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade" id="terminatedstaff" role="tabpanel" aria-labelledby="flightsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#Profile" data-bs-toggle="tab" class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                        DUS
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#details" data-bs-toggle="tab" tabindex="-1">
                        FRA
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#workingDays" data-bs-toggle="tab" tabindex="-1">
                        HAM
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#myleaveinformation" data-bs-toggle="tab" tabindex="-1">
                        HDQ
                        <span class="underline"></span>
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#requestleave" data-bs-toggle="tab" tabindex="-1">
                        MUC
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#leaveentitlements" data-bs-toggle="tab" tabindex="-1">
                        N/A
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>
            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5">No</th>
                            <th class="px-5">Picture</th>
                            <th nowrap="nowrap" class="px-5" nowrap="nowrap">First Name</th>
                            <th nowrap="nowrap" class="px-5">Last Name</th>
                            <th class="px-5">Station</th>
                            <th class="px-5">Company</th>
                            <th class="px-5">Department</th>
                            <th class="px-5">Position</th>
                            <th nowrap="nowrap" class="px-5">Staff No</th>
                            <th class="px-5">Email</th>
                            <th class="px-5">DOJ</th>
                            <th nowrap="nowrap" class="px-5">Min Hrs</th>
                            <th nowrap="nowrap" class="px-5">Max Hrs</th>
                            <th class="px-5">Reason For Termination</th>
                            <th class="px-5">Actions</th>



                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>
                                <img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Donald</a></td>
                            <td>Liam</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>DonaldLiam@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">Check Reason For Termination</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <img src="assets/media/avatars/300-10.jpg" height="35px" alt="Adaora Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Adaora</a></td>
                            <td>Lens</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AdaoraLens@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">Check Reason For Termination</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>3</td>
                            <td>
                                <img src="assets/media/avatars/300-13.jpg" height="35px" alt="Ali Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Ali</a></td>
                            <td>Khan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>AliKhan001@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">Check Reason For Termination</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade " id="deletedstaff" role="tabpanel" aria-labelledby="flightsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#Profile" data-bs-toggle="tab" class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                        DUS
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#details" data-bs-toggle="tab" tabindex="-1">
                        FRA
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#workingDays" data-bs-toggle="tab" tabindex="-1">
                        HAM
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#myleaveinformation" data-bs-toggle="tab" tabindex="-1">
                        HDQ
                        <span class="underline"></span>
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#requestleave" data-bs-toggle="tab" tabindex="-1">
                        MUC
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#leaveentitlements" data-bs-toggle="tab" tabindex="-1">
                        N/A
                        <span class="underline"></span>
                    </a>
                </li>

            </ul>
            <div class="row mt-2 mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th class="px-5">No</th>
                            <th class="px-5">Picture</th>
                            <th nowrap="nowrap" class="px-5" nowrap="nowrap">First Name</th>
                            <th nowrap="nowrap" class="px-5">Last Name</th>
                            <th class="px-5">Station</th>
                            <th class="px-5">Company</th>
                            <th class="px-5">Department</th>
                            <th class="px-5">Position</th>
                            <th nowrap="nowrap" class="px-5">Staff No</th>
                            <th class="px-5">Email</th>
                            <th class="px-5">DOJ</th>
                            <th nowrap="nowrap" class="px-5">Min Hrs</th>
                            <th nowrap="nowrap" class="px-5">Max Hrs</th>
                            <th nowrap="nowrap" class="px-5">Date of Deletion</th>
                            <th class="px-5">Deleted by</th>
                            <th class="px-5">Actions</th>



                        </tr>
                    </thead>
                    <tbody>


                        <tr>
                            <td>1</td>
                            <td>
                                <img src="assets/media/avatars/300-18.jpg" height="35px" alt="Linda Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Linda</a></td>
                            <td>John</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>LindaJohn@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">02-Feb-2023</td>
                            <td class="text-nowrap">Donald Liam</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <img src="assets/media/avatars/300-29.jpg" height="35px" alt="Jackie Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Jackie</a></td>
                            <td>Chan</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JackieChan@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">02-Feb-2023</td>
                            <td class="text-nowrap">Donald Liam</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>3</td>
                            <td>
                                <img src="assets/media/avatars/300-12.jpg" height="35px" alt="Jennifer Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Jennifer</a></td>
                            <td>Jack</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>JenniferJack@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">02-Feb-2023</td>
                            <td class="text-nowrap">Donald Liam</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <img src="assets/media/avatars/300-19.jpg" height="35px" alt="Peter Image">
                            </td>
                            <td><a href="http://127.0.0.1:8000/Staff-profile">Peter</a></td>
                            <td>Krause</td>
                            <td>FRA</td>
                            <td class="text-nowrap">my Company</td>
                            <td class="text-nowrap">Passenger Handling Services (PHS)</td>
                            <td class="text-nowrap">Passenger Handling - Passenger Services Agent</td>
                            <td>593</td>
                            <td>PeterKrause@gmail.com<br>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example"><button type="button" class="greenBtn rounded-start rounded-end ">Login as User</button></div>
                            </td>

                            <td class="text-nowrap">23-03-01</td>
                            <td>150</td>
                            <td>170</td>
                            <td class="text-nowrap">02-Feb-2023</td>
                            <td class="text-nowrap">Donald Liam</td>
                            <td>
                                <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                    <button type="button" class="greenBtn rounded-start ">View</button>
                                    <button type="button" class="editBtn">Edit</button>
                                    <button type="button" class="deleteBtn">Delete</button>
                                    <button type="button" class="blueBtn rounded-end">History</button>
                                </div>
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>

