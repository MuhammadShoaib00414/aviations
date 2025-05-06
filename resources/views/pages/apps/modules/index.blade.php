<x-default-layout>
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }
            .tree-container {
      max-width: 600px;
      margin: 0 auto;
    }

    .tree ul {
      list-style: none;
      padding-left: 1.5em;
      position: relative;
      margin: 0;
    }

    .tree ul::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0.7em;
      width: 2px;
      height: 100%;
      background: #ccc;
    }

    .tree li {
      position: relative;
      margin: 0.5em 0;
      padding-left: 1.2em;
      display: flex;
      align-items: center;
    }

    .tree li::before {
      content: '';
      position: absolute;
      top: 1em;
      left: 0;
      width: 0.8em;
      height: 2px;
      background: #ccc;
    }

    .node {
      display: flex;
      align-items: center;
      background: white;
      padding: 0.3em 0.6em;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 100%;
      gap: 0.4em;
      cursor: move;
    }

    .tree input[type="text"] {
      border: none;
      background: transparent;
      flex-grow: 1;
      font-size: 0.95rem;
    }

    .tree input:focus {
      outline: none;
    }

    .add-btn {
      background: #4caf50;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      padding: 0.2em 0.5em;
      font-size: 0.85rem;
      transition: background 0.2s ease;
    }

    .add-btn:hover {
      background: #43a047;
    }

    .drag-over {
      border: 2px dashed #4caf50;
    }

        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush
        @section('title')
            Modules
        @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Modules</a></li>
            </ul>
        </div>
    </div>
        <div id="flash-message-container">
            {!! Flasher::render() !!} <!-- Initial message rendering if available -->
        </div>
    <div class="add-button  col-11  col-lg-2 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewModule">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Module
        </button>
    </div>
    <div class="navigation mt-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#modulesList" aria-selected="true" role="tab" tabindex="-1">
                    Module List</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0  "
                    data-bs-toggle="tab" id="service_sla" href="#modulesMap" aria-selected="false" role="tab"
                    tabindex="-1">
                    Module Map</button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="modulesList" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col-sm-12 mt-1 ">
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
                            <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="masterModulesTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Hidden</th>
                            <th class="text-center align-middle text-nowrap px-5">Parent Module</th>
                            <th class="text-center align-middle text-nowrap px-5">Permissions</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <!-- ------------services tab----------- -->
        <div class="tab-pane fade tableStandard" id="modulesMap" role="tabpanel" aria-labelledby="flightsTab-tab">
            {{-- <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i  >
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                             class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
                            <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Department Name</th>
                            <th class="text-center align-middle text-nowrap px-5 w-75">List Of Modules</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                1
                            </td>
                            <td>
                                Admin
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="w-75">Dashboard</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Airline</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Aircraft</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Aircraft Registration</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Aircraft Type</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Delay Codes</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Airline Library</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Modules</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Airport</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Department</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">License Approval</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Organisation</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">User Admin</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">User Modules</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td>
                                Finance
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="w-75">Billing Report</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td>
                                OCC
                            </td>
                            <td class="p-0">
                                <table class="table m-0 no-footer tableStandard">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="w-75">Aircraft Utilization</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Flight Comms</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Flight Schedule</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Flight Schedule Upload</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Flight Tracker</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Flight Watch</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-75">Monthly Statics</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                                        data-bs-target="#editNewModule">Edit</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div> --}}
            <div class="tree-container">
                <ul class="tree" id="treeRoot">
                  <li draggable="true">
                    <div class="node">
                      <input type="text" value="Giant planets" />
                      <button class="add-btn">+</button>
                    </div>
                    <ul>
                      <li draggable="true">
                        <div class="node">
                          <input type="text" value="Gas giants" />
                          <button class="add-btn">+</button>
                        </div>
                        <ul>
                          <li draggable="true">
                            <div class="node">
                              <input type="text" value="Jupiter" />
                              <button class="add-btn">+</button>
                            </div>
                          </li>
                          <li draggable="true">
                            <div class="node">
                              <input type="text" value="Saturn" />
                              <button class="add-btn">+</button>
                            </div>
                          </li>
                        </ul>
                      </li>
                      <li draggable="true">
                        <div class="node">
                          <input type="text" value="Ice giants" />
                          <button class="add-btn">+</button>
                        </div>
                        <ul>
                          <li draggable="true">
                            <div class="node">
                              <input type="text" value="Uranus" />
                              <button class="add-btn">+</button>
                            </div>
                          </li>
                          <li draggable="true">
                            <div class="node">
                              <input type="text" value="Neptune" />
                              <button class="add-btn">+</button>
                            </div>
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>


        </div>
    </div>
    <div class="modal fade" id="addNewModule" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Module
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" id="nameInput" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        @php
                            $parent_module = DB::table('modules')->get(); // Fetch all records from 'modules' table
                        @endphp

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Parent Module</label>
                            <div class="input-group">
                                <select id="parentmoduleInput" class="input rounded" {{ $parent_module->isEmpty() ? 'disabled' : '' }}>
                                    <option value="">
                                        {{ $parent_module->isEmpty() ? 'No Parents Module Available' : 'Select  Parents  Module' }}
                                    </option>
                                    @foreach($parent_module as $module)
                                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex">
                            <div class="input-group">
                                <input type="hidden" id="permission_name" class="input rounded" placeholder="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subname</label>
                            <div class="input-group">
                                <input type="text" id="subname" class="input rounded" placeholder="">
                            </div>
                        </div>
                        <!-- <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <input required="" type="text" id="iconInput" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> -->

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <select id="iconInput" class="input rounded multiselect h-25px">
                                    <option value="">Select an icon</option>
                                    <option value="fa fa-user">fa fa-user</option>
                                    <option value="fa fa-lock">fa fa-lock</option>
                                    <option value="fa fa-home">fa fa-home</option>
                                    <option value="fa fa-envelope">fa fa-envelope</option>
                                    <option value="fa fa-phone">fa fa-phone</option>
                                    <option value="fa fa-globe">fa fa-globe</option>
                                    <option value="fa fa-heart">fa fa-heart</option>
                                    <option value="fa fa-camera">fa fa-camera</option>
                                    <option value="fa fa-car">fa fa-car</option>
                                    <option value="fa fa-cloud">fa fa-cloud</option>
                                    <option value="fa fa-credit-card">fa fa-credit-card</option>
                                    <option value="fa fa-desktop">fa fa-desktop</option>
                                    <option value="fa fa-download">fa fa-download</option>
                                    <option value="fa fa-edit">fa fa-edit</option>
                                    <option value="fa fa-eye">fa fa-eye</option>
                                    <option value="fa fa-flag">fa fa-flag</option>
                                    <option value="fa fa-folder">fa fa-folder</option>
                                    <option value="fa fa-gift">fa fa-gift</option>
                                    <option value="fa fa-key">fa fa-key</option>
                                    <option value="fa fa-leaf">fa fa-leaf</option>
                                    <option value="fa fa-lightbulb">fa fa-lightbulb</option>
                                    <option value="fa fa-lock">fa fa-lock</option>
                                    <option value="fa fa-map">fa fa-map</option>
                                    <option value="fa fa-microphone">fa fa-microphone</option>
                                    <option value="fa fa-music">fa fa-music</option>
                                    <option value="fa fa-paper-plane">fa fa-paper-plane</option>
                                    <option value="fa fa-paw">fa fa-paw</option>
                                    <option value="fa fa-pencil">fa fa-pencil</option>
                                    <option value="fa fa-play">fa fa-play</option>
                                    <option value="fa fa-plus">fa fa-plus</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">Hidden Menu</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    id="hiddenMenuCheckbox">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">New Tab</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    id="newTabCheckbox">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">Quick Links</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox" value=""
                                    id="quicklinks">
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="editModuleId">
                <div class="modal-footer pt-0">
                    <button id="actionBtn" onclick="Modules_save()" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="editNewModule" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Module
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" id="moduleName" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        @php
                            $parent_module = DB::table('modules')->get(); // Fetch all records from 'modules' table
                        @endphp

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Parent Module</label>
                            <div class="input-group">
                                <select id="parentmoduleInputsss" class="input rounded">
                                    <option value="">Select Parent Module</option>
                                    <!-- Options will be populated here via AJAX -->
                                </select>
                            </div>
                        </div>


                        <div class="col-sm-12 d-flex ">
                            <div class="input-group">
                                <input type="hidden" id="permission_name" class="input rounded" placeholder="" readonly>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subname</label>
                            <div class="input-group">
                                <input required="" type="text" id="subnames" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <input required="" type="text" id="moduleIcon" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">Hidden</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    id="moduleHidden">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">New Tab</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    id="moduleNewTab">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-125px">Quick Links</label>
                            <div class="input-group form-check">
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    id="moduleQuickLinks">
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="moduleId" value="">
                <div class="modal-footer pt-0">
                    <button id="UpdateModuleChanges" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editPermissions" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Permissions
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <!-- <button class="submitButton submitButton-green w-150px" data-bs-toggle="modal"
                        data-bs-target="#addpermission" data-module-id="{{ $moduleId ?? '' }}">
                        Add New Permission
                    </button> -->
                    <div class="data-table table-responsive">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">No</th>
                                    <th class="text-center align-middle text-nowrap px-5">All</th>
                                    <th class="text-center align-middle text-nowrap px-5">Dept</th>
                                    <th class="text-center align-middle text-nowrap px-5">None</th>
                                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dynamic rows will be inserted here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <input type="hidden" id="moduleIdforupdate" name="moduleId" value="">
                <div class="modal-footer pt-0">
                    <button id="savePermissionsBtn" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editpermission" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Permission
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required type="text" id="updatePermissionName" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hidden input to store the moduleId -->
                <input type="hidden" id="moduleIdforupdate" name="moduleId" value="">
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton submitButton-info d-flex justify-content-between align-items-center" data-bs-target="#editPermissions" data-bs-toggle="modal"><i class="fa-arrow-left fa-solid"></i> Back</button>
                    <button id="UpdatePermission" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
              // Add new node
  document.querySelectorAll('.tree').forEach(tree => {
    tree.addEventListener('click', function(e) {
      if (e.target.classList.contains('add-btn')) {
        const li = document.createElement('li');
        li.setAttribute('draggable', 'true');
        li.innerHTML = `
          <div class="node">
            <input type="text" value="New node" />
            <button class="add-btn">+</button>
          </div>
        `;
        let parentUl = e.target.closest('li').querySelector('ul');
        if (!parentUl) {
          parentUl = document.createElement('ul');
          e.target.closest('li').appendChild(parentUl);
        }
        parentUl.appendChild(li);
      }
    });
  });

  // Drag and drop
  let dragged;

  document.addEventListener('dragstart', function(e) {
    if (e.target.tagName === 'LI') {
      dragged = e.target;
      e.target.style.opacity = 0.5;
    }
  });

  document.addEventListener('dragend', function(e) {
    if (dragged) {
      dragged.style.opacity = "";
    }
  });

  document.addEventListener('dragover', function(e) {
    if (e.target.tagName === 'LI') {
      e.preventDefault();
    }
  });

  document.addEventListener('dragenter', function(e) {
    if (e.target.tagName === 'LI') {
      e.target.classList.add('drag-over');
    }
  });

  document.addEventListener('dragleave', function(e) {
    if (e.target.tagName === 'LI') {
      e.target.classList.remove('drag-over');
    }
  });

  document.addEventListener('drop', function(e) {
    if (e.target.tagName === 'LI') {
      e.preventDefault();
      e.target.classList.remove('drag-over');
      if (dragged && dragged !== e.target) {
        e.target.parentNode.insertBefore(dragged, e.target.nextSibling);
      }
    }
  });
            $(document).ready(function () {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,  // Enable search
                    selectAll: false,  // Disable 'Select All' option
                    enableFiltering: true,  // Enable search filter
                    maxHeight: 200,  // Limit the dropdown height
                    onChange: function (option, checked) {
                        // Deselect all other options if one is selected
                        $('.multiselect option').not(option).prop('selected', false);
                        $('.multiselect').multiselect('refresh');
                    }
                });
            });

            $('#savePermission').on('click', function (e) {
                e.preventDefault();
                var moduleId = $('#moduleIds').val(); // Get the stored module ID
                var permissionName = $('#permissionName').val(); // Get the permission name
                // Validate the permission name
                if (permissionName === '') {
                    alert('Permission name is required');
                    return;
                }
                // AJAX request to store the new permission
                $.ajax({
                    url: '/permissions/store',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name: permissionName,
                        parent_id: moduleId // Send the module ID along with the permission name
                    },
                    success: function (response) {

                        populatePermissionData(response.data)
                        if (response.success) {
                            // alert('Permission added successfully!');
                            $('#permissionName').val('');
                            $('#addpermission').modal('hide');
                            $('#editPermissions').modal('show');
                        } else {
                            // alert('Failed to add permission.');
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr);
                        alert('An error occurred. Please try again.');
                    }
                });
            });

            // // Function to populate permissions table dynamically
            // function populatePermissionData(moduleId) {

            //     $.ajax({
            //         url: '/permissions/' + moduleId,
            //         method: 'GET',
            //         success: function (response) {
            //             console.log('response response', response);
            //             var tbody = $('#editPermissions tbody');
            //             tbody.empty(); // Clear existing rows
            //             // Dynamically generate table row with the correct radio buttons checked
            //             response.forEach(function (permission, index) {
            //                 console.log('response permission', permission);
            //                 var checkedAll = permission.rights === 'All' ? 'checked' : '';
            //                 var checkedDept = permission.rights === 'Dept' ? 'checked' : '';
            //                 var checkedNone = permission.rights === 'None' ? 'checked' : '';
            //                 var row = `<tr>
            //                                                     <td>${permission.name}</td>
            //                                                    <td><input type="radio" name="permission_${permission.id}" value="all" ${checkedAll}></td>
            //                                         <td><input type="radio" name="permission_${permission.id}" value="dept" ${checkedDept}></td>
            //                                         <td><input type="radio" name="permission_${permission.id}" value="none" ${checkedNone}></td>
            //                                                     <td>
            //                                                         <button class="editBtn editBtns" data-permission-id="${permission.id}">Edit</button>
            //                                                         <button class="deleteBtn deleteBtns d-none" data-permission-id="${permission.id}">Delete</button>
            //                                                     </td>
            //                                                 </tr>`;
            //                 tbody.append(row);
            //             });
            //         }
            //     });
            // }

            // function editPermissions(id) {

            // }
            // $('#editPermissions').on('show.bs.modal', function (event) {
            //     var moduleId = $(event.relatedTarget).data('module-id'); // Get the module ID from the button
            //     $('#moduleIds').val(moduleId)
            //     $('#moduleIdforupdate').val(moduleId)

            //     populatePermissionData(moduleId);

            // });

            // When the edit permissions modal is shown
            $('#editPermissions').on('show.bs.modal', function (event) {
                var moduleId = $(event.relatedTarget).data('module-id'); // Get the module ID from the button
                $('#moduleIds').val(moduleId);
                $('#moduleIdforupdate').val(moduleId);

                // Populate permissions for the given module ID
                populatePermissionData(moduleId);
            });

            // Function to populate permissions table dynamically
            function populatePermissionData(moduleId) {
                $.ajax({
                    url: '/permissions/' + moduleId,  // Fetch permissions for the specific module ID
                    method: 'GET',
                    success: function (response) {
                        console.log('response:', response);
                        var tbody = $('#editPermissions tbody');
                        tbody.empty(); // Clear existing rows

                        // Assuming response returns all permissions, map each permission to the module's rights
                        var permissionsList = [
                            { name: 'view', id: 1 },
                            { name: 'create', id: 2 },
                            { name: 'edit', id: 3 },
                            { name: 'update', id: 4 },
                            { name: 'delete', id: 5 }
                        ];

                        // Iterate over each fixed permission and match it with the module-specific rights
                        permissionsList.forEach(function (fixedPermission) {
                            // Find the corresponding permission in the response (if any)
                            var modulePermission = response.find(function (p) {
                                return p.name === fixedPermission.name;
                            });

                            // Determine which radio should be checked
                            var checkedAll = modulePermission && modulePermission.rights === 'All' ? 'checked' : '';
                            var checkedDept = modulePermission && modulePermission.rights === 'Dept' ? 'checked' : '';
                            var checkedNone = modulePermission && modulePermission.rights === 'None' ? 'checked' : '';

                            // Dynamically generate table rows with pre-checked radio buttons based on the module's rights
                            var row = `
                                                        <tr>
                                                            <td class="">${fixedPermission.name}</td>
                                                            <td class="text-center"><input type="radio" name="permission_${fixedPermission.id}" value="all" ${checkedAll}></td>
                                                            <td class="text-center"><input type="radio" name="permission_${fixedPermission.id}" value="dept" ${checkedDept}></td>
                                                            <td class="text-center"><input type="radio" name="permission_${fixedPermission.id}" value="none" ${checkedNone}></td>
                                                            <td class="text-center">
                                                                <button class="editBtn editBtns rounded" data-permission-id="${fixedPermission.id}">Edit</button>
                                                                <button class="deleteBtn deleteBtns d-none" data-permission-id="${fixedPermission.id}">Delete</button>
                                                            </td>
                                                        </tr>`;

                            tbody.append(row);
                        });
                    },
                    error: function () {
                        alert('An error occurred while fetching permissions.');
                    }
                });
            }



            // Function to save permission changes
            $('#savePermissionsBtn').on('click', function (e) {
                e.preventDefault();

                // Gather selected permissions
                var permissionData = [];
                $('#editPermissions tbody tr').each(function () {
                    var moduleId = $('#moduleIdforupdate').val(); // Get the stored module ID
                    var permissionId = $(this).find('.editBtn').data('permission-id');
                    var selectedValue = $(this).find('input[type="radio"]:checked').val();
                    permissionData.push({
                        id: permissionId,
                        moduleId: moduleId,
                        value: selectedValue
                    });
                });

                // Send the data to the server to save changes
                $.ajax({
                    url: '/permissions/save',  // Adjust URL as needed
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',  // Include CSRF token
                        permissions: permissionData
                    },
                    success: function (response) {
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                        // if (response.success) {
                        //     alert('Permissions saved successfully');
                        //     $('#editPermissions').modal('hide');
                        // } else {
                        //     alert('Failed to save permissions');
                        // }
                    },
                    error: function () {
                        alert('An error occurred. Please try again.');
                    }
                });
            });

            // Function to handle delete permission
            $(document).on('click', '.deleteBtns', function () {
                var permissionId = $(this).data('permission-id');

                // Show confirmation dialog with permission ID
                if (confirm('Are you sure you want to delete permission ID ' + permissionId + '?')) {
                    $.ajax({
                        url: '/permissions/delete/' + permissionId,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'  // Include CSRF token for Laravel
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                // Refresh the permissions table after deletion
                                populatePermissionData(response.data);  // Reload data using the module ID
                            } else {
                                alert('Failed to delete permission');
                            }
                        },
                        error: function () {
                            alert('An error occurred while deleting the permission.');
                        }
                    });
                }
            });


            // Function to handle edit permission
            $(document).on('click', '.editBtns', function () {
                var permissionId = $(this).data('permission-id');

                // Fetch the current permission details from the server (you can optimize by passing this with the first request)
                $.ajax({
                    url: '/permissions/edit/' + permissionId,
                    method: 'GET',
                    success: function (response) {
                        // Populate the modal input field with the current permission name
                        $('#updatePermissionName').val(response.name);
                        $('#moduleIdforupdate').val(response.id); // Set moduleId in the hidden field if needed
                        $('#editpermission').modal('show'); // Show the modal
                        $('#savePermission').data('permission-id', permissionId); // Store permissionId in the update button
                    },
                    error: function () {
                        alert('Failed to fetch permission details.');
                    }
                });
            });


            $(document).on('click', '#UpdatePermission', function () {

                var permissionName = $('#updatePermissionName').val();
                var permissionId = $('#moduleIdforupdate').val();


                // Validation (optional)
                if (!permissionName.trim()) {
                    alert('Permission name cannot be empty.');
                    return;
                }

                // Send updated data to the server
                $.ajax({
                    url: '/permissions/update/' + permissionId,
                    method: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',  // Include CSRF token
                        name: permissionName,
                        module_id: $('#moduleIds').val() // Include module ID if needed
                    },
                    success: function (response) {
                        if (response.success) {
                            // Close modal and reload permission data
                            $('#editpermission').modal('hide');
                            populatePermissionData(permissionId); // Reload data
                        } else {
                            alert('Failed to update permission.');
                        }
                    },
                    error: function () {
                        alert('An error occurred while updating the permission.');
                    }
                });
            });

            // When 'Add New Permission' button is clicked and modal is shown
            // When opening the Add Permission modal
            $('#addpermission').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);  // Button that triggered the modal
                var moduleId = button.data('module-id');  // Extract moduleId from data-* attribute

                var modal = $(this);
                modal.find('#moduleId').val(moduleId);  // Set the moduleId in the hidden input field
            });



            $(document).ready(function () {
                var ATtable = $('#masterModulesTable').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": "{{ route('admin.modules.index') }}",  // Adjust to your route
                    "pageLength": 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    "fixedHeader": true,
                    dom: 'lfrtip',

                    buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Modules",
                        filename: 'Modules_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Modules"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Modules",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
                    // fixedColumns: {
                    //     leftColumns: 2,
                    // },
                    "columns": [
                        { "data": "id" },  // ID Column
                        { "data": "name", "class": "text-nowrap text-start" },  // Name Column

                        // Hidden Column with SVG checkmark if hidden_menu is true
                        {
                            "data": "hidden_menu",
                            "class": "text-nowrap text-start",
                            "render": function (data, type, row) {
                                if (data == 1) {
                                    return `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                                                                                                                                                                                            class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                                                                                                                                                                                                                            <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path>
                                                                                                                                                                                                                        </svg>`;
                                } else {
                                    return ''; // Return an empty string if hidden_menu is false (no icon)
                                }
                            }
                        },

                        // Parent Module Column
                        {
                            "data": null,
                            "class": "text-nowrap text-start",
                            "render": function (data, type, row) {
                                if (row.parent_id) {
                                    return row.parent_name || 'No Parent'; // Display parent name or 'No Parent'
                                } else {
                                    return 'No Parent'; // Display 'No Parent' if parent_id is 0
                                }
                            }
                        },

                        // Permissions column showing View | Create | Edit | Delete | Read and Sign
                        // {
                        //     "data": null,
                        //     "class": "text-nowrap",
                        //     "orderable": false,
                        //     "searchable": false,
                        //     "render": function (data, type, row) {
                        //         return 'View | Create | Edit | Delete | Read and Sign';  // Static permission string
                        //     }
                        // },
                        {
                            "data": "permissions",
                            "class": "text-nowrap m_title",
                            "orderable": false,
                            "searchable": false,
                        },

                        // Action buttons for Edit, Edit Permissions, and Delete
                        {
                            "data": null,
                            "class": "text-nowrap text-center",
                            "orderable": false,
                            "searchable": false,
                            "render": function (data, type, row) {
                                var editBtnId = 'editBtn_' + row.id;
                                var editPermBtnId = 'editPermBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;
                                return `
                                                                                                                                                                                                                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                                                                                                                                                                                                <button id="${editBtnId}" class="editBtn w-45px rounded-start" data-bs-toggle="modal" data-bs-target="#editNewModule" onclick="editModule(${row.id})">Edit</button>
                                                                                                                                                                                                                                <button id="${editPermBtnId}" class="greenBtn" data-module-id="${row.id}" data-bs-toggle="modal" data-bs-target="#editPermissions" onclick="editPermissions(${row.id})">Edit Permissions</button>
                                                                                                                                                                                                                                <button id="${deleteBtnId}" class="deleteBtn w-45px rounded-end" onclick="deleteModule(${row.id})">Delete</button>
                                                                                                                                                                                                                            </div>`;
                            }
                        }
                    ]
                });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                ATtable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                ATtable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                ATtable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                ATtable.button('.buttons-copy').trigger();
            });
                // Search functionality for DataTable
                $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
                    var searchText = $(this).val();
                    ATtable.search(searchText).draw();
                });

                // // Handle Delete button click
                // $('#masterModulesTable').on('click', '[id^="deleteBtn_"]', function () {
                //     if (confirm('Are you sure you want to delete this Module?')) {
                //         var id = $(this).data('id');
                //         deleteModule(id);
                //     }
                // });

                // Add button for opening the modal
                $(document).on('click', '#addMasterModule', function () {
                    $(this).find('input').val('');
                    $('#editModuleId').val('');
                    $("#modalLable").text("Add Master Module");
                    $("#actionBtn").text("Add");
                    $("#addMasterModuleModal").modal('show');
                });
            });

            // Function to delete the module
            function deleteModule(id) {
                if (!confirm('Are you sure you want to delete this Module?')) return;

                $.ajax({
                    url: '/modules/delete/' + id,
                    type: 'POST',
                    data: {
                        '_method': 'DELETE'
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {

                            location.reload();

                    },

                    error: function (xhr, status, error) {
                        console.error('Error deleting Module:', error);
                    }
                });
            }
            function editModule(moduleId) {
                $.ajax({
                    url: `/modules/${moduleId}/edit`, // Adjust this URL as necessary for your application
                    method: 'GET',
                    success: function (data) {
                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        // Populate the fields
                        $('#moduleId').val(data.module.id); // Set the module ID
                        $('#moduleName').val(data.module.name);
                        $('#subnames').val(data.module.subname);
                        $('#moduleLink').val(data.module.link);
                        $('#moduleIcon').val(data.module.icon);
                        $('#moduleHidden').prop('checked', data.module.hidden_menu);
                        $('#moduleNewTab').prop('checked', data.module.new_tab);
                        $('#moduleQuickLinks').prop('checked', data.module.quick_links);

                        // Set the selected parent module
                        $('#parentmoduleInputsss').empty(); // Clear existing options
                        $('#parentmoduleInputsss').append('<option value="">Select Parent Module</option>'); // Default option

                        // Populate parent module dropdown
                        data.parent_modules.forEach(function (parentModule) {
                            console.log('parentModule', parentModule.name);
                            $('#parentmoduleInputsss').append(
                                `<option value="${parentModule.id}" ${parentModule.id == data.module.parent_id ? 'selected' : ''}>
                                                                                                                                                                                ${parentModule.name}
                                                                                                                                                                            </option>`
                            );
                        });

                        // Show the modal
                        $('#editNewModule').modal('show');
                    },
                    error: function (xhr) {
                        console.error(xhr);
                        alert('Failed to fetch module data. Please try again.');
                    }
                });
            }

            // Function to handle editing permissions


            // Add the generateSubname function if it doesn't exist
            function generateSubname(name) {
                // Convert name to lowercase and replace spaces with hyphens
                return name.toLowerCase().replace(/\s+/g, ' '); // Replace spaces with hyphens
            }

            $('#nameInput').on('input', function () {
                var nameInput = $(this).val();  // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#permission_name').val(subname);  // Set the subname field with the generated value
            });
            $('#nameInput').on('input', function () {
                var nameInput = $(this).val();  // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#subname').val(subname);  // Set the subname field with the generated value
            });


            $('#moduleName').on('input', function () {
                var nameInput = $(this).val();  // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#subnames').val(subname);  // Set the subname field with the generated value
            });

            $(document).ready(function () {
                // Set up AJAX to include CSRF token
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#UpdateModuleChanges').on('click', function () {
                    var moduleId = $('#moduleId').val(); // Assuming you have a hidden input for module ID
                    var data = {
                        name: $('#moduleName').val(),
                        subname: $('#subnames').val(), // Make sure the ID matches the input field
                        link: $('#moduleLink').val(),
                        icon: $('#moduleIcon').val(),
                        hidden: $('#moduleHidden').is(':checked') ? 1 : 0, // Send 1 if checked, otherwise 0
                        new_tab: $('#moduleNewTab').is(':checked') ? 1 : 0, // Send 1 if checked, otherwise 0
                        quick_links: $('#moduleQuickLinks').is(':checked') ? 1 : 0, // Send 1 if checked, otherwise 0
                        parent_id: $('#parentmoduleInputsss').val()
                    };

                    $.ajax({
                        url: `/modules/update/${moduleId}`, // Adjust this URL as necessary for your application
                        method: 'POST',
                        data: data,
                        success: function (response) {

                            // alert(response.success);
                            $('#editNewModule').modal('hide');
                            // ATtable.ajax.reload(); // Reload the DataTable
                            setTimeout(function () {
                                location.reload();
                            }, 3000);

                        },
                        error: function (xhr) {
                            console.error(xhr);
                            // alert('Failed to update module. Please try again.');
                        }
                    });
                });
            });



            function Modules_save() {
                const id = document.getElementById('editModuleId').value; // Module ID
                const name = document.getElementById('nameInput').value;
                const parent_id = document.getElementById('parentmoduleInput').value; // Parent ID
                const permission_name = document.getElementById('permission_name').value; // Parent ID
                const subname = document.getElementById('subname').value;  // Correct
                const icon = document.getElementById('iconInput').value;
                const hidden_menu = document.getElementById('hiddenMenuCheckbox').checked ? 1 : 0;
                const new_tab = document.getElementById('newTabCheckbox').checked ? 1 : 0;
                const quick_links = document.getElementById('quicklinks').checked ? 1 : 0;

                const payload = {
                    id: id,
                    name: name,
                    parent_id: parent_id, // Updated
                    permission_name: permission_name,
                    subname: subname,
                    icon: icon,
                    hidden_menu: hidden_menu,
                    new_tab: new_tab,
                    quick_links: quick_links
                };

                const method = id ? 'PUT' : 'POST';

                $.ajax({
                    type: method,
                    url: '/modules/' + (id ? 'update/' + id : 'add'),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    success: function (response) {
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                    },
                    error: function (xhr, status, error) {
                        console.error('Error ' + (id ? 'updating' : 'saving') + ' module:', error);
                        toastr.error('Failed to ' + (id ? 'update' : 'save') + ' module');
                    }
                });
            }


        </script>
    @endpush
</x-default-layout>
<style>
    td.text-center.text-nowrap.m_title {
    text-transform: capitalize;
}
</style>
