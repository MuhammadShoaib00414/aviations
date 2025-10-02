<x-default-layout>
    @section('title')
        Airlines Details
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    @push('styles')
        <style>
            .steps [aria-current] {
                display: flex;
            }

            .oceanBg {
                background: #016064d6 !important
            }

            #loader {
                text-align: center;
                background: rgb(0 0 0 / 31%);
                position: fixed;
                z-index: 100000;
                height: 100vh;
                width: 100%;
                top: 0px;
                backdrop-filter: blur(3px);
                left: 0;
                display: none;
            }

            .w-190 {
                width: 190px;
            }

            .stLoader {
                width: 85px;
                padding: 17px;
                aspect-ratio: 1;
                border-radius: 50%;
                background: #3378b9;
                --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
                -webkit-mask: var(--_m);
                mask: var(--_m);
                -webkit-mask-composite: source-out;
                mask-composite: subtract;
                animation: l3 1s infinite linear;
                margin: auto;
                position: relative;
                top: 50%;
            }

            @keyframes l3 {
                to {
                    transform: rotate(1turn)
                }
            }

            .oceanText {
                color: #016064d6 !important
            }

            /* Logo Container */
            .logo-container {
                cursor: pointer;
                overflow: hidden;
                position: relative;
                border-radius: 0.5rem;
            }

            /* Logo Image */
            .logo-img {
                object-fit: cover;
                transition: all 0.3s ease;
            }

            /* Hover Overlay */
            .logo-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                opacity: 0;
                transition: opacity 0.3s ease;
                display: none;
            }

            /* Show overlay on hover */
            .logo-container:hover .logo-overlay {
                opacity: 1;
                display: flex;
            }

            /* Button styling */
            .logo-overlay button {
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.2s ease;
            }

            .logo-overlay button:hover {
                transform: scale(1.1);
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                padding-left: 3px !important;
            }
        </style>
    @endpush

    <div id="loader">
        <div class="stLoader"></div>
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ route('admin.airlines.index') }}" aria-current="page">Airlines</a></li>
                @php
                    $id = request('id');

                    $GLOBALS['airline'] = $airlines->where('id', $id)->first();

                    $airlineName = $GLOBALS['airline']->name;
                @endphp


                @if ($airlineName)
                    <li class="text-nowrap "><a href="#" class="px-5">{{ $airlineName }}</a></li>
                @endif
            </ul>
        </div>
    </div>


    <div class="card mt-5">
        <div class="card-body">
            <div class="main">
                <div class="row justify-content-between">
                    <div class="col-lg-2 col-sm-6">
                        {{-- @php
                            $id = request('id');
                            $GLOBALS['airline'] = $airlines->where('id', $id)->first();
                            $imagePath = $GLOBALS['airline']
                                ? asset('storage/airline_img/' . $GLOBALS['airline']->picture)
                                : asset('storage/airline_img/Upload.jpg');
                        @endphp --}}
                        @php
                            $id = request('id');
                            $airline = $airlines->where('id', $id)->first();
                            $imagePath =
                                $airline && $airline->picture
                                    ? asset('storage/airline_img/' . $airline->picture)
                                    : asset('storage/airline_img/Upload.jpg');
                        @endphp

                        <div class="d-flex justify-content-center align-items-center flex-column">
                            <div
                                class="logo-container position-relative w-150px symbol symbol-120px symbol-lg-130px flex-column">
                                <!-- Main Image -->
                                <img id="secondImagePreview" class="logo-img w-100 h-100" src="{{ $imagePath }}"
                                    alt="Airline Logo" onclick="document.getElementById('secondFileInput').click();">

                                <!-- Hover Overlay -->
                                <div class="logo-overlay d-flex justify-content-center align-items-center">
                                    <!-- Upload Button -->
                                    <button type="button"
                                        class="btn btn-sm btn-icon btn-primary rounded-circle me-1 upload-btn"
                                        onclick="document.getElementById('secondFileInput').click();"
                                        data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-trigger="hover"
                                        title="Upload Logo">
                                        <i class="bi bi-upload fs-4"></i>
                                    </button>

                                    <!-- Remove Button -->
                                    @if (!empty($airline->picture) && file_exists(public_path('storage/airline_img/' . $airline->picture)))
                                        <button type="button"
                                            class="btn btn-sm btn-icon btn-danger rounded-circle remove-btn"
                                            id="delImage" data-user-id="{{ $id }}" data-bs-toggle="tooltip"
                                            data-bs-placement="bottom" data-bs-trigger="hover" title="Remove Logo">
                                            <i class="bi bi-trash fs-4"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <input type="file" name="profile" id="secondFileInput" style="display: none;"
                                accept="image/*" />
                        </div>
                    </div>

                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <div class="col">
                                <label class="h-25px text-center BlueBg text-white py-1 mb-0 d-block"
                                    id="icao_label">ICAO</label>
                            </div>
                            <div class="col">
                                <label class="h-25px text-center BlueBg text-white py-1 mb-0 d-block"
                                    id="iata_label">IATA</label>
                            </div>
                            <div class="col">
                                <label class="h-25px text-center BlueBg text-white py-1 mb-0 d-block"
                                    id="iata_form_label">IATA Form</label>
                            </div>
                            <div class="col" id="callsign_col">
                                <label class="h-25px text-center BlueBg text-white py-1 mb-0 d-block min-w-125px"
                                    id="callsign_label">Callsign</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="text" class="input rounded-0 text-center bg-light py-1 mt-n2 h-25px"
                                    name="icao" id="icao_data" maxlength="3" value="{{ $airline_code->icao }}">
                            </div>
                            <div class="col">
                                <input type="text" class="input rounded-0 text-center bg-light py-1 mt-n2 h-25px"
                                    name="iata" id="iata_data" maxlength="4" value="{{ $airline_code->iata }}">
                            </div>
                            <div class="col">
                                <input type="text" class="input rounded-0 text-center bg-light py-1 mt-n2 h-25px"
                                    name="iata_form" id="iata_form" value="{{ $airline_code->iata_form }}">
                            </div>
                            <div class="col" id="callsign_col_input">
                                <input type="text"
                                    class="input rounded-0 text-center bg-light py-1 mt-n2 h-25px min-w-125px"
                                    name="callsign" id="callsign_data" value="{{ $airline_code->callsign }}"
                                    oninput="adjustWidth()">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-sm-6">
                        @can('Airline Setting')
                            @if ($mode === 'edit')
                                <a href="{{ url('/airline_setting/' . $airline->id) }}" target="_blank"
                                    class="btn BlueBg text-white rounded setting py-1 px-3 d-flex float-end"><svg
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-25px w-25px">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg> Settings
                                </a>
                            @endif
                        @endCan
                    </div>
                </div>

                <div class="navigation mt-5 border-bottom-0">
                    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                        @can('Airline Detail General View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 active"
                                    data-bs-toggle="tab" href="#tabgeneral" aria-selected="false" role="tab"
                                    tabindex="-1">General</a>
                            </li>
                        @endCan
                        @can('Airline Detail SLA View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="sla" href="#tabsla" aria-selected="true"
                                    role="tab">SLA</a>
                            </li>
                        @endCan

                        @can('Airline Detail FHR View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="clickFhr" href="#tabfhr" aria-selected="false"
                                    role="tab" tabindex="-1">FHR</a>
                            </li>
                        @endCan
                        @can('Airline Detail Licence Approval View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="licenseApprovalTab" href="#tablicapproval"
                                    aria-selected="false" role="tab" tabindex="-1">
                                    Licenses Approvals
                                </a>
                            </li>
                        @endCan

                        @can('Airline Detail Approved Staff View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="approvedStaffTab" href="#appstaff" role="tab"
                                    tabindex="-1">Approved Staff</a>
                            </li>
                        @endCan

                        @can('Airline Detail Aircraft View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="aircraft" href="#tabaircraft" aria-selected="false"
                                    role="tab">Aircraft</a>
                            </li>
                        @endCan
                        @can('Airline Detail Delay Codes View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="delcode" href="#tabdc" aria-selected="false"
                                    tabindex="-1" role="tab">Delay Codes</a>
                            </li>
                        @endCan

                        @can('Airline Detail Flight Numbers View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="flnum" href="#tabflightno" aria-selected="false"
                                    tabindex="-1" role="tab">Flight Numbers</a>
                            </li>
                        @endCan

                        @can('Airline Detail Flight Schedule View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" id="scheduleTab" href="#tabschedule" aria-selected="false" tabindex="-1"
                                    role="tab">Schedule</a>
                            </li>
                        @endCan

                        @can('Airline Detail Library View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 libraryTab"
                                    href="{{ url('/airline-library/' . $airlineId) }}" aria-selected="false"
                                    target="_blank" tabindex="-1">Library</a>
                            </li>
                        @endCan

                        @can('Airline Detail Contact View')
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                                    data-bs-toggle="tab" href="#tabContact" aria-selected="false" tabindex="-1"
                                    role="tab">Contact</a>
                            </li>
                        @endCan
                    </ul>

                </div>
                <div class="row px-2 align-items-center mt-md-1">
                    <div class="tab-content pe-0" id="">
                        @can('Airline Detail General View')
                            <div class="tab-pane fade active show" id="tabgeneral" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_general')
                            </div>
                        @endcan

                        @can('Airline Detail SLA View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabsla" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_sla')
                            </div>
                        @endcan

                        @can('Airline Detail FHR View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabfhr" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_fhr')
                            </div>
                        @endcan

                        @can('Airline Detail Licence Approval View')
                            <div class="tab-pane fade airlineDetailsTable" id="tablicapproval" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_approval')
                            </div>
                        @endcan

                        @can('Airline Detail Approved Staff View')
                            <div class="tab-pane fade airlineDetailsTable" id="appstaff" role="tabpanel"
                                aria-labelledby="approvedStaffTab">
                                @include('pages.apps.airlines.partials.airline.airline_approved_staff')
                            </div>
                        @endcan

                        @can('Airline Detail Aircraft View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabaircraft" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_aircraft')
                            </div>
                        @endcan

                        @can('Airline Detail Delay Codes View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabdc" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_delaycodes')
                            </div>
                        @endcan

                        @can('Airline Detail Flight Numbers View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabflightno" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_flight_numbers')
                            </div>
                        @endcan

                        @can('Airline Detail Flight Schedule View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabschedule" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_schedule')
                            </div>
                        @endcan

                        @can('Airline Detail Contact View')
                            <div class="tab-pane fade airlineDetailsTable" id="tabContact" role="tabpanel"
                                aria-labelledby="flightsTab-tab">
                                @include('pages.apps.airlines.partials.airline.airline_contact')
                            </div>
                        @endcan

                    </div>
                </div>
            </div>
        </div>
    </div>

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
                        <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
                    </div>
                    <div id="editor-preview" style="flex: 1; text-align: center; margin-left: 20px;">
                        <img id="cropped-preview" src="" alt="Cropped Image Preview"
                            style="max-width: 100%; border: 1px solid #ccc;">
                    </div>
                </div>
                <div class="modal-footer py-3">
                    <div class="button-container">
                        <div class="row">
                            <div class="col-9">
                                <button class="submitButton w-95px" type="button" id="zoom-in">Zoom
                                    In</button>
                                <button class="submitButton w-95px" type="button" id="move-up">Move
                                    Up</button>
                                <button class="submitButton w-95px" type="button" id="move-right">Move
                                    Right</button>
                                <button class="submitButton w-95px" type="button" id="rotate-right">Rotate
                                    Right</button>
                                <button class="submitButton w-95px text-nowrap" type="button" id="scale-x">Flip
                                    Horizontal</button>
                                <button class="submitButton w-95px" type="button" id="zoom-out">Zoom
                                    Out</button>
                                <button class="submitButton w-95px" type="button" id="move-down">Move
                                    Down</button>
                                <button class="submitButton w-95px" type="button" id="move-left">Move
                                    Left</button>
                                <button class="submitButton w-95px" type="button" id="rotate-left">Rotate
                                    Left</button>
                                <button class="submitButton w-95px" type="button" id="scale-y">Flip
                                    Vertical</button>
                            </div>
                            <div class="col-3 d-flex">
                                <button class="submitButton submitButton-red ms-0" type="button"
                                    id="reset">Reset</button>
                                <button class="submitButton submitButton-green w-90px me-0" type="button"
                                    id="save-button">Save Image</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/custom/moment/moment.min.js') }}"></script>
        <script src="{{ asset('assets/js/custom/moment/moment-timezone-with-data.min.js') }}"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const allTabs = document.querySelectorAll('.flightwatchTab');

                    // Set a loading flag
                    let isPageReady = false;

                    // Intercept all tab clicks
                    allTabs.forEach(tab => {
                        tab.addEventListener('click', function (e) {
                            if (!isPageReady) {
                                e.preventDefault();
                                e.stopPropagation();
                                return false;
                            }
                        });
                    });

                    // Wait for full page load
                    window.addEventListener('load', function () {
                        isPageReady = true;

                        // Optional: remove dimming once ready
                        allTabs.forEach(tab => {
                            tab.style.opacity = '1';
                            tab.style.cursor = 'pointer';
                        });
                    });

                    // Optional: Dim tabs initially
                    allTabs.forEach(tab => {
                        tab.style.opacity = '0.5';
                        tab.style.cursor = 'not-allowed';
                    });
                });
            </script>




            <script>
            $(document).ready(function() {
                $('#icao_data').on('input', function() {
                    let cleanVal = $(this).val().replace(/[^A-Za-z]/g, '').toUpperCase();
                    $(this).val(cleanVal.substring(0, 3));
                });

                $('#iata_data').on('input', function() {
                    let cleanVal = $(this).val().replace(/[^A-Za-z0-9]/g, '').toUpperCase();
                    $(this).val(cleanVal.substring(0, 2));
                });

                $(document).on('click', '#delImage', function(e) {
                    e.preventDefault(); // Prevent default form submission or behavior

                    // Get the airline ID from the button's data attribute
                    var airlineId = $(this).data('user-id');
                    console.log(airlineId); // You can use this to check if the airline ID is correct

                    if (confirm('Are you sure you want to delete this image?')) {
                        $.ajax({
                            url: '/airline/delete-image/' + airlineId, // Use the airline ID in the URL
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr(
                                    'content'), // Include the CSRF token
                            },
                            success: function(response) {
                                if (response.success) {
                                    // Change the image to the default one
                                    $('#secondImagePreview').attr('src',
                                        '/storage/airline_img/Upload.jpg');
                                    $('#flash-message-container').html(response.flasher);

                                    // Optionally, reload the page after 3 seconds
                                    setTimeout(function() {
                                        location.reload();
                                    }, 3000);
                                } else {
                                    alert(response.message); // Show error message
                                }
                            },
                            error: function(xhr) {
                                alert('Error: ' + xhr.responseText); // Show error details
                            }
                        });
                    }
                });
            });

            function adjustCallsignWidth() {
                let input = document.getElementById("callsign_data");
                let label = document.getElementById("callsign_label");

                // Temporary span banakar width measure karna
                let span = document.createElement("span");
                span.style.visibility = "hidden";
                span.style.position = "absolute";
                span.style.whiteSpace = "nowrap";
                span.style.fontSize = window.getComputedStyle(input).fontSize;
                span.style.fontFamily = window.getComputedStyle(input).fontFamily;
                span.textContent = input.value || "Callsign"; // Default text agar input empty ho

                document.body.appendChild(span);
                let textWidth = span.offsetWidth + 20; // Extra padding ke liye
                document.body.removeChild(span);

                // Input aur Label dono ka width ek sath adjust karna
                input.style.width = textWidth + "px";
                label.style.width = textWidth + "px";
            }

            document.getElementById("callsign_data").addEventListener("input", adjustCallsignWidth);
            window.onload = adjustCallsignWidth;

            // Function to activate the tab if #libraryTab is present in the URL
            function activateTabBasedOnURL() {
                if (window.location.hash === '#libraryTab') {
                    $('.nav-link.libraryTab').tab('show');
                }
            }

            // Call the function on page load
            $(document).ready(function() {

                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

                activateTabBasedOnURL();
            });


            document.addEventListener('DOMContentLoaded', function() {
                const fileInput = document.getElementById('secondFileInput');
                const imagePreview = document.getElementById('secondImagePreview');
                const imageToEdit = document.getElementById('image-to-edit');
                const saveButton = document.getElementById('save-button');
                const croppedPreview = document.getElementById('cropped-preview');
                let cropper;
                let imageSaved = false;

                function openModalWithCropper(imageSrc) {
                    imageToEdit.src = imageSrc;
                    $('#imageEditorModal').modal('show');

                    $('#imageEditorModal').on('shown.bs.modal', function() {
                        if (cropper) {
                            cropper.destroy();
                        }

                        cropper = new Cropper(imageToEdit, {
                            aspectRatio: NaN,
                            viewMode: 0,
                            autoCropArea: 1,
                            scalable: true,
                            zoomable: true,
                            movable: true,
                            rotatable: true,
                            responsive: true,
                            crop: function() {
                                updatePreview();
                            }
                        });



                        attachButtonListeners();
                    });
                }

                function updatePreview() {
                    if (cropper) {
                        const canvas = cropper.getCroppedCanvas({
                            width: 150,
                            height: 150
                        });
                        const dataURL = canvas.toDataURL('image/png');
                        croppedPreview.src = dataURL;
                    }
                }

                fileInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file) {
                        imageSaved = false;
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            openModalWithCropper(e.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                saveButton.addEventListener('click', function() {
                    if (cropper) {
                        const canvas = cropper.getCroppedCanvas({
                            width: 800,
                            height: 800
                        });
                        canvas.toBlob(function(blob) {
                            const formData = new FormData();
                            formData.append('logo', blob, 'logo.png'); // Send the cropped image
                            formData.append('airline_id', '{{ $id }}'); // Add the airline ID
                            console.log('FormData: ', formData);

                            fetch('{{ route('admin.airline-settings.store') }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        imagePreview.src = data
                                            .imagePath; // Update the image preview
                                        imageSaved = true;
                                        $('#imageEditorModal').modal('hide');
                                        $.get('/get-flash-message', function(flasherHtml) {
                                            $('#flash-message-container').html(
                                                flasherHtml
                                            ); // Replace the flash message container content
                                        });
                                        setTimeout(function() {
                                            location.reload();
                                        }, 3000);
                                    } else {
                                        alert(data.error); // Show error if any
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                });

                            cropper.destroy();
                            cropper = null;
                        });
                    }
                });
                $('#imageEditorModal').on('hidden.bs.modal', function() {
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }

                    if (!imageSaved) {
                        fileInput.value = '';
                        imagePreview.src = originalImageSrc; // Reset to original image if no save
                    }
                });


                function attachButtonListeners() {
                    // Event listeners for button functionalities
                    document.getElementById('rotate-left').addEventListener('click', function() {
                        if (cropper) cropper.rotate(-90); // Rotate 90 degrees left
                    });

                    document.getElementById('rotate-right').addEventListener('click', function() {
                        if (cropper) cropper.rotate(90); // Rotate 90 degrees right
                    });

                    document.getElementById('zoom-in').addEventListener('click', function() {
                        if (cropper) cropper.zoom(0.1); // Zoom in
                    });

                    document.getElementById('zoom-out').addEventListener('click', function() {
                        if (cropper) cropper.zoom(-0.1); // Zoom out
                    });

                    document.getElementById('move-left').addEventListener('click', function() {
                        if (cropper) cropper.move(-10, 0); // Move left
                    });

                    document.getElementById('move-right').addEventListener('click', function() {
                        if (cropper) cropper.move(10, 0); // Move right
                    });

                    document.getElementById('move-up').addEventListener('click', function() {
                        if (cropper) cropper.move(0, -10); // Move up
                    });

                    document.getElementById('move-down').addEventListener('click', function() {
                        if (cropper) cropper.move(0, 10); // Move down
                    });

                    document.getElementById('scale-x').addEventListener('click', function() {
                        if (cropper) {
                            const scaleX = cropper.getData().scaleX * -1;
                            cropper.scaleX(scaleX); // Flip horizontally
                        }
                    });

                    document.getElementById('scale-y').addEventListener('click', function() {
                        if (cropper) {
                            const scaleY = cropper.getData().scaleY * -1;
                            cropper.scaleY(scaleY); // Flip vertically
                        }
                    });

                    document.getElementById('reset').addEventListener('click', function() {
                        if (cropper) cropper.reset(); // Reset to original state
                    });
                }

                $('#imageEditorModal').on('hidden.bs.modal', function() {
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }

                    if (!imageSaved) {
                        fileInput.value = '';
                        imagePreview.src = '/path/to/default-image.png'; // Reset to default image if no save.
                    }
                });
            });

            /*document.addEventListener('DOMContentLoaded', () => {
                const tabElement = document.getElementById('approvedStaffTab');
                const tabPane = document.getElementById('appstaff');
                const currentUrl = window.location.href;

                // Check if #appstaff is already in the URL
                if (currentUrl.includes('#appstaff')) {
                    activateTab(tabElement, tabPane);
                }

                // Add click event listener to the tab
                tabElement.addEventListener('click', (event) => {
                    event.preventDefault(); // Prevent the default behavior

                    if (!currentUrl.includes('#appstaff')) {
                        window.location.href += '#appstaff'; // Append #appstaff to the URL
                    }
                    activateTab(tabElement, tabPane); // Activate the tab and pane
                });
            });*/

            // Function to activate the tab and its pane
            function activateTab(tabElement, tabPane) {
                const allTabs = document.querySelectorAll('.nav-link');
                const allTabPanes = document.querySelectorAll('.tab-pane');

                // Remove 'active' and 'show' classes from all tabs and panes
                allTabs.forEach(tab => tab.classList.remove('active'));
                allTabPanes.forEach(pane => pane.classList.remove('active', 'show'));

                // Add 'active' to the clicked tab and 'active show' to the corresponding pane
                tabElement.classList.add('active');
                tabPane.classList.add('active', 'show');
            }
        </script>
    @endpush
</x-default-layout>
