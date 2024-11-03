<x-default-layout>
    @section('title')
        Airlines Details
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.css">

        <style>
            .steps [aria-current] {
                display: flex;
            }
        </style>
    @endpush

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airlines</a></li>
                @php
                    $id = request('id');

                    $GLOBALS['airline'] = $airlines->where('id', $id)->first();

                    $airlineName = $GLOBALS['airline']->name;
                @endphp


                @if ($airlineName)
                    <li><a href="#">{{ $airlineName }}</a></li>
                @endif
            </ul>
        </div>
    </div>


    <div class="card mt-5">
        <div class="card-body">
            <div class="main">
                <div class="row justify-content-between">
                    <div class="col-lg-2 col-sm-6">
                        @php
                            $id = request('id');
                            $GLOBALS['airline'] = $airlines->where('id', $id)->first();
                            $imagePath = $GLOBALS['airline']
                                ? asset('storage/airline_img/' . $GLOBALS['airline']->picture)
                                : null;
                        @endphp

                        <!-- @if ($imagePath)
                            <img class="logo-img w-125px" src="{{ $imagePath }}" alt="">
                        @endif -->
                        <div class="my-3 d-flex justify-content-center align-items-center">
                            <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                                @if ($imagePath)
                                <img id="secondImagePreview" class="logo-img w-100 uploadBtn"
                                    onclick="document.getElementById('secondFileInput').click();"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    data-bs-custom-class="custom-tooltip"
                                    data-bs-title="Click here to upload image"
                                    src="{{ $imagePath }}" alt="Uploaded Image">
                                @else
                                <img id="secondImagePreview" class="logo-img w-100 uploadBtn"
                                    onclick="document.getElementById('secondFileInput').click();"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    data-bs-custom-class="custom-tooltip"
                                    data-bs-title="Click here to upload image"
                                    src="/path/to/default-image.png" alt="Default Image">
                                @endif

                                <input type="file" name="profile" id="secondFileInput" style="display: none;" />
                            </div>
                        </div>
                    </div>

                    <div id="imageEditorModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="imageEditorModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header darkbluebg text-white py-0 px-2">
                                    <h5 class="modal-title fs-6 text-white fw-light" id="imageEditorModalLabel">
                                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                        Edit Image
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div id="editor-container" style="flex: 2;">
                                        <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
                                    </div>
                                    <div id="editor-preview" style="flex: 1; text-align: center; margin-left: 20px;">
                                        <img id="cropped-preview" src="" alt="Cropped Image Preview" style="max-width: 100%; border: 1px solid #ccc;">
                                    </div>
                                </div>
                                <div class="modal-footer py-3">
                                    <div class="button-container">
                                        <div class="row">
                                            <div class="col-9">
                                                <button class="submitButton w-95px" type="button" id="zoom-in">Zoom In</button>
                                                <button class="submitButton w-95px" type="button" id="move-up">Move Up</button>
                                                <button class="submitButton w-95px" type="button" id="move-right">Move Right</button>
                                                <button class="submitButton w-95px" type="button" id="rotate-right">Rotate Right</button>
                                                <button class="submitButton w-95px text-nowrap" type="button" id="scale-x">Flip Horizontal</button>
                                                <button class="submitButton w-95px" type="button" id="zoom-out">Zoom Out</button>
                                                <button class="submitButton w-95px" type="button" id="move-down">Move Down</button>
                                                <button class="submitButton w-95px" type="button" id="move-left">Move Left</button>
                                                <button class="submitButton w-95px" type="button" id="rotate-left">Rotate Left</button>
                                                <button class="submitButton w-95px" type="button" id="scale-y">Flip Vertical</button>
                                            </div>
                                            <div class="col-3 d-flex">
                                                <button class="submitButton submitButton-red ms-0" type="button" id="reset">Reset</button>
                                                <button class="submitButton submitButton-green w-90px me-0" type="button" id="save-button">Save Image</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <div class="col">
                                <label class="h-25px w-100 text-center BlueBg text-white ms-2 py-1 mb-0">ICAO</label>
                            </div>
                            <div class="col">
                                <label class="h-25px w-100 text-center BlueBg text-white ms-2 py-1 mb-0">IATA</label>
                            </div>
                            <div class="col">
                                <label class="h-25px w-100 text-center BlueBg text-white ms-2 py-1 mb-0">IATA
                                    Form</label>
                            </div>
                            <div class="col">
                                <label
                                    class="h-25px w-100 text-center BlueBg text-white ms-2 py-1 mb-0">Callsign</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="text"
                                    class="input rounded-0 text-center bg-light py-1 ms-2 mt-n2 h-25px" name="icao"
                                    id="icao_data" maxlength="3" value="{{ $airline_code->icao }}">
                            </div>
                            <div class="col">
                                <input type="text"
                                    class="input rounded-0 text-center bg-light py-1 ms-2 mt-n2 h-25px" name="iata"
                                    id="iata_data" maxlength="4" value="{{ $airline_code->iata }}">
                            </div>
                            <div class="col">
                                <input type="text"
                                    class="input rounded-0 text-center bg-light py-1 ms-2 mt-n2 h-25px" name="iata_form" id="iata_form"
                                    value="{{ $airline_code->iata_form }}">
                            </div>
                            <div class="col">
                                 <input type="text"
                                    class="input rounded-0 text-center bg-light py-1 ms-2 mt-n2 h-25px" name="callsign"
                                    id="callsign_data" value="{{ $airline_code->callsign }}">
                            </div>
                        </div>
                    </div>
                    @if ($mode === 'edit')
                        <div class="col-lg-2 col-sm-6">
                            <a href="{{ url('/airline_setting/' . $airline->id) }}"
                                class="btn BlueBg text-white rounded setting py-1 px-3 mt-5 d-flex float-end"><svg
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="w-6 h-6 h-25px w-25px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg> Settings
                            </a>
                        </div>
                    @endif
                </div>
                <div class="navigation mt-5 border-bottom-0">

                    <ul class="nav nav-tabs nav-line-tabs hidden-md-u justify-content-between" role="tablist">
                        <div class="mx-0 d-flex">

                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                                data-bs-toggle="tab" href="#tabgeneral" aria-selected="false" role="tab"
                                tabindex="-1">General</a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                                data-bs-toggle="tab" id="sla" href="#tabsla" aria-selected="true"
                                role="tab">SLA</a>
                            </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                                data-bs-toggle="tab" href="#tabfhr" aria-selected="false" role="tab"
                                tabindex="-1">FHR</a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0" data-bs-toggle="tab" id="licenseApprovalTab" href="#tablicapproval" aria-selected="false" role="tab"
                                tabindex="-1">
                                Licenses Approvals
                            </a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" href="#appstaff" aria-selected="false" role="tab"
                                tabindex="-1">Approved Staff</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" id="aircraft" href="#tabaircraft" aria-selected="false"
                            role="tab">Aircraft</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" id="delcode" href="#tabdc" aria-selected="false"
                            tabindex="-1" role="tab">Delay Codes</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" id="flnum" href="#tabflightno" aria-selected="false"
                            tabindex="-1" role="tab">Flight Numbers</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" href="#tabschedule" aria-selected="false" tabindex="-1"
                            role="tab">Schedule</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 libraryTab"
                                data-bs-toggle="tab" href="#tablibrary" aria-selected="false" tabindex="-1"
                                role="tab">Library</a>
                        </li>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                            data-bs-toggle="tab" href="#tabContact" aria-selected="false" tabindex="-1"
                            role="tab">Contact</a>
                        </li>
                    </div>
                    @if ($mode === 'edit')

                        <button type="submit" create="" id="btnGeneral" class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 float-end me-0">Save Changes <i class="fa-save fa-solid"></i></button>
                    @endif
                    </ul>

                </div>
                <div class="row px-2 align-items-center mt-md-1">
                    <div class="tab-content pe-0" id="">
                        <div class="tab-pane fade active show" id="tabgeneral" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_general')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabsla" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_sla')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabfhr" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_fhr')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tablicapproval" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_approval')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="appstaff" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_approved_staff')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabflightno" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_flight_numbers')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabaircraft" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_aircraft')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabdc" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_delaycodes')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabschedule" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_schedule')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tablibrary" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_library')
                        </div>
                        <div class="tab-pane fade airlineDetailsTable" id="tabContact" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            @include('pages.apps.airlines.partials.airline.airline_contact')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="create-modal-form">
                <div class="modal-content" style="background: #F4F6FC;">
                    <div class="modal-header"
                        style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                        <h5 class="modal-title" id="toddlersLabel"
                            style="width: 39%;color: white;font-size: 14px;font-weight: 100 !important;white-space: nowrap;">
                            <img src="{{ image('assets/media/modal-icon.png') }}"
                                style="width: 9%;padding: 0px 2px 3px 2px;">
                            Add New Aircraft
                        </h5>

                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
                            style="color: white;background: #f30012;border: none;border-radius: 100%;width: 25px;height: 25px;">
                            <span aria-hidden="true"
                                style="font-size: 22px;position: relative;top: -6px;left:-2px">×</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C
                                    Registration</label>


                                <input type="text" name="registration" style="width:55%;border: none;">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C
                                    Type</label>



                                <select type="text" style="width:55%;border: none;height: 22px;"
                                    name="type"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Sub
                                    Fleet</label>



                                <select type="text" style="width:55%;border: none;height: 22px;"
                                    name="subfleet"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airline</label>


                                <select type="text" style="width:55%;border: none;height: 22px;"
                                    name="airline"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Engine</label>


                                <select type="text" style="width:55%;border: none;height: 22px;"
                                    name="engine"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Cons.
                                    Number MSN</label>


                                <input type="text" style="width:55%;border: none;" name="msn">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Line
                                    Number</label>


                                <input type="text" style="width:55%;border: none;" name="linenumber">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">First
                                    Flight</label>


                                <input type="text" style="width:55%;border: none;" name="firstflight">
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airframe
                                    Status</label>



                                <select type="text" style="width:55%;border: none;height: 22px;"
                                    name="airframe"></select>
                            </div>
                            <div class="col-sm-12">
                                <label
                                    style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Config</label>



                                <label style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">F</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">C</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">W</label><input
                                    type="text" style="width: 7%;border: none;"><label
                                    style="padding: 0px 0px 0px 10px;width: 6%;text-align: left;">Y</label><input
                                    type="text" style="width: 7%;border: none;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="" id="submitForm"
                            style="float: inline-end;color: white;background: green;border: none;padding: 2px 16px;">Add</button>
                        <button type="button" class=""
                            style="float: inline-end;color: white;background: #004fc4;border: none;padding: 2px 16px;">Back</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editflightnumbermodal" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="background: #F4F6FC;">
                <div class="modal-header"
                    style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                    <h5 class="modal-title" id="toddlersLabel"
                        style="width: 39%;color: white;font-size: 14px;font-weight: 100 !important;white-space: nowrap;">
                        <img src="{{ image('assets/media/modal-icon.png') }}"
                            style="width: 9%;padding: 0px 2px 3px 2px;">
                        Edit Flight Number
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="color: white;background: #f30012;border: none;border-radius: 100%;width: 25px;height: 25px;">
                        <span aria-hidden="true"
                            style="font-size: 22px;position: relative;top: -6px;left:-2px">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="row">

                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Flight Type</label>


                            <select type="text" style="width:55%;border: none;height: 22px;"></select>
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Airline</label>



                            <select type="text" style="width:55%;border: none;height: 22px;">
                                <option>Aer Lingus (EIN)</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Flight Number</label>



                            <input type="text" style="width:55%;border: none;" value="656">
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                ATC C/S</label>



                            <input type="text" style="width:55%;border: none;">
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Departure Airport</label>


                            <select type="text" style="width:55%;border: none;height: 22px;">
                                <option>EIDW</option>
                            </select>
                        </div>

                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Arrival Airport</label>


                            <select type="text" style="width:55%;border: none;height: 22px;">
                                <option>EDDF</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Direction</label>


                            <select type="text" style="width:55%;border: none;height: 22px;">
                                <option>Inbound</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Duration (mins)</label>


                            <input type="time" style="width:55%;border: none;">
                        </div>
                        <div class="col-sm-12">
                            <label
                                style="margin-left:6%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">
                                Distance (km)<span style="color:red">*</span></label>


                            <input type="text" style="width:55%;border: none;height: 22px;" value="1085.43">
                        </div>
                        <div class="col-sm-12">
                            <p style="margin-left:6%;font-size: 0.66rem;color: red;">*Note that the
                                distance is calculated based on latitude and longitude points at
                                airports and may not be precised</p>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class=""
                        style="float: inline-end;color: white;background: green;border: none;padding: 2px 16px;">Save
                        Changes</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.js"></script>

        {{-- <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script> --}}

        <script>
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
                        viewMode: 1,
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

                        fetch('{{ route("admin.airline-settings.store") }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    imagePreview.src = data.imagePath; // Update the image preview
                                    imageSaved = true;
                                    $('#imageEditorModal').modal('hide');
                                    $.get('/get-flash-message', function(flasherHtml) {
                                        $('#flash-message-container').html(flasherHtml); // Replace the flash message container content
                                    });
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
        </script>
    @endpush
</x-default-layout>
