<x-default-layout>
    @section('title')
        Gender Setting
    @endsection
    @includeIf('inner-navbar')
    @include('pages.apps.inner-navbar')

    <div class="row mt-2">

        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                data-bs-target="#addNewGender">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add Gender
            </button>
        </div>
        <div class="col mt-1 ">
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
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
            <thead class="h-25px">
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Created By</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated By</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
                </tr>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">User</th>
                    <th class="text-center align-middle text-nowrap px-5">Time</th>
                    <th class="text-center align-middle text-nowrap px-5">User</th>
                    <th class="text-center align-middle text-nowrap px-5">Time</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Male</td>
                    <td>Jannat Khan</td>
                    <td>2024-06-06 13:51</td>
                    <td>Jannat Khan</td>
                    <td>2024-06-16 18:23</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">

                            <button type="button" class="editBtn h-25px rounded-start w-65px"
                                data-id="10">Edit</button>
                            <button type="submit" class="deleteBtn h-25px rounded-end w-65px">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
    <div class="modal fade" id="addNewGender" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Gender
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
                                <input type="text" name="" class="input rounded h-25px">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-4">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0 px-1">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>

</x-default-layout>
