<x-default-layout>
    @section('title')
        Admin Error Inbox
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <style>
        .red-row {
            background-color: red !important;
            color: red !important;
        }

        .green-row {
            background-color: green !important;
            color: green !important;
        }

        #commentsTable_wrapper .dataTables_length {
            padding-right: 0.75rem !important;
        }
    </style>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Admin Error Inbox</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col me-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Resource</label>
                    <select name="" id="resourceFilter" class="input rounded h-25px">
                        <option value="" selected>Select Resource</option>
                        <option value="Aleem">Aleem</option>
                        <option value="Ammar">Ammar</option>
                        <option value="Areeba">Areeba</option>
                        <option value="Babar">Babar</option>
                        <option value="Fahad">Fahad</option>
                        <option value="Jannat">Jannat</option>
                        <option value="Osama">Osama</option>
                        <option value="Shoaib">Shoaib</option>
                        <option value="Waqar">Waqar</option>
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px ms-2">Status</label>
                    <select class="input   rounded h-25px" id="statusFilter" fdprocessedid="fcsr1t">
                        <option value="" selected>Select Status</option>

                        <option>
                            Done
                        </option>
                        <option>
                            Pending
                        </option>
                        <option>
                            In process
                        </option>
                    </select>
                </div>
                <div class="col mx-4 mt-4 ">
                    <label class="my-0 ms-2">From </label>
                    <input class="datepicker  input  rounded h-25px   " id="fromDate" fdprocessedid="giuci">
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="toDate" fdprocessedid="qjftja">
                </div>
                <div class="col"></div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6"
                        fdprocessedid="8vi54g" id="reset-button">
                        Reset
                        <i class="fa-refresh  fa-solid"></i></button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0"
                        fdprocessedid="8lf33b" id="search-button">
                        Search<i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="add-button  col-11  col-lg-3 text-md-start">
            @can('Admin Error Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewComment">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Comment
                </button>
            @endcan

        </div>
        <div class="col ">
            <div class="d-flex justify-content-end exportBtns pe-3">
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
    <!-- Device Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="commentsTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 ">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Module</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Comment</th>
                    <th class="text-center align-middle text-nowrap px-5">Resource</th>
                    <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                    <th class="text-center align-middle text-nowrap px-5">Type</th>
                    <th class="text-center align-middle text-nowrap px-5">Deadline</th>
                    <th class="text-center align-middle text-nowrap px-5">Done On</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
        </table>
    </div>
{{--    <div class="card mt-4 p-5">--}}
{{--        <h4>Documents View</h4>--}}
{{--    </div>--}}
{{--    <div id="documentModal" class="modal" tabindex="-1">--}}
{{--            <div class="modal-dialog modal-sm"> <!-- yahan modal-sm -->--}}
{{--                <div class="modal-content">--}}
{{--                    <div class="modal-header">--}}
{{--                        <h6 class="modal-title">Document Viewer</h6>--}}
{{--                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                    </div>--}}
{{--                    <div class="modal-body text-center">--}}
{{--                        <img id="documentImage" src="" alt="Document" class="img-fluid rounded">--}}
{{--                        <p id="documentComment" class="text-muted small mt-2"></p>--}}
{{--                    </div>--}}
{{--                    <div class="modal-footer p-2">--}}
{{--                        <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal">Close</button>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

        <div class="modal fade" id="LeaveViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            <span id="LeaveViewerTitle"></span>
                        </h5>
                        <button type="button"
                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5" id="LeaveViewerModalBody">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="addNewComment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitle">
                            Add New Comment
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="comments">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Modules</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="modules">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <input type="hidden" id="commentId" name="id" value="">
                                <!-- Hidden ID field -->
                                <label class="w-175px">Comment</label>
                                <div class="input-group">
                                    <textarea required="" type="text" autocomplete="off" class="input rounded" value="" name="comment"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Assigned By</label>
                                <div class="input-group">
                                    <select class="input rounded" name="assigned_by" id="">
                                        <option value="Ammar">Ammar</option>
                                        <option value="Waqar">Waqar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Resource</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="resource">
                                        <option value="N/A" selected>Select Resource</option>
                                        <option value="Aleem">Aleem</option>
                                        <option value="Ammar">Ammar</option>
                                        <option value="Areeba">Areeba</option>
                                        <option value="Babar">Babar</option>
                                        <option value="Fahad">Fahad</option>
                                        <option value="Jannat">Jannat</option>
                                        <option value="Osama">Osama</option>
                                        <option value="Shoaib">Shoaib</option>
                                        <option value="Waqar">Waqar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Assign Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datetimepicker" value="" name="date">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Deadline</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datetimepicker" value="" name="deadline_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7 mb-4">
                                <label class="w-175px">Document</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded h-25px"
                                        value="" name="document">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit" id="btnsubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="uploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Upload Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="document_id" id="uploadDocumentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="input rounded h-25px" name="document" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit" class="submitButton submitButton-green"
                        id="uploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <div id="editDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Edit Document
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="document_id" id="documentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="input rounded h-25px" name="document" id="documentFile" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-4">
                    <button type="button" id="saveDocument"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {
            // Handle form submission
            $("#comments").submit(function(event) {
                event.preventDefault(); // Prevent default form submission

                const form = $("#comments")[0];
                const formData = new FormData(form);

                const commentId = $('#commentId')
                    .val(); // Check for comment ID (to distinguish between create and update)
                const url = commentId ? `/comments-assign/${commentId}` : '/comments-assign';
                const method = commentId ? 'POST' : 'POST'; // Always use POST, add _method for PUT

                if (commentId) {
                    formData.append('_method', 'PUT'); // Add _method for PUT requests (update)
                }

                $("#btnsubmit").prop("disabled", true); // Disable submit button to prevent duplicates

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#addNewComment').modal('hide');
                        if (response.success) {

                            $('#commentsTable').DataTable().ajax.reload(null, false);

                            // Reset form and re-enable submit button
                            $('#comments')[0].reset();
                            $("#btnsubmit").prop("disabled", false);
                            $('#flash-message-container').html(response.flasher);
                        }else {
                            $('#flash-message-container').html(response.flasher);
                        }

                    },
                    error: function(xhr) {
                        $("#btnsubmit").prop("disabled", false);

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            // Handle validation errors
                            if (errors.comment) {
                                $('#commentError').text(errors.comment[
                                    0]); // Example error handling for 'comment'
                            }
                            // Add similar error handling for other fields as needed
                             alert('Please fill all required fields correctly.');
                        } else {
                            alert('An error occurred. Please try again.');
                        }
                        $("#btnsubmit").prop("disabled", false);
                    },
                });
            });

            // Reset form and clear errors when modal is closed
            $('#addNewComment').on('hidden.bs.modal', function() {
                $('#addEditModalTitle').text('Add New Comment');
                $('#comments')[0].reset(); // Reset form fields
                $('#commentId').val(''); // Clear the comment ID field
                $('.text-danger').text(''); // Clear validation error messages
                $("#btnsubmit").prop("disabled", false); // Re-enable submit button
            });

            // Edit button logic
            $('#commentsTable').on('click', '.editasset', function() {
                const commentId = $(this).data('id');
                $('#addEditModalTitle').text('Edit Comment');

                $.get(`/comments-assign/${commentId}/edit`, function(data) {
                    // Populate modal fields with fetched data
                    $('#commentId').val(data.id);
                    $('textarea[name="comment"]').val(data.comment);
                    $('select[name="resource"]').val(data.resource_name);
                    $('input[name="date"]').val(data.date);
                    $('input[name="assigned_by"]').val(data.assigned_by);
                    $('input[name="modules"]').val(data.modules);
                    $('input[name="deadline_date"]').val(data.deadline);

                    // Show modal
                    $('#addNewComment').modal('show');
                });
            });
        });


        $('#commentsTable').on('change', '.statusDropdown, .resourceDropdown, .assignedDropdown', function() {
            const id = $(this).data('id'); // Get row ID
            const fieldName = $(this).attr('name'); // Determine which field is being updated
            const value = $(this).val(); // Get selected value

            // Send AJAX request to update the status
            $.ajax({
                url: `/comments-assign/${id}/update-status`, // API endpoint for updating status
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // Include CSRF token
                    [fieldName]: value // Dynamically update the correct field
                },
                success: function(response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#commentsTable').DataTable().ajax.reload(null, false);

                    } else {
                        alert('Error updating the status.');
                    }

                },
                error: function(xhr) {
                    alert('Error updating the status.');
                }
            });
        });

        $(document).on('click', '.editDocument', function() {
            const id = $(this).data('id');
            $('#documentId').val(id); // Populate the modal form with the document ID
            $('#editDocumentModal').modal('show');
        });
        // Save updated document
        $('#saveDocument').on('click', function() {
            const formData = new FormData($('#editDocumentForm')[0]);

            $.ajax({
                url: '/comments.edit-document', // Backend route for editing
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#editDocumentModal').modal('hide');
                        $('#commentsTable').DataTable().ajax.reload();
                        $('#flash-message-container').html(response.flasher);
                    }else {
                        $('#flash-message-container').html(response.flasher);
                    }
                },
                error: function(xhr) {
                    alert('Error updating the document.');
                },
            });
        });


        $(document).on('click', '.uploadDocument', function() {
            const id = $(this).data('id');
            console.log('Upload document for ID:', id);

            // Set the assignment ID in the hidden input
            $('#uploadDocumentId').val(id);

            // Show the modal
            $('#uploadDocumentModal').modal('show');
        });

        // Handle the file upload form submission
        $('#uploadDocumentButton').on('click', function() {
            const formData = new FormData($('#uploadDocumentForm')[0]);

            $.ajax({
                url: '/upload-comments-document', // Backend route for upload
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#uploadDocumentModal').modal('hide');
                        $('#commentsTable').DataTable().ajax.reload(); // Reload the DataTable

                    }
                },
                error: function(xhr) {
                    alert('Error uploading the document.');
                },
            });
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).ready(function() {
            Comments = $('#commentsTable').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Comments",
                        filename: 'Comments_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Comments"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Comments",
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
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },
                ajax: function(data, callback) {
                    // Get filter values
                    var resource = $('#resourceFilter')
                        .val(); // Assuming you have an id for this filter
                    var status = $('#statusFilter').val(); // Assuming you have an id for this filter
                    var fromDate = $('#fromDate').val(); // Assuming you have an id for this filter
                    var toDate = $('#toDate').val(); // Assuming you have an id for this filter

                    // Send the filter data with the AJAX request
                    $.ajax({
                        url: '/comments-assign/data', // Adjust the route accordingly
                        type: 'GET',
                        data: {
                            resource: resource,
                            status: status,
                            from_date: fromDate,
                            to_date: toDate,
                        },
                        success: function(response) {
                            callback({
                                data: response.data
                            });
                        }
                    });
                },
                columns: [{
                        data: null, // No direct data source
                        name: 'index',
                        render: function(data, type, row, meta) {
                            return meta.row + 1; // meta.row starts from 0, so add 1
                        }
                    },
                    {
                        data: 'module',
                        name: 'module'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'comment',
                        name: 'comment',
                        render: function(data, type, row) {
                            return `<p class="text-wrap m-0"  style="white-space: normal; width:350px;">${data}</p>`;
                        },
                        // class: 'text-wrap',

                    },
                    {
                        data: 'resource_name',
                        name: 'resource_name',
                        render: function(data, type, row) {
                            return `
                                   <select class="input rounded w-100px resourceDropdown" data-id="${row.id}" name="resource_name">
                                        <option disabled value="" ${!data ? 'selected' : ''}>Select</option>
                                        <option value="Aleem" ${data === 'Aleem' ? 'selected' : ''}>Aleem</option>
                                        <option value="Ammar" ${data === 'Ammar' ? 'selected' : ''}>Ammar</option>
                                        <option value="Areeba" ${data === 'Areeba' ? 'selected' : ''}>Areeba</option>
                                        <option value="Babar" ${data === 'Babar' ? 'selected' : ''}>Babar</option>
                                        <option value="Fahad" ${data === 'Fahad' ? 'selected' : ''}>Fahad</option>
                                        <option value="Jannat" ${data === 'Jannat' ? 'selected' : ''}>Jannat</option>
                                        <option value="Osama" ${data === 'Osama' ? 'selected' : ''}>Osama</option>
                                        <option value="Shoaib" ${data === 'Shoaib' ? 'selected' : ''}>Shoaib</option>
                                        <option value="Waqar" ${data === 'Waqar' ? 'selected' : ''}>Waqar</option>
                                    </select>
                            `;
                        },
                        defaultContent: ''
                    },
                    {
                        data: 'assigned_by',
                        name: 'assigned_by',
                        render: function(data, type, row) {
                            return data ? data : ''; // Show the stored name or empty if null
                        }
                    },

                    // {
                    //     data: 'document',
                    //     name: 'document',
                    //     class: 'text-center',
                    //     render: function (data, type, row) {
                    //         if (row.resource_name && data && data !== 'N/A') {
                    //             return `
                //       <div class="btn-group btn-group-sm" role="group">
                //           <button class="blueBtn rounded-start w-70px viewDocument" data-url="${data}" data-comment="${row.comment}">View</button>
                //           <button class="editBtn w-70px editDocument" data-id="${row.id}">Edit</button>
                //           <button class="deleteBtn w-70px deleteDocument rounded-end" data-id="${row.id}">Delete</button>
                //       </div>`;
                    //         } else if (row.resource_name) {
                    //             return `<button class="uploadBtn rounded uploadDocument" data-id="${row.id}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
                //               <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                //             </svg>Upload</button>`;
                    //         } else {
                    //             return ''; // Return empty string if employee data is null
                    //         }
                    //     },
                    //     defaultContent: '',
                    // },
                    {
                        data: 'document',
                        name: 'document',
                        class: 'text-center',
                        render: function(data, type, row) {
                            if (row.resource_name && data && data !== 'N/A') {
                                let buttons = `<div class="btn-group btn-group-sm" role="group">`;

                                let canView = @json(auth()->user()->can('Admin Error Attachment View'));
                                let canEdit = @json(auth()->user()->can('Admin Error Attachment Edit'));
                                let canDelete = @json(auth()->user()->can('Admin Error Attachment Delete'));

                                // ---- View ----
                                if (canView) {
                                    let viewClass = '';
                                    if (!canDelete && !canEdit) {
                                        viewClass = 'rounded';
                                    } else if (canEdit && !canDelete) {
                                        viewClass = 'rounded-start';
                                    } else if (canEdit && canDelete) {
                                        viewClass = 'rounded-start';
                                    }
                                    buttons += `<button class="blueBtn w-70px viewDocument ${viewClass}"
                                data-url="${data}" data-comment="${row.comment}">View</button>`;
                                }

                                // ---- Edit ----
                                if (canEdit) {
                                    let editClass = '';
                                    if (!canView && !canDelete) {
                                        editClass = 'rounded';
                                    } else if (canView && !canDelete) {
                                        editClass = 'rounded-end';
                                    } else if (!canView && canDelete) {
                                        editClass = 'rounded-start';
                                    }
                                    buttons += `<button class="editBtn w-70px editDocument ${editClass}"
                                data-id="${row.id}">Edit</button>`;
                                }

                                // ---- Delete ----
                                if (canDelete) {
                                    let deleteClass = '';
                                    if (!canView && !canEdit) {
                                        deleteClass = 'rounded';
                                    } else if (canView || canEdit) {
                                        deleteClass = 'rounded-end';
                                    }
                                    buttons += `<button class="deleteBtn w-70px deleteDocument ${deleteClass}"
                                data-id="${row.id}">Delete</button>`;
                                }

                                buttons += `</div>`;
                                return buttons;
                            } else if (row.resource_name) {
                                if (@json(auth()->user()->can('Admin Error Attachment Edit'))) {
                                    return `<button class="uploadBtn rounded uploadDocument" data-id="${row.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                 class="h-20px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0
                                       5.25 21h13.5A2.25 2.25 0 0 0
                                       21 18.75V16.5m-13.5-9L12 3m0
                                       0 4.5 4.5M12 3v13.5" />
                            </svg>Upload
                        </button>`;
                                }
                                return '';
                            } else {
                                return ''; // no employee resource_name
                            }
                        },
                        defaultContent: '',
                    },


                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'deadline',
                        name: 'deadline'
                    },
                    {
                        data: 'complete_at',
                        name: 'complete_at'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            return `
                                <select class="input rounded w-100px statusDropdown" data-id="${row.id}"  name="status">
                                    <option value="Done" ${data === 'Done' ? 'selected' : ''}>Done</option>
                                    <option value="Pending" ${data === 'Pending' ? 'selected' : ''}>Pending</option>
                                    <option value="In process" ${data === 'In process' ? 'selected' : ''}>In process</option>
                                </select>
                            `;
                        },
                        defaultContent: ''
                    },
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     render: function (data, type, row) {
                    //         // Check if the asset is assigned
                    //         if (row.resource_name) {
                    //             return `
                //         <div class="btn-group btn-group-sm" role="group">
                //             <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                //             <button class="deleteBtn deleteasset rounded-end w-45px" data-id="${row.id}">Delete</button>
                //         </div>`;
                    //                     } else {
                    //                         return `
                //         <div class="btn-group btn-group-sm" role="group">
                //             <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                //             <button class="deleteBtn deletecomment rounded-end w-45px" data-id="${row.id}">Delete</button>
                //         </div>`;
                    //         }
                    //     },
                    //     defaultContent: ''
                    // }

                    {
                        data: 'action',
                        name: 'action',
                        render: function(data, type, row) {
                            let buttons = `<div class="btn-group btn-group-sm" role="group">`;

                            @can('Admin Error Edit')
                                buttons +=
                                    `<button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>`;
                            @endcan

                            @can('Admin Error Delete')
                                // agar edit allowed hai to rounded-end, warna single button
                                @can('Admin Error Edit')
                                    buttons +=
                                        `<button class="deleteBtn deleteasset rounded-end w-45px" data-id="${row.id}">Delete</button>`;
                                @else
                                    buttons +=
                                        `<button class="deleteBtn deleteasset rounded w-45px" data-id="${row.id}">Delete</button>`;
                                @endcan
                            @endcan

                            buttons += `</div>`;
                            return buttons;
                        },
                        defaultContent: ''
                    }

                ],
                createdRow: function(row, data, dataIndex) {
                    // Debugging: Log the deadline and status values
                    console.log('Deadline:', data.deadline, 'Status:', data.status);

                    // Get the current date (without time)
                    var currentDate = new Date();
                    currentDate.setHours(0, 0, 0, 0); // Set time to midnight to ignore time differences

                    // Parse the deadline date from the data
                    var deadlineDate = new Date(data.deadline);
                    deadlineDate.setHours(0, 0, 0,
                        0); // Set time to midnight to ignore time differences

                    // Debugging: Log the parsed dates
                    console.log('Current Date:', currentDate, 'Deadline Date:', deadlineDate);

                    // Check if the deadline is older than the current date and status is either "Pending" or "In process"
                    if (deadlineDate < currentDate && (data.status === 'Pending' || data.status ===
                            'In process')) {
                        $(row).addClass('red-row');
                        // console.log('Row colored red:', row);
                    }
                    if (data.status === 'Done') {
                        $(row).addClass('green-row');
                    }

                },
                initComplete: function() {
                    const $tableWrapper = $('#commentsTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                drawCallback: function(settings) {
                    var table = this.api();
                    table.column(0, {
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                Comments.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                Comments.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                Comments.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                Comments.button('.buttons-copy').trigger();
            });
            // Search button click handler
            $('#search-button').on('click', function() {

                table.ajax.reload();
            });

            // Reset button click handler
            $('#reset-button').on('click', function() {
                // Reset all filter inputs
                $('#resourceFilter').val('');
                $('#statusFilter').val('');
                $('#fromDate').val('');
                $('#toDate').val('');
                // Redraw the table without filters
                table.ajax.reload();
            });

            var table = $('#commentsTable').DataTable();

            // $('#search-input').on('keyup', function() {
            //     table.search(this.value).draw();
            // });
        });

        $('#commentsTable').on('click', '.deleteasset', function() {
            const id = $(this).data('id');
            var result = confirm("Are you sure you want to delete this comment?");

            if (result) {
                $.ajax({
                    url: `/comments-assign/${id}/delete`,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#commentsTable').DataTable().ajax.reload(); // Reload DataTable
                            $('#flash-message-container').html(response.flasher);
                        }else {
                            $('#flash-message-container').html(response.flasher);
                        }


                    },
                    error: function(xhr) {

                    },
                });
            }

        });

        // $(document).on('click', '.viewDocument', function() {
        //     const url = $(this).data('url');
        //     const comment = $(this).data('comment'); // Comment text
        //     $('#documentComment').text(comment || 'No comments available'); // Show comment or default text
        //     $('#documentImage').attr('src', url);
        //     $('#documentModal').modal('show');
        // });

        $(document).on("click", ".viewDocument", function() {
            let FileName = $(this).data("url") || '';
            let FileNameTitle = $(this).data("comment") || '';

            $("#LeaveViewerTitle").text(FileNameTitle);

            if (!FileName || typeof FileName !== 'string') {
                $("#LeaveViewerModalBody").html(
                    `<div class="alert alert-warning">No file available to preview</div>`
                );
                $("#LeaveViewDocument").modal("show");
                return;
            }

            // Make sure it's a string and safe
            FileName = FileName.toString();
            let ext = FileName.split('.').pop().toLowerCase();
            let fileUrl = `/attachments/${FileName.split('/').pop()}`;
            let html = "";

            if (ext === "pdf") {
                html = `<object data="${fileUrl}" type="application/pdf" style="width:100%; height:550px;"></object>`;
            } else if (["jpg","jpeg","png","gif"].includes(ext)) {
                html = `<img src="${fileUrl}" alt="Attachment File" style="width:100%; height:550px; object-fit:contain;">`;
            } else if (ext === "txt") {
                html = `<div class="txt-preview-container"
                style="width:100%; height:550px; overflow:auto; white-space:pre-wrap;
                       padding:10px; background:#f8f9fa; border:1px solid #ddd;"></div>`;
                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        $(".txt-preview-container").text(data);
                    },
                    error: function() {
                        $(".txt-preview-container").text("Error: File could not be loaded.");
                    }
                });
            } else if (["doc","docx","xls","xlsx","ppt","pptx"].includes(ext)) {
                html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(location.origin + fileUrl)}"
                        style="width:100%; height:550px;" frameborder="0"></iframe>`;
            } else if (ext === "csv") {
                html = `<div class="csv-preview-container" style="max-height:550px; overflow:auto;">
                  <table class="table table-striped table-hover table-bordered" id="csvTable">
                      <thead></thead><tbody></tbody>
                  </table>
                  <div class="csv-info mt-2 text-muted small"></div>
                </div>`;
                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        let lines = data.split('\n').filter(line => line.trim() !== '');
                        let tableHead = '', tableBody = '';
                        let rowCount = 0, colCount = 0;

                        if (lines.length > 0) {
                            let headers = lines[0].split(',');
                            colCount = headers.length;
                            tableHead = '<tr>' + headers.map(h => `<th style="position:sticky;top:0;background:#7DD7FF;color:white;">${h.trim()}</th>`).join('') + '</tr>';

                            for (let i = 1; i < lines.length; i++) {
                                let cells = lines[i].split(',');
                                if (cells.length === colCount) {
                                    rowCount++;
                                    tableBody += '<tr>' + cells.map(c => `<td title="${c.trim()}">${c.trim()}</td>`).join('') + '</tr>';
                                }
                            }
                        }
                        $("#csvTable thead").html(tableHead);
                        $("#csvTable tbody").html(tableBody);
                        $(".csv-info").html(`Showing ${rowCount} rows × ${colCount} columns`);
                    },
                    error: function() {
                        $("#csvTable").html('<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>');
                    }
                });
            } else {
                html = `<div class="alert alert-warning d-flex justify-content-center align-items-center"
                     style="width:100%; height:550px;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
            }

            $("#LeaveViewerModalBody").html(html);
            $("#LeaveViewDocument").modal("show");
        });



        $('#commentsTable').on('click', '.deleteDocument', function() {
            const id = $(this).data('id'); // Get the asset ID from the button's data-id attribute

            var result = confirm("Are you sure you want to delete this document?");

            if (result) {

                    $.ajax({
                        url: `/comments-assign/${id}/delete-document`, // Your API endpoint for deleting assets
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#commentsTable').DataTable().ajax.reload(); // Reload DataTable
                                $('#flash-message-container').html(response.flasher);
                            }else {
                                $('#flash-message-container').html(response.flasher);
                            }
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }

        });
    </script>

</x-default-layout>
