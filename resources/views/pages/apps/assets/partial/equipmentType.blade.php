<div class="row">
    @can('Equipment Type')
        <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-9">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addEquipmentsNewType" id="addAssetType">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Equipment Type
        </button>
    </div>
    @endcan
    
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
<!-- Device Data Table -->
<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="equipmentTypeTable">
        <thead class="h-20px">
            <tr>
                <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                <th class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
            </tr>
            <tr>
                <th>User</th>
                <th>Datetime</th>
                <th>User</th>
                <th>Datetime</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>
<div class="modal fade" id="addEquipmentsNewType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold" id="EquipmentTypeModelTitle">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Equipment Type
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="Equipment_type">
                @csrf

                <div class="modal-body py-2">
                    <input type="hidden" id="ActionMethod" name="ActionMethod" value="add">
                    <input type="hidden" id="equipmentTypeId" name="equipmentTypeId" value="">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Equipment Type</label>
                            <div class="input-group">
                                <input required="" name="name" type="text" autocomplete="off"
                                    class="input rounded" value="" id="Ename">
                                <span class="text-danger" id="nameError"></span>
                            </div>
                        </div>
                    </div>

                </div>
                <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                <div class="modal-footer pt-0">

                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>

    </div>
</div>
{{-- Equipment Type Js Code Here --}}
<script>
    function refreshEquipmentTypeDropdown() {


        $.ajax({
            url: '/equipment-types',
            type: 'GET',
            success: function(response) {
                if (response.success) {

                    let options = '<option value="">Select Equipment Type</option>';
                    response.data.forEach(function(type) {
                        options += `<option value="${type.id}">${type.name}</option>`;
                    });
                    $('#equipmentTypeDropdown').html(options);
                }
            },
            error: function() {
                alert('Failed to load equipment types.');
            },
        });
    }
    refreshEquipmentTypeDropdown()

    $(document).ready(function() {
        $('#addEquipmentsNewType').on('hidden.bs.modal', function() {

            $('#Equipment_type')[0].reset();
            $('#EquipmentTypeModelTitle').html(function(_, html) {
                return html.replace(/[^<>]*$/, 'Add Equipment Type');
            });

            $('#nameError').text('');


            $('#ActionMethod').val('add');
            $('#equipmentTypeId').val('');


            $('#output').hide().text('');
        });
    });
    $(document).ready(function() {

        $("#addNewEquipment").click(function() {
            $("#Equipment_type")[0].reset();
            $("#ActionMethod").val("add");
            $("#equipmentTypeId").val("");
            // $("#btnSubmit").text("Add Equipment Type"); // Update button text
            // $('#addEquipmentsNewType').modal('show'); // Show the modal
        });

        $('#equipmentTypeTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            $('#EquipmentTypeModelTitle').html(function(_, html) {
                return html.replace(/[^<>]*$/, 'Edit Equipment Type');
            });
            $.ajax({
                url: `/equipment-types/${id}/edit`,
                type: 'GET',
                success: function(response) {
                    const equipmentType = response.equipmentType;

                    if (equipmentType) {
                        $("#Ename").val(equipmentType.name);
                        $("#ActionMethod").val("edit");
                        $("#equipmentTypeId").val(equipmentType.id);
                        $('#addEquipmentsNewType').modal('show');
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Unable to fetch equipment type data.',
                    });
                },
            });
        });


        $("#Equipment_type").on("submit", function(e) {
            e.preventDefault();

            const ActionMethod = $("#ActionMethod").val();
            const id = $("#equipmentTypeId").val();
            const formData = $(this).serialize();
            const url = ActionMethod === "edit" ? `/equipment-types/${id}` : "/equipment-types";
            const method = ActionMethod === "edit" ? "PUT" : "POST";

            $("#btnSubmit").prop("disabled", true);

            $.ajax({
                url: url,
                type: method,
                data: formData,
                success: function(response) {
                    $('#flash-message-container').html(response.flasher);

                    $('#addEquipmentsNewType').modal('hide');
                    $("#Equipment_type")[0].reset();
                    $("#btnSubmit").prop("disabled", false);
                    $('#equipmentTypeTable').DataTable().ajax.reload(null,
                        false);
                    refreshEquipmentTypeDropdown()
                },
                error: function(xhr) {
                    $("#btnSubmit").prop("disabled", false);

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;


                        if (errors && errors.name) {
                            $('#flash-message-container').html(xhr.responseJSON
                                .flasher); // Show flasher message
                            $("#nameError").text(errors.name[0]);
                        }
                    } else {
                        $('#flash-message-container').html(
                            '<div class="alert alert-danger">Something went wrong!</div>'
                        );
                    }
                }
            });
        });
    });
    $(document).ready(function() {
        const equipmentTypeTable = $('#equipmentTypeTable').DataTable({
            processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [
                [10, 25, 50, 100, 500, -1],
                [10, 25, 50, 100, 500, "All"]
            ],
            initComplete: function() {
                const $tableWrapper = $('#equipmentTypeTable').closest(
                    '.dataTables_wrapper');
                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                enableHorizontalScrollOnDrag($scrollBody);
            },
            dom: 'lfrtip',
            ajax: {
                url: '/equipment-types-data',
                type: 'GET',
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
        });
        var table = $('#equipmentTypeTable').DataTable();
        $('#search-input-equipment').on('keyup', function() {
            table.search(this.value).draw();
        });


        $('#equipmentTypeTable').on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            console.log(id);

            if (confirm("Are you sure you want to delete this?")) {

                $.ajax({
                    url: `/equipment-types/${id}/delete`,
                    type: 'DELETE',
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        equipmentTypeTable.ajax.reload();
                    },

                    error: function(xhr) {
                        alert('Error deleting asset type');
                    },
                });
            }
        });
    });
</script>
