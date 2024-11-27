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
    </style>
    <div class="row p-2">
        <div class="col-lg-2 col-sm-3  sidebar card position-sticky top-0">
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
                <div class="navigation my-1 ">
                    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                        <li class="nav-item-inner px-0" role="presentation">
                            <button
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                                data-bs-toggle="tab" href="#library" aria-selected="true" role="tab"
                                tabindex="-1">
                                Library</button>
                        </li>
                        <li class="nav-item-inner px-0" role="presentation">
                            <button
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                                data-bs-toggle="tab" id="service_sla" href="#readAndSign" aria-selected="false"
                                role="tab" tabindex="-1">
                                Read & Sign</button>
                        </li>

                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" role="tabpanel" id="library">
                        <div class="row mt-2">
                            <div class="col searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i>
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                        fdprocessedid="fvnlp">
                                </div>
                            </div>
                        </div>
                        <div class="content card p-4 mt-2">
                            <div class="row mt-5">
                                <div class="col-lg-8 col-sm-6">
                                    <div class="card p-3">
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                            <span class="label oceanBg text-white rounded px-2 py-1">Recently Added</span>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-5">
                                            <h3 class="mb-0 me-3">Documents</h3>
                                            <span class="label step2 text-white rounded px-2 py-1">Viewed</span>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 mt-3">
                                                <div class="card" style="width: 18rem;">
                                                    <img src="{{ asset('storage/attachment/1723030421_certificate04.jpg') }}"
                                                        class="card-img-top h-250px" alt="...">
                                                    <div class="card-body p-2">
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Status:</h5><label
                                                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
                                                            <label
                                                                class="step2 text-white px-2 fs-8 rounded me-2">Viewed</label>
                                                        </div>
                                                        <div class="d-flex">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Name:</h5><label
                                                                class="fs-8">Prohibited items in checked
                                                                baggage</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Abbr:</h5><label
                                                                class="fs-8">PICB</label>
                                                            <h5 class="card-title fs-8 fw-bold me-2 ms-5">Edition No:</h5>
                                                            <label class="fs-8">GON 24-008</label>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <h5 class="card-title fs-8 fw-bold me-2">Issue Date:</h5><label
                                                                class="fs-8">2024-10-14</label>
                                                        </div>
                                                        <hr class="my-1">
                                                        <div class="d-flex">
                                                            <a href="#"
                                                                class="BlueBg text-white rounded h-30px pt-2 d-inline-block w-75 text-center me-2">View</a>
                                                            <button
                                                                class="step2 text-white rounded h-30px pt-2 d-inline-block border-0"
                                                                style="width:20%"><i class="fa-download fa-solid fs-2">
                                                                </i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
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
                    <div class="tab-pane fade" role="tabpanel" id="readAndSign">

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
                                class="editBtn px-2 rounded me-2 fs-8">Pending</label>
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
</x-fullscreen-layout>
