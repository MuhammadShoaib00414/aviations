<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Library
    @endsection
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
            width: 10px;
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

        .step1 {
            background-color: #7dd7ffd6 !important
        }

        .step2 {
            background-color: #00b6ff;
        }

        .step3 {
            background-color: #127095;
            color: white !important
        }
    </style>
    <div class="row p-2">
        <div class="col-lg-2 col-sm-3  sidebar card">
            <div class="">
                <div class="d-flex justify-content-center align-items-center py-4">
                    <a href="{{ route('dashboard') }}">
                        <img alt="Logo" src="{{ image('logo/logo-2.png') }}" class="h-30px app-sidebar-logo-default" />
                        <img alt="Logo" src="{{ image('logo/logo-2.png') }}"
                            class="h-20px app-sidebar-logo-minimize" />
                </div>
                </a>
                <hr class="mt-0">
                <ul class="menu flex-column">
                    <div id="back-btn" class="d-none">
                        <button class="submitButton submitButton-red ">Back</button>
                    </div>
                    <li class="darkbluebg text-white"><a href="#" id="gsrm-library"
                            class="p-2 d-flex align-items-center text-decoration-none text-white"><svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-20px"
                                fill="white"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                            </svg><span class="ms-2">GSRM Library</span></a></li>
                    <li class="BlueBg text-white"><a href="#" id="airline-library"
                            class="p-2 d-flex align-items-center text-decoration-none text-white"> <svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="h-20px"
                                fill="white"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M482.3 192c34.2 0 93.7 29 93.7 64c0 36-59.5 64-93.7 64l-116.6 0L265.2 495.9c-5.7 10-16.3 16.1-27.8 16.1l-56.2 0c-10.6 0-18.3-10.2-15.4-20.4l49-171.6L112 320 68.8 377.6c-3 4-7.8 6.4-12.8 6.4l-42 0c-7.8 0-14-6.3-14-14c0-1.3 .2-2.6 .5-3.9L32 256 .5 145.9c-.4-1.3-.5-2.6-.5-3.9c0-7.8 6.3-14 14-14l42 0c5 0 9.8 2.4 12.8 6.4L112 192l102.9 0-49-171.6C162.9 10.2 170.6 0 181.2 0l56.2 0c11.5 0 22.1 6.2 27.8 16.1L365.7 192l116.6 0z" />
                            </svg><span>Airline Library</span></a></li>

                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/AC.png') }}"></a>
                        <div id="tree-container"
                            class="tree position-relative mt-2 py-3 px-0 fs-8 fw-normal card d-none">
                            <div class="mt-3 mx-2">
                                <ul class="mb-1">
                                    <li>
                                        <details>
                                            <summary class="step1 p-2 rounded">AAA Appointed Persons
                                            </summary>
                                            <ul>
                                                <li>
                                                    <details>
                                                        <summary class="step2 p-2 rounded">Announcement
                                                        </summary>
                                                        <ul>
                                                            <li>
                                                                <details>
                                                                    <summary class="step3 p-2 rounded">SOP
                                                                    </summary>
                                                                </details>
                                                            </li>
                                                        </ul>
                                                    </details>
                                                </li>
                                                <li>
                                                    <details>
                                                        <summary class="step2 p-2 rounded">Example Folder 2
                                                        </summary>
                                                    </details>
                                                </li>
                                            </ul>
                                        </details>
                                    </li>
                                    <li>
                                        <details>
                                            <summary class="step1 p-2 rounded">Local Security Procedures Manuals
                                            </summary>
                                            <ul>
                                                <li>
                                                    <details>
                                                        <summary class="step2 p-2 rounded">General Info Bulletin
                                                        </summary>
                                                    </details>
                                                </li>
                                            </ul>
                                        </details>
                                    </li>
                                    <li>
                                        <details>
                                            <summary class="step1 p-2 rounded">VORLAGEN / TEMPLATES</summary>
                                        </details>
                                    </li>
                                    <li>
                                        <details>
                                            <summary class="step1 p-2 rounded">QRG Quick Reference Guide</summary>
                                        </details>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/UX.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/A3.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/AI.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/yw clear.png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/British Airways - BA2.png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/CJ.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/AH.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/EI.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/EY.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/ZQ.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/gpx.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/download (16).png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/download (14).png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/IB.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/I2.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/KC.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/LA.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/O8.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/KK.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/NE.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/WY.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/QR.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/SK LOGO.png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/star east airline.png') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/SKYUP.jpg') }}"></a></li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/TU.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/6D.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px" src="{{ asset('storage/airline_img/VY.png') }}"></a>
                    </li>
                    <li><a href="#"
                            class="p-2 ms-4 d-flex align-items-center text-dark text-decoration-none airlineBox d-none"><img
                                class="ops-airline-logo w-90px"
                                src="{{ asset('storage/airline_img/vistara transparent.png') }}"></a></li>
                </ul>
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
                <div class="col-lg-12 col-sm-12 ">
                    <div class="content card p-4 mt-2">
                        {{-- <div class=" d-flex align-items-start">
                            <div aria-label="Breadcrumb" class="steps rounded">
                                <ul class="d-flex mb-0 list-style-none ps-0">
                                    <li><a href="#">Admin</a></li>
                                    <li><a href="#" class="secondStep">Library</a></li>
                                </ul>
                            </div>
                        </div> --}}

                        <div class="tab-content">
                            @can('Library Gsrm View')
                                <div class="tab-pane fade show active tableStandard" role="tabpanel"
                                    aria-labelledby="flightsTab-tab" id="tabDhs">

                                    <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex">
                                        @can('Add Library Create')
                                            <a href="{{ url('/add-library') }}" target="_blank">
                                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mr-2"
                                                    data-toggle="modal" data-target="#addaircraft">
                                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                                                    New Document
                                                </button></a>
                                        @endcan
                                        {{-- @can('Folder Structure View')
                                            <a href="{{ url('/fold-structure') }}" target="_blank">
                                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium ms-2"
                                                    data-toggle="modal" data-target="">
                                                    Folder Structure
                                                </button></a>
                                        @endcan --}}
                                        @can('Folder Structure Create')
                                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium ms-2 w-150px"
                                                data-bs-toggle="modal" data-bs-target="#Create-Folder">
                                                <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                                                Create Folder
                                            </button>
                                        @endcan
                                        @can('Read & Sign View')
                                            <a href="{{ url('/Read&Sign') }}" target="_blank">
                                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium ms-2"
                                                    data-toggle="modal" data-target="">
                                                    Read & Sign
                                                </button></a>
                                        @endcan


                                    </div>

                                    {{-- <ul class="nav nav-tabs nav-line-tabs border-0 mb-1" role="tablist">
                                        <li class="nav-item-inner" role="presentation">
                                            <a role="tab" aria-selected="true" href="#taball" id="all-folder"
                                                data-bs-toggle="tab"
                                                class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                                                All
                                                <span class="underline"></span>
                                            </a>
                                        </li>

                                        @foreach ($folders as $folder)
                                            @if ($folder->parent_id === null)
                                                <li class="nav-item-inner" role="presentation">
                                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 ms-1 text-dark border-0 position-relative"
                                                        role="tab" data-bs-toggle="tab" href="#taball"
                                                        data-folder-id="{{ $folder->id }}">
                                                        {{ $folder->name }}
                                                        <span class="underline"></span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul> --}}
                                    <div class="tab-content ">
                                        <div class="tab-pane fade  show active" id="subfoldersTab" role="tabpanel">
                                            <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist"
                                                id="subfoldersTabList">
                                            </ul>
                                        </div>
                                    </div>
                                    <ul class="nav nav-tabs nav-line-tabs " role="tablist">
                                        <li class="nav-item-inner" role="presentation">
                                            <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#taball"
                                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active">
                                                List
                                            </a>
                                        </li>
                                        <li class="nav-item-inner" role="presentation">
                                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                                role="tab" aria-selected="false" href="#documentView"
                                                data-bs-toggle="tab" tabindex="-1">
                                                Document View
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content">

                                        <div class="tab-pane fade show active" id="taball" role="tabpanel"
                                            aria-labelledby="flightsTab-tab">
                                            <div class="row">
                                                <div class="col ms-0 searchCol">
                                                    <div class="d-flex align-items-center position-relative my-1">
                                                        <i>
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        <input type="text" data-kt-docs-table-filter="search"
                                                            name="datatables-search" class="input rounded py-2 w-250px ps-4 my-2"
                                                            placeholder="Search Library">
                                                    </div>
                                                </div>
                                                <div class="col-sm-5 mt-1 m-t-1">
                                                    <div class="d-flex justify-content-end exportBtns">
                                                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                                <a href="#" class="menu-link px-3"
                                                                    data-kt-export="copy">Copy to
                                                                    clipboard</a>
                                                            </div>
                                                            <div class="menu-item px-3">
                                                                <a href="#" class="menu-link px-3"
                                                                    data-kt-export="excel">Export as
                                                                    Excel</a>
                                                            </div>
                                                            <div class="menu-item px-3">
                                                                <a href="#" class="menu-link px-3"
                                                                    data-kt-export="csv">Export as
                                                                    CSV</a>
                                                            </div>
                                                            <div class="menu-item px-3">
                                                                <a href="#" class="menu-link px-3"
                                                                    data-kt-export="pdf">Export as
                                                                    PDF</a>
                                                            </div>
                                                        </div>
                                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                                        <div data-kt-docs-table-toolbar="base">
                                                            <button type="button" class="btn btn-primary btn-sm w-95px"
                                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                                <i class="ki-duotone ki-filter fs-2">
                                                                    <span class="path1"></span>
                                                                    <span class="path2"></span>
                                                                </i>
                                                                Filters
                                                            </button>
                                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                                data-kt-menu="true" id="kt-toolbar-filter">
                                                                <div class="px-7 py-5">
                                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                                </div>
                                                                <div class="separator border-gray-200"></div>
                                                                <div class="px-7 py-5">
                                                                    <section class="mb-10">
                                                                        <label
                                                                            class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                            <select
                                                                                class="form-select form-select-sm form-select-solid"
                                                                                name="filter_status" id="filter_status">
                                                                                <option selected="" value="Y">Online
                                                                                </option>
                                                                                <option value="N">Offline</option>&gt;
                                                                            </select>
                                                                        </div>
                                                                    </section>

                                                                    <div class="d-flex justify-content-end">
                                                                        <button
                                                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                            data-kt-menu-dismiss="true"
                                                                            data-kt-docs-table-filter="reset">Reset</button>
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
                                            <div class="data-table table-responsive  ">
                                                <table class="table align-middle" id="kt_table_library">
                                                    <thead class="text-center">
                                                        <tr class="align-middle">

                                                            <th class="px-5 align-middle text-center" nowrap="nowrap"
                                                                rowspan="2">
                                                                No.</th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Name</th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Abbr</th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Category
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Read & Sign
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Location
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Issue Date
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Effected
                                                                Date
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Edition No
                                                            </th>
                                                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                                                Created
                                                            </th>
                                                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                                                Uploaded
                                                            </th>
                                                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                                                Updated
                                                            </th>

                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Attachments
                                                            </th>
                                                            <th class="px-5" nowrap="nowrap" rowspan="2">Actions
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th class="px-5">Datetime
                                                            </th>
                                                            <th class="px-5">User
                                                            </th>
                                                            <th class="px-5">Datetime
                                                            </th>
                                                            <th class="px-5">User
                                                            </th>
                                                            <th class="px-5">Datetime
                                                            </th>
                                                            <th class="px-5">User
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="documentView" role="tabpanel"
                                            aria-labelledby="flightsTab-tab">
                                            <div class="row mt-5">
                                                <div class="col-6">
                                                    <div class="card p-3">
                                                        <h3 class="mb-0">Documents</h3>
                                                        <div class="row">
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 mt-3">
                                                                <div class="mx-2 border position-relative">
                                                                    <img class="w-100"
                                                                        src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                                    <button
                                                                        class="greenBtn rounded position-absolute top-0 end-0">
                                                                        View
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="card">
                                                        <div class="imagePreview">
                                                            <img class="w-100"
                                                                src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endcan
                            <div class="tab-pane fade" id="tabairline" role="tabpanel">
                                <div class="row my-2">
                                    <div class="col ms-0 searchCol">
                                        <div class="d-flex align-items-center position-relative my-1">
                                            <i>
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" data-kt-docs-table-filter="search"
                                                name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                                placeholder="Search">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 m-t-1">
                                        <div class="d-flex justify-content-end exportBtns">
                                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="copy">Copy to
                                                        clipboard</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="excel">Export as
                                                        Excel</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="csv">Export as
                                                        CSV</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="pdf">Export as
                                                        PDF</a>
                                                </div>
                                            </div>
                                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                                            <div data-kt-docs-table-toolbar="base">
                                                <button type="button" class="btn btn-primary btn-sm w-95px"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                    data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label
                                                                class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select
                                                                    class="form-select form-select-sm form-select-solid"
                                                                    name="filter_status" id="filter_status">
                                                                    <option selected="" value="Y">Online
                                                                    </option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>
                                                        <div class="d-flex justify-content-end">
                                                            <button
                                                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                data-kt-menu-dismiss="true"
                                                                data-kt-docs-table-filter="reset">Reset</button>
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
                                <div class="data-table table-responsive align-middle mt-1">
                                    <table class="table align-middle tableStandard" id="kt_table_airline_library">
                                        <thead class="text-center">
                                            <tr class="align-middle">
                                                <th rowspan="1" class="w-1">No</th>
                                                <th rowspan="1" class="px-5">Logo</th>
                                                <th rowspan="1" class="px-5">Airline</th>
                                                <th rowspan="1" class="px-5">IATA</th>
                                                <th rowspan="1" class="px-5">ICAO</th>
                                                <th rowspan="1" class="px-5">No of Documents</th>
                                                <th rowspan="1" class="px-5">Last Updated</th>
                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal fade" id="Create-Folder" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Create Folder
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Parent directory</label>
                                <div class="input-group">
                                    <select required name="parent_id" id="parent_id" class="input rounded">
                                        <option value="">Select a parent directory</option>
                                        @foreach ($folders as $folder)
                                            @if ($folder->parent_id === null)
                                                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-175px">Folder</label>
                                <div class="input-group">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded" value="" id="folder_name">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-175px">Description</label>
                                <div class="input-group">
                                    <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                        id="description"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-1">
                        <button onclick="folder_save()"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Upload Library
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm">
                        <input type="hidden" id="library_id" name="library_id" value="">
                        <div class="row">
                            <div class="col-5">
                                <label for="document" class="form-label">Choose Document:</label>
                            </div>
                            <div class="col-7">
                                <input type="file" class="input rounded" id="document" name="document">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer pt-1">
                    <button type="button" class="submitButton submitButton-red"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="submitButton" id="uploadSubmit"
                        onclick="upload_document()">Upload</button>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        {{-- <script>
            var LibraryTable;
            $(document).ready(function () {
                $('.nav-tabs a:first').tab('show');

                $('.nav-tabs a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                    var targetTabId = $(e.target).attr('href');
                    $(targetTabId).find('.nav-tabs a:first').tab('show');
                });

                $('.nav-link').on('click', function () {
                    var folderId = $(this).data('folder-id');
                    fetchSubfolders(folderId);

                    selectedfolderId = $(this).data('folder-id');
                    LibraryTable.ajax.reload();

                });

                function fetchSubfolders(folderId) {
                    $.ajax({
                        url: '/get-subfolders',
                        method: 'GET',
                        data: { folder_id: folderId },
                        success: function (response) {
                            renderSubfolders(response.subfolders);
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching subfolders:', error);
                        }
                    });
                }
                var selectedfolderId;
                function renderSubfolders(subfolders) {
                    var subfoldersTabList = $('#subfoldersTabList');
                    subfoldersTabList.empty();

                    $.each(subfolders, function (index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0',
                            role: 'tab',
                            'data-bs-toggle': 'tab',
                            href: '#subfolder-' + subfolder.id,
                            text: subfolder.name
                        });

                        link.on('click', function () {
                            selectedfolderId = $(this).data('folder-id');
                            LibraryTable.ajax.reload();
                        });

                        link.attr('data-folder-id', subfolder.id);

                        listItem.append(link);
                        subfoldersTabList.append(listItem);
                    });
                }

                LibraryTable = $('#kt_table_library').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns:4,
                    },
                    ajax: {
                        url: "{{ route('admin.library.index') }}",
                        data: function (d) {
                            d.folder_id = selectedfolderId;
                        },
                        type: "GET",
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'name', name: 'name', class: 'text-nowrap' },
                        { data: 'abbr', name: 'abbr', class: 'text-nowrap' },
                        { data: 'type', name: 'type', class: 'text-nowrap' },
                        {
                            data: 'read_and_sign',
                            name: 'read_and_sign',
                            render: function (data, type, row, meta) {
                                if (data !== null && data !== 'x') {
                                    // Return a tick mark if there's data (other than 'x')
                                    return '<span class="text-success">&#10004;</span>'; // This will render a tick mark
                                } else {
                                    // Return a cross if there's no data or data is 'x'
                                    return '<span class="text-danger">&#10008;</span>'; // This will render a cross
                                }
                            }
                        },

                        {
                            data: 'location',
                            name: 'location',
                            class: 'text-nowrap',
                            orderable: false,
                            searchable: false
                        },
                        { data: 'issue_date', name: 'issue_date', class: 'text-nowrap' },
                        { data: 'effective_date', name: 'effective_date', class: 'text-nowrap' },
                        { data: 'edition_no', name: 'edition_no', class: 'text-nowrap' },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            class: 'text-nowrap',
                            render: function (data, type, row, meta) {
                                return row.created_by_user !== null ? data : ''; // Ensures created_at shows up only if created_by_user exists
                            }
                        },
                        {
                            data: 'created_by_user',
                            name: 'created_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'uploaded_at',
                            name: 'uploaded_at',
                            class: 'text-nowrap',
                            render: function (data, type, row, meta) {
                                return row.uploaded_by_user !== null ? data : ''; // Ensures uploaded_at shows up only if uploaded_by_user exists
                            }
                        },
                        {
                            data: 'uploaded_by_user',
                            name: 'uploaded_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'updated_at',
                            name: 'updated_at',
                            class: 'text-nowrap',
                            render: function (data, type, row, meta) {
                                return row.updated_by_user !== null ? data : ''; // Ensures updated_at shows up only if updated_by_user exists
                            }
                        },
                        {
                            data: 'updated_by_user',
                            name: 'updated_by_user',
                            class: 'text-nowrap',
                        },

                        {
                            data: 'document_id',
                            name: 'attachments',
                            class: 'text-nowrap',
                            @can('Attachment')
                            render: function (data, type, row, meta) {
                                if (data === null) {
                                    return '<button class="blueBtn rounded" data-id="' + row.id + '" id="uploadButton" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload</button>';
                                } else {
                                    var viewUrl = '{{ route("admin.documents.show", ":libraryId") }}';
                                    viewUrl = viewUrl.replace(':libraryId', row.id);

                                    var downloadUrl = '{{ route("admin.documents.download", ":libraryId") }}';
                                    downloadUrl = downloadUrl.replace(':libraryId', row.id);

                                    return '<div class="btn-group" role="group">' +
                                        '<a href="' + viewUrl + '" target="_blank" class="rounded-start greenBtn px-2">View</a>' +
                                        '<a href="' + downloadUrl + '" class=" blueBtn px-2">Download</a>' +
                                        '<button type="button" class="rounded-end deleteBtn" data-id="' + row.id + '" onclick="destroy_document(' + row.id + ')">Delete</button>' +
                                        '</div>';
                                }
                            }
                            @endcan
                        },
                        { data: 'actions', name: 'actions', class: 'text-nowrap', orderable: false, searchable: false },
                    ],
                    columnDefs: [
                        { targets: [0], width: "5%" },
                        { targets: [1], width: "5%" },
                    ],
                    order: [[1, 'asc']],
                    rawColumns: [0, 15],
                });



                $('#uploadButton').on('click', function () {
                    $('#uploadModal').modal('show');
                });

                $(document).on('click', '#uploadButton', function () {
                    var libraryId = $(this).data('id');
                    $('#library_id').val(libraryId);
                });


            });
            function upload_document() {
                var library_id = $('#library_id').val();
                var documentFile = $('#document')[0].files[0];

                var formData = new FormData();
                formData.append('document', documentFile);
                formData.append('library_id', library_id);

                $.ajax({
                    type: 'POST',
                    url: 'library/upload_document',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#uploadModal').modal('hide');
                        LibraryTable.ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'File uploaded successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error uploading document',
                            text: 'An error occurred while uploading the file.',
                        });
                        console.error('Error uploading document:', error);
                    }
                });
            }

            function deleteLibrary(libraryId) {
                if (confirm("Are you sure you want to delete this library?")) {
                    $.ajax({
                        url: '/delete-library/' + libraryId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function (response) {
                            location.reload();
                            // console.log(response);
                            // LibraryTable.ajax.reload();
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            function destroy_document(libraryId) {
                if (confirm('Are you sure you want to delete this document?')) {
                    var url = '{{ route("admin.documents.destroy", ":libraryId") }}'.replace(':libraryId', libraryId);
                    console.log('Request URL:', url);

                    $.ajax({
                        type: 'DELETE',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            console.log('Success:', response);
                            LibraryTable.ajax.reload();
                        },
                        error: function (error) {
                            console.error('Error deleting document:', error);
                        }
                    });
                }
            }

            function folder_save() {
                var name = document.getElementById('folder_name').value;
                var parent_id = document.getElementById('parent_id').value;
                var description = document.getElementById('description').value;

                $.ajax({
                    type: 'POST',
                    url: 'library/folder_save',
                    data: {
                        name: name,
                        parent_id: parent_id,
                        description: description,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        console.log(response);

                        if (response.message === 'Folder name saved successfully' || response.message === 'Subfolder is generated') {
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            });

                            $('#Create-Folder').modal('hide');

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error occurred.',
                                text: response.message || 'Failed to add folder.',
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error occurred.',
                            text: 'Failed to add folder.',
                        });
                    },
                });
            }


            LibraryAirlineTable = $('#kt_table_airline_library').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                ajax: {
                    url: "{{ route('admin.library.airlines') }}",
                    type: "GET",
                },
                columns: [

                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'picture', name: 'logo', class: 'text-nowrap' },
                    { data: 'name', name: 'Airline', class: 'text-nowrap text-start' },
                    { data: 'iata', name: 'IATA', class: 'text-nowrap' },
                    { data: 'icao', name: 'ICAO', class: 'text-nowrap', orderable: false, searchable: false },
                    { data: 'document_count', name: 'Documents', class: 'text-nowrap', orderable: false, searchable: false },
                    { data: 'last_updated', name: 'last_updated', class: 'text-nowrap', orderable: false, searchable: false },

                ],

                order: [[1, 'ASC']]
            });

        </script> --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const gsrmLibrary = document.getElementById("gsrm-library");
                const airlineLibrary = document.getElementById("airline-library");
                const backButton = document.getElementById("back-btn");
                const treeContainer = document.getElementById("tree-container");
                const menuItems = document.querySelector(".menu");
                const airlineBoxes = document.querySelectorAll(".airlineBox");

                // Event for GSRM Library link
                gsrmLibrary.addEventListener("click", function(e) {
                    e.preventDefault();
                    airlineLibrary.parentElement.classList.add("d-none");
                    backButton.classList.remove("d-none");
                });

                // Event for Airline Library link
                airlineLibrary.addEventListener("click", function(e) {
                    e.preventDefault();
                    gsrmLibrary.parentElement.classList.add("d-none");
                    backButton.classList.remove("d-none");
                    airlineBoxes.forEach(box => {
                        box.classList.toggle("d-none");
                    });
                });

                // Hide airlineBoxes when clicking on GSRM Library or other specific links
                const otherLinks = document.querySelectorAll("#gsrm-library");
                otherLinks.forEach(link => {
                    link.addEventListener("click", () => {
                        airlineBoxes.forEach(box => {
                            box.classList.add("d-none");
                        });
                    });
                });

                // Event for Back button
                backButton.addEventListener("click", function() {
                    gsrmLibrary.parentElement.classList.remove("d-none");
                    airlineLibrary.parentElement.classList.remove("d-none");
                    treeContainer.classList.add("d-none");
                    backButton.classList.add("d-none");
                });

                // Show treeContainer when clicking on any airline logo
                menuItems.addEventListener("click", function(e) {
                    if (e.target.closest(".ops-airline-logo")) {
                        treeContainer.classList.remove("d-none");
                        gsrmLibrary.parentElement.classList.add("d-none");
                        airlineLibrary.parentElement.classList.add("d-none");
                        backButton.classList.remove("d-none");
                    }
                });

                // Add a click event listener to each airlineBox
                airlineBoxes.forEach(box => {
                    box.addEventListener("click", () => {
                        treeContainer.classList.toggle("d-none");
                    });
                });
            });
        </script>
    @endpush
</x-fullscreen-layout>
