<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Department</a></li>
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
                        <img class="py-2 px-1" src="/assets/media/modal-icon.png" height="35px"> Add New Department
                    </h5>
                    <button type="button" class="close w-30px rounded-circle" data-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{ Form::open(['url' => 'hr/department', 'method' => 'post']) }}
                    <div class="modal-body">

                        <div class="row">
                            {{-- <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::select('branch_id', $branch, null, ['class' => 'form-control select2 ','placeholder' => __('Select Branch')]) }}
                            </div>
                        </div>
                    </div> --}}
                            <input type="hidden" value="0" name="branch_id">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Department Name')]) }}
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
                    {{ Form::model($department, ['route' => ['hr.department.update', $department->id], 'method' => 'PUT', 'id' => 'editForm']) }}
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                {{-- <div class="form-group">
                                    {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                                    <div class="form-icon-user">
                                        {{ Form::select('branch_id', $branch, null, ['class' => 'form-control select2 ', 'placeholder' => __('Select Branch')]) }}
                                    </div>
                                </div> --}}

                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">
                                            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Department Name')]) }}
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
                            <input type="submit" value="{{ __('Update') }}" class="btn btn-primary">
                        </div>
                        {{ Form::close() }}
                    </div>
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
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span> Create New Department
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

                                <table class="table table-bordered table-hover border-dark mt-0 align-middle" id="example">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('No') }}
                                            </th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Name') }}
                                            </th>
                                            <th class="align-middle px-5" nowrap="nowrap" rowspan="2">
                                                {{ __('Actions') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($departments as $department)
                                        <tr>
                                            <td>{{ $department->id }}</td>
                                            <td>{{ $department->name }}</td>
                                            <td class="Action">
                                                <span>
                                                    @can('Edit Branch')
                                                    <button type="button" class="editBtn btn btn-info btn-sm" data-id="{{ $department->id }}" data-name="{{ $department->name }}" data-bs-toggle="modal" data-bs-target="#EditLocation">Edit</button>
                                                    @endcan
                                                    @can('Delete Branch')
                                                    <button type="button" class=" btn btn-danger btn-sm deleteBtn" data-id="{{ $department->id }}">Delete</button>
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
    // Handle the edit button click event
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
                var companyId = $(this).data('id');
                var companyName = $(this).data('name');
                var companyStatus = $(this).data(
                    'status'); // Add data-status to the edit button

                // Set the action attribute of the form
                var actionUrl = '/hr/department/' + companyId;
                $('#editForm').attr('action', actionUrl);

                // Set the input field with the company name and status
                $('#editForm input[name="name"]').val(companyName);
                $('#editForm select[name="status"]').val(companyStatus);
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
