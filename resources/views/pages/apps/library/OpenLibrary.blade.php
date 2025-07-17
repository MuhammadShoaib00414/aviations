<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Library
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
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

            <hr class="mt-0">
            <ul class="menu flex-column" role="tablist">
                @can('Library Gsrm View')
                    <li class="darkbluebg text-white rounded h-50px fs-4 fw-bold" role="presentation"><a
                            href="{{ url('/gsrm-library') }}" aria-selected="true" role="tab" tabindex="-1"
                            class="px-4 pt-4 pb-2 d-flex align-items-center text-decoration-none text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-20px"
                                fill="white">
                                <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                            </svg>
                            <span class="text-center w-100">{{ $logo->company_abbr }} Library</span></a>
                    </li>
                @endcan


                @can('Library Airline View')
                    <li class="BlueBg text-white rounded h-50px fs-4 fw-bold mt-5" role="presentation"><a
                            href="{{ url('/airline-library') }}" aria-selected="true" target="_blank" role="tab"
                            tabindex="-1" id="airline-library"
                            class="px-4 pt-4 pb-2 d-flex align-items-center text-decoration-none text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="h-20px me-3"
                                fill="white">
                                <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M482.3 192c34.2 0 93.7 29 93.7 64c0 36-59.5 64-93.7 64l-116.6 0L265.2 495.9c-5.7 10-16.3 16.1-27.8 16.1l-56.2 0c-10.6 0-18.3-10.2-15.4-20.4l49-171.6L112 320 68.8 377.6c-3 4-7.8 6.4-12.8 6.4l-42 0c-7.8 0-14-6.3-14-14c0-1.3 .2-2.6 .5-3.9L32 256 .5 145.9c-.4-1.3-.5-2.6-.5-3.9c0-7.8 6.3-14 14-14l42 0c5 0 9.8 2.4 12.8 6.4L112 192l102.9 0-49-171.6C162.9 10.2 170.6 0 181.2 0l56.2 0c11.5 0 22.1 6.2 27.8 16.1L365.7 192l116.6 0z" />
                            </svg>
                            <span class="text-center w-100">Airline Library</span></a>
                    </li>
                @endcan


            </ul>

            {{-- GSRM TAB --}}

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
                        @can('Library Gsrm View')
                            <a href="{{ url('/Library') }}"
                                class="settings-button btn BlueBg text-white rounded setting py-1 px-3 mt-1 w-125px float-end"><svg
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="w-6 h-6 h-25px w-25px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg> Settings</a>
                        @endcan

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
</x-fullscreen-layout>
