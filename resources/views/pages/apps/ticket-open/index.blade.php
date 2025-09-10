<x-default-layout>
    @section('title')
      Errors
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Errors</a></li>
            </ul>
        </div>
    </div>
    @can('Error Reporting Create')
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <!-- Ticket Comment -->
                <div class="col-12 mb-4">
                    <label for="comment" class="block text-sm font-medium text-gray-700">Errors</label>
                    <textarea id="comment" class="w-100 border rounded-md p-2" rows="4" placeholder="Describe the issue..."></textarea>
                </div>

                <!-- Image Upload Box -->

                <div class="col-12">
                    <label for="fileInput" class="form-label mb-1">Attachment</label>

                    <div id="dropzone"
                         class="border border-2 border-dashed rounded p-4 text-center position-relative">

                        <p class="mb-3 text-muted">Paste (Ctrl+V) or Drag & Drop images here</p>

                        <!-- Browse Button -->
                        <button type="button" class="submitButton w-150px h-35px my-0 pt-0">
                            <i class="bi bi-folder2-open me-1"></i> Browse Files
                        </button>

                        <!-- Hidden Input -->
                        <input type="file" id="fileInput" class="d-none" multiple accept="image/*">

                        <!-- Preview Container -->
                        <div id="preview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                </div>

                <!-- Bootstrap Icons CDN -->
                <link rel="stylesheet"
                    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


{{--                <!-- Preview Images -->--}}
{{--                <div id="preview" class="grid grid-cols-4 gap-2 mt-2"></div>--}}


            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end">
                    <button class="submitButton submitButton-green h-30px  w-95px me-0"
                        id="submitBtn">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
     @endcan

    <div class="row mt-2">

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
        <table class="table dataTable no-footer mt-4 tableStandard" id="ticketTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 ">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Errors</th>
{{--                    <th class="text-center align-middle text-nowrap px-5">Resource</th>--}}
{{--                    <th class="text-center align-middle text-nowrap px-5">Assigned By</th>--}}
                    <th class="text-center align-middle text-nowrap px-5">Document</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
        </table>
    </div>

    {{-- View store Document   --}}
    <!-- Document Modal -->
    <div class="modal fade" id="docModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Documents</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-wrap gap-2" id="docContainer">
                    <!-- Images will load here -->
                </div>
            </div>
        </div>
    </div>




</x-default-layout>

<script>
    $(document).ready(function() {

        const table = $('#ticketTable').DataTable({
            processing: true,
            serverSide: true,
            dom: 'lfrtip',
            fixedHeader: true,
            scrollX: true,
            ajax: {
                url: '/tickets/data',
                type: 'GET',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'comment',
                    name: 'comment'
                },
                // {
                //     data: 'resource',
                //     name: 'resource'
                // },
                // {
                //     data: 'assigned_by',
                //     name: 'assigned_by'
                // },
                {
                    data: 'document',
                    class: 'text-center',
                    name: 'document'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
            ],
            order: [
                [1, 'desc']
            ],
        });

        // Handle View Button Click
        $(document).on('click', '.viewDocBtn', function() {
            let docs = $(this).data('docs'); // yahan array mil raha hai
            let container = $('#docContainer');
            container.empty();

            if (Array.isArray(docs)) {
                docs.forEach(function(doc) {
                    container.append(`
                <div class="p-2">
                    <img src="/${doc}" class="img-thumbnail" style="width:250px; height:250px; object-fit:cover;">
                </div>
            `);
                });
            }

            $('#docModal').modal('show');
        });

        // Handle Delete Button Click
        $(document).on('click', '.deleteTicketBtn', function() {
            const ticketId = $(this).data('id');

            if (confirm('Are you sure you want to delete this Data?')) {
                $.ajax({
                    url: `/tickets/${ticketId}`,
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            table.ajax.reload(null, false);

                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });
            }
        });

    });
</script>

<script>

    document.addEventListener("DOMContentLoaded", () => {
        const dropzone = document.getElementById("dropzone");
        const fileInput = document.getElementById("fileInput");
        const preview = document.getElementById("preview");
        const submitBtn = document.getElementById("submitBtn");
        const comment = document.getElementById("comment");

        let images = [];

        // ---------------- Drag & Drop ----------------
        dropzone.addEventListener("dragover", e => {
            e.preventDefault();
            dropzone.classList.add("bg-blue-50");
        });

        dropzone.addEventListener("dragleave", () => {
            dropzone.classList.remove("bg-blue-50");
        });

        dropzone.addEventListener("drop", e => {
            e.preventDefault();
            dropzone.classList.remove("bg-blue-50");
            handleFiles(e.dataTransfer.files);
        });

        // ---------------- Paste ----------------
        document.addEventListener("paste", e => {
            if (e.clipboardData.files.length > 0) {
                handleFiles(e.clipboardData.files);
            }
        });

        // ---------------- Browse Button ----------------
        const browseBtn = dropzone.querySelector(".submitButton");
        browseBtn.addEventListener("click", e => {
            e.stopPropagation(); // prevent dropzone click
            fileInput.click();
        });

        // ---------------- Dropzone Click ----------------
        dropzone.addEventListener("click", e => {
            if (e.target === dropzone) {
                fileInput.click();
            }
        });

        // ---------------- File Input Change ----------------
        fileInput.addEventListener("change", () => {
            handleFiles(fileInput.files);
            fileInput.value = ""; // reset to allow same file selection
        });

        // ---------------- Handle Files ----------------
        function handleFiles(filesList) {
            for (let file of filesList) {
                if (file.type.startsWith("image/")) {
                    images.push(file);
                }
            }
            renderPreviews();
        }

        // ---------------- Render Previews ----------------
        function renderPreviews() {
            preview.innerHTML = "";
            images.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const wrapper = document.createElement("div");
                    wrapper.style.position = "relative";
                    wrapper.style.width = "100px";
                    wrapper.style.height = "100px";
                    wrapper.style.border = "1px solid #ccc";
                    wrapper.style.borderRadius = "6px";
                    wrapper.style.overflow = "hidden";
                    wrapper.style.display = "inline-block";
                    wrapper.style.margin = "2px";

                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.style.width = "100%";
                    img.style.height = "100%";
                    img.style.objectFit = "cover";

                    const removeBtn = document.createElement("button");
                    removeBtn.innerHTML = "×";
                    removeBtn.style.position = "absolute";
                    removeBtn.style.top = "2px";
                    removeBtn.style.right = "2px";
                    removeBtn.style.background = "rgba(0,0,0,0.6)";
                    removeBtn.style.color = "#fff";
                    removeBtn.style.border = "none";
                    removeBtn.style.borderRadius = "50%";
                    removeBtn.style.width = "20px";
                    removeBtn.style.height = "20px";
                    removeBtn.style.cursor = "pointer";
                    removeBtn.style.fontSize = "14px";
                    removeBtn.style.lineHeight = "18px";
                    removeBtn.style.textAlign = "center";

                    removeBtn.addEventListener("click", () => {
                        images.splice(index, 1);
                        renderPreviews();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    preview.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        // ---------------- Submit Ticket ----------------
            $('#submitBtn').on('click', function(e) {
                e.preventDefault(); // form submit ko rok do

                var formData = new FormData();
                formData.append("comment", $('#comment').val());
                formData.append("type", "Error");

                // images array ko append karo
                images.forEach(function(img) {
                    formData.append('images[]', img);
                });

                $.ajax({
                    url: '/tickets/store',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    processData: false, // FormData ke liye false
                    contentType: false, // FormData ke liye false
                    success: function(data) {
                        if (data.success) {
                            // Flasher inject
                            $('#flash-message-container').html(data.flasher);

                            // Clear form & preview
                            $('#comment').val('');
                            images = [];
                            renderPreviews();

                            // DataTable reload
                            $('#ticketTable').DataTable().ajax
                                .reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        // Optionally flasher error show kar sakte ho
                        if (xhr.responseJSON && xhr.responseJSON.flasher) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    }
                });
            });
    });
</script>
