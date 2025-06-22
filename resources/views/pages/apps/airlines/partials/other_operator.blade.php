<div class="row mt-2">
    <div class="add-button  col-11  col-lg-2  text-md-start">
        @can('Airline Other Operator Create')
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                data-bs-target="#operatorModel">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add Operator
            </button>
        @endcan

    </div>
    <div class="col mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            @can('Airline Other Operator Export')
                <button type="button" class="btn btn-primary btn-sm  w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endcan

            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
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
<div class="table-responsive ">
    <table class="table  no-footer mt-4 align-middle" id="kt_table_other_operator">
        <thead>
            <tr>
                <th nowrap="nowrap" class="text-center align-middle px-0 w-1">No</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">Name</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">IATA</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">ICAO</th>
                <th nowrap="nowrap" class="text-center align-middle px-0">Action</th>
            </tr>
        </thead>
    </table>
</div>


<div class="modal fade" id="operatorModel" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="operatorForm">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Operator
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
                            <label class="w-175px">Enter Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="name" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Enter ICAO Code</label>
                            <div class="input-group">
                                <input required="" type="text" name="icao" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-175px">Enter IATA Code</label>
                            <div class="input-group">
                                <input required="" type="text" name="iata" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit"
                        class="submitButton operatorBtn h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="editOperatorModel" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="editoperatorForm">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Operator
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <input type="hidden" id="operator_id">

                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Enter Name</label>
                            <div class="input-group">
                                <input required="" type="text" id="operator_name" name="name"
                                    autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Enter ICAO Code</label>
                            <div class="input-group">
                                <input required="" type="text" id="operator_icao" name="icao"
                                    autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-175px">Enter IATA Code</label>
                            <div class="input-group">
                                <input required="" type="text" id="operator_iata" name="iata"
                                    autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton updateOperator  h-30px submitButton-green d-flex justify-content-between align-items-center">Update<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>

        </div>
    </div>
</div>


@push('scripts')
    <script>
        $('#other_operator').on('click', function() {

            if ($.fn.DataTable.isDataTable('#kt_table_other_operator')) {

                $('#kt_table_other_operator').DataTable().destroy();
            }

            $('#kt_table_other_operator').DataTable({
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
                scrollX: true,

                ajax: "{{ route('admin.operators.list') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: true,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'iata',
                        name: 'iata',
                        class: 'text-center'
                    },
                    {
                        data: 'icao',
                        name: 'icao',
                        class: 'text-center'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        class: 'text-center'
                    }
                ],
            });


        });

        // Store
        $('#operatorForm').on('submit', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                url: "{{ route('admin.operators.store') }}", // Laravel Route
                type: "POST",
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('#operatorModel').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_other_operator').DataTable().ajax.reload();
                        $('#operatorForm')[0].reset();
                    } else {
                        alert("Error: " + response.message);
                    }
                },
                error: function(xhr) {
                    alert('error occured');
                }
            });
        });

        // Delete
        $(document).on('click', '.deleteOperator', function() {
            var id = $(this).attr('data-id');

            if (confirm('Are you sure you want to delete this operator?')) {
                $.ajax({
                    url: '/operators/delete/' + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            $('#kt_table_other_operator').DataTable().ajax.reload();
                        } else {
                            alert('Error deleting operator');
                        }

                    },
                    error: function() {
                        alert('Error deleting operator');
                    }
                });
            }
        });

        //Edit
        $(document).on('click', '.editOperator', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '/operators/' + id + '/edit',
                type: 'GET',
                success: function(response) {
                    if (response) {
                        $('#operator_id').val(response.id);
                        $('#operator_name').val(response.name);
                        $('#operator_icao').val(response.icao);
                        $('#operator_iata').val(response.iata);

                        $('#editOperatorModel').modal('show');
                    } else {
                        alert('Operator not found!');
                    }
                },
                error: function() {
                    alert('Error fetching operator data');
                }
            });
        });

        // Update
        $(document).on('click', '.updateOperator', function() {
            var id = $('#operator_id').val();
            var name = $('#operator_name').val();
            var icao = $('#operator_icao').val();
            var iata = $('#operator_iata').val();

            $.ajax({
                url: '/operators/update',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    name: name,
                    icao: icao,
                    iata: iata
                },
                success: function(response) {
                    if (response.success) {
                        $('#editOperatorModel').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_other_operator').DataTable().ajax.reload();
                    } else {
                        alert('Error updating operator!');
                    }
                },
                error: function() {
                    alert('Error processing request.');
                }
            });
        });
    </script>
@endpush
