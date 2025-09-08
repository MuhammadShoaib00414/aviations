<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Airline Library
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
            transition: background-color 0.3s;
        }

        @media (min-width:1200px) {
            .col-lg-2 {
                width: 14% !important
            }

            .col-lg-10 {
                width: 86% !important
            }
        }

        .tree span {
            font-size: 13px;
            font-style: italic;
            letter-spacing: 0.4px;
            color: #666363;
        }

        .tree ul {
            list-style: none;
        }

        .tree ul li {
            position: relative;
            padding-top: 5px;
            padding-bottom: 5px;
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
            left: -8px;
            width: 7px;
            height: 1px;
            margin: auto;
            content: '';
            background-color: #666;
        }

        .innerAirlineBox:before {
            width: 0px !important;
        }

        .innerAirlineBox:after {
            width: 0px !important;
        }

        .border-box {
            height: 40px;
            border: 1px solid #0057d6 !important;
            margin-top: 5px
        }

        .tree ul li:after {
            position: absolute;
            top: 0;
            bottom: 0;
            left: -8px;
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
            height: 500px;
            border: none;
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

        .bg-yellow {
            background: #ffe000
        }

        .ui-sortable-placeholder {
            border: 2px dashed #0d6efd;
            /* Bootstrap primary */
            background: #f8f9fa;
            border-radius: 6px;
            height: 40px;
            margin-bottom: 8px;
            visibility: visible !important;
        }
    </style>
    <div class="row p-2">
        <div class="col-lg-2 col-sm-3  sidebar card position-sticky top-0">
            <div class="d-flex justify-content-center align-items-center py-4">
                @php
                    $logo = \App\Models\ClientConfiguration::first();
                @endphp
                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px  app-sidebar-logo-default">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-70px app-sidebar-logo-minimize">
                </a>
            </div>
            <hr class="my-2">
            <ul class="menu flex-column" role="tablist">
                <li class="BlueBg text-white rounded h-50px fw-bold fs-4 text-center text-nowrap" role="presentation"><a
                        data-bs-toggle="tab" href="#airline-libraryTab" aria-selected="true" role="tab"
                        tabindex="-1" id="airline-library"
                        class="px-4 pt-4 pb-2 d-flex align-items-center text-decoration-none text-white text-center allAirlinedoc">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="h-20px" fill="white">
                            <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M482.3 192c34.2 0 93.7 29 93.7 64c0 36-59.5 64-93.7 64l-116.6 0L265.2 495.9c-5.7 10-16.3 16.1-27.8 16.1l-56.2 0c-10.6 0-18.3-10.2-15.4-20.4l49-171.6L112 320 68.8 377.6c-3 4-7.8 6.4-12.8 6.4l-42 0c-7.8 0-14-6.3-14-14c0-1.3 .2-2.6 .5-3.9L32 256 .5 145.9c-.4-1.3-.5-2.6-.5-3.9c0-7.8 6.3-14 14-14l42 0c5 0 9.8 2.4 12.8 6.4L112 192l102.9 0-49-171.6C162.9 10.2 170.6 0 181.2 0l56.2 0c11.5 0 22.1 6.2 27.8 16.1L365.7 192l116.6 0z" />
                        </svg>
                        <span class="text-center w-100">Airline Library</span></a>
                </li>
            </ul>

            {{-- GSRM TAB --}}
            <div class="tab-content">
                {{-- Airline Library --}}
                <div class="tab-pane fade active show" role="tabpanel" id="airline-libraryTab">
                    {{--                    <button class="submitButton submitButton-green ms-0 w-100 h-35px MainReadAndSign" --}}
                    {{--                        id="airline-read-sign-data" >Read & Sign --}}
                    {{--                    </button> --}}
                    {{--                    <button --}}
                    {{--                    class="security rounded bg-yellow py-1 mt-1 fs-6 fw-bold border-4 w-100 MainSafety" id="safetyBtn">Safety</button> --}}
                    <ul class="menu flex-column ps-0">
                        @foreach ($airlines as $airline)
                            <li class="mainLi">
                                <a class="px-2 d-flex align-items-center justify-content-center text-dark text-decoration-none airlineBox cursor-pointer border-box"
                                    data-airline-id="{{ $airline->id }}">
                                    <img class="mw-85px mh-30px"
                                        src="{{ asset('storage/airline_img/' . $airline->picture) }}"
                                        data-bs-custom-class="custom-tooltip" data-bs-title="{{ $airline->name }}"
                                        alt="{{ $airline->name }}" data-bs-placement="right">
                                </a>
                                <div id="tree-container-{{ $airline->id }}"
                                    class="tree airlineTree position-relative my-2 py-1 px-2 fs-8 fw-normal card d-none">

                                    {{--                                    <button class="submitButton submitButton-green ms-0 w-100 h-35px" --}}
                                    {{--                                        id="single-airline-read-sign" data-airline-id="{{ $airline->id }}">Read & Sign --}}
                                    {{--                                    </button> --}}

                                    {{--                                    <button class="security rounded bg-yellow py-1 my-3 fs-6 fw-bold border-4" --}}
                                    {{--                                            id="securityBtn"  data-airline-id="{{ $airline->id }}">Safety</button> --}}
                                    <div class="mt-3 mx-2">
                                        <ul class="mb-1  ps-0 parent-sortable">
                                            @foreach ($airline->folders as $folder)
                                                @if ($folder->parent_id === null)
                                                    <li class="innerAirlineBox">
                                                        @if ($folder->type !== 'airline')
                                                            <details>
                                                                <summary
                                                                    class="step1 p-2 rounded fw-bold min-h-35px d-flex align-items-center"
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
                                                        @endif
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
                            <li><a href="{{ url('/open-library') }}" aria-current="page">Library</a></li>
                            <li><a class="w-200px"> Airline Library</a></li>
                        </ul>
                    </div>
                </div>

                <div class="row">
                    <div class="col-10">
                        <div class="navigation my-1 ">
                            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                                <li class="nav-item-inner px-0" role="presentation">
                                    <button
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                                        data-bs-toggle="tab" id="document-tab" href="#library" aria-selected="true"
                                        role="tab" tabindex="-1">
                                        Documents
                                    </button>
                                </li>
                                <li class="nav-item-inner px-0" role="presentation">
                                    <button
                                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                                        data-bs-toggle="tab" id="read-sign-tab" href="#readAndSign"
                                        aria-selected="false" role="tab" tabindex="-1">
                                        Read & Sign
                                    </button>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="col-2 pe-0">
                        <a href="#" target="_blank"
                            class="settings-button btn BlueBg text-white rounded setting py-1 px-3 mt-1 w-125px float-end"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6 h-25px w-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg> Settings</a>
                    </div>
                </div>
                <div class="tab-content" id="myTabContent">
                    <div class="row">
                        <div class="col searchCol">
                            <div class="d-flex align-items-center position-relative m-1">
                                <i>
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" id="search" data-kt-docs-table-filter="search"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search ">
                            </div>

                        </div>
                        {{-- <div class="col">
                            <div class="d-flex justify-content-end">
                                <img class="w-90px" src="{{ asset('storage/airline_img/VY.png') }}">
                            </div>
                        </div> --}}

                    </div>

                    <div class="tab-pane fade show active" role="tabpanel" id="library"
                        aria-labelledby="library-tab">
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
                                                                <th class="text-nowrap px-2 align-middle">No</th>
                                                                <th class="text-nowrap px-2 align-middle">Name</th>
                                                                <th class="text-nowrap px-2 align-middle">Edition No
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Document</th>
                                                                <th class="text-nowrap px-2 align-middle">Issue Date
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Status</th>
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

                                <div class="col-lg-7 col-md-6 pdfViewContainer">
                                    <div class="card">
                                        <p class="no-document-msg"
                                            style="text-align: center; display: none; color: red; font-size: 18px;">
                                            No document available
                                        </p>

                                        <object class="pdfViewer pdfViewContainerObject" data=""
                                            type="application/pdf" style="width: 100%; height: 550px;">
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
                                                                <th class="text-nowrap px-2 align-middle">No</th>
                                                                <th class="text-nowrap px-2 align-middle">Name</th>
                                                                <th class="text-nowrap px-2 align-middle">Document</th>
                                                                <th class="text-nowrap px-2 align-middle">Issue Date
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Viewed at
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Signed at
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Status</th>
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

                                <div class="col-lg-7 col-md-6 pdfViewContainer">
                                    <div class="card">
                                        <p class="read-no-document-msg"
                                            style="text-align: center; display: none; color: red; font-size: 18px;">
                                            No document available
                                        </p>

                                        <object class="pdfViewContainerObject pdfViewer" data=""
                                            type="application/pdf" style="width: 100%; height: 550px;">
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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
            $(function() {
                $(".parent-sortable").sortable({
                    items: "> .innerAirlineBox", // only top-level parent li
                    placeholder: "ui-sortable-placeholder",
                    tolerance: "pointer",
                    update: function(event, ui) {
                        let order = [];
                        $(".parent-sortable .innerAirlineBox").each(function(index) {
                            order.push($(this).data("folder-id"));
                        });
                        console.log("New order:", order);
                        // TODO: send `order` to backend via AJAX if needed
                    }
                });
            });
            document.addEventListener("DOMContentLoaded", function() {
                const tooltipTriggerList = document.querySelectorAll('[data-bs-title]');
                tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                    new bootstrap.Tooltip(tooltipTriggerEl);
                });
                const airlineLibrary = document.getElementById("airline-library");
                const treeContainer = document.getElementById("tree-container");
                const menuItems = document.querySelector(".menu");
                const airlineImages = document.querySelectorAll('.airlineBox');
                var MainRead = $('.MainReadAndSign');
                var mainSafety = $('.MainSafety');
                var airlineId = $(this).data('airline-id'); // Get the clicked airline's ID



                // Event for Airline Library link
                airlineLibrary.addEventListener("click", function(e) {
                    e.preventDefault();
                    MainRead.removeClass('d-none');
                    mainSafety.removeClass('d-none');
                    // Hide all other airline logos and folder trees
                    $('.airlineBox').each(function() {
                        var otherAirlineId = $(this).data('airline-id');
                        if (otherAirlineId !== airlineId) {
                            $(this).find('img').removeClass('d-none');
                            $(this).addClass('border-box');
                        }
                    });

                    // Show the clicked airline's folder tree and logo
                    $('.airlineTree').addClass('d-none');
                    $(this).find('img').addClass('d-none');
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

                // Add click event listener to each airline image
                airlineImages.forEach(image => {
                    image.addEventListener('click', function(event) {
                        // Get the airline ID
                        const airlineId = image.closest('li').querySelector('.tree').id.replace(
                            'tree-container-', '');

                        // Toggle the visibility of the corresponding folder
                        const folder = document.getElementById('tree-container-' + airlineId);

                        // If the folder is already visible, hide it, otherwise show it
                        folder.classList.add('d-none');
                    });
                });

            });
            $(document).ready(function() {

                $(document).on('click', '#read-sign-tab', function() {
                    $('.pdfViewContainer').hide();
                    $('.pdfViewContainerObject').attr('data', '');
                });

                // Initially hide the "Settings" button
                $('.settings-button').hide();

                // When an airline logo is clicked
                $('.airlineBox').on('click', function() {
                    const menuItems = document.querySelector(".menu");

                    var airlineId = $(this).data('airline-id'); // Get the clicked airline's ID
                    var airlineMenu = $('#airline-libraryTab .menu'); // Airline menu container
                    var airlineReadSign = $('#airline-read-sign-data'); // Read & Sign button
                    var MainRead = $('.MainReadAndSign');
                    var mainSafety = $('.MainSafety');

                    const settingsButton = $('.settings-button'); // Settings button
                    settingsButton.show();
                    settingsButton.attr('href', `/airline-library-index/${airlineId}`);
                    // Document Tab
                    const libraryDocumentTab = new bootstrap.Tab(document.getElementById('document-tab'));
                    MainRead.addClass('d-none');
                    mainSafety.addClass('d-none');
                    // Hide all other airline logos and folder trees
                    $('.airlineBox').each(function() {
                        var otherAirlineId = $(this).data('airline-id');
                        libraryDocumentTab.show(); // Show the document tab
                        $('#documentsTable tbody').empty();
                        $('#readSignTable tbody').empty();

                        // Show Setting Button



                        if (otherAirlineId !== airlineId) {
                            $(this).find('img').addClass('d-none'); // Hide the logo
                            $('#tree-container-' + otherAirlineId).addClass(
                                'd-none'); // Hide folder tree
                            $('.mainLi').addClass('d-none'); // Hide folder tree
                            $(this).removeClass('border-box');

                        }
                    });

                    // Show the clicked airline's folder tree and logo
                    $('#tree-container-' + airlineId).removeClass('d-none');
                    $('.mainLi').removeClass('d-none');
                    $(this).find('img').removeClass('d-none');
                    $('.airlineTree' + airlineId).removeClass('d-none');

                    // Scroll the airline logo to just below the "Read & Sign" button
                    var offsetTop = $(this).offset().top - airlineMenu.offset().top + airlineMenu.scrollTop() -
                        40; // Adjust -40px for fine-tuning
                    airlineMenu.animate({
                        scrollTop: offsetTop
                    }, 300); // Smooth scroll
                });



                // Airline Document
                $('summary[data-folder-id]').on('click', function() {
                    var folderId = $(this).data('folder-id');
                    var airlineId = $(this).data('airline-id');
                    const libraryDocumentTab = new bootstrap.Tab(document.getElementById('document-tab'));


                    // Send AJAX request to fetch the documents for this folder
                    $.ajax({
                        url: '/get-document-library', // Route to fetch documents
                        method: 'GET',
                        data: {
                            folder_id: folderId,
                            airline_id: airlineId
                        },
                        success: function(response) {

                            libraryDocumentTab.show();

                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');


                            if (response.documents && response.documents.length > 0) {
                                var tableContent = '';

                                response.documents.forEach(function(document, index) {
                                    var documentUrl = document.document ?
                                        `{{ asset('storage/attachment/${document.document}') }}` :
                                        null;

                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`;
                                    tableContent += `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${name}</td>
                                            <td>${document.edition_no || '-'} </td>
                                            <td>${viewButton}</td>
                                            <td>${document.issue_date}</td>
                                             <td>${document.status}</td>
                                        </tr>
                                        `;
                                });

                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }

                            if (response.read_sign_airline_documents && response
                                .read_sign_airline_documents.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_airline_documents.forEach(function(document,
                                    index) {
                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">${document.name}</button>`;

                                    tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${name}</td>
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
                                                                                                                                            <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button>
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
                                $('#readSignTable tbody').append(
                                    '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>'
                                );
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
                    $('.pdfViewContainer').show();
                    $('.pdfViewer').attr('data', '');
                    $('.no-document-msg').hide();
                    $('.read-no-document-msg').hide();

                    var id = $(this).data('id');



                    var documentUrl = $(this).data('document');


                    if (documentUrl) {
                        $('.pdfViewer').attr('data', documentUrl);
                        $.ajax({
                            url: '/update-last-viewed-of-document',
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                id: id
                            },
                            success: function(response) {

                            },
                            error: function(error) {
                                console.error('Error updating document view status:', error);
                            }
                        });
                    } else {
                        $('.no-document-msg').show();
                        $('.read-no-document-msg').show();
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


                // Search Functionality
                $('#search').on('input', function() {
                    var searchQuery = $(this).val()
                        .toLowerCase(); // Get the search query and convert to lowercase

                    // Filter table rows
                    $('#documentsTable tbody tr').each(function() {
                        var row = $(this);
                        var textContent = row.text().toLowerCase(); // Get the text content of the row

                        // If the text content matches the search query, show the row; otherwise, hide it
                        if (textContent.includes(searchQuery)) {
                            row.show();
                        } else {
                            row.hide();
                        }
                    });

                    // Filter table rows

                    $('#readSignTable tbody tr').each(function() {
                        var row = $(this);
                        var textContent = row.text().toLowerCase(); // Get the text content of the row

                        // If the text content matches the search query, show the row; otherwise, hide it
                        if (textContent.includes(searchQuery)) {
                            row.show();
                        } else {
                            row.hide();
                        }
                    });
                });

                // Single Airline Read Sign Documents

                $(document).on('click', '#single-airline-read-sign', function() {
                    var airlineId = $(this).data('airline-id');


                    var readSignTab = new bootstrap.Tab(document.getElementById('read-sign-tab'));
                    readSignTab.show();


                    $.ajax({
                        url: 'get-single-airline-read-sign',
                        type: 'GET',
                        data: {
                            airline_id: airlineId
                        },
                        success: function(response) {

                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');

                            if (response.read_sign && response.read_sign.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign.forEach(function(document, index) {
                                    var documentUrl = document.document ?
                                        `{{ asset('storage/attachment/${document.document}') }}` :
                                        null;

                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`;

                                    tableContent += `
                                                <tr>
                                                    <td>${index + 1}</td>
                                                    <td>${name}</td>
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
                                                                                                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button>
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
                                $('#readSignTable tbody').append(
                                    '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>'
                                );
                            }


                        },
                        error: function(error) {
                            console.log("Error:", error);
                        }
                    });
                });


                // Airline Safety  Documents
                $(document).on('click', '#securityBtn', function(e) {

                    e.preventDefault();

                    var airlineId = $(this).data('airline-id');
                    $.ajax({
                        url: '/get-airline-security-documents', // Route to fetch documents
                        method: 'GET',
                        data: {
                            airline_id: airlineId
                        },
                        success: function(response) {

                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');

                            if (response.documents && response.documents.length > 0) {
                                var tableContent = '';

                                response.documents.forEach(function(document, index) {
                                    var documentUrl = document.document ?
                                        `{{ asset('storage/attachment/${document.document}') }}` :
                                        null;

                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`;
                                    tableContent += `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${name}</td>
                                            <td>${document.edition_no || '-'} </td>
                                            <td>${viewButton}</td>
                                            <td>${document.issue_date}</td>
                                             <td>${document.status}</td>
                                        </tr>
                                        `;
                                });

                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }

                            if (response.read_sign_airline_documents && response
                                .read_sign_airline_documents.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_airline_documents.forEach(function(document,
                                    index) {
                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">${document.name}</button>`;

                                    tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${name}</td>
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
                                                                                                                                            <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button>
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
                                $('#readSignTable tbody').append(
                                    '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>'
                                );
                            }


                        },
                        error: function(error) {
                            console.log("Error loading documents", error);
                        }
                    });

                });

                // All Safatey Documents

                $(document).on('click', '#safetyBtn', function(e) {

                    e.preventDefault();

                    $.ajax({
                        url: '/get-airline-all-safety-documents', // Route to fetch documents
                        method: 'GET',

                        success: function(response) {

                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');

                            if (response.documents && response.documents.length > 0) {
                                var tableContent = '';

                                response.documents.forEach(function(document, index) {
                                    var documentUrl = document.document ?
                                        `{{ asset('storage/attachment/${document.document}') }}` :
                                        null;

                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`;
                                    tableContent += `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${name}</td>
                                            <td>${document.edition_no || '-'} </td>
                                            <td>${viewButton}</td>
                                            <td>${document.issue_date}</td>
                                             <td>${document.status}</td>
                                        </tr>
                                        `;
                                });

                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }

                            if (response.read_sign_airline_documents && response
                                .read_sign_airline_documents.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_airline_documents.forEach(function(document,
                                    index) {
                                    var viewButton =
                                        `<button class="rounded blueBtn viewBtn h-20px" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">View</button>`;
                                    var name =
                                        `<button class="bg-transparent border-0 viewBtn" data-document="{{ asset('storage/attachment/${document.document}') }}" data-id="${document.id}">${document.name}</button>`;

                                    tableContent += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${name}</td>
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
                                                                                                                                            <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button>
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
                                $('#readSignTable tbody').append(
                                    '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>'
                                );
                            }


                        },
                        error: function(error) {
                            console.log("Error loading documents", error);
                        }
                    });

                });

                // Get All Airline Documents
                $(document).on('click', '.allAirlinedoc', function(e) {
                    $('.settings-button').hide();
                    $('#documentsTable tbody').empty();
                    $('#readSignTable tbody').empty();
                    e.preventDefault();


                    {{-- $.ajax({ --}}
                    {{--    url: '/get-airline-all-documents', // Route to fetch documents --}}
                    {{--    method: 'GET', --}}

                    {{--    success: function(response) { --}}

                    {{--        $('#documentsTable tbody').empty(); --}}
                    {{--        $('#readSignTable tbody').empty(); --}}
                    {{--        $('.pdfViewer').attr('data', ''); --}}

                    {{--        if (response.documents && response.documents.length > 0) { --}}
                    {{--            var tableContent = ''; --}}

                    {{--            response.documents.forEach(function(document, index) { --}}
                    {{--                var documentUrl = document.document ? `{{ asset('storage/attachment/${document.document}') }}` : null; --}}

                    {{--                var viewButton = --}}
                    {{--                    `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`; --}}
                    {{--                var name = --}}
                    {{--                    `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`; --}}
                    {{--                tableContent += ` --}}
                    {{--                    <tr> --}}
                    {{--                        <td>${index + 1}</td> --}}
                    {{--                        <td>${name}</td> --}}
                    {{--                        <td>${document.edition_no || '-'} </td> --}}
                    {{--                        <td>${viewButton}</td> --}}
                    {{--                        <td>${document.issue_date}</td> --}}
                    {{--                         <td>${document.status}</td> --}}
                    {{--                    </tr> --}}
                    {{--                    `; --}}
                    {{--            }); --}}

                    {{--            $('#documentsTable tbody').append(tableContent); --}}
                    {{--        } else { --}}
                    {{--            $('#documentsTable tbody').append( --}}
                    {{--                '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>' --}}
                    {{--            ); --}}
                    {{--        } --}}

                    {{--        if (response.read_sign_airline_documents && response --}}
                    {{--            .read_sign_airline_documents.length > 0) { --}}
                    {{--            var tableContent = ''; --}}

                    {{--            // Loop through documents and create table rows --}}
                    {{--            response.read_sign_airline_documents.forEach(function(document, --}}
                    {{--                                                                  index) { --}}
                    {{--                var documentUrl = document.document ? `{{ asset('storage/attachment/${document.document}') }}` : null; --}}

                    {{--                var viewButton = --}}
                    {{--                    `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`; --}}
                    {{--                var name = --}}
                    {{--                    `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`; --}}

                    {{--                tableContent += ` --}}
                    {{--                        <tr> --}}
                    {{--                            <td>${index + 1}</td> --}}
                    {{--                            <td>${name}</td> --}}
                    {{--                            <td>${viewButton}</td> --}}
                    {{--                            <td>${document.issue_date}</td> --}}
                    {{--                            <td>${document.viewed_at || '-'}</td> --}}
                    {{--                            <td>${document.signed_at || '-'}</td> --}}
                    {{--                             <td> --}}
                    {{--                                ${document.signed_at === null ? ` --}}
                    {{--                                                <div class="my-2 d-flex fs-8"> --}}
                    {{--                                                    <input class="form-check-input h-15px w-15px rounded-start rounded-end" type="checkbox" id="read-sign-checkbox-${document.id}"> --}}
                    {{--                                                    <span class="ms-2 mt-n1">Check here to indicate that you have read and signed the document</span> --}}
                    {{--                                                    </div> --}}
                    {{--                                                    <div class="text-danger ms-7 mt-n2 fs-8"> --}}
                    {{--                                                        Please view or download the document and then sign it. --}}
                    {{--                                                    </div> --}}
                    {{--                                                    <div class="btn-group btn-group-sx p-0 float-end" role="group" aria-label="Basic example"> --}}
                    {{--                                                        <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button> --}}
                    {{--                                                    </div> --}}
                    {{--                                                ` : '✔️ You have read and signed this document'} --}}
                    {{--                            </td> --}}
                    {{--                        </tr> --}}
                    {{--                        `; --}}
                    {{--            }); --}}

                    {{--            // Append the rows to the table body --}}
                    {{--            $('#readSignTable tbody').append(tableContent); --}}
                    {{--        } else { --}}
                    {{--            // Handle the case when no documents are found --}}
                    {{--            $('#readSignTable tbody').append( --}}
                    {{--                '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>' --}}
                    {{--            ); --}}
                    {{--        } --}}


                    {{--    }, --}}
                    {{--    error: function(error) { --}}
                    {{--        console.log("Error loading documents", error); --}}
                    {{--    } --}}
                    {{-- }); --}}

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
                        $('.pdfViewer').attr('data', '');

                        if (response.read_sign && response.read_sign.length > 0) {
                            var tableContent = '';

                            // Loop through documents and create table rows
                            response.read_sign.forEach(function(document, index) {
                                var documentUrl = document.document ?
                                    `{{ asset('storage/attachment/${document.document}') }}` :
                                    null;

                                var viewButton =
                                    `<button class="rounded blueBtn viewBtn h-20px" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">View</button>`;
                                var name =
                                    `<button class="bg-transparent border-0 viewBtn" data-document="${documentUrl}" data-id="${document.id}" data-doc="${document.document}">${document.name}</button>`;

                                tableContent += `
                                                <tr>
                                                    <td>${index + 1}</td>
                                                    <td>${name}</td>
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
                                                                                                                                                <button type="button" class="greenBtn rounded-start rounded confirm-btn mt-n5 ms-3 h-20px" data-id="${document.id}">Confirm</button>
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
                            $('#readSignTable tbody').append(
                                '<tr><td colspan="6">No read and sign documents found for this folder.</td></tr>'
                            );
                        }


                    },
                    error: function(error) {
                        console.log("Error:", error);
                    }
                });

            });

            $(document).on('click', '.nav-link[data-bs-toggle="tab"]', function() {
                $('.pdfViewer').attr('data', '');

                // Hide the "No document available" message when switching tabs
                $('.no-document-msg').hide();
                $('.read-no-document-msg').hide();
            });
        </script>
    @endpush
</x-fullscreen-layout>
