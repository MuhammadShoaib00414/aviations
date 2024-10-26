<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Leave Type</a></li>
            </ul>
        </div>
    </div>

    <br>
    <div class="modal fade" id="AddNewLocation" tabindex="-1" role="dialog" aria-labelledby="addLocationLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="/assets/media/modal-icon.png" height="35px"> Add New Location
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{ Form::open(['url' => 'hr/leavetype', 'method' => 'post']) }}
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="">
                                    {{ Form::label('title', __('Name'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::text('title', null, ['class' => 'input rounded', 'placeholder' => __('Enter Leave Type Name')]) }}
                                    </div>
                                    @error('title')
                                        <span class="invalid-name" role="alert">
                                            <strong class="text-danger">{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="">
                                    {{ Form::label('days', __('Days Per Year'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::number('days', null, ['class' => 'input rounded', 'required' => 'required', 'placeholder' => __('Enter Days / Year'), 'min' => '0']) }}
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer pt-1">
                        <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                        <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
                    </div>
                    {{ Form::close() }}





                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="EditLocation" tabindex="-1" role="dialog" aria-labelledby="editLocationLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="/assets/media/modal-icon.png" height="35px"> Edit Location
                    </h5>
                    <button type="button" class="close w-30px rounded-circle " data-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{ Form::model($leavetype, ['route' => ['hr.leavetype.update', $leavetype->id], 'method' => 'PUT']) }}
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    {{ Form::label('title', __('Name'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::text('title', null, ['class' => 'input rounded', 'placeholder' => __('Enter Leave Type Name')]) }}
                                    </div>
                                    @error('title')
                                        <span class="invalid-name" role="alert">
                                            <strong class="text-danger">{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    {{ Form::label('days', __('Days Per Year'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::number('days', null, ['class' => 'input rounded', 'placeholder' => __('Enter Days / Year')]) }}
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer pt-1">
                        <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                        <input type="submit" value="{{ __('Update') }}" class="btn btn-primary">
                    </div>
                    {{ Form::close() }}





                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-3">
            <br>
            @include('pages.apps.hr-module.hrm_setup')
        </div>
        <div class="col-8">
            @can('Create Branch')
                <div class="mb-5" style="float: inline-end;">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#AddNewLocation">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span> Create New Location
                    </button>
                </div>
            @endcan
            <div class="tab-content tableStandard">
                <div class="tab-pane fade show active" id="Entitlements" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row mt-2">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 ">
                                    <div class="d-flex justify-content-end exportBtns">
                                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                                            data-kt-menu-placement="bottom-end">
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
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                                data-kt-menu-placement="bottom-end">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                                                id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                                                id="filter_status">

                                                                <option selected="" value="Y">Online</option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                                            data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="data-table table-responsive mt-3">
                                <table class="table table-bordered border-dark mt-0 align-middle"
                                    id="example">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('No') }}</th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Name') }}</th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($branches as $branch)
                                            <tr>
                                                <td>{{ $branch->id }}</td>
                                                <td>{{ $branch->name }}</td>
                                                <td class="Action">
                                                    <span>
                                                        @can('Edit Branch')
                                                            <button type="button" class="editBtn btn btn-info btn-sm"
                                                                data-id="{{ $branch->id }}"
                                                                data-name="{{ $branch->name }}" data-bs-toggle="modal"
                                                                data-bs-target="#EditLocation">Edit</button>
                                                        @endcan
                                                        @can('Delete Branch')
                                                            <button type="button" class=" btn btn-danger btn-sm"
                                                                data-id="{{ $branch->id }}">Delete</button>
                                                        @endcan
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-default-layout>
@section('scripts')
    <script>
        $(document).ready(function() {
            // Handle the search functionality
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#example tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });

            // Handle the edit button click event
            $(document).ready(function() {
                $('.editBtn').click(function() {
                    var branchId = $(this).data('id');
                    var branchName = $(this).data('name');

                    // Set the action attribute of the form
                    var actionUrl = '/hr/location/' + branchId;
                    $('#editForm').attr('action', actionUrl);

                    // Set the input field with the branch name
                    $('#editForm input[name="name"]').val(branchName);
                });

                $('#editForm').submit(function(event) {
                    event.preventDefault();
                    var actionUrl = $(this).attr('action');
                    var formData = $(this).serialize();

                    $.ajax({
                        url: actionUrl,
                        type: 'PUT',
                        data: formData,
                        success: function(response) {
                            Swal.fire({
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                buttonsStyling: false,
                                customClass: {
                                    confirmButton: 'btn btn-success'
                                }
                            }).then(() => {
                                location
                                    .reload(); // Reload the page after success message
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                text: 'An error occurred while updating the branch.',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                buttonsStyling: false,
                                customClass: {
                                    confirmButton: 'btn btn-danger'
                                }
                            });
                        }
                    });
                });
            });


            // Handle the delete button click event
            $(document).ready(function() {
                $('.deleteBtn').click(function() {
                    var branchId = $(this).data('id');

                    Swal.fire({
                        text: 'Are you sure you want to delete this location?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'No, cancel!',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            cancelButton: 'btn btn-secondary'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '/hr/location/' + branchId,
                                type: 'DELETE',
                                data: {
                                    "_token": "{{ csrf_token() }}"
                                },
                                success: function(response) {
                                    Swal.fire({
                                        text: response.success,
                                        icon: 'success',
                                        confirmButtonText: 'OK',
                                        buttonsStyling: false,
                                        customClass: {
                                            confirmButton: 'btn btn-success'
                                        }
                                    }).then(() => {
                                        location
                                            .reload(); // Reload the page after success message
                                    });
                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        text: 'An error occurred while deleting the location.',
                                        icon: 'error',
                                        confirmButtonText: 'OK',
                                        buttonsStyling: false,
                                        customClass: {
                                            confirmButton: 'btn btn-danger'
                                        }
                                    });
                                }
                            });
                        }
                    });
                });
            });


        });
    </script>
