<x-default-layout>
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .tree-node::before {
                content: '';
                position: absolute;
                top: 25px;
                left: 0;
                width: 12px;
                height: 3px;
                background: #bed7ff;
            }

            .tree-node::after {
                content: '';
                position: absolute;
                top: 1px;
                left: 0px;
                width: 3px;
                height: 100%;
                background: #3B82F6;
            }

            .tree-node:last-child::after {
                height: 27px;
            }

            .icon-choice {
                font-size: 24px;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.2s;
            }

            .icon-choice:hover {
                background-color: #f0f0f0;
                border-color: #aaa;
            }


            /* ✅ Remove horizontal line from first-level nodes */
            #treeRoot>.tree-node::before {
                content: none;
            }

            #treeRoot>.tree-node::after {
                content: none;
            }

            .shadow-sm {
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            }

            .children {
                /* border-left: 3px solid #3B82F6; */
                margin-left: 20px;
                position: relative;
            }

            .tree-container {
                list-style-type: none;
                padding-left: 0;
            }

            .sortable-placeholder {
                border: 2px dashed #9e9e9e;
                height: 40px;
                margin-bottom: 10px;
            }

            .custom-tooltip {
                top: 45px;
                display: none;
                left: 230px;
                z-index: 999;
                border: 1px solid #9e9e9e;
                box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.2);
            }

            .color-dot {
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
                transition: transform 0.2s;
            }

            .color-dot:hover {
                transform: scale(1.1);
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
            }

            .color-dot-text {
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
                transition: transform 0.2s;
            }

            .color-dot-text:hover {
                transform: scale(1.1);
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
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

    <div class="navigation mt-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Module List')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                        data-bs-toggle="tab" href="#modulesList" aria-selected="true" role="tab" tabindex="-1">
                        Module List</button>
                </li>
            @endcan

            @can('Module Map')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0  "
                        data-bs-toggle="tab" id="service_sla" href="#modulesMap" aria-selected="false" role="tab"
                        tabindex="-1">
                        Module Map</button>
                </li>
            @endcan

        </ul>
    </div>

    <div class="tab-content">
        @can('Module List')
            <div class="tab-pane fade show active tableStandard" id="modulesList" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="row mt-2">
                    <div class="col">
                        <div class="add-button mt-1 text-md-start">
                            @can('Module List Create')
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                                    data-bs-target="#addNewModule">
                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                    Add New Module
                                </button>
                            @endcan

                        </div>
                    </div>
                    <div class="col-sm-6 mt-1 ">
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                        Clipboard</button>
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
        @endcan

        <!-- ------------services tab----------- -->
        @can('Module Map')
            <div class="tab-pane fade tableStandard" id="modulesMap" role="tabpanel" aria-labelledby="flightsTab-tab">
                @can('Module Map Create')
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-3" id="newModuleBtn">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add New Module
                    </button>
                @endcan

                <div class="row">
                    <div class="col-5">
                        <ul class="tree-container" id="treeRoot"></ul>
                    </div>
                    <div class="col">
                        <!-- Settings Icon (Fixed Button) -->
                        <div id="settingsToggleBtn"
                            class="position-fixed top-50 end-0 translate-middle-y bg-dark text-white p-2 rounded-start shadow"
                            style="cursor:pointer; z-index: 1050;">
                            <i class="fa fa-cog fa-lg"></i>
                        </div>

                        <!-- Right Sidebar -->
                        <div id="settingsSidebar" class="position-fixed top-0 end-0 h-100 bg-light shadow-lg p-4"
                            style="width: 300px; transform: translateX(100%); transition: transform 0.3s ease; z-index: 1049;">
                            <!-- Sidebar Options Panel -->
                            <button class="btn-close position-absolute top-0 end-0 m-3" id="closeSidebar"></button>

                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0">Sidebar Options</h6>
                                    <button class="btn btn-dark btn-sm rounded-pill px-3" id="restoreDefault">Restore
                                        Default</button>
                                </div>

                                <div class="border p-3 rounded shadow-sm">
                                    <p class="text-primary text-center fw-semibold mb-2">Choose Background Color</p>

                                    <!-- Preset Color Circles -->
                                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                                        <!-- First Row -->
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-primary"
                                            data-color="#0d6efd"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-secondary"
                                            data-color="#6c757d"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-success"
                                            data-color="#198754"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-warning"
                                            data-color="#ffc107"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-danger"
                                            data-color="#dc3545"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-light border"
                                            data-color="#f8f9fa"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-dark"
                                            data-color="#212529"></span>
                                        <span
                                            class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-purple"
                                            style="background-color: #6f42c1;" data-color="#6f42c1"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #343a40;" data-color="#343a40"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #495057;" data-color="#495057"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #adb5bd;" data-color="#adb5bd"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #f1c0e8;" data-color="#f1c0e8"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #d1e7dd;" data-color="#d1e7dd"></span>
                                        <span class="color-dot h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #ffffff; border: 1px solid #ccc;"
                                            data-color="#ffffff"></span>
                                    </div>

                                    <!-- Custom Color Picker -->
                                    <div class="text-center mt-3">
                                        <p class="text-primary text-center fw-semibold mb-2">Custom Selection</p>
                                        <div class="d-flex justify-content-center mb-3">
                                            <input type="color" id="customColor"
                                                class="form-control form-control-color rounded-circle border h-30px w-30px"
                                                value="#ffffff"
                                                title="Choose custom color"style="border: 1px solid #ccc;box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);">
                                        </div>
                                    </div>
                                </div>

                                <div class="border p-3 rounded shadow-sm mt-3">
                                    <p class="text-primary text-center fw-semibold mb-2">Choose Text Color</p>

                                    <!-- Preset Color Circles -->
                                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                                        <!-- First Row -->
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-primary"
                                            data-color="#0d6efd"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-secondary"
                                            data-color="#6c757d"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-success"
                                            data-color="#198754"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-warning"
                                            data-color="#ffc107"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-danger"
                                            data-color="#dc3545"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-light border"
                                            data-color="#f8f9fa"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-dark"
                                            data-color="#212529"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block bg-purple"
                                            style="background-color: #6f42c1;" data-color="#6f42c1"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #343a40;" data-color="#343a40"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #495057;" data-color="#495057"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #adb5bd;" data-color="#adb5bd"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #f1c0e8;" data-color="#f1c0e8"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #d1e7dd;" data-color="#d1e7dd"></span>
                                        <span
                                            class="color-dot-text h-30px w-30px rounded-circle cursor-pointer d-inline-block"
                                            style="background-color: #ffffff; border: 1px solid #ccc;"
                                            data-color="#ffffff"></span>
                                    </div>

                                    <!-- Custom Color Picker -->
                                    <div class="text-center mt-3">
                                        <p class="text-primary text-center fw-semibold mb-2">Custom Selection</p>
                                        <div class="d-flex justify-content-center mb-3">
                                            <input type="color" id="customTextColor"
                                                class="form-control form-control-color rounded-circle border h-30px w-30px"
                                                value="#ffffff"
                                                title="Choose custom color"style="border: 1px solid #ccc;box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        @endcan

    </div>
    <div class="modal fade" id="addNewModule" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Module
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" id="nameInput" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        @php
                            $parent_module = DB::table('modules')->get(); // Fetch all records from 'modules' table
                        @endphp

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Parent Module</label>
                            <div class="input-group">
                                <select id="parentmoduleInput" class="input rounded"
                                    {{ $parent_module->isEmpty() ? 'disabled' : '' }}>
                                    <option value="">
                                        {{ $parent_module->isEmpty() ? 'No Parents Module Available' : 'Select  Parents  Module' }}
                                    </option>
                                    @foreach ($parent_module as $module)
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
                                <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox"
                                    value="" id="quicklinks">
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="editModuleId">
                <div class="modal-footer py-4">
                    <button id="actionBtn" onclick="Modules_save()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" id="moduleName" autocomplete="off"
                                    class="input rounded" value="">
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
                                <input type="hidden" id="permission_name" class="input rounded" placeholder=""
                                    readonly>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Subname</label>
                            <div class="input-group">
                                <input required="" type="text" id="subnames" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Icon</label>
                            <div class="input-group">
                                <input required="" type="text" id="moduleIcon" autocomplete="off"
                                    class="input rounded" value="">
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
                <div class="modal-footer py-4">
                    <button id="UpdateModuleChanges"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                <div class="modal-footer py-4">
                    <button id="savePermissionsBtn"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required type="text" id="updatePermissionName" name="text"
                                    autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hidden input to store the moduleId -->
                <input type="hidden" id="moduleIdforupdate" name="moduleId" value="">
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                        data-bs-target="#editPermissions" data-bs-toggle="modal"><i
                            class="fa-arrow-left fa-solid"></i> Back</button>
                    <button id="UpdatePermission"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Icon Picker Modal -->
    <div class="modal fade" id="iconPickerModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Select an Icon
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn close-icon-picker"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-wrap gap-2">
                        <!-- List of icons -->
                        <span class="icon-choice fa fa-user"></span>
                        <span class="icon-choice fa fa-lock"></span>
                        <span class="icon-choice fa fa-home"></span>
                        <span class="icon-choice fa fa-envelope"></span>
                        <span class="icon-choice fa fa-phone"></span>
                        <span class="icon-choice fa fa-globe"></span>
                        <span class="icon-choice fa fa-heart"></span>
                        <span class="icon-choice fa fa-camera"></span>
                        <span class="icon-choice fa fa-car"></span>
                        <span class="icon-choice fa fa-cloud"></span>
                        <span class="icon-choice fa fa-edit"></span>
                        <span class="icon-choice fa fa-eye"></span>
                        <span class="icon-choice fa fa-map"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            function createNode(level = 1) {

                const node = $('<li class="tree-node p-3 cursor-move position-relative"></li>');

                const wrapper = $(
                    '<div style="display: inline-flex; align-items: center;" class="p-2 shadow-sm bg-light"></div>');
                const toggleIcon = $('<span class="toggle-icon me-2" style="cursor:pointer;">&#9654;</span>');
                toggleIcon.hide(); // Initially hidden

                const input = $(
                    '<input type="text" class="w-200px mx-1 px-2 py-1 input rounded bg-light dragInput" value="New input">');

                const iconGroup = $('<div class="d-inline-flex align-items-center ms-2"></div>');

                // Your custom Edit icon
                const editIcon = $(`
                   <span class="edit-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor"
                    class="w-6 h-6 h-25px w-25px cursor-pointer"
                    data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                    data-kt-menu-attach="parent" data-kt-menu-placement="right">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </span>
            `);

                // Your custom Add button
                const addBtn = $(`
                <button class="button ms-1 border-0 px-1 bg-transparent add-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                        <path d="M8 12H16" stroke-width="1.5"></path>
                        <path d="M12 16V8" stroke-width="1.5"></path>
                    </svg>
                </button>
            `);

                // Your custom Remove button
                const removeBtn = $(`
                <button class="button border-0 bg-transparent px-0 remove-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                    </svg>
                </button>
            `);

                const tooltip = $(
                    `          <div class="custom-tooltip w-550px p-2 rounded bg-white position-absolute">
                <div class="row align-items-center">
                    <div class="col-sm-4 d-flex align-items-center ps-6">
                        <p class="w-75px mb-0">Module:</p>
                        <div class="form-check form-switch float-end mt-1">
                            <input type="checkbox" class="form-check-input" value="1">
                            <label class="form-check-label mt-1">On</label>
                        </div>
                    </div>
                    <div class="col-sm-3 d-flex align-items-center">
                        <label class="w-95px mb-0">Quick Links</label>
                        <div class="input-group form-check w-50px h-15px mb-0 ps-3 mt-1">
                            <input class="border-dark border-opacity-50 h-15px w-15px" type="checkbox" id="quicklinks">
                        </div>
                    </div>
                    <div class="col-sm-5 d-flex align-items-center">
                        <label class="w-50px mb-0">Icon</label>
                    <div class="input-group w-200px">
                        <input type="text" readonly class="icon-input input rounded bg-light cursor-pointer w-100px" placeholder="Choose icon" />
                        <button type="button" class="btn btn-sm btn-secondary icon-picker-btn ms-1">🔍</button>
                    </div>

                    </div>
                </div>
            </div>`
                );

                const childrenContainer = $('<ul class="children tree-container"></ul>');

                iconGroup.append(editIcon, addBtn, removeBtn);
                wrapper.append(toggleIcon);
                toggleIcon.on('click', function() {
                    const isExpanded = childrenContainer.is(':visible');
                    if (isExpanded) {
                        childrenContainer.slideUp();
                        toggleIcon.html('&#9654;'); // Right arrow
                    } else {
                        childrenContainer.slideDown();
                        toggleIcon.html('&#9660;'); // Down arrow
                    }
                });

                wrapper.append(input, iconGroup, tooltip);

                node.append(wrapper);
                node.append(childrenContainer);

                // Tooltip toggle
                editIcon.on('click', function(e) {
                    e.stopPropagation();
                    $('.custom-tooltip').not(tooltip).hide();
                    tooltip.toggle();
                });

                // Add new child node
                addBtn.on('click', function() {
                    const childNode = createNode(getNodeLevel(node) + 1);
                    childrenContainer.append(childNode).slideDown();
                    toggleIcon.html('&#9660;').show(); // Show down arrow
                    refreshSortable();
                    updateNodeLevels($('#treeRoot'), 1);
                });


                // Remove current node
                removeBtn.on('click', function() {
                    node.remove();
                    updateNodeLevels($('#treeRoot'), 1);
                    if (childrenContainer.children().length === 0) {
                        toggleIcon.hide();
                    }

                });

                return node;
            }

            function getNodeLevel(node) {
                let level = 1;
                while (node.closest('ul').parent('.tree-node').length > 0) {
                    node = node.closest('ul').parent('.tree-node');
                    level++;
                }
                return level;
            }


            function updateNodeLevels(container, level) {
                container.children('.tree-node').each(function() {
                    const node = $(this);
                    const currentLevel = getNodeLevel(node);
                    const addBtn = node.find('> div .add-btn');

                    if (currentLevel >= 3) {
                        addBtn.hide();
                    } else {
                        addBtn.show();
                    }

                    updateNodeLevels(node.find('> .children'), level + 1);
                });
            }

            function refreshSortable() {
                $('.tree-container').sortable({
                    connectWith: '.tree-container',
                    placeholder: 'sortable-placeholder',
                    tolerance: 'pointer',
                    items: '> .tree-node:has(input.dragInput)',

                    start: function(event, ui) {
                        ui.item.data('startParent', ui.item.parent());
                    },
                    stop: function(event, ui) {
                        const item = ui.item;
                        const parentNode = item.parent().closest('.tree-node');
                        const newLevel = getNodeLevel(item);

                        if (newLevel > 3) {
                            // Revert move
                            const originalParent = item.data('startParent');
                            originalParent.append(item);
                            alert("Maximum nesting level (3) exceeded.");
                        }

                        updateNodeLevels($('#treeRoot'), 1);
                    }
                }).disableSelection();
            }


            $(document).ready(function() {
                $('#newModuleBtn').on('click', function() {
                    const newNode = createNode(1);
                    $('#treeRoot').append(newNode);
                    refreshSortable();
                    updateNodeLevels($('#treeRoot'), 1);
                });

                refreshSortable();
                updateNodeLevels($('#treeRoot'), 1);
                let currentIconInput = null;

                $(document).on('click', '.icon-picker-btn, .icon-input', function() {
                    currentIconInput = $(this).closest('.input-group').find('.icon-input');
                    const iconModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));
                    iconModal.show();

                });

                $(document).on('click', '.icon-choice', function() {
                    const selectedClass = $(this).attr('class').replace('icon-choice ', '');
                    if (currentIconInput) {
                        currentIconInput.val(selectedClass);
                        currentIconInput.prev('.icon-preview').remove(); // Optional: remove old preview
                        currentIconInput.before(
                            `<span class="icon-preview ${selectedClass} me-2 mt-2"></span>`
                        ); // Show selected icon
                    }
                    bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();

                });

                $('.close-icon-picker').on('click', function() {
                    bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();

                });

            });
            $(document).ready(function() {
                // Apply preset color
                $('.color-dot').on('click', function() {
                    const color = $(this).data('color');
                    $('body').css('background-color', color);
                });

                // Custom color picker
                $('#customColor').on('input', function() {
                    $('body').css('background-color', $(this).val());
                });

                // Restore Default
                $('#restoreDefault').on('click', function() {
                    $('body').css('background-color', '#ffffff'); // or any default
                    $('body').css('color', '#00000'); // or any default
                });
                // Apply preset color
                $('.color-dot-text').on('click', function() {
                    const color = $(this).data('color');
                    $('body').css('color', color);
                });

                // Custom color picker
                $('#customTextColor').on('input', function() {
                    $('body').css('color', $(this).val());
                });
                // Toggle sidebar open/close
                $('#settingsToggleBtn').on('click', function() {
                    $('#settingsSidebar').css('transform', function(i, current) {
                        return current === 'translateX(0%)' ? 'translateX(100%)' : 'translateX(0%)';
                    });
                });
                $('#closeSidebar').on('click', function() {
                    $('#settingsSidebar').css('transform', 'translateX(100%)');
                });

            });
        </script>

        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true, // Enable search
                    selectAll: false, // Disable 'Select All' option
                    enableFiltering: true, // Enable search filter
                    maxHeight: 200, // Limit the dropdown height
                    onChange: function(option, checked) {
                        // Deselect all other options if one is selected
                        $('.multiselect option').not(option).prop('selected', false);
                        $('.multiselect').multiselect('refresh');
                    }
                });
            });

            $('#savePermission').on('click', function(e) {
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
                    success: function(response) {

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
                    error: function(xhr) {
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
            $('#editPermissions').on('show.bs.modal', function(event) {
                var moduleId = $(event.relatedTarget).data('module-id'); // Get the module ID from the button
                $('#moduleIds').val(moduleId);
                $('#moduleIdforupdate').val(moduleId);

                // Populate permissions for the given module ID
                populatePermissionData(moduleId);
            });

            // Function to populate permissions table dynamically
            function populatePermissionData(moduleId) {
                $.ajax({
                    url: '/permissions/' + moduleId, // Fetch permissions for the specific module ID
                    method: 'GET',
                    success: function(response) {
                        console.log('response:', response);
                        var tbody = $('#editPermissions tbody');
                        tbody.empty(); // Clear existing rows

                        // Assuming response returns all permissions, map each permission to the module's rights
                        var permissionsList = [{
                                name: 'view',
                                id: 1
                            },
                            {
                                name: 'create',
                                id: 2
                            },
                            {
                                name: 'edit',
                                id: 3
                            },
                            {
                                name: 'update',
                                id: 4
                            },
                            {
                                name: 'delete',
                                id: 5
                            }
                        ];

                        // Iterate over each fixed permission and match it with the module-specific rights
                        permissionsList.forEach(function(fixedPermission) {
                            // Find the corresponding permission in the response (if any)
                            var modulePermission = response.find(function(p) {
                                return p.name === fixedPermission.name;
                            });

                            // Determine which radio should be checked
                            var checkedAll = modulePermission && modulePermission.rights === 'All' ?
                                'checked' : '';
                            var checkedDept = modulePermission && modulePermission.rights === 'Dept' ?
                                'checked' : '';
                            var checkedNone = modulePermission && modulePermission.rights === 'None' ?
                                'checked' : '';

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
                    error: function() {
                        alert('An error occurred while fetching permissions.');
                    }
                });
            }



            // Function to save permission changes
            $('#savePermissionsBtn').on('click', function(e) {
                e.preventDefault();

                // Gather selected permissions
                var permissionData = [];
                $('#editPermissions tbody tr').each(function() {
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
                    url: '/permissions/save', // Adjust URL as needed
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}', // Include CSRF token
                        permissions: permissionData
                    },
                    success: function(response) {
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        // if (response.success) {
                        //     alert('Permissions saved successfully');
                        //     $('#editPermissions').modal('hide');
                        // } else {
                        //     alert('Failed to save permissions');
                        // }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });
            });

            // Function to handle delete permission
            $(document).on('click', '.deleteBtns', function() {
                var permissionId = $(this).data('permission-id');

                // Show confirmation dialog with permission ID
                if (confirm('Are you sure you want to delete permission ID ' + permissionId + '?')) {
                    $.ajax({
                        url: '/permissions/delete/' + permissionId,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}' // Include CSRF token for Laravel
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                // Refresh the permissions table after deletion
                                populatePermissionData(response.data); // Reload data using the module ID
                            } else {
                                alert('Failed to delete permission');
                            }
                        },
                        error: function() {
                            alert('An error occurred while deleting the permission.');
                        }
                    });
                }
            });


            // Function to handle edit permission
            $(document).on('click', '.editBtns', function() {
                var permissionId = $(this).data('permission-id');

                // Fetch the current permission details from the server (you can optimize by passing this with the first request)
                $.ajax({
                    url: '/permissions/edit/' + permissionId,
                    method: 'GET',
                    success: function(response) {
                        // Populate the modal input field with the current permission name
                        $('#updatePermissionName').val(response.name);
                        $('#moduleIdforupdate').val(response
                            .id); // Set moduleId in the hidden field if needed
                        $('#editpermission').modal('show'); // Show the modal
                        $('#savePermission').data('permission-id',
                            permissionId); // Store permissionId in the update button
                    },
                    error: function() {
                        alert('Failed to fetch permission details.');
                    }
                });
            });


            $(document).on('click', '#UpdatePermission', function() {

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
                        _token: '{{ csrf_token() }}', // Include CSRF token
                        name: permissionName,
                        module_id: $('#moduleIds').val() // Include module ID if needed
                    },
                    success: function(response) {
                        if (response.success) {
                            // Close modal and reload permission data
                            $('#editpermission').modal('hide');
                            populatePermissionData(permissionId); // Reload data
                        } else {
                            alert('Failed to update permission.');
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating the permission.');
                    }
                });
            });

            // When 'Add New Permission' button is clicked and modal is shown
            // When opening the Add Permission modal
            $('#addpermission').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var moduleId = button.data('module-id'); // Extract moduleId from data-* attribute

                var modal = $(this);
                modal.find('#moduleId').val(moduleId); // Set the moduleId in the hidden input field
            });



            $(document).ready(function() {
                var ATtable = $('#masterModulesTable').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": "{{ route('admin.modules.index') }}", // Adjust to your route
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
                    "columns": [{
                            "data": "id"
                        }, // ID Column
                        {
                            "data": "name",
                            "class": "text-nowrap text-start"
                        }, // Name Column

                        // Hidden Column with SVG checkmark if hidden_menu is true
                        {
                            "data": "hidden_menu",
                            "class": "text-nowrap text-start",
                            "render": function(data, type, row) {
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
                            "render": function(data, type, row) {
                                if (row.parent_id) {
                                    return row.parent_name ||
                                        'No Parent'; // Display parent name or 'No Parent'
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
                            "render": function(data, type, row) {
                                var editBtnId = 'editBtn_' + row.id;
                                var editPermBtnId = 'editPermBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;
                                return `
                                                                                                                                                                                                                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                                                                                                                                                                                                @can('Module List Edit')
                                                                                                                                                                                                                                    
                                                                                                                                                                                                                                <button id="${editBtnId}" class="editBtn w-45px rounded-start" data-bs-toggle="modal" data-bs-target="#editNewModule" onclick="editModule(${row.id})">Edit</button>
                                                                                                                                                                                                                                @endcan
                                                                                                                                                                                                                                @can('Edit Permissions')
                                                                                                                                                                                                                                    
                                                                                                                                                                                                                                <button id="${editPermBtnId}" class="greenBtn" data-module-id="${row.id}" data-bs-toggle="modal" data-bs-target="#editPermissions" onclick="editPermissions(${row.id})">Edit Permissions</button>
                                                                                                                                                                                                                                @endcan
                                                                                                                                                                                                                                @can('Module List Edit')
                                                                                                                                                                                                                                    
                                                                                                                                                                                                                                <button id="${deleteBtnId}" class="deleteBtn w-45px rounded-end" onclick="deleteModule(${row.id})">Delete</button>
                                                                                                                                                                                                                                @endcan
                                                                                                                                                                                                                            </div>`;
                            }
                        }
                    ],
                    "order": [],
                    "columnDefs": [{
                        "orderable": true, 
                        "sorting": false, 
                    }],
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
                $('[data-kt-docs-table-filter="search"]').on('keyup', function() {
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
                $(document).on('click', '#addMasterModule', function() {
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
                    success: function(response) {

                        location.reload();

                    },

                    error: function(xhr, status, error) {
                        console.error('Error deleting Module:', error);
                    }
                });
            }

            function editModule(moduleId) {
                $.ajax({
                    url: `/modules/${moduleId}/edit`, // Adjust this URL as necessary for your application
                    method: 'GET',
                    success: function(data) {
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
                        $('#parentmoduleInputsss').append(
                            '<option value="">Select Parent Module</option>'); // Default option

                        // Populate parent module dropdown
                        data.parent_modules.forEach(function(parentModule) {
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
                    error: function(xhr) {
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

            $('#nameInput').on('input', function() {
                var nameInput = $(this).val(); // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#permission_name').val(subname); // Set the subname field with the generated value
            });
            $('#nameInput').on('input', function() {
                var nameInput = $(this).val(); // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#subname').val(subname); // Set the subname field with the generated value
            });


            $('#moduleName').on('input', function() {
                var nameInput = $(this).val(); // Get the value of the name input
                var subname = generateSubname(nameInput); // Generate subname from the input
                $('#subnames').val(subname); // Set the subname field with the generated value
            });

            $(document).ready(function() {
                // Set up AJAX to include CSRF token
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#UpdateModuleChanges').on('click', function() {
                    var moduleId = $('#moduleId').val(); // Assuming you have a hidden input for module ID
                    var data = {
                        name: $('#moduleName').val(),
                        subname: $('#subnames').val(), // Make sure the ID matches the input field
                        link: $('#moduleLink').val(),
                        icon: $('#moduleIcon').val(),
                        hidden: $('#moduleHidden').is(':checked') ? 1 : 0, // Send 1 if checked, otherwise 0
                        new_tab: $('#moduleNewTab').is(':checked') ? 1 :
                        0, // Send 1 if checked, otherwise 0
                        quick_links: $('#moduleQuickLinks').is(':checked') ? 1 :
                        0, // Send 1 if checked, otherwise 0
                        parent_id: $('#parentmoduleInputsss').val()
                    };

                    $.ajax({
                        url: `/modules/update/${moduleId}`, // Adjust this URL as necessary for your application
                        method: 'POST',
                        data: data,
                        success: function(response) {

                            // alert(response.success);
                            $('#editNewModule').modal('hide');
                            // ATtable.ajax.reload(); // Reload the DataTable
                            setTimeout(function() {
                                location.reload();
                            }, 3000);

                        },
                        error: function(xhr) {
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
                const subname = document.getElementById('subname').value; // Correct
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
                    success: function(response) {
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error ' + (id ? 'updating' : 'saving') + ' module:', error);
                        toastr.error('Failed to ' + (id ? 'update' : 'save') + ' module');
                    }
                });
            }
        </script>
    @endpush
</x-default-layout>
