<x-default-layout>
    @section('title')
        Leave Type
    @endsection
    @includeIf('inner-navbar')
    @include('pages.apps.inner-navbar')
    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="Department" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">

                <div class="add-button  col-11  col-lg-3 mt-1 text-md-start">
                    @can('Leave Type Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                            data-bs-target="#addNewLeaveType">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Create Leave Type
                        </button>
                    @endcan

                </div>
                <div class="col mt-1 ">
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                    Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">
                <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Leave Type') }}</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Days / Year') }}</th>
                            <th class="text-center align-middle text-nowrap px-5">{{ __('Color') }}</th>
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
                                <td class="d-flex justify-content-center">
                                    <div class="h-25px w-25px" style="background-color: {{ $leavetype->color }};"></div>
                                </td>
                                <td class="Action text-center">
                                    <span>
                                        <div class="btn-group btn-group-sx">
                                            @can('Leave Type Edit')
                                                <button type="button" class="editBtn rounded-start w-45px"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editLeaveType{{ $leavetype->id }}">Edit</button>
                                            @endcan

                                            @can('Leave Type Delete')
                                                <form action="{{ route('hr.leave-type-delete', $leavetype->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete leave type: {{ $leavetype->title }}?');">
                                                    @csrf
                                                    @method('GET')
                                                    <button type="submit" class="deleteBtn rounded-end">Delete</button>
                                                </form>
                                            @endcan

                                        </div>
                                    </span>
                                </td>
                            </tr>


                            <!-- Edit leave type modal -->
                            <div class="modal fade" id="editLeaveType{{ $leavetype->id }}" tabindex="-1"
                                role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light">
                                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                                    height="35px">
                                                Edit Leave Type
                                            </h5>
                                            <button type="button"
                                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form action="{{ route('hr.leaveType-update', $leavetype->id) }}"
                                                method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Name</label>
                                                        <div class="input-group w-75">
                                                            <input type="text" name="title" class="input rounded"
                                                                value="{{ $leavetype->title }}"
                                                                placeholder="Enter Leave Type Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Days Per Year</label>
                                                        <div class="input-group w-75">
                                                            <input type="number" name="days" class="input rounded"
                                                                value="{{ $leavetype->days }}"
                                                                placeholder="Enter Days / Year" min="0" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Color</label>
                                                        <div class="input-group w-75">
                                                            <input type="color" name="color" id="color"
                                                                value="{{ $leavetype->color }}">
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
        <form action="{{ route('hr.leave-type-add') }}" method="POST">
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
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Color</label>
                                    <div class="input-group w-75">
                                        <input type="color" name="color" id="color">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer pt-2">
                            <button type="submit"
                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                                Changes<i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </form>



    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                leaveType = $('#example').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#example').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Leave-Type",
                            filename: 'Leave-Type_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Leave-Type"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Leave-Type",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                });

                // Export to CSV
                $('.exportCsv').on('click', function() {
                    leaveType.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    leaveType.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    leaveType.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    leaveType.button('.buttons-copy').trigger();
                });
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
