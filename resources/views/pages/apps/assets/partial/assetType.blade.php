<div class="row">
    <div class="add-button  col-11  col-lg-3 mt-1 text-md-start ps-9">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#addNewType"
            id="addAssetType">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Asset Type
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
    <table class="table dataTable no-footer mt-4 tableStandard" id="assetTypeTable">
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
<div class="modal fade" id="addNewType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold" id="AssetTypeModelTitle">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Asset Type
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="asset-type">
                @csrf
                <div class="modal-body py-2">
                    <div class="row">
                        <input type="hidden" id="actionType" name="actionType" value="add">
                        <!-- Add or Edit -->
                        <input type="hidden" id="assetTypeId" name="id" value="">
                        <!-- ID for editing -->
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Type</label>
                            <div class="input-group">
                                <input required="" name="name" type="text" autocomplete="off"
                                    class="input rounded" value="" id="name">
                                <span class="text-danger" id="nameError"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                <div class="modal-footer pt-0">
                    <button type="submit" id="btnSubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function refreshAssetTypeDropdown() {

        $.ajax({
            url: '/asset-types',
            type: 'GET',
            success: function(response) {
                if (response.success) {

                    let options = '<option value="">Select Asset Type</option>';
                    response.data.forEach(function(type) {
                        options += `<option value="${type.id}">${type.name}</option>`;
                    });
                    $('#assetTypeDropdown').html(options);
                }
            },
            error: function() {
                alert('Failed to load asset types.');
            },
        });
    }
    refreshAssetTypeDropdown()





    $(document).ready(function() {

        $('#addNewType').on('hidden.bs.modal', function() {

            $('#asset-type')[0].reset();
            $('#AssetTypeModelTitle').html(function(_, html) {
                return html.replace(/[^<>]*$/, 'Add Assest Type');
            });
            $('#nameError').text('');
            $('#actionType').val('add');
            $('#assetTypeId').val('');
            $('#output').hide().text('');
        });
    });

    $(document).ready(function() {

        $("#addNewTypeBtn").click(function() {
            $("#asset-type")[0].reset();
            $("#actionType").val("add");
            $("#assetTypeId").val("");
            // $("#btnSubmit").text("Add Asset Type"); // Update button text
            $('#addNewType').modal('show');
        });


        $('#assetTypeTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            $('#AssetTypeModelTitle').html(function(_, html) {
                return html.replace(/[^<>]*$/, 'Edit Assest Type');
            });

            $.ajax({
                url: `/asset-types/${id}/edit`,
                type: 'GET',
                success: function(response) {
                    const assetType = response.assetType;
                    $("#name").val(assetType.name);
                    $("#actionType").val("edit");
                    $("#assetTypeId").val(assetType.id);
                    $('#addNewType').modal('show');
                    refreshAssetTypeDropdown()

                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Failed to fetch asset type data.',
                    });
                },
            });
        });


        $("#asset-type").on("submit", function(e) {
            e.preventDefault();

            const actionType = $("#actionType").val();
            const id = $("#assetTypeId").val();
            const formData = $(this).serialize();
            const url = actionType === "edit" ? `/asset-types/${id}` : "{{ route('Assets.type') }}";
            const method = actionType === "edit" ? "PUT" : "POST";

            $("#btnSubmit").prop("disabled", true);

            $.ajax({
                url: url,
                type: method,
                data: formData,
                success: function(response) {
                    if (response.success) {

                        $('#flash-message-container').html(response.flasher);

                        $('#addNewType').modal('hide');

                        $("#asset-type")[0].reset();

                        $("#btnSubmit").prop("disabled", false);

                        refreshAssetTypeDropdown()

                        const table = $('#assetTypeTable').DataTable();
                        table.ajax.reload(null, false);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;

                        if (errors.name) {
                            $('#nameError').text(errors.name[0]);
                        }

                        $('#flash-message-container').html(xhr.responseJSON.flasher);
                    }
                },
            });
        });
    });

    $(document).ready(function() {
        const assetTypeTable = $('#assetTypeTable').DataTable({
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
                url: '/asset-types-data',
                type: 'GET',
            },
            initComplete: function() {
                const $tableWrapper = $('#assetTypeTable').closest(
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
        });
        var table = $('#assetTypeTable').DataTable();
        $('#search-input-type').on('keyup', function() {
            table.search(this.value).draw();
        });

        $('#assetTypeTable').on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            if (confirm("Are you sure you want to delete this?")) {

                $.ajax({
                    url: `/assets-types/${id}/delete`,
                    type: 'DELETE',
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        assetTypeTable.ajax.reload();
                    },
                    error: function(xhr) {
                        alert('Error deleting asset type');
                    },
                });
            }
        });
    });
</script>
