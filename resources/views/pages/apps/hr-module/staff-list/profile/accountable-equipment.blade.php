<div class="table-responsive">

    <table class="table dataTable no-footer mt-4 tableStandard" id="accountableEquipmentTable">
        <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5">No</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                <th class="text-center align-middle text-nowrap px-5">Model</th>
                <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                <th class="text-center align-middle text-nowrap px-5">Registration Number
                </th>
                <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                {{-- <th class="text-center align-middle text-nowrap px-5">Assigned By</th> --}}
                <th class="text-center align-middle text-nowrap px-5">Authorized Users</th>
                <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                <th class="text-center align-middle text-nowrap px-5">Last Maintenance Date
                </th>
                <th class="text-center align-middle text-nowrap px-5">Maintenance Schedule
                </th>
                <th class="text-center align-middle text-nowrap px-5">Condition</th>
                <th class="text-center align-middle text-nowrap px-5">Tracking Number</th>
                <th class="text-center align-middle text-nowrap px-5">Status</th>
                <th class="text-center align-middle text-nowrap px-5">Action</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>


<div class="modal fade" id="markMaintainance" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="acc_maintainance_form">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Mark Hours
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
                            <label class="w-225px">Last Maintenance Date</label>
                            <div class="input-group">
                                <input name="last_maintenance_date" type="text" autocomplete="off"
                                    class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Maintenance Schedule</label>
                            <div class="input-group">
                                <input type="text" name="maintenance_schedule" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Condition</label>
                            <div class="input-group">
                                <input type="text" name="condition" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Tracking Number</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" name="tracking_number">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Status</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" name="status">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton accountableBtn h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="AccountEquipmentviewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="AccountEquipViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="AccountEquipViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var accountableEquipmentTable;

        $(document).on('click', '#accountableEquipmentTab', function() {
            initializeAccountableEquipmentDataTable();
        });

        function initializeAccountableEquipmentDataTable() {
            if ($.fn.DataTable.isDataTable('#accountableEquipmentTable')) {
                $('#accountableEquipmentTable').DataTable().destroy();
            }

            accountableEquipmentTable = $('#accountableEquipmentTable').DataTable({
                processing: true,
                serverSide: false,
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
                fixedColumns: {
                    leftColumns: 4
                },
                initComplete: function() {
                    const $tableWrapper = $('#accountableEquipmentTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: {
                    url: "{{ url('accountable-equipment.data') }}",
                    type: "GET",
                    data: function(d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'equipment_name',
                        name: 'equipment_name'
                    },
                    {
                        data: 'equipment_id',
                        name: 'equipment_id'
                    },
                    {
                        data: 'equipment_type',
                        name: 'equipment_type'
                    },
                    
                    {
                        data: 'model',
                        name: 'model'
                    },
                    {
                        data: 'serial_number',
                        name: 'serial_number'
                    },
                    {
                        data: 'registration_number',
                        name: 'registration_number'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    // {
                    //     data: 'assigned_by',
                    //     name: 'assigned_by'
                    // },
                    {
                        data: 'authorize_staff',
                        name: 'authorize_staff'
                    },
                    {
                        data: 'attachment',
                        name: 'attachment'
                    },
                    {
                        data: 'last_maintenance_date',
                        name: 'last_maintenance_date'
                    },
                    {
                        data: 'maintenance_schedule',
                        name: 'maintenance_schedule'
                    },
                    {
                        data: 'condition',
                        name: 'condition'
                    },
                    {
                        data: 'tracking_number',
                        name: 'tracking_number'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
                order: [
                    [1, 'asc']
                ],
            });
        }

        // When Edit Button Click
        let selectedEquipmentId = null;

        $(document).on('click', '.accountableEdit', function() {
            selectedEquipmentId = $(this).data('id');
        });


        // When Model Button Click
        $('.accountableBtn').click(function(e) {
            e.preventDefault(); // Prevent default form submission


            let formData = $('#acc_maintainance_form').serialize(); // Serialize form data

            $.ajax({
                url: '/store-equipment-maintenance',
                type: "POST",
                data: formData + '&equipment_id=' +
                    selectedEquipmentId, // Append ID to formData
                success: function(response) {
                    if (response.success) {
                        $('#markMaintainance').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#acc_maintainance_form')[0].reset();
                        accountableEquipmentTable.ajax.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });


        // Equipment View Modal Work Here
        $(document).on('click', '.AccountEquipviewDocumentBtn', function() {
            let FileName = $(this).data("url");
            let Name = $(this).data("name");
            $("#AccountEquipmentviewDocument #AccountEquipViewerTitle").text(Name);
            let ext = FileName.split('.').pop().toLowerCase();
            let html = "";
            let fileUrl = FileName ? `{{ asset('attachments/${FileName}') }}` : null;

            if (ext == "pdf") {
                html = `<object class="pdfViewer" data="" type="application/pdf"
                                         style="width: 100%; height: 550px;">
                                      </object>`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);
                $('.pdfViewer').attr('data', fileUrl);

            } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif" || ext == "webp") {
                html =
                    `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);

            } else if (ext == "txt") {
                html =
                    `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);

                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        $(".txt-preview-container").text(data);
                    },
                    error: function() {
                        $(".txt-preview-container").text(
                            "Error: File could not be loaded.");
                    }
                });

            } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                ext == "pptx") {
                html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                                        style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);

            } else if (ext == "csv") {
                html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
                                      <table class="table table-striped table-hover table-bordered" id="csvTable">
                                          <thead class="thead-dark"></thead>
                                          <tbody></tbody>
                                      </table>
                                      <div class="csv-info mt-2 text-muted small"></div>
                                    </div>`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);

                $.ajax({
                    url: fileUrl,
                    dataType: "text",
                    success: function(data) {
                        let lines = data.split('\n').filter(line => line.trim() !== '');
                        let tableHead = '';
                        let tableBody = '';
                        let rowCount = 0;
                        let colCount = 0;

                        if (lines.length > 0) {
                            // Process headers
                            let headers = lines[0].split(',');
                            colCount = headers.length;
                            tableHead += '<tr>';
                            headers.forEach(header => {
                                tableHead +=
                                    `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                            });
                            tableHead += '</tr>';

                            // Process rows
                            for (let i = 1; i < lines.length; i++) {
                                let cells = lines[i].split(',');
                                if (cells.length === colCount) { // Only add complete rows
                                    rowCount++;
                                    tableBody += '<tr>';
                                    cells.forEach(cell => {
                                        tableBody +=
                                            `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                    });
                                    tableBody += '</tr>';
                                }
                            }
                        }

                        $("#csvTable thead").html(tableHead);
                        $("#csvTable tbody").html(tableBody);
                        $(".csv-info").html(
                            `Showing ${rowCount} rows × ${colCount} columns`);

                        // Apply additional styling after table is loaded
                        $("#csvTable").css('width', '100%');
                        $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                        $("#csvTable").addClass('table-sm'); // For more compact view
                    },
                    error: function() {
                        $("#csvTable").html(
                            '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                        );
                    }
                });
            } else {
                html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                                          <h4>Preview not available for .${ext} files</h4>
                                        </div>`;
                $("#AccountEquipmentviewDocument #AccountEquipViewerModalBody").html(html);
            }

            $("#AccountEquipmentviewDocument").modal("show");
        });
    });
</script>
