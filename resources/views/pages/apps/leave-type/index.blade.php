<x-default-layout>
    @section('title')
        Department
    @endsection
    @includeIf('inner-navbar')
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
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                                <td>{{ $i++ }}</td>
                                <td>{{ $leavetype->title }}</td>
                                <td>{{ $leavetype->days }}</td>
                                <td class="Action text-center">
                                    <span>
                                        <div class="btn-group btn-group-sx">
                                            <button type="button" class="editBtn rounded-start w-45px" data-bs-toggle="modal"
                                                data-bs-target="#editLeaveType{{ $leavetype->id }}">Edit</button>
                                            <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                data-bs-target="#confirmDelete{{ $leavetype->id }}">Delete</button>
                                        </div>
                                    </span>
                                </td>
                            </tr>
                            <!-- Delete confirmation modal -->
                            <div class="modal fade" id="confirmDelete{{ $leavetype->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="confirmDeleteLabel{{ $leavetype->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light"
                                                id="confirmDeleteLabel{{ $leavetype->id }}">
                                                <img class="py-2 px-1"
                                                    src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                Confirm Delete
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2 p-10"
                                            style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">
                                            Are you sure you want to delete Leave Type "{{ $leavetype->title }}"?
                                        </div>
                                        <div class="modal-footer pt-0">
                                            <!-- Delete button -->
                                            <form action="{{ route('hr.leave-type.destroy', $leavetype->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            <!-- Cancel button -->
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit leave type modal -->
                            <div class="modal fade" id="editLeaveType{{ $leavetype->id }}" tabindex="-1"
                                role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light">
                                                <img class="py-2 px-1"
                                                    src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                Edit Leave Type
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form action="{{ route('hr.leave-type.update', $leavetype->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Name</label>
                                                        <div class="input-group w-75">
                                                            <input type="text" name="title"
                                                                class="input rounded" value="{{ $leavetype->title }}"
                                                                placeholder="Enter Leave Type Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Days Per Year</label>
                                                        <div class="input-group w-75">
                                                            <input type="number" name="days"
                                                                class="input rounded" value="{{ $leavetype->days }}"
                                                                placeholder="Enter Days / Year" min="0"
                                                                required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer px-0">
                                                    <button type="submit"
                                                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                                                        Changes<i class="fa-save fa-solid"></i></button>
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
        <form action="{{ route('hr.leave-type.store') }}" method="POST">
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
                            <input type="submit" value="{{ __('Save') }}"
                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"></button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </form>



    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {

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
