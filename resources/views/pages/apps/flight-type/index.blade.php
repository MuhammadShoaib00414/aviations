<x-default-layout>
    @section('title')
        Flight Types
    @endsection

    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>

    @push('styles')
        <style>
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep w-200px">Flight Types</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2">
        @can('Flight Type Create')
            <div class="add-button col-sm-6 col-lg-4 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addFlightType">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>Add Flight Type
                </button>
            </div>
        @endcan
        <div class="col-sm-8 col-sm-6 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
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

    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="flightTypeTable">
            <thead class="text-center">
                <tr>
                    <th class="px-1 align-middle" rowspan="2">No</th>
                    <th class="px-5 align-middle" rowspan="2">Code</th>
                    <th class="px-5 align-middle" rowspan="2">Name</th>
                    <th class="px-5 align-middle" rowspan="2">Description</th>
                    <th class="px-5 align-middle" rowspan="2">Application</th>
                    <th class="px-5 align-middle" rowspan="2">Content</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Updated</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                <tr>
                    <th class="px-3">User</th>
                    <th class="px-3">Time</th>
                    <th class="px-3">User</th>
                    <th class="px-3">Time</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Add Modal Begin-->
    <div class="modal fade" id="addFlightTypeModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modalLable">Add Flight Type</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addFlightTypeForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-0">
                                <label class="w-175px" for="code">Code</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="code" name="code">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="name">Name</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" name="name" id="name">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="description">Description</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="description" name="description">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="application">Application</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="application" name="application">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px" for="content">Content</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="content" name="content">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <div class="d-flex">
                            <button type="submit"
                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save
                                <i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Add Modal End-->

    <!-- Add Modal Begin-->
    <div class="modal fade" id="editFlightTypeModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modalLable">Edit Flight Type</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="updateFlightTypeForm">
                    <div class="modal-body" id="updateFlightTypeBody">

                    </div>
                    <div class="modal-footer py-4">
                        <div class="d-flex">
                            <button type="submit"
                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1 me-0">Save
                                Changes<i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Add Modal End-->

    @push('scripts')
        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var flightTypeTable = $('#flightTypeTable').DataTable({
                    // lengthChange: false,
                    ajax: "{{ route('admin.flight-type.allFlightType') }}",
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Flight-Type",
                            filename: 'Flight-Type_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Flight-Type"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Flight-Type",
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
                    paging: true,
                    reportName: "Export Airline Handling Airports",
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3
                    },
                    "columns": [{
                            data: 'DT_RowIndex',
                            searchable: false,
                            sortable: false
                        },
                        {
                            "data": "code",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "name",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "description",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "application",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "content",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "created_by",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "created_by_time",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "updated_by",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "updated_by_time",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "actions",
                            "class": "text-nowrap text-center",
                            "orderable": false,
                            "searchable": false,
                        }
                    ],
                      "order": [],
                    "columnDefs": [{
                        "orderable": true, // Columns sortable hain
                        "sorting": false, // Initial state me sorting off
                    }],
                    initComplete: function() {
                        const $tableWrapper = $('#flightTypeTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    flightTypeTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    flightTypeTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    flightTypeTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    flightTypeTable.button('.buttons-copy').trigger();
                });

                $('#searchFlightType').on('keyup', function() {
                    var searchText = $(this).val();
                    flightTypeTable.search(searchText).draw();
                });

                $(document).on('click', '#addFlightType', function() {
                    $("#addFlightTypeModal").modal('show');
                });

                $(document).on("submit", '#addFlightTypeForm', function(e) {
                    e.preventDefault();
                    var flag = true;
                    var name = $("#name").val() ?? "";
                    if (name == "") {
                        flag = false;
                        alert('Flight type is required.');
                        // toastr.error("", "Flight type is required.", '');
                    }

                    if (flag == true) {
                        var form_fields = $(this).serializeArray();
                        $.ajax({
                            url: "{{ route('admin.flight-type.save') }}",
                            method: 'POST',
                            data: form_fields,
                            success: function(response) {
                                if (response.success) {
                                    $("#addFlightTypeModal").modal('hide');
                                    $("#addFlightTypeForm")[0].reset();
                                    $('#flash-message-container').html(response.flasher);
                                    flightTypeTable.ajax.reload();

                                } else {
                                    $('#flash-message-container').html(response.flasher);
                                }
                            },

                            error: function(xhr, status, error) {
                                $('#flash-message-container').html(
                                    '<div class="error">Failed to remove flight.</div>');

                            }
                        });
                    }
                });

                $(document).on('click', '.editFlightType', function() {
                    var id = $(this).data('id');
                    $.ajax({
                        url: "{{ url('/flight-type/edit') }}",
                        method: 'GET',
                        data: {
                            'id': id
                        },
                        success: function(response) {
                            $("#updateFlightTypeBody").html(response);
                            $("#editFlightTypeModal").modal("show");
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("", errorMessage, '');
                        }
                    });
                });

                $(document).on("submit", '#updateFlightTypeForm', function(e) {
                    e.preventDefault();
                    var flag = true;
                    var name = $("#e_name").val() ?? "";
                    if (name == "") {
                        flag = false;
                        $('#flash-message-container').html('<div class="error">Flight type is required.</div>');
                        // toastr.error("", "Flight type is required.", '');
                    }

                    if (flag == true) {
                        var form_fields = $(this).serializeArray();
                        $.ajax({
                            url: "{{ route('admin.flight-type.update') }}",
                            method: 'POST',
                            data: form_fields,
                            success: function(response) {
                                if (response.success) {
                                    $("#editFlightTypeModal").modal('hide');
                                    $("#updateFlightTypeForm")[0].reset();
                                    $('#flash-message-container').html(response.flasher);
                                    flightTypeTable.ajax.reload();

                                }
                            },

                            error: function(xhr, status, error) {

                                $('#flash-message-container').html(
                                    '<div class="error">Failed to remove flight.</div>');
                            }
                        });
                    }
                });

                $(document).on('click', '.deleteFlightType', function() {
                    var id = $(this).data('id');
                    var result = confirm("Are you sure you want to delete this record?");

                    if (result) {
                        $.ajax({
                            url: "{{ route('admin.flight-type.delete') }}",
                            type: 'DELETE',
                            data: {
                                'id': id
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    flightTypeTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                $('#flash-message-container').html(
                                    '<div class="error">Failed to remove flight.</div>');
                            }
                        });
                    }

                });


            });
        </script>
    @endpush
</x-default-layout>
