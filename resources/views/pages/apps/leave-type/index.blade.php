<x-default-layout>
    @section('title')
        Department
    @endsection
    @includeIf('inner-navbar');
    @include('pages.apps.inner-navbar')
    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="Department" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewLeaveType">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Create Leave Type
                </button>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">No</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Leave Type') }}</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Days / Year') }}</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($leaveTypes as $leavetype)
                            <tr>
                                <td>{{ $i++}}</td>
                                <td>{{ $leavetype->title }}</td>
                                <td>{{ $leavetype->days }}</td>
                                <td class="Action">
                                    <span>
                                        @can('Edit Leave Type')
                                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                                data-bs-target="#editLeaveType{{ $leavetype->id }}">Edit</button>
                                        @endcan

                                        @can('Delete Leave Type')
                                            <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                data-bs-target="#confirmDelete{{ $leavetype->id }}">Delete</button>
                                        @endcan
                                    </span>
                                </td>
                            </tr>
                            <!-- Delete confirmation modal -->
                            <div class="modal fade" id="confirmDelete{{ $leavetype->id }}" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteLabel{{ $leavetype->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light" id="confirmDeleteLabel{{ $leavetype->id }}">
                                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                Confirm Delete
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2 p-10" style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">
                                            Are you sure you want to delete Leave Type "{{ $leavetype->title }}"?
                                        </div>
                                        <div class="modal-footer pt-0">
                                            <!-- Delete button -->
                                            <form action="{{ route('admin.leave-type.destroy', $leavetype->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            <!-- Cancel button -->
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit leave type modal -->
                            <div class="modal fade" id="editLeaveType{{ $leavetype->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light">
                                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                Edit Leave Type
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form action="{{ route('admin.leave-type.update', $leavetype->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Name</label>
                                                        <div class="input-group w-75">
                                                            <input type="text" name="title" class="form-control" value="{{ $leavetype->title }}" placeholder="Enter Leave Type Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Days Per Year</label>
                                                        <div class="input-group w-75">
                                                            <input type="number" name="days" class="form-control" value="{{ $leavetype->days }}" placeholder="Enter Days / Year" min="0" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
        {{-- add leave --}}
        <form action="{{ route('admin.leave-type.store') }}" method="POST">
            @csrf
            <div class="modal fade" id="addNewLeaveType" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-light">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Create Leave Types
                            </h5>
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body py-2">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Name</label>
                                    <div class="input-group w-75">
                                        {{ Form::text('title', null, ['class' => 'input rounded', 'placeholder' => __('Enter Leave Type Name')]) }}

                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Days Per Year</label>
                                    <div class="input-group w-75">
                                        {{ Form::number('days', null, ['class' => 'input rounded', 'required' => 'required', 'placeholder' => __('Enter Days / Year'), 'min' => '0']) }}

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer pt-2">
                            <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                            <input type="submit" value="{{ __('Create') }}" class="submitButton">
                        </div>
                    </div>
                </div>
            </div>
        </form>



        @push('scripts')
            <script type="text/javascript">


                $(document).ready(function() {
                    // $("#toggleInput").hide();

                    // $("#toggleInputButton").click(function() {
                    //     $("#toggleInput").slideToggle(500);
                    // });
                    $('#search-input').on('keyup', function() {
                        var value = $(this).val().toLowerCase();
                        $('#example tbody tr').filter(function() {
                            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                        });
                    });

                });

                $(document).on('click', '.deleteBtnsub', function(event) {
                    var subDepartmentId = $(this).data('subdepartment-id');
                    var subDepartmentName = $(this).data('name');

                    var confirmDelete = confirm(`Are you sure you want to delete sub-department "${subDepartmentName}"?`);

                    if (confirmDelete) {
                        $.ajax({
                            url: '/sub-departments/' + subDepartmentId,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                $('button[data-subdepartment-id="' + subDepartmentId + '"]').closest('tr')
                                    .remove();
                                setTimeout(function() {
                                    location.reload();
                                }, 3000);
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting sub-department:', error);
                            }
                        });
                    } else {
                        console.log('Delete operation canceled.');
                    }
                });
            </script>
        @endpush
</x-default-layout>
