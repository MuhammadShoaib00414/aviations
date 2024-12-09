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
            transition: background-color 0.3s;
        }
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
            left: 21px;
            width: 1px;
            height: 60px;
            z-index: 9;
            content: '';
            background-color: #666;
        }

        #gsrm-libraryTab.active ul .tree.position-relative.mt-2.py-3.px-0.fs-8.fw-normal.card.d-none {
            display: block !important;
        }

        #airline-libraryTab .menu {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            overflow-y: auto; /* Makes the menu scrollable */
            max-height: 400px; /* Adjust based on your screen size */
        }

        .airlineBox {
            margin-bottom: 10px; /* Space between each airline */
        }

        .d-none {
            display: none !important;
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
                <li class="darkbluebg text-white rounded" role="presentation"><a data-bs-toggle="tab" href="#gsrm-libraryTab"
                        aria-selected="true" role="tab" tabindex="-1" id="gsrm-library"
                        class="p-2 d-flex align-items-center text-decoration-none text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-20px" fill="white">
                            <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                        </svg>
                        <span class="ms-2">GSRM Library</span></a></li>
                <li class="BlueBg text-white rounded mt-2" role="presentation"><a data-bs-toggle="tab" href="#airline-libraryTab"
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
                        <div class="tree position-relative mt-2 py-3 px-0 fs-8 fw-normal">
                            <button class="submitButton submitButton-green ms-6 w-95px" id="gsrm-read-sign-data">Read & Sign</button>
                            <div class="mx-2">
                                <ul class="mb-1">
                                    @foreach ($folders as $folder)
                                        @if($folder->parent_id === null)
                                        <li class="gsrmBoxes">
                                            <details>
                                                <summary class="step1 p-2 rounded gsrmfolder fw-bold"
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
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </ul>


                </div>

                {{-- Airline Library --}}
                <div class="tab-pane fade" role="tabpanel" id="airline-libraryTab">
                    <button class="submitButton submitButton-green ms-6 w-95px"  id="airline-read-sign-data">Read & Sign</button>
                    <ul class="menu flex-column">
                        @foreach ($airlines as $airline)
                            <li>
                                <a class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox" data-airline-id="{{ $airline->id }}">
                                    <img class="w-90px" src="{{ asset('storage/airline_img/' . $airline->picture) }}" alt="{{ $airline->name }}">
                                </a>

                                <div id="tree-container-{{ $airline->id }}"
                                    class="tree position-relative mt-2 py-3 px-0 fs-8 fw-normal card d-none">


                                    <div class="mt-3 mx-2">
                                        <ul class="mb-1">
                                            @foreach ($airline->folders as $folder)
                                                @if($folder->parent_id === null)
                                                      <li>
                                                    <details>
                                                        <summary class="step1 p-2 rounded fw-bold"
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
                                                @endif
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
                                data-bs-toggle="tab" id="read-sign-tab" href="#readAndSign" aria-selected="false"
                                role="tab" tabindex="-1">
                                Read & Sign
                            </button>
                        </li>

                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">

                    <div class="tab-pane fade show active" role="tabpanel" id="library" aria-labelledby="library-tab">
                        <div class="content card p-4 mt-2">
                            <div class="row mt-5">
                                <div class="col-lg-5 col-sm-6">
                                    <div class="card p-3">
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                        </div>

                                        <div class="row">

                                            {{-- Document --}}
                                            <div class="documents-container mt-2">
                                                <div class="table-responsive">
                                                    <table class="table tableStandard" id="documentsTable">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Name</th>
                                                                <th class="text-nowrap px-2">Edition No</th>
                                                                <th>Document</th>
                                                                <th>Issue Date</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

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

                <div class="tab-pane fade" role="tabpanel" id="readAndSign" aria-labelledby="read-sign-tab">

                        <div class="content card p-4 mt-2">
                            <div class="row mt-5">
                                <div class="col-lg-5 col-sm-6">
                                    <div class="card p-3">
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                        </div>

                                        <div class="row">

                                            {{-- Document --}}
                                            <div class="read-sign-documents-container mt-2">
                                                <div class="table-responsive">
                                                    <table class="table tableStandard" id="readSignTable">
                                                        <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Name</th>
                                                            <th>document</th>
                                                            <th>Issue Date</th>
                                                            <th>Viewed at</th>
                                                            <th>Signed at</th>
                                                            <th> </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>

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


                    $('.airlineBox').each(function () {
                        $(this).find('img').removeClass('d-none');  // Show all logos
                        $('.tree').addClass('d-none');  // Hide all folders
                    });

                        // Show all tree containers (folders)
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


                // When an airline logo is clicked
                // $('.airlineBox').on('click', function(e) {
                //
                //
                //     var airlineId = $(this).data('airline-id'); // Get the clicked airline's ID
                //
                //     // Hide all other airline logos and folder trees
                //     $('.airlineBox').each(function() {
                //         var otherAirlineId = $(this).data('airline-id');
                //
                //         if (otherAirlineId !== airlineId) {
                //             // Hide the other airline logos
                //             $(this).find('img').addClass('d-none');
                //             // Hide the folder trees of the other airlines
                //             $('#tree-container-' + otherAirlineId).addClass('d-none');
                //         }
                //     });
                //
                //     // Show the clicked airline's folder tree
                //     $('#tree-container-' + airlineId).removeClass('d-none');
                //     // Show the clicked airline logo (in case it was hidden)
                //     $(this).find('img').removeClass('d-none');
                //
                //
                // });

                // When an airline logo is clicked
                $('.airlineBox').on('click', function() {
                    var airlineId = $(this).data('airline-id'); // Get the clicked airline's ID
                    var airlineMenu = $('#airline-libraryTab .menu'); // Airline menu container
                    var airlineReadSign = $('#airline-read-sign-data'); // Read & Sign button

                    // Hide all other airline logos and folder trees
                    $('.airlineBox').each(function() {
                        var otherAirlineId = $(this).data('airline-id');
                        if (otherAirlineId !== airlineId) {
                            $(this).find('img').addClass('d-none'); // Hide the logo
                            $('#tree-container-' + otherAirlineId).addClass('d-none'); // Hide folder tree
                        }
                    });

                    // Show the clicked airline's folder tree and logo
                    $('#tree-container-' + airlineId).removeClass('d-none');
                    $(this).find('img').removeClass('d-none');

                    // Scroll the airline logo to just below the "Read & Sign" button
                    var offsetTop = $(this).offset().top - airlineMenu.offset().top + airlineMenu.scrollTop() - 40; // Adjust -40px for fine-tuning
                    airlineMenu.animate({
                        scrollTop: offsetTop
                    }, 300); // Smooth scroll
                });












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
                                // Clear the table body before appending new rows
                                $('#documentsTable tbody').empty();
                                $('#readSignTable tbody').empty();

                                // Check if documents are available
                                if (response.gsrm_document && response.gsrm_document.length > 0) {
                                    var tableContent = '';

                                    // Loop through documents and create table rows
                                    response.gsrm_document.forEach(function(document, index) {

                                        var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;
                                     tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${document.name}</td>
                                                <td>${document.edition_no || '-'} </td>
                                                <td>${viewButton}</td>
                                                <td>${document.issue_date}</td>
                                                <td>${document.status}</td>
                                            </tr>
                                            `;
                                    });

                                    // Append the rows to the table body
                                    $('#documentsTable tbody').append(tableContent);
                                } else {
                                    // Handle the case when no documents are found
                                    $('#documentsTable tbody').append('<tr><td colspan="6">No documents found for this folder.</td></tr>');
                                }


                                if (response.read_sign_documents && response.read_sign_documents.length > 0) {
                                    var tableContent = '';

                                    // Loop through documents and create table rows
                                    response.read_sign_documents.forEach(function(document, index) {
                                        var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;

                                        tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${document.name}</td>
                                                <td>${viewButton}</td>
                                                <td>${document.issue_date}</td>
                                                <td>${document.viewed_at || '-'}</td>
                                                <td>${document.signed_at || '-'}</td>
                                                 <td>
                                                    ${document.signed_at === null ? `
                                                    <div class="my-2 d-flex fs-8">
                                                        <input class="form-check-input h-15px w-15px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                        <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                        </div>
                                                        <div class="text-danger ms-7 mt-n2 fs-8">
                                                            Please view or download the document and then sign it.
                                                        </div>
                                                        <div class="btn-group btn-group-sx p-0 float-end" role="group" aria-label="Basic example">
                                                            <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3" data-id="${document.id}">Confirm</button>
                                                        </div>
                                                    ` : ' ✔️ You have read and signed this document'}
                                                </td>
                                            </tr>
                                            `;
                                    });

                                    // Append the rows to the table body
                                    $('#readSignTable tbody').append(tableContent);
                                } else {
                                    // Handle the case when no documents are found
                                    $('#readSignTable tbody').append('<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>');
                                }
                            },
                            error: function(error) {
                                console.log("Error:", error);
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

                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();

                            if (response.documents && response.documents.length > 0) {
                                var tableContent = '';

                                response.documents.forEach(function(document, index) {
                                    var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;
                                    tableContent += `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${document.name}</td>
                                            <td>${document.edition_no || '-'} </td>
                                            <td>${viewButton}</td>
                                            <td>${document.issue_date}</td>
                                             <td>${document.status}</td>
                                        </tr>
                                        `;
                                });

                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                $('#documentsTable tbody').append('<tr><td colspan="6">No documents found for this folder.</td></tr>');
                            }

                            if (response.read_sign_airline_documents && response.read_sign_airline_documents.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_airline_documents.forEach(function(document, index) {
                                    var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;

                                    tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${document.name}</td>
                                                <td>${viewButton}</td>
                                                <td>${document.issue_date}</td>
                                                <td>${document.viewed_at || '-'}</td>
                                                <td>${document.signed_at || '-'}</td>
                                                 <td>
                                                    ${document.signed_at === null ? `
                                                    <div class="my-2 d-flex fs-8">
                                                        <input class="form-check-input h-15px w-15px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                        <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                        </div>
                                                        <div class="text-danger ms-7 mt-n2 fs-8">
                                                            Please view or download the document and then sign it.
                                                        </div>
                                                        <div class="btn-group btn-group-sx p-0 float-end" role="group" aria-label="Basic example">
                                                            <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3" data-id="${document.id}">Confirm</button>
                                                        </div>
                                                    ` : '✔️ You have read and signed this document'}
                                                </td>
                                            </tr>
                                            `;
                                });

                                // Append the rows to the table body
                                $('#readSignTable tbody').append(tableContent);
                            } else {
                                // Handle the case when no documents are found
                                $('#readSignTable tbody').append('<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>');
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




            // Get All GSRM Read Sign Documents
            document.getElementById('gsrm-read-sign-data').addEventListener('click', function() {
                // Switch to Read & Sign tab
                var readSignTab = new bootstrap.Tab(document.getElementById('read-sign-tab'));
                readSignTab.show();

                $.ajax({
                    url: 'get-all-gsrm-read-sign',
                    type: 'GET',
                    success: function(response) {

                        $('#readSignTable tbody').empty();

                        if (response.read_sign && response.read_sign.length > 0) {
                            var tableContent = '';

                            // Loop through documents and create table rows
                            response.read_sign.forEach(function(document, index) {
                                var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;

                                tableContent += `
                                                <tr>
                                                    <td>${index + 1}</td>
                                                    <td>${document.name}</td>
                                                    <td>${viewButton}</td>
                                                    <td>${document.issue_date}</td>
                                                    <td>${document.viewed_at || '-'}</td>
                                                    <td>${document.signed_at || '-'}</td>
                                                     <td>
                                                        ${document.signed_at === null ? `
                                                        <div class="my-2 d-flex fs-8">
                                                            <input class="form-check-input h-15px w-15px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                            <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                            </div>
                                                            <div class="text-danger ms-7 mt-n2 fs-8">
                                                                Please view or download the document and then sign it.
                                                            </div>
                                                            <div class="btn-group btn-group-sx p-0 float-end" role="group" aria-label="Basic example">
                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3" data-id="${document.id}">Confirm</button>
                                                            </div>
                                                        ` : ''}
                                                    </td>
                                                </tr>
                                                `;
                            });

                            // Append the rows to the table body
                            $('#readSignTable tbody').append(tableContent);
                        } else {
                            // Handle the case when no documents are found
                            $('#readSignTable tbody').append('<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>');
                        }

                    },
                    error: function(error) {
                        console.log("Error:", error);
                    }
                });

            });




            // Airline All Read Sign Documents

            document.getElementById('airline-read-sign-data').addEventListener('click', function() {
                // Switch to Read & Sign tab
                var readSignTab = new bootstrap.Tab(document.getElementById('read-sign-tab'));
                readSignTab.show();

                $.ajax({
                    url: 'get-all-airline-read-sign',
                    type: 'GET',
                    success: function(response) {

                        $('#readSignTable tbody').empty();

                        if (response.read_sign && response.read_sign.length > 0) {
                            var tableContent = '';

                            // Loop through documents and create table rows
                            response.read_sign.forEach(function(document, index) {
                                var viewButton = `<button class="rounded editBtn viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;

                                tableContent += `
                                                <tr>
                                                    <td>${index + 1}</td>
                                                    <td>${document.name}</td>
                                                    <td>${viewButton}</td>
                                                    <td>${document.issue_date}</td>
                                                    <td>${document.viewed_at || '-'}</td>
                                                    <td>${document.signed_at || '-'}</td>
                                                     <td>
                                                        ${document.signed_at === null ? `
                                                        <div class="my-2 d-flex fs-8">
                                                            <input class="form-check-input h-15px w-15px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}">
                                                            <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span>
                                                            </div>
                                                            <div class="text-danger ms-7 mt-n2 fs-8">
                                                                Please view or download the document and then sign it.
                                                            </div>
                                                            <div class="btn-group btn-group-sx p-0 float-end" role="group" aria-label="Basic example">
                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3" data-id="${document.id}">Confirm</button>
                                                            </div>
                                                        ` : ''}
                                                    </td>
                                                </tr>
                                                `;
                            });

                            // Append the rows to the table body
                            $('#readSignTable tbody').append(tableContent);
                        } else {
                            // Handle the case when no documents are found
                            $('#readSignTable tbody').append('<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>');
                        }



                    },
                    error: function(error) {
                        console.log("Error:", error);
                    }
                });

            });



        </script>
    @endpush
</x-fullscreen-layout>
