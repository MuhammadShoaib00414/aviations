<x-default-layout>
    @section('title')
        Telephone Directory
    @endsection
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
            width: 27px;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-200px">Telephone Directory</a></li>
            </ul>
        </div>
    </div>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 {{ ($tab ?? '') === 'airlines' ? 'active' : '' }}"
                    href="{{ route('admin.telephone-directory-airlines') }}">
                    Airline
                </a>

            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0
                    {{ ($tab ?? '') === 'airports' ? 'active' : '' }}"
                    href="{{ route('admin.telephone-directory-airports') }}">
                    Airport
                </a>
            </li>
            {{-- <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0
                    {{ request()->is('admin.telephone/directory/suppliers') ? 'active' : '' }}"
                    href="{{ route('admin.telephone-directory-suppliers') }}">
                    Vendors/Suppliers
                </a>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0
                    {{ request()->is('admin.telephone/directory/staff') ? 'active' : '' }}"
                    href="{{ route('admin.telephone-directory-staff') }}">
                    Staff
                </a>
            </li> --}}
            {{-- <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    href="{{ route('admin.telephone-directory-all') }}">
                    All
                </a>
            </li> --}}
        </ul>
    </div>
    <div class="tab-content mt-3">
        @if (($tab ?? '') === 'airlines')
            <div class="tab-pane fade show active tableStandard" id="AirlineTab" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#addairlineNum" fdprocessedid="595jpq">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Airline Number
                    </button>
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="teleephoneTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Airline Name</th>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">IATA</th>
                                <th class="text-center align-middle text-nowrap px-5">Location</th>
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
        @elseif (($tab ?? '') === 'airport')
            <div class="tab-pane fade tableStandard" id="AirportTab" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#addairportNum" fdprocessedid="595jpq">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Airport Number
                    </button>
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-2 w-25px">IATA</th>
                                <th class="text-center align-middle text-nowrap px-5">Location</th>
                                <th class="text-center align-middle text-nowrap px-5">Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Phone</th>
                                <th class="text-center align-middle text-nowrap px-5">Email</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td> 1</td>
                                <td class="text-start">Dortmund Airport</td>
                                <td>DTM</td>
                                <td></td>
                                <td></td>
                                <td class="text-start">+49.231.9213-01</td>
                                <td>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end"
                                            fdprocessedid="s9avdq">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- @elseif ($tab === 'suppliers')
            <div class="tab-pane fade tableStandard" id="VendorsTAb" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#addsupplier" fdprocessedid="595jpq">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Supplier Number
                    </button>
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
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
        @elseif ($tab === 'staff')
            <div class="tab-pane fade tableStandard" id="StaffTAb" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#addstaffNum" fdprocessedid="595jpq">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add Staff Number
                    </button>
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
            </div> --}}
        @endif
    </div>
    <div class="modal fade" id="addairlineNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Airline Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addAirlineNumberForm">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="telephone_id" id="telephoneId">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Airline</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" data-control="select2"
                                        data-close-on-select="true" data-placeholder="Select Airline"
                                        data-allow-clear="true" id="airline_id" name="airline_id">
                                        <option value=""></option>
                                        @if (isset($airlines))
                                            @foreach ($airlines as $airline)
                                                <option value="{{ $airline->id }}">
                                                    {{ $airline->iata }} | {{ $airline->icao }} |
                                                    {{ $airline->name }}
                                                </option>
                                            @endforeach
                                        @else
                                            <p>No airlines available.</p>
                                        @endif


                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Location</label>
                                <input required type="text" name="location" class="input rounded">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Department</label>
                                <select name="department_id" class="input rounded" id="departments">
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Phone</label>
                                <input required type="text" name="phone_number" class="input rounded">
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Email</label>
                                <input required type="email" name="email" class="input rounded">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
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
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Airport Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">

                            <label class="w-175px">Airport</label>
                            <div class="input-group">
                                <select required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value=""></select>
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
    <div class="modal fade" id="addsupplier" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Supplier/Vendor Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Company Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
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
    <div class="modal fade" id="addstaffNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Staff Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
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
                            <label class="w-175px">Loaction</label>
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

</x-default-layout>
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#addAirlineNumberForm").submit(function(event) {
                event.preventDefault(); // Prevent the default form submission

                // Prepare the form data
                var form = $("#addAirlineNumberForm")[0];
                var formData = new FormData(form);

                $("#btnSubmit").prop("disabled",
                    true); // Disable the submit button to prevent duplicate submissions
                // // Add _method field for PUT requests
                // const telephoneId = $('#telephoneId').val();
                // if (telephoneId) {
                //     formData.append('_method', 'PUT'); // Laravel requires this for PUT
                // }

                // const url = 'telephone/directory/airlines/store'
                // const method = telephoneId ? 'POST' : 'POST'; // Always use POST for compatibility

                // $.ajax({
                //     url: url, // Laravel route
                //     type: method,
                //     data: formData,
                //     processData: false, // Prevent jQuery from automatically processing the FormData
                //     contentType: false, // Prevent jQuery from setting contentType (it needs to be multipart/form-data)
                //     success: function(response) {
                //         // Hide modal and reload DataTable
                //         $('#addairlineNum').modal('hide');
                //         $('#teleephoneTable').DataTable().ajax.reload(null,
                //             false); // Reload without resetting pagination
                //         // Show assignment form if applicable
                //         if (response.redirect_to_assignment) {
                //             $('#telephone_id').val(response.telephone_id);
                //         }
                //         if (!response.redirect_to_assignment) {
                //             Swal.fire({
                //                 icon: 'success',
                //                 title: telephoneId ? 'Updated!' : 'Added!',
                //                 text: response.message,
                //             });
                //         }

                //         $('#addairlineNum').modal('hide');


                //         $('#addAirlineNumberForm')[0].reset(); // Reset the form

                //     },
                //     error: function(xhr) {
                //         if (xhr.status === 422) {
                //             const errors = xhr.responseJSON.errors;

                //             // Display validation errors
                //             if (errors.asset_name) {
                //                 $('#nameError').text(errors.asset_name[
                //                     0]); // Example error field
                //             }
                //             Swal.fire({
                //                 icon: 'error',
                //                 title: 'Error',
                //                 text: xhr.responseJSON.message || 'An error occurred.',
                //             });
                //         }

                //         console.log(xhr);
                //         $("#btnSubmit").prop("disabled", false);
                //     }
                // });
            });
        });
    </script>
@endpush
