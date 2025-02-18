<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
    FHR
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page" class="w-200px">Email Notification</a></li>
                <li><a href="#">FHR</a></li>
            </ul>
        </div>
    </div>
     <div class="add-search row align-items-center mt-md-1">
        <div class="add-button  col-11  col-lg-3  text-md-start mt-2">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 " data-bs-toggle="modal"
            data-bs-target="#createFhr" fdprocessedid="3g0xk">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New FHR
            </button>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch" name="datatables-search"  class="input rounded py-2 w-250px ps-4" placeholder="Search " fdprocessedid="li852g">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
    <div class="data-table table-responsive">
        <table class="table dataTable mt-4 tableStandard" id="fhr-table">
            <thead>
                <tr>
                    <th class="text-nowrap align-middle px-5" rowspan="2">No</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Name</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Airline</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Email Address</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">ATD (+mins)</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Disabled</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Notes</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Update</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                <tr>
                    <th>User</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Date</th>
                </tr>
                </tr>
            </thead>
        </table>
    </div>
    <div class="modal fade" id="createFhr" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modal-title">Add FHR</span>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="fhr-form">
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="fhr_id" id="fhr_id">
                            <div class="col-sm-12 d-flex mt-4" >
                                <label class="w-115px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="name" id="fhr_name" autocomplete="off"
                                        class="input rounded " value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-115px">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded" name="airline_id" id="airline_id">
                                        <option value="">Select Airline</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-icao="{{ $airline->icao }}"
                                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                                <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-90px mb-0">Station</label>
                                <label class="mb-0">Recipients Email List (Separate Emails With Semicolon ';')</label>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">FRA</label>
                                <div class="input-group">
                                    <textarea name="fra_emails" id="fra_emails" autocomplete="off" class="input rounded" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">HAM</label>
                                <div class="input-group">
                                    <textarea name="ham_emails" id="ham_emails" autocomplete="off" class="input rounded" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">DUS</label>
                                <div class="input-group">
                                    <textarea name="dus_emails" id="dus_emails" autocomplete="off" class="input rounded" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">MUC</label>
                                <div class="input-group">
                                    <textarea name="muc_emails" id="muc_emails" autocomplete="off" class="input rounded" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">STR</label>
                                <div class="input-group">
                                    <textarea name="str_emails" id="str_emails" autocomplete="off" class="input rounded" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-115px">ATD (+mins)</label>
                                <div class="input-group">
                                    <input type="number" name="atd_minutes" id="atd_minutes" class="input rounded" value="0">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" id="notes" autocomplete="off" class="input rounded"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-115px">Disabled</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox" name="disabled" role="switch" id="disabled">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#fhr-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.FHR.index') }}",

                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'airline_logo', name: 'airline_id', orderable: false},
                    {data: 'emails', name: 'emails', orderable: false},
                    {data: 'atd_minutes', name: 'atd_minutes'},
                    {data: 'disabled_icon', name: 'disabled', orderable: false},
                    {data: 'notes', name: 'notes'},
                    {data: 'updater.name', name: 'updater.name', defaultContent: ''},
                    {data: 'updated_at_formatted', name: 'updated_at', defaultContent: ''},
                    {data: 'creator.name', name: 'creator.name', defaultContent: ''},
                    {data: 'created_at_formatted', name: 'created_at', defaultContent: ''},
                    {data: 'actions', name: 'actions', orderable: false, searchable: false},
                ]
            });

            // Search functionality
            $('#handlingAirportSearch').on('keyup', function() {
                table.search($(this).val()).draw();
            });

            // Form submission for creating/updating FHR
            $('#fhr-form').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize() + '&_token=' + '{{ csrf_token() }}';

                var fhrId = $('#fhr_id').val();
                var url = fhrId ? "{{ route('admin.FHR.update', ':id') }}".replace(':id', fhrId) : "{{ route('admin.FHR.store') }}";
                var method = fhrId ? 'PUT' : 'POST';
                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            $('#createFhr').modal('hide');
                            table.ajax.reload();
                            toastr.success(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error('Something went wrong. Please try again.');
                        }
                    }
                });
            });

            // Edit FHR
            $(document).on('click', '.editBtn', function() {
                var fhrId = $(this).data('id');
                $('#modal-title').text('Edit FHR');
                console.log('Editing FHR with ID:', fhrId);
                $.ajax({
                    url: "{{ route('admin.FHR.show', ':id') }}".replace(':id', fhrId),
                    method: 'GET',
                    success: function(response) {
                        console.log('Edit response:', response);
                        if (response.success) {
                            var fhr = response.data;
                            $('#fhr_id').val(fhr.id);
                            $('#fhr_name').val(fhr.name);
                            $('#airline_id').val(fhr.airline_id);
                            $('#fra_emails').val(fhr.fra_emails);
                            $('#ham_emails').val(fhr.ham_emails);
                            $('#dus_emails').val(fhr.dus_emails);
                            $('#muc_emails').val(fhr.muc_emails);
                            $('#str_emails').val(fhr.str_emails);
                            $('#atd_minutes').val(fhr.atd_minutes);
                            $('#notes').val(fhr.notes);
                            $('#disabled').prop('checked', fhr.disabled);
                            
                            $('#createFhr').modal('show');
                        }
                    },
                    error: function() {
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            });

            // Delete FHR
            $(document).on('click', '.deleteBtn:not([data-bs-dismiss])', function() {
                var fhrId = $(this).data('id');
                
                if (confirm('Are you sure you want to delete this FHR?')) {
                    $.ajax({
                        url: "{{ url('FHR.destroy', ':id') }}".replace(':id', fhrId),
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                table.ajax.reload();
                                toastr.success(response.message);
                            }
                        },
                        error: function() {
                            toastr.error('Something went wrong. Please try again.');
                        }
                    });
                }
            });

            // Reset form when modal is closed
            $('#createFhr').on('hidden.bs.modal', function() {
                $('#fhr-form')[0].reset();
                $('#fhr_id').val('');
                $('#modal-title').text('Add FHR');
            });

            // Open modal for creating new FHR
            $('[data-bs-target="#createFhr"]').on('click', function() {
                $('#fhr-form')[0].reset();
                $('#fhr_id').val('');
                $('#modal-title').text('Add FHR');
            });
        });
    </script>
    @endpush
</x-default-layout>