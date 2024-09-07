<div class="add-search row align-items-center mt-md-1">
{{--    <div class="add-button px-0 col-11 ms-3 col-lg-3 text-md-start">--}}
{{--        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"--}}
{{--                data-bs-target="#addnewlicensemodal">--}}
{{--            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>--}}
{{--            Add New Licenses/Approval--}}
{{--        </button>--}}
{{--    </div>--}}
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                       class="input rounded py-2 w-250px ps-15" placeholder="Search ">
            </div>
        </div>

        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="ki-solid ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                        <i class="ki-solid ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                         id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button
                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                        data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive align-middle">
        <table class="table mt-4 align-middle" id="licenseApprovalTable">
            <thead class="text-center">
            <tr class="align-middle">

                <th class="align-middle text-center" scope="col">No.</th>
                <th scope="col" class="w-10">Decode</th>
                <th scope="col" class="w-10">Name</th>
                <th scope="col" class="w-10">Attached Licenses/Approvals</th>
                <th scope="col" class="w-10">Actions</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="editlicensemodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content  bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit/Attach License
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="editattchlicense">
                    <input type="hidden" id="attachlicense_id">
                    <input type="hidden" id="airline_id" value="{{ $id }}">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Service</label>
                            <div class="input-group">
                                <select class="input rounded" id="serviceList" >

                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Licenses</label>
                            <div class="input-group">
                                <select class="input rounded"  id="licenseName" name="licenseName[]" multiple="multiple">

                                </select>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer pt-0">

                <button type="button" class="submitButton float-end" id="attachlicenseBtn">Save</button>

            </div>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        {{--$(document).ready(function () {--}}
        {{--    $('#editlicensemodal').on('hide.bs.modal', function () {--}}
        {{--        $('#serviceList').empty();--}}
        {{--        $('#licenseName').empty().select2('destroy'); // Destroy the select2 instance--}}
        {{--        $('#attachlicense_id').val('');--}}
        {{--    });--}}

        {{--    // Table Index Data--}}
        {{--    var licenceapprovaltable = $('#licenseApprovalTable').DataTable({--}}
        {{--        "processing": true,--}}
        {{--        "serverSide": true,--}}
        {{--        "ajax": "{{ route('admin.airline-approved.index', ['id' => $id]) }}",--}}
        {{--        "pageLength": 500,--}}
        {{--        "columns": [--}}
        {{--            {--}}
        {{--                "data": "DT_RowIndex",--}}
        {{--                "orderable": true--}}
        {{--            },--}}
        {{--            {--}}
        {{--                "data": "name",--}}
        {{--                "class": "text-nowrap"--}}
        {{--            },--}}
        {{--            {--}}
        {{--                "data": "abbr",--}}
        {{--                "class": "text-nowrap"--}}
        {{--            },--}}
        {{--            {--}}
        {{--                "data": "licence_name",--}}
        {{--                "class": "text-nowrap"--}}
        {{--            },--}}
        {{--            {--}}
        {{--                "data": "action",--}}
        {{--                "class": "text-nowrap",--}}
        {{--                "orderable": false,--}}
        {{--                "searchable": false--}}
        {{--            }--}}
        {{--        ],--}}
        {{--        order: [[1, 'ASC']]--}}
        {{--    });--}}

        {{--    $('[data-kt-docs-table-filter="search"]').on('keyup', function() {--}}
        {{--        var searchText = $(this).val();--}}
        {{--        licenceapprovaltable.search(searchText).draw();--}}
        {{--    });--}}

        {{--    $(document).on('click', '.editBtn', function () {--}}
        {{--        var service_id = $(this).data('id');--}}
        {{--        $.ajax({--}}
        {{--            url: '/fetch-license/' + service_id,--}}
        {{--            type: 'GET',--}}
        {{--            success: function (response) {--}}

        {{--                var serviceList = $('#serviceList');--}}
        {{--                serviceList.empty();--}}
        {{--                serviceList.append('<option value="' + response.service.id + '">' + response.service.abbr + '</option>');--}}

        {{--                var licenseList = $('#licenseName');--}}
        {{--                licenseList.empty();--}}
        {{--                $.each(response.licenses, function (index, license) {--}}
        {{--                    licenseList.append('<option value="' + license.id + '">' + license.name + '</option>');--}}
        {{--                });--}}


        {{--                $('#attachlicense_id').val(service_id);--}}

        {{--                $('#licenseName').select2({--}}
        {{--                    dropdownParent: "#editlicensemodal",--}}
        {{--                    closeOnSelect: false,--}}
        {{--                });--}}
        {{--                $('#editlicensemodal').modal('show');--}}
        {{--            },--}}
        {{--        });--}}
        {{--    });--}}

        {{--    $(document).on('click', '#attachlicenseBtn', function (e) {--}}
        {{--        e.preventDefault();--}}

        {{--        var attachlicense_id = $('#attachlicense_id').val();--}}
        {{--        var airlineId = $('#airline_id').val();--}}
        {{--        var licenseIds = $('#licenseName').val();--}}
        {{--        var serviceId = $('#serviceList').val();--}}

        {{--        $.ajax({--}}
        {{--            url: '/attach-license',--}}
        {{--            type: 'POST',--}}
        {{--            data: {--}}
        {{--                _token: '{{ csrf_token() }}',--}}
        {{--                attachlicense_id: attachlicense_id,--}}
        {{--                airline_id: airlineId,--}}
        {{--                license_ids: licenseIds,--}}
        {{--                service_id: serviceId--}}
        {{--            },--}}
        {{--            success: function (response) {--}}
        {{--                if (response.success) {--}}
        {{--                    // Close modal and show success message--}}
        {{--                    $('#editlicensemodal').modal('hide');--}}
        {{--                    Swal.fire({--}}
        {{--                        icon: 'success',--}}
        {{--                        title: 'Success',--}}
        {{--                        text: 'License attached successfully.',--}}
        {{--                        showConfirmButton: false,--}}
        {{--                        timer: 1500--}}
        {{--                    });--}}
        {{--                    // Reload table--}}
        {{--                    $('#licenseApprovalTable').DataTable().ajax.reload();--}}

        {{--                }--}}
        {{--            },--}}
        {{--            error: function (xhr, status, error) {--}}
        {{--                Swal.fire({--}}
        {{--                    icon: 'error',--}}
        {{--                    title: 'Error',--}}
        {{--                    text: 'Failed to attach license: ' + error--}}
        {{--                });--}}
        {{--            }--}}
        {{--        });--}}
        {{--    });--}}

        {{--    $(document).on('click', '.deleteLicenseBtn', function (e) {--}}
        {{--        e.preventDefault();--}}

        {{--        var id = $(this).data('id');--}}

        {{--        Swal.fire({--}}
        {{--            title: 'Are you sure?',--}}
        {{--            text: 'You are about to detach all licenses from this approval.',--}}
        {{--            icon: 'warning',--}}
        {{--            showCancelButton: true,--}}
        {{--            confirmButtonColor: '#3085d6',--}}
        {{--            cancelButtonColor: '#d33',--}}
        {{--            confirmButtonText: 'Yes, detach it!',--}}
        {{--            cancelButtonText: 'Cancel'--}}
        {{--        }).then((result) => {--}}
        {{--            if (result.isConfirmed) {--}}
        {{--                $.ajax({--}}
        {{--                    url: '/license/detach/' + id,--}}
        {{--                    type: 'DELETE',--}}
        {{--                    headers: {--}}
        {{--                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
        {{--                    },--}}
        {{--                    success: function (response) {--}}
        {{--                        Swal.fire({--}}
        {{--                            icon: 'success',--}}
        {{--                            title: 'Success',--}}
        {{--                            text: 'License detached successfully.',--}}
        {{--                            showConfirmButton: false,--}}
        {{--                            timer: 1500--}}
        {{--                        });--}}

        {{--                        // Reload table after deletion--}}
        {{--                        $('#licenseApprovalTable').DataTable().ajax.reload();--}}
        {{--                    },--}}
        {{--                    error: function (xhr, status, error) {--}}
        {{--                        Swal.fire({--}}
        {{--                            icon: 'error',--}}
        {{--                            title: 'Error',--}}
        {{--                            text: 'Failed to detach license: ' + error--}}
        {{--                        });--}}
        {{--                    }--}}
        {{--                });--}}
        {{--            }--}}
        {{--        });--}}
        {{--    });--}}

        {{--});--}}
        $(document).ready(function () {
            // Ensure the modal closes properly and Select2 is destroyed to avoid memory leaks
            $('#editlicensemodal').on('hide.bs.modal', function () {
                // Reset all modal fields
                $('#serviceList').empty();
                $('#licenseName').empty().select2('destroy'); // Properly destroy select2 instance
                $('#attachlicense_id').val('');
            });

            // Initialize DataTable only once
            var licenceapprovaltable = $('#licenseApprovalTable').DataTable({
                "processing": true,
                "serverSide": true,
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3,
                    rightColumns: 1
                },
                "pageLength": 500,
                "ajax": "{{ route('admin.airline-approved.index', ['id' => $id]) }}",
                "columns": [
                    { "data": "DT_RowIndex", "orderable": true },
                    { "data": "name", "class": "text-nowrap" },
                    { "data": "abbr", "class": "text-nowrap" },
                    { "data": "licence_name", "class": "text-nowrap" },
                    { "data": "action", "class": "text-nowrap", "orderable": false, "searchable": false }
                ],
                order: [[1, 'ASC']]
            });

            // Attach search functionality to the DataTable
            $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
                var searchText = $(this).val();
                licenceapprovaltable.search(searchText).draw();
            });

            // Handle the edit button click and fetch license data through AJAX
            $(document).on('click', '.editBtn', function () {
                var service_id = $(this).data('id');
                $.ajax({
                    url: '/fetch-license/' + service_id,
                    type: 'GET',
                    beforeSend: function () {
                        // Disable the button to prevent multiple requests
                        $('.editBtn').prop('disabled', true);
                    },
                    success: function (response) {
                        // Populate service and license data
                        $('#serviceList').empty().append('<option value="' + response.service.id + '">' + response.service.abbr + '</option>');
                        var licenseList = $('#licenseName');
                        licenseList.empty();
                        $.each(response.licenses, function (index, license) {
                            licenseList.append('<option value="' + license.id + '">' + license.name + '</option>');
                        });

                        $('#attachlicense_id').val(service_id);

                        // Re-initialize Select2 for the license list
                        $('#licenseName').select2({
                            dropdownParent: "#editlicensemodal",
                            closeOnSelect: false,
                        });

                        // Show the modal
                        $('#editlicensemodal').modal('show');
                    },
                    complete: function () {
                        // Re-enable the edit button after the request completes
                        $('.editBtn').prop('disabled', false);
                    },
                    error: function (error) {
                        console.log('Error fetching license details:', error);
                    }
                });
            });

            // Handle the save button click event in the modal
            $(document).on('click', '#attachlicenseBtn', function (e) {
                e.preventDefault();

                // Disable the save button to prevent multiple submissions
                $('#attachlicenseBtn').prop('disabled', true);

                var attachlicense_id = $('#attachlicense_id').val();
                var airlineId = $('#airline_id').val();
                var licenseIds = $('#licenseName').val();
                var serviceId = $('#serviceList').val();

                $.ajax({
                    url: '/attach-license',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        attachlicense_id: attachlicense_id,
                        airline_id: airlineId,
                        license_ids: licenseIds,
                        service_id: serviceId
                    },
                    success: function (response) {
                        if (response.success) {
                            // Close modal and show success message
                            $('#editlicensemodal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'License attached successfully.',
                                showConfirmButton: false,
                                timer: 1500
                            });

                            // Reload the DataTable
                            $('#licenseApprovalTable').DataTable().ajax.reload();
                        }
                    },
                    complete: function () {
                        // Re-enable the save button after the request completes
                        $('#attachlicenseBtn').prop('disabled', false);
                    },
                    error: function (error) {
                        console.log('Error updating license:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update license. Please try again.'
                        });
                    }
                });
            });

            // Handle the delete button click event
            $(document).on('click', '.deleteLicenseBtn', function (e) {
                e.preventDefault();

                var id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You are about to detach all licenses from this approval.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, detach it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/license/detach/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'License detached successfully.',
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                // Reload the DataTable
                                $('#licenseApprovalTable').DataTable().ajax.reload();
                            },
                            error: function (xhr, status, error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to detach license: ' + error
                                });
                            }
                        });
                    }
                });
            });
        });

    </script>
@endpush
