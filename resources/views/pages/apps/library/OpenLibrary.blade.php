<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Library
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <style>
        .sidebar {
            height: 100vh;
            overflow-y: scroll;
        }

        .sidebar ul.menu li a {
            gap: 10px;
            border-bottom: 1px solid #efebeb !important;
            transition: background-color 0.3s;
        }

        /*
        .sidebar ul.menu li a:hover,
        .sidebar ul.menu li a.active {
            background-color: #ffc !important;
        } */

        .tree span {
            font-size: 13px;
            font-style: italic;
            letter-spacing: 0.4px;
            color: #666363;
        }

        .tree .fa-folder-open,
        .tree .fa-folder {
            color: #007bff;
            font-size: 1.2rem
        }

        .tree .fa-html5 {
            color: #f21f10;
        }

        .tree ul {
            padding-left: 5px;
            list-style: none;
        }

        .tree ul li {
            position: relative;
            padding-top: 5px;
            padding-bottom: 5px;
            padding-left: 7px;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            user-select: none;
        }

        .tree ul li details summary {
            outline: none;
        }

        .tree ul li details summary::-webkit-details-marker {
            display: none;
        }

        .tree ul li details[open]>summary i:before {
            content: "\f07c";
        }

        .tree ul li:before {
            position: absolute;
            top: 19px;
            left: 0;
            width: 7px;
            height: 1px;
            margin: auto;
            content: '';
            background-color: #666;
        }

        .tree ul li:after {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 1px;
            height: 100%;
            content: '';
            background-color: #666;
        }

        .tree ul li:last-child:after {
            height: 19px;
        }

        .tree ul a {
            cursor: pointer;
        }

        .tree ul a:hover {
            text-decoration: none;
        }

        .app-container {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .d-none {
            display: none !important;
        }

        .pdfPreview iframe {
            width: 100%;
            /* Ensure it spans the entire width */
            height: 500px;
            /* Adjust the height */
            border: none;
            /* Remove border if any */
        }

        ::marker {
            font-size: 0px !important
        }

        .tree summary.active {
            background-color: rgb(244, 244, 112) !important;
        }

        /* Smooth transition for better effect */
        .tree summary {
            transition: all 0.3s ease;
        }

        #gsrm-library.active:after {
            position: absolute;
            top: 124px;
            bottom: 0;
            left: 22px;
            width: 1px;
            height: 60px;
            z-index: 9;
            content: '';
            background-color: #666;
        }

        #gsrm-libraryTab.active ul .tree.position-relative.mt-2.py-3.px-0.fs-8.fw-normal.card.d-none {
            display: block !important;
        }
    </style>
    <div class="row p-2">
        <div class="col-lg-2 col-sm-3  sidebar card position-sticky top-0">
            <div class="d-flex justify-content-center align-items-center py-4">
                <a href="{{ route('dashboard') }}">
                    <img alt="Logo" src="{{ image('logo/logo-2.png') }}" class="h-30px app-sidebar-logo-default" />
                    <img alt="Logo" src="{{ image('logo/logo-2.png') }}" class="h-20px app-sidebar-logo-minimize" />
            </div>
            </a>
            <hr class="mt-0">
            <ul class="menu flex-column" role="tablist">
                <div id="back-btn" class="d-none" role="presentation">
                    <button class="border-0 bg-transparent " data-bs-toggle="tab" href="#backTab" aria-selected="true"
                        role="tab" tabindex="-1"><i class="fa-arrow-left fa-solid"
                            style="color: red !important"></i></button>
                </div>
                <li class="darkbluebg text-white" role="presentation"><a data-bs-toggle="tab" href="#gsrm-libraryTab"
                        aria-selected="true" role="tab" tabindex="-1" id="gsrm-library"
                        class="p-2 d-flex align-items-center text-decoration-none text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-20px" fill="white">
                            <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                        </svg>
                        <span class="ms-2">GSRM Library</span></a></li>
                <li class="BlueBg text-white" role="presentation"><a data-bs-toggle="tab" href="#airline-libraryTab"
                        aria-selected="true" role="tab" tabindex="-1" id="airline-library"
                        class="p-2 d-flex align-items-center text-decoration-none text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="h-20px" fill="white">
                            <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M482.3 192c34.2 0 93.7 29 93.7 64c0 36-59.5 64-93.7 64l-116.6 0L265.2 495.9c-5.7 10-16.3 16.1-27.8 16.1l-56.2 0c-10.6 0-18.3-10.2-15.4-20.4l49-171.6L112 320 68.8 377.6c-3 4-7.8 6.4-12.8 6.4l-42 0c-7.8 0-14-6.3-14-14c0-1.3 .2-2.6 .5-3.9L32 256 .5 145.9c-.4-1.3-.5-2.6-.5-3.9c0-7.8 6.3-14 14-14l42 0c5 0 9.8 2.4 12.8 6.4L112 192l102.9 0-49-171.6C162.9 10.2 170.6 0 181.2 0l56.2 0c11.5 0 22.1 6.2 27.8 16.1L365.7 192l116.6 0z" />
                        </svg>
                        <span>Airline Library</span></a></li>
            </ul>

            {{-- GSRM TAB --}}
            <div class="tab-content">
                <div class="tabe-pane fade" role="tabpanel" id="backTab">

                </div>
                <div class="tab-pane fade" role="tabpanel" id="gsrm-libraryTab">

                    <ul class="menu flex-column">
                        <div class="tree position-relative mt-2 py-3 px-0 fs-8 fw-normal card">
                            <button class="submitButton submitButton-green ms-6 w-95px">Read & Sign</button>
                            <div class="mx-2">
                                <ul class="mb-1">
                                    @foreach ($folders as $folder)
                                        <li class="gsrmBoxes">
                                            <details>
                                                <summary class="step1 p-2 rounded gsrmfolder"
                                                    data-id="{{ $folder->id }}">
                                                    {{ $folder->name }}
                                                </summary>

                                                <!-- Check if the folder has subfolders -->
                                                @if ($folder->subfolders->isNotEmpty())
                                                    <ul>
                                                        @foreach ($folder->subfolders as $subfolder)
                                                            <li>
                                                                <details>
                                                                    <summary class="step2 p-2 rounded gsrmsubfolder"
                                                                        data-id="{{ $subfolder->id }}">
                                                                        {{ $subfolder->name }}
                                                                    </summary>

                                                                    <!-- Check if the subfolder has subsubfolders -->
                                                                    @if ($subfolder->subfolders->isNotEmpty())
                                                                        <ul>
                                                                            @foreach ($subfolder->subfolders as $subsubfolder)
                                                                                <li>
                                                                                    <details>
                                                                                        <summary
                                                                                            class="step3 p-2 rounded gssubsubfolder"
                                                                                            data-id="{{ $subsubfolder->id }}">
                                                                                            {{ $subsubfolder->name }}
                                                                                        </summary>
                                                                                    </details>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </details>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </details>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </ul>


                </div>

                {{-- Airline Library --}}
                <div class="tab-pane fade" role="tabpanel" id="airline-libraryTab">
                    <button class="submitButton submitButton-green ms-6 w-95px">Read & Sign</button>
                    <ul class="menu flex-column">
                        @foreach ($airlines as $airline)
                            <li>
                                <a href="#"
                                    class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox">
                                    <img class="w-90px" src="{{ asset('storage/airline_img/' . $airline->picture) }}">
                                </a>

                                <div id="tree-container-{{ $airline->id }}"
                                    class="tree position-relative mt-2 py-3 px-0 fs-8 fw-normal card d-none">
                                    <button class="submitButton submitButton-green ms-6 w-95px">Read & Sign</button>

                                    <div class="mt-3 mx-2">
                                        <ul class="mb-1">
                                            @foreach ($airline->folders as $folder)
                                                <li>
                                                    <details>
                                                        <summary class="step1 p-2 rounded"
                                                            data-folder-id="{{ $folder->id }}"
                                                            data-airline-id="{{ $airline->id }}">
                                                            {{ $folder->name }}
                                                        </summary>

                                                        @if ($folder->subfolders->isNotEmpty())
                                                            <ul>
                                                                @foreach ($folder->subfolders as $subfolder)
                                                                    <li>
                                                                        <details>
                                                                            <summary class="step2 p-2 rounded"
                                                                                data-folder-id="{{ $subfolder->id }}"
                                                                                data-airline-id="{{ $airline->id }}">
                                                                                {{ $subfolder->name }}
                                                                            </summary>

                                                                            @if ($subfolder->subfolders->isNotEmpty())
                                                                                <ul>
                                                                                    @foreach ($subfolder->subfolders as $subsubfolder)
                                                                                        <li>
                                                                                            <details>
                                                                                                <summary
                                                                                                    class="step3 p-2 rounded">
                                                                                                    {{ $subsubfolder->name }}
                                                                                                </summary>
                                                                                            </details>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @endif
                                                                        </details>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </details>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-10 col-sm-6">
            <div class="row">
                <div class=" d-flex align-items-start">
                    <div aria-label="Breadcrumb" class="steps rounded">
                        <ul class="d-flex mb-0 list-style-none ps-0">
                            <li><a href="#">Admin</a></li>
                            <li><a href="#" class="secondStep">Library</a></li>
                        </ul>
                    </div>
                </div>
                <div class="navigation my-1 ">
                    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                        <li class="nav-item-inner px-0" role="presentation">
                            <button
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                                data-bs-toggle="tab" href="#library" aria-selected="true" role="tab"
                                tabindex="-1">
                                Documents
                            </button>
                        </li>
                        <li class="nav-item-inner px-0" role="presentation">
                            <button
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                                data-bs-toggle="tab" id="service_sla" href="#readAndSign" aria-selected="false"
                                role="tab" tabindex="-1">
                                Read & Sign
                            </button>
                        </li>

                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" role="tabpanel" id="library">
                        <div class="content card p-4 mt-2">
                            <div class="row mt-5">
                                <div class="col-lg-5 col-sm-6">
                                    <div class="card p-3">
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                            <span class="label oceanBg text-white rounded px-2 py-1">Recently
                                                Added</span>
                                        </div>

                                        <div class="row">

                                            {{-- Document --}}
                                            <div class="documents-container mt-2">
                                                <div class="table-responsive">
                                                    <table class="table tableStandard">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Name</th>
                                                                <th>Edition No</th>
                                                                <th>Issue Date</th>
                                                                <th>Viewed at</th>
                                                                <th>Signed at</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>

                                                                <td>${document.name}</td>

                                                                <td>${document.edition_no}</td>

                                                                <td>${document.issue_date}</td>

                                                                <td></td>
                                                           
                                                                <td> ${new Intl.DateTimeFormat('en-GB').format(new Date(document.signed_at))}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>


                                    </div>
                                </div>

                                {{-- PDF View --}}

                                <div class="col-lg-7 col-md-6">
                                    <div class="card">

                                        <object class="pdfViewer" data="" type="application/pdf"
                                            style="width: 100%; height: 550px;">
                                        </object>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" role="tabpanel" id="readAndSign">

                        <div class="content card p-4 mt-2">
                            <div class="row mt-5">
                                <div class="col-lg-5 col-sm-6">
                                    <div class="card p-3">
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                            <span class="label oceanBg text-white rounded px-2 py-1">Recently
                                                Added</span>
                                        </div>

                                        <div class="row">

                                            {{-- Document --}}
                                            <div class="read-sign-documents-container mt-2">

                                            </div>

                                        </div>


                                    </div>
                                </div>

                                {{-- PDF View --}}

                                <div class="col-lg-7 col-md-6">
                                    <div class="card">

                                        <object class="pdfViewer" data="" type="application/pdf"
                                            style="width: 100%; height: 550px;">
                                        </object>


                                    </div>
                                </div>

                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="moreDerails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Document Details
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-100px"><b>Status:</b></label><label
                                class="editBtn px-1 rounded fs-8">Pending</label>
                            <label class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                            <label class="deleteBtn px-2 rounded">Expired</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-100px"><b>Name:</b></label><label>Prohibited items in checked
                                baggage</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-100px"><b>Abbr:</b></label><label>PICB</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-100px"><b>Edition No:</b></label><label>GON 24-008</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-100px"><b>Issue Date:</b></label><label>2024-10-14</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const gsrmLibrary = document.getElementById("gsrm-library");
                const airlineLibrary = document.getElementById("airline-library");
                const backButton = document.getElementById("back-btn");
                const treeContainer = document.getElementById("tree-container");
                const menuItems = document.querySelector(".menu");

                // Event for GSRM Library link
                gsrmLibrary.addEventListener("click", function(e) {
                    e.preventDefault();
                    gsrmLibrary.parentElement.classList.remove("d-none");
                    airlineLibrary.parentElement.classList.add("d-none");
                    backButton.classList.remove("d-none");
                });

                // Event for Airline Library link
                airlineLibrary.addEventListener("click", function(e) {
                    e.preventDefault();
                    gsrmLibrary.parentElement.classList.add("d-none");
                    backButton.classList.remove("d-none");
                });


                // Event for Back button
                backButton.addEventListener("click", function() {
                    gsrmLibrary.parentElement.classList.remove("d-none");
                    airlineLibrary.parentElement.classList.remove("d-none");
                    backButton.classList.add("d-none");
                    treeContainer.classList.add("d-none");
                });
                document.querySelectorAll('.tree summary').forEach(summary => {
                    summary.addEventListener('click', function(e) {
                        // Remove the 'active' class from all summaries
                        document.querySelectorAll('.tree summary').forEach(s => s.classList.remove(
                            'active'));

                        // Add the 'active' class to the clicked summary
                        this.classList.add('active');
                    });
                });
                // Get all airline images
                const airlineImages = document.querySelectorAll('.airlineBox');

                // Add click event listener to each airline image
                airlineImages.forEach(image => {
                    image.addEventListener('click', function(event) {
                        // Get the airline ID
                        const airlineId = image.closest('li').querySelector('.tree').id.replace(
                            'tree-container-', '');

                        // Toggle the visibility of the corresponding folder
                        const folder = document.getElementById('tree-container-' + airlineId);

                        // If the folder is already visible, hide it, otherwise show it
                        folder.classList.toggle('d-none');

                        // Optionally, hide other folders if you want to show only one at a time
                        document.querySelectorAll('.tree').forEach(otherFolder => {
                            if (otherFolder !== folder) {
                                otherFolder.classList.add('d-none');
                            }
                        });
                    });
                });
            });
            $(document).ready(function() {
                // GSRM Document
                $(document).on('click', '.gsrmfolder, .gsrmsubfolder, .gssubsubfolder', function(e) {
                    e.preventDefault();
                    var $details = $(this).closest('details');

                    // Toggle the <details> open/close
                    if ($details.attr('open')) {
                        $details.removeAttr('open');
                    } else {
                        $details.attr('open', 'open');
                    }

                    var folderId = $(this).data('id');

                    $.ajax({
                        url: '/get-gsrm-documents',
                        type: 'GET',
                        data: {
                            folder_id: folderId
                        },
                        success: function(response) {
                            // Clear previous documents
                            $('.documents-container').html('');

                            // Check if the documents are returned
                            if (response.gsrm_document.length > 0) {
                                // Create a row to wrap all the document cards
                                var documentRowHtml = '<div class="row">';

                                // Loop through the documents and append them as individual cards
                                response.gsrm_document.forEach(function(document) {
                                    var documentHtml = '';

                                    if (document.document) {
                                        var fileExtension = document.document.split('.')
                                            .pop().toLowerCase();

                                        // Check if the document is a PDF
                                        documentHtml = `
                                            <div class="table-responsive">
                                            <table class="table tableStandard">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Name</th>
                                                        <th>Edition No</th>
                                                        <th>Issue Date</th>
                                                        <th>Viewed at</th>
                                                        <th>Signed at</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                    </tr>
                                                    <tr>
                                                        <td>${document.name}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>${document.edition_no}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>${document.issue_date}</td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td> ${new Intl.DateTimeFormat('en-GB').format(new Date(document.signed_at))}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                                <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                                                    <div class="card">
                                                        <iframe src="{{ asset('storage/attachment/${document.document}') }}" class="card-img-top" style="height: 175px;" frameborder="0"></iframe>
                                                        <div class="card-body p-2">
                                                            <div class="d-flex align-items-center">
                                                                 <h5 class="card-title fs-8 fw-bold me-2">Status:</h5>
                                                                   <label class="editBtn px-1 rounded fs-8">
                                                                        ${document.doc_view === null ? 'Pending' : ''}
                                                                    </label>
                                                                    <label class="blueBtn px-1 rounded fs-8">
                                                                        ${document.doc_view === 'view' ? 'Viewed' : ''}
                                                                    </label>

                                                                    <label class="greenBtn px-1 rounded fs-8">
                                                                        ${document.doc_view === 'yes' && document.signed_at ? `Signed At:` : ''}
                                                                    </label>
                                                            </div>
                                                            <div class="d-flex">
                                                                <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label class="fs-8"></label>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Issue Date:</h5><label class="fs-9 text-nowrap"></label>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Edition No:</h5>
                                                                <label class="fs-9"></label>
                                                            </div>
                                                            <hr class="my-1">
                                                            <div class="d-flex">
                                                                <button class="viewBtn BlueBg text-white rounded h-30px d-inline-block w-50 text-center me-2 border-0" data-id="${document.id}" data-document="{{ asset('storage/attachment/${document.document}') }}">View</button>
                                                                <button class="downloadBtn step2 text-white rounded h-30px pt-2 d-inline-block border-0" style="width:40%" data-document="{{ asset('storage/attachment/${document.document}') }}">
                                                                    <i class="fa-download fa-solid fs-2"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>`;
                                    }

                                    // Append the document card to the row
                                    documentRowHtml += documentHtml;
                                });

                                // Close the row div
                                documentRowHtml += '</div>';
                                $('.documents-container').html(
                                    documentRowHtml); // Clear the container and append the row
                            } else {
                                // If no documents, show a message
                                $('.documents-container').html(
                                    '<p>No documents found for this folder.</p>');
                            }


                            // Handle Read and Sign Documents
                            if (response.read_sign_documents.length > 0) {
                                var readSignRowHtml = '<div class="row">';
                                response.read_sign_documents.forEach(function(document) {
                                    var documentHtml = '';
                                    if (document.document) {
                                        documentHtml = `
                        <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                            <div class="card">
                                <iframe src="{{ asset('storage/attachment/${document.document}') }}" class="card-img-top" style="height: 175px;" frameborder="0"></iframe>
                                <div class="card-body p-2">
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title fs-8 fw-bold me-2">Status:</h5>
                                          <label class="editBtn px-1 rounded fs-8">
                                            ${document.doc_view === null ? 'Pending' : ''}
                                            </label>
                                            <label class="blueBtn px-1 rounded fs-8">
                                                ${document.doc_view === 'view' ? 'Viewed' : ''}
                                            </label>

                                            <label class="greenBtn px-1 rounded fs-8">
                                                ${document.doc_view === 'yes' && document.signed_at ? `Signed At: ${new Intl.DateTimeFormat('en-GB').format(new Date(document.signed_at))}` : ''}
                                            </label>
                                    </div>
                                    <div class="d-flex">
                                        <h5 class="card-title fs-8 fw-bold me-2">Name:</h5>
                                        <label class="fs-8">${document.name}</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Issue Date:</h5>
                                        <label class="fs-9 text-nowrap">${document.issue_date} </label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Edition No:</h5>
                                        <label class="fs-9">${document.edition_no}</label>
                                    </div>
                                    <hr class="my-1">
                                    <div class="d-flex">
                                        <button class="viewBtn BlueBg text-white rounded h-30px d-inline-block w-50 text-center me-2 border-0" data-id="${document.id}" data-document="{{ asset('storage/attachment/${document.document}') }}">View</button>
                                        <button class="downloadBtn step2 text-white rounded h-30px pt-2 d-inline-block border-0" style="width:40%" data-document="{{ asset('storage/attachment/${document.document}') }}">
                                            <i class="fa-download fa-solid fs-2"></i>
                                        </button>
                                    </div>


                                        ${document.signed_at ==  null   ? `
                                                                                                            <div class="text-danger text-wrap mt-3 fs-8">
                                                                                                                Please view or download the document and then sign it.
                                                                                                            </div>
                                                                                                            <div class="my-2 d-flex fs-8">
                                                                                                                <input class="form-check-input h-15px w-55px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                                                                                <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                                                                            </div>
                                                                                                            <div class="btn-group btn-group-sx p-0 float-end mt-n me-2" role="group" aria-label="Basic example">
                                                                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn" data-id="${document.id}">Confirm</button>
                                                                                                            </div>
                                                                                                        ` : ''}
                                </div>
                            </div>
                        </div>`;
                                    }
                                    readSignRowHtml += documentHtml;
                                });
                                readSignRowHtml += '</div>';
                                $('.read-sign-documents-container').html(
                                    readSignRowHtml); // Show read and sign documents
                            } else {
                                $('.read-sign-documents-container').html(
                                    '<p>No read and sign documents found for this folder.</p>');
                            }

                        },
                        error: function(error) {
                            console.log('Error fetching documents:', error);
                            $('#document-list').append(
                                '<li>There was an error loading the documents.</li>');
                        }
                    });
                });


                // Airline Document
                $('summary[data-folder-id]').on('click', function() {
                    var folderId = $(this).data('folder-id');
                    var airlineId = $(this).data('airline-id');

                    // Send AJAX request to fetch the documents for this folder
                    $.ajax({
                        url: '/get-document-library', // Route to fetch documents
                        method: 'GET',
                        data: {
                            folder_id: folderId,
                            airline_id: airlineId
                        },
                        success: function(response) {
                            // Clear previous documents
                            $('.documents-container').html('');

                            // Loop through the response to display documents
                            if (response.documents.length > 0) {
                                // Create a row to wrap all the document cards
                                var documentRowHtml = '<div class="row">';

                                // Loop through the documents and append them as individual cards
                                response.documents.forEach(function(document) {
                                    var documentHtml = '';

                                    if (document.document) {
                                        var fileExtension = document.document.split('.')
                                            .pop().toLowerCase();


                                        // Show PDF in an iframe if document is a PDF
                                        documentHtml = `
                                         <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                                            <div class="card">
                                                <iframe src="{{ asset('storage/attachment/${document.document}') }}" class="card-img-top" style="height: 175px;" frameborder="0"></iframe>
                                                 <div class="card-body p-2">
                                                                    <div class="d-flex align-items-center">
                                                                         <h5 class="card-title fs-8 fw-bold me-2">Status:</h5>
                                                                          <label class="editBtn px-1 rounded fs-8">
                                                                            ${document.doc_view === null ? 'Pending' : ''}
                                                                            </label>
                                                                            <label class="blueBtn px-1 rounded fs-8">
                                                                                ${document.doc_view === 'view' ? 'Viewed' : ''}
                                                                            </label>

                                                                            <label class="greenBtn px-1 rounded fs-8">
                                                                                ${document.doc_view === 'yes' && document.signed_at ? `Signed At: ${new Intl.DateTimeFormat('en-GB').format(new Date(document.signed_at))}` : ''}
                                                                            </label>
                                                                    </div>
                                                                    <div class="d-flex">
                                                                        <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                            class="fs-8">${document.name}</label>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Issue Date:</h5><label
                                                                            class="fs-9 text-nowrap">${document.issue_date} </label>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <h5 class="card-title fs-9 fw-bold mx-1 text-nowrap">Edition
                                                                            No:</h5>
                                                                        <label class="fs-9">${document.edition_no}</label>
                                                                    </div>
                                                                    <hr class="my-1">
                                                                    <div class="d-flex">
                                                                        <button class="viewBtn BlueBg text-white rounded h-30px d-inline-block w-50 text-center me-2 border-0" data-document="{{ asset('storage/attachment/${document.document}') }}">View</button>

                                                                        <button class="downloadBtn   step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                            style="width:40%" data-document="{{ asset('storage/attachment/${document.document}') }}"  ><i class="fa-download fa-solid fs-2">
                                                                            </i></button>
                                                                    </div>
                                                                </div>
                                                      </div>
                                            </div>`;

                                    }

                                    // Append the document card to the row
                                    documentRowHtml += documentHtml;
                                });

                                // Close the row div
                                documentRowHtml += '</div>';

                                // Add the row of documents to the container
                                $('.documents-container').html(
                                    documentRowHtml); // Clear the container and append the row
                            } else {
                                // If no documents, show a message
                                $('.documents-container').html(
                                    '<p>No documents found for this folder.</p>');
                            }

                            // Handle Read and Sign Documents
                            if (response.read_sign_airline_documents.length > 0) {
                                var readSignRowHtml = '<div class="row">';
                                response.read_sign_airline_documents.forEach(function(document) {
                                    var documentHtml = '';
                                    if (document.document) {
                                        documentHtml = `
                            <div class="col-lg-4 col-md-6 col-sm-12 mt-3">
                                <div class="card">
                                    <iframe src="{{ asset('storage/attachment/${document.document}') }}" class="card-img-top" style="height: 175px;" frameborder="0"></iframe>
                                    <div class="card-body p-2">
                                        <div class="d-flex align-items-center">
                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5>
                                            <label class="editBtn px-1 rounded fs-8">
                                            ${document.doc_view === null ? 'Pending' : ''}
                                            </label>
                                            <label class="blueBtn px-1 rounded fs-8">
                                                ${document.doc_view === 'view' ? 'Viewed' : ''}
                                            </label>

                                            <label class="greenBtn px-1 rounded fs-8">
                                                ${document.doc_view === 'yes' && document.signed_at ? `Signed At: ${new Intl.DateTimeFormat('en-GB').format(new Date(document.signed_at))}` : ''}
                                            </label>
                                        </div>
                                        <div class="d-flex">
                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5>
                                            <label class="fs-8">${document.name}</label>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Issue Date:</h5>
                                            <label class="fs-9 text-nowrap">${document.issue_date}</label>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h5 class="card-title fs-9 fw-bold me-1 text-nowrap">Edition No:</h5>
                                            <label class="fs-9">${document.edition_no}</label>
                                        </div>
                                        <hr class="my-1">
                                        <div class="d-flex">
                                            <button class="viewBtn BlueBg text-white rounded h-30px d-inline-block w-50 text-center me-2 border-0" data-document="{{ asset('storage/attachment/${document.document}') }}">View</button>
                                            <button class="downloadBtn step2 text-white rounded h-30px pt-2 d-inline-block border-0" style="width:40%" data-document="{{ asset('storage/attachment/${document.document}') }}">
                                                <i class="fa-download fa-solid fs-2"></i>
                                            </button>
                                        </div>

                                        <!-- Show Read and Sign section if doc_view is null -->
                                        ${document.signed_at === null ? `
                                                                                                            <div class="text-danger mt-3 fs-8">
                                                                                                                Please view or download the document and then sign it.
                                                                                                            </div>
                                                                                                            <div class="my-2 d-flex fs-8">
                                                                                                                <input class="form-check-input h-15px w-55px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                                                                                <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                                                                            </div>
                                                                                                            <div class="btn-group btn-group-sx p-0 float-end mt-n me-2" role="group" aria-label="Basic example">
                                                                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn" data-id="${document.id}">Confirm</button>
                                                                                                            </div>
                                                                                                            ` : ''}
                                        </div>
                                    </div>
                                </div>`;
                                    }
                                    readSignRowHtml += documentHtml;
                                });
                                readSignRowHtml += '</div>';
                                $('.read-sign-documents-container').html(
                                    readSignRowHtml); // Show read and sign documents
                            } else {
                                $('.read-sign-documents-container').html(
                                    '<p>No read and sign documents found for this folder.</p>');
                            }





                        },
                        error: function(error) {
                            console.log("Error loading documents", error);
                        }
                    });
                });


                // Download Document
                $(document).on('click', '.downloadBtn', function() {
                    var fileUrl = $(this).data('document');
                    var link = document.createElement('a');
                    link.href = fileUrl;
                    link.download = '';
                    link.click();
                });

                // View Button Click Event
                $(document).on('click', '.viewBtn', function() {
                    var id = $(this).data('id');

                    var documentUrl = $(this).data('document');

                    if (id) {
                        $.ajax({
                            url: '/update-last-viewed-of-document',
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                id: id
                            },
                            success: function(response) {
                                $('.pdfViewer').attr('data', documentUrl);
                            },
                            error: function(error) {
                                console.error('Error updating document view status:', error);
                            }
                        });
                    } else {
                        $('.pdfViewer').attr('data', documentUrl);
                    }
                    // Update the modal's object tag to load the PDF

                    // $('#pdfModal').modal('show');
                });

                // Click Confirm Button
                $(document).on('click', '.confirm-btn', function() {
                    var documentId = $(this).data('id');
                    var checkbox = $('#read-sign-checkbox-' + documentId);

                    if (checkbox.prop('checked')) {
                        // Send AJAX request to update the database
                        $.ajax({
                            url: '/update-last-viewed-read-sign',
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                read_id: documentId
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    location.reload();
                                }

                            },
                            error: function(error) {
                                // Handle error
                                console.error('Error updating document view status:', error);
                            }
                        });
                    } else {
                        // Alert if the checkbox is not checked
                        alert(
                            'Please check the checkbox to confirm that you have read and signed the document.'
                        );
                    }
                });



            });
        </script>
    @endpush
</x-fullscreen-layout>
