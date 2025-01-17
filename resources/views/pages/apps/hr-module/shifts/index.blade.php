<x-default-layout>
    @section('title')
        Shifts
    @endsection
    @include('pages.apps.inner-navbar')

    <div class="row mt-2">
        @can('Shifts Create')
        <div class="add-button col-lg-3 col-sm-6 mt-1 text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#addNewShift">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Shift
            </button>

        </div>
    @endcan
        <div class="col-lg-9 col-sm-6 mt-1 ">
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
    <!-- Shift Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="shiftTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Shift Type</th>
                    <th class="text-center align-middle text-nowrap px-5">From</th>
                    <th class="text-center align-middle text-nowrap px-5">To</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop through each shift and display its details -->
                @foreach ($shifts as $key => $shift)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td> <!-- Serial number -->
                        <td>{{ $shift->shift_name }}</td>
                        <td>{{ $shift->shift_type }}</td>
                        <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}</td>

                        <td class="text-center">{{ $shift->status }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                @can('Departments Shifts Edit')
                                    <button class="editBtn rounded-start w-45px" data-bs-toggle="modal"
                                        data-id="{{ $shift->id }}" data-name="{{ $shift->shift_name }}"
                                        data-type="{{ $shift->shift_type }}"
                                        data-start="{{ \Carbon\Carbon::parse($shift->start_time)->format('Y-m-d H:i') }}"
                                        data-end="{{ \Carbon\Carbon::parse($shift->end_time)->format('Y-m-d H:i') }}">
                                        Edit
                                    </button>
                                @endcan
                                @can('Departments Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px" data-bs-toggle="modal"
                                        data-bs-target="#">Delete</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="modal fade" id="addNewShift" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form method="POST" id="shiftForm">
                    @csrf
                    <input type="hidden" name="shift_id" id="shift_id">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add New Shift
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" name="shift_name" id="shift_name" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px">Shift Type</label>
                                <div class="input-group">
                                    <select autocomplete="off" name="shift_type" id="shift_type"
                                        class="input rounded h-25px">
                                        <option>Operation Roster</option>
                                        <option>Flight Roster</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex my-5">
                                <label class="w-175px">From</label>
                                <div class="input-group">
                                    <input required="" name="start_time" id="start_time" type="text"
                                        autocomplete="off"
                                        class="input rounded utcTimeInput flatpickr-input input kt_datepicker_8"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px">To</label>
                                <div class="input-group">
                                    <input required="" name="end_time" id="end_time" type="text"
                                        autocomplete="off"
                                        class="input rounded utcTimeInput flatpickr-input input kt_datepicker_8"
                                        value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button" id="submitShift"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
                <div id="response-message" class="alert d-none"></div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                $("#start_time").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
                $("#end_time").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
            });


            $(document).ready(function() {
                $('#shiftTable').DataTable({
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
                    fixedHeader: true
                });
            });
            $(document).ready(function() {
                // Reset the form when clicking "Add New Shift"
                $('#addNewShiftBtn').on('click', function() {
                    $('#shiftModalLabel').text('Add New Shift'); // Set modal title
                    $('#shiftForm')[0].reset(); // Clear the form
                    $('#shift_id').val(''); // Clear hidden shift ID input
                    $('#submitShift').text('Save'); // Set button text
                });

                // When clicking the "Edit" button
                $('.editBtn').on('click', function() {
                    let id = $(this).data('id');
                    let name = $(this).data('name');
                    let type = $(this).data('type');
                    let start = $(this).data('start');
                    let end = $(this).data('end');

                    // Populate the modal with shift data
                    $('#shift_id').val(id);
                    $('#shift_name').val(name);
                    $('#shift_type').val(type);
                    $('#start_time').val(start); // Ensure full date-time is set
                    $('#end_time').val(end); // Ensure full date-time is set

                    $('#addNewShift').modal('show');
                });


                // Submit the form (create or update)
                $('#submitShift').on('click', function(e) {
                    e.preventDefault();

                    let formData = {
                        shift_id: $('#shift_id').val(), // Shift ID for updating
                        shift_name: $('#shift_name').val(),
                        shift_type: $('#shift_type').val(),
                        start_time: $('#start_time').val(),
                        end_time: $('#end_time').val(),
                        _token: $('input[name="_token"]').val(),
                    };

                    // Determine if we are updating or creating a new shift
                    let url = formData.shift_id ? `/Shifts/${formData.shift_id}/update` :
                        "{{ route('hr.shift.store') }}";
                    let method = formData.shift_id ? 'PUT' : 'POST'; // Use PUT for updates

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        success: function(response) {
                            // Clear the form and hide the modal
                            $('#shiftForm')[0].reset();
                            $('#addNewShift').modal('hide');

                            // Show success message
                            toastr.success(formData.shift_id ? 'Shift updated successfully!' :
                                'Shift added successfully!');
                            // shiftTable.ajax.reload();
                            location.reload();

                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';

                            $.each(errors, function(key, value) {
                                errorMessage += value[0] + '<br>';
                            });

                            toastr.error(errorMessage); // Show validation errors
                        }
                    });
                });
            });
        </script>
    @endpush
</x-default-layout>
