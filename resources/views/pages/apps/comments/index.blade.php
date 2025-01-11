<x-default-layout>
    @section('title')
        Comments
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Comments</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Resource</label>
                    <select name="" id="resourceFilter" class="input rounded h-25px">
                        <option value="" selected>Select Resource</option>
                        <option value="Aleem">Aleem</option>
                        <option value="Ammar">Ammar</option>
                        <option value="Areeba">Areeba</option>
                        <option value="Babar">Babar</option>
                        <option value="Fahad">Fahad</option>
                        <option value="Farjad">Farjad</option>
                        <option value="Jannat">Jannat</option>
                        <option value="Junaid">Junaid</option>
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
                    <input class="datepicker input  rounded h-25px"  id="toDate" fdprocessedid="qjftja">
                </div>
                <div class="col"></div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6"
                        fdprocessedid="8vi54g" id="reset-button">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0"
                        fdprocessedid="8lf33b" id="search-button">
                        Search<i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewComment">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Comment
        </button>

    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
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
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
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
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5 w-25">Comment</th>
                    <th class="text-center align-middle text-nowrap px-5">Resource Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
           
        </tbody>
    </table>
                {{-- <tr>
                    <td class="">1</td>
                    <td class="">Ask to add white border of 5px align with breadcrumb with sharp edges</td>
                    <td class="">Jannat</td>
                    <td class="">2024-12-10</td>
                    <td class=""><button class="blueBtn rounded">Upload </button></td>
                    <td class="d-flex justify-content-center align-items-center">
                        <select class="input rounded w-100px">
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
                    </td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">1</td>
                    <td class="">Ask to add white border of 5px align with breadcrumb with sharp edges</td>
                    <td class="">Jannat</td>
                    <td class="">2024-12-10</td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="greenBtn rounded-start w-45px h-20px">View</button>
                            <button class="editBtn w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                    <td class="d-flex justify-content-center align-items-center">
                        <select class="input rounded w-100px">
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
                    </td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
 </tr> --}}
    </div>
    <div class="card mt-4 p-5">
        <h4>Documents View</h4>
    </div>
    <div id="documentModal" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Document Viewer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="documentImage" src="" alt="Document" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addNewComment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0" >
                    <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Comment
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="comments">
                    @csrf
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <input type="hidden" id="commentId" name="id" value=""> <!-- Hidden ID field -->

                            <label class="w-175px">Comment</label>
                            <div class="input-group">
                                <textarea required="" type="text" autocomplete="off" class="input rounded" value="" name="comment"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Resource</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px" name="resource">
                                    <option value="N/A" selected>Select Resource</option>
                                    <option value="Aleem">Aleem</option>
                                    <option value="Ammar">Ammar</option>
                                    <option value="Areeba">Areeba</option>
                                    <option value="Babar">Babar</option>
                                    <option value="Fahad">Fahad</option>
                                    <option value="Farjad">Farjad</option>
                                    <option value="Jannat">Jannat</option>
                                    <option value="Junaid">Junaid</option>
                                    <option value="Osama">Osama</option>
                                    <option value="Shoaib">Shoaib</option>
                                    <option value="Waqar">Waqar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datetimepicker" value="" name="date">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Document</label>
                            <div class="input-group">
                                <input type="file" autocomplete="off" class="input rounded h-25px"
                                    value="" name="document">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" id="btnsubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <div id="uploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="document_id" id="uploadDocumentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="form-control" name="document" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <div id="editDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="document_id" id="documentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="form-control" name="document" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveDocument">Save</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>

// $(document).on('click', '.editasset', function() {
//                 const id = $(this).data('id');
//                 $('#documentId').val(id); // Populate the modal form with the document ID
//                 $('#editDocumentModal').modal('show');
//             });
        //    // Save updated document
        //    $('#saveDocument').on('click', function() {
        //         const formData = new FormData($('#editDocumentForm')[0]);

        //         $.ajax({
        //             url: '/comments.edit-document', // Backend route for editing
        //             type: 'POST',
        //             data: formData,
        //             processData: false,
        //             contentType: false,
        //             success: function(response) {
        //                 $('#editDocumentModal').modal('hide');
        //                 Swal.fire({
        //                     icon: 'success',
        //                     title: 'updated!',
        //                     text: response.message,
        //                 });
        //                 $('#commentsTable').DataTable().ajax.reload();
        //                 // location.reload(); // Optionally refresh the table
        //             },
        //             error: function(xhr) {
        //                 alert('Error updating the document.');
        //             },
        //         });
        //     });

        $(document).ready(function () {
    // Handle form submission
    $("#comments").submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        const form = $("#comments")[0];
        const formData = new FormData(form);

        const commentId = $('#commentId').val(); // Check for comment ID (to distinguish between create and update)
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
            success: function (response) {
                // Display success feedback
                Swal.fire({
                    icon: 'success',
                    title: commentId ? 'Updated!' : 'Added!',
                    text: response.message,
                });

                // Hide modal and reload DataTable
                $('#addNewComment').modal('hide');
                $('#commentsTable').DataTable().ajax.reload(null, false);

                // Reset form and re-enable submit button
                $('#comments')[0].reset();
                $("#btnsubmit").prop("disabled", false);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    // Handle validation errors
                    if (errors.comment) {
                        $('#commentError').text(errors.comment[0]); // Example error handling for 'comment'
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: xhr.responseJSON.message || 'Please check the form fields.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON.message || 'An error occurred.',
                    });
                }
                $("#btnsubmit").prop("disabled", false);
            },
        });
    });

    // Reset form and clear errors when modal is closed
    $('#addNewComment').on('hidden.bs.modal', function () {
        $('#addEditModalTitle').text('Add New Comment');
        $('#comments')[0].reset(); // Reset form fields
        $('#commentId').val(''); // Clear the comment ID field
        $('.text-danger').text(''); // Clear validation error messages
        $("#btnsubmit").prop("disabled", false); // Re-enable submit button
    });

    // Edit button logic
    $('#commentsTable').on('click', '.editasset', function () {
        const commentId = $(this).data('id');
        $('#addEditModalTitle').text('Edit Comment');

        $.get(`/comments-assign/${commentId}/edit`, function (data) {
            // Populate modal fields with fetched data
            $('#commentId').val(data.id);
            $('textarea[name="comment"]').val(data.comment);
            $('select[name="resource"]').val(data.resource_name);
            $('input[name="date"]').val(data.date);
            // Show modal
            $('#addNewComment').modal('show');
        });
    });
});


$('#commentsTable').on('change', '.statusDropdown', function () {
    const id = $(this).data('id'); // Get the ID of the row
    const status = $(this).val(); // Get the selected value

    // Send AJAX request to update the status
    $.ajax({
        url: `/comments-assign/${id}/update-status`, // API endpoint for updating status
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'), // Include CSRF token
            status: status
        },
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Status Updated',
                text: response.message,
            });
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Unable to update the status.',
            });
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
                        $('#editDocumentModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'updated!',
                            text: response.message,
                        });
                        $('#commentsTable').DataTable().ajax.reload();
                        // location.reload(); // Optionally refresh the table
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
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded!',
                            text: response.message,
                        });
                        // alert('Document uploaded successfully!');
                        $('#uploadDocumentModal').modal('hide');
                        $('#commentsTable').DataTable().ajax.reload(); // Reload the DataTable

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



// $(document).ready(function () {
//     $("#comments").submit(function (event) {
//         event.preventDefault(); 

//         const formData = new FormData(this);

//         $.ajax({
//             url: "/comments-assign",
//             type: "POST",
//             data: formData,
//             contentType: false,
//             processData: false,
//             success: function (response) {
//                 // Handle success
//                alert("Form submitted successfully!");
//                console.log(response);
//                $('#commentsTable').DataTable().ajax.reload(); // Reload the DataTable

//               $('#addNewComment').modal('hide');
//               $("#comments")[0].reset(); // Reset the form

//             },
//             error: function (error) {
//                 // Handle error
//                 alert("There was an error submitting the form.");
//                 console.error(error);
//             }
//         });
//     });
// });

    </script>

<script>
   $(document).ready(function() {
    $('#commentsTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: function(data, callback) {
            // Get filter values
            var resource = $('#resourceFilter').val();  // Assuming you have an id for this filter
            var status = $('#statusFilter').val();  // Assuming you have an id for this filter
            var fromDate = $('#fromDate').val();  // Assuming you have an id for this filter
            var toDate = $('#toDate').val();  // Assuming you have an id for this filter

            // Send the filter data with the AJAX request
            $.ajax({
                url: '/comments-assign/data',  // Adjust the route accordingly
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
        columns: [
            { data: 'id', name: 'id' },
            { data: 'comment', name: 'comment', class:'text-wrap' },
            { data: 'resource_name', name: 'resource_name' },
            { data: 'date', name: 'date' },
            {
                            data: 'document',
                            name: 'document',
                            render: function(data, type, row) {
                                if (row.resource_name && data && data !== 'N/A') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="greenBtn rounded-start w-45px viewDocument" data-url="${data}">View</button>
                              <button class="editBtn w-45px editDocument" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-45px deleteDocument rounded-end" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.resource_name) {
                                    return `<button class="blueBtn rounded uploadDocument" data-id="${row.id}">Upload</button>`;
                                }
                                else {
                                  return ''; // Return empty string if employee data is null
                               }
                            },
                            defaultContent: '',
                        },
{
    data: 'status',
    name: 'status',
    render: function (data, type, row) {
        return `
            <select class="input rounded w-100px statusDropdown" data-id="${row.id}">
                <option value="Done" ${data === 'Done' ? 'selected' : ''}>Done</option>
                <option value="Pending" ${data === 'Pending' ? 'selected' : ''}>Pending</option>
                <option value="In process" ${data === 'In process' ? 'selected' : ''}>In process</option>
            </select>
        `;
    },
    defaultContent: ''
},            {
                            data: 'action',
                            name: 'action',
                            render: function(data, type, row) {
                                // Check if the asset is assigned
                                if (row.resource_name) {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deleteasset rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
                                } else {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deletecomment rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
                                }
                            },
                            defaultContent: ''
                        }
        ]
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

$('#search-input').on('keyup', function() {
    table.search(this.value).draw();
});
});

   $('#commentsTable').on('click', '.deleteasset', function () {
    const id = $(this).data('id');
    Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/comments-assign/${id}/delete`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                    });
                    $('#commentsTable').DataTable().ajax.reload(); // Reload DataTable
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete document.',
                    });
                },
            });
        }
    });
});

$(document).on('click', '.viewDocument', function() {
                const url = $(this).data('url');
                $('#documentImage').attr('src', url);
                $('#documentModal').modal('show');
            });

            $('#commentsTable').on('click', '.deleteDocument', function() {
                const id = $(this).data('id'); // Get the asset ID from the button's data-id attribute

                Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
    }).then((result) => {
        if (result.isConfirmed) {

                    $.ajax({
                        url: `/comments-assign/${id}/delete-document`, // Your API endpoint for deleting assets
                        type: 'DELETE',
                        headers: {
                       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // alert(response.message); // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                            });
                            $('#commentsTable').DataTable().ajax.reload(); // Reload the DataTable
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });
            });
</script>

</x-default-layout>
