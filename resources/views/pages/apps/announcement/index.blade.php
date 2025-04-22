<x-default-layout>
    @section('title')
        Announcement
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Announcement</a></li>
            </ul>
        </div>
    </div>

    <div class="row mt-2">
        <div class="add-button col mt-2 text-md-start">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                data-bs-target="#addNewAnnouncement">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Announcement
            </button>
        </div>
        <div class="col-sm-5 mt-1 ">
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
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="AnnouncementTable">
            <thead>
                <tr>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Title</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Announcement</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Thumbnail</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Attachment</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Announcement Date</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">End Date</th>
                    <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
                <tr>
                    <th class="px-5">By</th>
                    <th class="px-5">Datetime</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addNewAnnouncement" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="ModelTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Announcement
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="" name="AnnouncementForm" id="AnnouncementForm" method="post">
                    @csrf
                    <input type="hidden" id="AnnouncementId" name="AnnouncementId" value="">
                    <input type="hidden" id="AnnouncementType" name="AnnouncementType" value="add">
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Title</label>
                                <div class="input-group">
                                    <input required="" name="title" id="title" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Announcement</label>
                                <div class="input-group">
                                    <textarea required="" name="announcement" id="announcement" type="text" autocomplete="off"
                                        class="input rounded" rows="2" value=""></textarea>
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Thumbnail</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Station</label>
                                <div class="input-group">
                                    <select autocomplete="off" name="station_id[]" id="station_id"
                                        class="input rounded h-25px" data-close-on-select="false"
                                        data-placeholder="Select Airport" data-allow-clear="true"
                                        multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($airports as $airport)
                                            <option value={{ $airport->id }}>{{ $airport->iata_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <span></span>

                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" multiple="multiple" name="department_id[]"
                                        id="department_id" class="input rounded h-25px"
                                        data-placeholder="Select Department" data-close-on-select="false"
                                        data-allow-clear="true">
                                        <option value="select-all">Select All</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" disabled multiple="multiple" name="position_id[]"
                                        id="position_id" class="input rounded h-25px" style="display:none;"
                                        data-placeholder="Select Position" data-close-on-select="false"
                                        data-allow-clear="true">
                                        <option value="select-all" data-department="select-all">Select All</option>

                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}"
                                                data-department="{{ $position->department_id }}">
                                                {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span></span>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">Announcement Date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="end_date" id="end_date"
                                        autocomplete="off" class="input rounded datepicker" value="">
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">End date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="end_date" id="end_date"
                                        autocomplete="off" class="input rounded datepicker" value="">
                                    <span></span>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" id="BtnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {

            $('#department_id').select2({
                dropdownParent: $('#addNewAnnouncement'),
                closeOnSelect: false,
            })

            $('#department_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop(
                        'selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#department_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
            });

            $(document).ready(function() {

                $('#station_id').select2({
                    dropdownParent: $('#addNewAnnouncement'),

                    dropdownAutoWidth: true,
                    closeOnSelect: false
                });

                $('#station_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop(
                            'selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#station_id').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.val()?.length || 0;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text(
                            "Unselect All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text(
                            "Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    }
                });
            });



            $('#position_id').select2({
                dropdownParent: $('#addNewAnnouncement'),
            })

            $('#position_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop(
                        'selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#position_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
            });


            $('#addNewAnnouncement').on('hidden.bs.modal', function() {
                $('#AnnouncementForm')[0].reset();
                $('.text-danger').text('');
                $('#AnnouncementType').val('add');
                $('#AnnouncementId').val('');
                $('#department_id').val('').change();
                $('#station_id').val('').change();
                $('#position_id').val('').change();
                $('#position_id').removeAttr('data-selected-positions');
                $('#ModelTitle').html(function(_, html) {
                    return html.replace(/[^<>]*$/, 'Add New Announcement');
                });

                $("#BtnSubmit").prop("disabled", false);
            });

        })


        // Number Selected Position here

        function NumberSelectedPosition() {
            const $select = $("#position_id");
            const allOptions = $select.find('option:not([value="select-all"])');
            const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
            const allSelected = selectedOptions === allOptions.length;

            if (allSelected) {
                $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
            } else {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

            if (anyOptionUnselected) {
                $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
            }

            if (selectedOptions > 0) {
                $select.next('span.select2').find('ul').html(
                    `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                );
            } else {
                $select.next('span.select2').find('ul').html('');
            }
        }



        $(document).ready(function() {

            const allPositions = $('#position_id option').clone();


            $('#department_id').on('change', function() {
                const departmentIds = $(this).val();

                if (departmentIds && departmentIds.length > 0) {

                    const filteredPositions = allPositions.filter(function() {

                        return departmentIds.includes($(this).data('department').toString()) || $(
                            this).val() === "";
                    });


                    $('#position_id')
                        .html(filteredPositions)
                        .val("")
                        .show()
                        .trigger('change');
                    $("#position_id").prop("disabled", false);

                } else {
                    $("#position_id").val([]).trigger("change");
                    $("#position_id").prop("disabled", true);
                }
            });
        });



        // Announcement Store And Update Here
        $("#AnnouncementForm").submit(function(event) {
            event.preventDefault();
            let element = $(this);
            let AnnouncementType = $('#AnnouncementType').val();
            let AnnouncementId = $('#AnnouncementId').val();
            let ActionMethod = AnnouncementType === 'add' ? 'POST' : 'PUT';
            let ActionUrl = AnnouncementType === 'add' ? '{{ route('announcement.store') }}' :
                '{{ route('announcement.update', '') }}/' + AnnouncementId;
            $("#BtnSubmit").prop("disabled", true);

            $.ajax({
                url: ActionUrl,
                type: ActionMethod,
                data: element.serializeArray(),
                dataType: 'json',
                success: function(response) {
                    $('#flash-message-container').html(response.flasher);
                    $("#BtnSubmit").prop("disabled", false);


                    if (response['status'] === true) {

                        $('#addNewAnnouncement').modal('hide');
                        $('#AnnouncementTable').DataTable().ajax.reload(null, false);

                    } else {
                        let errors = response['errors'];
                        $("#BtnSubmit").prop("disabled", false);

                        $.each(errors, function(key, value) {
                            let inputField = $(`[id=${key}]`);
                            inputField.addClass('is-invalid');
                            inputField.siblings('span').addClass('text-danger').text(value[0]);
                        });
                    }

                }

            })

        })



        $(document).ready(function() {
                AnnouncementTable = $('#AnnouncementTable').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: "lfrtip",
                    scrollX: true,
                    autoWidth: true,

                    ajax: '{{ route('announcement.getAnnouncementData') }}',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Announcement",
                            filename: 'Announcement_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Announcement"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Announcement",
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
                    columns: [{
                            data: null,
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'announcement',
                            name: 'announcement'
                        },
                        {
                            data: 'station',
                            name: 'station'
                        },
                        {
                            data: 'departments',
                            name: 'departments'
                        },
                        {
                            data: 'positions',
                            name: 'positions'
                        },
                        {
                            data: 'end_date',
                            name: 'end_date'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    AnnouncementTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    AnnouncementTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    AnnouncementTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    AnnouncementTable.button('.buttons-copy').trigger();
                });
            });
        // Edit Announcement Here
        $("#AnnouncementTable").on('click', '.editBtn', function() {
            let id = $(this).data('id');
            const rowData = $('#AnnouncementTable').DataTable().row($(this).closest('tr')).data();
            $('#title').val(rowData.title);
            $('#announcement').val(rowData.announcement);
            $('#end_date').val(rowData.end_date);
            $('#station_id').val(rowData.station_id).trigger('change');
            $('#AnnouncementId').val(rowData.id);
            $('#AnnouncementType').val("edit");
            let departmentIds = JSON.parse(rowData.department_id);
            let positionIds = JSON.parse(rowData.position_id);

            $('#department_id').val(departmentIds).trigger('change');


            setTimeout(function() {
                $('#position_id').val(positionIds).trigger('change');
            }, 300);
            NumberSelectedPosition()

            $('#ModelTitle').html(function(_, html) {
                return html.replace(/[^<>]*$/, 'Edit Announcement');
            });
            $('#addNewAnnouncement').modal('show');
        });



        // delete Announcement here

        $("#AnnouncementTable").on('click', '.deleteBtn', function() {
            let id = $(this).data('id');

            if (confirm("Are you sure you want to delete this?")) {
                $.ajax({
                    url: '{{ route('announcement.delete') }}',
                    type: 'DELETE',

                    data: {
                        id: id,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        console.log(response.flasher);
                        $('#AnnouncementTable').DataTable().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        alert("Error Deleting Safety")
                    }
                });
            }
        });
    </script>
</x-default-layout>
