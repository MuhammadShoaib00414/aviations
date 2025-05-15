<div class="row mt-2">
    <div class="add-button col-sm-6 col-lg-3 mt-1 text-md-start">
        @can('Department Create')
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewDepartment">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Department
            </button>
        @endcan
    </div>
    <div class="col-sm-12 col-lg-9 mt-1 ">
        <div class="d-flex justify-content-end exportBtns mt-1">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                        Clipboard
                    </button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel1">Export to
                        Excel
                    </button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv1">Export to
                        CSV
                    </button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf1">Export to
                        PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="departmentTable">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5">No</th>
            <th class="text-center align-middle text-nowrap px-5">Name</th>
            <th class="text-center align-middle text-nowrap px-5">Abbr</th>
            <th class="text-center align-middle text-nowrap px-5">Staff Count</th>
            <th class="text-center align-middle text-nowrap px-5">Sub Department</th>
            <th class="text-center align-middle text-nowrap px-5">Library</th>
            <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
            <th class="text-center align-middle text-nowrap px-5">Action</th>
        </tr>
        </thead>

        <tbody>

        </tbody>
    </table>
</div>


<!-- Delete confirmation modal -->

<!-- Hidden input to store Laravel route -->
<input type="hidden" id="deleteDepartmentRoute" value="{{ route('admin.departments.destroy', 'DEPARTMENT_ID') }}">

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog"
     aria-labelledby="confirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-light" id="confirmDeleteLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Confirm Delete
                </h5>
                <button type="button" class="close w-30px rounded-circle"
                        data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2 p-10 fs-6 fw-semibold">
                Are you sure you want to delete department "<span id="deleteDepartmentName"></span>"?
            </div>
            <div class="modal-footer pt-0">
                <form id="deleteDepartmentForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
                <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>



{{--Delete Department--}}
    <input type="hidden" id="deleteDepartmentRoute" value="{{ route('admin.departments.destroy', 'DEPARTMENT_ID') }}">

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog"
         aria-labelledby="confirmDeleteLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light" id="confirmDeleteLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Confirm Delete
                    </h5>
                    <button type="button" class="close w-30px rounded-circle"
                            data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2 p-10 fs-6 fw-semibold">
                    Are you sure you want to delete department "<span id="deleteDepartmentName"></span>"?
                </div>
                <div class="modal-footer pt-0">
                    <form id="deleteDepartmentForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>


    {{-- Edit Department Model --}}

<div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-labelledby="editDepartmentLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="editdepartmentrForm">
                @csrf

                <input type="hidden" id="dep_id">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1"
                             src="{{ asset('assets/media/modal-icon.png') }}"
                             height="35px">
                        Edit Department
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
                            <div class="input-group w-75">

                                <input type="text" class="input rounded"
                                       id="name" name="name">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">abbr</label>
                            <div class="input-group w-75">

                                <input type="text" class="input rounded"
                                       id="abbr" name="abbr">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Library</label>
                            <div class="input-group w-25px ps-2">
                                <input class="input rounded h-20px w-20px"
                                       type="checkbox" id="library" name="library">
                            </div>
                        </div>



                        <div class="col-sm-12 d-flex mt-4">

                            <label class="w-150px" for="sub_department">Sub
                                Department</label>
                            <div class="input-group w-25px ps-2">

                                <input class="input rounded h-20px w-20px subDep_checkbox"
                                       type="checkbox" id="toggleInputButton"
                                       name="sub_department">
                            </div>
                        </div>
                        <div id="toggleInput" class="subDep_field" style="display: none;">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px"
                                           for="sub_department_name">Sub Department
                                        Name</label>
                                    <div class="input-group w-75">
                                        <input type="text"
                                               class="input rounded"
                                               id="sub_department_name"
                                               name="sub_department_name">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                            class="submitButton updateDepBtn h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>



<form action="{{ route('admin.departments.store') }}" method="POST">
    @csrf
    <div class="modal fade" id="addNewDepartment" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Department
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group w-75">
                                <input required type="text" name="name" autocomplete="off"
                                       class="input rounded" value="">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">abbr</label>
                            <div class="input-group w-75">
                                <input required type="text" name="abbr" autocomplete="off"
                                       class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Library</label>
                            <div class="input-group w-25px ps-2">
                                <input type="checkbox" name="library" autocomplete="off"
                                       class="input rounded h-20px w-20px" value="1">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-150px">Sub department</label>
                            <div class="input-group w-25px ps-2">
                                <input type="checkbox" id="toggleInputButton" name="sub_department"
                                       autocomplete="off" class="input rounded h-20px w-20px subDep_checkbox" value="1">
                            </div>
                        </div>
                        <div id="toggleInput" class="subDep_field" style="display: none;">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Name</label>
                                    <div class="input-group w-75">
                                        <input type="text" name="sub_department_name" autocomplete="off"
                                               class="input rounded">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
</form>




