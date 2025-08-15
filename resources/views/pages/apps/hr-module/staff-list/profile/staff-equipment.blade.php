<div class="table-responsive">
    <table class="table dataTable no-footer mt-4 tableStandard" id="staffEquipmentTable">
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
                <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                <th class="text-center align-middle text-nowrap px-5">Last Location</th>
                <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
                <th class="text-center align-middle text-nowrap px-5">Mileage/Usage Count
                </th>
                <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
                <th class="text-center align-middle text-nowrap px-5">Action</th>
            </tr>
        </thead>
        <tbody>


        </tbody>
    </table>
</div>

<div class="modal fade" id="markHour" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form id="equipment_mark_form">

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
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Location</label>
                            <div class="input-group">
                                <input type="text" autocomplete="off" class="input rounded" id="eq_location"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Operating Hours</label>
                            <div class="input-group">
                                <input type="number" placeholder="Hours" autocomplete="off" class="input rounded"
                                    id="eq_operating_hours" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-225px">Mileage/Usage Count</label>
                            <div class="input-group">
                                <input type="number" placeholder="KM's" autocomplete="off" class="input rounded"
                                    id="eq_mileage" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-225px"> Fuel Consumption</label>
                            <div class="input-group">
                                <input type="number" placeholder="Gallons" autocomplete="off" class="input rounded"
                                    id="eq_fuel_consumption" value="">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="EquipmentviewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="EquipViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="EquipViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var staffEquipmenttable;

        $(document).on('click', '#staffEquipmentTab', function() {
            initializeStaffEquipmentDataTable();
        });

        function initializeStaffEquipmentDataTable() {
            if ($.fn.DataTable.isDataTable('#staffEquipmentTable')) {
                $('#staffEquipmentTable').DataTable().destroy();
            }

            staffEquipmenttable = $('#staffEquipmentTable').DataTable({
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
                    const $tableWrapper = $('#staffEquipmentTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: {
                    url: "{{ url('staff-equipment.data') }}",
                    type: "GET",
                    data: function(d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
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
                        data: 'attachment',
                        name: 'attachment',
                        orderable: false,
                        class: 'text-center',
                        searchable: false
                    },
                    {
                        data: 'last_location',
                        name: 'last_location'
                    },
                    {
                        data: 'operating_hours',
                        name: 'operating_hours'
                    },
                    {
                        data: 'mileage_usage',
                        name: 'mileage_usage'
                    },
                    {
                        data: 'fuel_consumption',
                        name: 'fuel_consumption'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [1, 'asc']
                ],
            });
        }

        // Set id in the form when the modal is opened
        $(document).on('click', '.eq-model', function() {
            const equipmentId = $(this).data('id');
            $('#equipment_mark_form').data('id', equipmentId); // Store ID in the form
        });

        $('#equipment_mark_form').on('submit', function(e) {
            e.preventDefault(); // Prevent the default form submission

            const equipmentId = $(this).data('id');


            let formData = {
                equipment_id: equipmentId,
                location: $('#eq_location').val(),
                operating_hours: $('#eq_operating_hours').val(),
                mileage: $('#eq_mileage').val(),
                fuel_consumption: $('#eq_fuel_consumption').val(),
            };

            // AJAX Request
            $.ajax({
                url: '/save-equipment-mark-hours', // Replace with your backend route
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content') // CSRF token for Laravel
                },

                success: function(response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#equipment_mark_form')[0].reset(); // Reset the form
                        $('#markHour').modal('hide');
                        staffEquipmenttable.ajax.reload();


                    }
                },

                error: function(xhr) {
                    // Show error messages

                    alert('An unexpected error occurred.');
                }
            });
        });


        // Equipment View Modal Work Here
        $(document).on('click', '.EquipviewDocumentBtn', function() {
            let FileName = $(this).data("url");
            let Name = $(this).data("name");
            $("#EquipmentviewDocument #EquipViewerTitle").text(Name);
            let ext = FileName.split('.').pop().toLowerCase();
            let html = "";
            let fileUrl = FileName ? `{{ asset('attachments/${FileName}') }}` : null;

            if (ext == "pdf") {
                html = `<object class="pdfViewer" data="" type="application/pdf"
                                         style="width: 100%; height: 550px;">
                                      </object>`;
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);
                $('.pdfViewer').attr('data', fileUrl);

            } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif" || ext == "webp") {
                html =
                    `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

            } else if (ext == "txt") {
                html =
                    `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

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
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

            } else if (ext == "csv") {
                html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
                                      <table class="table table-striped table-hover table-bordered" id="csvTable">
                                          <thead class="thead-dark"></thead>
                                          <tbody></tbody>
                                      </table>
                                      <div class="csv-info mt-2 text-muted small"></div>
                                    </div>`;
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);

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
                $("#EquipmentviewDocument #EquipViewerModalBody").html(html);
            }

            $("#EquipmentviewDocument").modal("show");
        });

    });
</script>
