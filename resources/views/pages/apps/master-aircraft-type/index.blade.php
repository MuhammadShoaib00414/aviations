<x-default-layout>
    @section('title')
        Master Aircraft Type
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Master Aircraft Type</a></li>
            </ul>
        </div>
    </div>


    <div class="row mt-2">
        <div class="add-button col-sm-12 col-lg-4 text-md-start">
            @can('Master Aircraft Type Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addMasterAircraftType">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Master Aircraft Type
                </button>
            @endCan
        </div>
        <div class="col-lg-8 col-sm-12 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">

                <button type="button" class="submitButton mt-0 submitButton-red me-3" id="bulk-delete-btn">
                    Delete
                </button>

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
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="masterAircraftTypeTable">
            <thead class="text-center">
                <tr>
                    <th class="px-5 align-middle" ><input type="checkbox"
                                                                                     id="selectAll"> Sel
                    </th>
                    <th class="px-1 align-middle w-1">No</th>
                    <th class="px-5 align-middle">Name</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Body Type</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Add Modal Begin-->
    <div class="modal fade" id="addMasterAircraftTypeModal" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modalLable">Master Aircraft Type</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-0">
                            <label class="w-175px" for="nameInput">Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="nameInput">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px" for="iataInput">IATA</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="iataInput" maxlength="3"
                                    pattern="[A-Za-z0-9]{3}" title="IATA code must be 3 alphanumeric characters">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px" for="icaoInput">ICAO</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="icaoInput" maxlength="4"
                                    pattern="[A-Za-z0-9]{4}" title="ICAO code must be 4 alphanumeric characters">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-150px">Default Configuration</label>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-150px" for="fInput">F</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="fInput">
                            </div>
                            <label class="w-150px" for="cInput">C</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="cInput"
                                    value="0">
                            </div>
                            <label class="w-150px" for="wInput">W</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px me-2" id="wInput">
                            </div>
                            <label class="w-150px" for="yInput">Y</label>
                            <div class="input-group">
                                <input type="number" class="rounded input w-85px" id="yInput" value="120">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px">FCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="fcmMinInput"
                                    placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="fcmPolicyInput"
                                    placeholder="policy">
                            </div>
                        </div>
                        <input type="hidden" id="editAircraftTypeId">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px">CCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="ccmMinInput"
                                    placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="ccmPolicyInput"
                                    placeholder="policy">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button id="actionBtn" onclick="Aircrafttype_save()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Modal End-->

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#selectAll').off('change').on('change', function () {
                    const isChecked = $(this).prop('checked');
                    $('.row-select').prop('checked', isChecked);
                });

                var ATtable = $('#masterAircraftTypeTable').DataTable({
                    "ajax": "{{ route('admin.master-aircraft-type.index') }}",
                    processing: true,
                    serverSide: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Master-Aircraft-Type",
                            filename: 'Master-Aircraft-Type_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Master-Aircraft-Type"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Master-Aircraft-Type",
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
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    "columns": [
                        {
                            "data": null,
                            "orderable": false,
                            "searchable": false,
                            "sortable": false,
                            "class": "text-center",
                            "render": function (data, type, row) {
                                return '<input type="checkbox" class="row-select" data-id="' + row.id +
                                    '">';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            "data": "name",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "iata"
                        },
                        {
                            "data": "icao"
                        },
                        {
                            "data": "body_type"
                        },
                        {
                            "data": null,
                            "class": "text-nowrap text-center",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var buttons = '';
                                var editBtnId = 'editBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;

                                // Check permissions for edit
                                if (row.can_edit) {
                                    buttons += '<button id="' + editBtnId +
                                        '" class="editBtn rounded-start w-45px" onclick="editMasterAircraftType(' +
                                        row.id + ')">Edit</button>';
                                }

                                // Check permissions for delete
                                if (row.can_delete) {
                                    buttons += '<button id="' + deleteBtnId +
                                        '" class="deleteBtn rounded-end w-45px" data-id="' + row.id +
                                        '">Delete</button>';
                                }

                                return buttons;
                            }
                        }
                    ],
                    order: [
                        [2, 'asc']
                    ],
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    ATtable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    ATtable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                ATtable.button('.buttons-copy').trigger();
            });

                $('#masterAircraftTypeTable').on('click', '[id^="deleteBtn_"]', function() {
                    if (confirm('Are you sure you want to delete this Aircraft Type?')) {
                        var id = $(this).data('id');
                        $.ajax({
                            url: '/master-aircraft-type/delete/' + id,
                            type: 'POST',
                            data: {
                                '_method': 'DELETE'
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                               if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    $('#masterAircraftTypeTable').DataTable().ajax.reload();
                                } else {
                                    // toastr.error("Failed to delete aircraft Type.");
                                    $('#flash-message-container').html(response.flasher);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting aircraft Type:', error);
                                // toastr.error("Failed to delete aircraft Type.");
                            }
                        });
                    }
                });
                $(document).on('click', '#addMasterAircraftType', function(e) {
                    $(this).find('input').val('');
                    $('#editAircraftTypeId').val('');
                    $("#modalLable").text("Add Master Aircraft Type");
                    $("#addMasterAircraftTypeModal").modal('show');
                });


                // For Bulk Delete
                $('#bulk-delete-btn').on('click', function () {
                    var selectedIds = [];
                    $('.row-select:checked').each(function () {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length > 0) {
                        if (confirm('Are you sure you want to delete the selected records?')) {
                            $.ajax({
                                url: '{{ route('admin.master-bulk-change-delete') }}',
                                type: "GET",
                                data: {
                                    ids: selectedIds // Send selected IDs
                                },
                                success: function (response) {
                                    if (response.success) {
                                        $('#masterAircraftTypeTable').DataTable()
                                            .ajax
                                            .reload();
                                        $('#flash-message-container').html(response.flasher);
                                    } else {
                                        alert("Failed to delete records.");
                                    }
                                },
                                error: function (xhr) {
                                    alert("An error occurred: " + xhr.responseText);
                                }
                            });
                        }
                    } else {
                        alert('No rows selected for deletion.');
                    }

                });

            });

            function editMasterAircraftType(id) {
                $.ajax({
                    url: '/master-aircraft-type/edit/' + id,
                    type: 'GET',
                    success: function(response) {
                        $('#editAircraftTypeId').val(response.id);
                        $('#nameInput').val(response.name);
                        $('#iataInput').val(response.iata);
                        $('#icaoInput').val(response.icao);
                        $('#fInput').val(response.config_a);
                        $('#cInput').val(response.config_c);
                        $('#wInput').val(response.config_w);
                        $('#yInput').val(response.config_y);
                        $('#fcmMinInput').val(response.min_fcm);
                        $('#fcmPolicyInput').val(response.policy_fcm);
                        $('#ccmMinInput').val(response.min_ccm);
                        $('#ccmPolicyInput').val(response.policy_ccm);
                        $("#modalLable").text("Edit Master Aircraft Type")
                        $('#addMasterAircraftTypeModal').modal('show');

                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching aircraft type:', error);
                    }
                });
            }

            function Aircrafttype_save() {
                const id = document.getElementById('editAircraftTypeId').value;
                const name = document.getElementById('nameInput').value;
                const iata = document.getElementById('iataInput').value;
                const icao = document.getElementById('icaoInput').value;
                const f = document.getElementById('fInput').value;
                const c = document.getElementById('cInput').value;
                const w = document.getElementById('wInput').value;
                const y = document.getElementById('yInput').value;
                const fcmMin = document.getElementById('fcmMinInput').value;
                const fcmPolicy = document.getElementById('fcmPolicyInput').value;
                const ccmMin = document.getElementById('ccmMinInput').value;
                const ccmPolicy = document.getElementById('ccmPolicyInput').value;

                const payload = {
                    id: id,
                    name: name,
                    iata: iata,
                    icao: icao,
                    f: f,
                    c: c,
                    w: w,
                    y: y,
                    fcmMin: fcmMin,
                    fcmPolicy: fcmPolicy,
                    ccmMin: ccmMin,
                    ccmPolicy: ccmPolicy
                };

                const method = id ? 'PUT' : 'POST';

                $.ajax({
                    type: method,
                    url: '/master-aircraft-type/' + (id ? 'update/' + id : 'add'),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    success: function(response) {

                        if (response.success) {
                            $("#addMasterAircraftTypeModal").modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            // Clear the form fields
                            $('#addMasterAircraftTypeModal input').val('');
                            $('#fInput').val('');
                            $('#cInput').val('');
                            $('#wInput').val('');
                            $('#yInput').val('');
                            $('#fcmMinInput').val('');
                            $('#fcmPolicyInput').val('');
                            $('#ccmMinInput').val('');
                            $('#ccmPolicyInput').val('');
                            $('#editAircraftTypeId').val('');

                            $('#masterAircraftTypeTable').DataTable().ajax.reload();

                        } else {
                            $('#flash-message-container').html(response.flasher);
                        }
                        // setTimeout(function () {
                        //     location.reload();
                        // }, 1000);
                    },
                    error: function(response) {
                        if (response.error) {
                            $('#flash-message-container').html(response.flasher);
                        }
                    }
                });
            }
        </script>
    @endpush
</x-default-layout>
