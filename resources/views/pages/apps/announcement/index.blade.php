<x-default-layout>
    @section('title')
        Announcement
    @endsection
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/basic.css"
        integrity="sha512-+Vla3mZvC+lQdBu1SKhXLCbzoNCl0hQ8GtCK8+4gOJS/PN9TTn0AO6SxlpX8p+5Zoumf1vXFyMlhpQtVD5+eSw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" rel="stylesheet">

    <style>
        .dataTables_scrollBody {
            overflow-x: auto;
            overflow-y: hidden;
            cursor: grab;
            user-select: none;
            white-space: nowrap;
            padding-bottom: 10px;
        }

        .dataTables_scrollBody.dragging {
            cursor: grabbing;
        }

        /* CSV Preview Specific Styles */
        .csv-preview-container {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background: white;
        }

        #csvTable {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        #csvTable th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        #csvTable tr:hover td {
            background-color: #f8f9fa !important;
        }

        #csvTable td {
            border: 1px solid #ececec;
            vertical-align: top;
        }

        .csv-info {
            padding: 6px 12px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Announcement</a></li>
            </ul>
        </div>
    </div>

    <div class="row mt-2">

        @can('Announcements Create')
            <div class="add-button col mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewAnnouncement">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Announcement
                </button>
            </div>
        @endcan

        <div class="col-sm-5 mt-1 ">
            @can('Announcements Export')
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
            @endcan

        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="AnnouncementTable">
            <thead class="h-20px">
                <tr>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Title</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Announcement</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Critical Announcement</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Thumbnail</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Banner Image</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Card Image</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Attachment</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                    {{-- <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th> --}}
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Announcement Date</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">End Date</th>
                    <th colspan="2" class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                    <th colspan="2" class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
                <tr>
                    <th class="px-5">User</th>
                    <th class="px-5">Time</th>
                    <th class="px-5">User</th>
                    <th class="px-5">Time</th>
                </tr>

            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addNewAnnouncement" tabindex="-1" aria-modal="true" role="dialog"
        aria-labelledby="toddlersLabel">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content bg-light" style="max-height: 95vh; overflow: hidden;">

                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="ModelTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Announcement
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2" style="overflow-y: auto;">
                    <form action="" name="AnnouncementForm" id="AnnouncementForm" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="AnnouncementId" name="AnnouncementId" value="">
                        <input type="hidden" id="AnnouncementType" name="AnnouncementType" value="add">

                        <div class="row">
                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Title</label>
                                <div class="input-group">
                                    <input required="" name="title" id="title" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Announcement</label>
                                <div class="input-group">
                                    <textarea required="" name="announcement" id="announcement" type="text" autocomplete="off"
                                        class="input rounded" rows="2" value=""></textarea>
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <input class="h-15px w-15px" type="checkbox" name="critical_announcement"
                                    id="critical_announcement" value="yes">
                                <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                    for="critical_announcement">
                                    Critical Announcement
                                </label>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <div class="w-150px">
                                    <label class="w-200px">Thumbnail</label>
                                    <label class="mb-0 fs-9">Preffered Size 40px * 40px</label>
                                </div>
                                <div class="input-group ps-2">
                                    <input type="file" autocomplete="off" class="input rounded h-25px"
                                        value="" name="thumbnail" id="thumbnail">
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div id="ThumbnailImage">

                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <div class="w-150px">
                                    <label class="w-200px">Card Image</label>
                                    <label class="mb-0 fs-9">Preffered Size 225px * 200px</label>
                                </div>
                                <div class="input-group ps-2">
                                    <input type="file" autocomplete="off" class="input rounded h-25px"
                                        value="" name="card_img" id="card_img">
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div id="CardImage">

                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <div class="w-150px">
                                    <label class="w-200px">Banner Image</label>
                                    <label class="mb-0 fs-9">Preffered Size 1000px * 400px</label>
                                </div>
                                <div class="input-group ps-2">
                                    <input type="file" autocomplete="off" class="input rounded h-25px"
                                        value="" name="banner_image" id="banner_image">
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div id="BannerImage">

                            </div>
                            @can('Announcement Attachment Create')
                                <div class="col-sm-12 d-flex mt-6">
                                    <label class="w-200px">Attachment</label>
                                    <div class="input-group">
                                        <div id="attachment" class="dropzone dz-clickable p-2" style="width: 100%">
                                            <div class="dz-message needsclick">
                                                <br>Drop files here or click to upload.<br><br>
                                            </div>
                                        </div>
                                        {{-- <input type="file" autocomplete="off" class="input rounded" value=""
                                        name=""> --}}
                                    </div>

                                </div>
                                <div class="row" id="tempFileContainer">

                                </div>
                            @endcan

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Station</label>
                                <div class="input-group">
                                    <select autocomplete="off" name="station_id[]" id="station_id"
                                        class="input rounded h-25px" data-close-on-select="false"
                                        data-placeholder="Select Airport" data-allow-clear="true" multiple="multiple"
                                        required>
                                        <option value="select-all">Select All</option>
                                        @foreach ($airports as $airport)
                                            <option value={{ $airport->id }}>{{ $airport->iata_code }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error-span"></span>
                                </div>

                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" multiple="multiple" name="department_id[]"
                                        id="department_id" class="input rounded h-25px"
                                        data-placeholder="Select Department" data-close-on-select="false"
                                        data-allow-clear="true" required>
                                        <option value="select-all">Select All</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" disabled multiple="multiple" name="position_id[]"
                                        id="position_id" class="input rounded h-25px" style="display:none;"
                                        data-placeholder="Select Position" data-close-on-select="false"
                                        data-allow-clear="true" required>
                                        <option value="select-all" data-department="select-all">Select All</option>

                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}"
                                                data-department="{{ $position->department_id }}">
                                                {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="error-span"></span>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">Announcement Date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="announcement_date"
                                        id="announcement_date" autocomplete="off" class="input rounded datepicker"
                                        value="">
                                    <span class="error-span"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-6">
                                <label class="w-200px">End date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="end_date" id="end_date"
                                        autocomplete="off" class="input rounded datepicker" value="">
                                    <span class="error-span"></span>
                                </div>
                            </div>

                        </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit" id="BtnSubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
                </form>

            </div>
        </div>
    </div>
    <div id="editAttachmentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Edit Attachment
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="editAttachmentForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="attachment_id" id="attachment_id">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="input rounded h-25px" name="attachment_file"
                                id="attachment_file" required>
                            <span></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="saveAttachment"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="ViewerTitle"></span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex my-5" id="ViewerModalBody">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <div id="imageEditorModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Image to Edit -->
                            <img id="imageToEdit" src="" alt="Image to Edit" style="max-width: 100%;">
                        </div>
                        <div class="col-md-4 text-center">
                            <!-- Cropped Preview -->
                            <div id="editorPreview">
                                <img id="croppedPreview" src="" alt="Cropped Preview"
                                    style="max-width: 100%;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="button-container">
                        <div class="row">
                            <div class="col-9">
                                <button class="btn btn-primary" id="zoomIn">Zoom In</button>
                                <button class="btn btn-primary" type="button" id="move-up">Move Up</button>
                                <button class="btn btn-primary" type="button" id="move-right">Move
                                    Right</button>
                                <button class="btn btn-primary" id="rotateRight">Rotate Right</button>
                                <button class="btn btn-primary" type="button" id="scale-x">Flip
                                    Horizontal</button>
                                <button class="btn btn-primary" id="zoomOut">Zoom Out</button>
                                <button class="btn btn-primary" type="button" id="move-down">Move Down</button>
                                <button class="btn btn-primary" type="button" id="move-left">Move Left</button>
                                <button class="btn btn-primary" id="rotateLeft">Rotate Left</button>
                                <button class="btn btn-primary" type="button" id="scale-y">Flip
                                    Vertical</button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-danger" id="reset">Reset</button>
                                <button class="btn btn-success" id="saveImage">Save</button>
                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div> --}}
    <div id="imageEditorModal" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="imageEditorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="imageEditorModalLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Image
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="display: flex; justify-content: space-between; align-items: center;">
                    <div id="editor-container" style="flex: 2;">
                        <img id="imageToEdit" src="" alt="Image to Edit" style="max-width: 100%;">
                    </div>
                    <div id="editor-preview" style="flex: 1; text-align: center; margin-left: 20px;">
                        <img id="croppedPreview" src="" alt="Cropped Image Preview"
                            style="max-width: 100%; border: 1px solid #ccc;">
                    </div>
                </div>
                <div class="modal-footer py-3">
                    <div class="button-container">
                        <div class="row">
                            <div class="col-9">
                                <button class="submitButton w-95px" type="button" id="zoomIn">Zoom
                                    In</button>
                                <button class="submitButton w-95px" type="button" id="move-up">Move
                                    Up</button>
                                <button class="submitButton w-95px" type="button" id="move-right">Move
                                    Right</button>
                                <button class="submitButton w-95px" type="button" id="rotateRight">Rotate
                                    Right</button>
                                <button class="submitButton w-95px text-nowrap" type="button" id="scale-x">Flip
                                    Horizontal</button>
                                <button class="submitButton w-95px" type="button" id="zoomOut">Zoom
                                    Out</button>
                                <button class="submitButton w-95px" type="button" id="move-down">Move
                                    Down</button>
                                <button class="submitButton w-95px" type="button" id="move-left">Move
                                    Left</button>
                                <button class="submitButton w-95px" type="button" id="rotateLeft">Rotate
                                    Left</button>
                                <button class="submitButton w-95px" type="button" id="scale-y">Flip
                                    Vertical</button>
                            </div>
                            <div class="col-3 d-flex">
                                <button class="submitButton submitButton-red ms-0" type="button"
                                    id="reset">Reset</button>
                                <button class="submitButton submitButton-green w-90px me-0" type="button"
                                    id="saveImage">Save Image</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"
            integrity="sha512-U2WE1ktpMTuRBPoCFDzomoIorbOyUv0sP8B+INA3EzNAhehbzED1rOJg6bCqPf/Tuposxb5ja/MAUnC8THSbLQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
        <script>
            Dropzone.autoDiscover = false;
            let tempFileId = [];
            const iconMap = {
                'pdf': 'pdf.png',
                'doc': 'doc.png',
                'docx': 'doc.png',
                'xls': 'excel.png',
                'xlsx': 'csv.png',
                'txt': 'text.png',
            };

            // Crop Image Work Here
            document.addEventListener('DOMContentLoaded', function() {
                // File inputs
                const thumbnailInput = document.getElementById('thumbnail');
                const cardImgInput = document.getElementById('card_img');
                const bannerImgInput = document.getElementById('banner_image');

                // Preview containers
                const thumbnailPreview = document.getElementById('ThumbnailImage');
                const cardImgPreview = document.getElementById('CardImage');
                const bannerImgPreview = document.getElementById('BannerImage');

                // Editor elements
                const imageToEdit = document.getElementById('imageToEdit');
                const croppedPreview = document.getElementById('croppedPreview');

                const editorModal = new bootstrap.Modal(document.getElementById('imageEditorModal'));
                let cropper;
                let currentImageType = ''; // 'thumbnail', 'card_img', or 'banner_image'
                let currentFileInput = null;

                // Initialize preview containers
                function initPreviewContainers() {
                    [thumbnailInput, cardImgInput, bannerImgInput].forEach(input => {
                        const previewContainer = document.getElementById(`${input.id}Preview`);
                        if (!previewContainer) return;

                        // Create preview container if not exists
                        if (!previewContainer.querySelector('.image-preview')) {
                            previewContainer.innerHTML = `
                    <div class="image-preview" style="width: 150px; height: 150px; border: 1px dashed #ccc; 
                        display: flex; justify-content: center; align-items: center; cursor: pointer;">
                        <span>Click to upload ${input.id.replace('_', ' ')}</span>
                    </div>
                `;

                            // Add click handler
                            previewContainer.querySelector('.image-preview').addEventListener('click', () => {
                                input.click();
                            });
                        }
                    });
                }

                // Initialize all preview containers
                initPreviewContainers();

                // Common function to handle file selection
                function handleFileSelect(event, imageType) {
                    const file = event.target.files[0];
                    if (!file) return;

                    currentImageType = imageType;
                    currentFileInput = event.target;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imageToEdit.src = e.target.result;
                        editorModal.show();
                    };
                    reader.readAsDataURL(file);
                }

                // Initialize cropper when modal is shown
                editorModal._element.addEventListener('shown.bs.modal', function() {
                    if (cropper) {
                        cropper.destroy();
                    }


                    cropper = new Cropper(imageToEdit, {
                        aspectRatio: NaN,
                        viewMode: 0,
                        autoCropArea: 1,
                        movable: true,
                        zoomable: true,
                        rotatable: true,
                        scalable: true,
                        responsive: true,

                        crop: function(event) {
                            const canvas = cropper.getCroppedCanvas({
                                width: 500,
                                height: 500
                            });
                            croppedPreview.src = canvas.toDataURL(
                                'image/png');
                        }
                    });

                    // Button handlers
                    document.getElementById('zoomIn').addEventListener('click', () => cropper.zoom(0.1));
                    document.getElementById('zoomOut').addEventListener('click', () => cropper.zoom(-0.1));
                    document.getElementById('rotateLeft').addEventListener('click', () => cropper.rotate(-90));
                    document.getElementById('rotateRight').addEventListener('click', () => cropper.rotate(90));
                    // Move up
                    document.getElementById('move-up').addEventListener('click', function() {
                        if (cropper) cropper.move(0, -10);
                    });

                    // Move down
                    document.getElementById('move-down').addEventListener('click', function() {
                        if (cropper) cropper.move(0, 10);
                    });

                    // Move left
                    document.getElementById('move-left').addEventListener('click', function() {
                        if (cropper) cropper.move(-10, 0);
                    });

                    // Move right
                    document.getElementById('move-right').addEventListener('click', function() {
                        if (cropper) cropper.move(10, 0);
                    });

                    // Flip horizontally
                    let scaleX = 1;
                    document.getElementById('scale-x').addEventListener('click', function() {
                        scaleX = scaleX === 1 ? -1 : 1;
                        if (cropper) cropper.scaleX(scaleX);
                    });

                    // Flip vertically
                    let scaleY = 1;
                    document.getElementById('scale-y').addEventListener('click', function() {
                        scaleY = scaleY === 1 ? -1 : 1;
                        if (cropper) cropper.scaleY(scaleY);
                    });
                    document.getElementById('reset').addEventListener('click', () => cropper.reset());
                });

                // Save image functionality
                document.getElementById('saveImage').addEventListener('click', function() {
                    if (!cropper || !currentImageType || !currentFileInput) return;

                    // Get cropped canvas
                    const canvas = cropper.getCroppedCanvas();

                    // Convert canvas to blob
                    canvas.toBlob(function(blob) {
                        // Create a new File object from the blob
                        const fileName = `${currentImageType}_${Date.now()}.png`;
                        const croppedFile = new File([blob], fileName, {
                            type: 'image/png'
                        });

                        // Create a DataTransfer object to set the file
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(croppedFile);

                        // Update the file input with the cropped image
                        currentFileInput.files = dataTransfer.files;

                        // Update the preview
                        const previewUrl = canvas.toDataURL('image/png');
                        const previewContainer = document.getElementById(`${currentImageType}Image`);

                        if (previewContainer) {
                            previewContainer.innerHTML = `
                    <div class="image-preview" style="width: 150px; height: 150px; position: relative;">
                        <img src="${previewUrl}" style="max-width: 100%; max-height: 100%;">
                        <button class="btn btn-sm btn-danger" style="position: absolute; top: 0; right: 0;" 
                            onclick="removeImage('${currentImageType}')">×</button>
                    </div>
                `;
                        }

                        // Close the modal
                        editorModal.hide();
                    }, 'image/png');
                });

                // Event listeners for file inputs
                thumbnailInput.addEventListener('change', (e) => handleFileSelect(e, 'thumbnail'));
                cardImgInput.addEventListener('change', (e) => handleFileSelect(e, 'card_img'));
                bannerImgInput.addEventListener('change', (e) => handleFileSelect(e, 'banner_image'));

                // Clean up when modal is closed
                editorModal._element.addEventListener('hidden.bs.modal', function() {
                    if (cropper) {
                        cropper.destroy();
                    }
                });
            });

            // Function to remove image
            function removeImage(imageType) {
                const input = document.getElementById(imageType);
                const previewContainer = document.getElementById(`${imageType}Image`);

                if (input && previewContainer) {
                    input.value = '';
                    previewContainer.innerHTML = `
            <div class="image-preview" style="width: 150px; height: 150px; border: 1px dashed #ccc; 
                display: flex; justify-content: center; align-items: center; cursor: pointer;">
                <span>Click to upload ${imageType.replace('_', ' ')}</span>
            </div>
        `;

                    // Re-add click handler
                    previewContainer.querySelector('.image-preview').addEventListener('click', () => {
                        document.getElementById(imageType).click();
                    });
                }
            }
            $(document).ready(function() {
                $('#department_id').select2({
                    dropdownParent: $('#addNewAnnouncement'),
                    closeOnSelect: false,
                })

                $('#department_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop(
                            'selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#department_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });

                $('#station_id').select2({
                    dropdownParent: $('#addNewAnnouncement'),

                    dropdownAutoWidth: true,
                    closeOnSelect: false
                });

                $('#station_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop(
                            'selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#station_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.val()?.length || 0;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text(
                            "Unselect All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text(
                            "Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    }
                });





                $('#position_id').select2({
                    dropdownParent: $('#addNewAnnouncement'),
                })

                $('#position_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop(
                            'selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#position_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });

                // Delete Temp File Here

                function DeleteTemFile(fileId) {
                    if (tempFileId.lenght > 0) {
                        $.ajax({
                            url: "{{ route('tempfile.delete') }}",
                            type: "DELETE",
                            data: {
                                fileId: tempFileId,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                tempFileId = [];
                            },
                            error: function(xhr) {
                                console.error('AJAX error:', xhr.responseText);
                            }
                        });
                    }



                }

                $('#addNewAnnouncement').on('hidden.bs.modal', function() {
                    $('#AnnouncementForm')[0].reset();
                    $('.text-danger').text('');
                    $('#AnnouncementType').val('add');
                    $('#AnnouncementId').val('');
                    $('#department_id').val('').change();
                    $('#station_id').val('').change();
                    $('#critical_announcement').prop('checked', false);
                    $('#position_id').val('').change()
                    $('#ThumbnailImage').html("");
                    $('#ThumbnailImage').css({
                        "width": "0px",
                        "height": "0px"
                    });
                    $('#bannerImage').html("")
                    $('#bannerImage').css({
                        "width": "0px",
                        "height": "0px"
                    });
                    $('#CardImage').html("");
                    $('#CardImage').css({
                        "width": "0px",
                        "height": "0px"
                    });
                    $('#tempFileContainer').html("");
                    $('#position_id').removeAttr('data-selected-positions');
                    $('#ModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Add New Announcement');
                    });

                    $("#BtnSubmit").prop("disabled", false);
                    DeleteTemFile();
                });
                // Number Selected Position here

                function NumberSelectedPosition() {
                    const $select = $("#position_id");
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                }

                const allPositions = $('#position_id option').clone();


                $('#department_id').on('change', function() {
                    const departmentIds = $(this).val();

                    if (departmentIds && departmentIds.length > 0) {

                        const filteredPositions = allPositions.filter(function() {

                            const isSelectAllOption = $(this).val() === "select-all" || $(this).text()
                                .toLowerCase().includes("select-all");

                            return !isSelectAllOption && departmentIds.includes($(this).data(
                                'department').toString()) || $(
                                this).val() === "";
                        });

                        var firstOption = $('#position_id option:first');
                        $('#position_id').empty()
                            .append(firstOption)
                            .append(filteredPositions)
                            .val("")
                            .show()
                            .trigger('change');
                        $("#position_id").prop("disabled", false);

                    } else {
                        $("#position_id").val([]).trigger("change");
                        $("#position_id").prop("disabled", true);
                    }
                });




                // Multiple File Upload Using Dropzone here


                const dropzone = $("#attachment").dropzone({
                    url: "{{ route('temp.store') }}",
                    maxFiles: 5,
                    paramName: 'file',
                    addRemoveLinks: true,
                    acceptedFiles: "",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    sending: function(file, xhr, formData) {
                        $("button[type=submit]").prop("disabled", true);
                    },
                    success: function(file, response) {
                        tempFileId.push(response.FileId)

                        const filePath = response.Name;
                        const fileExt = filePath.split('.').pop().toLowerCase();

                        const icon = iconMap[fileExt] ?? 'default.png';

                        var html = `<div class="col-2" id="row-image-${response.FileId}">
                     <div class="card">
                     <input type="hidden" name="file_array[]" value="${response.FileId}">
                     <img src="{{ asset('storage/uploads/sample/icon') }}/${icon}" class="card-img-top" height="100px" width="100px" alt="...">
                     <div class="card-body p-1">
                     <span>${response.FileName}</span>
                     <a href="javascript:void(0)" data-id="${response.FileId}"  class="Deletefile"><button class="submitButton submitButton-red">Delete</button></a>
                     </div>
                     </div>
                     </div>`

                        $('#tempFileContainer').append(html);
                    },
                    complete: function(file) {
                        this.removeFile(file);
                        if (this.getQueuedFiles().length === 0 && this.getUploadingFiles().length === 0) {
                            $("button[type=submit]").prop("disabled", false);

                        }
                    },
                    maxfilesexceeded: function(file) {
                        this.removeFile(file)
                        $('#flash-message-container').html(response.flasher);
                    }

                });

                $("#tempFileContainer").on("click", ".Deletefile", function() {
                    let id = $(this).data('id');
                    $('#row-image-' + id).remove();
                });




                // Announcement Store And Update Here
                $("#AnnouncementForm").submit(function(event) {
                    event.preventDefault();
                    let element = $(this);
                    let AnnouncementType = $('#AnnouncementType').val();
                    let AnnouncementId = $('#AnnouncementId').val();
                    let ActionMethod = AnnouncementType === 'add' ? 'POST' : 'PUT';
                    let ActionUrl = AnnouncementType === 'add' ? '{{ route('announcement.store') }}' :
                        '{{ route('announcement.update', '') }}/' + AnnouncementId;
                    $("#BtnSubmit").prop("disabled", true);
                    var formData = new FormData(element[0]);

                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));



                    $.ajax({
                        url: ActionUrl,
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $("#BtnSubmit").prop("disabled", false);


                            if (response['status'] === true) {

                                $('#addNewAnnouncement').modal('hide');
                                $('#AnnouncementTable').DataTable().ajax.reload(null, false);

                            } else {
                                let errors = response['errors'];
                                $("#BtnSubmit").prop("disabled", false);

                                $.each(errors, function(key, value) {
                                    let inputField = $(`[id=${key}]`);
                                    inputField.addClass('is-invalid');
                                    inputField.siblings('span.error-span').addClass(
                                            'text-danger')
                                        .text(value[0]);
                                });
                            }

                        }

                    })

                })

                // Grab Horizontally Scroll Function Here
                function enableHorizontalScrollOnDrag($wrapper) {
                    let isDragging = false;
                    let startX;
                    let scrollLeft;

                    $wrapper.on('mousedown', function(e) {
                        isDragging = true;
                        startX = e.pageX - $wrapper.offset().left;
                        scrollLeft = $wrapper.scrollLeft();
                        $wrapper.addClass('dragging');
                    });

                    $(document).on('mouseup', function() {
                        isDragging = false;
                        $wrapper.removeClass('dragging');
                    });

                    $(document).on('mousemove', function(e) {
                        if (!isDragging) return;
                        e.preventDefault();
                        const x = e.pageX - $wrapper.offset().left;
                        const walk = (x - startX) * 1.5;
                        $wrapper.scrollLeft(scrollLeft - walk);
                    });
                }

                AnnouncementTable = $('#AnnouncementTable').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: "lfrtip",
                    scrollX: true,
                    autoWidth: true,
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    ajax: '{{ route('announcement.getAnnouncementData') }}',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Announcement",
                            filename: 'Announcement_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Announcement"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Announcement",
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
                    columns: [{
                            data: null,
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'announcement',
                            name: 'announcement'
                        },
                        {
                            data: 'critical_announcement',
                            name: 'critical_announcement',
                        },
                        {
                            data: 'thumbnail',
                            name: 'thumbnail'
                        },
                        {
                            data: 'banner',
                            name: 'banner'
                        },
                        {
                            data: 'card',
                            name: 'card'
                        },
                        {
                            data: 'attachments',
                            name: 'attachments'
                        },
                        {
                            data: 'station',
                            name: 'station',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'departments',
                            name: 'departments'
                        },
                        // {
                        //     data: 'positions',
                        //     name: 'positions'
                        // },
                        {
                            data: 'announcement_date',
                            name: 'announcement_date'
                        },
                        {
                            data: 'end_date',
                            name: 'end_date'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by'
                        },
                        {
                            data: 'created_by_date',
                            name: 'created_by_date'
                        },
                        {
                            data: 'updated_by',
                            name: 'updated_by'
                        },
                        {
                            data: 'updated_by_date',
                            name: 'updated_by_date'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    initComplete: function() {
                        const $scrollBody = $('.dataTables_scrollBody');
                        enableHorizontalScrollOnDrag($scrollBody);
                    }
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    AnnouncementTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    AnnouncementTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    AnnouncementTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    AnnouncementTable.button('.buttons-copy').trigger();
                });

                // Edit Announcement Here
                $("#AnnouncementTable").on('click', '.announcement-edit-btn', function() {
                    let id = $(this).data('id');
                    const rowData = $('#AnnouncementTable').DataTable().row($(this).closest('tr')).data();
                    console.log(rowData);
                    $('#title').val(rowData.title);
                    $('#announcement').val(rowData.announcement);
                    $('#ThumbnailImage').html(rowData.thumbnail);
                    if (rowData.thumbnail) {
                        $('#ThumbnailImage').css({
                            "width": "100px",
                            "height": "100px",
                            "margin-left": "157px",
                            "margin-top": "10px"
                        });
                    }

                    $('#bannerImage').html(rowData.banner)
                    if (rowData.banner) {
                        $('#bannerImage').css({
                            "width": "100px",
                            "height": "50px",
                            "margin-left": "157px",
                            "margin-top": "10px"
                        });
                    }

                    $('#CardImage').html(rowData.card)
                    if (rowData.card) {
                        $('#CardImage').css({
                            "width": "100px",
                            "height": "100px",
                            "margin-left": "157px",
                            "margin-top": "10px"
                        });
                    }

                    $('#announcement_date').val(rowData.announcement_date_input);
                    $('#end_date').val(rowData.end_date_input);
                    $('#AnnouncementId').val(rowData.id);
                    $('#AnnouncementType').val("edit");
                    let departmentIds = JSON.parse(rowData.department_id);
                    let positionIds = JSON.parse(rowData.position_id);
                    let stationIds = JSON.parse(rowData.station_id);

                    $('#department_id').val(departmentIds).trigger('change');
                    $('#station_id').val(stationIds).trigger('change');
                    if (rowData.critical_announcement_value == "yes") {
                        $('#critical_announcement').prop('checked', true);
                    }






                    setTimeout(function() {
                        $('#position_id').val(positionIds).trigger('change');
                    }, 300);
                    NumberSelectedPosition()

                    $('#ModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Edit Announcement');
                    });
                    $('#addNewAnnouncement').modal('show');
                });

                // delete Announcement here

                $("#AnnouncementTable").on('click', '.announcement-delete-btn', function() {
                    let id = $(this).data('id');

                    if (confirm("Are you sure you want to delete this?")) {
                        $.ajax({
                            url: '{{ route('announcement.delete') }}',
                            type: 'DELETE',

                            data: {
                                id: id,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                $('#AnnouncementTable').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                alert("Error Deleting Safety")
                            }
                        });
                    }
                });

                // Delete Attachment File Here
                $(document).on("click", ".attachment-delete-btn", function() {
                    let id = $(this).data('id');


                    if (confirm("Are you sure you want to delete this?")) {
                        $.ajax({
                            url: '{{ route('attachment.delete') }}',
                            type: 'DELETE',

                            data: {
                                id: id,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                $('#AnnouncementTable').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                alert("Error Deleting Safety")
                            }
                        });
                    }
                })

                // Edit Attachment Work Here
                $(document).on('click', '.attachment-edit-btn', function() {
                    const id = $(this).data('id');
                    console.log(id);
                    $('#attachment_id').val(id);
                    $('#editAttachmentModal').modal('show');
                });
                $("#editAttachmentForm").submit(function(event) {
                    event.preventDefault();
                    let element = $(this);

                    var formData = new FormData(element[0]);
                    $("#saveAttachment").prop("disabled", true);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));



                    $.ajax({
                        url: "{{ route('attachment.update') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $("#saveAttachment").prop("disabled", false);


                            if (response['status'] === true) {
                                $('#editAttachmentModal').modal('hide');
                                $('#AnnouncementTable').DataTable().ajax.reload(null, false);
                                $('#editAttachmentForm')[0].reset();

                            } else {
                                let errors = response['errors'];
                                $("#saveAttachment").prop("disabled", false);

                                $.each(errors, function(key, value) {
                                    let inputField = $(`[id=${key}]`);
                                    inputField.addClass('is-invalid');
                                    inputField.siblings('span').addClass('text-danger')
                                        .text(value[0]);
                                });
                            }

                        }

                    })


                })

                $(document).on("click", ".attachment-view-btn", function() {
                    let FileName = $(this).data("url");
                    let Name = $(this).data("name");
                    $("#ViewerTitle").text(Name);
                    let ext = FileName.split('.').pop().toLowerCase();
                    let html = "";
                    let fileUrl = FileName ? `{{ asset('announcementFiles/attachments/${FileName}') }}` : null;

                    if (ext == "pdf") {
                        html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                        $("#ViewerModalBody").html(html);
                        $('.pdfViewer').attr('data', fileUrl);

                    } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif" || ext == "webp") {
                        html =
                            `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "txt") {
                        html =
                            `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                $(".txt-preview-container").text(data);
                            },
                            error: function() {
                                $(".txt-preview-container").text(
                                    "Error: File could not be loaded.");
                            }
                        });

                    } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                        ext == "pptx") {
                        html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "csv") {
                        html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                let lines = data.split('\n').filter(line => line.trim() !== '');
                                let tableHead = '';
                                let tableBody = '';
                                let rowCount = 0;
                                let colCount = 0;

                                if (lines.length > 0) {
                                    // Process headers
                                    let headers = lines[0].split(',');
                                    colCount = headers.length;
                                    tableHead += '<tr>';
                                    headers.forEach(header => {
                                        tableHead +=
                                            `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                                    });
                                    tableHead += '</tr>';

                                    // Process rows
                                    for (let i = 1; i < lines.length; i++) {
                                        let cells = lines[i].split(',');
                                        if (cells.length === colCount) { // Only add complete rows
                                            rowCount++;
                                            tableBody += '<tr>';
                                            cells.forEach(cell => {
                                                tableBody +=
                                                    `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                            });
                                            tableBody += '</tr>';
                                        }
                                    }
                                }

                                $("#csvTable thead").html(tableHead);
                                $("#csvTable tbody").html(tableBody);
                                $(".csv-info").html(
                                    `Showing ${rowCount} rows × ${colCount} columns`);

                                // Apply additional styling after table is loaded
                                $("#csvTable").css('width', '100%');
                                $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                                $("#csvTable").addClass('table-sm'); // For more compact view
                            },
                            error: function() {
                                $("#csvTable").html(
                                    '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                                );
                            }
                        });
                    } else {
                        html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
                        $("#ViewerModalBody").html(html);
                    }

                    $("#viewDocument").modal("show");
                });

            })
        </script>
    @endpush

</x-default-layout>
