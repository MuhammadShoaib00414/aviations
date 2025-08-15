<x-default-layout>
    @section('title')
        Gender Setting
    @endsection
    @includeIf('inner-navbar')
    @include('pages.apps.inner-navbar')

    <div class="row mt-2">

        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start">
            @can('Gender Setting Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewGender">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Gender
                </button>
            @endcan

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
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="genderTable">
            <thead class="h-20px">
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
                <form method="post" id="addGenderForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">
                                    <input type="text" name="name" id="name" class="input rounded h-25px">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0 px-1">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editNewGender" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Gender
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form method="post" id="editGenderForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">
                                    <input type="text" name="name" id="name"
                                        class="input rounded h-25px">
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="genderId" id="genderId">

                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0 px-1">Save<i
                                class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                function DataTableInitialize() {

                    if ($.fn.DataTable.isDataTable('#genderTable')) {
                        $('#genderTable').DataTable().destroy();
                    }

                    const genderTable = $('#genderTable').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        ajax: {
                            url: '/genders-data',
                            type: 'GET',
                        },
                        initComplete: function() {
                            const $tableWrapper = $('#genderTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        columns: [{
                                data: null,
                                name: 'serial',
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            {
                                data: 'name',
                                name: 'name'
                            },
                            {
                                data: 'created_by',
                                name: 'created_by'
                            },
                            {
                                data: 'created_date',
                                name: 'created_date'
                            },
                            {
                                data: 'updated_by',
                                name: 'updated_by'
                            },
                            {
                                data: 'updated_date',
                                name: 'updated_date'
                            },
                            {
                                data: 'actions',
                                name: 'actions',
                                class: 'text-center',
                                orderable: false,
                                searchable: false
                            },
                        ],
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    });
                }

                DataTableInitialize();

                $('#addNewGender').on('hidden.bs.modal', function() {
                    $('#addGenderForm')[0].reset();
                });


                $('#addGenderForm').on('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('hr.gender.settings.store') }}",
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            DataTableInitialize();
                            $('#addNewGender').modal('hide');
                            $('#addGenderForm')[0].reset();
                        },
                        error: function(xhr) {
                            $('#response-message').text('Something went wrong.').css('color',
                                'red');
                        }
                    });
                });

                $('#genderTable').on('click', '.edit-btn', function() {
                    const id = $(this).data('id');


                    $.ajax({
                        url: `/genders/${id}/edit`,
                        type: 'GET',
                        success: function(response) {
                            const gender = response.gender;
                            $("#editGenderForm input[name='name']").val(gender.name);
                            $("#genderId").val(gender.id);
                            $('#editNewGender').modal('show');

                        },
                        error: function(xhr) {
                            console.log(xhr);
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Failed to fetch gender data.',
                            });
                        },
                    });
                });

                $('#editGenderForm').on('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('hr.gender.settings.update') }}",
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            DataTableInitialize();
                            $('#editNewGender').modal('hide');
                            $('#editGenderForm')[0].reset();
                        },
                        error: function(xhr) {
                            $('#response-message').text('Something went wrong.').css('color',
                                'red');
                        }
                    });
                });

                $('#genderTable').on('click', '.delete-btn', function() {
                    const id = $(this).data('id');
                    if (confirm("Are you sure you want to delete this?")) {

                        $.ajax({
                            url: `/genders/${id}/delete`,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}',
                            },
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                DataTableInitialize();

                            },
                            error: function(xhr) {
                                alert('Error deleting gender');
                            },
                        });
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
