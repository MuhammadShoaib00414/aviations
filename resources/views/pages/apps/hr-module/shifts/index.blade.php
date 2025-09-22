<x-default-layout>
    @section('title')
        Shifts
    @endsection
    @include('pages.apps.inner-navbar')
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>

    <div class="row mt-2">
        <div class="add-button col-lg-3 col-sm-6 mt-1 text-md-start">
            @can('Shifts Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewShift">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Shift
                </button>
            @endcan
        </div>
        <div class="col-lg-9 col-sm-6 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                        <td>{{ $shift->start_time }}</td>
                        <td>{{ $shift->end_time }}</td>

                        <td class="text-center">{{ $shift->status }}</td>
                        <td class="text-center">
                            @php
                                $buttons = [];

                                // Edit button
                                if (auth()->user()->can('Shifts Edit')) {
                                    $buttons[] =
                                        '<button class="editBtn w-45px" data-bs-toggle="modal"
                data-id="' .
                                        $shift->id .
                                        '"
                data-name="' .
                                        $shift->shift_name .
                                        '"
                data-type="' .
                                        $shift->shift_type .
                                        '"
                data-start="' .
                                        \Carbon\Carbon::parse($shift->start_time)->format('H:i') .
                                        '"
                data-end="' .
                                        \Carbon\Carbon::parse($shift->end_time)->format('H:i') .
                                        '">Edit</button>';
                                }

                                // Delete button
                                if (auth()->user()->can('Shifts Delete')) {
                                    $buttons[] =
                                        '<form action="' .
                                        route('hr.shift.destroy', $shift->id) .
                                        '" method="POST"
                onsubmit="return confirm(\'Are you sure you want to delete this ' .
                                        $shift->shift_name .
                                        '?\');"
                style="display:inline;">
                ' .
                                        csrf_field() .
                                        method_field('DELETE') .
                                        '
                <button type="submit" class="deleteBtn w-45px">Delete</button>
            </form>';
                                }

                                // Apply rounded classes dynamically
                                $count = count($buttons);
                                if ($count === 1) {
                                    $buttons[0] = str_replace('w-45px', 'w-45px rounded', $buttons[0]);
                                } elseif ($count === 2) {
                                    $buttons[0] = str_replace('w-45px', 'w-45px rounded-start', $buttons[0]);
                                    $buttons[1] = str_replace('w-45px', 'w-45px rounded-end', $buttons[1]);
                                }
                            @endphp

                            <div class="btn-group btn-group-sm" role="group">
                                {!! implode('', $buttons) !!}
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
                        <div class="d-flex align-items-center">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            <h5 class="modal-title fs-6 text-white fw-bold" id="shiftModalLabel">
                                Add New Shift
                            </h5>
                        </div>

                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" name="shift_name" id="shift_name" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Shift Type</label>
                                <div class="input-group">
                                    <select autocomplete="off" name="shift_type" id="shift_type"
                                        class="input rounded h-25px">
                                        <option>Operation Roster</option>
                                        <option>Flight Roster</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">From</label>
                                <div class="input-group">
                                    <input required="" name="start_time" id="start_time" type="text"
                                        autocomplete="off"
                                        class="input rounded utcTimeInput flatpickr-input input kt_datepicker_8"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7 mb-4">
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
                    <div class="modal-footer py-4">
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
                    initComplete: function() {
                        const $tableWrapper = $('#shiftTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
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
                $('#addNewShift').on('hidden.bs.modal', function() {
                    // console.log('addNewShift');
                    $('#shiftForm')[0].reset(); // Clear the form

                });

                // When clicking the "Edit" button
                $('.editBtn').on('click', function() {
                    $('#shiftModalLabel').text('Edit Shift'); // Set modal title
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

                    $('#submitShift')
                        .prop('disabled', true)
                        .html(
                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...'
                        );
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
                            $('#flash-message-container').html(response.flasher);

                            // Show success message
                            // toastr.success(formData.shift_id ? 'Shift updated successfully!' :
                            //     'Shift added successfully!');
                            // shiftTable.ajax.reload();
                            location.reload();
                            $('#submitShift')
                                .prop('disabled', false)
                                .html('Save Shift');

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
