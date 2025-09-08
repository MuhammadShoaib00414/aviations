<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @php
        $logo = \App\Models\ClientConfiguration::first();
    @endphp
    @section('title')
        {{ $logo->company_name }} Library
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

        .gsrmBoxes:before {
            width: 0px !important;
        }

        .gsrmBoxes:after {
            width: 0px !important;
        }

        .innerAirlineBox:before {
            width: 0px !important;
        }

        .innerAirlineBox:after {
            width: 0px !important;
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

        #gsrm-libraryTab.active ul .tree.position-relative.mt-2.py-3.px-0.fs-8.fw-normal.card.d-none {
            display: block !important;
        }

        .caution {
            padding: 0.5rem;
            background: repeating-linear-gradient(50deg, #ffe000, #ffe000 8px, #141617 5px, #141617 16px);
            border-radius: 5px;
        }

        .bg-yellow {
            padding: 1rem;
            background: #ffe000;
        }
        .ui-sortable-placeholder {
    border: 2px dashed #0d6efd; /* Bootstrap primary */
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

                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px  app-sidebar-logo-default">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-70px app-sidebar-logo-minimize">
                </a>
            </div>
            <hr class="my-2">
            <ul class="menu flex-column" role="tablist">

                <li class="darkbluebg text-white rounded h-50px fs-4 fw-bold" role="presentation"><a
                        data-bs-toggle="tab" href="#gsrm-libraryTab" aria-selected="true" role="tab" tabindex="-1"
                        id="gsrm-library"
                        class="px-4 pt-4 pb-2 d-flex align-items-center text-decoration-none text-white getAllGsrmDocument">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-20px" fill="white">
                            <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                        </svg>
                        <span class="text-center w-100">{{ $logo->company_abbr }} Library</span></a>
                </li>
            </ul>

            {{-- GSRM TAB --}}
            <div class="tab-content">
                <div class="tab-pane fade active show" role="tabpanel" id="gsrm-libraryTab">

                    <ul class="menu flex-column">
                        <div class="tree position-relative mt-2 pb-3 pt-1 px-2 fs-8 fw-normal card ">
                            <button class="submitButton submitButton-green ms-0 w-100 h-45px fs-5 fw-bold"
                                id="gsrm-read-sign-data">Read &
                                Sign
                            </button>
                            <div class="caution">

                                <button class="security rounded bg-yellow py-2 border-0 w-100 fs-6 fw-bold"
                                    id="securityBtn">Safety</button>
                            </div>

                            <div class="">
                                <ul class="mb-1 ps-0 parent-sortable">
                                    @foreach ($folders as $folder)
                                        @if ($folder->parent_id === null)
                                            <li class="gsrmBoxes">
                                                @if ($folder->type !== 'gsrm')
                                                    <details>
                                                        <summary
                                                            class="step1 p-2 rounded gsrmfolder fw-bold min-h-35px d-flex align-items-center"
                                                            data-id="{{ $folder->id }}">
                                                            {{ $folder->name }}
                                                        </summary>


                                                        <!-- Check if the folder has subfolders -->
                                                        @if ($folder->subfolders->isNotEmpty())
                                                            <ul>
                                                                @foreach ($folder->subfolders as $subfolder)
                                                                    <li>
                                                                        <details open="open">
                                                                            <summary
                                                                                class="step2 p-2 rounded gsrmsubfolder"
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
                                                @endif

                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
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
                            <li><a href="{{ url('/open-library') }}" target="_blank" class="secondStep">Library</a>
                            </li>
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
                                        data-bs-toggle="tab" href="#library" aria-selected="true" role="tab"
                                        tabindex="-1">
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
                        <a href="{{ url('/Library') }}" target="_blank"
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

                                <div class="col-lg-7 col-md-6">

                                    <div class="card">
                                        <p class="no-document-msg"
                                            style="text-align: center; display: none; color: red; font-size: 18px;">
                                            No document available
                                        </p>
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
                                                                <th class="text-nowrap px-2 align-middle">No</th>
                                                                <th class="text-nowrap px-2 align-middle">Name</th>
                                                                <th class="text-nowrap px-2 align-middle">Document</th>
                                                                <th class="text-nowrap px-2 align-middle">Issue Date
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Viewed at
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Signed at
                                                                </th>
                                                                <th class="text-nowrap px-2 align-middle">Status
                                                                </th>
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
                                        <p class="read-no-document-msg"
                                            style="text-align: center; display: none; color: red; font-size: 18px;">
                                            No document available
                                        </p>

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>

    @push('scripts')
        <script>
            $(function() {
                $(".parent-sortable").sortable({
                    items: "> .gsrmBoxes", // only top-level parent li
                    placeholder: "ui-sortable-placeholder",
                    tolerance: "pointer",
                    update: function(event, ui) {
                        let order = [];
                        $(".parent-sortable .gsrmBoxes").each(function(index) {
                            order.push($(this).data("folder-id"));
                        });
                        console.log("New order:", order);
                        // TODO: send `order` to backend via AJAX if needed
                    }
                });
            });
            document.addEventListener("DOMContentLoaded", function() {

                const gsrmLibrary = document.getElementById("gsrm-library");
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
                document.querySelectorAll('.tree summary').forEach(summary => {
                    summary.addEventListener('click', function(e) {
                        // Remove the 'active' class from all summaries
                        document.querySelectorAll('.tree summary').forEach(s => s.classList.remove(
                            'active'));

                        // Add the 'active' class to the clicked summary
                        this.classList.add('active');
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
                            // Clear the table body before appending new rows
                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');
                            $('.no-document-msg').hide();
                            $('.read-no-document-msg').hide();

                            // Check if documents are available
                            if (response.gsrm_document && response.gsrm_document.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.gsrm_document.forEach(function(document, index) {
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

                                // Append the rows to the table body
                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                // Handle the case when no documents are found
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }


                            if (response.read_sign_documents && response.read_sign_documents
                                .length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_documents.forEach(function(document, index) {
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
                                                                                                                            ` : ' ✔️ You have read and signed this document'}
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

                // Security Document
                $(document).on('click', '#securityBtn', function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: '/get-gsrm-security-documents',
                        type: 'GET',

                        success: function(response) {
                            // Clear the table body before appending new rows
                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');

                            // Check if documents are available
                            if (response.gsrm_document && response.gsrm_document.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.gsrm_document.forEach(function(document, index) {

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

                                // Append the rows to the table body
                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                // Handle the case when no documents are found
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }


                            if (response.read_sign_documents && response.read_sign_documents
                                .length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_documents.forEach(function(document, index) {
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
                                                                                                                            ` : ' ✔️ You have read and signed this document'}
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

                // Get All GSRM Documents

                $(document).on('click', '.getAllGsrmDocument', function(e) {

                    e.preventDefault();
                    $.ajax({
                        url: '/get-all-gsrm-documents',
                        type: 'GET',

                        success: function(response) {
                            // Clear the table body before appending new rows
                            $('#documentsTable tbody').empty();
                            $('#readSignTable tbody').empty();
                            $('.pdfViewer').attr('data', '');

                            // Check if documents are available
                            if (response.gsrm_document && response.gsrm_document.length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.gsrm_document.forEach(function(document, index) {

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

                                // Append the rows to the table body
                                $('#documentsTable tbody').append(tableContent);
                            } else {
                                // Handle the case when no documents are found
                                $('#documentsTable tbody').append(
                                    '<tr><td colspan="6" class="text-center">No documents found for this folder.</td></tr>'
                                );
                            }


                            if (response.read_sign_documents && response.read_sign_documents
                                .length > 0) {
                                var tableContent = '';

                                // Loop through documents and create table rows
                                response.read_sign_documents.forEach(function(document, index) {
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
                                                                                                                            ` : ' ✔️ You have read and signed this document'}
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






            });

            $(document).on('click', '.nav-link[data-bs-toggle="tab"]', function() {
                $('.pdfViewer').attr('data', '');

                // Hide the "No document available" message when switching tabs
                $('.no-document-msg').hide();
                $('.read-no-document-msg').hide();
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
        </script>
    @endpush
</x-fullscreen-layout>
