<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Designation</a></li>
            </ul>
        </div>
    </div>
    <div class="modal fade" id="AddNewLocation" tabindex="-1" role="dialog" aria-labelledby="addLocationLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="/assets/media/modal-icon.png" height="35px"> Add New Department
                    </h5>
                    <button type="button" class="close w-30px rounded-circle" data-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    {{ Form::open(['url' => 'hr/designation', 'method' => 'post']) }}
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="department_id" class="form-label">Department</label>
                                    <div class="form-icon-user">
                                        <select id="department_id" name="department_id" class="form-control"
                                            name="text" autocomplete="off">
                                            <option value="">{{ __('Select Department') }}</option>
                                            @foreach ($departments as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Designation Name')]) }}
                                    </div>
                                    @error('name')
                                        <span class="invalid-name" role="alert">
                                            <strong class="text-danger">{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                        <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Designation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm" method="POST" action="" >
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="department_id" class="form-label">{{ __('Department') }}</label>
                                    <div class="form-icon-user">
                                        <select id="department_id" name="department_id" class="form-control">
                                            <option value="">{{ __('Select Department') }}</option>
                                            @foreach ($departments as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="name" class="form-label">{{ __('Name') }}</label>
                                    <div class="form-icon-user">
                                        <input type="text" id="name" name="name" class="form-control" placeholder="{{ __('Enter Designation Name') }}">
                                    </div>
                                    <span class="invalid-name" role="alert">
                                        <strong class="text-danger" id="nameError"></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="second_approvel" class="form-label">{{ __('Second Approvel') }}</label>
                                    <div class="form-icon-user">
                                        <select id="second_approvel" name="second_approvel" class="form-control">
                                            <option value="">{{ __('Select Approvel') }}</option>
                                            @foreach ($disgnated_approvels as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="third_approvel" class="form-label">{{ __('Third Approvel') }}</label>
                                    <div class="form-icon-user">
                                        <select id="third_approvel" name="third_approvel" class="form-control">
                                            <option value="">{{ __('Select Approvel') }}</option>
                                            @foreach ($disgnated_approvels as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label for="fourth_approvel" class="form-label">{{ __('Fourth Approvel') }}</label>
                                    <div class="form-icon-user">
                                        <select id="fourth_approvel" name="fourth_approvel" class="form-control">
                                            <option value="">{{ __('Select Approvel') }}</option>
                                            @foreach ($disgnated_approvels as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <input type="button" value="Cancel" class="btn btn-light" data-dismiss="modal">
                            <input type="submit" value="{{ __('Update') }}" class="btn btn-primary">
                        </div>
                    </form>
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
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span> Create New Designation
                    </button>
                </div>
            @endcan
            <div class="tab-content tableStandard">
                <div class="tab-pane fade show active" id="Entitlements" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all" role="tabpanel"
                            aria-labelledby="flightsTab-tab">
                            <div class="row mt-3">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" id="search-input"
                                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
                                    </div>
                                </div>
                            </div>

                            <div class="data-table table-responsive mt-3">

                                <table class="table table-bordered table-hover border-dark mt-0 align-middle"
                                    id="example">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('No') }}
                                            </th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Department') }}
                                            </th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Designation') }}
                                            </th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Actions') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($designations as $designation)
                                            <tr>
                                                <td>{{ $designation->id }}</td>
                                                <td>{{ !empty($designation->department_id) ? $designation->department->name : '-' }}
                                                </td>
                                                <td>{{ $designation->name }}</td>
                                                <td class="Action">
                                                    <span>
                                                        @can('Edit Designation')

                                                            <button type="button" class="editBtn btn btn-info btn-sm"
                                                                data-id="{{ $designation->department_id }}"
                                                                data-name="{{ $designation->name }}"
                                                                data-department="{{ $designation->department_id }}"
                                                                data-second-approvel="{{ $designation->second_approvel }}"
                                                                data-third-approvel="{{ $designation->third_approvel }}"
                                                                data-fourth-approvel="{{ $designation->fourth_approvel }}"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editModal">Edit</button>

                                                    @endcan
                                                        @can('Delete Designation')
                                                            <button type="button"
                                                                class=" btn btn-danger btn-sm deleteBtn"
                                                                data-id="{{ $designation->id }}">Delete</button>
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
            $('.editBtn').on('click', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var department_id = $(this).data('department');
                var second_approvel = $(this).data('second-approvel');
                var third_approvel = $(this).data('third-approvel');
                var fourth_approvel = $(this).data('fourth-approvel');

                console.log('id',id);
                console.log('name',name);
                console.log('department_id',department_id);
                console.log('second_approvel',second_approvel);
                console.log('third_approvel',third_approvel);
                console.log('fourth_approvel',fourth_approvel);

                // Set form action URL
                $('#editForm').attr('action', '/hr/designation/' + id);

                // Populate the form fields
                $('#name').val(name);
                $('#department_id').val(department_id);
                $('#second_approvel').val(second_approvel);
                $('#third_approvel').val(third_approvel);
                $('#fourth_approvel').val(fourth_approvel);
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
                            url: '/hr/department/' + branchId,
                            type: 'DELETE',
                            data: {
                                "_token": "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire({
                                    text: response
                                        .success,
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
