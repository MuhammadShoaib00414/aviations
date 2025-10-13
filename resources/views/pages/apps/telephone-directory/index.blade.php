<x-default-layout>
    @section('title')
        Telephone Directory
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <style>
        .airline-option,
        .airport-option {
            font-size: 11px;
        }

        .airline-option span,
        .airport-option span {
            display: inline-block;
        }

        .airline-option span.airline-option-iata {
            width: 20px;
        }

        .airline-option span.airline-option-icao {
            width: 30px;
        }

        .airport-option span.airport-option-iata {
            width: 20px;
        }

        .airport-option span.airport-option-icao {
            width: 30px;
        }

        input.error {
            border: 2px solid red;
            /* Red border */
            background-color: #fdd;
            /* Light red background */
        }

        .iti {
            width: 100%;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Telephone Directory</a></li>
            </ul>
        </div>
    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Telephone Directory Airline View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                        href="#AirlineTab" data-bs-toggle="tab" role="tab">
                        Airline
                    </a>

                </li>
            @endcan

            @can('Airport View')
                <li class="nav-item-inner px-0 ms-2" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="#AirportTab" data-bs-toggle="tab" role="tab">
                        Airport
                    </a>
                </li>
            @endcan
            @can('Vendor / Suppliers View')
                <li class="nav-item-inner px-0 ms-2" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="#VendorsTAb" data-bs-toggle="tab" role="tab">
                        Vendors/Suppliers
                    </a>
                </li>
            @endcan

            @can('Staff View')
                <li class="nav-item-inner px-0 ms-2" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="#StaffTAb" data-bs-toggle="tab" role="tab">
                        Staff
                    </a>
                </li>
            @endcan


            {{-- <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                    href="{{ route('admin.telephone-directory-all') }}">
                    All
                </a>
            </li> --}}
        </ul>
    </div>
    <div class="tab-content mt-3">
        @can('Telephone Directory Airline View')
            <div class="tab-pane fade show active tableStandard" id="AirlineTab" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    @can('Telephone Directory Airline Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                            data-bs-target="#addairlineNum" fdprocessedid="595jpq">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Airline Number
                        </button>
                    @endcan
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="airlineTelephoneTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Airline </th>
                                <th class="text-center align-middle text-nowrap px-2">IATA</th>
                                <th class="text-center align-middle text-nowrap px-5">Location</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Phone</th>
                                <th class="text-center align-middle text-nowrap px-5">Email</th>
                                <th class="text-center align-middle text-nowrap px-5">Sita</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>

            </div>
        @endcan

        @can('Airport View')
            <div class="tab-pane fade tableStandard" id="AirportTab" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    @can('Airport Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                            data-bs-target="#addairportNum" id="addairportNumButton">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Airport Number
                        </button>
                    @endcan

                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="airportTelephoneTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">IATA</th>
                                <th class="text-center align-middle text-nowrap px-5">Airport</th>
                                <th class="text-center align-middle text-nowrap px-5">Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Phone</th>
                                <th class="text-center align-middle text-nowrap px-5">Email</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

        @can('Vendor / Suppliers View')
            <div class="tab-pane fade tableStandard" id="VendorsTAb" role="tabpanel" aria-labelledby="flightsTab-tab">

                @can('Vendor / Suppliers Create')
                    <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                            data-bs-target="#addsupplier" id="addSupplierNumButton">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Supplier Number
                        </button>
                    </div>
                @endcan

                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="supplierTelephoneTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Company Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Location</th>
                                <th class="text-center align-middle text-nowrap px-5">Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Phone</th>
                                <th class="text-center align-middle text-nowrap px-5">Email</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        @endcan

        @can('Staff View')
            <div class="tab-pane fade tableStandard" id="StaffTAb" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    @can('Staff Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                            data-bs-target="#addstaffNum" fdprocessedid="595jpq">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Staff Number
                        </button>
                    @endcan

                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Location</th>
                                <th class="text-center align-middle text-nowrap px-5">Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Phone</th>
                                <th class="text-center align-middle text-nowrap px-5">Email</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        @endcan

    </div>
    <div class="modal fade" id="addairlineNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitle">
                            Add Airline Number
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addAirlineNumberForms">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="AirlineNum_Id" id="AirlineNumId">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="airline_id">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px"
                                        data-close-on-select="true" data-placeholder="Select airline"
                                        data-allow-clear="true" id="airline_id" name="airline_id">
                                        <option></option> <!-- Placeholder for "select one" behavior -->
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" class="airline-option"
                                                data-icao="{{ $airline->icao ?? 'X' }}"
                                                data-iata="{{ $airline->iata ?? 'X' }}"
                                                data-name="{{ $airline->name ?? 'X' }}">
                                                {{ $airline->iata ?? 'X' }} | {{ $airline->icao ?? 'X' }} |
                                                {{ $airline->name ?? 'X' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <input required type="text" name="contact_name" class="input rounded"
                                    id="contact_name">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Department</label>
                                <input required type="text" name="department_id" class="input rounded"
                                    id="departments">
                            </div>

                            {{-- <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Phone</label>
                                <input required type="tel" name="phone_number" class="input rounded">
                            </div> --}}
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Phone</label>
                                <input required type="tel" name="phone_number" id="phone"
                                    class="input rounded">
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Email</label>
                                <input required type="email" name="email" class="input rounded">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Airport</label>
                                <select autocomplete="off" class="input rounded h-25px" data-close-on-select="true"
                                    data-placeholder="Select airport" data-allow-clear="true" id="airport_ids"
                                    name="location">
                                    <option></option> <!-- Placeholder for "select one" behavior -->
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}" class="airport-option"
                                            data-iata="{{ $airport->iata_code ?? 'X' }}">
                                            {{ $airport->iata_code ?? 'X' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Sita</label>
                                <input required type="text" name="sita" class="input rounded">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                            id="btnSubmit">Save<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="addairportNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitleAirport">
                            Add Airport Number
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addAirportNumberForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <input type="hidden" name="AirportNum_Id" id="AirportNumber_id">
                                <label class="w-175px" for="airport_id">Airport</label>
                                <select autocomplete="off" class="input rounded h-25px" data-close-on-select="true"
                                    data-placeholder="Select airport" data-allow-clear="true" id="airport_id"
                                    name="airport_id">
                                    <option></option> <!-- Placeholder for "select one" behavior -->
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}" class="airport-option"
                                            data-iata="{{ $airport->iata_code ?? 'X' }}"
                                            data-icao="{{ $airport->icao_code ?? 'X' }}">
                                            {{ $airport->iata_code ?? 'X' }} | {{ $airport->icao_code ?? 'X' }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Location</label>
                                <input required type="text" name="location" class="input rounded" id="location">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Department</label>
                                <input required type="text" name="department_id" class="input rounded"
                                    id="department_id">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Phone</label>
                                <input required type="tel" name="phone_number" class="input rounded phonenew"
                                    id="phone_number">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Email</label>
                                <input required type="email" name="email" class="input rounded" id="email">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                            id="airportSubmitButton">Save<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addsupplier" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitleSupplier">
                            Add Supplier / Vendor Number
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addSupplierNumberForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex  mt-4">
                                <input type="hidden" name="SupplierNum_Id" id="SupplierNumber_id">
                                <label class="w-175px">Company Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="supplier" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex  mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="supplier_name" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex  mt-4">
                                <label class="w-175px">Location</label>
                                <div class="input-group">
                                    <input required="" type="text" name="location" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex  mt-4">
                                <label class="w-175px">Department</label>
                                <div class="input-group">
                                    <input required="" type="text" name="department_id" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex  mt-4">
                                <label class="w-175px">Phone</label>
                                <div class="input-group">
                                    <input required="" type="tel" name="phone_number" autocomplete="off"
                                        id="suuplierPhone" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex  mt-4">
                                <label class="w-175px">Email</label>
                                <div class="input-group">
                                    <input required="" type="text" name="email" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                            id="supplierSubmitButton">Save<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addstaffNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Staff Number
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Location</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Phone</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Email</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('input[type="tel"]').each(function() {
                    var id = $(this).attr('id');
                    if (id) { // Ensure ID is not empty or undefined
                        initializeIntlTelInput(id);
                    } else {
                        console.error("Telephone input field is missing an ID.");
                    }
                });

                function initializeIntlTelInput(id) {
                    var input = document.querySelector("#" + id);
                    if (input) {
                        if ($(input).hasClass("iti")) {
                            $(input).intlTelInput("destroy");
                        }

                        var initialCountry = "{{ strtolower($logo?->country_code) }}";
                        var iti = window.intlTelInput(input, {
                            initialCountry: initialCountry,
                            preferredCountries: ["de", "es"],
                            separateDialCode: true,
                            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
                        });

                        // Validation on blur
                        input.addEventListener("blur", function() {
                            if (!iti.isValidNumber()) {
                                alert("Invalid phone number for the selected country!");
                                input.classList.add("error");
                            } else {
                                input.classList.remove("error");
                            }
                        });

                        input.addEventListener("input", function() {
                            let formattedNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                            if (formattedNumber) {
                                input.value = formattedNumber;
                            }
                        });

                        $(input).data("iti", iti);
                    } else {
                        console.error("Phone input field with ID '" + id + "' not found in DOM.");
                    }
                }

                $('#airline_id').select2({
                    dropdownParent: $('#addairlineNum'),
                    placeholder: "Select Airline",
                    allowClear: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption
                });

                $('#airport_id').select2({
                    dropdownParent: $('#addairportNum'),
                    placeholder: "Select Airport",
                    allowClear: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportOption
                });
                $('#airport_ids').select2({
                    dropdownParent: $('#addairlineNum'),
                    placeholder: "Select Airport",
                    allowClear: true
                });


                function formatAirlineOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                    return $option;
                }

                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    var $option = $(
                        '<div class="airport-option">' +
                        '<span class="airport-option-iata w-30px">' + option.element.dataset.iata + '</span> | ' +
                        '<span class="airport-option-icao">' + (option.element.dataset.icao || ' ') + '</span>' +
                        '</div>'
                    );
                    return $option;
                }

                $('#addAirlineNumberForms').on('submit', function(e) {
                    e.preventDefault();
                    var AirlineNumId = $('#AirlineNumId').val();
                    const url = AirlineNumId ? `directory/airlines/${AirlineNumId}` :
                        '/telephone/directory/airlines/store';
                    const method = AirlineNumId ? 'PUT' : 'POST';
                    var formData = $(this).serialize();

                    $.ajax({
                        url: "/telephone/directory/airlines/store",
                        method: method,
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#addAirlineNumberForms').trigger('reset');
                                $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                                $('#addairlineNum').modal('hide');

                            } else {
                                alert('Error saving contacts.');
                            }
                        },
                        error: function(xhr) {
                            console.log('AJAX error:', xhr);
                            $('#flash-message-container').html(
                                'An error occurred. Please try again.');
                            alert('An error occurred. Please try again.');
                        }
                    });
                });

                $('#airlineTelephoneTable').DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    scrollX: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    ajax: {
                        url: '/telephone/directory/airlines/show',
                        type: 'GET',
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'airline_name',
                            name: 'airline_name'
                        },
                        {
                            data: 'airline_iata',
                            name: 'airline_iata'
                        },
                        {
                            data: 'location',
                            name: 'location'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'department_name',
                            name: 'department_name'
                        },
                        {
                            data: 'phone_number',
                            name: 'phone_number'
                        },
                        {
                            data: 'email',
                            name: 'email'
                        },
                        {
                            data: 'sita',
                            name: 'sita'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ],
                     "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                });

                $('#addairlineNum').on('hidden.bs.modal', function() {
                    $('#addEditModalTitle').text('Add New Number');
                    $('#addAirlineNumberForms')[0].reset();
                    $('#addAirlineNumberForms').attr('action', '/airlines/store');
                    $("input[name='_method']").remove(); // Remove the _method field
                });

                $('#airlineTelephoneTable').on('click', '.editAirlineTelephone', function() {
                    var AirlineNumId = $(this).data('id');
                    $.ajax({
                        url: `directory/airlines/${AirlineNumId}`,
                        type: 'GET',
                        success: function(response) {
                            console.log(response)
                            $("#btnSubmit").prop("disabled", false);
                            $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                            if (response.flasher) {
                                $('#flash-message-container').html(response.flasher);
                            }
                            $('#AirlineNumId').val(response.id); // Populate hidden input
                            $('select[name="airline_id"]').val(response.airline_id).trigger(
                                'change');
                            $('input[name="contact_name"]').val(response.name_department)
                            $('input[name="department_id"]').val(response.department)
                            $('select[name="location"]').val(response.airport_id).trigger(
                                'change');
                            $('input[name="phone_number"]').val(response.phone_no);
                            $('input[name="email"]').val(response.email);
                            $('input[name="sita"]').val(response.sita);
                            $('#addEditModalTitle').text('Edit Airline Number');
                        },
                        error: function(xhr) {
                            console.error('Error fetching details:', xhr);
                        }
                    });
                    $('#addairlineNum').modal('show');
                });

                $(document).on('click', '.deleteAirlineTelephone', function() {
                    var id = $(this).attr('data-id');
                    var url = $(this).attr('data-url');
                    var result = confirm("Are you sure you want to delete?");

                    if (result) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseJSON.message || error);
                                alert('Failed to delete. Please try again.');
                            }
                        });
                    }
                });

                // AirportCode
                $("#addAirportNumberForm").submit(function(event) {
                    event.preventDefault();

                    var airportForm = $("#addAirportNumberForm")[0];
                    var airportFormData = new FormData(airportForm);

                    $("#airportSubmitButton").prop("disabled", true);

                    const AirportNumber_id = $('#AirportNumber_id').val(); // Get the hidden field value

                    let url, method;

                    if (AirportNumber_id) { // If ID exists, update
                        url = `directory/airports/${AirportNumber_id}`;
                        method = 'PUT';
                        airportFormData.append('_method', 'PUT');
                    } else { // If ID does not exist, create new
                        url = 'directory/airports/store';
                        method = 'POST';
                    }

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: airportFormData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $('#addairportNum').modal('hide');
                            $('#airportTelephoneTable').DataTable().ajax.reload(null, false);
                            $("#airportSubmitButton").prop("disabled", false);

                            // Reset form and AirportNumber_id field to avoid overwriting
                            $('#addAirportNumberForm').trigger('reset');
                            $('#AirportNumber_id').val('');
                        },
                        error: function(xhr) {
                            console.error(xhr);
                        }
                    });
                });

                $('#airportTelephoneTable').DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    // scrollX: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    ajax: {
                        url: '/telephone/directory/airports/show',
                        type: 'GET',
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'airport_name',
                            name: 'airport_name'
                        }, // name
                        {
                            data: 'airport_iata',
                            name: 'airport_iata'
                        }, // IATA code
                        {
                            data: 'location_airport',
                            name: 'location_airport'
                        },
                        {
                            data: 'department_name_airport',
                            name: 'department_name_airport'
                        },
                        {
                            data: 'phone_number_airport',
                            name: 'phone_number_airport'
                        },
                        {
                            data: 'email_airport',
                            name: 'email_airport'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                $('#addairportNumButton').on('click', function() {
                    $('#addAirportNumberForm')[0].reset();
                    $('#addAirportNumberForm').attr('action', '/directory/airports/store');
                    $("input[name='_method']").remove();
                    $('#addEditModalTitleAirport').text('Add Airport Number');
                    $('#airport_id').val('').trigger('change.select2');

                });

                $('#airportTelephoneTable').on('click', '.editAirportTelephone', function() {
                    var AirportNumber_id = $(this).data('id');
                    $.ajax({
                        url: `directory/airports/${AirportNumber_id}`,
                        type: 'GET',
                        success: function(response) {
                            $("#airportSubmitButton").prop("disabled", false);
                            $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                            if (response.flasher) {
                                $('#flash-message-container').html(response.flasher);
                            }
                            $('#AirportNumber_id').val(response.id); // Populate hidden input
                            $('select[name="airport_id"]').val(response.airport_id).trigger(
                                'change');
                            $('input[name="department_id"]').val(response.department_id)
                            $('input[name="location"]').val(response.location);
                            $('input[name="phone_number"]').val(response.phone_number);
                            $('input[name="email"]').val(response.email);
                            $('#addEditModalTitleAirport').text('Edit Airport Number');
                        },
                        error: function(xhr) {
                            console.error('Error fetching details:', xhr);
                        }
                    });
                    $('#addairportNum').modal('show');
                });

                $(document).on('click', '.deleteAirportTelephone', function() {
                    var id = $(this).attr('data-id');
                    var url = $(this).attr('data-url');
                    var result = confirm("Are you sure you want to delete?");

                    if (result) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                $('#airportTelephoneTable').DataTable().ajax.reload(null, false);

                                // if (response.success) {
                                //     // setTimeout(function() {
                                //     //     location.reload();
                                //     // }, 1000);

                                // }
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseJSON.message || error);
                                alert('Failed to delete. Please try again.');
                            }
                        });
                    }
                });


                // Supllier
                $("#addSupplierNumberForm").submit(function(event) {
                    event.preventDefault();

                    var supplierForm = $("#addSupplierNumberForm")[0];
                    var supplierFormData = new FormData(supplierForm);

                    $("#supplierSubmitButton").prop("disabled", true);

                    const SupplierNumber_id = $('#SupplierNumber_id').val(); // Get the hidden field value

                    let url, method;

                    if (SupplierNumber_id) { // If ID exists, update
                        url = `directory/supplier/${SupplierNumber_id}`;
                        method = 'PUT';
                        supplierFormData.append('_method', 'PUT');
                    } else { // If ID does not exist, create new
                        url = 'directory/supplier/store';
                        method = 'POST';
                    }

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: supplierFormData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $('#addsupplier').modal('hide');
                            $('#supplierTelephoneTable').DataTable().ajax.reload(null, false);
                            $("#supplierSubmitButton").prop("disabled", false);

                            // Reset form and SupplierNumber_id field to avoid overwriting
                            $('#addSupplierNumberForm').trigger('reset');
                            $('#SupplierNumber_id').val('');
                        },
                        error: function(xhr) {
                            console.error(xhr);
                        }
                    });
                });

                $('#supplierTelephoneTable').DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    // scrollX: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    ajax: {
                        url: '/telephone/directory/supplier/show',
                        type: 'GET',
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'supplier',
                            name: 'supplier'
                        }, // name
                        {
                            data: 'supplier_name',
                            name: 'supplier_name'
                        }, // IATA code
                        {
                            data: 'location_supplier',
                            name: 'location_supplier'
                        },
                        {
                            data: 'department_name_supplier',
                            name: 'department_name_supplier'
                        },
                        {
                            data: 'phone_number_supplier',
                            name: 'phone_number_supplier'
                        },
                        {
                            data: 'email_supplier',
                            name: 'email_supplier'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                $('#addSupplierNumButton').on('click', function() {
                    $('#addSupplierNumberForm').attr('action', '/directory/supplier/store');
                    $('#addSupplierNumberForm')[0].reset();
                    $("input[name='_method']").remove();
                    $('#addEditModalTitleSupplier').text('Add Supplier Number');

                });

                $('#supplierTelephoneTable').on('click', '.editSupplierTelephone', function() {
                    var SupplierNumber_id = $(this).data('id');
                    $.ajax({
                        url: `directory/supplier/${SupplierNumber_id}`,
                        type: 'GET',
                        success: function(response) {
                            $("#supplierSubmitButton").prop("disabled", false);
                            $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                            if (response.flasher) {
                                $('#flash-message-container').html(response.flasher);
                            }
                            $('#SupplierNumber_id').val(response.id);
                            $('input[name="supplier"]').val(response.department_id)
                            $('input[name="supplier_name"]').val(response.department_id)
                            $('input[name="department_id"]').val(response.department_id)
                            $('input[name="location"]').val(response.location);
                            $('input[name="phone_number"]').val(response.phone_number);
                            $('input[name="email"]').val(response.email);
                            $('#addEditModalTitleSupplier').text('Edit Supplier Number');
                        },
                        error: function(xhr) {
                            console.error('Error fetching details:', xhr);
                        }
                    });
                    $('#addsupplier').modal('show');
                });

                $(document).on('click', '.deleteSupplierTelephone', function() {
                    var id = $(this).attr('data-id');
                    var url = $(this).attr('data-url');
                    var result = confirm("Are you sure you want to delete?");

                    if (result) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('#flash-message-container').html(response.flasher);
                                $('#supplierTelephoneTable').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseJSON.message || error);
                                alert('Failed to delete. Please try again.');
                            }
                        });
                    }
                });

            })
        </script>
    @endpush
</x-default-layout>
