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
            width: 27px;
        }
    </style>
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
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    href="#AirlineTab" data-bs-toggle="tab" role="tab">
                    Airline
                </a>

            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    href="#AirportTab" data-bs-toggle="tab" role="tab">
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
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="airlineTelephoneTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Airline </th>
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
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addAirlineNumberForms">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="AirlineNum" id="AirlineNum">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="airline_id">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px"
                                        data-close-on-select="true" data-placeholder="Select an airline"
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

    @push('scripts')
        <script>
            $(document).ready(function() {

                        $("#addAirlineNumberForms").submit(function(event) {
                            event.preventDefault();
                            const form = $("#addAirlineNumberForms")[0];
                            const formData = new FormData(form);

                            $("#btnSubmit").prop("disabled",
                                true);

                            const url = 'airlines/store';

                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    $('#flash-message-container').html(response.flasher);
                                    $('#addairlineNum').modal('hide');
                                    $('#airlineTelephoneTable').DataTable().ajax.reload(null, false);
                                    $('#AirlineNum').val(response.id);
                                    $('#airline_id').val(response.airline_id);
                                    $('#department_id').val(response.department_id);
                                    $('#phone_number').val(response.phone_number);
                                    $('#email').val(response.email);
                                    $('#location').val(response.location);

                                    $("#btnSubmit").prop("disabled", false);
                                    $('#addAirlineNumberForms')[0].reset();
                                },
                                error: function(xhr) {
                                    if (xhr.status === 422) {
                                        const errors = xhr.responseJSON.errors;
                                        if (errors.airline_id) {
                                            $('#nameError').text(errors.airline_id[
                                                0]);
                                        }
                                        $('#flash-message-container').html(xhr.responseJSON.flasher);
                                    }

                                    console.log(xhr);
                                    $("#btnSubmit").prop("disabled", false);
                                }
                            });
                        });
                        $('#airlineTelephoneTable').DataTable({
                            serverSide: false,
                            processing: true,
                            searching: true,
                            enableExport: true,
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
                                    data: 'actions',
                                    name: 'actions',
                                    orderable: false,
                                    searchable: false
                                }
                            ]
                        });
                        $('#addairlineNum').on('hidden.bs.modal', function() {
                            $('#addEditModalTitle').text('Add New Number');
                            $('#addAirlineNumberForms')[0].reset();
                            $('#addAirlineNumberForms').attr('action', '/airlines/store');
                            $("input[name='_method']").remove(); // Remove the _method field
                        });

                        // // Edit button logic
                        // $('#airlineTelephoneTable').on('click', '.editAirlineTelephone', function() {
                        //     const id = $(this).data('id');
                        //     $('#addEditModalTitle').text('Edit Airline Number');

                        //     // Fetch existing airline data
                        //     $.get(`airlines/${id}`, function(data) {
                        //         // Populate the form fields with existing data
                        //         $('#AirlineNum').val(data.id);
                        //         $('select[name="airline_id"]').val(data.airline_id).trigger('change');
                        //         $('select[name="department_id"]').val(data.department_id).trigger('change');
                        //         $('input[name="location"]').val(data.location);
                        //         $('input[name="phone_number"]').val(data.phone_number);
                        //         $('input[name="email"]').val(data.email);

                        //         // Set the form action and method
                        //         $('#addAirlineNumberForms').attr('action', `/airlines/${id}`);
                        //         if (!$("input[name='_method']").length) {
                        //             $('#addAirlineNumberForms').append(
                        //                 '<input type="hidden" name="_method" value="PUT">');
                        //         }

                        //         // Show the modal
                        //         $('#addairlineNum').modal('show');
                        //     });
                        // });
                        $('#airlineTelephoneTable').on('click', '.editAirlineTelephone', function() {
                            // Get the row data from DataTable
                            const rowData = $('#airlineTelephoneTable').DataTable().row($(this).closest('tr')).data();
                            console.log('Row Data:', rowData); // Debugging: Log the row data
                            // Populate the modal fields with the row data
                            $('#addairlineNum').find('input[name="AirlineNum"]').val(rowData.id);
                            $('#addairlineNum').find('select[name="airline_id"]').val(rowData.airline_id);
                            $('#addairlineNum').find('select[name="department_id"]').val(rowData.department_id);
                            $('#addairlineNum').find('input[name="location"]').val(rowData.location);
                            $('#addairlineNum').find('input[name="phone_number"]').val(rowData.phone_number);
                            $('#addairlineNum').find('input[name="email"]').val(rowData.email);
                            // Open the modal (Bootstrap automatically handles this via data-bs-target)
                            // Update modal title
                            $('#addEditModalTitle').text('Edit Asset');

                            // Fetch asset details
                            $.ajax({
                                url: `airlines/${id}`, // Adjust this URL as per your routes
                                type: 'GET',
                                success: function(response) {
                                    // Populate form fields
                                    $('#AirlineNum').val(response.id);
                                    $('select[name="airline_id"]').val(response.airline_id).trigger(
                                        'change'); // Use trigger for Select2
                                    $('select[name="department_id"]').val(response.department_id).trigger(
                                        'change'); // Use trigger for Select2
                                    $('input[name="location"]').val(response.location);
                                    $('input[name="phone_number"]').val(response.phone_number);
                                    $('input[name="email"]').val(response.email);
                                },
                                error: function(xhr) {
                                    console.log('Error fetching asset details:', xhr);
                                }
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

                                            if (response.success) {
                                                setTimeout(function() {
                                                    location.reload();
                                                }, 1000);
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error(xhr.responseJSON.message || error);
                                            alert('Failed to delete. Please try again.');
                                        }
                                    });
                                }
                            });

                            $('#airline_id').select2({
                                dropdownAutoWidth: true,
                                placeholder: "Select an airline",
                                allowClear: true,
                                templateResult: formatairlineOption,
                                templateSelection: formatairlineOption
                            });

                            function formatairlineOption(option) {
                                if (!option.id) {
                                    return option.text; // For the placeholder option
                                }
                                var $option = $(
                                    '<div class="airline-option">' +
                                    '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                                    '</span> | ' +
                                    '<span class="airline-option-icao">' + (option.element.dataset.icao || ' ') +
                                    '</span> | ' +
                                    '<span class="airline-option-name">' + (option.element.dataset.name || ' ') +
                                    '</span>' +
                                    '</div>'
                                );
                                return $option;
                            }


                        });
                    })
        </script>
    @endpush
</x-default-layout>
